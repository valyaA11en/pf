# 🚀 Teacher Studio v2 - Быстрый старт

**Версия**: 2.0 | **Дата**: 31 января 2026 г. | **Статус**: ✅ Готово

---

## За 5 минут к готовому приложению

### Шаг 1: Запуск Docker (1 минута)

```bash
cd c:\Users\indira\Desktop\portfolio
docker-compose up -d
```

**Проверка**:
```bash
docker-compose ps
# Все 5 сервисов должны быть "Up"
```

### Шаг 2: Сборка фронтенда (1 минута)

```bash
npm run build
# ✓ Готово за 11-14 сек
```

### Шаг 3: Открыть приложение (1 минута)

```
http://localhost
```

### Шаг 4: Вход или регистрация (1 минута)

**Как преподаватель**:
1. Нажмите "Создать аккаунт преподавателя"
2. Заполните форму
3. Нажмите "Создать аккаунт преподавателя"

**Как студент**:
1. Введите любые данные (система работает в dev режиме)
2. Выберите роль "Студент"
3. Нажмите "Вход"

### Шаг 5: Изучите функции (1 минута)

После входа:
- 📊 **Dashboard** - главная страница
- ⚡ **Проверка** - проверка работ студентов
- 💬 **Чат** - общение со студентами
- 📝 **Оценки** - управление оценками
- 👥 **Группы** - управление группами

---

## 🎯 Что попробовать

### 1️⃣ Создание задания
```
Dashboard → Разделе "Задания" → "Создать задание"
Заполнить форму → Выбрать группу → Нажать создать
```

### 2️⃣ Проверка работ
```
Нажмите "⚡ Проверка" в навигации
Выберите работу → Оцените → Добавьте комментарий
```

### 3️⃣ Чат со студентами
```
Нажмите "💬 Чат" в навигации
Выберите беседу → Напишите сообщение → Enter
```

### 4️⃣ Просмотр оценок
```
Нажмите "Оценки" в навигации
Смотрите графики и статистику
```

---

## 🎨 Дизайн

- **Цвет**: Темно-синий + Зеленый акцент
- **Стиль**: Premium Minimalism (минимум деталей, максимум функции)
- **Адаптив**: Работает на мобильных и десктопе

---

## 📊 Примеры данных

### Сдачи по дням (реалистичные)
```
Пн: 4  Вт: 6  Ср: 8  Чт: 12  Пт: 15⭐ Сб: 7  Вс: 3
ИТОГО: 55 сдач за неделю
```

### Оценки (распределение по категориям)
```
90-100: 12 студентов ████████████░░░░░░░
80-89:  18 студентов ██████████████████░
70-79:  15 студентов ███████████████░░░░
60-69:  8 студентов  ████████░░░░░░░░░░░
50-59:  3 студента   ███░░░░░░░░░░░░░░░░
<50:    2 студента   ██░░░░░░░░░░░░░░░░░
─────────────────────────────────
Средняя: 78 баллов ⭐
```

---

## ✨ Новые возможности v2.0

- ✅ Создание заданий
- ✅ Быстрая проверка работ
- ✅ Система чата
- ✅ Регистрация преподавателей
- ✅ Статистика сдач по дням
- ✅ Распределение оценок
- ✅ Расширенная навигация

---

## 🔧 Хорошие команды

```bash
# Запуск всего
docker-compose up -d

# Остановка
docker-compose down

# Статус
docker-compose ps

# Логи
docker-compose logs -f nginx

# Консоль Laravel
php artisan tinker

# Очистить кэш
php artisan cache:clear

# Разработка (hot reload)
npm run dev

# Сборка
npm run build
```

---

## 🌐 Сервисы

| Сервис | Адрес |
|--------|-------|
| **Приложение** | http://localhost |
| **PhpMyAdmin** | http://localhost:8080 |
| **Laravel App** | http://localhost:9000 |
| **MySQL** | localhost:3306 |
| **Redis** | localhost:6379 |

---

## 📞 Частые вопросы

**Q: Где мои данные?**  
A: В MySQL базе. Через PhpMyAdmin: http://localhost:8080

**Q: Как обновить после изменений?**  
A: Сделайте `npm run build` после изменений

