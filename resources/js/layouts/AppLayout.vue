<template>
  <div v-if="isPublic" class="public-shell">
    <header class="public-topbar">
      <router-link to="/" class="public-brand">
        <div class="logo-badge">TS</div>
        <div class="brand-text">
          <div class="brand-title">Teacher Studio</div>
          <div class="brand-subtitle">Education Portal</div>
        </div>
      </router-link>
      <nav class="public-nav">
        <template v-if="route.name === 'home'">
          <a href="#features" class="public-link">Возможности</a>
          <a href="#flow" class="public-link">Как работает</a>
          <a href="#signin" class="public-link">Вход</a>
          <router-link to="/register/teacher" class="public-link">Для преподавателей</router-link>
          <router-link to="/register/student" class="public-link">Для студентов</router-link>
          <router-link to="/register/teacher" class="btn btn-accent btn-sm">Регистрация</router-link>
        </template>
        <template v-else>
          <router-link to="/" class="public-link">На главную</router-link>
          <router-link :to="{ path: '/', hash: '#signin' }" class="public-link">Войти</router-link>
          <router-link to="/register/student" class="public-link">Студентам</router-link>
          <router-link to="/register/teacher" class="btn btn-accent btn-sm">Регистрация</router-link>
        </template>
      </nav>
        </header>

    <main class="public-content">
      <slot />
    </main>
  </div>

  <div v-else class="app-frame" :class="{ 'sidebar-collapsed': isSidebarCollapsed }">
    <aside class="app-sidebar">
      <div class="sidebar-brand">
        <div class="logo-badge">TS</div>
        <div class="brand-text">
          <div class="brand-title">Teacher Studio</div>
          <div class="brand-subtitle">Portal</div>
        </div>
        <button class="sidebar-toggle" @click="toggleSidebar">
          {{ isSidebarCollapsed ? '→' : '←' }}
        </button>
      </div>

      <div class="sidebar-profile">
        <div class="sidebar-avatar">
          <img
            :src="faviconUrl"
            alt="User"
            class="w-full h-full object-cover"
          />
        </div>
        <div class="profile-meta">
          <div class="profile-name">{{ userName }}</div>
          <div class="profile-role">{{ userRole }}</div>
        </div>
      </div>

      <nav class="sidebar-nav">
        <div class="sidebar-section-title">Основное</div>
        <router-link
          :to="isStudent ? '/student' : '/dashboard'"
          class="sidebar-link"
          active-class="active"
        >
          <span class="icon"><LayoutDashboard class="w-4 h-4" /></span>
          <span class="sidebar-label">{{ isStudent ? 'Мои задания' : 'Дашборд' }}</span>
        </router-link>
        <router-link
          v-if="isTeacher"
          to="/grades"
          class="sidebar-link"
          active-class="active"
        >
          <span class="icon"><GraduationCap class="w-4 h-4" /></span>
          <span class="sidebar-label">Оценки</span>
        </router-link>
        <router-link
          v-else-if="isStudent"
          to="/student/grades"
          class="sidebar-link"
          active-class="active"
        >
          <span class="icon"><GraduationCap class="w-4 h-4" /></span>
          <span class="sidebar-label">Мои оценки</span>
        </router-link>
        <router-link to="/chat" class="sidebar-link" active-class="active">
          <span class="icon chat-icon">
            <MessageCircle class="w-4 h-4" />
            <span v-if="chatUnreadCount" class="chat-badge">{{ chatUnreadCount }}</span>
          </span>
          <span class="sidebar-label">Сообщения</span>
        </router-link>

        <div class="sidebar-section-title">Учебный процесс</div>
        <router-link v-if="isTeacher" to="/groups" class="sidebar-link" active-class="active">
          <span class="icon"><Users2 class="w-4 h-4" /></span>
          <span class="sidebar-label">Группы</span>
        </router-link>
        <router-link v-if="isTeacher" to="/tasks" class="sidebar-link" active-class="active">
          <span class="icon"><ListTodo class="w-4 h-4" /></span>
          <span class="sidebar-label">Мои задания</span>
        </router-link>
        <router-link v-if="isTeacher" to="/tasks/create" class="sidebar-link" active-class="active">
          <span class="icon"><Plus class="w-4 h-4" /></span>
          <span class="sidebar-label">Новое задание</span>
        </router-link>
        <router-link to="/account" class="sidebar-link" active-class="active">
          <span class="icon"><UserCircle class="w-4 h-4" /></span>
          <span class="sidebar-label">Профиль</span>
        </router-link>
      </nav>

      <div class="sidebar-footer">
        <button type="button" class="sidebar-link" @click="handleLogout">
          <span class="icon"><LogOut class="w-4 h-4" /></span>
          <span class="sidebar-label">Выход</span>
        </button>
      </div>
    </aside>

    <main class="app-main">
      <header class="app-topbar">
        <div>
          <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Teacher Studio</div>
          <div class="text-2xl font-extrabold" style="color: var(--text)">
            {{ isStudent ? 'Панель студента' : 'Панель преподавателя' }}
          </div>
        </div>
        <div class="topbar-search">
          <Search class="w-4 h-4" style="color: var(--text-lighter)" />
          <input
            v-model="searchQuery"
            :placeholder="isStudent ? 'Поиск по заданиям и дедлайнам...' : 'Поиск по студентам, заданиям, группам...'"
          />
        </div>
        <div class="topbar-actions">
          <router-link v-if="isTeacher" to="/tasks/create" class="topbar-button">Создать задание</router-link>
          <router-link v-else to="/student" class="topbar-button">Мои задания</router-link>
          <div class="topbar-pill">{{ isStudent ? 'Личный прогресс' : 'Недельный обзор' }}</div>
          <div class="topbar-pill">🔔</div>
        </div>
        <div v-if="deadlineToasts.length" class="topbar-toast-stack">
          <div v-for="toast in deadlineToasts" :key="toast.id" class="toast topbar-toast" :class="toast.type">
            <div class="topbar-toast-content">
              <div class="text-sm font-semibold">{{ toast.title }}</div>
              <div class="text-xs text-text-muted mt-1">{{ toast.message }}</div>
            </div>
            <button type="button" class="topbar-toast-close" aria-label="Dismiss" @click="dismissDeadlineToast(toast.id)">
              &times;
            </button>
          </div>
        </div>
      </header>

      <div class="app-content">
        <slot />
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { GraduationCap, LayoutDashboard, ListTodo, LogOut, MessageCircle, Plus, Search, UserCircle, Users2 } from 'lucide-vue-next'
import faviconUrl from '../assets/favicon.ico'
import { messagesAPI, tasksAPI, usersAPI } from '../services/api'

