<?php

namespace App\Services\Contracts;

use App\Models\Grade;
use App\Models\Submission;

/**
 * GradeServiceInterface - контракт для сервиса оценок
 */
interface GradeServiceInterface
{
    /**
     * Создать оценку
     */
    public function createGrade(Submission $submission, array $data): Grade;

    /**
     * Обновить оценку
     */
    public function updateGrade(Grade $grade, array $data): Grade;

    /**
     * Удалить оценку
     */
    public function deleteGrade(Grade $grade): bool;

    /**
     * Получить статистику по заданию
     */
    public function getTaskStatistics(int $taskId): array;

    /**
     * Получить статистику по студенту
     */
    public function getStudentStatistics(int $studentId): array;

    /**
     * Получить агрегированные данные для страницы оценок
     */
    public function getGradesOverview(?int $teacherId = null, ?int $studentId = null): array;

    /**
     * Получить строки для экспорта оценок
     */
    public function getGradesExportRows(?int $teacherId = null, ?int $studentId = null): array;

    /**
     * Массовое создание/обновление оценок
     */
    public function bulkUpsertGrades(array $submissionIds, int $teacherId, ?float $grade, ?string $feedback): array;
}
