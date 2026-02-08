<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ReactionController;
use App\Http\Controllers\Api\SubmissionController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

/**
 * API Routes - маршруты для REST API
 * 
 * Используются для взаимодействия между Vue.js фронтенд и Laravel бэкенд
 * Все маршруты защищены аутентификацией (Sanctum)
 */

// Маршруты для аутентификации (регистрация, вход, выход)
Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');

// Алиасы под фронтенд (/auth/*)
Route::prefix('auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/register-teacher', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');
});

// Защищённые маршруты (требуют аутентификации)
Route::middleware('auth:sanctum')->group(function () {
    // Получить текущего пользователя
    Route::get('/user', fn() => response()->json(auth()->user()));
    Route::put('/user', [\App\Http\Controllers\Api\AuthController::class, 'updateProfile']);

    // Account security
    Route::prefix('auth')->group(function () {
        Route::put('/password', [\App\Http\Controllers\Api\AuthController::class, 'changePassword']);
        Route::get('/sessions', [\App\Http\Controllers\Api\AuthController::class, 'sessions']);
        Route::delete('/sessions', [\App\Http\Controllers\Api\AuthController::class, 'revokeOtherSessions']);
        Route::delete('/sessions/{tokenId}', [\App\Http\Controllers\Api\AuthController::class, 'revokeSession']);
        Route::delete('/account', [\App\Http\Controllers\Api\AuthController::class, 'destroyAccount']);
    });

    // ===== ЗАДАНИЯ (Tasks) =====
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);  // Получить активные задания
        Route::get('/{task}', [TaskController::class, 'show']);  // Получить одно задание
        Route::get('/{task}/statistics', [TaskController::class, 'statistics']);  // Статистика задания
        Route::get('/{task}/attachment', [TaskController::class, 'downloadAttachment']);  // Скачать файл задания
        Route::get('/teacher/{teacherId}', [TaskController::class, 'teacherTasks']);  // Задания педагога
        
        // Только для педагогов
        Route::post('/', [TaskController::class, 'store']);  // Создать задание
        Route::put('/{task}', [TaskController::class, 'update']);  // Обновить задание
        Route::delete('/{task}', [TaskController::class, 'destroy']);  // Удалить задание
    });

    // ===== СДАЧИ (Submissions) =====
    Route::prefix('submissions')->group(function () {
        Route::get('/overview', [SubmissionController::class, 'overview']);  // Обзор сдач педагога
        Route::get('/{submission}', [SubmissionController::class, 'show']);  // Получить сдачу
        Route::get('/{submission}/download', [SubmissionController::class, 'download']);  // Скачать прикрепленный файл
        Route::get('/task/{taskId}', [SubmissionController::class, 'byTask']);  // Сдачи по заданию
        Route::get('/student/{studentId}', [SubmissionController::class, 'byStudent']);  // Сдачи студента
        
        // Сообщения в сдачах
        Route::get('/{submission}/messages', [MessageController::class, 'bySubmission']);  // Получить сообщения
        Route::post('/{submission}/messages', [MessageController::class, 'store']);  // Создать сообщение
        Route::put('/{submission}/grade', [SubmissionController::class, 'grade']);  // Оценить сдачу (legacy API)
        
        // Только для студентов
        Route::post('/', [SubmissionController::class, 'store']);  // Создать сдачу (черновик)
        Route::put('/{submission}', [SubmissionController::class, 'update']);  // Обновить черновик
        Route::post('/{submission}/submit', [SubmissionController::class, 'submit']);  // Отправить сдачу
        Route::delete('/{submission}', [SubmissionController::class, 'destroy']);  // Удалить черновик
    });

    // ===== РЕАКЦИИ ПРЕПОДАВАТЕЛЯ =====
    Route::post('/submissions/{submission}/reaction', [ReactionController::class, 'setReaction']);

    // ===== ЧАТЫ / КОНВЕРСАЦИИ =====
    Route::prefix('conversations')->group(function () {
        Route::get('/', [ConversationController::class, 'index']);
        Route::get('/{submission}/messages', [ConversationController::class, 'messages']);
        Route::post('/{submission}/messages', [ConversationController::class, 'storeMessage']);
        Route::post('/', [ConversationController::class, 'createConversation']);
    });

    // ===== ОЦЕНКИ (Grades) =====
    Route::prefix('grades')->group(function () {
        Route::get('/overview', [GradeController::class, 'overview']);  // Агрегированные данные оценок
        Route::get('/export', [GradeController::class, 'export']);  // Экспорт оценок
        Route::post('/bulk', [GradeController::class, 'bulkUpdate']);  // Массовое обновление оценок
        Route::get('/{grade}', [GradeController::class, 'show']);  // Получить оценку
        Route::get('/statistics/task/{taskId}', [GradeController::class, 'taskStatistics']);  // Статистика по заданию
        Route::get('/statistics/student/{studentId}', [GradeController::class, 'studentStatistics']);  // Статистика студента
        Route::get('/distribution/{taskId}', [GradeController::class, 'gradeDistribution']);  // Распределение оценок
        
        // Только для педагогов
        Route::post('/', [GradeController::class, 'store']);  // Создать оценку
        Route::put('/{grade}', [GradeController::class, 'update']);  // Обновить оценку
        Route::delete('/{grade}', [GradeController::class, 'destroy']);  // Удалить оценку
    });

    // ===== ГРУППЫ =====
    Route::prefix('groups')->group(function () {
        Route::get('/', [GroupController::class, 'index']);
        Route::get('/{group}', [GroupController::class, 'show']);
        Route::post('/', [GroupController::class, 'store']);
        Route::put('/{group}', [GroupController::class, 'update']);
        Route::delete('/{group}', [GroupController::class, 'destroy']);
        Route::post('/{group}/students', [GroupController::class, 'addStudent']);
    });

    // ===== АНАЛИТИКА =====
    Route::prefix('analytics')->group(function () {
        Route::get('/dashboard', [AnalyticsController::class, 'dashboard']);
        Route::get('/submissions', [AnalyticsController::class, 'submissions']);
        Route::get('/grades', [AnalyticsController::class, 'grades']);
    });

    // ===== СООБЩЕНИЯ (Messages) =====
    Route::prefix('messages')->group(function () {
        Route::delete('/{message}', [MessageController::class, 'destroy']);  // Удалить сообщение
    });
});
