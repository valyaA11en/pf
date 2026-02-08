<?php

namespace App\Services;

use App\Models\Submission;
use App\Services\Contracts\SubmissionServiceInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * SubmissionService - сервис для управления сдачами заданий
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: только управление сдачами
 * - Dependency Inversion: реализует интерфейс
 */
class SubmissionService implements SubmissionServiceInterface
{
    /**
     * Создать новую сдачу
     */
    public function createSubmission(array $data): Submission
    {
        return Submission::create($data);
    }

    /**
     * Обновить сдачу
     */
    public function updateSubmission(Submission $submission, array $data): Submission
    {
        $submission->update($data);
        return $submission;
    }

    /**
     * Отправить сдачу (пометить как submitted)
     */
    public function submitSubmission(Submission $submission): bool
    {
        $submission->markAsSubmitted();
        return true;
    }

    /**
     * Получить сдачи по заданию
     */
    public function getTaskSubmissions(int $taskId): Collection
    {
        return Submission::where('task_id', $taskId)
            ->with(['student', 'grade', 'task'])
            ->orderBy('submitted_at', 'desc')
            ->get();
    }

    /**
     * Получить сдачи студента
     */
    public function getStudentSubmissions(int $studentId): Collection
    {
        return Submission::where('student_id', $studentId)
            ->with(['task', 'grade'])
            ->orderBy('submitted_at', 'desc')
            ->get();
    }

    /**
     * Получить невыполненные сдачи
     */
    public function getPendingSubmissions(): Collection
    {
        return Submission::where('is_submitted', false)
            ->with(['student', 'task'])
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Получить отправленные сдачи по заданиям педагога (обзор для быстрой проверки)
     */
    public function getTeacherSubmissionsOverview(int $teacherId): Collection
    {
        return Submission::where('is_submitted', true)
            ->whereHas('task', fn($q) => $q->where('teacher_id', $teacherId))
            ->with(['student', 'task', 'grade'])
            ->orderByDesc('submitted_at')
            ->get();
    }

    /**
     * Удалить сдачу
     */
    public function deleteSubmission(Submission $submission): bool
    {
        return $submission->delete();
    }

    /**
     * Получить сдачи в порядке срочности (просроченные первыми)
     */
    public function getSubmissionsByUrgency(int $taskId): Collection
    {
        return $this->getTaskSubmissions($taskId)
            ->sortBy(fn($s) => $s->isLate() ? 0 : 1);
    }

    /**
     * Получить кол-во просроченных сдач по заданию
     */
    public function getLateSubmissionCount(int $taskId): int
    {
        return $this->getTaskSubmissions($taskId)
            ->filter(fn($s) => $s->isLate())
            ->count();
    }
}
