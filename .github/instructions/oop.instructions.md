# OOP Instructions - Teacher Studio

## Общие принципы объектно-ориентированного программирования

### 1. Инкапсуляция (Encapsulation)
- **Приватные свойства**: Используйте `#` для обозначения приватных свойств в JavaScript классах
- **Защита данных**: Все чувствительные данные должны быть защищены от прямого доступа
- **Геттеры и сеттеры**: Используйте для контролируемого доступа к свойствам

```javascript
class Task {
  #id
  #status
  
  constructor(id, status) {
    this.#id = id
    this.#status = status
  }
  
  get status() {
    return this.#status
  }
  
  set status(newStatus) {
    if (['pending', 'completed', 'graded'].includes(newStatus)) {
      this.#status = newStatus
    }
  }
}
```

### 2. Наследование (Inheritance)
- **Расширение класса**: Используйте `extends` для наследования функциональности
- **Иерархия классов**: Создавайте базовые классы для общей функциональности
- **Super вызовы**: Всегда вызывайте `super()` в конструкторе

```javascript
class Person {
  constructor(name, email) {
    this.name = name
    this.email = email
  }
  
  getInfo() {
    return `${this.name} (${this.email})`
  }
}

class Teacher extends Person {
  constructor(name, email, subject) {
    super(name, email)
    this.subject = subject
  }
  
  getInfo() {
    return `${super.getInfo()} - Предмет: ${this.subject}`
  }
}
```

### 3. Полиморфизм (Polymorphism)
- **Переопределение методов**: Переопределяйте методы в подклассах для специализации
- **Интерфейсы**: Определяйте единую структуру для различных типов объектов
- **Duck typing**: В JavaScript используется для обеспечения совместимости интерфейсов

```javascript
class Grader {
  grade(submission) {
    throw new Error('grade() must be implemented')
  }
}

class AutoGrader extends Grader {
  grade(submission) {
    return this.calculateScore(submission)
  }
  
  calculateScore(submission) {
    // Логика автоматической проверки
    return 85
  }
}

class ManualGrader extends Grader {
  grade(submission) {
    // Логика ручной проверки
    return this.reviewByTeacher(submission)
  }
}
```

### 4. Абстракция (Abstraction)
- **Скрытие сложности**: Предоставляйте простые интерфейсы для сложных операций
- **Абстрактные классы**: Используйте для определения структуры, не предоставляя реализацию
- **Методы на уровне класса**: Скрывайте внутренние детали реализации

```javascript
class Database {
  // Абстрактный класс для работы с БД
  static query(sql) {
    throw new Error('query() must be implemented')
  }
  
  static async connect() {
    throw new Error('connect() must be implemented')
  }
}

class MySQLDatabase extends Database {
  static query(sql) {
    // Реализация для MySQL
    console.log('Executing MySQL query:', sql)
  }
}
```

## Организация кода в Laravel

### 1. Структура моделей (Models)
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    protected $fillable = ['title', 'description', 'status'];
    protected $casts = [
        'created_at' => 'datetime',
        'deadline' => 'datetime'
    ];
    
    // Отношения
    public function submissions() {
        return $this->hasMany(Submission::class);
    }
    
    // Методы бизнес-логики
    public function isOverdue(): bool {
        return $this->deadline < now();
    }
}
```

### 2. Контроллеры (Controllers)
- **Единственная ответственность**: Один контроллер = один ресурс
- **Худые контроллеры**: Логика должна быть в моделях и сервисах
- **RESTful структура**: Следуйте REST принципам

```php
namespace App\Http\Controllers;

class TaskController extends Controller {
    public function __construct(private TaskService $taskService) {}
    
    public function index() {
        return response()->json($this->taskService->getAllTasks());
    }
    
    public function store(TaskRequest $request) {
        $task = $this->taskService->createTask($request->validated());
        return response()->json($task, 201);
    }
}
```

### 3. Сервисы (Services)
- **Бизнес-логика**: Вся логика приложения в сервисах
- **Переиспользуемость**: Сервисы используются контроллерами и командами
- **Тестируемость**: Легко писать unit-тесты для сервисов

```php
namespace App\Services;

class TaskService {
    public function __construct(private TaskRepository $repository) {}
    
    public function getAllTasks() {
        return $this->repository->all();
    }
    
    public function createTask(array $data) {
        $task = Task::create($data);
        event(new TaskCreated($task));
        return $task;
    }
    
    public function gradeSubmission(Submission $submission, int $grade) {
        $submission->grade = $grade;
        $submission->save();
        
        event(new SubmissionGraded($submission));
    }
}
```

### 4. Репозитории (Repositories)
- **Доступ к данным**: Абстрактный слой для работы с БД
- **Изоляция**: Контроллеры не знают о способе хранения данных
- **Облегченное тестирование**: Легко создавать mock репозитории

```php
namespace App\Repositories;