const route = useRoute()
const router = useRouter()
const searchQuery = ref('')
const user = ref(null)
const isSidebarCollapsed = ref(false)
const deadlineToasts = ref([])
const deadlineToastTtlMs = 12000
const deadlineRefreshMs = 5 * 60 * 1000
const deadlineToastTimers = new Map()
let deadlineInterval = null
const chatUnreadCount = ref(0)
const chatRefreshMs = 60 * 1000
const chatReadKey = 'chat:read'
let chatInterval = null

const isPublic = computed(() => ['home', 'teacher-register', 'student-register'].includes(route.name))
const isTeacher = computed(() => user.value?.role === 'teacher')
const isStudent = computed(() => user.value?.role === 'student')

const userName = computed(() => user.value?.name || 'Преподаватель')
const userRole = computed(() => {
  const role = user.value?.role
  if (role === 'teacher') return 'Преподаватель'
  if (role === 'student') return 'Студент'
  return 'Учебный профиль'
})

const formatDateShort = (dateStr) => {
  if (!dateStr) return '—'
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return '—'
  return date.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit' })
}

const dismissDeadlineToast = (id) => {
  deadlineToasts.value = deadlineToasts.value.filter((toast) => toast.id !== id)
  const timer = deadlineToastTimers.get(id)
  if (timer) {
    clearTimeout(timer)
    deadlineToastTimers.delete(id)
  }
}

const setDeadlineToasts = (toasts) => {
  deadlineToastTimers.forEach((timer) => clearTimeout(timer))
  deadlineToastTimers.clear()
  deadlineToasts.value = toasts
  toasts.forEach((toast) => {
    const timer = setTimeout(() => dismissDeadlineToast(toast.id), deadlineToastTtlMs)
    deadlineToastTimers.set(toast.id, timer)
  })
}

