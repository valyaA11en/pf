# 🎨 Примеры использования компонентов

## Современные компоненты Teacher Studio

### 1. Кнопки с анимациями

```vue
<!-- Кнопка с градиентом -->
<button class="btn btn-gradient hover:scale-105 transition-transform">
  ✨ Создать
</button>

<!-- Кнопка с ghost стилем -->
<button class="btn btn-ghost hover:text-accent">
  Отмена
</button>

<!-- Кнопка с контуром -->
<button class="btn btn-outline">
  Повторить
</button>
```

**Результат**: Кнопки с плавным scale(1.05) при наведении

---

### 2. Карточки (Cards)

```vue
<!-- Простая карточка -->
<div class="card">
  <div class="text-lg font-semibold">Заголовок</div>
  <p class="text-text-muted mt-2">Содержимое карточки</p>
</div>

<!-- Premium карточка с градиентом -->
<div class="card-premium">
  <div class="text-lg font-semibold">Premium</div>
  <p class="text-text-muted mt-2">Красивая карточка с верхней полоской</p>
</div>

<!-- Карточка с анимацией -->
<div class="card-premium animate-slide-in-up">
  <div class="text-lg font-semibold">Анимированная</div>
  <p class="text-text-muted mt-2">Появляется с slide-in-up</p>
</div>
```

**Результат**: 
- Карточки с shadow и hover эффектом
- Первая строка имеет gradient фон
- Гладкий translateY(-4px) при наведении

---

### 3. Статистика

```vue
<!-- Статистика с иконкой -->
<div class="card-premium animate-fade-in">
  <div class="flex justify-between items-center mb-2">
    <div class="analytics-title">📊 Активные задания</div>
    <div class="text-2xl">📝</div>
  </div>
  <div class="analytics-value text-gradient text-3xl">8</div>
  <div class="text-xs text-text-muted mt-2">Разных курсов</div>
</div>
```

**Результат**: 
- Цифра с gradient текстом
- Иконка справа
- Описание внизу

---

### 4. Анимированные списки

```vue
<!-- Список с анимацией появления -->
<div class="grid-3 gap-4">
  <div 
    v-for="(item, index) in items" 
    :key="item.id" 
    class="card-premium animate-slide-in-up hover:scale-105"
    :style="{ animationDelay: `${index * 0.1}s` }"
  >
    <div class="text-lg font-semibold">{{ item.name }}</div>
    <p class="text-text-muted mt-2">{{ item.description }}</p>
  </div>
</div>
```

**Результат**: 
- Элементы появляются поочередно (wave effect)
- Каждый элемент задерживается на 0.1s
- Hover эффект scale(1.05)

---

### 5. Спиннер загрузки

```vue
<!-- Спиннер -->
<div class="flex items-center justify-center">
  <div class="spinner"></div>
  <p class="ml-4 text-text-muted">Загрузка...</p>
</div>

<!-- Большой спиннер -->
<div class="flex items-center justify-center">
  <div class="spinner-lg"></div>
</div>
```

**Результат**: 
- Вращающийся circle с accent цветом
- rotate анимация 1s линейно бесконечно

---

### 6. Toast уведомления

```vue
<!-- Success toast -->
<div class="toast success">
  ✅ Задание успешно создано!
</div>

<!-- Error toast -->
<div class="toast error">
  ❌ Ошибка при сохранении
</div>

<!-- Info toast -->
<div class="toast info">
  ℹ️ Это информационное сообщение
</div>

<!-- Warning toast -->
<div class="toast warning">
  ⚠️ Внимание! Проверьте данные
</div>
```

**Результат**: 
- Toast появляется slide-in-up
- Цветная левая полоска (border-left)
- Фоновый цвет с низкой opacity

---

### 7. Вкладки (Tabs)

```vue
<!-- Вкладки с анимацией -->
<div class="border-b-2 border-border mb-8">
  <div class="flex gap-8">
    <button 
      v-for="tab in tabs" 
      :key="tab"
      @click="activeTab = tab"
      :class="[
        activeTab === tab 
          ? 'border-b-3 border-accent text-accent font-bold' 
          : 'text-text-muted hover:text-text'
      ]"
      class="pb-4 px-1 transition-all relative"
    >
      {{ tab }}
      <div v-if="activeTab === tab" class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-accent to-accent-light rounded-full"></div>
    </button>
  </div>
</div>
```

**Результат**: 
- Underline с gradient
- Плавный переход между вкладками
- Highlight активной вкладки

---

### 8. Поле ввода с фокусом

```vue
<!-- Input с фокусом эффектом -->
<input 
  type="text" 
  placeholder="Поиск..." 
  class="input w-full"
/>

<!-- CSS для input -->
<!-- input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
} -->
```

**Результат**: 
- Border color меняется на accent
- Свечение (box-shadow) вокруг input

---

### 9. Текст с градиентом

```vue
<!-- Текст с градиентом -->
<h1 class="text-3xl font-bold text-gradient">
  Teacher Studio
</h1>

<!-- Результат: градиент от primary к accent -->
```

**CSS**: 
```css
.text-gradient {
  background: linear-gradient(135deg, var(--primary), var(--accent));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
```

