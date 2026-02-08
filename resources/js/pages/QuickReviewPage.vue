<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <!-- Header -->
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div>
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Quick review</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Быстрая проверка</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">Сфокусируйтесь на ключевых сдачах и выставляйте оценки в один клик.</p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Всего: {{ submissions.length }}</span>
              <span class="chip">Ожидают: {{ pendingCount }}</span>
              <span class="chip">Проверено: {{ reviewedCount }}</span>
              <span class="chip">Доработка: {{ revisionCount }}</span>
            </div>
          </div>
          <router-link to="/dashboard" class="btn btn-ghost hover:scale-105">← Dashboard</router-link>
        </div>
      </section>

      <div class="panel-grid animate-slide-in-up">
        <div class="stat-box">
          <div class="stat-box-label">Всего работ</div>
          <div class="stat-box-value text-gradient">{{ submissions.length }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-label">Проверено</div>
          <div class="stat-box-value text-gradient">{{ reviewedCount }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-label">Ожидают</div>
          <div class="stat-box-value" style="color: var(--warning)">{{ pendingCount }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-label">На доработку</div>
          <div class="stat-box-value" style="color: var(--accent)">{{ revisionCount }}</div>
        </div>
      </div>

      <div class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="flex items-center justify-between text-xs text-text-muted mb-2">
          <span>Прогресс проверки</span>
          <span>{{ queueProgressPercent }}%</span>
        </div>
        <div class="progress progress-lg">
          <div class="progress-bar" :style="{ width: queueProgressPercent + '%' }"></div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="grid md:grid-cols-3 gap-6">
        <!-- Submissions List -->
        <div class="md:col-span-2 space-y-4 animate-slide-in-up">
          <div v-if="loading" class="card-premium soft-panel card-floating p-12 text-center">
            <div class="spinner-lg mx-auto mb-4"></div>
            <p class="text-text-muted">Загружаем сдачи…</p>
          </div>

          <div v-else-if="error" class="card-premium soft-panel card-floating p-10 text-center">
            <div class="text-3xl mb-2">⚠️</div>
            <p class="text-text-muted">{{ error }}</p>
            <button @click="loadSubmissions" class="btn btn-ghost mt-4">Повторить</button>
          </div>

          <!-- Empty State -->
          <div v-else-if="queueSubmissions.length === 0" class="card-premium soft-panel card-floating p-12 text-center">
            <div class="text-4xl mb-3">🎉</div>
            <p class="text-text-muted">Нет работ по текущему фильтру.</p>
          </div>

          <!-- Submissions -->
          <div v-else class="card-premium soft-panel card-floating p-4">
            <div class="flex flex-wrap gap-3 items-center justify-between">
              <input
                v-model="searchQuery"
                type="text"
                class="input flex-1 min-w-[220px]"
                placeholder="Поиск по студенту или заданию..."
              />
              <div class="flex flex-wrap gap-2">
                <button
                  v-for="option in queueFilters"
                  :key="option.value"
                  class="chip"
                  :class="{ active: queueFilter === option.value }"
                  @click="queueFilter = option.value"
                >
                  {{ option.label }}
                </button>
              </div>
            </div>
          </div>

          <div 
            v-for="(submission, index) in queueSubmissions" 
            :key="submission.id"
            class="card-premium soft-panel card-floating cursor-pointer transition animate-slide-in-up"
            :style="{ animationDelay: `${index * 0.1}s` }"
            @click="selectedSubmission = submission"
            :class="{ 'border-2 border-accent': selectedSubmission?.id === submission.id }"
          >
            <div class="flex items-start justify-between mb-3">
              <div class="flex-1">
                <h3 class="font-bold text-text">{{ submission.studentName }}</h3>
                <p class="text-sm text-text-muted">{{ submission.groupName }}</p>
              </div>
              <div class="flex flex-col items-end gap-2">
                <div v-if="submission.status === 'reviewed'" class="badge badge-accent">
                  ✅ Проверено
                </div>
                <div v-else class="badge" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning)">
                  ⏳ Ожидает
                </div>
                <div v-if="submission.isLate" class="badge badge-danger">
                  ⏰ Опоздание {{ submission.lateByText }}
                </div>
              </div>
            </div>

            <div class="mb-3">
              <p class="text-xs text-text-muted mb-1">Задание</p>
              <p class="font-semibold text-text">{{ submission.taskName }}</p>
            </div>

            <div class="flex items-center justify-between text-xs">
              <span class="text-text-muted">Отправлено: {{ formatDate(submission.submittedAt) }}</span>
              <span class="text-text-muted">{{ submission.fileName || 'Файл не прикреплён' }}</span>
            </div>
          </div>
        </div>

        <!-- Review Panel -->
        <div v-if="selectedSubmission" class="animate-scale-in">
          <div class="card-premium soft-panel card-floating sticky top-6 space-y-4">
            <!-- Submission Preview -->
            <div>
              <h3 class="font-bold text-text mb-3">📄 Работа студента</h3>
              <div class="rounded p-4 border border-border" style="background: var(--surface-2);">
                <div class="text-sm text-text-muted">
                  <p><strong>Студент:</strong> {{ selectedSubmission.studentName }}</p>
                  <p><strong>Группа:</strong> {{ selectedSubmission.groupName }}</p>
                  <p><strong>Задание:</strong> {{ selectedSubmission.taskName }}</p>
                  <p><strong>Отправлено:</strong> {{ formatDate(selectedSubmission.submittedAt) }}</p>
                  <p v-if="selectedSubmission.isLate" style="color: var(--danger)">
                    <strong>Опоздание:</strong> {{ selectedSubmission.lateByText }}
                  </p>
                </div>
                <button
                  class="w-full btn btn-ghost mt-3 text-xs"
                  :disabled="!selectedSubmission.fileName"
                  @click="downloadSelectedFile"
                >
                  📥 Скачать файл {{ selectedSubmission.fileName ? `(${selectedSubmission.fileName})` : '' }}
                </button>
              </div>
            </div>

            <!-- Rating System -->
            <div>
              <h3 class="font-bold text-text mb-3">⭐ Ваша оценка</h3>
              <div class="flex gap-2 justify-center mb-2">
                <button 
                  v-for="star in 5" 
                  :key="star"
                  @click="rating = star"
                  class="text-3xl transition hover:scale-125 active:scale-100"
                  :style="{ 
                    opacity: star <= rating ? 1 : 0.3,
                    textShadow: star <= rating ? '0 0 8px rgba(251, 191, 36, 0.5)' : 'none'
                  }"
                >
                  в…
                </button>
              </div>
              <p v-if="rating > 0" class="text-center text-sm font-semibold text-gradient">
                {{ ratingLabels[rating - 1] }}
              </p>
            </div>

            <div>
              <h3 class="font-bold text-text mb-2">Оценка в баллах</h3>
              <div class="flex items-center gap-2">
                <input
                  v-model.number="gradeInput"
                  type="number"
                  min="0"
                  :max="selectedSubmission.maxGrade"
                  class="input flex-1"
                  placeholder="Введите балл"
                  @change="syncRatingFromGrade"
                />
                <span class="text-xs text-text-muted">/ {{ selectedSubmission.maxGrade }}</span>
              </div>
              <p class="text-xs text-text-muted mt-1">Заполните вручную или используйте звёзды выше.</p>
            </div>

            <!-- Comments -->
            <div>
              <h3 class="font-bold text-text mb-2">💬 Комментарий</h3>
              <textarea
                v-model="reviewComment"
                placeholder="Введите свой комментарий..."
                class="input w-full h-24 resize-none"
              ></textarea>
              <p class="text-xs text-text-muted mt-1">{{ reviewComment.length }}/500</p>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-2 gap-2">
              <button
                @click="approveSubmission"
                :disabled="!isFormValid"
                class="btn btn-success hover:scale-105 disabled:opacity-50"
              >
                ✅ Одобрить
              </button>
              <button
                @click="rejectSubmission"
                class="btn btn-danger hover:scale-105"
              >
                ❌ Отклонить
              </button>
            </div>

            <!-- Additional Actions -->
            <div class="flex gap-2">
              <button
                @click="requestRevision"
                class="flex-1 btn btn-ghost text-sm hover:scale-105"
              >
                🔄 На доработку
              </button>
              <button
                @click="skipSubmission"
                class="flex-1 btn btn-ghost text-sm hover:scale-105"
              >
                ⏭️ Пропустить
              </button>
            </div>

            <div class="flex items-center gap-2 text-xs text-text-muted">
              <input v-model="autoAdvance" type="checkbox" class="w-4 h-4 accent" />
              <span>Автопереход к следующей работе</span>
            </div>

            <!-- Success Message -->
            <div v-if="showSuccess" class="p-3 rounded bg-green-100 border border-green-300 animate-slide-in-up">
              <p class="text-sm text-green-800 font-semibold">✅ {{ successMessage }}</p>
            </div>
          </div>
        </div>

        <!-- Empty State for Review -->
        <div v-else class="md:col-span-1 animate-slide-in-up">
          <div class="card-premium soft-panel card-floating p-8 text-center h-full flex flex-col justify-center">
            <div class="text-4xl mb-3">👈</div>
            <p class="text-text-muted text-sm">Выберите работу для проверки</p>
          </div>
        </div>
      </div>

      <!-- Reviewed Submissions Summary -->
      <div v-if="reviewedSubmissions.length > 0" class="mt-8 animate-slide-in-up">
        <h3 class="font-bold text-text mb-4">✅ Проверено</h3>
        <div class="grid gap-3">
          <div 
            v-for="submission in reviewedSubmissions" 
            :key="submission.id"
            class="card-premium soft-panel card-floating p-3 flex items-center justify-between animate-fade-in"
          >
            <div class="flex-1">
              <p class="font-semibold text-text text-sm">{{ submission.studentName }}</p>
              <p class="text-xs text-text-muted">{{ submission.taskName }}</p>
            </div>
            <div class="flex items-center gap-4">
              <div class="flex items-center gap-1">
                <span class="text-lg">в…</span>
                <span class="font-bold text-gradient">{{ submission.rating }}/5</span>
              </div>
              <span class="text-xs text-accent">✅ {{ submission.status }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { gradesAPI, submissionsAPI } from '../services/api'

const rating = ref(0)
const gradeInput = ref(null)
const reviewComment = ref('')
const selectedSubmission = ref(null)
const showSuccess = ref(false)
const successMessage = ref('')
const loading = ref(false)
const error = ref('')
const searchQuery = ref('')
const queueFilter = ref('pending')
const autoAdvance = ref(true)

const queueFilters = [
  { value: 'all', label: 'Все' },
  { value: 'pending', label: 'Ожидают' },
  { value: 'revision', label: 'Доработка' },
]

const ratingLabels = [
  '?? ???????! ?????????????? ??????',
  '?? ??????! ???? ????????',
  '? ?????????! ????????????? ???????????',
  '?? ????? ?????! ???? ??????',
  '? ?????! ??????? ?????????'
]

const submissions = ref([])

const normalizeSubmission = (submission) => {
  const task = submission.task || {}
  const student = submission.student || {}
  const maxGrade = Number(task.max_grade || 100)
  const dueDate = task.due_date || task.deadline
  const submittedAt = submission.submitted_at || submission.created_at
  const isLate = submission.is_late !== undefined && submission.is_late !== null
    ? submission.is_late
    : (dueDate && submittedAt ? new Date(submittedAt).getTime() > new Date(dueDate).getTime() : false)
  const lateByHours = submission.late_by_hours !== undefined && submission.late_by_hours !== null
    ? submission.late_by_hours
    : (isLate && dueDate && submittedAt
      ? Math.max(1, Math.round((new Date(submittedAt).getTime() - new Date(dueDate).getTime()) / (1000 * 60 * 60)))
      : null)
  const gradeValue = submission.grade?.grade ?? null
  const status = gradeValue !== null
    ? 'reviewed'
    : (submission.teacher_reaction === 'redo' ? 'revision' : 'pending')
  const rating = gradeValue !== null
    ? Math.max(1, Math.min(5, Math.round((gradeValue / maxGrade) * 5)))
    : 0

  return {
    id: submission.id,
    studentName: student.name || 'Студент',
    groupName: student.group?.name || student.group_name || '—',
    taskName: task.title || '—',
    submittedAt: submission.submitted_at || submission.created_at,
    fileName: submission.file_path ? submission.file_path.split('/').pop() : null,
    fileSize: submission.file_path ? 'Файл' : '—',
    status,
    rating,
    comment: submission.grade?.feedback || '',
    gradeValue,
    maxGrade,
    teacherReaction: submission.teacher_reaction || null,
    isLate,
    lateByHours,
    lateByText: isLate && lateByHours ? `+${lateByHours} ч` : ''
  }
}

const loadSubmissions = async () => {
  loading.value = true
  error.value = ''
  try {
    const response = await submissionsAPI.getOverview()
    const data = response.data.data || []
    submissions.value = data.map(normalizeSubmission)
    if (!selectedSubmission.value) {
      selectedSubmission.value = queueSubmissions.value[0] || null
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить сдачи'
  } finally {
    loading.value = false
  }
}

const pendingSubmissions = computed(() => submissions.value.filter(s => s.status === 'pending'))
const reviewedSubmissions = computed(() => submissions.value.filter(s => s.status === 'reviewed'))
const reviewedCount = computed(() => submissions.value.filter(s => s.status === 'reviewed').length)
const pendingCount = computed(() => submissions.value.filter(s => s.status === 'pending').length)
const revisionCount = computed(() => submissions.value.filter(s => s.status === 'revision').length)
const queueProgressPercent = computed(() => {
  if (!submissions.value.length) return 0
  return Math.round((reviewedCount.value / submissions.value.length) * 100)
})

const queueSubmissions = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()
  return submissions.value.filter((submission) => {
    if (submission.status === 'reviewed') return false
    if (queueFilter.value === 'pending' && submission.status !== 'pending') return false
    if (queueFilter.value === 'revision' && submission.status !== 'revision') return false
    const searchTarget = `${submission.studentName} ${submission.taskName} ${submission.groupName}`.toLowerCase()
    return !query || searchTarget.includes(query)
  })
})

watch(queueSubmissions, (next) => {
  if (!next.length) {
    selectedSubmission.value = null
    return
  }
  if (!selectedSubmission.value || !next.some((s) => s.id === selectedSubmission.value?.id)) {
    selectedSubmission.value = next[0]
  }
})

watch(selectedSubmission, (next) => {
  if (!next) {
    rating.value = 0
    gradeInput.value = null
    return
  }
  rating.value = next.rating || 0
  gradeInput.value = next.gradeValue ?? (rating.value ? Math.round((rating.value / 5) * next.maxGrade) : null)
})

watch(rating, (value) => {
  if (!selectedSubmission.value) return
  if (!value) {
    gradeInput.value = null
    return
  }
  gradeInput.value = Math.round((value / 5) * selectedSubmission.value.maxGrade)
})

const syncRatingFromGrade = () => {
  if (!selectedSubmission.value) return
  const max = Number(selectedSubmission.value.maxGrade || 100)
  const grade = Number(gradeInput.value || 0)
  if (!grade) {
    rating.value = 0
    return
  }
  const ratio = Math.max(0, Math.min(1, grade / max))
  rating.value = Math.max(1, Math.round(ratio * 5))
}

const isFormValid = computed(() => rating.value > 0)

const formatDate = (dateStr) => {
  const date = new Date(dateStr)
  return new Intl.DateTimeFormat('ru-RU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  }).format(date)
}

const extractFilename = (disposition) => {
  if (!disposition) return null
  const match = disposition.match(/filename\*=UTF-8''([^;]+)|filename=\"?([^\";]+)\"?/i)
  if (!match) return null
  return decodeURIComponent(match[1] || match[2])
}

const downloadSelectedFile = async () => {
  if (!selectedSubmission.value?.id) return
  try {
    const response = await submissionsAPI.downloadFile(selectedSubmission.value.id)
    const blob = new Blob([response.data], {
      type: response.headers?.['content-type'] || 'application/octet-stream',
    })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    const disposition = response.headers?.['content-disposition']
    const filename = extractFilename(disposition) || selectedSubmission.value.fileName || 'submission-file'
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось скачать файл'
  }
}

const goNextQueue = () => {
  const nextSubmission = queueSubmissions.value[0] || pendingSubmissions.value[0]
  selectedSubmission.value = nextSubmission || null
}

const approveSubmission = async () => {
  if (!selectedSubmission.value || !isFormValid.value) return

  const gradeValue = gradeInput.value !== null && gradeInput.value !== ''
    ? Number(gradeInput.value)
    : Math.round((rating.value / 5) * selectedSubmission.value.maxGrade)
  try {
    await gradesAPI.create({
      submission_id: selectedSubmission.value.id,
      grade: gradeValue,
      feedback: reviewComment.value || null
    })

    selectedSubmission.value.status = 'reviewed'
    selectedSubmission.value.rating = rating.value
    selectedSubmission.value.comment = reviewComment.value
    selectedSubmission.value.gradeValue = gradeValue

    successMessage.value = `✅ Работа "${selectedSubmission.value.studentName}" одобрена!`
    showSuccess.value = true
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось отправить оценку'
  } finally {
    setTimeout(() => {
      rating.value = 0
      reviewComment.value = ''
      gradeInput.value = null
      showSuccess.value = false
      if (autoAdvance.value) {
        goNextQueue()
      }
    }, 2000)
  }
}

const setRevision = async (message) => {
  if (!selectedSubmission.value) return
  try {
    await submissionsAPI.setReaction(selectedSubmission.value.id, 'redo')
    selectedSubmission.value.status = 'revision'
    selectedSubmission.value.comment = reviewComment.value
    successMessage.value = message
    showSuccess.value = true
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось отправить на доработку'
  } finally {
    setTimeout(() => {
      rating.value = 0
      reviewComment.value = ''
      gradeInput.value = null
      showSuccess.value = false
      if (autoAdvance.value) {
        goNextQueue()
      }
    }, 2000)
  }
}

const rejectSubmission = () => setRevision('📝 Работа отправлена на доработку')
const requestRevision = () => setRevision('🔄 Запрос на доработку отправлен')

const skipSubmission = () => {
  const list = queueSubmissions.value
  const currentIndex = list.findIndex(s => s.id === selectedSubmission.value?.id)
  if (currentIndex !== -1 && currentIndex < list.length - 1) {
    selectedSubmission.value = list[currentIndex + 1]
  } else {
    selectedSubmission.value = list[0] || null
  }

  rating.value = 0
  reviewComment.value = ''
  gradeInput.value = null
}

onMounted(() => {
  loadSubmissions()
})
</script>



