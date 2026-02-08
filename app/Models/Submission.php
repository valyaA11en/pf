<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * Submission Model - представляет сдачу задания студентом
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: отвечает за данные сдачи
 * - Interface Segregation: выполняет только свою ответственность
 */
class Submission extends Model
{
    use HasFactory;

    /**
     * Массив заполняемых атрибутов
     */
    protected $fillable = [
        'task_id',
        'student_id',
        'file_path',
        'content',
        'submitted_at',
        'teacher_comment',
        'teacher_reaction',
        'is_submitted',
    ];

    /**
     * Приведение типов
     */
    protected $casts = [
        'submitted_at' => 'datetime',
        'is_submitted' => 'boolean',
    ];

    /**
     * Дополнительные вычисляемые поля для API
     */
    protected $appends = [
        'is_late',
        'late_by_hours',
        'late_by_minutes',
    ];

    /**
     * Получить сообщения чата по сдаче
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Получить последнее сообщение в диалоге
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)
            ->latestOfMany()
            ->select([
                'messages.id',
                'messages.submission_id',
                'messages.user_id',
                'messages.content',
                'messages.created_at',
            ]);
    }

    /**
     * Получить задание
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Получить студента
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Получить оценку
     */
    public function grade(): HasOne
    {
        return $this->hasOne(Grade::class);
    }

    /**
     * Проверить, просрочена ли сдача
     */
    public function isLate(): bool
    {
        return $this->submitted_at && 
               $this->task->due_date && 
               $this->submitted_at->isAfter($this->task->due_date);
    }

    public function getIsLateAttribute(): bool
    {
        return $this->isLate();
    }

    public function getLateByHoursAttribute(): ?int
    {
        return $this->getDelayInHours();
    }

    public function getLateByMinutesAttribute(): ?int
    {
        if (!$this->isLate()) {
            return null;
        }

        return (int) $this->submitted_at->diffInMinutes($this->task->due_date);
    }

    /**
     * Получить время задержки в часах
     */
    public function getDelayInHours(): ?int
    {
        if (!$this->isLate()) {
            return null;
        }

        return (int)$this->submitted_at->diffInHours($this->task->due_date);
    }

    /**
     * Проверить, оценена ли работа
     */
    public function isGraded(): bool
    {
        return $this->grade()->exists();
    }

    /**
     * Пометить как отправленную
     */
    public function markAsSubmitted(): void
    {
        $this->update([
            'is_submitted' => true,
            'submitted_at' => Carbon::now(),
        ]);
    }
}
