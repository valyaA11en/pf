# 📚 Портал Педагога - Полнофункциональное веб-приложение

![Laravel](https://img.shields.io/badge/Laravel-12-red?style=flat-square)
![Vue.js](https://img.shields.io/badge/Vue.js-3-green?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=flat-square)
![Docker](https://img.shields.io/badge/Docker-Supported-blue?style=flat-square)

Современное веб-приложение для управления учебными заданиями, разработанное на **Laravel 12** и **Vue.js 3** с использованием **Docker** и строгим соблюдением архитектурных принципов **ООП** и **SOLID**.

## 🎯 Функциональность

### Для Педагогов 👨‍🏫
- ✅ Создание и управление учебными заданиями
- ✅ Просмотр сданных работ студентов
- ✅ Оценивание с комментариями
- ✅ Статистика по заданиям и студентам
- ✅ Анализ распределения оценок

### Для Студентов 👨‍🎓
- ✅ Просмотр активных заданий
- ✅ Создание и редактирование черновиков
- ✅ Отправка готовых работ
- ✅ Просмотр оценок и комментариев
- ✅ Отслеживание личной статистики

## 🚀 Быстрый старт

### С Docker (рекомендуется)
```bash
docker-compose up -d
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
# Откройте http://localhost
```

### Локально
```bash
composer install && npm install
php artisan migrate && php artisan db:seed
php artisan serve &
npm run dev
# Откройте http://localhost:8000
```

## 📖 Документация

| Документ | Содержание |
|----------|-----------|
| [QUICKSTART.md](QUICKSTART.md) | Быстрый старт (5 мин) |
| [SETUP.md](SETUP.md) | Полная инструкция установки |
| [ARCHITECTURE.md](ARCHITECTURE.md) | Архитектура и SOLID принципы |
| [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) | Полный обзор проекта |
| [CHECKLIST.md](CHECKLIST.md) | Контрольный список реализации |

## 🏗️ Архитектура

### Слои приложения:
```
Controllers (API endpoints)
    ↓
Services (бизнес-логика)
    ↓
Models (данные + отношения)
    ↓
Database (MySQL)
```

### Применены все 5 SOLID принципов:
- ✅ **S**ingle Responsibility - каждый класс отвечает за одно
- ✅ **O**pen/Closed - открыт для расширения, закрыт для модификации
- ✅ **L**iskov Substitution - подтипы совместимы с базовыми
- ✅ **I**nterface Segregation - отдельные интерфейсы для каждого сервиса
- ✅ **D**ependency Inversion - зависимости от абстракций

## 💻 Технологический стек

### Backend
- **Laravel 12** - PHP фреймворк
- **Laravel Sanctum** - API аутентификация
- **Eloquent ORM** - работа с БД
- **PHP 8.2+** - язык программирования

### Frontend
- **Vue.js 3** - JavaScript фреймворк
- **Axios** - HTTP клиент
- **Vite** - модульная сборка

### Database & Cache
- **MySQL 8.0** - реляционная БД
- **Redis** - кеширование и очереди

### DevOps
- **Docker** - контейнеризация
- **Docker Compose** - оркестрация
- **Nginx** - веб-сервер
- **PHP-FPM** - процесс-менеджер

## 📊 Структура проекта

```
app/
├── Http/Controllers/Api/        # REST API контроллеры
├── Models/                       # Eloquent модели (User, Task, Submission, Grade)
├── Services/                     # Бизнес-логика (Service layer)
│   ├── Contracts/                # Интерфейсы (для SOLID)
│   ├── TaskService.php
│   ├── SubmissionService.php
│   └── GradeService.php
└── Providers/                    # Service providers (регистрация зависимостей)

database/
├── migrations/                   # Миграции БД
└── seeders/                      # Тестовые данные

resources/
└── js/components/                # Vue компоненты

docker/
├── Dockerfile                    # PHP-FPM образ
├── docker-compose.yml            # Конфигурация контейнеров
└── nginx/                        # Nginx конфигурация

routes/
└── api.php                       # REST API маршруты (20+ endpoints)
```

## 🔐 API Endpoints

### Аутентификация
```http
POST   /api/register              # Регистрация
POST   /api/login                 # Вход
POST   /api/logout                # Выход
```

### Задания
```http
GET    /api/tasks                 # Список активных
POST   /api/tasks                 # Создать (педагог)
GET    /api/tasks/{id}            # Получить одно
PUT    /api/tasks/{id}            # Обновить (педагог)
DELETE /api/tasks/{id}            # Удалить (педагог)
GET    /api/tasks/{id}/statistics # Статистика
```

### Сдачи
```http
GET    /api/submissions/{id}      # Получить сдачу
GET    /api/submissions/task/{id} # По заданию
POST   /api/submissions           # Создать черновик
PUT    /api/submissions/{id}      # Обновить
POST   /api/submissions/{id}/submit # Отправить
```

### Оценки
```http
POST   /api/grades                # Создать оценку (педагог)
GET    /api/grades/{id}           # Получить оценку
PUT    /api/grades/{id}           # Обновить (педагог)
GET    /api/grades/statistics/student/{id} # Статистика студента
GET    /api/grades/distribution/{id}       # Распределение оценок
```

## 🧪 Тестовые учётные данные

**Педагоги:**
- ivan.petrov@school.ru / password123
- maria.sidorova@school.ru / password123

**Студенты:**
- student1@school.ru / password123
- student2@school.ru / password123
- student3@school.ru / password123
- student4@school.ru / password123
- student5@school.ru / password123

## 📦 Развёртывание

### Docker Compose (5 сервисов)
1. **app** - PHP-FPM приложение
2. **nginx** - веб-сервер
3. **mysql** - база данных
4. **redis** - кеш и очереди
5. **phpmyadmin** - управление БД

```bash
# Запуск
docker-compose up -d

# Миграции
docker-compose exec app php artisan migrate

# Посмотреть логи
docker-compose logs -f app

# Остановка
docker-compose down
```

## ✨ Особенности

- 🏗️ **Чистая архитектура** - бизнес-логика отделена от фреймворка
- 🔒 **Безопасность** - хеширование паролей, CSRF защита, XSS защита
- 📱 **Отзывчивый дизайн** - работает на мобильных и десктопных устройствах
- 🧪 **Тестируемость** - сервисы и интерфейсы для простого тестирования
- 📚 **Документированный** - полная документация с примерами
- 🔄 **Масштабируемый** - легко добавлять новые функции

## 🤝 Архитектурные решения

### Dependency Injection
Все зависимости регистрируются в `AppServiceProvider`:
```php
$this->app->bind(TaskServiceInterface::class, TaskService::class);
```

### Service Layer
Вся бизнес-логика в отдельных сервисах:
```php
class TaskService implements TaskServiceInterface {
    public function createTask(array $data): Task { ... }
}
```

### API-First подход
Весь функционал доступен через REST API, фронтенд полностью отделён.

## 📝 Требования проекта - ВЫПОЛНЕНЫ ✅

- ✅ Laravel 12
- ✅ Vue.js 3
- ✅ Объектно-ориентированное программирование (ООП)
- ✅ SOLID принципы (5/5)
- ✅ Docker развёртывание
- ✅ Портал педагога (размещение заданий, оценивание, статистика)
- ✅ Функции для студентов (просмотр, выполнение, сдача)
- ✅ Аутентификация и авторизация
- ✅ REST API (20+ endpoints)

## 📄 Лицензия

MIT License - свободна для образовательного использования

## 📞 Помощь

Смотрите документацию в папке проекта:
- **Не знаете как запустить?** → [QUICKSTART.md](QUICKSTART.md)
- **Нужна полная инструкция?** → [SETUP.md](SETUP.md)
- **Хотите понять архитектуру?** → [ARCHITECTURE.md](ARCHITECTURE.md)
- **Нужен полный обзор?** → [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)

---

**Версия**: 1.0.0  
**Статус**: ✅ ГОТОВО К ИСПОЛЬЗОВАНИЮ  
**Дата**: 2026-01-30
