# Teacher Studio - Design System Documentation

## 🎨 Theme Overview
A premium, minimalist design system for an educational platform with progress mapping and interactive task management.

### Color Palettes

#### **Variant B (Default) - Premium Minimalism**
- **Primary:** `#0f172a` (Dark Navy)
- **Primary Dark:** `#0b1220`
- **Primary Light:** `#1e293b`
- **Accent:** `#22c55e` (Fresh Green)
- **Accent Light:** `#4ade80`
- **Accent Dark:** `#16a34a`
- **Secondary:** `#f59e0b` (Amber)
- **Background:** `#f8fafc` (Light)
- **Text:** `#0f172a` (Dark)

#### **Variant A (Warm Academic) - Optional**
*To enable, add `theme-academic` class on `<body>`*
- **Primary:** `#7c3aed` (Purple)
- **Accent:** `#f59e0b` (Amber)
- **Background:** `#faf7ff`

---

## 🧩 Component Classes

### **Buttons**
```html
<!-- Primary -->
<button class="btn btn-primary">Primary Action</button>

<!-- Success (Accent) -->
<button class="btn btn-success">Submit</button>

<!-- Secondary -->
<button class="btn btn-secondary">Secondary</button>

<!-- Ghost -->
<button class="btn btn-ghost">Cancel</button>

<!-- Sizes -->
<button class="btn btn-sm">Small</button>
<button class="btn btn-lg">Large</button>
```

### **Cards**
```html
<!-- Standard -->
<div class="card">Content</div>

<!-- Large -->
<div class="card card-lg">Content</div>

<!-- Small -->
<div class="card card-sm">Content</div>
```

### **Badges**
```html
<span class="badge badge-success">Completed</span>
<span class="badge badge-warning">Pending</span>
<span class="badge badge-danger">Failed</span>
<span class="badge badge-primary">Info</span>
<span class="badge badge-accent">Submitted</span>
```

### **Inputs & Forms**
```html
<input type="text" class="input" placeholder="Enter text">
<select class="select">
  <option>Option 1</option>
</select>
```

### **Progress Bars**
```html
<div class="progress">
  <div class="progress-bar" style="width: 65%"></div>
</div>

<!-- Large -->
<div class="progress progress-lg">
  <div class="progress-bar" style="width: 45%"></div>
</div>
```

---

## 📋 Task Card System (Studio Specific)

### **Task Card Structure**
```html
<div class="task-card">
  <!-- Header with title and priority badge -->
  <div class="task-card-header">
    <div>
      <div class="task-card-title">JavaScript Basics</div>
      <div class="task-card-desc">Learn fundamentals</div>
    </div>
    <span class="badge badge-warning">High</span>
  </div>

  <!-- Stats Grid (Submitted / Reviewed / Avg Grade) -->
  <div class="task-stats">
    <div class="stat-box">
      <div class="stat-box-value">12</div>
      <div class="stat-box-label">Сдали из 20</div>
    </div>
    <div class="stat-box">
      <div class="stat-box-value">8</div>
      <div class="stat-box-label">Проверено</div>
    </div>
    <div class="stat-box">
      <div class="stat-box-value">84</div>
      <div class="stat-box-label">Средняя оценка</div>
    </div>
  </div>

  <!-- Progress Track -->
  <div class="progress-track">
    <div class="progress-label">
      <span>Прогресс проверки</span>
      <span>67%</span>
    </div>
    <div class="progress">
      <div class="progress-bar" style="width: 67%"></div>
    </div>
  </div>

  <!-- Quick Review Button -->
  <button class="quick-review-btn">
    ✓ Быстрая проверка
  </button>
</div>
```

---

## 💬 Chat System (Inside Tasks)

```html
<div class="task-chat">
  <!-- Messages Container -->
  <div class="chat-messages">
    <!-- Message from Teacher -->
    <div class="chat-message">
      <div class="chat-avatar">ПР</div>
      <div>
        <div class="chat-bubble">
          <div class="chat-bubble-author">Проф. Иванов</div>
          Great submission! Few improvements needed...
          <div class="chat-bubble-time">10:30 AM</div>
        </div>
      </div>
    </div>

    <!-- Message from Student -->
    <div class="chat-message">
      <div class="chat-avatar">АС</div>
      <div>
        <div class="chat-bubble">
          <div class="chat-bubble-author">Алексей Сидоров</div>
          Thank you for the feedback!
          <div class="chat-bubble-time">11:15 AM</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Input -->
  <div class="chat-input-group">
    <input type="text" class="input" placeholder="Write a comment...">
    <button class="btn btn-primary">Send</button>
  </div>
</div>
```

---

## 📊 Analytics Cards

