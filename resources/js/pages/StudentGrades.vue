<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0 flex-1">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Student Grades</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Мои оценки</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Все оценки, комментарии и статусы сдач в одном месте.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Работ: {{ gradesData.length }}</span>
              <span class="chip">Оценено: {{ totalGraded }}</span>
              <span class="chip">Ожидают: {{ pendingGrades }}</span>
              <span class="chip">Средняя: {{ avgGrade.toFixed(1) }}</span>
            </div>
            <p v-if="lastOverviewStamp" class="text-xs text-text-muted mt-2">
              Последнее обновление: {{ lastUpdatedText }}
            </p>
          </div>
          <div class="grid grid-cols-2 gap-3 min-w-[240px] w-full lg:w-auto">
            <div class="stat-box">
              <div class="stat-box-label">Средняя оценка</div>
              <div class="stat-box-value text-gradient">{{ avgGrade.toFixed(1) }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Процент выполнения</div>
              <div class="stat-box-value">{{ completionPercent }}%</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Оценено</div>
              <div class="stat-box-value">{{ totalGraded }}</div>
            </div>
            <div class="stat-box">
              <div class="stat-box-label">Ожидают</div>
              <div class="stat-box-value" :style="{ color: 'var(--warning)' }">{{ pendingGrades }}</div>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button class="btn btn-ghost btn-sm" @click="downloadExport('csv')" :disabled="exporting">
              {{ exporting ? 'Экспорт...' : 'CSV' }}
            </button>
            <button class="btn btn-ghost btn-sm" @click="downloadExport('xlsx')" :disabled="exporting">
              XLSX
            </button>
            <button class="btn btn-ghost btn-sm" @click="downloadExport('pdf')" :disabled="exporting">
              PDF
            </button>
            <button class="btn btn-ghost btn-sm" @click="loadGrades">Обновить</button>
          </div>
        </div>
      </section>

      <div v-if="loading" class="card-premium soft-panel card-floating p-10 text-center animate-slide-in-up">
        <div class="spinner-lg mx-auto mb-4"></div>
        <p class="text-text-muted">Загружаем оценки...</p>
      </div>

      <div v-else-if="error" class="card-premium soft-panel card-floating p-8 text-center animate-slide-in-up">
        <div class="text-3xl mb-2">⚠️</div>
        <p class="text-text-muted">{{ error }}</p>
        <button @click="loadGrades" class="btn btn-ghost mt-4">Повторить</button>
      </div>

      <div v-else class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="flex flex-wrap gap-4 mb-4">
          <div class="flex-1 min-w-64">
            <label class="form-label">Поиск</label>
            <input v-model="searchQuery" class="input" placeholder="Название задания..." />
          </div>
          <div class="flex-1 min-w-64">
            <label class="form-label">Сортировка</label>
            <select v-model="sortBy" class="input">
              <option value="date">По дате</option>
              <option value="grade_high">По оценке (выше)</option>
              <option value="grade_low">По оценке (ниже)</option>
              <option value="name">По названию</option>
            </select>
          </div>
          <div class="flex-1 min-w-64">
            <label class="form-label">Статус</label>
            <select v-model="statusFilter" class="input">
              <option value="all">Все</option>
              <option value="graded">Оценено</option>
              <option value="pending">Ожидает</option>
            </select>
          </div>
        </div>

        <div class="overflow-x-auto table-shell">
          <table class="w-full">
            <thead>
              <tr style="background-color: var(--surface-2); border-bottom: 2px solid var(--border)">
                <th class="text-left px-4 py-3 font-semibold text-text-muted text-sm">Задание</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Оценка</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Статус</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Комментарий</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Дата</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(grade, index) in filteredGrades"
                :key="grade.id"
                class="border-b hover:bg-light transition"
                :style="{ animationDelay: `${index * 0.04}s` }"
              >
                <td class="px-4 py-3 font-medium text-text">{{ grade.taskName }}</td>
                <td class="px-4 py-3 text-center font-bold">
                  <span v-if="grade.grade !== null" :style="{ color: getGradeColor(grade.grade) }">
                    {{ grade.grade }}
                  </span>
                  <span v-else class="text-text-muted">—</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <span v-if="grade.grade !== null" class="badge badge-success">✅ Оценено</span>
                  <span v-else class="badge" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning)">⏳ Ожидает</span>
                </td>
                <td class="px-4 py-3 text-center text-xs text-text-muted">
                  {{ grade.feedback || '—' }}
                </td>
                <td class="px-4 py-3 text-center text-xs text-text-muted">
                  {{ formatDate(grade.date) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="filteredGrades.length === 0" class="p-12 text-center">
          <div class="text-4xl mb-3">📭</div>
          <p class="text-text-muted">Нет оценок для отображения</p>
        </div>
      </div>

      <div class="grid md:grid-cols-2 gap-6 mt-8 animate-slide-in-up">
        <div class="card-premium soft-panel card-floating">
          <h3 class="font-bold text-text mb-4 flex items-center gap-2">
            <span class="text-lg">📊</span> Распределение оценок
          </h3>
          <div class="space-y-3">
            <div v-for="range in gradeRanges" :key="range.label" class="flex items-center gap-3">
              <span class="w-16 text-sm font-semibold" :style="{ color: range.color }">
                {{ range.label }}
              </span>
              <div class="flex-1 bg-border rounded-full h-2 overflow-hidden">
                <div
                  class="h-full transition-all duration-500"
                  :style="{ width: range.percent + '%', backgroundColor: range.color }"
                ></div>
              </div>
              <span class="w-12 text-right text-sm font-bold">{{ range.count }}</span>
            </div>
          </div>
        </div>

        <div class="card-premium soft-panel card-floating">
          <h3 class="font-bold text-text mb-4 flex items-center gap-2">
            <span class="text-lg">⚡</span> Активность
          </h3>
          <div class="space-y-3">
            <div class="flex justify-between items-center p-2 rounded hover:bg-light transition">
              <span class="text-sm text-text-muted">Оценено сегодня</span>
              <span class="font-bold text-accent">{{ todayGraded }}</span>
            </div>
            <div class="flex justify-between items-center p-2 rounded hover:bg-light transition">
              <span class="text-sm text-text-muted">На этой неделе</span>
              <span class="font-bold text-accent">{{ weekGraded }}</span>
            </div>
            <div class="flex justify-between items-center p-2 rounded hover:bg-light transition">
              <span class="text-sm text-text-muted">Средняя буква</span>
              <span class="font-bold text-accent">{{ letterAverage }}</span>
            </div>
          </div>

          <div class="mt-4">
            <div class="text-xs text-text-muted mb-2">Динамика оценок</div>
            <div v-if="sparklinePoints" class="rounded-lg p-3" style="background: var(--surface-2); border: 1px solid var(--border);">
              <svg viewBox="0 0 220 80" class="w-full h-[80px]">
                <defs>
                  <linearGradient :id="sparklineGradientId" x1="0" x2="1">
                    <stop offset="0%" stop-color="#14b8a6" />
                    <stop offset="100%" stop-color="#2563eb" />
                  </linearGradient>
                </defs>
                <polyline
                  :points="sparklinePoints"
                  fill="none"
                  :stroke="`url(#${sparklineGradientId})`"
                  stroke-width="4"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <polyline
                  :points="sparklinePoints"
                  fill="rgba(14, 165, 164, 0.12)"
                  stroke="none"
                />
              </svg>
              <div class="text-[10px] text-text-muted mt-2">Последние оценки (по времени)</div>
            </div>
            <div v-else class="text-xs text-text-muted">Недостаточно данных для графика.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { gradesAPI } from '../services/api'

const loading = ref(false)
const error = ref(null)
const exporting = ref(false)
const searchQuery = ref('')
const sortBy = ref('date')
const statusFilter = ref('all')
const gradesData = ref([])
const gradeDistribution = ref([])
const lastOverviewStamp = ref(null)
const nowTick = ref(Date.now())
const letterAverage = ref('—')
const userId = ref(null)
let tickTimer = null

const normalizeSubmission = (submission) => {
  return {
    id: submission.id,
    taskName: submission.task?.title || '—',
    grade: submission.grade?.grade ?? null,
    feedback: submission.grade?.feedback || '',
    date: submission.grade?.graded_at || submission.submitted_at || submission.created_at || new Date().toISOString(),
  }
}

const applyOverview = (overview) => {
  const submissions = overview.submissions || []
  gradesData.value = submissions.map(normalizeSubmission)
  gradeDistribution.value = overview.distribution || []
  lastOverviewStamp.value = overview.meta?.updated_at || null
}

const loadGrades = async () => {
  loading.value = true
  error.value = null
  try {
    const overviewResponse = await gradesAPI.getOverview()
    const data = overviewResponse.data.data || {}
    applyOverview(data)

    if (userId.value) {
      try {
        const statsResponse = await gradesAPI.getStudentStatistics(userId.value)
        letterAverage.value = statsResponse.data?.data?.letter_average || '—'
      } catch (err) {
        letterAverage.value = '—'
      }
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить оценки'
  } finally {
    loading.value = false
  }
}

const filteredGrades = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()
  let result = gradesData.value

  if (query) {
    result = result.filter((g) => g.taskName.toLowerCase().includes(query))
  }

  if (statusFilter.value === 'graded') {
    result = result.filter((g) => g.grade !== null)
  } else if (statusFilter.value === 'pending') {
    result = result.filter((g) => g.grade === null)
  }

  const sorted = [...result]
  switch (sortBy.value) {
    case 'grade_high':
      sorted.sort((a, b) => (b.grade || 0) - (a.grade || 0))
      break
    case 'grade_low':
      sorted.sort((a, b) => (a.grade || 0) - (b.grade || 0))
      break
    case 'name':
      sorted.sort((a, b) => a.taskName.localeCompare(b.taskName))
      break
    case 'date':
    default:
      sorted.sort((a, b) => new Date(b.date) - new Date(a.date))
  }
  return sorted
})

const totalGraded = computed(() => gradesData.value.filter(g => g.grade !== null).length)
const pendingGrades = computed(() => gradesData.value.filter(g => g.grade === null).length)

const avgGrade = computed(() => {
  const graded = gradesData.value.filter(g => g.grade !== null)
  if (!graded.length) return 0
  return graded.reduce((sum, g) => sum + g.grade, 0) / graded.length
})

const completionPercent = computed(() => {
  if (!gradesData.value.length) return 0
  return Math.round((totalGraded.value / gradesData.value.length) * 100)
})

const todayGraded = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return gradesData.value.filter(g => g.date?.startsWith(today) && g.grade !== null).length
})

