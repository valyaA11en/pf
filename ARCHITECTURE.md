# 🏗️ Архитектурная документация

## Обзор архитектуры приложения

Это приложение следует архитектурному паттерну **MVC (Model-View-Controller)** с четким разделением бизнес-логики в слое **Services**. Такой подход обеспечивает масштабируемость, тестируемость и поддержку кода.

## 📐 Слои приложения

### 1. **Слой Models (Модели данных)**

Папка: `app/Models/`

Модели представляют структуру данных и отношения между таблицами:

```php
// User.php - базовая модель пользователя
class User extends Authenticatable {
    - Может быть педагогом или студентом
    - Имеет отношения: createdTasks, submissions, givenGrades
    - Методы: isTeacher(), isStudent(), getStudentStats()
}

// Task.php - модель задания
class Task extends Model {
    - Создана педагогом
    - Имеет множество сдач (submissions)
    - Методы: isOverdue(), getSubmissionCount(), getGradedSubmissionCount()
}

// Submission.php - модель сдачи задания
class Submission extends Model {
    - Создана студентом по заданию
    - Может быть оценена (hasOne Grade)
    - Методы: isLate(), isGraded(), markAsSubmitted()
}

// Grade.php - модель оценки
class Grade extends Model {
    - Ставится педагогом за сдачу
    - Методы: getPercentage(), getLetterGrade(), isExcellent(), isFailing()
}
```

### 2. **Слой Services (Бизнес-логика)**

Папка: `app/Services/`

Сервисы содержат всю бизнес-логику приложения, разделённую по доменам:

```php
// TaskService implements TaskServiceInterface
- Управление жизненным циклом заданий
- createTask(), updateTask(), deleteTask()
- getActiveTasks(), getTeacherTasks()
- getTaskStatistics() - сложная бизнес-логика

// SubmissionService implements SubmissionServiceInterface
- Управление сдачами студентов
- createSubmission(), updateSubmission(), deleteSubmission()
- submitSubmission() - отправка на проверку
- getTaskSubmissions(), getStudentSubmissions()
- getLateSubmissionCount() - просроченные работы

// GradeService implements GradeServiceInterface
- Управление оценками и статистикой
- createGrade(), updateGrade(), deleteGrade()
- getTaskStatistics() - анализ оценок по заданию
- getStudentStatistics() - анализ оценок студента
- getGradeDistribution() - распределение оценок
```

#### Интерфейсы Services

Папка: `app/Services/Contracts/`

Каждому сервису соответствует интерфейс:

```php
// TaskServiceInterface
interface TaskServiceInterface {
    public function createTask(array $data): Task;
    public function updateTask(Task $task, array $data): Task;
    public function deleteTask(Task $task): bool;
    public function getActiveTasks();
    public function getTeacherTasks(int $teacherId);
}
```

Это обеспечивает:
- **Инверсию зависимостей** - классы зависят от интерфейсов, а не от конкретных реализаций
- **Легкость тестирования** - можно создавать моки интерфейсов
- **Гибкость** - легко менять реализацию, если понадобится

### 3. **Слой Controllers (API Endpoints)**

Папка: `app/Http/Controllers/Api/`

Контроллеры обрабатывают HTTP запросы и делегируют работу сервисам:

```php
// TaskController
- Получает HTTP запрос
- Валидирует данные
- Вызывает методы TaskService
- Возвращает JSON ответ

// SubmissionController
- Управляет сдачами через API
- Проверяет права доступа
- Делегирует работу SubmissionService

// GradeController
- Управляет оценками через API
- Обеспечивает статистику
- Делегирует работу GradeService

// AuthController
- Регистрация пользователей
- Аутентификация (login/logout)
- Генерация API токенов (Sanctum)
```

### 4. **Слой Routes (Маршруты)**

Файл: `routes/api.php`

Определяет все API endpoints и их обработчики:

```php
// Открытые endpoints (без аутентификации)
POST /api/register
POST /api/login

// Защищённые endpoints (требуют токена)
GET  /api/tasks                    // Список активных
GET  /api/tasks/{id}              // Одно задание
POST /api/tasks                    // Создать (педагог)
PUT  /api/tasks/{id}              // Обновить (педагог)
DELETE /api/tasks/{id}            // Удалить (педагог)

GET  /api/submissions/task/{id}    // По заданию
POST /api/submissions             // Создать черновик
POST /api/submissions/{id}/submit  // Отправить
GET  /api/grades/{id}             // Одна оценка
POST /api/grades                  // Создать (педагог)
```

### 5. **Слой Vue Components (Фронтенд)**

Папка: `resources/js/components/`

Vue компоненты для отображения UI и взаимодействия с API:

```vue
// AuthForm.vue
- Форма регистрации/входа
- Отправляет POST на /api/register или /api/login
- Сохраняет токен в localStorage

// TasksList.vue
- Список активных заданий
- Отправляет GET на /api/tasks
- Может создавать новые (для педагогов)

// StudentDashboard.vue
- Личный кабинет студента
- Отправляет GET на /api/submissions/student/{id}
- Отображает статистику и оценки
```

## 🎯 Применение SOLID принципов

### 1. Single Responsibility Principle (SRP)

**Каждый класс отвечает за одну задачу:**

```php
// ✅ Хорошо: TaskService отвечает только за задания
class TaskService implements TaskServiceInterface {
    public function createTask(array $data): Task { ... }
    public function getTaskStatistics(Task $task): array { ... }
}

// ❌ Плохо было бы:
class TaskAndSubmissionService {
    // Отвечает и за задания, и за сдачи
}
```

### 2. Open/Closed Principle (OCP)

**Классы открыты для расширения, закрыты для модификации:**

