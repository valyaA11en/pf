<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0 flex-1">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Teacher Studio</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Мои задания</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Управляйте заданиями, дедлайнами и прогрессом проверки в одном месте.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Всего: {{ totalTasks }}</span>
              <span class="chip">Активные: {{ activeCount }}</span>
              <span class="chip">Просрочены: {{ overdueCount }}</span>
              <span class="chip">Дедлайны 3 дня: {{ upcomingCount }}</span>
            </div>
            <p v-if="lastUpdated" class="text-xs text-text-muted mt-2">
              Последнее обновление: {{ lastUpdated }}
            </p>
          </div>
          <div class="grid grid-cols-2 gap-3 min-w-[240px] w-full lg:w-auto">
            <div class="stat-box">
              <div class="stat-box-label">Активные</div>
              <div class="stat-box-value text-gradient">{{ activeCount }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Проверок ожидают</div>
              <div class="stat-box-value" :style="{ color: pendingTotal > 0 ? 'var(--warning)' : 'var(--text)' }">
                {{ pendingTotal }}
              </div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Средняя оценка</div>
              <div class="stat-box-value">{{ avgGradeText }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Просрочены</div>
              <div class="stat-box-value" :style="{ color: overdueCount ? 'var(--danger)' : 'var(--text)' }">
                {{ overdueCount }}
              </div>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <router-link to="/tasks/create" class="btn btn-accent btn-sm hover:scale-105">➕ Новое задание</router-link>
            <button class="btn btn-ghost btn-sm" @click="loadTasks">Обновить</button>
          </div>
        </div>
      </section>

      <div v-if="loading" class="card-premium soft-panel card-floating p-10 text-center animate-slide-in-up">
        <div class="spinner-lg mx-auto mb-4"></div>
        <p class="text-text-muted">Загружаем задания...</p>
      </div>

      <div v-else-if="error" class="card-premium soft-panel card-floating p-8 text-center animate-slide-in-up">
        <div class="text-3xl mb-2">⚠️</div>
        <p class="text-text-muted">{{ error }}</p>
        <button @click="loadTasks" class="btn btn-ghost mt-4">Повторить</button>
      </div>

      <div v-else class="space-y-6">
        <div class="card-premium soft-panel card-floating animate-slide-in-up">
          <div class="flex flex-wrap items-center gap-3">
            <input
              v-model="searchQuery"
              type="text"
              class="input flex-1 min-w-[220px]"
              placeholder="Поиск по названию задания..."
            />
            <div class="flex flex-wrap gap-2">
              <button
                v-for="option in statusOptions"
                :key="option.value"
                class="chip"
                :class="{ active: statusFilter === option.value }"
                @click="statusFilter = option.value"
              >
                {{ option.label }}
              </button>
            </div>
            <span class="chip">Найдено: {{ filteredTasks.length }}</span>
          </div>
        </div>

        <div v-if="filteredTasks.length === 0" class="card-premium soft-panel card-floating p-10 text-center animate-slide-in-up">
          <div class="text-4xl mb-3">📭</div>
          <p class="text-text-muted">Нет заданий по текущему фильтру.</p>
          <router-link to="/tasks/create" class="btn btn-accent mt-4">Создать задание</router-link>
        </div>

        <div v-else class="grid md:grid-cols-2 gap-6">
          <TaskCard
            v-for="(task, index) in filteredTasks"
            :key="task.id"
            :task="task"
            class="animate-slide-in-up"
            :style="{ animationDelay: `${index * 0.05}s` }"
          />
        </div>
        <div v-if="canPaginate" class="flex items-center justify-center gap-3">
          <button class="btn btn-ghost btn-sm" :disabled="page <= 1" @click="goToPage(page - 1)">Назад</button>
          <span class="text-xs text-text-muted">Страница {{ page }} из {{ pagination.last_page }}</span>
          <button class="btn btn-ghost btn-sm" :disabled="page >= pagination.last_page" @click="goToPage(page + 1)">Вперёд</button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import TaskCard from '../components/TaskCard.vue'
import { tasksAPI } from '../services/api'

const user = ref(null)
const tasks = ref([])
const loading = ref(false)
const error = ref(null)
const lastUpdated = ref('')

const searchQuery = ref('')
const statusFilter = ref('all')

const page = ref(1)
const perPage = ref(8)
const pagination = ref({ current_page: 1, last_page: 1, per_page: perPage.value, total: 0 })
const stats = ref({ total: 0, active: 0, overdue: 0, upcoming: 0 })

const statusOptions = [
  { value: 'all', label: '???' },
  { value: 'active', label: '????????' },
  { value: 'closed', label: '????????' },
  { value: 'overdue', label: '????????????' },
]

const normalizeTask = (task) => {
  const submissions = task.submissions || []
  const submitted = submissions.filter((s) => s.is_submitted).length
  const reviewed = submissions.filter((s) => s.grade).length
  const avgGrade = reviewed
    ? submissions.reduce((sum, s) => sum + (s.grade?.grade || 0), 0) / reviewed
    : null

  return {
    ...task,
    deadline: task.due_date,
    total: submissions.length,
    submitted,
    reviewed,
    avgGrade: avgGrade ? Number(avgGrade.toFixed(1)) : null,
  }
}

const isOverdue = (task) => {
  if (!task.is_active) return false
  const due = new Date(task.due_date || task.deadline)
  if (Number.isNaN(due.getTime())) return false
  return due.getTime() < Date.now()
}

const totalTasks = computed(() => stats.value.total || pagination.value.total || tasks.value.length)
const activeCount = computed(() => stats.value.active || tasks.value.filter((t) => t.is_active).length)
const overdueCount = computed(() => stats.value.overdue || tasks.value.filter(isOverdue).length)

const upcomingCount = computed(() => {
  if (stats.value.upcoming) return stats.value.upcoming
  const now = Date.now()
  const threeDays = 3 * 24 * 60 * 60 * 1000
  return tasks.value.filter((task) => {
    if (!task.is_active) return false
    const d = new Date(task.due_date || task.deadline)
    if (Number.isNaN(d.getTime())) return false
    const end = new Date(d)
    end.setHours(23, 59, 59, 999)
    const diff = end.getTime() - now
    return diff >= 0 && diff <= threeDays
  }).length
})

const pendingTotal = computed(() => {
  return tasks.value.reduce((sum, t) => {
    const total = Number(t.total ?? 0)
    const reviewed = Number(t.reviewed ?? 0)
    return sum + Math.max(0, total - reviewed)
  }, 0)
})

const avgGradeText = computed(() => {
  const graded = tasks.value.filter((t) => typeof t.avgGrade === 'number')
  if (!graded.length) return '?'
  const avg = graded.reduce((s, t) => s + t.avgGrade, 0) / graded.length
  return avg.toFixed(1)
})

const filteredTasks = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()
  return tasks.value.filter((task) => {
    const matchesQuery = !query || String(task.title || '').toLowerCase().includes(query)
    if (!matchesQuery) return false
    if (statusFilter.value === 'active') return task.is_active
    if (statusFilter.value === 'closed') return !task.is_active
    if (statusFilter.value === 'overdue') return isOverdue(task)
    return true
  })
})

