<?php

namespace App\Services;

use App\Models\Task;
use App\Services\Contracts\TaskServiceInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * TaskService - реализация сервиса для управления заданиями
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: только управление заданиями
 * - Open/Closed: открыт для расширения (добавления методов)
 * - Dependency Inversion: зависит от интерфейса TaskServiceInterface
 */
class TaskService implements TaskServiceInterface
{
    /**
     * Создать новое задание
     */
    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    /**
     * Обновить задание
     */
    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    /**
     * Удалить задание
     */
    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }

    /**
     * Получить активные задания
     */
    public function getActiveTasks(): Collection
    {
        return Task::where('is_active', true)
            ->where('due_date', '>=', now())
            ->with(['teacher', 'group'])
            ->orderBy('due_date')
            ->get();
    }

    /**
     * Получить задания педагога
     */
    public function getTeacherTasks(int $teacherId): Collection
    {
        return Task::where('teacher_id', $teacherId)
            ->with(['submissions', 'submissions.student', 'submissions.grade', 'group'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Получить просроченные задания
     */
    public function getOverdueTasks(): Collection
    {
        return Task::where('due_date', '<', now())
            ->where('is_active', true)
            ->with('teacher')
            ->get();
    }

    /**
     * Получить статистику по заданию
     */
    public function getTaskStatistics(Task $task): array
    {
        $submissions = $task->submissions;
        $totalStudents = \App\Models\User::where('role', 'student')->count();

        return [
            'total_submissions' => $submissions->count(),
            'submitted_count' => $submissions->where('is_submitted', true)->count(),
            'graded_count' => $submissions->filter(fn($s) => $s->isGraded())->count(),
            'total_students' => $totalStudents,
            'submission_rate' => round(($submissions->where('is_submitted', true)->count() / $totalStudents) * 100, 2),
            'average_grade' => $submissions->filter(fn($s) => $s->isGraded())->avg(fn($s) => $s->grade->grade),
        ];
    }

    /**
     * Деактивировать задание
     */
    public function deactivateTask(Task $task): Task
    {
        return $this->updateTask($task, ['is_active' => false]);
    }
}