const weekGraded = computed(() => {
  const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0]
  return gradesData.value.filter(g => g.date >= weekAgo && g.grade !== null).length
})

const gradeRanges = computed(() => {
  if (gradeDistribution.value.length) {
    const buckets = gradeDistribution.value.map((bucket) => ({
      label: bucket.grade,
      count: bucket.count,
      color: '#3b82f6',
    }))
    const total = buckets.reduce((sum, b) => sum + b.count, 0)
    return buckets.map((bucket) => ({
      ...bucket,
      percent: total > 0 ? (bucket.count / total) * 100 : 0,
      color: pickColor(bucket.label),
    }))
  }

  const ranges = [
    { label: '90-100', min: 90, max: 100, color: '#10b981' },
    { label: '80-89', min: 80, max: 89, color: '#3b82f6' },
    { label: '70-79', min: 70, max: 79, color: '#f59e0b' },
    { label: '60-69', min: 60, max: 69, color: '#ef4444' },
    { label: '< 60', min: 0, max: 59, color: '#6b7280' },
  ]

  return ranges.map((range) => {
    const count = gradesData.value.filter(g => g.grade !== null && g.grade >= range.min && g.grade <= range.max).length
    return {
      ...range,
      count,
      percent: gradesData.value.length > 0 ? (count / gradesData.value.length) * 100 : 0,
    }
  })
})

