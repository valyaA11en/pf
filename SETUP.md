# 📚 Портфолио Портал Педагога

Полнофункциональное веб-приложение для управления учебными заданиями, разработанное на **Laravel 12** + **Vue.js 3** с соблюдением архитектурных принципов **ООП** и **SOLID**.

## 🎯 Функциональность

### Для Педагогов
- ✅ Создание и управление учебными заданиями
- ✅ Просмотр сдач студентов
- ✅ Оценивание работ с комментариями
- ✅ Статистика по заданиям и студентам
- ✅ Отслеживание процентов выполнения

### Для Студентов
- ✅ Просмотр активных заданий
- ✅ Создание и редактирование черновиков
- ✅ Отправка готовых работ
- ✅ Просмотр полученных оценок и комментариев
- ✅ Отслеживание личной статистики

### Общее
- ✅ Система регистрации и аутентификации (Sanctum)
- ✅ Разграничение доступа по ролям
- ✅ REST API
- ✅ Отзывчивый интерфейс

## 🏗️ Архитектура и SOLID Принципы

### Структура проекта
```
app/
├── Models/                 # Модели данных (Task, Submission, Grade, User)
├── Services/              # Бизнес-логика (сервисы)
│   ├── Contracts/         # Интерфейсы для инверсии зависимостей
│   ├── TaskService.php
│   ├── SubmissionService.php
│   └── GradeService.php
├── Http/
│   └── Controllers/
│       └── Api/           # REST API контроллеры
│           ├── AuthController.php
│           ├── TaskController.php
│           ├── SubmissionController.php
│           └── GradeController.php
└── Providers/             # Service Providers для DI контейнера
```

### Применённые SOLID принципы

#### 1. **Single Responsibility Principle (SRP)**
- Каждый класс отвечает за одно
- `TaskService` - только управление заданиями
- `SubmissionService` - только управление сдачами
- `GradeService` - только управление оценками

```php
// TaskService отвечает только за задания
public function createTask(array $data): Task { ... }
public function updateTask(Task $task, array $data): Task { ... }
```

#### 2. **Open/Closed Principle (OCP)**
- Классы открыты для расширения, но закрыты для модификации
- Используются интерфейсы для создания новых реализаций

```php
interface TaskServiceInterface {
    public function createTask(array $data): Task;
    public function updateTask(Task $task, array $data): Task;
}
```

#### 3. **Liskov Substitution Principle (LSP)**
- Можно заменять реализацию на другую без нарушения функциональности
- User наследует Authenticatable и полностью совместим

#### 4. **Interface Segregation Principle (ISP)**
- Клиенты зависят только от методов, которые им нужны
- Отдельные интерфейсы для каждого сервиса

```php
interface TaskServiceInterface { ... }
interface SubmissionServiceInterface { ... }
interface GradeServiceInterface { ... }
```

#### 5. **Dependency Inversion Principle (DIP)**
- Высокоуровневые модули зависят от абстракций, а не от деталей
- Service Provider регистрирует все зависимости

```php
// AppServiceProvider
$this->app->bind(TaskServiceInterface::class, TaskService::class);
$this->app->bind(SubmissionServiceInterface::class, SubmissionService::class);
```

## 🚀 Начало работы

### Требования
- Docker & Docker Compose
- Git
- PHP 8.2+ (для локальной разработки без Docker)

### Установка с Docker

#### 1. Клонируйте репозиторий
```bash
git clone <repo-url>
cd portfolio
```

#### 2. Создайте .env файл
```bash
cp .env.example .env
```

#### 3. Обновите переменные окружения
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=portfolio_db
DB_USERNAME=portfolio_user
DB_PASSWORD=portfolio_password
```

#### 4. Запустите Docker контейнеры
```bash
docker-compose up -d
```

#### 5. Выполните миграции
```bash
docker-compose exec app php artisan migrate
```

#### 6. Создайте тестовые данные (опционально)
```bash
docker-compose exec app php artisan tinker

# Затем в tinker:
$user = App\Models\User::create([
    'name' => 'Test Teacher',
    'email' => 'teacher@test.com',
    'password' => Hash::make('password'),
    'role' => 'teacher',
    'is_active' => true,
]);

