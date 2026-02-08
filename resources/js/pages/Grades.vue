<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <!-- Header / Hero -->
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0 flex-1">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Gradebook</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Управление оценками</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Контролируйте прогресс, быстрые проверки и аналитику по заданиям и группам.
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
          </div>
        </div>
      </section>

      <div v-if="loading || isRefreshing" class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="flex items-center justify-between text-xs text-text-muted mb-3">
          <span>{{ loading ? 'Загрузка данных' : 'Обновление данных' }}</span>
          <span>{{ Math.round(loadProgress) }}%</span>
        </div>
        <div class="progress progress-lg">
          <div class="progress-bar" :style="{ width: loadProgress + '%' }"></div>
        </div>
      </div>

      <!-- Filters -->
      <div class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="flex gap-4 flex-wrap">
          <div class="flex-1 min-w-64">
            <label class="form-label">Фильтр по заданию</label>
            <select v-model="selectedTask" class="input w-full">
              <option value="">Все задания</option>
              <option v-for="task in allTasks" :key="task.id" :value="task.id">
                {{ task.title }}
              </option>
            </select>
          </div>
          <div class="flex-1 min-w-64">
            <label class="form-label">Сортировка</label>
            <select v-model="sortBy" class="input w-full">
              <option value="name">По имени (А-Я)</option>
              <option value="grade_high">По оценке (выше)</option>
              <option value="grade_low">По оценке (ниже)</option>
              <option value="date">По дате</option>
            </select>
          </div>
          <div class="flex-1 min-w-64">
            <label class="form-label">Поиск</label>
            <input 
              v-model="searchQuery"
              type="text"
              placeholder="🔍 Введите имя студента..."
              class="input w-full"
            />
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 mt-4 text-xs text-text-muted">
          <div class="flex flex-wrap items-center gap-2">
            <button
              class="chip"
              :class="{ active: showOnlyPending }"
              @click="showOnlyPending = !showOnlyPending"
            >
              {{ showOnlyPending ? 'Показываем ожидания' : 'Только ожидают' }}
            </button>
            <span class="chip">Найдено: {{ filteredGrades.length }}</span>
            <span v-if="selectedIds.length" class="chip">Выбрано: {{ selectedIds.length }}</span>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button
              @click="selectAllFiltered"
              class="btn btn-ghost btn-sm hover:scale-105"
              :disabled="filteredGrades.length === 0 || bulkSaving"
            >
              Выбрать все
            </button>
            <button @click="loadGrades" class="btn btn-ghost btn-sm">Обновить</button>
          </div>
        </div>
      </div>

      <div v-if="selectedIds.length" class="card-premium soft-panel card-floating mb-6 animate-slide-in-up">
        <div class="flex flex-wrap gap-4 items-end">
          <div class="text-sm font-semibold text-text">Выбрано: {{ selectedIds.length }}</div>
          <div class="min-w-40">
            <label class="form-label">Массовая оценка</label>
            <input
              v-model.number="bulkForm.grade"
              type="number"
              min="0"
              max="1000"
              class="input w-full"
              placeholder="Не менять"
            />
          </div>
          <div class="flex-1 min-w-64">
            <label class="form-label">Массовый комментарий</label>
            <input
              v-model="bulkForm.feedback"
              type="text"
              class="input w-full"
              placeholder="Не менять"
            />
          </div>
          <button @click="applyBulk" class="btn btn-accent hover:scale-105" :disabled="bulkSaving">
            Применить
          </button>
          <button @click="clearSelection" class="btn btn-ghost hover:scale-105" :disabled="bulkSaving">
            Снять выделение
          </button>
        </div>
        <div v-if="bulkSaving" class="mt-3">
          <div class="text-xs text-text-muted mb-2">Обработка: {{ Math.round(bulkProgress) }}%</div>
          <div class="h-2 rounded-full bg-border overflow-hidden">
            <div class="h-full bg-accent transition-all duration-300" :style="{ width: bulkProgress + '%' }"></div>
          </div>
        </div>
      </div>

      <!-- Grades Table -->
      <div v-if="loading" class="card-premium soft-panel card-floating p-10 text-center animate-slide-in-up">
        <div class="spinner-lg mx-auto mb-4"></div>
        <p class="text-text-muted">Загружаем оценки...</p>
      </div>

      <div v-else-if="error" class="card-premium soft-panel card-floating p-8 text-center animate-slide-in-up">
        <div class="text-3xl mb-2">⚠️</div>
        <p class="text-text-muted">{{ error }}</p>
        <button @click="loadGrades" class="btn btn-ghost mt-4">Повторить</button>
      </div>

      <div v-else class="card-premium soft-panel card-floating overflow-hidden animate-slide-in-up">
        <div class="overflow-x-auto table-shell">
          <table class="w-full">
            <thead>
              <tr style="background-color: var(--surface-2); border-bottom: 2px solid var(--border)">
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">
                  <input
                    type="checkbox"
                    class="h-4 w-4"
                    :checked="allSelected"
                    @change="toggleSelectAll"
                    :disabled="bulkSaving"
                  />
                </th>
                <th class="text-left px-4 py-3 font-semibold text-text-muted text-sm">Студент</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Группа</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Задание</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Оценка</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Статус</th>
                <th class="text-center px-4 py-3 font-semibold text-text-muted text-sm">Действие</th>
              </tr>
            </thead>
            <tbody>
              <tr 
                v-for="(grade, index) in filteredGrades" 
                :key="grade.id"
                class="border-b hover:bg-light transition animate-slide-in-up"
                :style="{ animationDelay: `${index * 0.05}s` }"
              >
                <td class="px-4 py-3 text-center">
                  <input
                    type="checkbox"
                    class="h-4 w-4"
                    :value="grade.submissionId"
                    v-model="selectedIds"
                    :disabled="bulkSaving"
                  />
                </td>
                <td class="px-4 py-3 font-medium text-text">{{ grade.studentName }}</td>
                <td class="px-4 py-3 text-center">
                  <span class="text-sm text-text-muted">{{ grade.group }}</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <span class="text-xs text-text-muted truncate inline-block max-w-xs">
                    {{ grade.taskName }}
                  </span>
                </td>
                <td class="px-4 py-3 text-center font-bold">
                  <span 
                    v-if="grade.grade"
                    class="text-lg"
                    :style="{ color: getGradeColor(grade.grade) }"
                  >
                    {{ grade.grade }}
                  </span>
                  <span v-else class="text-text-muted text-sm">—</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <div v-if="grade.grade" class="flex justify-center">
                    <span class="badge badge-accent">✅ Оценено</span>
                  </div>
                  <div v-else class="flex justify-center">
                    <span class="badge" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning)">⏳ Ожидает</span>
                  </div>
                </td>
                <td class="px-4 py-3 text-center">
                  <button 
                    @click="openEditGrade(grade)"
                    class="btn btn-ghost text-xs hover:scale-105"
                  >
                    ✏️ Изменить
                  </button>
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

      <!-- Grade Distribution -->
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
                  :style="{ 
                    width: range.percent + '%',
                    backgroundColor: range.color
                  }"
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
              <span class="text-sm text-text-muted">Среднее время</span>
              <span class="font-bold text-accent">—</span>
            </div>
          </div>
          <div class="mt-4">
            <div class="text-xs text-text-muted mb-2">Динамика оценок</div>
            <div
              v-if="sparklinePoints"
              class="rounded-lg p-3"
              style="background: var(--surface-2); border: 1px solid var(--border);"
            >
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

  <div v-if="toast.visible" class="fixed top-6 right-6 z-50 animate-fade-in">
    <div :class="['card-premium soft-panel card-floating px-4 py-3 border', toastMeta.classes]">
      <div class="text-sm font-semibold">{{ toastMeta.title }}</div>
      <div class="text-xs text-text-muted mt-1">{{ toast.message }}</div>
    </div>
  </div>

  <div v-if="showEditModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 animate-fade-in">
    <div class="card-premium soft-panel card-floating max-w-md w-full mx-4 animate-scale-in">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-bold text-text text-lg">✏️ Оценка</h3>
        <button @click="closeEditModal" class="text-text-muted hover:text-text text-xl">✕</button>
      </div>

      <div class="space-y-3 mb-4">
        <div>
          <label class="form-label">Студент</label>
          <div class="text-sm font-semibold" style="color: var(--text)">
            {{ editingGrade?.studentName }}
          </div>
          <div class="text-xs" style="color: var(--text-muted)">{{ editingGrade?.taskName }}</div>
        </div>
        <div>
          <label class="form-label">Оценка</label>
          <input
            v-model.number="gradeForm.grade"
            type="number"
            min="0"
            max="1000"
            class="input w-full"
            placeholder="Введите балл"
          />
        </div>
        <div>
          <label class="form-label">Комментарий</label>
          <textarea v-model="gradeForm.feedback" class="input w-full" rows="3" placeholder="Комментарий"></textarea>
        </div>
      </div>

      <div class="flex gap-2">
        <button @click="saveGrade" class="flex-1 btn btn-accent hover:scale-105" :disabled="saving">
          💾 Сохранить
        </button>
        <button @click="closeEditModal" class="flex-1 btn btn-ghost hover:scale-105">Отмена</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { gradesAPI } from '../services/api'