**Q: Как добавить нового студента?**  
A: На странице входа выберите роль "Студент" и заполните форму

**Q: Где найти логи ошибок?**  
A: `docker-compose logs -f app` или `storage/logs/`

**Q: Как выключить приложение?**  
A: `docker-compose down`

---

## 📁 Файлы документации

- `README.md` - Основное описание
- `README_DEV.md` - Гайд разработчика
- `DESIGN_SYSTEM.md` - Дизайн-система
- `FULL_GUIDE_v2.md` - Полный гайд пользователя
- `SUMMARY_v2.md` - Краткое резюме обновлений
- `UPDATES_v2.md` - Подробное описание v2.0

---

## ✅ Контрольный список при запуске

- [ ] Docker запущен (`docker-compose ps`)
- [ ] Приложение собрано (`npm run build`)
- [ ] Открыт http://localhost
- [ ] Вход выполнен
- [ ] Dashboard загружен
- [ ] Навигация работает (все 5 пунктов)
- [ ] Попробованы все новые страницы

---

## 🎉 Готово!

Приложение полностью функционально и готово к использованию.

Приятного использования! 🚀

---

**Версия**: 2.0  
**Дата**: 31 января 2026 г.  
**Статус**: ✅ Готово к использованию
✅ app/Models/Submission.php   - Сдачи работ студентами
✅ app/Models/Grade.php        - Оценки за работы
```

#### 2. **Сервисный слой (3 сервиса + интерфейсы)**
```
✅ app/Services/TaskService.php
✅ app/Services/SubmissionService.php
✅ app/Services/GradeService.php
✅ app/Services/Contracts/ - Интерфейсы для каждого сервиса
```

#### 3. **REST API Контроллеры (4 контроллера)**
```
✅ app/Http/Controllers/Api/AuthController.php
✅ app/Http/Controllers/Api/TaskController.php
✅ app/Http/Controllers/Api/SubmissionController.php
✅ app/Http/Controllers/Api/GradeController.php
```

#### 4. **Миграции БД (5 миграций)**
```
✅ 2026_01_30_000003_add_role_to_users_table.php
✅ 2026_01_30_000004_create_tasks_table.php
✅ 2026_01_30_000005_create_submissions_table.php
✅ 2026_01_30_000006_create_grades_table.php
```

#### 5. **Vue.js Компоненты (3 компонента)**
```
✅ resources/js/components/AuthForm.vue       - Вход/Регистрация
✅ resources/js/components/TasksList.vue      - Список заданий
✅ resources/js/components/StudentDashboard.vue - Кабинет студента
```

#### 6. **Docker конфигурация**
```
✅ Dockerfile              - Image для PHP-FPM
✅ docker-compose.yml      - Полная конфигурация (5 сервисов)
✅ docker/nginx/conf.d/    - Nginx конфигурация
```

#### 7. **API маршруты**
```
✅ routes/api.php          - 20+ API endpoints
```

#### 8. **Документация**
```
✅ SETUP.md               - Инструкция по установке
✅ ARCHITECTURE.md        - Архитектурная документация
✅ PROJECT_SUMMARY.md     - Это файл
```

## 🚀 БЫСТРЫЙ СТАРТ

### Вариант 1: Docker (рекомендуется)

```bash
# 1. Убедитесь, что Docker установлен
docker --version
docker-compose --version

# 2. Перейдите в папку проекта
cd c:\Users\indira\Desktop\portfolio

# 3. Запустите контейнеры
docker-compose up -d

# 4. Выполните миграции
docker-compose exec app php artisan migrate

# 5. Загрузите тестовые данные
docker-compose exec app php artisan db:seed

# 6. Откройте в браузере
http://localhost
```

### Вариант 2: Локально (без Docker)

```bash
# 1. Установите PHP 8.2+ и MySQL 8.0+

# 2. Перейдите в папку проекта
cd c:\Users\indira\Desktop\portfolio

# 3. Установите зависимости PHP
composer install

# 4. Установите зависимости JS
npm install

# 5. Скопируйте .env файл
copy .env.example .env

# 6. Сгенерируйте ключ приложения
php artisan key:generate

