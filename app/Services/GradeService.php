<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\Task;
use App\Services\Contracts\GradeServiceInterface;
use Carbon\Carbon;

/**
 * GradeService - сервис для управления оценками
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: только управление оценками
 * - Open/Closed: легко расширяется новыми методами
 */
class GradeService implements GradeServiceInterface
{
    /**
     * Создать оценку
     */
    public function createGrade(Submission $submission, array $data): Grade
    {
        $grade = Grade::create([
            'submission_id' => $submission->id,
            'teacher_id' => $data['teacher_id'],
            'grade' => $data['grade'],
            'feedback' => $data['feedback'] ?? null,
            'graded_at' => Carbon::now(),
        ]);

        return $grade;
    }

    /**
     * Обновить оценку
     */
    public function updateGrade(Grade $grade, array $data): Grade
    {
        $grade->update([
            'grade' => $data['grade'] ?? $grade->grade,
            'feedback' => $data['feedback'] ?? $grade->feedback,
            'graded_at' => Carbon::now(),
        ]);

        return $grade;
    }

    /**
     * Удалить оценку
     */
    public function deleteGrade(Grade $grade): bool
    {
        return $grade->delete();
    }

    /**
     * Получить статистику по заданию
     */
    public function getTaskStatistics(int $taskId): array
    {
        $grades = Grade::whereHas('submission', fn($q) => $q->where('task_id', $taskId))
            ->get();

        $gradeValues = $grades->pluck('grade')->toArray();

        return [
            'total_graded' => $grades->count(),
            'average_grade' => count($gradeValues) > 0 ? round(array_sum($gradeValues) / count($gradeValues), 2) : 0,
            'highest_grade' => count($gradeValues) > 0 ? max($gradeValues) : 0,
            'lowest_grade' => count($gradeValues) > 0 ? min($gradeValues) : 0,
            'excellent_count' => $grades->filter(fn($g) => $g->isExcellent())->count(),
            'failing_count' => $grades->filter(fn($g) => $g->isFailing())->count(),
        ];
    }

    /**
     * Получить статистику по студенту
     */
    public function getStudentStatistics(int $studentId): array
    {
        $grades = Grade::whereHas('submission', fn($q) => $q->where('student_id', $studentId))
            ->get();

        $gradeValues = $grades->pluck('grade')->toArray();

        return [
            'total_grades' => $grades->count(),
            'average_grade' => count($gradeValues) > 0 ? round(array_sum($gradeValues) / count($gradeValues), 2) : 0,
            'highest_grade' => count($gradeValues) > 0 ? max($gradeValues) : 0,
            'lowest_grade' => count($gradeValues) > 0 ? min($gradeValues) : 0,
            'letter_average' => $this->getAverageLetterGrade($grades),
        ];
    }

    /**
     * Получить среднюю буквенную оценку
     */
    public function getAverageLetterGrade($grades): string
    {
        if ($grades->isEmpty()) {
            return 'N/A';
        }

        $percentages = $grades->map(fn($g) => $g->getPercentage())->toArray();
        $avgPercentage = array_sum($percentages) / count($percentages);

        if ($avgPercentage >= 90) return 'A';
        if ($avgPercentage >= 80) return 'B';
        if ($avgPercentage >= 70) return 'C';
        if ($avgPercentage >= 60) return 'D';
        return 'F';
    }

    /**
     * Получить распределение оценок в процентах
     */
    public function getGradeDistribution(int $taskId): array
    {
        $grades = Grade::whereHas('submission', fn($q) => $q->where('task_id', $taskId))
            ->get();

        $distribution = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
            'F' => 0,
        ];

        foreach ($grades as $grade) {
            $letterGrade = $grade->getLetterGrade();
            $distribution[$letterGrade]++;
        }

        $total = $grades->count();
        if ($total > 0) {
            foreach ($distribution as $key => $value) {
                $distribution[$key] = round(($value / $total) * 100, 2);
            }
        }

