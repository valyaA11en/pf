<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0 flex-1">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Student Hub</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Мои задания</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Следите за дедлайнами, статусами сдач и комментариями преподавателя.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Всего заданий: {{ totalTasks }}</span>
              <span class="chip">Сдано: {{ submittedCount }}</span>
              <span class="chip">Проверено: {{ gradedCount }}</span>
              <span class="chip">В работе: {{ inProgressCount }}</span>
              <span class="chip">Опоздания: {{ lateSubmissions.length }}</span>
            </div>
            <p v-if="lastUpdated" class="text-xs text-text-muted mt-2">
              Последнее обновление: {{ lastUpdated }}
            </p>
          </div>
          <div class="grid grid-cols-2 gap-3 min-w-[240px] w-full lg:w-auto">
            <div class="stat-box">
              <div class="stat-box-label">Прогресс</div>
              <div class="stat-box-value text-gradient">{{ completionPercent }}%</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Оценок</div>
              <div class="stat-box-value">{{ gradedCount }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Ожидают проверку</div>
              <div class="stat-box-value" :style="{ color: 'var(--warning)' }">{{ pendingReviewCount }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Дедлайны 3 дня</div>
              <div class="stat-box-value">{{ upcomingDeadlines.length }}</div>
            </div>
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
        <button @click="loadDashboard" class="btn btn-ghost mt-4">Повторить</button>
      </div>

      <div v-else class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
          <div class="card-premium soft-panel card-floating">
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-lg font-extrabold" style="color: var(--text)">🎯 Активные задания</h2>
              <div class="flex items-center gap-2 text-xs text-text-muted">
                <span>Найдено: {{ filteredTasks.length }}</span>
                <button @click="loadDashboard" class="btn btn-ghost btn-sm">Обновить</button>
              </div>
            </div>

            <div class="flex flex-wrap gap-3 mb-4">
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
            </div>

            <div v-if="filteredTasks.length === 0" class="text-center p-10 text-text-muted">
              Пока нет активных заданий.
            </div>

            <div v-else class="grid md:grid-cols-2 gap-4">
              <div
                v-for="(task, index) in filteredTasks"
                :key="task.id"
                class="card-premium soft-panel card-floating animate-slide-in-up"
                :style="{ animationDelay: `${index * 0.03}s` }"
              >
                <div class="flex items-start justify-between gap-3">
                  <div class="min-w-0">
                    <h3 class="font-extrabold text-base" style="color: var(--text)">{{ task.title }}</h3>
                    <p class="text-xs text-text-muted mt-1 line-clamp-2">{{ task.description }}</p>
                  </div>
                  <span class="badge" :class="statusBadgeClass(task)">{{ statusLabel(task) }}</span>
                </div>

                <div class="flex items-center justify-between mt-4 text-xs text-text-muted">
                  <span>Дедлайн: {{ formatDate(task.due_date || task.deadline) }}</span>
                  <span v-if="task.max_grade">Макс: {{ task.max_grade }}</span>
                </div>

                <div class="flex items-center justify-between mt-4">
                  <div class="text-sm font-bold" :style="{ color: gradeColor(task) }">
                    {{ gradeLabel(task) }}
                  </div>
                  <router-link
                    :to="{ name: 'task-details', params: { id: task.id } }"
                    class="btn btn-ghost btn-sm"
                  >
                    Открыть
                  </router-link>
                </div>
              </div>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-lg font-extrabold" style="color: var(--text)">📬 Последние оценки</h2>
              <router-link v-if="gradedSubmissions.length" to="/student/grades" class="text-xs link-accent">
                Все оценки →
              </router-link>
            </div>

            <div v-if="gradedSubmissions.length === 0" class="text-sm text-text-muted">
              Пока нет оценённых работ.
            </div>

            <div v-else class="space-y-3">
              <div
                v-for="submission in gradedSubmissions"
                :key="submission.id"
                class="p-3 rounded-lg border border-border bg-white/80 flex items-start justify-between gap-4"
              >
                <div>
                  <div class="font-bold" style="color: var(--text)">{{ submission.taskTitle }}</div>
                  <div class="text-xs text-text-muted mt-1">Комментарий: {{ submission.feedback || '—' }}</div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-extrabold" :style="{ color: gradeColorByValue(submission.grade) }">
                    {{ submission.grade }}
                  </div>
                  <div class="text-xs text-text-muted">{{ formatDate(submission.gradedAt) }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">📌 Ближайшие дедлайны</div>
            <div class="mt-3 space-y-2">
              <div v-if="upcomingDeadlines.length === 0" class="text-xs text-text-muted">Нет срочных дедлайнов.</div>
              <div v-else v-for="task in upcomingDeadlines" :key="task.id" class="flex items-center justify-between">
                <span class="text-xs text-text-muted">{{ task.title }}</span>
                <span class="badge badge-warning">{{ formatDate(task.due_date || task.deadline) }}</span>
              </div>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">⏰ Опоздания</div>
            <div class="mt-3 space-y-2">
              <div v-if="lateSubmissions.length === 0" class="text-xs text-text-muted">Нет сдач с опозданием.</div>
              <div v-else v-for="submission in lateSubmissions" :key="submission.id" class="flex items-center justify-between">
                <span class="text-xs text-text-muted">{{ submission.task?.title || 'Задание' }}</span>
                <span class="badge badge-danger">{{ lateByText(submission) }}</span>
              </div>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">💬 Коммуникации</div>
            <p class="text-sm text-text-muted mt-2">
              Все обсуждения по заданиям собраны в одном чате. Переходите, чтобы уточнить детали.
            </p>
            <router-link to="/chat" class="btn btn-ghost w-full justify-center mt-4">Открыть чат</router-link>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">🎯 Советы</div>
            <ul class="mt-3 text-xs text-text-muted space-y-2">
              <li>• Сдавайте работу заранее, чтобы оставить время на доработку.</li>
              <li>• Используйте комментарии преподавателя как чек-лист.</li>
              <li>• Следите за статусами — это экономит время.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { submissionsAPI, tasksAPI } from '../services/api'

const user = ref(null)
const tasks = ref([])
const submissions = ref([])
const loading = ref(false)
const error = ref(null)
const lastUpdated = ref('')
const searchQuery = ref('')
const statusFilter = ref('all')

const statusOptions = [
  { value: 'all', label: 'Все' },
  { value: 'not_started', label: 'Не начато' },
  { value: 'draft', label: 'Черновик' },
  { value: 'submitted', label: 'На проверке' },
  { value: 'graded', label: 'Проверено' },
]

const submissionsByTask = computed(() => {
  const map = new Map()
  submissions.value.forEach((submission) => {
    map.set(Number(submission.task_id), submission)
  })
  return map
})

const totalTasks = computed(() => tasks.value.length)
const submittedCount = computed(() => submissions.value.filter(s => s.is_submitted).length)
const gradedCount = computed(() => submissions.value.filter(s => s.grade).length)
const inProgressCount = computed(() => submissions.value.filter(s => !s.is_submitted).length)
const pendingReviewCount = computed(() => submissions.value.filter(s => s.is_submitted && !s.grade).length)

const completionPercent = computed(() => {
  if (!totalTasks.value) return 0
  return Math.round((gradedCount.value / totalTasks.value) * 100)
})

const upcomingDeadlines = computed(() => {
  const now = Date.now()
  const threeDays = 3 * 24 * 60 * 60 * 1000
  return tasks.value
    .filter((task) => {
      if (!task.due_date && !task.deadline) return false
      const date = new Date(task.due_date || task.deadline)
      if (Number.isNaN(date.getTime())) return false
      return date.getTime() - now <= threeDays && date.getTime() - now >= 0
    })
    .slice(0, 4)
})

const isLateSubmission = (submission) => {
  if (submission?.is_late !== undefined && submission?.is_late !== null) {
    return !!submission.is_late
  }
  const dueDate = submission?.task?.due_date || submission?.task?.deadline
  if (!dueDate || !submission?.submitted_at) return false
  return new Date(submission.submitted_at).getTime() > new Date(dueDate).getTime()
}

const lateByText = (submission) => {
  if (!submission) return ''
  const hours = submission.late_by_hours
  if (hours !== null && hours !== undefined) return `+${hours} ч`
  const dueDate = submission?.task?.due_date || submission?.task?.deadline
  if (!dueDate || !submission?.submitted_at) return ''
  const diff = new Date(submission.submitted_at).getTime() - new Date(dueDate).getTime()
  const diffHours = Math.max(1, Math.round(diff / (1000 * 60 * 60)))
  return `+${diffHours} ч`
}

const lateSubmissions = computed(() => {
  return submissions.value
    .filter((submission) => submission.is_submitted && isLateSubmission(submission))
    .slice(0, 4)
})

const taskStatus = (task) => {
  const submission = submissionsByTask.value.get(Number(task.id))
  if (!submission) return 'not_started'
  if (submission.grade) return 'graded'
  if (submission.is_submitted) return 'submitted'
  return 'draft'
}

const filteredTasks = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()
  return tasks.value.filter((task) => {
    const status = taskStatus(task)
    const statusOk = statusFilter.value === 'all' || statusFilter.value === status
    const searchOk = !query || String(task.title || '').toLowerCase().includes(query)
    return statusOk && searchOk
  })
})

const gradedSubmissions = computed(() => {
  return submissions.value
    .filter((submission) => submission.grade)
    .slice(0, 3)
    .map((submission) => ({
      id: submission.id,
      taskTitle: submission.task?.title || 'Задание',
      grade: submission.grade?.grade ?? submission.grade,
      feedback: submission.grade?.feedback || submission.feedback,
      gradedAt: submission.grade?.graded_at || submission.updated_at,
    }))
})

const loadDashboard = async () => {
  if (!user.value) return
  loading.value = true
  error.value = null
  try {
    const [tasksResponse, submissionsResponse] = await Promise.all([
      tasksAPI.getAll(),
      submissionsAPI.getByStudentId(user.value.id),
    ])
    tasks.value = tasksResponse.data.data || []
    submissions.value = submissionsResponse.data.data || []
    lastUpdated.value = new Date().toLocaleString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить данные'
  } finally {
    loading.value = false
  }
}

const statusLabel = (task) => {
  const status = taskStatus(task)
  if (status === 'graded') return 'Проверено'
  if (status === 'submitted') return 'На проверке'
  if (status === 'draft') return 'Черновик'
  return 'Не начато'
}

const statusBadgeClass = (task) => {
  const status = taskStatus(task)
  if (status === 'graded') return 'badge-success'
  if (status === 'submitted') return 'badge-warning'
  if (status === 'draft') return 'badge-info'
  return 'badge-primary'
}

const gradeLabel = (task) => {
  const submission = submissionsByTask.value.get(Number(task.id))
  if (!submission || !submission.grade) return 'Оценка: —'
  return `Оценка: ${submission.grade.grade ?? submission.grade}`
}

const gradeColor = (task) => {
  const submission = submissionsByTask.value.get(Number(task.id))
  const value = submission?.grade?.grade ?? submission?.grade
  return gradeColorByValue(value)
}

const gradeColorByValue = (value) => {
  if (value === null || value === undefined) return 'var(--text-muted)'
  if (value >= 85) return 'var(--success)'
  if (value >= 70) return 'var(--accent)'
  if (value >= 50) return 'var(--warning)'
  return 'var(--danger)'
}

const formatDate = (date) => {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit' })
}

onMounted(() => {
  const userStr = localStorage.getItem('user')
  user.value = userStr ? JSON.parse(userStr) : null
  loadDashboard()
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