const sparklinePoints = computed(() => {
  const values = gradesData.value
    .filter((g) => g.grade !== null && g.grade !== undefined)
    .sort((a, b) => new Date(a.date) - new Date(b.date))
    .map((g) => g.grade)

  if (values.length < 2) return ''

  const width = 220
  const height = 80
  const padding = 8
  const min = Math.min(...values)
  const max = Math.max(...values)
  const range = max - min || 1

  return values
    .map((value, index) => {
      const x = padding + ((width - padding * 2) * index) / (values.length - 1)
      const y = padding + (height - padding * 2) * (1 - (value - min) / range)
      return `${x},${y}`
    })
    .join(' ')
})

const sparklineGradientId = computed(() => `grade-line-${gradesData.value.length}-${lastOverviewStamp.value || '0'}`)

const pickColor = (label) => {
  if (label.includes('90')) return '#10b981'
  if (label.includes('80')) return '#3b82f6'
  if (label.includes('70')) return '#f59e0b'
  if (label.includes('60')) return '#ef4444'
  if (label.includes('<') || label.includes('0')) return '#6b7280'
  return '#3b82f6'
}

const getGradeColor = (grade) => {
  if (grade >= 90) return '#10b981'
  if (grade >= 80) return '#3b82f6'
  if (grade >= 70) return '#f59e0b'
  if (grade >= 60) return '#ef4444'
  return '#6b7280'
}

