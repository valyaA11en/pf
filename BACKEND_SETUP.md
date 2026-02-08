# 🚀 Backend API Setup Guide

**Версия**: 2.0  
**Статус**: Ready for Implementation  
**Дата**: 31 января 2026 г.

---

## 📋 Содержание

1. [Обзор](#обзор)
2. [Requirements](#требования)
3. [Setup](#установка)
4. [Database](#база-данных)
5. [API Endpoints](#api-endpoints)
6. [Testing](#тестирование)
7. [Deployment](#развёртывание)

---

## 🎯 Обзор

Backend построен на **Laravel 12** с использованием:
- **Laravel Sanctum** - API authentication
- **MySQL 8.0** - Database
- **Redis 7** - Cache
- **Docker Compose** - Containerization

---

## 📦 Требования

### Уже установлено:
- ✅ PHP 8.2+ (в Docker контейнере)
- ✅ Laravel 12
- ✅ MySQL 8.0
- ✅ Redis 7
- ✅ Composer
- ✅ Docker & Docker Compose

### Проверка:
```bash
docker ps
# Должны быть видны 5 контейнеров:
# - portfolio_app (Laravel)
# - portfolio_mysql (MySQL)
# - portfolio_redis (Redis)
# - portfolio_nginx (Nginx)
# - portfolio_phpmyadmin (PhpMyAdmin)
```

---

## ⚙️ Установка

### 1. Инициализация Laravel приложения

```bash
# Войти в контейнер приложения
docker-compose exec app bash

# Установить зависимости
composer install

# Создать .env файл
cp .env.example .env

# Сгенерировать ключ приложения
php artisan key:generate

# Сгенерировать Sanctum keys
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 2. Миграции базы данных

```bash
# В контейнере app
php artisan migrate

# Если нужны seeds
php artisan db:seed
```

### 3. Кэш

```bash
# Очистить все кэши
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## 🗄️ База данных

### Таблицы для создания

#### 1. Users (Пользователи)
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
  subject VARCHAR(100),
  experience INT,
  school VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### 2. Groups (Группы)
```sql
CREATE TABLE groups (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  teacher_id BIGINT NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### 3. Group Members
```sql
CREATE TABLE group_members (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  group_id BIGINT NOT NULL,
  student_id BIGINT NOT NULL,
  joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY (group_id, student_id)
);
```

#### 4. Tasks (Задания)
```sql
CREATE TABLE tasks (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  teacher_id BIGINT NOT NULL,
  group_id BIGINT,
  deadline DATETIME,
  max_points INT DEFAULT 100,
  file_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE SET NULL
);
```

#### 5. Submissions (Сдачи)
```sql
CREATE TABLE submissions (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  task_id BIGINT NOT NULL,
  student_id BIGINT NOT NULL,
  file_path VARCHAR(255),
  status ENUM('submitted', 'graded', 'late') DEFAULT 'submitted',
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### 6. Grades (Оценки)
```sql
CREATE TABLE grades (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  submission_id BIGINT NOT NULL,
  teacher_id BIGINT NOT NULL,
  score INT,
  feedback TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### 7. Conversations (Беседы)
```sql
CREATE TABLE conversations (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  teacher_id BIGINT NOT NULL,
  group_id BIGINT,
  name VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE SET NULL
);
```

#### 8. Messages (Сообщения)
```sql
CREATE TABLE messages (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  conversation_id BIGINT NOT NULL,
  sender_id BIGINT NOT NULL,
  text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 🔌 API Endpoints

### Создание Controllers

```bash
php artisan make:controller Api/AuthController
php artisan make:controller Api/TaskController
php artisan make:controller Api/SubmissionController
php artisan make:controller Api/MessageController
php artisan make:controller Api/GroupController
php artisan make:controller Api/GradeController
php artisan make:controller Api/AnalyticsController
```

### Создание Models

```bash
php artisan make:model Task -m
php artisan make:model Submission -m
php artisan make:model Group -m
php artisan make:model Message -m
php artisan make:model Grade -m
php artisan make:model Conversation -m
```

### Пример Controller: AuthController

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student'
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    public function currentUser(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }
}
```

### API Routes

```php
<?php

// routes/api.php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'currentUser']);
    
    // Tasks
    Route::apiResource('tasks', TaskController::class);
    
    // ... другие routes
});
```

---

## ✅ Тестирование

### Инструменты
- **Postman** - для тестирования endpoints
- **Laravel Tinker** - для проверки моделей
- **PHPUnit** - для unit тестов

### Пример тестирования в Postman

```
POST http://localhost:9000/api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "data": {
    "user": {...},
    "token": "1|ABC..."
  }
}
```

---

## 📦 Развёртывание

### Production Build

```bash
# В контейнере app
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Миграции
php artisan migrate --force
```

### Environment Variables

```bash
# .env
APP_NAME="Teacher Studio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=root

SANCTUM_STATEFUL_DOMAINS=yourdomain.com
SESSION_DOMAIN=yourdomain.com
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;

    root /var/www/html/public;
    index index.php;

    location ~ \.php$ {
        fastcgi_pass app:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

---

## 🔗 Полезные команды

```bash
# Войти в контейнер
docker-compose exec app bash

# Посмотреть логи
docker-compose logs -f app

# Перезагрузить контейнеры
docker-compose restart

# Стоп/старт
docker-compose stop
docker-compose start

# Удалить всё
docker-compose down -v
```

---

## 📞 Поддержка

### Частые проблемы

**Q: CORS ошибки**
```php
// config/cors.php
'allowed_origins' => ['*'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

**Q: Токен не работает**
- Проверьте, что токен отправляется в header: `Authorization: Bearer <token>`
- Убедитесь, что Sanctum правильно настроен

**Q: Database connection error**
```bash
docker-compose exec app php artisan migrate --force
```

---

## ✨ Следующие шаги

1. ✅ Создать все Controllers
2. ✅ Настроить Routes
3. ✅ Реализовать Validation
4. ✅ Добавить Business Logic
5. ✅ Написать тесты
6. ⏳ Развернуть в production

---

**Версия**: 2.0  
**Статус**: Backend struktur gotov ✅