        return $distribution;
    }

    /**
     * Получить агрегированные данные для страницы оценок
     */
    public function getGradesOverview(?int $teacherId = null, ?int $studentId = null): array
    {
        $taskQuery = Task::query();
        $submissionQuery = Submission::query()->with(['student', 'grade', 'task']);

        if ($teacherId) {
            $taskQuery->where('teacher_id', $teacherId);
            $submissionQuery->whereHas('task', fn($q) => $q->where('teacher_id', $teacherId));
        }

        if ($studentId) {
            $submissionQuery->where('student_id', $studentId);
        }

        $submissions = $submissionQuery->orderBy('submitted_at', 'desc')->get();
        if ($teacherId || !$studentId) {
            $tasks = $taskQuery->orderBy('created_at', 'desc')->get();
        } else {
            $taskIds = $submissions->pluck('task_id')->unique()->values();
            $tasks = Task::whereIn('id', $taskIds)->orderBy('created_at', 'desc')->get();
        }

        $distribution = [
            ['grade' => '90-100', 'min' => 90, 'max' => 100],
            ['grade' => '80-89', 'min' => 80, 'max' => 89],
            ['grade' => '70-79', 'min' => 70, 'max' => 79],
            ['grade' => '60-69', 'min' => 60, 'max' => 69],
            ['grade' => '< 60', 'min' => 0, 'max' => 59],
        ];

        $grades = $submissions->pluck('grade')->filter();
        $distribution = collect($distribution)->map(function ($bucket) use ($grades) {
            $count = $grades->filter(fn($g) => $g->grade >= $bucket['min'] && $g->grade <= $bucket['max'])->count();
            return [
                'grade' => $bucket['grade'],
                'count' => $count,
            ];
        });

        $updatedAtCandidates = collect([
            $submissions->max('updated_at'),
            $grades->max('updated_at'),
            $tasks->max('updated_at'),
        ])
            ->map(function ($value) {
                if ($value instanceof Carbon) {
                    return $value;
                }
                if ($value instanceof \DateTimeInterface) {
                    return Carbon::instance($value);
                }
                if (is_string($value) && $value !== '') {
                    return Carbon::parse($value);
                }
                return null;
            })
            ->filter();

        return [
            'tasks' => $tasks,
            'submissions' => $submissions,
            'distribution' => $distribution,
            'meta' => [
                'updated_at' => $updatedAtCandidates->isEmpty() ? null : $updatedAtCandidates->max()->toIso8601String(),
                'total_submissions' => $submissions->count(),
            ],
        ];
    }

    /**
     * Подготовить данные для экспорта оценок
     */
    public function getGradesExportRows(?int $teacherId = null, ?int $studentId = null): array
    {
        $query = Submission::with(['student', 'task', 'grade', 'task.teacher'])
            ->orderBy('submitted_at', 'desc');

        if ($teacherId) {
            $query->whereHas('task', fn($q) => $q->where('teacher_id', $teacherId));
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        return $query->get()->map(function ($submission) {
            $student = $submission->student;
            $task = $submission->task;
            $grade = $submission->grade;

            return [
                'student_name' => $student?->name,
                'student_email' => $student?->email,
                'task_title' => $task?->title,
                'teacher_name' => $task?->teacher?->name,
                'grade' => $grade?->grade,
                'feedback' => $grade?->feedback,
                'submitted_at' => optional($submission->submitted_at)->toDateTimeString(),
                'graded_at' => optional($grade?->graded_at)->toDateTimeString(),
                'status' => $grade ? 'graded' : 'pending',
            ];
        })->toArray();
    }

    /**
     * Массовое создание/обновление оценок
     */
    public function bulkUpsertGrades(array $submissionIds, int $teacherId, ?float $grade, ?string $feedback): array
    {
        $submissions = Submission::with(['grade', 'task'])
            ->whereIn('id', $submissionIds)
            ->get();

        $foundIds = $submissions->pluck('id')->all();
        $missingIds = array_values(array_diff($submissionIds, $foundIds));

        $created = 0;
        $updated = 0;
        $skipped = $missingIds;

        foreach ($submissions as $submission) {
            if ($submission->task?->teacher_id !== $teacherId) {
                $skipped[] = $submission->id;
                continue;
            }

            $hasGrade = $submission->grade !== null;

            if ($hasGrade) {
                $payload = [];
                if ($grade !== null) {
                    $payload['grade'] = $grade;
                }
                if ($feedback !== null) {
                    $payload['feedback'] = $feedback;
                }

                if (empty($payload)) {
                    $skipped[] = $submission->id;
                    continue;
                }

                $this->updateGrade($submission->grade, $payload);
                $updated++;
                continue;
            }

            if ($grade === null) {
                $skipped[] = $submission->id;
                continue;
            }

            $this->createGrade($submission, [
                'teacher_id' => $teacherId,
                'grade' => $grade,
                'feedback' => $feedback,
            ]);
            $created++;
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ];
    }
}