import { getGradesCache, setGradesCache, invalidateGradesCache } from '../utils/gradesCache'

const selectedTask = ref('')
const sortBy = ref('name')
const searchQuery = ref('')
const loading = ref(false)
const error = ref(null)
const showEditModal = ref(false)
const editingGrade = ref(null)
const saving = ref(false)
const exporting = ref(false)
const loadProgress = ref(0)
const nowTick = ref(Date.now())
const isRefreshing = ref(false)
const selectedIds = ref([])
const showOnlyPending = ref(false)
const bulkSaving = ref(false)
const bulkProgress = ref(0)
const toast = ref({ visible: false, message: '', type: 'info' })

const bulkForm = ref({
  grade: null,
  feedback: '',
})

const gradeForm = ref({
  grade: null,
  feedback: '',
})

const allTasks = ref([])
const gradesData = ref([])
const gradeDistribution = ref([])
const lastOverviewStamp = ref(null)
let pollTimer = null
let tickTimer = null
let toastTimer = null

const normalizeSubmissionGrade = (submission, task) => {
  const student = submission.student || {}
  const groupName = student.group?.name || student.group_name || '—'
  const grade = submission.grade || null
  return {
    id: grade?.id || `submission-${submission.id}`,
    gradeId: grade?.id || null,
    studentName: student.name || '—',
    group: groupName,
    taskName: task.title || '—',
    taskId: task.id,
    grade: grade?.grade ?? null,
    feedback: grade?.feedback || '',
    date: grade?.graded_at || submission.submitted_at || submission.created_at || new Date().toISOString(),
    submissionId: submission.id,
  }
}

