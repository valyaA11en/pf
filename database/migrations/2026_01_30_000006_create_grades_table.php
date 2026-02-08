<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы оценок (Grades)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            // Внешний ключ к сдаче
            $table->foreignId('submission_id')->constrained('submissions')->onDelete('cascade');
            // Внешний ключ к педагогу
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            // Оценка
            $table->float('grade');
            // Обратная связь/комментарий
            $table->text('feedback')->nullable();
            // Время оценивания
            $table->dateTime('graded_at')->nullable();
            // Временные метки
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