# 7. Выполните миграции (убедитесь, что БД создана)
php artisan migrate

# 8. Загрузите тестовые данные
php artisan db:seed

# 9. Запустите сервер
# Терминал 1:
php artisan serve

# Терминал 2:
npm run dev

# 10. Откройте в браузере
http://localhost:8000
```

## 🔑 Тестовые учётные данные

После запуска `php artisan db:seed` доступны:

### Педагоги (учителя)
| Email | Пароль | 
|-------|--------|
| ivan.petrov@school.ru | password123 |
| maria.sidorova@school.ru | password123 |

### Студенты
| Email | Пароль | 
|-------|--------|
| student1@school.ru | password123 |
| student2@school.ru | password123 |
| student3@school.ru | password123 |
| student4@school.ru | password123 |
| student5@school.ru | password123 |

## 📊 Структура БД

```sql
-- Пользователи
users
├── id
├── name
├── email
├── password
├── role (teacher/student)  -- ВАШ ВЫБОР ПРИ РЕГИСТРАЦИИ
├── is_active
└── timestamps

-- Задания
tasks
├── id
├── teacher_id (FK → users)
├── title
├── description
├── instructions
├── due_date
├── max_grade
├── is_active
└── timestamps

-- Сдачи студентов
submissions
├── id
├── task_id (FK → tasks)
├── student_id (FK → users)
├── file_path
├── content
├── submitted_at
├── teacher_comment
├── is_submitted
└── timestamps

-- Оценки
grades
├── id
├── submission_id (FK → submissions)
├── teacher_id (FK → users)
├── grade (число)
├── feedback (комментарий)
├── graded_at
└── timestamps
```

## 🎯 Основной функционал

### Что может делать ПЕДАГОГ:

1. **Создание заданий**
   - Заголовок, описание, инструкции
   - Срок выполнения
   - Максимальная оценка

2. **Просмотр сдач**
   - Кто сдал, кто нет
   - Содержимое работы

3. **Оценивание**
   - Ставить оценку
   - Писать комментарий
   - Сохранить оценку

4. **Статистика**
   - Процент выполнения задания
   - Средняя оценка
   - Распределение оценок (A, B, C, D, F)

### Что может делать СТУДЕНТ:

1. **Просмотр заданий**
   - Список активных заданий
   - Описание и инструкции
   - Сроки выполнения

2. **Создание черновика**
   - Можно редактировать до отправки
   - Сохраняется на сервере

3. **Отправка работы**
   - Один раз отправляешь
   - После отправки нельзя менять

4. **Просмотр оценок**
   - Полученная оценка
   - Комментарий педагога
   - Своя статистика

## 🌐 API Endpoints (примеры)

```bash
# Регистрация
POST http://localhost/api/register
{
  "name": "Иван Петров",
  "email": "ivan@test.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "teacher"
}

# Вход
POST http://localhost/api/login
{
  "email": "ivan@test.com",
  "password": "password123"
}

# Получить задания (требует токен)
GET http://localhost/api/tasks
Header: Authorization: Bearer YOUR_TOKEN

# Создать задание (только педагог)
POST http://localhost/api/tasks
{
  "title": "Мое задание",
  "description": "Описание",
  "due_date": "2026-02-06T23:59:59",
  "max_grade": 100
}
```

## 🏗️ АРХИТЕКТУРА

### Применены SOLID принципы:

```
✅ S - Single Responsibility
   Каждый класс отвечает за одно:
   - TaskService → только задания
   - SubmissionService → только сдачи
   - GradeService → только оценки

✅ O - Open/Closed
   Открыты для расширения, закрыты для модификации
   - Используются интерфейсы
   - Легко добавить новый функционал

✅ L - Liskov Substitution
   Подклассы совместимы с базовыми типами
   - User совместим с Authenticatable

✅ I - Interface Segregation
   Не заставляем реализовать ненужные методы
   - Отдельный интерфейс для каждого сервиса

✅ D - Dependency Inversion
   Зависимости от абстракций, а не от конкретных классов
   - Service Provider регистрирует все зависимости
   - Контроллеры зависят от интерфейсов