interface TaskRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
}

class TaskRepository implements TaskRepositoryInterface {
    public function all() {
        return Task::with('submissions')->get();
    }
    
    public function find($id) {
        return Task::findOrFail($id);
    }
}
```

## Организация кода во Vue.js

### 1. Компоненты (Components)
- **Однофайловые компоненты**: Используйте `.vue` формат
- **Функциональные компоненты**: Используйте Composition API
- **Реактивность**: Используйте `ref` и `reactive` правильно

```vue
<script setup>
import { ref, computed, onMounted } from 'vue'

const tasks = ref([])
const filter = ref('all')

const filteredTasks = computed(() => {
  return tasks.value.filter(task => {
    if (filter.value === 'completed') return task.completed
    if (filter.value === 'pending') return !task.completed
    return true
  })
})

onMounted(async () => {
  tasks.value = await fetchTasks()
})
</script>

<template>
  <div class="tasks">
    <div v-for="task in filteredTasks" :key="task.id" class="task-card">
      {{ task.title }}
    </div>
  </div>
</template>
```

### 2. Компоновки (Composables)
- **Переиспользуемая логика**: Извлекайте логику в composables
- **Чистота компонента**: Компоненты остаются сфокусированными на UI
- **Тестируемость**: Composables легко тестировать

```javascript
// composables/useTasks.js
import { ref, computed } from 'vue'

export function useTasks() {
  const tasks = ref([])
  const loading = ref(false)
  
  const taskCount = computed(() => tasks.value.length)
  
  const fetchTasks = async () => {
    loading.value = true
    try {
      tasks.value = await axios.get('/api/tasks')
    } finally {
      loading.value = false
    }
  }
  
  return {
    tasks,
    loading,
    taskCount,
    fetchTasks
  }
}
```

### 3. Хранилище (Store - Pinia)
- **Централизованное состояние**: Используйте Pinia для глобального состояния
- **Чистые действия**: Actions должны быть явными и понятными
- **Реактивные вычисления**: Используйте getters для производных состояний

```javascript
// stores/taskStore.js
import { defineStore } from 'pinia'

export const useTaskStore = defineStore('tasks', () => {
  const tasks = ref([])
  
  const completedTasks = computed(() => 
    tasks.value.filter(t => t.completed)
  )
  
  const addTask = (task) => {
    tasks.value.push(task)
  }
  
  const updateTask = (id, updates) => {
    const task = tasks.value.find(t => t.id === id)
    if (task) Object.assign(task, updates)
  }
  
  return {
    tasks,
    completedTasks,
    addTask,
    updateTask
  }
})
```

## Принципы SOLID

### S - Single Responsibility (Единая ответственность)
Каждый класс должен отвечать только за одно:
```php
// ❌ Неправильно
class User {
    public function createUser() {}
    public function sendEmail() {}
    public function validateEmail() {}
    public function generateReport() {}
}

// ✅ Правильно
class UserService { public function createUser() {} }
class EmailService { public function sendEmail() {} }
class ValidationService { public function validateEmail() {} }
class ReportGenerator { public function generateReport() {} }
```

### O - Open/Closed (Открыто/закрыто)
Классы открыты для расширения, закрыты для модификации:
```php
// ✅ Правильно - используем абстракцию
abstract class Notification {
    abstract public function send();
}

class EmailNotification extends Notification {
    public function send() { /* отправка email */ }
}

class SMSNotification extends Notification {
    public function send() { /* отправка SMS */ }
}
```

### L - Liskov Substitution (Подстановка Лисков)
Подклассы должны корректно заменять родительские классы:
```php
interface GraderInterface {
    public function grade(Submission $submission): int;
}

class AutoGrader implements GraderInterface {
    public function grade(Submission $submission): int { return 85; }
}

class ManualGrader implements GraderInterface {
    public function grade(Submission $submission): int { return 90; }
}

// Обе реализации могут использоваться взаимозаменяемо
$grader = new AutoGrader(); // или ManualGrader
$grade = $grader->grade($submission);
```

### I - Interface Segregation (Разделение интерфейса)
Используйте специализированные интерфейсы:
```php
// ❌ Неправильно - слишком толстый интерфейс
interface UserInterface {
    public function getName();
    public function getEmail();
    public function getRole();
    public function getGroups();
    public function getTasks();
}

// ✅ Правильно - специализированные интерфейсы
interface UserBasicInfo {
    public function getName();
    public function getEmail();
}

interface UserRole {
    public function getRole();
}