const invalidateCache = () => {
  invalidateGradesCache()
  lastOverviewStamp.value = null
}

const applyOverview = (overview, { saveCache = false } = {}) => {
  const submissions = overview.submissions || []

  allTasks.value = overview.tasks || []
  gradesData.value = submissions.map((submission) => {
    const task = allTasks.value.find((t) => t.id === submission.task_id) || submission.task
    return normalizeSubmissionGrade(submission, task || { id: submission.task_id, title: '—' })
  })
  gradeDistribution.value = overview.distribution || []
  lastOverviewStamp.value = overview.meta?.updated_at || null
  const validIds = new Set(submissions.map((s) => s.id))
  selectedIds.value = selectedIds.value.filter((id) => validIds.has(id))

  if (saveCache) {
    setGradesCache({ overview })
  }
}

const refreshOverview = async ({ silent = false } = {}) => {
  if (silent) {
    isRefreshing.value = true
    loadProgress.value = Math.max(loadProgress.value, 55)
  } else {
    loading.value = true
    loadProgress.value = Math.max(loadProgress.value, 20)
  }

  try {
    const response = await gradesAPI.getOverview()
    loadProgress.value = 80
    const overview = response.data.data || {}
    const incomingStamp = overview.meta?.updated_at || null

    if (incomingStamp && incomingStamp === lastOverviewStamp.value) {
      return
    }

    applyOverview(overview, { saveCache: true })
  } catch (err) {
    if (!silent) {
      error.value = err.response?.data?.message || 'Не удалось загрузить оценки'
    }
  } finally {
    if (silent) {
      isRefreshing.value = false
    } else {
      loading.value = false
    }
    loadProgress.value = 100
    setTimeout(() => {
      if (!loading.value && !isRefreshing.value) {
        loadProgress.value = 0
      }
    }, 300)
  }
}

