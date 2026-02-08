<?php

namespace App\Services\Contracts;

use App\Models\Submission;

/**
 * SubmissionServiceInterface - контракт для сервиса управления сдачами
 */
interface SubmissionServiceInterface
{
    /**
     * Создать новую сдачу
     */
    public function createSubmission(array $data): Submission;

    /**
     * Обновить сдачу
     */
    public function updateSubmission(Submission $submission, array $data): Submission;

    /**
     * Отправить сдачу
     */
    public function submitSubmission(Submission $submission): bool;

    /**
     * Получить сдачи по заданию
     */
    public function getTaskSubmissions(int $taskId);

    /**
     * Получить сдачи студента
     */
    public function getStudentSubmissions(int $studentId);

    /**
     * Получить невыполненные сдачи
     */
    public function getPendingSubmissions();

    /**
     * Получить отправленные сдачи по заданиям педагога (обзор для быстрой проверки)
     */
    public function getTeacherSubmissionsOverview(int $teacherId);
}
