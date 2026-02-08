<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div>
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">??????????</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">
              {{ task.title || 'Задание' }}
            </h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              ID: {{ taskId }} • Дедлайн: <b>{{ formatDate(task.due_date || task.deadline) }}</b>
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Макс: {{ task.max_grade }}</span>
              <span class="chip">Группа: {{ taskGroupName }}</span>
              <span class="chip">Сдач: {{ task.submitted }}</span>
              <span class="chip">Проверено: {{ task.reviewed }}</span>
              <span class="chip" :class="{ active: task.is_active }">
                {{ task.is_active ? 'Активно' : 'Закрыто' }}
              </span>
              <span class="chip">{{ dueInText }}</span>
            </div>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <router-link :to="backRoute" class="btn btn-ghost hover:scale-105">
              <ChevronLeft class="w-4 h-4" />
              {{ backLabel }}
            </router-link>
            <button class="btn btn-ghost" @click="minimized = false">Открыть обсуждение</button>
          </div>
        </div>
      </section>

      <div v-if="loading" class="card-premium soft-panel p-10 text-center">
        <div class="spinner-lg mx-auto mb-4"></div>
        <p style="color: var(--text-muted)">Загружаем задание…</p>
      </div>

      <div v-else-if="error" class="card-premium soft-panel p-10 text-center">
        <div class="text-4xl mb-3">⚠️</div>
        <p style="color: var(--text-muted)">{{ error }}</p>
        <button class="btn btn-ghost mt-4" @click="loadTask">Повторить</button>
      </div>

      <!-- Layout -->
      <div v-else class="grid lg:grid-cols-3 gap-6">
        <!-- Left: task + submission/review -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Task Card -->
          <div class="card-premium card-lg soft-panel card-floating">
            <div class="flex items-start justify-between gap-4">
              <div class="min-w-0">
              <div class="section-title mb-2">{{ task.title }}</div>
                <p class="text-sm leading-relaxed" style="color: var(--text-muted)">
                  {{ task.description }}
                </p>
                <div v-if="task.instructions" class="mt-4 p-3 rounded-lg" style="background: rgba(14, 165, 164, 0.08); border: 1px solid rgba(14, 165, 164, 0.18);">
                  <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Комментарий</div>
                  <p class="text-sm mt-2" style="color: var(--text)">{{ task.instructions }}</p>
                </div>
                <div v-if="taskAttachmentName" class="mt-4 p-3 rounded-lg" style="background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.18);">
                  <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Материалы</div>
                  <div class="flex items-center justify-between gap-3 mt-2">
                    <span class="text-sm" style="color: var(--text)">{{ taskAttachmentName }}</span>
                    <button class="btn btn-ghost btn-sm" @click="downloadTaskAttachment">Скачать</button>
                  </div>
                </div>
              </div>

              <div class="flex flex-col items-end gap-2">
                <span class="badge badge-accent">📅 {{ formatDate(task.due_date || task.deadline) }}</span>
                <span class="text-xs-muted">
                  {{ taskGroupName !== '?' ? `??????: ${taskGroupName}` : '?????? ?? ???????' }}
                </span>
              </div>
            </div>

            <div class="mt-6 grid md:grid-cols-3 gap-3">
              <div class="stat-box">
                <div class="stat-box-value">{{ task.submitted }}</div>
                <div class="stat-box-label">Сдач</div>
              </div>
              <div class="stat-box">
                <div class="stat-box-value">{{ task.reviewed }}</div>
                <div class="stat-box-label">Проверено</div>
              </div>
              <div class="stat-box">
                <div class="stat-box-value">{{ task.avgGrade || '-' }}</div>
                <div class="stat-box-label">Средняя оценка</div>
              </div>
            </div>

            <div class="progress-track">
              <div class="progress-label">
                <span>Прогресс проверки</span>
                <span>{{ progressPercent }}%</span>
              </div>
              <div class="progress progress-lg">
                <div class="progress-bar" :style="{ width: progressPercent + '%' }"></div>
              </div>
            </div>
          </div>

          <!-- Student: Submit -->
          <div v-if="userRole === 'student'" class="card-premium card-lg soft-panel card-floating">
            <div class="flex items-center justify-between gap-4">
              <h2 class="section-title mb-0">📤 Сдать работу</h2>
              <span class="badge" :class="submission.status === 'submitted' ? 'badge-success' : 'badge-warning'">
                {{ submission.status === 'submitted' ? '✓ Отправлено' : '⏳ Не отправлено' }}
              </span>
              <span v-if="isSubmissionLate" class="badge badge-danger">Опоздание {{ lateByText }}</span>
            </div>

            <p class="text-sm mt-3" style="color: var(--text-muted)">
              Добавьте файл или текст. Можно отправить оба варианта.
            </p>

            <!-- Dropzone -->
            <div
              class="file-input-wrapper mt-4"
              @dragover.prevent="dragOver = true"
              @dragleave.prevent="dragOver = false"
              @drop.prevent="onDrop"
              :style="dragOver ? 'border-color: var(--accent); background: rgba(14,165,164,0.08);' : ''"
            >
              <input ref="fileInput" type="file" class="hidden" @change="onFilePick" />
              <div class="text-2xl mb-2">📎</div>
              <div class="font-semibold" style="color: var(--text)">Перетащите файл сюда</div>
              <div class="text-sm mt-1" style="color: var(--text-muted)">
                или нажмите, чтобы выбрать
              </div>

              <button type="button" class="btn btn-ghost btn-sm mt-4" @click="fileInput?.click()">
                Выбрать файл
              </button>

              <div v-if="selectedFile" class="mt-4 text-sm">
                <span class="badge badge-primary">Р¤Р°Р№Р»</span>
                <span class="ml-2" style="color: var(--text)">{{ selectedFile.name }}</span>
                <button
                  type="button"
                  class="ml-3 text-sm underline"
                  style="color: var(--danger)"
                  @click="clearFile"
                >
                  убрать
                </button>
              </div>
            </div>

            <div class="mt-4">
              <label class="form-label">Текст работы</label>
              <textarea
                v-model="submissionText"
                class="input"
                rows="6"
                placeholder="Вставьте текст/решение сюда..."
              />
              <div class="text-xs-muted mt-2">{{ submissionText.length }}/5000</div>
            </div>

            <div class="mt-6 flex flex-col md:flex-row gap-3">
              <button class="btn btn-success" :disabled="!canSubmit" @click="submitWork">
                <Upload class="w-4 h-4" />
                Отправить
              </button>
              <button class="btn btn-ghost" :disabled="!canReset" @click="resetSubmissionForm">
                Сбросить
              </button>

              <div class="md:ml-auto flex items-center gap-2 text-sm" style="color: var(--text-muted)">
                <Clock class="w-4 h-4" />
                <span>После отправки можно обновить до дедлайна</span>
              </div>
            </div>

            <div v-if="toast.show" class="toast" :class="toast.type">
              <div class="font-semibold" style="color: var(--text)">{{ toast.title }}</div>
              <div class="text-sm mt-1" style="color: var(--text-muted)">{{ toast.message }}</div>
            </div>
          </div>

          <!-- Teacher: Review -->
          <div v-else-if="userRole === 'teacher'" class="card-premium card-lg soft-panel card-floating">
            <div class="flex items-center justify-between gap-4">
              <h2 class="section-title mb-0">🧑‍🏫 Проверка</h2>
              <span class="badge" :class="submission.status === 'submitted' ? 'badge-warning' : 'badge-primary'">
                {{ submission.status === 'submitted' ? 'Ожидает проверки' : 'Нет сдачи' }}
              </span>
            </div>

            <div class="mt-4 grid md:grid-cols-2 gap-4">
              <div class="card-sm" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 12px;">
                <div class="text-sm font-semibold" style="color: var(--text)">Сдача</div>
              <div class="text-sm mt-2" style="color: var(--text-muted)">
                  Студент: <b>{{ submission.studentName }}</b>
                </div>
                <div class="text-sm mt-1" style="color: var(--text-muted)">
                  Отправлено: <b>{{ submission.submittedAt ? formatDateTime(submission.submittedAt) : '—' }}</b>
                </div>
                <div v-if="isSubmissionLate" class="text-sm mt-1" style="color: var(--danger)">
                  Опоздание: <b>{{ lateByText }}</b>
                </div>
                <div class="text-sm mt-1" style="color: var(--text-muted)">
                  Файл: <b>{{ submission.fileName || '—' }}</b>
                </div>

              <button
                class="btn btn-ghost btn-sm mt-4 w-full justify-start"
                type="button"
                :disabled="!submission.fileName"
                @click="downloadSubmissionFile"
              >
                  <Download class="w-4 h-4" />
                  Скачать файл (демо)
                </button>
              </div>

              <div class="space-y-4">
                <div>
                  <label class="form-label">Оценка (0–{{ task.max_grade }})</label>
                  <input v-model.number="reviewGrade" type="number" min="0" :max="task.max_grade" class="input" />
                </div>

                <div>
                  <label class="form-label">Комментарий</label>
                  <textarea
                    v-model="reviewComment"
                    class="input"
                    rows="4"
                    placeholder="Напишите обратную связь студенту..."
                  />
                </div>

                <div>
                  <label class="form-label">Реакция преподавателя</label>
                  <div class="mt-2 flex flex-wrap gap-2">
                    <button
                      v-for="reaction in reactions"
                      :key="reaction.id"
                      class="reaction-btn"
                      :class="reactionClass(reaction.id)"
                      @click="setReaction(reaction.id)"
                    >
                      <span class="reaction-emoji">{{ reaction.emoji }}</span>
                      <span>{{ reaction.label }}</span>
                    </button>
                  </div>
                  <div v-if="submission.teacher_reaction" class="mt-2 text-xs">
                    Текущая реакция: <span class="reaction-chip" :class="reactionClass(submission.teacher_reaction)">
                      {{ reactionLabel(submission.teacher_reaction) }}
                    </span>
                  </div>
                </div>

                <div class="flex gap-2">
                  <button class="btn btn-success flex-1" :disabled="!canReview" @click="submitReview">
                    <Send class="w-4 h-4" />
                    Отправить оценку
                  </button>
                  <button class="btn btn-ghost flex-1" :disabled="submission.status !== 'submitted'" @click="markRevision">
                    🔄 На доработку
                  </button>
                </div>
              </div>
            </div>

            <div v-if="toast.show" class="toast" :class="toast.type">
              <div class="font-semibold" style="color: var(--text)">{{ toast.title }}</div>
              <div class="text-sm mt-1" style="color: var(--text-muted)">{{ toast.message }}</div>
            </div>
          </div>

          <!-- Discussion -->
          <div class="card-premium soft-panel card-floating flex flex-col">
            <div class="flex items-center justify-between p-4" style="border-bottom: 1px solid var(--border);">
              <div class="flex items-center gap-2">
                <h3 class="task-card-title">💬 Обсуждение</h3>
                <span class="chip">Сообщений: {{ messages.length }}</span>
              </div>
              <button @click="minimized = !minimized" class="hover:opacity-70" style="color: var(--text-muted)">
                <ChevronDown :class="{ 'rotate-180': !minimized }" class="w-5 h-5 transition" />
              </button>
            </div>

            <div v-if="!minimized" class="flex-1 overflow-y-auto p-4 space-y-3" style="max-height: 360px;">
              <div
                v-for="msg in messages"
                :key="msg.id"
                :class="['flex gap-2', msg.sender_role === 'teacher' ? 'justify-end' : 'justify-start']"
              >
                <!-- Student -->
                <div v-if="msg.sender_role === 'student'" class="flex gap-2 max-w-xl">
                  <div class="chat-avatar chat-avatar-primary">
                    {{ msg.sender_initials }}
                  </div>
                  <div class="min-w-0">
                    <p class="text-xs" style="color: var(--text-muted)">{{ msg.sender_name }}</p>
                    <div class="chat-bubble chat-bubble-muted">
                      {{ msg.content }}
                    </div>
                    <p class="text-xs mt-1" style="color: var(--text-lighter)">{{ formatTime(msg.created_at) }}</p>
                  </div>
                </div>

                <!-- Teacher -->
                <div v-else class="flex gap-2 max-w-xl flex-row-reverse">
                  <div class="chat-avatar chat-avatar-accent">
                    {{ msg.sender_initials }}
                  </div>
                  <div class="text-right min-w-0">
                    <p class="text-xs" style="color: var(--text-muted)">{{ msg.sender_name }}</p>
                    <div class="chat-bubble chat-bubble-accent">
                      {{ msg.content }}
                    </div>
                    <p class="text-xs mt-1" style="color: var(--text-lighter)">{{ formatTime(msg.created_at) }}</p>
                  </div>
                </div>
              </div>

              <div ref="messagesEnd"></div>
            </div>

            <div v-if="!minimized" class="p-4" style="border-top: 1px solid var(--border);">
              <div class="chat-input">
                <input
                  v-model="newMessage"
                  @keyup.enter="sendChatMessage"
                  type="text"
                  placeholder="Ваше сообщение..."
                  class="input flex-1"
                />
                <button @click="sendChatMessage" :disabled="!newMessage.trim()" class="btn btn-success">
                  <Send class="w-4 h-4" />
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">Сводка</div>
            <div class="mt-3 space-y-2 text-sm">
              <div class="flex items-center justify-between">
                <span style="color: var(--text-muted)">Дедлайн</span>
                <span class="font-semibold text-text">{{ formatDate(task.due_date || task.deadline) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span style="color: var(--text-muted)">Статус</span>
                <span class="badge" :class="task.is_active ? 'badge-success' : 'badge-warning'">
                  {{ task.is_active ? 'Активно' : 'Закрыто' }}
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span style="color: var(--text-muted)">Прогресс</span>
                <span class="font-semibold text-text">{{ progressPercent }}%</span>
              </div>
            </div>
            <div class="progress progress-lg mt-3">
              <div class="progress-bar" :style="{ width: progressPercent + '%' }"></div>
            </div>
            <div class="text-xs text-text-muted mt-2">{{ dueInText }}</div>
          </div>
          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">Подсказки</div>
            <ul class="mt-3 space-y-2 text-sm" style="color: var(--text-muted)">
              <li class="flex gap-2"><span>•</span><span>Сдавайте работу заранее — легче исправлять</span></li>
              <li class="flex gap-2"><span>?</span><span>??????????? ?????????? ??? ?????????</span></li>
              <li class="flex gap-2"><span>•</span><span>Прикладывайте файл + короткое описание</span></li>
            </ul>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">??????????</div>
            <p class="mt-3 text-sm" style="color: var(--text-muted)">
              {{ task.instructions || '?????????? ? ??????? ???? ?? ??????.' }}
            </p>
          </div>

          <div class="card-premium soft-panel card-floating">
            <div class="analytics-title">Статус</div>
            <div class="mt-3">
              <div class="flex items-center justify-between text-sm">
                <span style="color: var(--text-muted)">Сдача</span>
                <span class="badge" :class="submissionBadgeClass">{{ submissionBadgeText }}</span>
              </div>
              <div class="mt-3 text-xs-muted">
                {{ submissionHint }}
              </div>
              <div v-if="isSubmissionLate" class="mt-2 text-xs" style="color: var(--danger)">
                Сдано с опозданием {{ lateByText }}
              </div>
            </div>
          </div>

          <router-link to="/chat" class="btn btn-ghost w-full justify-center">
            Перейти в сообщения
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { ChevronLeft, ChevronDown, Send, Upload, Download, Clock } from 'lucide-vue-next'
import { gradesAPI, submissionsAPI, tasksAPI } from '../services/api'

const route = useRoute()
const taskId = computed(() => route.params.id)

// USER
const user = ref(null)
const loading = ref(false)
const error = ref('')
const userRole = computed(() => user.value?.role || 'student')
const backRoute = computed(() => (userRole.value === 'student' ? '/student' : '/dashboard'))
const backLabel = computed(() => (userRole.value === 'student' ? 'Мои задания' : 'Dashboard'))

const task = ref({
  id: Number(taskId.value),
  title: '',
  description: '',
  due_date: null,
  max_grade: 100,
  is_active: true,
  group: null,
  attachment_path: null,
  attachment_name: null,
  submitted: 0,
  reviewed: 0,
  avgGrade: null
})

const taskGroupName = computed(() => {
  return task.value.group?.name || task.value.group_name || task.value.group || '—'
})

const taskAttachmentName = computed(() => {
  return task.value.attachment_name || (task.value.attachment_path ? task.value.attachment_path.split('/').pop() : null)
})

const progressPercent = computed(() => {
  const total = Number(task.value.submitted || 0)
  const reviewed = Number(task.value.reviewed || 0)
  if (!total) return 0
  return Math.round((reviewed / total) * 100)
})

const dueInText = computed(() => {
  const dueDate = task.value.due_date || task.value.deadline
  if (!dueDate) return 'Дедлайн не задан'
  const diff = new Date(dueDate).setHours(23, 59, 59, 999) - Date.now()
  const days = Math.ceil(diff / (1000 * 60 * 60 * 24))
  if (days < 0) return 'Срок прошёл'
  if (days === 0) return 'Сдача сегодня'
  if (days === 1) return 'Сдача завтра'
  return `Осталось ${days} дн.`
})

const submission = ref({
  id: null,
  status: 'not_submitted',
  submittedAt: null,
  fileName: null,
  studentName: 'Студент',
  teacher_reaction: null,
  is_late: false,
  late_by_hours: null,
  late_by_minutes: null
})

const selectedFile = ref(null)
const submissionText = ref('')
const dragOver = ref(false)

// REVIEW (teacher)
const reviewGrade = ref(null)
const reviewComment = ref('')

// TOAST
const toast = ref({
  show: false,
  type: 'info', // success | error | warning | info
  title: '',
  message: ''
})

const showToast = (type, title, message) => {
  toast.value = { show: true, type, title, message }
  setTimeout(() => (toast.value.show = false), 2500)
}

// Student submit conditions
const canSubmit = computed(() => {
  if (!task.value.is_active) return false
  return Boolean(submissionText.value.trim() || selectedFile.value)
})

const canReset = computed(() => Boolean(submissionText.value.trim() || selectedFile.value))

const fileInput = ref(null)

const onFilePick = (e) => {
  const file = e.target.files?.[0]
  if (!file) return
  selectedFile.value = file
}

const onDrop = (e) => {
  dragOver.value = false
  const file = e.dataTransfer?.files?.[0]
  if (!file) return
  selectedFile.value = file
}

const clearFile = () => {
  selectedFile.value = null
  if (fileInput.value) fileInput.value.value = ''
}

const computeIsLate = (submittedAt) => {
  const dueDate = task.value.due_date || task.value.deadline
  if (!submittedAt || !dueDate) return false
  return new Date(submittedAt).getTime() > new Date(dueDate).getTime()
}

const isSubmissionLate = computed(() => {
  if (submission.value.is_late !== null && submission.value.is_late !== undefined) {
    return submission.value.is_late
  }
  return computeIsLate(submission.value.submittedAt)
})

const lateByText = computed(() => {
  if (!isSubmissionLate.value) return ''
  const hours = submission.value.late_by_hours
  if (hours !== null && hours !== undefined) {
    return `+${hours} ч`
  }
  const dueDate = task.value.due_date || task.value.deadline
  if (!dueDate || !submission.value.submittedAt) return ''
  const diff = new Date(submission.value.submittedAt).getTime() - new Date(dueDate).getTime()
  const diffHours = Math.max(1, Math.round(diff / (1000 * 60 * 60)))
  return `+${diffHours} ч`
})

const resetSubmissionForm = () => {
  submissionText.value = ''
  clearFile()
}

const buildSubmissionPayload = () => {
  const payload = new FormData()
  payload.append('task_id', Number(taskId.value))
  payload.append('content', submissionText.value || '')
  if (selectedFile.value) {
    payload.append('file', selectedFile.value)
  }
  return payload
}

const submitWork = async () => {
  if (!canSubmit.value) return
  try {
    if (!submission.value.id) {
      const response = await submissionsAPI.create(buildSubmissionPayload())
      submission.value.id = response.data.data.id
    } else {
      await submissionsAPI.update(submission.value.id, buildSubmissionPayload())
    }

    await submissionsAPI.submit(submission.value.id)
    submission.value.status = 'submitted'
    const submittedAt = new Date().toISOString()
    submission.value.submittedAt = submittedAt
    submission.value.is_late = computeIsLate(submittedAt)
    if (submission.value.is_late) {
      const dueDate = task.value.due_date || task.value.deadline
      if (dueDate) {
        const diff = new Date(submittedAt).getTime() - new Date(dueDate).getTime()
        submission.value.late_by_hours = Math.max(1, Math.round(diff / (1000 * 60 * 60)))
      }
    }
    submission.value.fileName = selectedFile.value?.name || submission.value.fileName
    showToast('success', '✅ Отправлено', 'Работа успешно отправлена. Можно писать вопросы в обсуждении.')
    await loadSubmissions()
  } catch (err) {
    showToast('error', 'Ошибка', err.response?.data?.message || 'Не удалось отправить работу')
  }
}

const extractFilename = (disposition) => {
  if (!disposition) return null
  const match = disposition.match(/filename\*=UTF-8''([^;]+)|filename=\"?([^\";]+)\"?/i)
  if (!match) return null
  return decodeURIComponent(match[1] || match[2])
}

const downloadTaskAttachment = async () => {
  if (!task.value?.id || !taskAttachmentName.value) return
  try {
    const response = await tasksAPI.downloadAttachment(task.value.id)
    const blob = new Blob([response.data], {
      type: response.headers?.['content-type'] || 'application/octet-stream',
    })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    const disposition = response.headers?.['content-disposition']
    const filename = extractFilename(disposition) || taskAttachmentName.value || 'task-file'
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
  } catch (err) {
    showToast('error', 'Ошибка', err.response?.data?.message || 'Не удалось скачать файл задания')
  }
}

const downloadSubmissionFile = async () => {
  if (!submission.value?.id) return
  try {
    const response = await submissionsAPI.downloadFile(submission.value.id)
    const blob = new Blob([response.data], {
      type: response.headers?.['content-type'] || 'application/octet-stream',
    })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    const disposition = response.headers?.['content-disposition']
    const filename = extractFilename(disposition) || submission.value.fileName || 'submission-file'
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
  } catch (err) {
    showToast('error', 'Ошибка', err.response?.data?.message || 'Не удалось скачать файл')
  }
}

// Teacher review conditions
const canReview = computed(() => {
  if (submission.value.status !== 'submitted') return false
  const gradeOk = typeof reviewGrade.value === 'number' && reviewGrade.value >= 0 && reviewGrade.value <= task.value.max_grade
  return gradeOk
})

const submitReview = async () => {
  if (!submission.value.id) return
  try {
    await gradesAPI.create({
      submission_id: submission.value.id,
      grade: reviewGrade.value,
      feedback: reviewComment.value || null
    })
    submission.value.status = 'reviewed'
    showToast('success', '⭐ Оценка отправлена', 'Студент увидит результат и комментарий.')
    await loadSubmissions()
  } catch (err) {
    showToast('error', 'Ошибка', err.response?.data?.message || 'Не удалось отправить оценку')
  }
}

const markRevision = () => {
  if (submission.value.status !== 'submitted') return
  submission.value.status = 'revision'
  showToast('warning', '🔄 На доработку', 'Работа отправлена на доработку.')
}

// Sidebar status text
const submissionBadgeText = computed(() => {
  switch (submission.value.status) {
    case 'submitted': return isSubmissionLate.value ? '⏰ Сдано с опозданием' : '⏳ На проверке'
    case 'reviewed': return '✅ Проверено'
    case 'revision': return '🔄 Доработка'
    default: return '— Нет сдачи'
  }
})
const submissionBadgeClass = computed(() => {
  switch (submission.value.status) {
    case 'submitted': return 'badge-warning'
    case 'reviewed': return 'badge-success'
    case 'revision': return 'badge-danger'
    default: return 'badge-primary'
  }
})
const submissionHint = computed(() => {
  if (userRole.value === 'student') {
    if (!task.value.is_active) return 'Задание закрыто. Сдача недоступна.'
    if (submission.value.status === 'submitted') {
      return isSubmissionLate.value
        ? 'Работа отправлена с опозданием. Проверьте дедлайн и комментарии преподавателя.'
        : 'Работа отправлена. Ожидайте проверку.'
    }
    if (submission.value.status === 'reviewed') return 'Работа проверена. Посмотрите комментарий преподавателя.'
    if (submission.value.status === 'revision') return 'Нужна доработка. Обновите сдачу и отправьте заново.'
    return 'Отправьте работу: файл и/или текст.'
  }
  // teacher
  if (submission.value.status === 'submitted') return 'Есть новая сдача — можно оценить.'
  return 'Пока нет сдачи по этому заданию.'
})

const reactions = [
  { id: 'facepalm', label: '????????', emoji: '??' },
  { id: 'fire2', label: '2', emoji: '🔥' },
  { id: 'fire3', label: '3', emoji: '🔥' },
  { id: 'fire4', label: '4', emoji: '🔥' },
  { id: 'fire5', label: '5', emoji: '🔥' },
  { id: 'fire5plus', label: '5+', emoji: '🔥' },
  { id: 'redo', label: 'На пересдачу', emoji: '🔁' },
  { id: 'nice', label: 'Ты молодец', emoji: '💫' },
]

const reactionLabel = (reaction) => {
  const found = reactions.find(r => r.id === reaction)
  return found ? `${found.emoji} ${found.label}` : reaction
}

const reactionClass = (reaction) => {
  return `reaction-${reaction}`
}

const setReaction = async (reaction) => {
  try {
    await submissionsAPI.setReaction(submission.value.id, reaction)
    submission.value.teacher_reaction = reaction
    showToast('success', '⭐ Реакция сохранена', 'Реакция отправлена студенту и в чат.')
  } catch (error) {
    console.error('Не удалось поставить реакцию', error)
    showToast('error', 'Ошибка', 'Не удалось поставить реакцию')
  }
}

const minimized = ref(false)
const messagesEnd = ref(null)
const newMessage = ref('')
const messages = ref([])

const sendChatMessage = async () => {
  if (!newMessage.value.trim() || !submission.value.id) return
  try {
    const response = await submissionsAPI.sendMessage(submission.value.id, newMessage.value.trim())
    messages.value.push(response.data.data)
    newMessage.value = ''
    await nextTick()
    scrollToBottom()
  } catch (err) {
    showToast('error', 'Ошибка', err.response?.data?.message || 'Не удалось отправить сообщение')
  }
}

const scrollToBottom = () => {
  messagesEnd.value?.scrollIntoView({ behavior: 'smooth' })
}

watch(messages, () => nextTick(scrollToBottom), { deep: true })

// helpers
const getInitials = (name) =>
  String(name)
    .split(' ')
    .filter(Boolean)
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)

const formatDate = (d) => {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric' })
}

const formatDateTime = (d) => {
  if (!d) return '—'
  return new Date(d).toLocaleString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

const formatTime = (date) =>
  new Date(date).toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' })

const normalizeTask = (data) => {
  const submissions = data.submissions || []
  const submitted = submissions.filter((s) => s.is_submitted).length
  const reviewed = submissions.filter((s) => s.grade).length
  const avgGrade = reviewed
    ? submissions.reduce((sum, s) => sum + (s.grade?.grade || 0), 0) / reviewed
    : null

  return {
    ...data,
    submitted,
    reviewed,
    avgGrade: avgGrade ? Number(avgGrade.toFixed(1)) : null,
  }
}

const normalizeSubmission = (data) => {
  return {
    id: data.id,
    status: data.is_submitted ? (data.grade ? 'reviewed' : 'submitted') : 'not_submitted',
    submittedAt: data.submitted_at,
    fileName: data.file_path ? data.file_path.split('/').pop() : null,
    studentName: data.student?.name || 'Студент',
    teacher_reaction: data.teacher_reaction,
    grade: data.grade?.grade || null,
    content: data.content || '',
    is_late: data.is_late ?? null,
    late_by_hours: data.late_by_hours ?? null,
    late_by_minutes: data.late_by_minutes ?? null
  }
}

const loadTask = async () => {
  loading.value = true
  error.value = ''
  try {
    const response = await tasksAPI.getById(taskId.value)
    task.value = normalizeTask(response.data.data)
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить задание'
  } finally {
    loading.value = false
  }
}

const loadSubmissions = async () => {
  if (!user.value) return
  try {
    if (userRole.value === 'teacher') {
      const response = await submissionsAPI.getByTaskId(taskId.value)
      const list = response.data.data || []
      if (list.length) {
        submission.value = normalizeSubmission(list[0])
      }
    } else {
      const response = await submissionsAPI.getByStudentId(user.value.id)
      const list = response.data.data || []
      const mySubmission = list.find((s) => s.task_id === Number(taskId.value))
      if (mySubmission) {
        const normalized = normalizeSubmission(mySubmission)
        submission.value = normalized
        submissionText.value = normalized.content || ''
      }
    }
  } catch (err) {
    console.error('Не удалось загрузить сдачи', err)
  }
}

const loadMessages = async () => {
  if (!submission.value.id) return
  try {
    const response = await submissionsAPI.getMessages(submission.value.id)
    messages.value = response.data.data || []
  } catch (err) {
    console.error('Не удалось загрузить сообщения', err)
  }
}

onMounted(async () => {
  const userStr = localStorage.getItem('user')
  user.value = userStr ? JSON.parse(userStr) : { role: 'student', name: 'Студент' }
  submission.value.studentName = user.value?.name || 'Студент'
  await loadTask()
  await loadSubmissions()
  await loadMessages()
})

watch(() => submission.value.id, () => {
  loadMessages()
})
</script>

<style scoped>
/* чуть-чуть читаемости для описания */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.reaction-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 10px;
  border-radius: 12px;
  border: 1px solid rgba(14, 165, 164, 0.22);
  background: rgba(255,255,255,0.92);
  font-size: 12px;
  font-weight: 700;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.reaction-btn:hover {
  transform: translateY(-1px);
  box-shadow: var(--shadow-sm);
}
.reaction-emoji {
  font-size: 14px;
}
.reaction-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  border: 1px solid rgba(14, 165, 164, 0.2);
}
.reaction-fire2,
.reaction-fire3,
.reaction-fire4,
.reaction-fire5,
.reaction-fire5plus {
  background: rgba(239, 68, 68, 0.12);
  color: #ef4444;
}
.reaction-facepalm {
  background: rgba(15, 23, 42, 0.08);
  color: #0f172a;
}
.reaction-redo {
  background: rgba(245, 158, 11, 0.12);
  color: #f59e0b;
  animation: shake 0.5s ease-in-out;
}
.reaction-nice {
  background: rgba(34, 197, 94, 0.12);
  color: #22c55e;
  animation: pulse 1s ease-in-out infinite;
}

@keyframes shake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-2px); }
  50% { transform: translateX(2px); }
  75% { transform: translateX(-2px); }
  100% { transform: translateX(0); }
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}
</style>


