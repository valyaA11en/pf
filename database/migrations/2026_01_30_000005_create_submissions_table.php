<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы сдач заданий (Submissions)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            // Внешний ключ к заданию
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            // Внешний ключ к студенту
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            // Путь к файлу (если есть)
            $table->string('file_path', 255)->nullable();
            // Содержание сдачи
            $table->longText('content')->nullable();
            // Время сдачи
            $table->dateTime('submitted_at')->nullable();
            // Комментарий педагога
            $table->text('teacher_comment')->nullable();
            // Реакция преподавателя (анимированная оценка)
            $table->string('teacher_reaction', 50)->nullable();
            // Была ли сдана работа
            $table->boolean('is_submitted')->default(false);
            // Временные метки
            $table->timestamps();

            // Уникальный индекс: одна сдача на студента за задание
            $table->unique(['task_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