const buildDeadlineToasts = (tasks) => {
  const now = Date.now()
  const soonWindowMs = 72 * 60 * 60 * 1000
  const mapped = (tasks || [])
    .map((task) => {
      const dueDate = task.due_date || task.deadline
      const dueTs = dueDate ? new Date(dueDate).getTime() : Number.NaN
      return {
        id: task.id,
        title: task.title || 'Задание',
        dueDate,
        dueTs,
        isActive: task.is_active !== false,
      }
    })
    .filter((task) => !Number.isNaN(task.dueTs))

  const active = mapped.filter((task) => task.isActive)
  const overdue = active.filter((task) => task.dueTs < now).sort((a, b) => a.dueTs - b.dueTs)
  const soon = active
    .filter((task) => task.dueTs >= now && task.dueTs - now <= soonWindowMs)
    .sort((a, b) => a.dueTs - b.dueTs)

  const toasts = []
  if (overdue.length) {
    const next = overdue[0]
    toasts.push({
      id: 'deadline-overdue',
      type: 'error',
      title: 'Просроченные дедлайны',
      message: `${overdue.length} • Ближайший: ${next.title} — ${formatDateShort(next.dueDate)}`,
    })
  }
  if (soon.length) {
    const next = soon[0]
    const extra = soon.length > 1 ? ` • еще ${soon.length - 1}` : ''
    toasts.push({
      id: 'deadline-soon',
      type: 'warning',
      title: 'Ближайшие дедлайны',
      message: `${next.title} — ${formatDateShort(next.dueDate)}${extra}`,
    })
  }
  return toasts
}

const refreshDeadlineToasts = async () => {
  if (isPublic.value || !user.value) return
  try {
    const response = isTeacher.value
      ? await tasksAPI.getByTeacher(user.value.id)
      : await tasksAPI.getAll()
    const payload = response?.data?.data || response?.data || []
    setDeadlineToasts(buildDeadlineToasts(payload))
  } catch (err) {
    // ignore toast refresh errors
  }
}

const getChatReadMap = () => {
  try {
    const raw = localStorage.getItem(chatReadKey)
    return raw ? JSON.parse(raw) : {}
  } catch (err) {
    return {}
  }
}

const computeChatUnread = (conversationsList) => {
  const readMap = getChatReadMap()
  return (conversationsList || []).reduce((count, conv) => {
    const lastId = conv.lastMessageId || 0
    const readId = readMap[conv.id] || 0
    return lastId > readId ? count + 1 : count
  }, 0)
}

const refreshChatUnread = async () => {
  if (isPublic.value || !user.value) {
    chatUnreadCount.value = 0
    return
  }
  try {
    const response = await messagesAPI.getConversations({ limit: 80 })
    const payload = response?.data?.data || response?.data || []
    chatUnreadCount.value = computeChatUnread(payload)
  } catch (err) {
    // ignore chat badge refresh errors
  }
}

const handleChatStorage = (event) => {
  if (event.key === chatReadKey) {
    refreshChatUnread()
  }
}

const handleChatReadEvent = () => {
  refreshChatUnread()
}

const toggleSidebar = () => {
  isSidebarCollapsed.value = !isSidebarCollapsed.value
  localStorage.setItem('sidebarCollapsed', isSidebarCollapsed.value ? '1' : '0')
}

const handleLogout = async () => {
  try {
    await usersAPI.logout()
  } catch (err) {
    // ignore network errors, still clear local state
  } finally {
    localStorage.removeItem('authToken')
    localStorage.removeItem('user')
    router.push({ name: 'home' })
  }
}

onMounted(() => {
  const rawUser = localStorage.getItem('user')
  if (rawUser) {
    try {
      user.value = JSON.parse(rawUser)
    } catch (err) {
      user.value = null
    }
  }
  isSidebarCollapsed.value = localStorage.getItem('sidebarCollapsed') === '1'
  refreshDeadlineToasts()
  if (deadlineInterval) clearInterval(deadlineInterval)
  deadlineInterval = setInterval(refreshDeadlineToasts, deadlineRefreshMs)
  refreshChatUnread()
  if (chatInterval) clearInterval(chatInterval)
  chatInterval = setInterval(refreshChatUnread, chatRefreshMs)
  window.addEventListener('storage', handleChatStorage)
  window.addEventListener('chat:read', handleChatReadEvent)
})

watch([isTeacher, isStudent], () => {
  refreshDeadlineToasts()
})

watch(isPublic, (val) => {
  if (val) {
    setDeadlineToasts([])
    chatUnreadCount.value = 0
  } else {
    refreshDeadlineToasts()
    refreshChatUnread()
  }
})

watch(user, (val) => {
  if (val) {
    refreshChatUnread()
  } else {
    chatUnreadCount.value = 0
  }
})

onBeforeUnmount(() => {
  if (deadlineInterval) {
    clearInterval(deadlineInterval)
    deadlineInterval = null
  }
  if (chatInterval) {
    clearInterval(chatInterval)
    chatInterval = null
  }
  deadlineToastTimers.forEach((timer) => clearTimeout(timer))
  deadlineToastTimers.clear()
  window.removeEventListener('storage', handleChatStorage)
  window.removeEventListener('chat:read', handleChatReadEvent)
})
</script>
