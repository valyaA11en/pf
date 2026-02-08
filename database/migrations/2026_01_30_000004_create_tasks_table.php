<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы заданий (Tasks)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Внешний ключ к педагогу
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            // Заголовок задания
            $table->string('title', 255);
            // Описание
            $table->text('description');
            // Инструкции по выполнению
            $table->text('instructions')->nullable();
            // Срок сдачи
            $table->dateTime('due_date');
            // Максимальная оценка
            $table->unsignedInteger('max_grade')->default(100);
            // Активность задания
            $table->boolean('is_active')->default(true);
            // Временные метки
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