```html
<div class="analytics-card">
  <div class="analytics-title">Submission Rate</div>
  <div class="analytics-value">78%</div>
  
  <div class="analytics-chart-bar">
    <div class="analytics-chart-bar-fill" style="width: 78%"></div>
  </div>
</div>
```

---

## 🎯 Status Indicators

```html
<!-- Submitted -->
<span class="status-submitted">✓ Submitted</span>

<!-- Pending -->
<span class="status-pending">⏳ Pending Review</span>

<!-- Graded -->
<span class="status-graded">✓ Graded (85/100)</span>
```

---

## 🔤 Typography Classes

```html
<div class="text-muted">Muted text</div>
<div class="text-lighter">Lighter text</div>
<div class="text-sm-muted">Small muted</div>
<div class="text-xs-muted">Extra small muted</div>
```

---

## 📐 Layout Grids

```html
<!-- 2-column responsive grid -->
<div class="grid-2">
  <div class="card">Item 1</div>
  <div class="card">Item 2</div>
</div>

<!-- 3-column responsive grid -->
<div class="grid-3">
  <div class="card">Item 1</div>
  <div class="card">Item 2</div>
  <div class="card">Item 3</div>
</div>

<!-- 4-column responsive grid -->
<div class="grid-4">
  <div class="card">Item 1</div>
  <div class="card">Item 2</div>
  <div class="card">Item 3</div>
  <div class="card">Item 4</div>
</div>
```

---

## 🎬 Animations

```html
<!-- Fade In -->
<div class="animate-fade-in">Content</div>

<!-- Slide Up -->
<div class="animate-slide-up">Content</div>

<!-- Slide Down -->
<div class="animate-slide-down">Content</div>
```

---

## 🎨 Gradients

```html
<div class="gradient-primary">Primary gradient</div>
<div class="gradient-accent">Accent gradient</div>
<div class="gradient-warm">Warm gradient (academic)</div>
```

---

## 📱 Responsive Containers

```html
<!-- Standard (max 1200px) -->
<div class="container">Content</div>

<!-- Small (max 800px) -->
<div class="container container-sm">Content</div>

<!-- Large (max 1400px) -->
<div class="container container-lg">Content</div>
```

---

## 🌙 Theme Switching

To enable Warm Academic theme:

```html
<body class="theme-academic">
  <!-- Content will automatically use purple + amber palette -->
</body>
```

Or dynamically:
```javascript
document.body.classList.add('theme-academic');
```

---

## 📊 Complete Example: Full Dashboard Page

```vue
<template>
  <div class="container">
    <!-- Header Section -->
    <div class="section mb-8">
      <div class="section-title">Dashboard</div>
      <div class="section-desc">Manage your courses and track progress</div>
    </div>

    <!-- Quick Stats -->
    <div class="grid-4 mb-8">
      <div class="card">
        <div class="analytics-title">Active Tasks</div>
        <div class="analytics-value">12</div>
      </div>
      <div class="card">
        <div class="analytics-title">Submissions</div>
        <div class="analytics-value">156</div>
      </div>
      <div class="card">
        <div class="analytics-title">Avg Grade</div>
        <div class="analytics-value">84%</div>
      </div>
      <div class="card">
        <div class="analytics-title">Pending</div>
        <div class="analytics-value">24</div>
      </div>
    </div>

    <!-- Task Cards Grid -->
    <div class="section">
      <div class="section-title">Your Tasks</div>
      <div class="grid-2">
        <div class="task-card">
          <!-- Task content using task-card components -->
        </div>
      </div>
    </div>
  </div>
</template>
```

---

## 🚀 CSS Variables

All colors use CSS custom properties for easy theming:

```css
:root {
  --primary: #0f172a;
  --accent: #22c55e;
  --text: #0f172a;
  --border: #e2e8f0;
  /* etc. */
}
```

Modify in JavaScript:
```javascript
document.documentElement.style.setProperty('--accent', '#ff6b35');
```

---

## 📋 Files

- **CSS:** `resources/css/app.css` - Design system & component styles
- **Components:** `resources/js/components/*.vue` - Vue components
- **Pages:** `resources/js/pages/*.vue` - Page layouts

---

## ✅ Implementation Checklist

- [x] Base theme colors (Variant B default + Variant A optional)
- [x] Button system (primary, success, secondary, ghost + sizes)
- [x] Badge system
- [x] Card components
- [x] Form inputs
- [x] Progress bars
- [x] Task cards with stats grid
- [x] Progress tracking UI
- [x] Quick review button styling
- [x] Chat/message system
- [x] Analytics cards
- [x] Status indicators
- [x] Responsive grids
- [x] Gradient overlays
- [x] Animations
- [x] Typography scale
- [x] Shadows system
- [x] Table styles
- [x] Modal/overlay styles

---

**Last Updated:** January 31, 2026
**Design System:** Teacher Studio v1.0
