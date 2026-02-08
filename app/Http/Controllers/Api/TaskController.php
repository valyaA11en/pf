<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Task;
use App\Services\TaskService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * TaskController - API контроллер для управления заданиями
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: только управление запросами к заданиям
 * - Dependency Injection: получает сервис через конструктор
 * - Open/Closed: легко расширяется новыми методами
 */
class TaskController extends Controller
{
    /**
     * Сервис управления заданиями
     */
    protected TaskService $taskService;

    /**
     * Инъекция зависимостей
     */
    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Получить все активные задания
     * GET /api/tasks
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Task::where('is_active', true)
                ->where('due_date', '>=', now())
                ->with(['teacher', 'group'])
                ->orderBy('due_date');

            $perPage = $request->query('per_page');
            if ($perPage !== null || $request->query('page')) {
                $perPage = $perPage !== null ? min(max((int) $perPage, 5), 100) : 20;
                $paginator = $query->paginate($perPage);

                return response()->json([
                    'success' => true,
                    'data' => $paginator->items(),
                    'meta' => [
                        'current_page' => $paginator->currentPage(),
                        'last_page' => $paginator->lastPage(),
                        'per_page' => $paginator->perPage(),
                        'total' => $paginator->total(),
                    ],
                ]);
            }

            $tasks = $query->get();

            return response()->json([
                'success' => true,
                'data' => $tasks,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '?????? ??? ????????? ???????',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Получить задания педагога
     * GET /api/tasks/teacher/{teacherId}
     */
    public function teacherTasks(Request $request, int $teacherId): JsonResponse
    {
        try {
            $user = auth()->user();
            if (!$user || !$user->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => '?????? ???????? ????? ????????????? ???????',
                ], 403);
            }

            if ((int) $user->id !== (int) $teacherId) {
                return response()->json([
                    'success' => false,
                    'message' => '??? ??????? ? ???????? ??????? ?????????????',
                ], 403);
            }

            $query = Task::where('teacher_id', $teacherId)
                ->with(['submissions', 'submissions.student', 'submissions.grade', 'group'])
                ->orderBy('created_at', 'desc');

            $perPage = $request->query('per_page');
            if ($perPage !== null || $request->query('page')) {
                $perPage = $perPage !== null ? min(max((int) $perPage, 5), 100) : 20;
                $paginator = $query->paginate($perPage);

                $stats = [
                    'total' => Task::where('teacher_id', $teacherId)->count(),
                    'active' => Task::where('teacher_id', $teacherId)->where('is_active', true)->count(),
                    'overdue' => Task::where('teacher_id', $teacherId)->where('is_active', true)->where('due_date', '<', now())->count(),
                    'upcoming' => Task::where('teacher_id', $teacherId)->where('is_active', true)->whereBetween('due_date', [now(), now()->addDays(3)])->count(),
                ];

                return response()->json([
                    'success' => true,
                    'data' => $paginator->items(),
                    'meta' => [
                        'current_page' => $paginator->currentPage(),
                        'last_page' => $paginator->lastPage(),
                        'per_page' => $paginator->perPage(),
                        'total' => $paginator->total(),
                        'stats' => $stats,
                    ],
                ]);
            }

            $tasks = $query->get();

            return response()->json([
                'success' => true,
                'data' => $tasks,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '?????? ??? ????????? ??????? ????????',
            ], 500);
        }
    }

