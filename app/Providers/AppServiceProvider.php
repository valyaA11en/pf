<?php

namespace App\Providers;

use App\Services\Contracts\GradeServiceInterface;
use App\Services\Contracts\SubmissionServiceInterface;
use App\Services\Contracts\TaskServiceInterface;
use App\Services\GradeService;
use App\Services\SubmissionService;
use App\Services\TaskService;
use Illuminate\Support\ServiceProvider;

/**
 * AppServiceProvider - регистрирует сервисы в контейнере
 * 
 * Следует принципам Dependency Injection:
 * - Все зависимости регистрируются здесь
 * - Контейнер автоматически внедряет нужные сервисы
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Регистрация сервисов с их интерфейсами (Binding)
        $this->app->bind(TaskServiceInterface::class, TaskService::class);
        $this->app->bind(SubmissionServiceInterface::class, SubmissionService::class);
        $this->app->bind(GradeServiceInterface::class, GradeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
