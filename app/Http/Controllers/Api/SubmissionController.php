<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Services\GradeService;
use App\Services\SubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * SubmissionController - API контроллер для управления сдачами
 */
class SubmissionController extends Controller
{
    protected SubmissionService $submissionService;
    protected GradeService $gradeService;

    public function __construct(SubmissionService $submissionService, GradeService $gradeService)
    {
        $this->submissionService = $submissionService;
        $this->gradeService = $gradeService;
    }

    /**
     * Получить сдачи по заданию
     * GET /api/submissions/task/{taskId}
     */
    public function byTask(int $taskId): JsonResponse
    {
        try {
            $submissions = $this->submissionService->getTaskSubmissions($taskId);

            return response()->json([
                'success' => true,
                'data' => $submissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении сдач',
            ], 500);
        }
    }

    /**
     * Получить отправленные сдачи по заданиям педагога (обзор)
     * GET /api/submissions/overview
     */
    public function overview(): JsonResponse
    {
        try {
            if (!auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Только педагоги могут просматривать обзор сдач',
                ], 403);
            }

            $submissions = $this->submissionService->getTeacherSubmissionsOverview(auth()->id());

            return response()->json([
                'success' => true,
                'data' => $submissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении обзора сдач',
            ], 500);
        }
    }

    /**
     * Получить сдачи студента
     * GET /api/submissions/student/{studentId}
     */
    public function byStudent(int $studentId): JsonResponse
    {
        try {
            // Студент может видеть только свои сдачи
            if (auth()->id() !== $studentId && !auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на просмотр этих сдач',
                ], 403);
            }

            $submissions = $this->submissionService->getStudentSubmissions($studentId);

            return response()->json([
                'success' => true,
                'data' => $submissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении сдач',
            ], 500);
        }
    }

    /**
     * Получить конкретную сдачу
     * GET /api/submissions/{id}
     */
    public function show(Submission $submission): JsonResponse
    {
        try {
            // Проверка прав доступа
            if (auth()->id() !== $submission->student_id && auth()->user()->id !== $submission->task->teacher_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на просмотр этой сдачи',
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $submission->load(['student', 'task', 'grade']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении сдачи',
            ], 500);
        }
    }

    /**
     * Создать сдачу (черновик)
     * POST /api/submissions
     */
    public function store(Request $request): JsonResponse
    {
        try {
            if (!auth()->user()->isStudent()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Только студенты могут создавать сдачи',
                ], 403);
            }

            $validated = $request->validate([
                'task_id' => 'required|exists:tasks,id',
                'content' => 'nullable|string',
                'file' => 'nullable|file|max:10240',
                'file_path' => 'nullable|string',
            ]);

            // Проверка, нет ли уже сдачи от этого студента
            $existing = Submission::where('task_id', $validated['task_id'])
                ->where('student_id', auth()->id())
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы уже создали сдачу для этого задания',
                ], 400);
            }

            $payload = [
                'task_id' => $validated['task_id'],
                'student_id' => auth()->id(),
                'content' => $validated['content'] ?? null,
                'file_path' => isset($validated['file_path']) ? basename($validated['file_path']) : null,
                'is_submitted' => false,
            ];

            $submission = $this->submissionService->createSubmission($payload);

            if ($request->hasFile('file')) {
                $path = $this->storeSubmissionFile($submission, $request->file('file'));
                $submission->update(['file_path' => $path]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Сдача создана (черновик)',
                'data' => $submission,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании сдачи',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Обновить сдачу (черновик)
     * PUT /api/submissions/{id}
     */
    public function update(Request $request, Submission $submission): JsonResponse
    {
        try {
            if ($submission->student_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на изменение этой сдачи',
                ], 403);
            }

            if ($submission->is_submitted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Нельзя изменять отправленную сдачу',
                ], 400);
            }

            $validated = $request->validate([
                'content' => 'nullable|string',
                'file' => 'nullable|file|max:10240',
                'file_path' => 'nullable|string',
            ]);

            $payload = [];
            if ($request->has('content')) {
                $payload['content'] = $validated['content'];
            }
            if ($request->has('file_path') && !$request->hasFile('file')) {
                $payload['file_path'] = isset($validated['file_path']) ? basename($validated['file_path']) : null;
            }

            $updated = $this->submissionService->updateSubmission($submission, $payload);

            if ($request->hasFile('file')) {
                $this->removeSubmissionFile($submission->file_path);
                $path = $this->storeSubmissionFile($submission, $request->file('file'));
                $updated->update(['file_path' => $path]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Сдача обновлена',
                'data' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении сдачи',
            ], 500);
        }
    }

    /**
     * Отправить сдачу (submit)
     * POST /api/submissions/{id}/submit
     */
    public function submit(Submission $submission): JsonResponse
    {
        try {
            if ($submission->student_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав отправить эту сдачу',
                ], 403);
            }

            if ($submission->is_submitted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Эта сдача уже отправлена',
                ], 400);
            }

            $this->submissionService->submitSubmission($submission);

            return response()->json([
                'success' => true,
                'message' => 'Сдача успешно отправлена',
                'data' => $submission->fresh(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при отправке сдачи',
            ], 500);
        }
    }

    /**
     * Скачать прикрепленный файл сдачи
     * GET /api/submissions/{id}/download
     */
    public function download(Submission $submission)
    {
        try {
            $isStudent = auth()->id() === $submission->student_id;
            $isTeacher = auth()->id() === $submission->task->teacher_id;

            if (!$isStudent && !$isTeacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на скачивание этого файла',
                ], 403);
            }

            if (!$submission->file_path || !Storage::disk('local')->exists($submission->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Файл не найден',
                ], 404);
            }

            $filename = basename($submission->file_path);
            return Storage::disk('local')->download($submission->file_path, $filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при скачивании файла',
            ], 500);
        }
    }

    /**
     * Оценить сдачу (legacy endpoint)
     * PUT /api/submissions/{id}/grade
     */
    public function grade(Request $request, Submission $submission): JsonResponse
    {
        try {
            if (!auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Только педагоги могут выставлять оценки',
                ], 403);
            }

            if ($submission->task->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не можете оценивать эту сдачу',
                ], 403);
            }

            $validated = $request->validate([
                'grade' => 'required|numeric|min:0|max:1000',
                'feedback' => 'nullable|string',
            ]);

            if ($submission->grade) {
                $this->gradeService->updateGrade($submission->grade, $validated);
            } else {
                $this->gradeService->createGrade($submission, [
                    'teacher_id' => auth()->id(),
                    'grade' => $validated['grade'],
                    'feedback' => $validated['feedback'] ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $submission->fresh()->load(['student', 'task', 'grade']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при выставлении оценки',
            ], 500);
        }
    }

    /**
     * Удалить сдачу (черновик)
     * DELETE /api/submissions/{id}
     */
    public function destroy(Submission $submission): JsonResponse
    {
        try {
            if ($submission->student_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на удаление этой сдачи',
                ], 403);
            }

            if ($submission->is_submitted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Нельзя удалять отправленную сдачу',
                ], 400);
            }

            $this->removeSubmissionFile($submission->file_path);
            $this->submissionService->deleteSubmission($submission);

            return response()->json([
                'success' => true,
                'message' => 'Сдача удалена',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении сдачи',
            ], 500);
        }
    }

    private function storeSubmissionFile(Submission $submission, \Illuminate\Http\UploadedFile $file): string
    {
        $originalName = $file->getClientOriginalName();
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $slug = Str::slug($baseName);
        $safeName = $slug !== '' ? $slug : Str::uuid()->toString();
        $filename = $extension ? $safeName . '.' . $extension : $safeName;

        return $file->storeAs('submissions/' . $submission->id, $filename);
    }

    private function removeSubmissionFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
