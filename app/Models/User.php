<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * User Model - представляет пользователя (педагога или студента)
 * 
 * Следует принципам SOLID:
 * - Single Responsibility: управляет только данными пользователя
 * - Open/Closed: открыт для расширения ролей
 * - Liskov Substitution: совместим с Authenticatable
 * - Interface Segregation: использует только необходимые трейты
 * - Dependency Inversion: зависит от абстракций (интерфейсов Laravel)
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Константы для ролей
     */
    const ROLE_TEACHER = 'teacher';
    const ROLE_STUDENT = 'student';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'bio',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Получить задания, созданные педагогом
     */
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'teacher_id');
    }

    /**
     * Получить сдачи студента
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id');
    }

    /**
     * Получить оценки, поставленные педагогом
     */
    public function givenGrades(): HasMany
    {
        return $this->hasMany(Grade::class, 'teacher_id');
    }

    /**
     * Получить группы, которые ведёт педагог
     */
    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'teacher_id');
    }

    /**
     * Проверить, является ли пользователь педагогом
     */
    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    /**
     * Проверить, является ли пользователь студентом
     */
    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    /**
     * Получить количество активных заданий (для студента)
     */
    public function getActiveTasksCount(): int
    {
        return Task::where('is_active', true)->count();
    }

    /**
     * Получить статистику студента
     */
    public function getStudentStats(): array
    {
        $submissions = $this->submissions()->with('grade')->get();
        
        $totalTasks = $submissions->count();
        $submittedTasks = $submissions->where('is_submitted', true)->count();
        $gradedTasks = $submissions->filter(fn($s) => $s->isGraded())->count();
        $totalGrade = $submissions->filter(fn($s) => $s->isGraded())
            ->sum(fn($s) => $s->grade->grade);
        
        return [
            'total_tasks' => $totalTasks,
            'submitted_tasks' => $submittedTasks,
            'graded_tasks' => $gradedTasks,
            'average_grade' => $gradedTasks > 0 ? round($totalGrade / $gradedTasks, 2) : 0,
        ];
    }
}
