<?php

namespace App\Services\Contracts;

use App\Models\Task;

/**
 * TaskServiceInterface - контракт для сервиса управления заданиями
 * 
 * Следует принципу Interface Segregation из SOLID:
 * - Клиенты зависят только от методов, которые им нужны
 * - Упрощает тестирование через моки
 * - Позволяет легко менять реализацию
 */
interface TaskServiceInterface
{
    /**
     * Создать новое задание
     */
    public function createTask(array $data): Task;

    /**
     * Обновить задание
     */
    public function updateTask(Task $task, array $data): Task;

    /**
     * Удалить задание
     */
    public function deleteTask(Task $task): bool;

    /**
     * Получить активные задания
     */
    public function getActiveTasks();

    /**
     * Получить задания педагога
     */
    public function getTeacherTasks(int $teacherId);
}