```php
// Интерфейс открыт для новых реализаций
interface TaskServiceInterface {
    public function createTask(array $data): Task;
}

// Можно создать новую реализацию без изменения кода
class CachedTaskService implements TaskServiceInterface {
    public function createTask(array $data): Task {
        // Кешированная реализация
    }
}
```

### 3. Liskov Substitution Principle (LSP)

**Подтипы должны быть совместимы с базовыми типами:**

```php
// User правильно наследует Authenticatable
class User extends Authenticatable {
    // Полностью совместим со всеми методами Authenticatable
}

// Можно использовать везде, где ожидается Authenticatable
$user = new User();
Auth::setUser($user); // Работает правильно
```

### 4. Interface Segregation Principle (ISP)

**Не заставляйте классы имплементировать ненужные методы:**

```php
// ✅ Правильно: отдельные интерфейсы для каждого сервиса
interface TaskServiceInterface {
    public function createTask(array $data): Task;
    // Только методы для работы с заданиями
}

interface SubmissionServiceInterface {
    public function submitSubmission(Submission $submission): bool;
    // Только методы для работы с сдачами
}

// ❌ Плохо было бы:
interface AllServicesInterface {
    public function createTask(...);
    public function submitSubmission(...);
    public function createGrade(...);
    // Класс должен имплементировать всё
}
```

### 5. Dependency Inversion Principle (DIP)

**Зависимости идут от низкоуровневых классов к высокоуровневым:**

```php
// ✅ Правильно: TaskController зависит от интерфейса
class TaskController extends Controller {
    public function __construct(TaskServiceInterface $taskService) {
        $this->taskService = $taskService;
    }
    
    public function store(Request $request) {
        $task = $this->taskService->createTask($request->validated());
    }
}

// Регистрируем в Service Provider
$this->app->bind(TaskServiceInterface::class, TaskService::class);

// ❌ Плохо было бы:
class TaskController {
    public function store(Request $request) {
        // Прямая зависимость от конкретного класса
        $taskService = new TaskService();
        $task = $taskService->createTask(...);
    }
}
```

## 🔄 Поток данных

### Создание задания (пример)

```
1. Vue Component (TasksList.vue)
   ├─ Пользователь заполняет форму
   └─ POST /api/tasks

2. API Route (routes/api.php)
   └─ POST /api/tasks → TaskController@store

3. TaskController
   ├─ Валидирует данные
   ├─ Проверяет права (только педагог)
   └─ $taskService->createTask($validated)

4. TaskService
   ├─ Создаёт объект Task
   ├─ Сохраняет в БД
   └─ Возвращает Task

5. TaskController
   └─ Возвращает JSON response

6. Vue Component
   ├─ Получает ответ
   ├─ Добавляет в список
   └─ Обновляет UI
```

### Сдача задания студентом

```
1. Vue Component (SubmissionForm.vue)
   ├─ Студент заполняет и отправляет работу
   └─ POST /api/submissions/{id}/submit

2. SubmissionController
   ├─ Проверяет, что это студент
   ├─ Проверяет, что это его сдача
   └─ $submissionService->submitSubmission($submission)

3. SubmissionService
   ├─ Вызывает $submission->markAsSubmitted()
   └─ Обновляет БД

4. Model (Submission)
   ├─ Устанавливает is_submitted = true
   ├─ Устанавливает submitted_at = now()
   └─ Сохраняет изменения

5. API Response
   └─ JSON с обновлёнными данными

6. Vue Component
   └─ Обновляет UI с новым статусом
```

## 💾 Структура БД

### Relationships (Отношения)

```
User (many)
  ├─ has many createdTasks → Task
  ├─ has many submissions → Submission (student_id)
  └─ has many givenGrades → Grade (teacher_id)

Task
  ├─ belongs to User (teacher)
  └─ has many Submissions

Submission
  ├─ belongs to Task
  ├─ belongs to User (student)
  └─ has one Grade

Grade
  ├─ belongs to Submission
  └─ belongs to User (teacher)
```

## 🧪 Тестируемость

Благодаря использованию интерфейсов, сервисы легко тестируются:

```php
// Тест для TaskService
class TaskServiceTest extends TestCase {
    public function test_create_task() {
        $service = new TaskService();
        $task = $service->createTask([
            'teacher_id' => 1,
            'title' => 'Test',
            'description' => 'Test description',
            'due_date' => now()->addDays(7),
            'max_grade' => 100,
        ]);
        
        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Test', $task->title);
    }
    
    // Можно использовать моки
    public function test_with_mock() {
        $mockService = Mockery::mock(TaskServiceInterface::class);
        $mockService
            ->shouldReceive('createTask')
            ->andReturn(new Task(['title' => 'Mocked']));
        
        $task = $mockService->createTask([]);
        $this->assertEquals('Mocked', $task->title);
    }
}
```

## 📦 Развёртывание

Структура Docker обеспечивает:
- **Изоляцию** - каждый сервис в своём контейнере
- **Масштабируемость** - можно добавлять реплики
- **Воспроизводимость** - одинаковое окружение везде

```yaml
Services:
- app (PHP-FPM)       # Приложение Laravel
- nginx               # Веб-сервер
- mysql               # База данных
- redis               # Кеш и очереди
- phpmyadmin          # Управление БД
```

## 🎓 Ключевые моменты архитектуры

1. **Чистая архитектура** - бизнес-логика не зависит от фреймворка
2. **Инверсия управления (IoC)** - Spring-подобный контейнер зависимостей
3. **Разделение ответственности** - каждый слой имеет свою задачу
4. **Тестируемость** - можно писать unit тесты для каждого компонента
5. **Масштабируемость** - легко добавлять новые функции
6. **Поддерживаемость** - код понятен и структурирован

---

**Версия**: 1.0.0  
**Дата**: 2026-01-30