const canPaginate = computed(() => pagination.value.last_page > 1)

const applyMeta = (meta) => {
  const fallback = {
    total: tasks.value.length,
    active: tasks.value.filter((t) => t.is_active).length,
    overdue: tasks.value.filter(isOverdue).length,
    upcoming: upcomingCount.value,
  }

  if (!meta) {
    pagination.value = { current_page: 1, last_page: 1, per_page: perPage.value, total: fallback.total }
    stats.value = fallback
    return
  }

  pagination.value = {
    current_page: meta.current_page ?? page.value,
    last_page: meta.last_page ?? 1,
    per_page: meta.per_page ?? perPage.value,
    total: meta.total ?? fallback.total,
  }

  stats.value = {
    ...fallback,
    ...(meta.stats || {}),
  }
}

const goToPage = (nextPage) => {
  const last = pagination.value.last_page || 1
  if (nextPage < 1 || nextPage > last) return
  page.value = nextPage
  loadTasks()
}

const loadTasks = async () => {
  if (!user.value) return
  loading.value = true
  error.value = null
  try {
    const response = await tasksAPI.getByTeacher(user.value.id, { page: page.value, per_page: perPage.value })
    tasks.value = (response.data.data || []).map(normalizeTask)
    applyMeta(response.data.meta)
    lastUpdated.value = new Date().toLocaleString('ru-RU', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    })
  } catch (err) {
    error.value = err.response?.data?.message || '?? ??????? ????????? ???????'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  const userStr = localStorage.getItem('user')
  user.value = userStr ? JSON.parse(userStr) : null
  loadTasks()
})
</script>
