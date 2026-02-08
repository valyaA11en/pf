# 🔌 API Integration Guide

**Версия**: 2.0  
**Дата**: 31 января 2026 г.

---

## 📋 Содержание

1. [Обзор](#обзор)
2. [Структура API](#структура-api)
3. [Composables](#composables)
4. [Сервисы](#сервисы)
5. [Примеры использования](#примеры-использования)
6. [Обработка ошибок](#обработка-ошибок)
7. [Аутентификация](#аутентификация)

---

## 🎯 Обзор

Teacher Studio теперь полностью интегрирован с Backend API через:
- **Axios** - HTTP клиент
- **Composables** - управление состоянием (useAuth, useTasks, useMessages)
- **Services** - API методы (api.js)

---

## 🏗️ Структура API

### Базовый URL
```javascript
http://localhost:9000/api
```

### Endpoints

#### 📌 Authentication (`/auth`)
```
POST   /auth/register         - Регистрация ученика
POST   /auth/login            - Вход в систему
POST   /auth/logout           - Выход из системы
POST   /auth/register-teacher - Регистрация учителя
```

#### 📚 Tasks (`/tasks`)
```
GET    /tasks                 - Получить все задания
GET    /tasks/:id             - Получить задание по ID
POST   /tasks                 - Создать новое задание
PUT    /tasks/:id             - Обновить задание
DELETE /tasks/:id             - Удалить задание
```

#### 📤 Submissions (`/submissions`)
```
GET    /submissions           - Получить все сдачи
GET    /submissions/:id       - Получить сдачу по ID
GET    /submissions/task/:id  - Получить сдачи для задания
POST   /submissions           - Создать новую сдачу
PUT    /submissions/:id       - Обновить сдачу
PUT    /submissions/:id/grade - Поставить оценку
```

#### 💬 Messages (`/conversations`)
```
GET    /conversations                    - Получить все беседы
GET    /conversations/:id/messages       - Получить сообщения
POST   /conversations                    - Создать новую беседу
POST   /conversations/:id/messages       - Отправить сообщение
```

#### 🎓 Grades (`/grades`)
```
GET    /grades                      - Получить все оценки
GET    /grades/student/:id          - Получить оценки студента
PUT    /grades/:id                  - Обновить оценку
```

#### 👥 Groups (`/groups`)
```
GET    /groups                      - Получить все группы
GET    /groups/:id                  - Получить группу по ID
POST   /groups                      - Создать новую группу
PUT    /groups/:id                  - Обновить группу
DELETE /groups/:id                  - Удалить группу
POST   /groups/:id/students         - Добавить студента в группу
```

#### 📊 Analytics (`/analytics`)
```
GET    /analytics/dashboard         - Статистика dashboard
GET    /analytics/submissions       - Статистика сдач
GET    /analytics/grades            - Распределение оценок
```

#### 👤 User (`/user`)
```
GET    /user                        - Получить текущего пользователя
PUT    /user                        - Обновить профиль
```

---

## 🧩 Composables

### 1. useAuth()

**Файл**: `resources/js/composables/useAuth.js`

**Функция**: Управление аутентификацией и профилем пользователя

```javascript
import { useAuth } from '@/composables/useAuth'

const { 
  user,                  // Текущий пользователь
  isAuthenticated,       // Логин ли пользователь?
  isTeacher,             // Учитель ли пользователь?
  loading,               // Загружается ли?
  error,                 // Ошибка?
  initializeAuth,        // Инициализировать auth
  login,                 // Вход
  register,              // Регистрация ученика
  registerTeacher,       // Регистрация учителя
  logout,                // Выход
  updateProfile          // Обновить профиль
} = useAuth()
```

**Пример использования**:

```javascript
// Вход
try {
  await login('user@example.com', 'password')
  console.log('Welcome!', user.value.name)
} catch (err) {
  console.error(error.value)
}

// Регистрация учителя
await registerTeacher({
  name: 'Иван Петров',
  email: 'ivan@school.ru',
  phone: '+7-999-123-45-67',
  subject: 'Mathematics',
  experience: '5',
  school: 'School 123',
  password: 'secure_password_123',
  confirmPassword: 'secure_password_123',
  agreeTerms: true
})
```

### 2. useTasks()

**Файл**: `resources/js/composables/useTasks.js`

**Функция**: Управление заданиями и сдачами

```javascript
import { useTasks } from '@/composables/useTasks'

const {
  tasks,              // Массив заданий
  currentTask,        // Текущее задание
  submissions,        // Массив сдач
  loading,            // Загружается ли?
  error,              // Ошибка?
  fetchTasks,         // Получить задания
  fetchTask,          // Получить задание
  createTask,         // Создать задание
  updateTask,         // Обновить задание
  deleteTask,         // Удалить задание
  fetchSubmissions,   // Получить сдачи
  gradeSubmission     // Поставить оценку
} = useTasks()
```

**Пример использования**:

```javascript
// Получить все задания
await fetchTasks()
console.log(tasks.value)

// Создать новое задание
await createTask({
  title: 'Контрольная работа',
  description: 'Выполните упражнения 1-10',
  deadline: '2026-02-15',
  maxPoints: 100,
  groupIds: [1, 2],
  fileName: 'task_file.pdf'
})

// Получить сдачи задания
await fetchSubmissions(taskId)
console.log(submissions.value)

// Поставить оценку
await gradeSubmission(submissionId, 85, 'Отличная работа!')
```

### 3. useMessages()

**Файл**: `resources/js/composables/useMessages.js`

**Функция**: Управление сообщениями и беседами

```javascript
import { useMessages } from '@/composables/useMessages'

const {
  conversations,         // Массив бесед
  currentConversation,   // Текущая беседа
  messages,              // Массив сообщений
  loading,               // Загружается ли?
  error,                 // Ошибка?
  fetchConversations,    // Получить беседы
  fetchMessages,         // Получить сообщения
  sendMessage,           // Отправить сообщение
  createConversation,    // Создать беседу
  selectConversation     // Выбрать беседу
} = useMessages()
```

**Пример использования**:

```javascript
// Получить беседы
await fetchConversations()

// Выбрать беседу и получить сообщения
await selectConversation(conversationId)

// Отправить сообщение
await sendMessage(conversationId, 'Привет, как дела?')

// Создать новую беседу
await createConversation(studentId)
```

---

## 🔧 Сервисы

### `resources/js/services/api.js`

Содержит Axios конфигурацию и методы для всех API endpoints:

```javascript
import { 
  tasksAPI, 
  submissionsAPI, 
  messagesAPI, 
  gradesAPI, 
  groupsAPI, 
  usersAPI, 
  analyticsAPI 
} from '@/services/api'

// Пример прямого использования
const response = await tasksAPI.getAll()
const tasks = response.data.data
```

---

## 📝 Примеры использования

### Пример 1: Загрузка Dashboard

```javascript
// pages/Dashboard.vue
<script setup>
import { onMounted } from 'vue'
import { useAuth } from '@/composables/useAuth'
import { useTasks } from '@/composables/useTasks'
import { analyticsAPI } from '@/services/api'

const { user } = useAuth()
const { tasks, fetchTasks, loading } = useTasks()

onMounted(async () => {
  if (user.value?.role === 'teacher') {
    // Загрузить задания
    await fetchTasks()
    
    // Загрузить аналитику
    const stats = await analyticsAPI.getDashboardStats()
    console.log(stats.data.data)
  }
})
</script>
```

### Пример 2: Создание задания

```javascript
// pages/TaskCreate.vue
import { useTasks } from '@/composables/useTasks'
import { useRouter } from 'vue-router'

const { createTask, loading, error } = useTasks()
const router = useRouter()

const formData = ref({
  title: '',
  description: '',
  deadline: '',
  maxPoints: 100,
  groupIds: [],
  fileName: null
})

const handleSubmit = async () => {
  try {
    await createTask(formData.value)
    router.push('/dashboard')
  } catch (err) {
    console.error(error.value)
  }
}
```

### Пример 3: Система сообщений

```javascript
// pages/ChatPage.vue
import { useMessages } from '@/composables/useMessages'

const { 
  conversations, 
  currentConversation, 
  messages,
  fetchConversations,
  selectConversation,
  sendMessage
} = useMessages()

const newMessage = ref('')

const handleSendMessage = async () => {
  await sendMessage(currentConversation.value.id, newMessage.value)
  newMessage.value = ''
}

onMounted(() => {
  fetchConversations()
})
```

---

## 🚨 Обработка ошибок

### Глобальная обработка ошибок Axios

```javascript
// resources/js/services/api.js
api.interceptors.response.use(
  (response) => response,
  (error) => {
    // 401 - неавторизован
    if (error.response?.status === 401) {
      localStorage.removeItem('authToken')
      window.location.href = '/'
    }
    // Другие ошибки
    return Promise.reject(error)
  }
)
```

### Обработка в компонентах

```javascript
const { error, loading } = useTasks()

watch(error, (newError) => {
  if (newError) {
    console.error('Произошла ошибка:', newError)
    // Показать уведомление пользователю
  }
})
```

---

## 🔐 Аутентификация

### Сохранение токена

```javascript
// При входе, токен сохраняется в localStorage
localStorage.setItem('authToken', token)

// Токен автоматически добавляется ко всем запросам
// resources/js/services/api.js
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('authToken')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})
```

### Инициализация аутентификации

```javascript
// App.vue
import { useAuth } from '@/composables/useAuth'

const { initializeAuth } = useAuth()

onMounted(() => {
  initializeAuth()
})
```

---

## 📱 REST Response Format

Все responses имеют единую структуру:

```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {
    "id": 1,
    "name": "Example",
    ...
  }
}
```

### Ошибки

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

---

## 🔗 Связанные файлы

- [useAuth.js](resources/js/composables/useAuth.js) - Composable аутентификации
- [useTasks.js](resources/js/composables/useTasks.js) - Composable заданий
- [useMessages.js](resources/js/composables/useMessages.js) - Composable сообщений
- [api.js](resources/js/services/api.js) - API сервис
- [Dashboard.vue](resources/js/pages/Dashboard.vue) - Dashboard страница
- [ChatPage.vue](resources/js/pages/ChatPage.vue) - Чат страница

---

## ✨ Следующие шаги

1. ✅ Реализовать Backend API endpoints
2. ⏳ Подключить реальную базу данных
3. ⏳ Добавить real-time сообщения через WebSocket
4. ⏳ Добавить файловое хранилище для загрузок

---

**Версия**: 2.0  
**Статус**: API структура готова к использованию ✅