    /**
     * Получить конкретное задание
     * GET /api/tasks/{id}
     */
    public function show(Task $task): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $task->load(['teacher', 'group', 'submissions', 'submissions.grade']),
        ]);
    }

    /**
     * Создать новое задание (только для педагога)
     * POST /api/tasks
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Проверка, что пользователь - педагог
            if (!auth()->user() || !auth()->user()->isTeacher()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Только педагоги могут создавать задания',
                ], 403);
            }

            $validated = $request->validate([
                'group_id' => 'nullable|exists:groups,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'instructions' => 'nullable|string',
                'attachment' => 'nullable|file|max:20480',
                'review_type' => 'nullable|string|max:60',
                'rubric' => 'nullable|string|max:60',
                'effort' => 'nullable|integer|min:1|max:5',
                'criteria' => 'nullable|array',
                'criteria.*' => 'string|max:80',
                'due_date' => 'required|date|after_or_equal:today',
                'max_grade' => 'required|integer|min:1|max:1000',
            ]);

            $validated['teacher_id'] = auth()->id();
            $validated['due_date'] = $this->normalizeDueDate($validated['due_date']);

            $attachment = $request->file('attachment');
            unset($validated['attachment']);

            if (!empty($validated['group_id'])) {
                $groupAllowed = Group::where('id', $validated['group_id'])
                    ->where('teacher_id', auth()->id())
                    ->exists();
                if (!$groupAllowed) {
                    return response()->json([
                        'success' => false,
                        'message' => 'РћРїРёСЃР°РЅРЅР°СЏ РіСЂСѓРїРїР° РЅРµ РїСЂРёРЅР°РґР»РµР¶РёС‚ РІР°Рј',
                    ], 422);
                }
            }

            $task = $this->taskService->createTask($validated);

            if ($attachment) {
                $stored = $this->storeTaskAttachment($task, $attachment);
                $task->update($stored);
            }

            return response()->json([
                'success' => true,
                'message' => 'Задание успешно создано',
                'data' => $task,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании задания',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Обновить задание
     * PUT /api/tasks/{id}
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        try {
            // Проверка прав: только создатель может обновлять
            if ($task->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на изменение этого задания',
                ], 403);
            }

            $validated = $request->validate([
                'group_id' => 'sometimes|nullable|exists:groups,id',
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'instructions' => 'sometimes|nullable|string',
                'attachment' => 'nullable|file|max:20480',
                'remove_attachment' => 'sometimes|boolean',
                'review_type' => 'sometimes|nullable|string|max:60',
                'rubric' => 'sometimes|nullable|string|max:60',
                'effort' => 'sometimes|nullable|integer|min:1|max:5',
                'criteria' => 'sometimes|nullable|array',
                'criteria.*' => 'string|max:80',
                'due_date' => 'sometimes|date',
                'max_grade' => 'sometimes|integer|min:1|max:1000',
                'is_active' => 'sometimes|boolean',
            ]);

            $attachment = $request->file('attachment');
            $removeAttachment = $request->boolean('remove_attachment', false);
            unset($validated['attachment'], $validated['remove_attachment']);

            if (array_key_exists('due_date', $validated)) {
                $validated['due_date'] = $this->normalizeDueDate($validated['due_date']);
            }

            if (array_key_exists('group_id', $validated) && !empty($validated['group_id'])) {
                $groupAllowed = Group::where('id', $validated['group_id'])
                    ->where('teacher_id', auth()->id())
                    ->exists();
                if (!$groupAllowed) {
                    return response()->json([
                        'success' => false,
                        'message' => 'РћРїРёСЃР°РЅРЅР°СЏ РіСЂСѓРїРїР° РЅРµ РїСЂРёРЅР°РґР»РµР¶РёС‚ РІР°Рј',
                    ], 422);
                }
            }

            $updatedTask = $this->taskService->updateTask($task, $validated);

            if ($removeAttachment) {
                $this->removeTaskAttachment($task->attachment_path);
                $updatedTask->update([
                    'attachment_path' => null,
                    'attachment_name' => null,
                ]);
            }

            if ($attachment) {
                $this->removeTaskAttachment($task->attachment_path);
                $stored = $this->storeTaskAttachment($task, $attachment);
                $updatedTask->update($stored);
            }

            return response()->json([
                'success' => true,
                'message' => 'Задание успешно обновлено',
                'data' => $updatedTask,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении задания',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Удалить задание
     * DELETE /api/tasks/{id}
     */
    public function destroy(Task $task): JsonResponse
    {
        try {
            if ($task->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на удаление этого задания',
                ], 403);
            }

            $this->removeTaskAttachment($task->attachment_path);
            $this->taskService->deleteTask($task);

            return response()->json([
                'success' => true,
                'message' => 'Задание успешно удалено',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении задания',
            ], 500);
        }
    }

    /**
     * Получить статистику по заданию
     * GET /api/tasks/{id}/statistics
     */
    public function statistics(Task $task): JsonResponse
    {
        try {
            if ($task->teacher_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы не имеете прав на просмотр статистики',
                ], 403);
            }

            $stats = $this->taskService->getTaskStatistics($task);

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
     * Скачать файл задания
     * GET /api/tasks/{task}/attachment
     */
    public function downloadAttachment(Task $task)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Не авторизован',
                ], 401);
            }

            if ($user->isTeacher()) {
                if ($task->teacher_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Вы не имеете прав на скачивание этого файла',
                    ], 403);
                }
            } else {
                if (!$task->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Задание не активно',
                    ], 403);
                }

                if ($task->group_id) {
                    $inGroup = DB::table('group_student')
                        ->where('group_id', $task->group_id)
                        ->where('student_id', $user->id)
                        ->exists();
                    if (!$inGroup) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Вы не имеете прав на скачивание этого файла',
                        ], 403);
                    }
                }
            }

            if (!$task->attachment_path || !Storage::disk('local')->exists($task->attachment_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Файл не найден',
                ], 404);
            }

            $filename = $task->attachment_name ?: basename($task->attachment_path);
            return Storage::disk('local')->download($task->attachment_path, $filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при скачивании файла',
            ], 500);
        }
    }

    private function storeTaskAttachment(Task $task, \Illuminate\Http\UploadedFile $file): array
    {
        $originalName = $file->getClientOriginalName();
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $slug = Str::slug($baseName);
        $safeName = $slug !== '' ? $slug : Str::uuid()->toString();
        $filename = $extension ? $safeName . '.' . $extension : $safeName;

        $path = $file->storeAs('tasks/' . $task->id, $filename);

        return [
            'attachment_path' => $path,
            'attachment_name' => $originalName,
        ];
    }

    private function removeTaskAttachment(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    private function normalizeDueDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $date = Carbon::parse($value);
        if (preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $value)) {
            $date = $date->endOfDay();
        }

        return $date->toDateTimeString();
    }
}
