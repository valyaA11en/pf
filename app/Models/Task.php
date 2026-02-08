<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Task Model - представляет учебное задание
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: отвечает только за данные задания
 * - Open/Closed: открыт для расширения (добавления новых отношений)
 * - Dependency Inversion: использует интерфейсы через Laravel контрактов
 */
class Task extends Model
{
    use HasFactory;

    /**
     * Массив, указывающий какие атрибуты могут быть заполнены
     */
    protected $fillable = [
        'teacher_id',
        'group_id',
        'title',
        'description',
        'instructions',
        'attachment_path',
        'attachment_name',
        'review_type',
        'rubric',
        'effort',
        'criteria',
        'due_date',
        'max_grade',
        'is_active',
    ];

    /**
     * Приведение типов атрибутов
     */
    protected $casts = [
        'due_date' => 'datetime',
        'is_active' => 'boolean',
        'max_grade' => 'integer',
        'effort' => 'integer',
        'criteria' => 'array',
    ];

    /**
     * Получить педагога, создавшего задание
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * РџРѕР»СѓС‡РёС‚СЊ РіСЂСѓРїРїСѓ, Рє РєРѕС‚РѕСЂРѕР№ РїСЂРёРІСЏР·Р°РЅРѕ Р·Р°РґР°РЅРёРµ
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Получить все сдачи по этому заданию
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Проверить, просрочено ли задание
     */
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast();
    }

    /**
     * Получить количество сданных работ
     */
    public function getSubmissionCount(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Получить количество оценённых работ
     */
    public function getGradedSubmissionCount(): int
    {
        return $this->submissions()
            ->whereNotNull('grade')
            ->count();
    }
}