interface UserGroups {
    public function getGroups();
}
```

### D - Dependency Inversion (Инверсия зависимостей)
Зависит от абстракций, не от конкретных реализаций:
```php
// ❌ Неправильно - зависит от конкретного класса
class TaskController {
    private MySQLDatabase $db;
    
    public function __construct() {
        $this->db = new MySQLDatabase();
    }
}

// ✅ Правильно - зависит от интерфейса
class TaskController {
    private DatabaseInterface $db;
    
    public function __construct(DatabaseInterface $db) {
        $this->db = $db;
    }
}
```

## Дизайн паттерны в Teacher Studio

### 1. Repository Pattern
Используется для абстракции доступа к данным:
- `app/Repositories/TaskRepository.php`
- `app/Repositories/SubmissionRepository.php`

### 2. Service Layer Pattern
Содержит бизнес-логику:
- `app/Services/TaskService.php`
- `app/Services/GradingService.php`

### 3. Facade Pattern
В Laravel: `config/app.php` предоставляет удобные фасады

### 4. Observer Pattern
События в Laravel:
```php
class TaskCreated implements ShouldDispatchAfterCommit {
    // Слушатели получат событие
}
```

### 5. Singleton Pattern
Использовать осторожно - только для действительно единственных объектов (БД, конфиг)

## Тестирование OOP кода

### Unit тесты для сервисов
```php
namespace Tests\Unit;

class TaskServiceTest extends TestCase {
    public function testCreateTask() {
        $service = new TaskService(new TaskRepository());
        $task = $service->createTask(['title' => 'Test']);
        $this->assertEquals('Test', $task->title);
    }
}
```

### Компонентные тесты Vue
```javascript
import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import TaskCard from '@/components/TaskCard.vue'

describe('TaskCard', () => {
  it('displays task title', () => {
    const task = { id: 1, title: 'Test Task' }
    const wrapper = mount(TaskCard, { props: { task } })
    expect(wrapper.text()).toContain('Test Task')
  })
})
```

## Лучшие практики

1. **Разделение ответственности**: Каждый класс/компонент должен иметь одну главную ответственность
2. **Минимизация связей**: Используйте интерфейсы и абстракции
3. **Тестируемость**: Пишите код, который легко тестировать
4. **Переиспользуемость**: Создавайте компоненты и сервисы, которые можно применять в разных местах
5. **Четкие названия**: Называйте классы, методы, переменные так, чтобы их назначение было понятно
6. **Документирование**: Добавляйте PHPDoc и JSDoc комментарии
7. **Консистентность**: Следуйте одним соглашениям о кодировании во всем проекте
8. **DRY (Don't Repeat Yourself)**: Избегайте дублирования кода

## Ресурсы

- [Laravel Docs - Models](https://laravel.com/docs/models)
- [Vue.js Docs - Composition API](https://vuejs.org/guide/extras/composition-api-faq.html)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Design Patterns](https://refactoring.guru/design-patterns)

## Стандарты кодирования для проекта

You are a senior full-stack engineer (Laravel + Vue 3).
Always write production-quality code.

GENERAL
- Follow SOLID, DRY, KISS, YAGNI.
- Prefer readability and maintainability over cleverness.
- No duplicated logic. Extract reusable utilities/services.
- Use consistent naming and clean folder structure.
- Always handle loading/error/empty states in UI.
- Always validate input and handle edge cases.
- Add comments only where they add real value (why, not what).

LARAVEL (Backend)
- Use Controllers + Services (business logic in Services, not Controllers).
- Use Form Requests for validation.
- Use Eloquent Resources for API responses.
- Use Policies/Gates for authorization.
- Keep routes clean and REST-like.
- Prefer dependency injection, avoid facades in core logic.
- Use transactions when needed.
- Use proper HTTP codes and consistent JSON format:
  { success: boolean, message: string, data: any, errors?: any }

FRONTEND (Vue 3)
- Vue 3 Composition API only.
- Split logic into composables (useXxx()).
- Use components that are small and reusable.
- Avoid massive pages with 500+ lines: extract blocks into components.
- Keep state minimal, computed for derived values.
- No inline styles unless absolutely necessary.
- Use Tailwind / design tokens via CSS variables.
- Ensure responsive UI (mobile first).
- Use accessible markup (labels, aria, keyboard navigation).

API + AUTH
- Token stored in localStorage is OK for demo, but prefer HttpOnly cookies in production.
- Axios should use an API client wrapper with interceptors.
- Always include Authorization header when token exists.
- Handle 401 globally -> redirect to login.

OUTPUT RULES
- When editing a file, provide the full file content.
- Always mention path and filename.
- If a new file is created, mention it clearly.