const loadGrades = async () => {
  error.value = null
  loadProgress.value = 10

  const cached = getGradesCache()
  if (cached?.overview) {
    applyOverview(cached.overview)
    loadProgress.value = 45
    await refreshOverview({ silent: true })
    return
  }

  await refreshOverview({ silent: false })
}

const filteredGrades = computed(() => {
  let result = gradesData.value

  if (selectedTask.value) {
    result = result.filter(g => String(g.taskId) === String(selectedTask.value))
  }

  if (searchQuery.value) {
    result = result.filter(g => 
      g.studentName.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (showOnlyPending.value) {
    result = result.filter(g => g.grade === null || g.grade === undefined)
  }

  const sorted = [...result]
  switch(sortBy.value) {
    case 'grade_high':
      sorted.sort((a, b) => (b.grade || 0) - (a.grade || 0))
      break
    case 'grade_low':
      sorted.sort((a, b) => (a.grade || 0) - (b.grade || 0))
      break
    case 'date':
      sorted.sort((a, b) => new Date(b.date) - new Date(a.date))
      break
    case 'name':
    default:
      sorted.sort((a, b) => a.studentName.localeCompare(b.studentName))
  }

  return sorted
})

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

const toastMeta = computed(() => {
  switch (toast.value.type) {
    case 'success':
      return { title: 'Готово', classes: 'border-green-200 bg-green-50 text-green-700' }
    case 'error':
      return { title: 'Ошибка', classes: 'border-red-200 bg-red-50 text-red-700' }
    default:
      return { title: 'Инфо', classes: 'border-blue-200 bg-blue-50 text-blue-700' }
  }
})

const visibleIds = computed(() => filteredGrades.value.map((g) => g.submissionId))
const allSelected = computed(() =>
  visibleIds.value.length > 0 && visibleIds.value.every((id) => selectedIds.value.includes(id))
)

const avgGrade = computed(() => {
  const graded = gradesData.value.filter(g => g.grade !== null && g.grade !== undefined)
  if (graded.length === 0) return 0
  return graded.reduce((sum, g) => sum + g.grade, 0) / graded.length
})

const totalGraded = computed(() => gradesData.value.filter(g => g.grade !== null && g.grade !== undefined).length)
const pendingGrades = computed(() => gradesData.value.filter(g => g.grade === null || g.grade === undefined).length)

const completionPercent = computed(() => {
  if (gradesData.value.length === 0) return 0
  return Math.round((totalGraded.value / gradesData.value.length) * 100)
})

const todayGraded = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return gradesData.value.filter(g => String(g.date).startsWith(today) && g.grade !== null && g.grade !== undefined).length
})

