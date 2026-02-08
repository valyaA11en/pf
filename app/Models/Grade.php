<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Grade Model - представляет оценку за сданное задание
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: только управляет оценками
 * - Open/Closed: расширяем для добавления критериев оценивания
 */
class Grade extends Model
{
    use HasFactory;

    /**
     * Массив заполняемых атрибутов
     */
    protected $fillable = [
        'submission_id',
        'teacher_id',
        'grade',
        'feedback',
        'graded_at',
    ];

    /**
     * Приведение типов
     */
    protected $casts = [
        'graded_at' => 'datetime',
        'grade' => 'float',
    ];

    /**
     * Получить сдачу
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Получить педагога, поставившего оценку
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Получить процент от максимальной оценки
     */
    public function getPercentage(): float
    {
        $maxGrade = $this->submission->task->max_grade;
        return round(($this->grade / $maxGrade) * 100, 2);
    }

    /**
     * Получить буквенную оценку (A, B, C, D, F)
     */
    public function getLetterGrade(): string
    {
        $percentage = $this->getPercentage();

        if ($percentage >= 90) return 'A';
        if ($percentage >= 80) return 'B';
        if ($percentage >= 70) return 'C';
        if ($percentage >= 60) return 'D';
        return 'F';
    }

    /**
     * Проверить, это ли отличная оценка
     */
    public function isExcellent(): bool
    {
        return $this->getLetterGrade() === 'A';
    }

    /**
     * Проверить, это ли неудовлетворительная оценка
     */
    public function isFailing(): bool
    {
        return $this->getLetterGrade() === 'F';
    }
}