const formatDate = (date) => {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric' })
}

const lastUpdatedText = computed(() => {
  if (!lastOverviewStamp.value) return ''
  const updatedAt = new Date(lastOverviewStamp.value)
  if (Number.isNaN(updatedAt.getTime())) return ''
  const diffSeconds = Math.max(0, Math.floor((nowTick.value - updatedAt.getTime()) / 1000))
  if (diffSeconds < 5) return 'только что'
  if (diffSeconds < 60) return `${diffSeconds} сек назад`
  const diffMinutes = Math.floor(diffSeconds / 60)
  if (diffMinutes < 60) return `${diffMinutes} мин назад`
  const diffHours = Math.floor(diffMinutes / 60)
  if (diffHours < 24) return `${diffHours} ч назад`
  const diffDays = Math.floor(diffHours / 24)
  return `${diffDays} дн назад`
})

const parseFilename = (headerValue, fallback) => {
  if (!headerValue) return fallback
  const match = headerValue.match(/filename="?([^";]+)"?/i)
  return match ? match[1] : fallback
}

const downloadExport = async (format) => {
  exporting.value = true
  try {
    const response = await gradesAPI.export(format)
    const disposition = response.headers?.['content-disposition']
    const fallback = `grades-export.${format}`
    const filename = parseFilename(disposition, fallback)
    const blob = new Blob([response.data], {
      type: response.headers?.['content-type'] || 'application/octet-stream',
    })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось скачать файл'
  } finally {
    exporting.value = false
  }
}

onMounted(() => {
  const stored = localStorage.getItem('user')
  if (stored) {
    try {
      const parsed = JSON.parse(stored)
      userId.value = parsed?.id || null
    } catch (e) {
      userId.value = null
    }
  }
  loadGrades()
  tickTimer = setInterval(() => {
    nowTick.value = Date.now()
  }, 30000)
})

onBeforeUnmount(() => {
  if (tickTimer) {
    clearInterval(tickTimer)
    tickTimer = null
  }
})
</script>
