<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Group;
use App\Models\Message;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->truncateTables();
        Storage::disk('local')->deleteDirectory('submissions');

        // Teachers
        $teacher1 = User::create([
            'name' => 'Иван Петров',
            'email' => 'ivan.petrov@school.ru',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'bio' => 'Преподаватель информатики и проектных дисциплин.',
            'is_active' => true,
        ]);

        $teacher2 = User::create([
            'name' => 'Мария Сидорова',
            'email' => 'maria.sidorova@school.ru',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'bio' => 'Учитель литературы и коммуникации.',
            'is_active' => true,
        ]);

        // Students
        $students = collect([
            ['name' => 'Анна Орлова', 'email' => 'anna.orlova@school.ru'],
            ['name' => 'Кирилл Смирнов', 'email' => 'kirill.smirnov@school.ru'],
            ['name' => 'Марина Трофимова', 'email' => 'marina.trofimova@school.ru'],
            ['name' => 'Алексей Нестеров', 'email' => 'alexey.nesterov@school.ru'],
            ['name' => 'Екатерина Павлова', 'email' => 'ekaterina.pavlova@school.ru'],
            ['name' => 'Илья Фомин', 'email' => 'ilya.fomin@school.ru'],
            ['name' => 'София Зайцева', 'email' => 'sofia.zayceva@school.ru'],
            ['name' => 'Денис Лебедев', 'email' => 'denis.lebedev@school.ru'],
        ])->map(function ($student) {
            return User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'bio' => 'Учусь и выполняю задания в портале.',
                'is_active' => true,
            ]);
        });

        // Groups
        $group1 = Group::create([
            'teacher_id' => $teacher1->id,
            'name' => '10 «А»',
            'subject' => 'Информатика',
            'year' => '10 класс',
            'room' => '201',
            'start_time' => '09:00',
            'end_time' => '09:45',
            'days_per_week' => 3,
            'is_active' => true,
        ]);

        $group2 = Group::create([
            'teacher_id' => $teacher1->id,
            'name' => '11 «Б»',
            'subject' => 'Проектная деятельность',
            'year' => '11 класс',
            'room' => '305',
            'start_time' => '10:00',
            'end_time' => '10:45',
            'days_per_week' => 2,
            'is_active' => true,
        ]);

        $group3 = Group::create([
            'teacher_id' => $teacher2->id,
            'name' => 'Литература 9 «В»',
            'subject' => 'Литература',
            'year' => '9 класс',
            'room' => '112',
            'start_time' => '12:15',
            'end_time' => '13:00',
            'days_per_week' => 2,
            'is_active' => true,
        ]);

        $group1->students()->attach($students->take(4)->pluck('id'));
        $group2->students()->attach($students->slice(4, 4)->pluck('id'));
        $group3->students()->attach($students->slice(2, 4)->pluck('id'));

        // Tasks
        $task1 = Task::create([
            'teacher_id' => $teacher1->id,
            'group_id' => $group1->id,
            'title' => 'Введение в PHP',
            'description' => 'Создать простое приложение на PHP, которое выводит таблицу умножения.',
            'instructions' => '1. Используйте циклы for. 2. Добавьте базовую стилизацию.',
            'review_type' => 'Ручная проверка',
            'rubric' => 'Стандартная',
            'effort' => 2,
            'criteria' => ['analysis', 'structure'],
            'due_date' => now()->addDays(7),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $task2 = Task::create([
            'teacher_id' => $teacher1->id,
            'group_id' => $group2->id,
            'title' => 'Laravel Models и Relations',
            'description' => 'Создать приложение для управления блогом с постами и комментариями.',
            'instructions' => 'Опишите модель данных и связи, приложите ER-диаграмму.',
            'review_type' => 'Ручная проверка',
            'rubric' => 'Проектная',
            'effort' => 4,
            'criteria' => ['analysis', 'structure', 'sources'],
            'due_date' => now()->addDays(12),
            'max_grade' => 120,
            'is_active' => true,
        ]);

        $task3 = Task::create([
            'teacher_id' => $teacher2->id,
            'group_id' => $group3->id,
            'title' => 'Анализ литературного героя',
            'description' => 'Напишите развернутый анализ персонажа и аргументируйте выводы.',
            'instructions' => 'Объем 2-3 страницы, используйте 2-3 цитаты.',
            'review_type' => 'Быстрая проверка',
            'rubric' => 'Стандартная',
            'effort' => 3,
            'criteria' => ['analysis', 'original'],
            'due_date' => now()->addDays(5),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $task4 = Task::create([
            'teacher_id' => $teacher1->id,
            'group_id' => null,
            'title' => 'Общее задание по порталу',
            'description' => 'Короткий отчет о проделанной работе.',
            'instructions' => 'Опишите ключевые шаги и сложности.',
            'review_type' => 'Ручная проверка',
            'rubric' => 'Стандартная',
            'effort' => 1,
            'criteria' => ['structure'],
            'due_date' => now()->addDays(3),
            'max_grade' => 50,
            'is_active' => true,
        ]);

        $this->seedSubmissionsForTask($task1, $teacher1, $group1->students()->get(), true);
        $this->seedSubmissionsForTask($task2, $teacher1, $group2->students()->get(), false);
        $this->seedSubmissionsForTask($task3, $teacher2, $group3->students()->get(), true);
        $this->seedSubmissionsForTask($task4, $teacher1, $students, false);
    }

    private function seedSubmissionsForTask(Task $task, User $teacher, $students, bool $withFiles): void
    {
        foreach ($students as $index => $student) {
            $isSubmitted = $index % 3 !== 0;
            $submission = Submission::create([
                'task_id' => $task->id,
                'student_id' => $student->id,
                'content' => $isSubmitted ? 'Черновик/ответ студента на задание.' : null,
                'submitted_at' => $isSubmitted ? now()->subDays(rand(0, 4)) : null,
                'teacher_comment' => null,
                'teacher_reaction' => $isSubmitted ? ($index % 2 === 0 ? 'fire5' : null) : null,
                'is_submitted' => $isSubmitted,
            ]);

            if ($withFiles && $isSubmitted) {
                $filename = 'submission-' . $submission->id . '.txt';
                $path = 'submissions/' . $submission->id . '/' . $filename;
                Storage::disk('local')->put($path, 'Пример файла для сдачи №' . $submission->id);
                $submission->update(['file_path' => $path]);
            }

            if ($isSubmitted && $index % 2 === 1) {
                $maxGrade = max(1, (int) $task->max_grade);
                $minGrade = min(70, $maxGrade);
                Grade::create([
                    'submission_id' => $submission->id,
                    'teacher_id' => $teacher->id,
                    'grade' => rand($minGrade, $maxGrade),
                    'feedback' => 'Хороший результат, есть потенциал улучшить структуру.',
                    'graded_at' => now()->subDays(rand(0, 2)),
                ]);
            }

            if ($isSubmitted) {
                Message::create([
                    'submission_id' => $submission->id,
                    'user_id' => $student->id,
                    'content' => 'Здравствуйте! Прикрепляю свою работу.',
                    'type' => 'text',
                ]);

                Message::create([
                    'submission_id' => $submission->id,
                    'user_id' => $teacher->id,
                    'content' => 'Спасибо! Проверю и дам обратную связь.',
                    'type' => 'feedback',
                ]);
            }
        }
    }

    private function truncateTables(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }

        DB::table('messages')->truncate();
        DB::table('grades')->truncate();
        DB::table('submissions')->truncate();
        DB::table('tasks')->truncate();
        DB::table('group_student')->truncate();
        DB::table('groups')->truncate();
        DB::table('personal_access_tokens')->truncate();
        DB::table('users')->truncate();

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
}