$user2 = App\Models\User::create([
    'name' => 'Test Student',
    'email' => 'student@test.com',
    'password' => Hash::make('password'),
    'role' => 'student',
    'is_active' => true,
]);
```

#### 7. Доступ к приложению
- **Приложение**: http://localhost
- **phpMyAdmin**: http://localhost:8080 (user: root, password: root_password)

### Локальная установка без Docker

#### 1. Установите зависимости PHP
```bash
composer install
```

#### 2. Установите зависимости JavaScript
```bash
npm install
```

#### 3. Создайте .env файл и ключ приложения
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. Настройте БД и миграции
```bash
php artisan migrate
```

#### 5. Запустите dev сервер
```bash
php artisan serve
npm run dev
```

## 📚 API Документация

### Аутентификация
```
POST /api/register
POST /api/login
POST /api/logout
```

### Задания
```
GET    /api/tasks                      # Все активные задания
GET    /api/tasks/{id}                 # Одно задание
GET    /api/tasks/teacher/{id}         # Задания педагога
POST   /api/tasks                      # Создать (только педагог)
PUT    /api/tasks/{id}                 # Обновить (только педагог)
DELETE /api/tasks/{id}                 # Удалить (только педагог)
GET    /api/tasks/{id}/statistics      # Статистика
```

### Сдачи
```
GET    /api/submissions/{id}           # Одна сдача
GET    /api/submissions/task/{id}      # По заданию
GET    /api/submissions/student/{id}   # По студенту
POST   /api/submissions                # Создать черновик
PUT    /api/submissions/{id}           # Обновить черновик
POST   /api/submissions/{id}/submit    # Отправить
DELETE /api/submissions/{id}           # Удалить черновик
```

### Оценки
```
GET    /api/grades/{id}                # Одна оценка
GET    /api/grades/statistics/task/{id}       # По заданию
GET    /api/grades/statistics/student/{id}    # По студенту
GET    /api/grades/distribution/{id}  # Распределение оценок
POST   /api/grades                     # Создать (только педагог)
PUT    /api/grades/{id}                # Обновить (только педагог)
DELETE /api/grades/{id}                # Удалить (только педагог)
```

## 🛠️ Технологический стек

### Backend
- **Laravel 12** - PHP фреймворк
- **Laravel Sanctum** - API аутентификация
- **MySQL 8.0** - База данных
- **Redis** - Кеширование и очереди

### Frontend
- **Vue.js 3** - JS фреймворк
- **Axios** - HTTP клиент
- **Vite** - Build инструмент

### DevOps
- **Docker** - Контейнеризация
- **Docker Compose** - Оркестрация
- **Nginx** - Веб-сервер
- **PHP-FPM** - PHP процесс-менеджер

## 📁 Структура БД

### Users
```
id, name, email, password, role (teacher|student), is_active, timestamps
```

### Tasks
```
id, teacher_id (FK), title, description, instructions, due_date, max_grade, is_active, timestamps
```

### Submissions
```
id, task_id (FK), student_id (FK), file_path, content, submitted_at, teacher_comment, is_submitted, timestamps
```

### Grades
```
id, submission_id (FK), teacher_id (FK), grade, feedback, graded_at, timestamps
```

## 📝 Примеры использования

### Для развёртывания на продакшене

```bash
# Сборка и запуск
docker-compose -f docker-compose.yml up -d

# Миграции
docker-compose exec app php artisan migrate --force

# Оптимизация
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# Очистка логов (опционально)
docker-compose exec app php artisan log:clear
```

## 🔒 Безопасность

- ✅ Хеширование паролей (Bcrypt)
- ✅ CSRF защита
- ✅ XSS защита
- ✅ SQL инъекции защита (ORM)
- ✅ Разграничение доступа по ролям
- ✅ Sanctum API tokens

## 🧪 Тестирование

```bash
# Запуск тестов (если сконфигурированы)
docker-compose exec app php artisan test

# С покрытием кода
docker-compose exec app php artisan test --coverage
```

## 📄 Лицензия

MIT License - свободна для использования в образовательных целях.

## 👥 Автор

Разработано с соблюдением лучших практик ООП и SOLID принципов.

---

**Версия**: 1.0.0  
**Последнее обновление**: 2026-01-30