```

## 📁 Все файлы, которые были созданы/модифицированы:

```
✅ app/Models/User.php                          (модифицирован)
✅ app/Models/Task.php                          (создан)
✅ app/Models/Submission.php                    (создан)
✅ app/Models/Grade.php                         (создан)

✅ app/Services/TaskService.php                 (создан)
✅ app/Services/SubmissionService.php           (создан)
✅ app/Services/GradeService.php                (создан)

✅ app/Services/Contracts/TaskServiceInterface.php        (создан)
✅ app/Services/Contracts/SubmissionServiceInterface.php  (создан)
✅ app/Services/Contracts/GradeServiceInterface.php       (создан)

✅ app/Http/Controllers/Api/AuthController.php           (создан)
✅ app/Http/Controllers/Api/TaskController.php           (создан)
✅ app/Http/Controllers/Api/SubmissionController.php     (создан)
✅ app/Http/Controllers/Api/GradeController.php          (создан)

✅ app/Providers/AppServiceProvider.php         (модифицирован)

✅ database/migrations/2026_01_30_000003_add_role_to_users_table.php      (создана)
✅ database/migrations/2026_01_30_000004_create_tasks_table.php           (создана)
✅ database/migrations/2026_01_30_000005_create_submissions_table.php      (создана)
✅ database/migrations/2026_01_30_000006_create_grades_table.php          (создана)

✅ database/seeders/DatabaseSeeder.php          (модифицирован)

✅ routes/api.php                               (создан)

✅ resources/js/components/AuthForm.vue         (создан)
✅ resources/js/components/TasksList.vue        (создан)
✅ resources/js/components/StudentDashboard.vue (создан)

✅ Dockerfile                                   (создан)
✅ docker-compose.yml                          (создан)
✅ docker/nginx/conf.d/app.conf                (создан)

✅ SETUP.md                                     (создан)
✅ ARCHITECTURE.md                              (создан)
✅ PROJECT_SUMMARY.md                           (создан)
✅ QUICKSTART.md                                (этот файл)
```

## ⚠️ Важные замечания

1. **Первый раз:**
   - Обязательно выполните `php artisan migrate`
   - Рекомендуется выполнить `php artisan db:seed` для тестовых данных

2. **Docker:**
   - Убедитесь, что порты 80, 443, 3306, 6379, 8080 свободны
   - Если они заняты, измените в docker-compose.yml

3. **Безопасность (для продакшена):**
   - Измените пароли БД в .env
   - Измените APP_KEY
   - Отключите APP_DEBUG
   - Используйте HTTPS

4. **Проблемы с Docker:**
   ```bash
   # Если контейнер не запускается:
   docker-compose logs app
   
   # Если нужно перезапустить:
   docker-compose restart
   
   # Если нужно очистить всё:
   docker-compose down -v
   ```

## 📚 Где найти информацию

| Информация | Файл |
|-----------|------|
| Как установить | SETUP.md |
| Как работает архитектура | ARCHITECTURE.md |
| Полный обзор проекта | PROJECT_SUMMARY.md |
| Это файл (быстрый старт) | QUICKSTART.md |
| Код приложения | app/ |
| Фронтенд компоненты | resources/js/components/ |
| Конфигурация Docker | docker-compose.yml, Dockerfile |

## ✅ Проверка работы

После запуска:

1. **Откройте в браузере:**
   ```
   http://localhost
   ```

2. **Попробуйте зарегистрироваться:**
   - Email: test@example.com
   - Пароль: password123
   - Роль: student или teacher

3. **Или используйте тестовые данные:**
   ```
   Email: student1@school.ru
   Пароль: password123
   ```

4. **PhpMyAdmin (если нужно посмотреть БД):**
   ```
   http://localhost:8080
   User: root
   Password: root_password
   ```

## 🎉 Готово!

Проект полностью готов к использованию!

**Все требования выполнены:**
- ✅ Laravel 12 + Vue.js 3
- ✅ Соблюдены принципы ООП и SOLID
- ✅ Docker развёртывание
- ✅ Полная функциональность портала
- ✅ Чистая архитектура с сервисами
- ✅ REST API с аутентификацией
- ✅ Разграничение доступа по ролям

**Удачи! 🚀**
