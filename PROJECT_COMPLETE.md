# Teacher Studio - Платформа для управления учебным процессом

**Полнофункциональное веб-приложение** для преподавателей и студентов, позволяющее управлять заданиями, отслеживать прогресс студентов и вести систему оценок.

---

## 📋 Оглавление

- [Возможности](#возможности)
- [Технический стек](#технический-стек)
- [Установка](#установка)
- [Структура проекта](#структура-проекта)
- [API Маршруты](#api-маршруты)
- [Компоненты Frontend](#компоненты-frontend)

---

## ✨ Возможности

### Для Преподавателей

- **📚 Управление заданиями** - создание, редактирование, удаление заданий
- **👥 Управление группами** - организация студентов по классам
- **⚡ Быстрая проверка (QuickReview)** - режим для быстрого выставления оценок
- **📊 Аналитика и статистика** - графики прогресса, распределение оценок
- **💬 Обсуждение в чате** - общение со студентами по каждой работе
- **📈 Dashboard "Teacher Studio"** - личный кабинет с ключевыми метриками

### Для Студентов

- **✅ Отправка работ** - черновики и финальная сдача
- **📋 Просмотр заданий** - активные задания и сроки
- **💭 Чат с преподавателем** - обсуждение работ в реальном времени

---

## 🛠 Технический стек

### Backend
- **PHP 8.2** с фреймворком **Laravel 12**
- **MySQL 8.0** для хранения данных
- **Laravel Sanctum** для API аутентификации
- **Redis 7** для кеширования

### Frontend
- **Vue 3** (Composition API)
- **Vue Router 4** для навигации
- **Vite** как build-tool
- **Tailwind CSS v4** для стилизации
- **Recharts** для графиков
- **Lucide React** для иконок

### DevOps
- **Docker** и **Docker Compose** для контейнеризации
- **Nginx** как веб-сервер
- **PhpMyAdmin** для управления БД

---

## 🚀 Установка

### Требования

- Docker и Docker Compose
- Node.js 18+
- npm или yarn

### Быстрый старт

1. **Клонировать репозиторий**
```bash
git clone <repo-url>
cd portfolio
```

2. **Запустить контейнеры**
```bash
docker-compose up -d
```

3. **Установить зависимости Laravel**
```bash
docker exec portfolio_app composer install
```

4. **Установить зависимости Node.js**
```bash
npm install
```

5. **Собрать фронтенд**
```bash
npm run build
```

6. **Выполнить миграции**
```bash
docker exec portfolio_app php artisan migrate --force
```

7. **Заполнить тестовые данные**
```bash
docker exec portfolio_app php artisan db:seed
```

### Доступ

- **Приложение**: http://localhost
- **PhpMyAdmin**: http://localhost:8080
- **Тестовые учетные данные**:
  - Преподаватель: `ivan.petrov@school.ru` / `password123`
  - Студент: `student@school.ru` / `password123`

---

## 📁 Структура проекта

```
portfolio/
├── app/                              # Laravel приложение
│   ├── Http/Controllers/Api/         # API контроллеры
│   │   ├── AuthController.php
│   │   ├── TaskController.php
│   │   ├── SubmissionController.php
│   │   ├── GradeController.php
│   │   └── MessageController.php
│   ├── Models/                       # Eloquent модели
│   │   ├── User.php
│   │   ├── Task.php
│   │   ├── Submission.php
│   │   ├── Grade.php
│   │   └── Message.php
│   ├── Services/                     # Бизнес-логика
│   └── Providers/
├── routes/
│   ├── api.php                       # API маршруты
│   └── web.php
├── database/
│   ├── migrations/                   # Миграции БД
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── js/
│   │   ├── pages/                    # Vue страницы
│   │   │   ├── Home.vue
│   │   │   ├── Dashboard.vue
│   │   │   ├── Grades.vue
│   │   │   ├── Groups.vue
│   │   │   ├── Account.vue
│   │   │   └── TeacherProfilePage.vue
│   │   ├── components/               # Vue компоненты
│   │   │   ├── TaskCard.vue
│   │   │   ├── Analytics.vue
│   │   │   ├── QuickReview.vue
│   │   │   ├── Chat.vue
│   │   │   ├── TeacherProfile.vue
│   │   │   └── ...
│   │   ├── App.vue                   # Root компонент
│   │   ├── app.js                    # Entry point
│   │   └── router/index.js           # Vue Router конфиг
│   └── css/
├── public/
│   └── build/                        # Скомпилированные assets
├── docker-compose.yml
├── Dockerfile
└── README.md
```

---

## 🔌 API Маршруты

### Аутентификация
```
POST   /api/register                  # Регистрация
POST   /api/login                     # Вход
POST   /api/logout                    # Выход (требует auth)
GET    /api/user                      # Текущий пользователь (требует auth)
```

### Задания
```
GET    /api/tasks                     # Все активные задания
GET    /api/tasks/{id}                # Конкретное задание
GET    /api/tasks/teacher/{teacherId} # Задания педагога
POST   /api/tasks                     # Создать задание (только педагоги)
PUT    /api/tasks/{id}                # Обновить задание (только педагоги)
DELETE /api/tasks/{id}                # Удалить задание (только педагоги)
```

### Сдачи работ
```
GET    /api/submissions/{id}          # Конкретная сдача
GET    /api/submissions/task/{taskId} # Сдачи по заданию
GET    /api/submissions/student/{id}  # Сдачи студента
POST   /api/submissions               # Создать черновик (только студенты)
PUT    /api/submissions/{id}          # Обновить черновик (только студенты)
POST   /api/submissions/{id}/submit    # Финализировать сдачу (только студенты)
DELETE /api/submissions/{id}          # Удалить черновик (только студенты)
```

### Оценки
```
GET    /api/grades/{id}               # Конкретная оценка
GET    /api/grades/statistics/task/{taskId}      # Статистика по заданию
GET    /api/grades/statistics/student/{studentId} # Статистика студента
GET    /api/grades/distribution/{taskId}         # Распределение оценок
POST   /api/grades                    # Создать оценку (только педагоги)
PUT    /api/grades/{id}               # Обновить оценку (только педагоги)
DELETE /api/grades/{id}               # Удалить оценку (только педагоги)
```

### Сообщения в чате
```
GET    /api/submissions/{id}/messages      # Получить сообщения
POST   /api/submissions/{id}/messages      # Отправить сообщение
DELETE /api/messages/{id}                  # Удалить сообщение
```

---

## 🎨 Компоненты Frontend

### Страницы
- **Home.vue** - Страница входа с темным градиентом
- **Dashboard.vue** - Главная панель управления (Teacher Studio)
- **Grades.vue** - Страница управления оценками с аналитикой
- **Groups.vue** - Управление группами студентов
- **Account.vue** - Профиль пользователя
- **TeacherProfilePage.vue** - Информация о преподавателе

### Компоненты
- **TaskCard.vue** - Карточка задания с прогрессом
- **Analytics.vue** - Графики и статистика (Recharts)
- **QuickReview.vue** - Интерфейс быстрой проверки работ
- **Chat.vue** - Компонент чата для обсуждения
- **TeacherProfile.vue** - Профиль преподавателя с контактами

---

## 🎯 Цветовая схема

- **Primary**: #0f172a (Slate-900) - основной цвет
- **Accent**: #22c55e (Green-500) - акцентный цвет
- **Background**: #f8fafc (Slate-50) - фон
- **Secondary**: Синий (#3b82f6), Фиолетовый (#a855f7), Золотой (#f59e0b)

---

## 📝 Принципы разработки

### SOLID принципы
- **S**ingle Responsibility - каждый контроллер отвечает за одну сущность
- **O**pen/Closed - открыто для расширения, закрыто для изменений
- **L**iskov Substitution - совместимость наследования
- **I**nterface Segregation - минимальные интерфейсы
- **D**ependency Inversion - инъекция зависимостей через конструктор

### Code Organization
- Разделение бизнес-логики в Service классах
- Использование Laravel формализованных отношений между моделями
- REST API с правильными HTTP статусами
- Валидация на уровне контроллера и модели

---

## 🔒 Безопасность

- **Sanctum аутентификация** для API
- **Role-based access control** (RBAC) - разные права для учителей и студентов
- **CSRF protection** в Laravel
- **SQL Injection protection** через Eloquent ORM
- **XSS protection** в Vue.js

---

## 📊 Тестирование

```bash
# Запустить тесты
docker exec portfolio_app php artisan test

# С coverage
docker exec portfolio_app php artisan test --coverage
```

---

## 🐛 Troubleshooting

### Контейнеры не запускаются
```bash
docker-compose down -v
docker-compose up -d
```

### Ошибки миграций
```bash
docker exec portfolio_app php artisan migrate:refresh --seed --force
```

### Проблемы с фронтенд сборкой
```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

---

## 📞 Контакты и поддержка

Для вопросов и предложений по улучшению проекта создавайте Issues на GitHub.

---

## 📄 Лицензия

MIT License - смотрите LICENSE.md для деталей.

---

**Last Updated**: 31 Января 2026  
**Status**: ✅ Production Ready