const weekGraded = computed(() => {
  const weekAgo = Date.now() - 7 * 24 * 60 * 60 * 1000
  return gradesData.value.filter(g => {
    const time = new Date(g.date).getTime()
    return !Number.isNaN(time) && time >= weekAgo && g.grade !== null && g.grade !== undefined
  }).length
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
    { label: '< 60', min: 0, max: 59, color: '#6b7280' }
  ]

  return ranges.map(range => {
    const count = gradesData.value.filter(g => g.grade && g.grade >= range.min && g.grade <= range.max).length
    return {
      ...range,
      count,
      percent: gradesData.value.length > 0 ? (count / gradesData.value.length) * 100 : 0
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

const selectAllFiltered = () => {
  selectedIds.value = [...visibleIds.value]
}

const toggleSelectAll = () => {
  if (allSelected.value) {
    selectedIds.value = selectedIds.value.filter((id) => !visibleIds.value.includes(id))
    return
  }

  const merged = new Set([...selectedIds.value, ...visibleIds.value])
  selectedIds.value = Array.from(merged)
}

const clearSelection = () => {
  selectedIds.value = []
}

const showToast = (message, type = 'info') => {
  toast.value = { visible: true, message, type }
  if (toastTimer) clearTimeout(toastTimer)
  toastTimer = setTimeout(() => {
    toast.value.visible = false
  }, 3500)
}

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
    showToast('Файл сформирован', 'success')
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось выгрузить файл', 'error')
  } finally {
    exporting.value = false
  }
}

const applyBulk = async () => {
  if (!selectedIds.value.length) return

  const hasGrade = bulkForm.value.grade !== null && bulkForm.value.grade !== undefined && bulkForm.value.grade !== ''
  const hasFeedback = Boolean(bulkForm.value.feedback?.trim())

  if (!hasGrade && !hasFeedback) {
    showToast('Введите оценку или комментарий', 'error')
    return
  }

  bulkSaving.value = true
  bulkProgress.value = 10
  try {
    const response = await gradesAPI.bulkUpdate({
      submission_ids: selectedIds.value,
      grade: hasGrade ? bulkForm.value.grade : null,
      feedback: hasFeedback ? bulkForm.value.feedback : null,
    })

    bulkProgress.value = 60
    invalidateCache()
    await refreshOverview({ silent: true })
    bulkProgress.value = 100

    const skipped = response.data?.data?.skipped || []
    if (skipped.length) {
      showToast(`Пропущено: ${skipped.length} (нет оценки для создания или нет доступа).`, 'info')
    } else {
      showToast('Массовое обновление выполнено', 'success')
    }

    bulkForm.value = { grade: null, feedback: '' }
    clearSelection()
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось выполнить массовое обновление', 'error')
  } finally {
    bulkSaving.value = false
    setTimeout(() => {
      if (!bulkSaving.value) bulkProgress.value = 0
    }, 300)
  }
}

const startPolling = () => {
  stopPolling()
  pollTimer = setInterval(() => {
    if (document.visibilityState !== 'visible') return
    if (saving.value || bulkSaving.value || showEditModal.value) return
    refreshOverview({ silent: true })
  }, 30000)
}

const stopPolling = () => {
  if (pollTimer) {
    clearInterval(pollTimer)
    pollTimer = null
  }
}

const handleVisibilityChange = () => {
  if (document.visibilityState === 'visible') {
    refreshOverview({ silent: true })
  }
}

const handleGradesChanged = () => {
  if (saving.value || bulkSaving.value) return
  invalidateCache()
  refreshOverview({ silent: true })
}

const openEditGrade = (grade) => {
  editingGrade.value = grade
  gradeForm.value = {
    grade: grade.grade ?? null,
    feedback: grade.feedback || '',
  }
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editingGrade.value = null
}

const saveGrade = async () => {
  if (!editingGrade.value) return
  if (gradeForm.value.grade === null || gradeForm.value.grade === undefined) {
    showToast('Введите оценку', 'error')
    return
  }

  saving.value = true
  try {
    let updatedGrade = null
    if (editingGrade.value.gradeId) {
      const response = await gradesAPI.update(editingGrade.value.gradeId, {
        grade: gradeForm.value.grade,
        feedback: gradeForm.value.feedback,
      })
      updatedGrade = response.data.data
    } else {
      const response = await gradesAPI.create({
        submission_id: editingGrade.value.submissionId,
        grade: gradeForm.value.grade,
        feedback: gradeForm.value.feedback,
      })
      updatedGrade = response.data.data
    }

    const idx = gradesData.value.findIndex((g) => g.submissionId === editingGrade.value.submissionId)
    if (idx !== -1) {
      gradesData.value[idx] = {
        ...gradesData.value[idx],
        gradeId: updatedGrade.id,
        grade: updatedGrade.grade,
        feedback: updatedGrade.feedback || '',
        date: updatedGrade.graded_at || new Date().toISOString(),
      }
    }

    invalidateCache()
    await refreshOverview({ silent: true })
    closeEditModal()
    showToast('Оценка сохранена', 'success')
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось сохранить оценку', 'error')
  } finally {
    saving.value = false
  }
}

onMounted(() => {
  loadGrades()
  startPolling()
  document.addEventListener('visibilitychange', handleVisibilityChange)
  window.addEventListener('grades:changed', handleGradesChanged)
  tickTimer = setInterval(() => {
    nowTick.value = Date.now()
  }, 30000)
})

onBeforeUnmount(() => {
  stopPolling()
  document.removeEventListener('visibilitychange', handleVisibilityChange)
  window.removeEventListener('grades:changed', handleGradesChanged)
  if (tickTimer) {
    clearInterval(tickTimer)
    tickTimer = null
  }
  if (toastTimer) {
    clearTimeout(toastTimer)
    toastTimer = null
  }
})
</script>