---

### 10. Skeleton Loading

```vue
<!-- Skeleton экран -->
<div class="skeleton h-12 w-full mb-4"></div>
<div class="skeleton h-6 w-3/4 mb-2"></div>
<div class="skeleton h-6 w-full mb-4"></div>
```

**CSS**: 
```css
.skeleton {
  background: linear-gradient(90deg, var(--border) 0%, rgba(...), var(--border) 100%);
  background-size: 200% 100%;
  animation: shimmer 2s infinite;
}
```

---

### 11. Модальное окно

```vue
<!-- Modal transition -->
<Transition 
  name="modal-overlay"
  @enter="onModalEnter"
>
  <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50">
    <Transition name="modal-content">
      <div class="card-premium fixed inset-4 md:inset-20">
        <!-- Содержимое модального окна -->
      </div>
    </Transition>
  </div>
</Transition>
```

---

### 12. Page transitions

```vue
<!-- RouterView с переходом -->
<Transition name="page">
  <RouterView />
</Transition>

<!-- CSS transitions -->
<!-- .page-enter-active, .page-leave-active { transition: all 0.3s ease; }
.page-enter-from { opacity: 0; transform: translateY(10px); }
.page-leave-to { opacity: 0; transform: translateY(-10px); } -->
```

---

## 🎯 Комбинированные примеры

### Карточка задания с анимацией

```vue
<div 
  class="card-premium animate-slide-in-up hover:scale-105 transition-transform cursor-pointer"
  :style="{ animationDelay: '0.2s' }"
>
  <div class="flex justify-between items-start mb-3">
    <div>
      <h3 class="text-lg font-bold">Домашнее задание</h3>
      <p class="text-xs text-text-muted mt-1">Дедлайн: 30.12.2024</p>
    </div>
    <span class="badge badge-accent">Активно</span>
  </div>
  
  <p class="text-sm text-text-muted mb-4">Решить 5 задач по математике</p>
  
  <div class="flex justify-between items-center mb-4">
    <span class="text-sm font-semibold">Прогресс</span>
    <span class="text-sm text-accent">24/42</span>
  </div>
  
  <div class="w-full bg-border rounded-full h-2 overflow-hidden">
    <div 
      class="bg-gradient-to-r from-accent to-accent-light h-full"
      style="width: 57%"
    ></div>
  </div>
  
  <button class="btn btn-gradient w-full mt-4 hover:scale-105">
    Просмотр
  </button>
</div>
```

---

### Form с валидацией и анимацией

```vue
<form @submit.prevent="submitForm" class="space-y-6 animate-slide-in-up">
  <!-- Email field -->
  <div class="form-group">
    <label class="form-label">Email</label>
    <input 
      v-model="form.email" 
      type="email"
      placeholder="example@mail.com"
      class="input w-full"
      @blur="validateEmail"
    />
    <p v-if="errors.email" class="text-xs text-danger mt-1">
      {{ errors.email }}
    </p>
  </div>
  
  <!-- Password field -->
  <div class="form-group">
    <label class="form-label">Пароль</label>
    <input 
      v-model="form.password" 
      type="password"
      placeholder="••••••••"
      class="input w-full"
    />
  </div>
  
  <!-- Submit button -->
  <button type="submit" class="btn btn-gradient w-full">
    Создать аккаунт
  </button>
</form>
```

---

### Chat сообщение с аватаром

```vue
<div class="flex gap-3 animate-slide-in-up">
  <!-- Avatar -->
  <div 
    class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 font-bold text-white"
    style="background: linear-gradient(135deg, var(--accent), var(--accent-light))"
  >
    {{ getInitials(senderName) }}
  </div>
  
  <!-- Message -->
  <div class="flex-1">
    <div class="flex items-center gap-2 mb-1">
      <span class="text-sm font-semibold">{{ senderName }}</span>
      <span class="text-xs text-text-muted">{{ formatTime(timestamp) }}</span>
    </div>
    <div class="chat-bubble bg-light">
      {{ message.text }}
    </div>
  </div>
</div>
```

---

## 📦 Классы утилит

### Анимации
```
.animate-fade-in
.animate-slide-in-up
.animate-slide-in-down
.animate-slide-in-left
.animate-slide-in-right
.animate-pulse
.animate-bounce
.animate-glow
.animate-rotate
.animate-scale-in
```

### Состояния
```
hover:scale-105
hover:shadow-lg
focus:outline-none
focus:ring-2
focus:ring-accent
active:scale-95
```

### Размеры
```
.spinner (20x20px)
.spinner-lg (40x40px)
.card-sm (16px padding)
.card (20px padding)
.card-lg (24px padding)
```

---

## 🎯 Рекомендации

1. **Используйте анимации умеренно** - не больше 0.3-0.5s для основных действий
2. **Комбинируйте эффекты** - fade-in + slide-up создают красивый результат
3. **Стаггируйте элементы** - используйте animation-delay для волнового эффекта
4. **Проверяйте на производительность** - используйте DevTools Performance
5. **Тестируйте на мобильных** - некоторые анимации могут быть тяжелыми

---

**Все компоненты готовы к использованию! 🚀**

