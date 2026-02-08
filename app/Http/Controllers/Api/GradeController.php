<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Submission;
use App\Services\GradeService;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GradeController - API контроллер для управления оценками
 */
class GradeController extends Controller
{
    protected GradeService $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
    }

    /**
     * Создать оценку
     * POST /api/grades
     */
    public function store(Request $request): JsonResponse
    {
        try {
            if (!auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Только педагоги могут ставить оценки',
                ], 403);
            }

            $validated = $request->validate([
                'submission_id' => 'required|exists:submissions,id',
                'grade' => 'required|numeric|min:0|max:1000',
                'feedback' => 'nullable|string',
            ]);

            $submission = Submission::findOrFail($validated['submission_id']);

            // Проверка: может ли этот педагог оценивать
            if ($submission->task->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не можете оценивать работы по этому заданию',
                ], 403);
            }

            // Проверка: есть ли уже оценка
            if ($submission->grade()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Эта работа уже оценена',
                ], 400);
            }

            $validated['teacher_id'] = auth()->id();
            $grade = $this->gradeService->createGrade($submission, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Оценка успешно создана',
                'data' => $grade->load(['submission', 'teacher']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании оценки',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Получить оценку
     * GET /api/grades/{id}
     */
    public function show(Grade $grade): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $grade->load(['submission', 'teacher']),
        ]);
    }

    /**
     * Обновить оценку
     * PUT /api/grades/{id}
     */
    public function update(Request $request, Grade $grade): JsonResponse
    {
        try {
            if ($grade->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не можете изменять эту оценку',
                ], 403);
            }

            $validated = $request->validate([
                'grade' => 'sometimes|numeric|min:0|max:1000',
                'feedback' => 'sometimes|nullable|string',
            ]);

            $updated = $this->gradeService->updateGrade($grade, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Оценка обновлена',
                'data' => $updated->load(['submission', 'teacher']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении оценки',
            ], 500);
        }
    }

    /**
     * Удалить оценку
     * DELETE /api/grades/{id}
     */
    public function destroy(Grade $grade): JsonResponse
    {
        try {
            if ($grade->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не можете удалять эту оценку',
                ], 403);
            }

            $this->gradeService->deleteGrade($grade);

            return response()->json([
                'success' => true,
                'message' => 'Оценка удалена',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении оценки',
            ], 500);
        }
    }

    /**
     * Получить статистику по заданию
     * GET /api/grades/statistics/task/{taskId}
     */
    public function taskStatistics(int $taskId): JsonResponse
    {
        try {
            $stats = $this->gradeService->getTaskStatistics($taskId);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении статистики',
            ], 500);
        }
    }

    /**
     * Получить статистику по студенту
     * GET /api/grades/statistics/student/{studentId}
     */
    public function studentStatistics(int $studentId): JsonResponse
    {
        try {
            // Студент видит только свою статистику
            if (auth()->id() !== $studentId && !auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на просмотр этой статистики',
                ], 403);
            }

            $stats = $this->gradeService->getStudentStatistics($studentId);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении статистики',
            ], 500);
        }
    }

    /**
     * Получить распределение оценок по заданию
     * GET /api/grades/distribution/{taskId}
     */
    public function gradeDistribution(int $taskId): JsonResponse
    {
        try {
            $distribution = $this->gradeService->getGradeDistribution($taskId);

            return response()->json([
                'success' => true,
                'data' => $distribution,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении распределения оценок',
            ], 500);
        }
    }

    /**
     * Получить агрегированные данные для страницы оценок
     * GET /api/grades/overview
     */
    public function overview(): JsonResponse
    {
        try {
            $teacherId = auth()->user()->isTeacher() ? auth()->id() : null;
            $studentId = auth()->user()->isStudent() ? auth()->id() : null;
            $data = $this->gradeService->getGradesOverview($teacherId, $studentId);

            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200, [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (\Exception $e) {
            logger()->error('Grades overview error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении данных оценок',
            ], 500);
        }
    }

    /**
     * Экспорт оценок
     * GET /api/grades/export
     */
    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');
        if (!in_array($format, ['csv', 'xlsx', 'pdf'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Неверный формат экспорта',
            ], 422);
        }

        $teacherId = auth()->user()->isTeacher() ? auth()->id() : null;
        $studentId = auth()->user()->isStudent() ? auth()->id() : null;
        $rows = $this->gradeService->getGradesExportRows($teacherId, $studentId);

        $headers = [
            'student_name' => 'Студент',
            'student_email' => 'Email',
            'task_title' => 'Задание',
            'teacher_name' => 'Педагог',
            'grade' => 'Оценка',
            'feedback' => 'Комментарий',
            'submitted_at' => 'Сдано',
            'graded_at' => 'Оценено',
            'status' => 'Статус',
        ];

        if ($format === 'pdf') {
            $filename = 'grades-export-' . now()->format('Y-m-d_H-i-s') . '.pdf';
            $options = new Options();
            $options->set('defaultFont', 'DejaVu Sans');
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $html = view('exports.grades-pdf', [
                'title' => 'Экспорт оценок',
                'generatedAt' => now()->format('d.m.Y H:i'),
                'headers' => array_values($headers),
                'columns' => array_keys($headers),
                'rows' => $rows,
            ])->render();
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        if ($format === 'csv') {
            $filename = 'grades-export-' . now()->format('Y-m-d_H-i-s') . '.csv';
            $handle = fopen('php://temp', 'r+');
            fputcsv($handle, array_values($headers));
            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn($key) => $row[$key] ?? '', array_keys($headers)));
            }
            rewind($handle);
            $csv = stream_get_contents($handle);
            fclose($handle);

            return response($csv, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(array_values($headers), null, 'A1');

        $rowIndex = 2;
        foreach ($rows as $row) {
            $sheet->fromArray(array_map(fn($key) => $row[$key] ?? '', array_keys($headers)), null, 'A' . $rowIndex);
            $rowIndex++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'grades-export-' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'grades');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    /**
     * Массовое обновление оценок/комментариев
     * POST /api/grades/bulk
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        try {
            if (!auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'РўРѕР»СЊРєРѕ РїРµРґР°РіРѕРіРё РјРѕРіСѓС‚ РёР·РјРµРЅСЏС‚СЊ РѕС†РµРЅРєРё',
                ], 403);
            }

            $validated = $request->validate([
                'submission_ids' => 'required|array|min:1',
                'submission_ids.*' => 'integer|exists:submissions,id',
                'grade' => 'nullable|numeric|min:0|max:1000',
                'feedback' => 'nullable|string',
            ]);

            $gradeProvided = array_key_exists('grade', $validated) && $validated['grade'] !== null;
            $feedbackProvided = !empty($validated['feedback']);
            if (!$gradeProvided && !$feedbackProvided) {
                return response()->json([
                    'success' => false,
                    'message' => 'Нужно указать оценку или комментарий',
                ], 422);
            }

            $result = $this->gradeService->bulkUpsertGrades(
                $validated['submission_ids'],
                auth()->id(),
                $validated['grade'] ?? null,
                $validated['feedback'] ?? null
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'РћС€РёР±РєР° РїСЂРё РјР°СЃСЃРѕРІРѕРј РѕР±РЅРѕРІР»РµРЅРёРё РѕС†РµРЅРѕРє',
            ], 500);
        }
    }
}
