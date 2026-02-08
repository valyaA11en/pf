<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div>
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Assignment studio</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Создание задания</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Сфокусируйтесь на цели и критериях — остальное система подскажет.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Заполнено: {{ completionPercent }}%</span>
              <span class="chip">Статус: {{ form.is_active ? 'Активно' : 'Скрыто' }}</span>
              <span class="chip">Р‘Р°Р»Р»С‹: {{ form.max_grade }}</span>
            </div>
            <div class="flex flex-wrap gap-2 mt-4">
            <span class="text-xs text-text-muted">Шаблоны:</span>
            <button
              v-for="preset in presets"
              :key="preset.id"
              type="button"
              class="chip"
              @click="applyPreset(preset)"
            >
              {{ preset.label }}
            </button>
            </div>
          </div>
          <router-link to="/dashboard" class="btn btn-ghost hover:scale-105">← Dashboard</router-link>
        </div>
      </section>

      <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
          <div class="card-premium soft-panel card-floating">
            <h2 class="section-title mb-4">Основные параметры</h2>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="md:col-span-2">
                <label class="form-label">Название задания</label>
                <input v-model="form.title" class="input" placeholder="Напр. Анализ текста «Война и мир»" />
              </div>
              <div class="md:col-span-2">
                <label class="form-label">Описание</label>
                <textarea v-model="form.description" class="input" rows="4" maxlength="800" placeholder="Кратко опишите цель и требования..."></textarea>
                <p class="text-xs text-text-muted mt-1">{{ descriptionCount }}/800</p>
              </div>
              <div class="md:col-span-2">
                <label class="form-label">Файл задания (опционально)</label>
                <input type="file" class="input" @change="onAttachmentPick" />
                <div v-if="attachment" class="mt-2 flex flex-wrap items-center gap-2 text-xs text-text-muted">
                  <span class="badge badge-primary">Файл</span>
                  <span>{{ attachment.name }}</span>
                  <button type="button" class="underline" style="color: var(--danger)" @click="clearAttachment">убрать</button>
                </div>
                <p class="text-xs text-text-muted mt-1">PDF, DOC, изображения — до 20 МБ.</p>
              </div>
              <div>
                <label class="form-label">Группа</label>
                <select v-model="form.group_id" class="select">
                  <option :value="''">Без группы</option>
                  <option v-for="group in availableGroups" :key="group.id" :value="group.id">
                    {{ group.name }}
                  </option>
                </select>
                <p class="text-xs text-text-muted mt-1">Можно оставить пустым — задание будет доступно всем.</p>
              </div>
              <div>
                <label class="form-label">Максимальный балл</label>
                <input v-model.number="form.max_grade" type="number" class="input" min="1" />
              </div>
              <div>
                <label class="form-label">Дедлайн</label>
                <input v-model="form.due_date" type="date" class="input" />
<div class="flex flex-wrap gap-2 mt-2">
  <button type="button" class="btn btn-ghost btn-sm" @click="setDueDate(1)">Завтра</button>
  <button type="button" class="btn btn-ghost btn-sm" @click="setDueDate(3)">+3 дня</button>
  <button type="button" class="btn btn-ghost btn-sm" @click="setDueDate(7)">Неделя</button>
            </div>
          </div>
              <div>
                <label class="form-label">Статус</label>
                <select v-model="form.is_active" class="select">
                  <option :value="true">Активно</option>
                  <option :value="false">Скрыто</option>
                </select>
              </div>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <h2 class="section-title mb-4">Критерии и проверка</h2>
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="form-label">Тип проверки</label>
                <select v-model="form.review_type" class="select">
                  <option>Ручная проверка</option>
                  <option>Быстрая проверка</option>
                </select>
              </div>
              <div>
                <label class="form-label">Рубрика</label>
                <select v-model="form.rubric" class="select">
                  <option>Стандартная</option>
                  <option>Проектная</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="form-label">Сложность</label>
                <input v-model.number="effort" type="range" min="1" max="5" class="w-full" />
                <div class="flex justify-between text-xs text-text-muted mt-1">
                  <span>Легко</span>
                  <span class="font-semibold">{{ effortLabel }}</span>
                  <span>Сложно</span>
                </div>
              </div>
              <div class="md:col-span-2">
                <label class="form-label">Критерии</label>
                <div class="flex flex-wrap gap-2">
                  <button
                    v-for="item in criteria"
                    :key="item.id"
                    type="button"
                    class="chip"
                    :class="{ active: item.enabled }"
                    @click="item.enabled = !item.enabled"
                  >
                    {{ item.label }}
                  </button>
            </div>
          </div>
              <div class="md:col-span-2">
                <label class="form-label">Комментарий преподавателя</label>
                <textarea v-model="form.instructions" class="input" rows="3" maxlength="600" placeholder="Подсказки для студентов..."></textarea>
                <p class="text-xs text-text-muted mt-1">{{ instructionsCount }}/600</p>
              </div>
            </div>
          </div>
        </div>

        <aside class="space-y-6">
          <div class="card-premium soft-panel card-floating">
            <h3 class="font-bold text-text mb-3">Предпросмотр</h3>
            <div class="space-y-3 text-sm">
              <div>
                <div class="font-semibold text-text">{{ previewTitle }}</div>
                <p class="text-xs text-text-muted mt-1 line-clamp-3">{{ previewDescription }}</p>
              </div>
              <div class="flex flex-wrap gap-2">
                <span class="badge">{{ summaryDeadline }}</span>
                <span class="badge badge-primary">{{ form.max_grade }} баллов</span>
                <span class="badge">{{ selectedGroupName }}</span>
              </div>
              <div class="text-xs text-text-muted">Сложность: {{ effortLabel }}</div>
              <div class="text-xs text-text-muted">{{ dueInText }}</div>
            </div>
          </div>
          <div class="card-premium soft-panel card-floating">
            <h3 class="font-bold text-text mb-3">Сводка</h3>
            <div class="space-y-3 text-sm" style="color: var(--text-muted)">
              <div class="flex items-center justify-between">
                <span>Группа</span>
                <span class="badge badge-primary">{{ selectedGroupName }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span>Дедлайн</span>
                <span class="badge">{{ summaryDeadline }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span>Срок</span>
                <span class="badge badge-primary">{{ dueInText }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span>Проверка</span>
                <span class="badge badge-success">{{ form.review_type }}</span>
              </div>
            </div>
            <div class="progress-track">
              <div class="progress-label">
                <span>Готовность</span>
                <span>{{ completionPercent }}%</span>
              </div>
              <div class="progress progress-lg">
                <div class="progress-bar" :style="{ width: completionPercent + '%' }"></div>
              </div>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <h3 class="font-bold text-text mb-3">Быстрые действия</h3>
            <div class="flex flex-col gap-2">
              <button class="btn btn-success" :disabled="loading" @click="saveDraft">💾 Сохранить черновик</button>
              <button class="btn btn-accent" :disabled="loading || !canSubmit" @click="publishTask">🚀 Опубликовать</button>
              <button class="btn btn-ghost" :disabled="loading" @click="resetForm">Отменить</button>
            </div>
            <div v-if="error" class="mt-4 text-sm" style="color: var(--danger)">
              {{ error }}
            </div>
            <div v-if="success" class="mt-4 text-sm" style="color: var(--accent)">
              {{ success }}
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { groupsAPI, tasksAPI } from '../services/api'

const router = useRouter()

const form = ref({
  title: '',
  description: '',
  group_id: null,
  max_grade: 100,
  due_date: '',
  is_active: true,
  review_type: 'Ручная проверка',
  rubric: 'Стандартная',
  instructions: ''
})

const attachment = ref(null)

const groupOptions = ref([])
const effort = ref(3)
const criteria = ref([
  { id: 'analysis', label: 'Глубина анализа', enabled: true },
  { id: 'structure', label: 'Структура', enabled: true },
  { id: 'original', label: 'Оригинальность', enabled: false },
  { id: 'sources', label: '?????????', enabled: false },
])

const presets = [
  {
    id: 'essay',
    label: 'Эссе',
    title: 'Эссе на свободную тему',
    description: 'Аргументируйте позицию, приведите минимум 2 источника и сделайте вывод.',
    instructions: 'Объём 1-2 страницы, структура: вступление, аргументы, вывод.',
    max_grade: 100,
  },
  {
    id: 'case',
    label: 'Кейс',
    title: 'Разбор кейса',
    description: 'Проанализируйте ситуацию, предложите решение и оцените риски.',
    instructions: 'Сформулируйте 3 шага решения и обоснуйте выбор.',
    max_grade: 120,
  },
  {
    id: 'project',
    label: 'Проект',
    title: 'Мини-проект',
    description: 'Подготовьте решение и презентацию результатов.',
    instructions: 'Формат: PDF или презентация, 5-7 слайдов.',
    max_grade: 150,
  },
]

const loading = ref(false)
const error = ref('')
const success = ref('')

const canSubmit = computed(() => {
  return !!form.value.title.trim() && !!form.value.description.trim() && !!form.value.due_date
})

const availableGroups = computed(() => groupOptions.value)

const selectedGroup = computed(() =>
  availableGroups.value.find((group) => String(group.id) === String(form.value.group_id))
)

const selectedGroupName = computed(() => selectedGroup.value?.name || 'Группа не выбрана')

const completionPercent = computed(() => {
  const fields = [
    form.value.title,
    form.value.description,
    form.value.due_date,
    form.value.max_grade,
    form.value.instructions,
  ]
  const filled = fields.filter(v => String(v || '').trim().length > 0).length
  return Math.round((filled / fields.length) * 100)
})

const descriptionCount = computed(() => form.value.description?.length || 0)
const instructionsCount = computed(() => form.value.instructions?.length || 0)

const onAttachmentPick = (event) => {
  const file = event.target.files?.[0]
  attachment.value = file || null
}

const clearAttachment = () => {
  attachment.value = null
}

const summaryDeadline = computed(() => {
  if (!form.value.due_date) return '—'
  return new Date(form.value.due_date).toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric' })
})

const dueInText = computed(() => {
  if (!form.value.due_date) return 'Дата не выбрана'
  const diff = new Date(form.value.due_date).setHours(23, 59, 59, 999) - Date.now()
  const days = Math.ceil(diff / (1000 * 60 * 60 * 24))
  if (days < 0) return 'Срок прошёл'
  if (days === 0) return 'Сдача сегодня'
  if (days === 1) return 'Сдача завтра'
  return `Осталось ${days} дн.`
})

const effortLabel = computed(() => {
  const labels = ['Легко', 'Нормально', 'Сложно', 'Очень сложно', 'Экспертный уровень']
  return labels[Math.max(0, Math.min(labels.length - 1, effort.value - 1))]
})

const previewTitle = computed(() => form.value.title || 'Название задания')
const previewDescription = computed(() => form.value.description || 'Добавьте краткое описание задания, чтобы студенты понимали цель.')

const applyPreset = (preset) => {
  form.value = {
    ...form.value,
    title: preset.title,
    description: preset.description,
    instructions: preset.instructions,
    max_grade: preset.max_grade,
  }
}

const setDueDate = (days) => {
  const date = new Date()
  date.setDate(date.getDate() + days)
  form.value.due_date = date.toISOString().slice(0, 10)
}


const buildTaskPayload = () => ({
  title: form.value.title,
  description: form.value.description,
  instructions: form.value.instructions || null,
  group_id: form.value.group_id ? Number(form.value.group_id) : null,
  review_type: form.value.review_type || null,
  rubric: form.value.rubric || null,
  effort: Number(effort.value) || null,
  criteria: criteria.value.filter((item) => item.enabled).map((item) => item.id),
  due_date: form.value.due_date,
  max_grade: form.value.max_grade,
  is_active: isActive,
})

const buildTaskFormData = (isActive) => {
  const payload = new FormData()
  payload.append('title', form.value.title)
  payload.append('description', form.value.description)
  if (form.value.instructions) {
    payload.append('instructions', form.value.instructions)
  }
  if (form.value.group_id) {
    payload.append('group_id', Number(form.value.group_id))
  }
  if (form.value.review_type) {
    payload.append('review_type', form.value.review_type)
  }
  if (form.value.rubric) {
    payload.append('rubric', form.value.rubric)
  }
  payload.append('effort', Number(effort.value) || 1)
  criteria.value.filter((item) => item.enabled).forEach((item) => payload.append('criteria[]', item.id))
  payload.append('due_date', form.value.due_date)
  payload.append('max_grade', form.value.max_grade)
  payload.append('is_active', isActive ? '1' : '0')
  if (attachment.value) {
    payload.append('attachment', attachment.value)
  }
  return payload
}

const submitTask = async (isActive) => {
  loading.value = true
  error.value = ''
  success.value = ''
  try {
    const payload = attachment.value ? buildTaskFormData(isActive) : buildTaskPayload(isActive)
    await tasksAPI.create(payload)
    success.value = isActive ? 'Задание опубликовано' : 'Черновик сохранён'
    setTimeout(() => router.push({ name: 'dashboard' }), 600)
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось создать задание'
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  try {
    const response = await groupsAPI.getAll()
    const data = response.data.data || []
    groupOptions.value = data
    if (!form.value.group_id && data.length) {
      form.value.group_id = data[0].id
    }
  } catch (err) {
    groupOptions.value = []
  }
})

const saveDraft = () => submitTask(false)
const publishTask = () => submitTask(true)

const resetForm = () => {
  form.value = {
    title: '',
    description: '',
    group_id: form.value.group_id,
    max_grade: 100,
    due_date: '',
    is_active: true,
    review_type: 'Ручная проверка',
    rubric: 'Стандартная',
    instructions: ''
  }
  effort.value = 3
  criteria.value = criteria.value.map((item) => ({
    ...item,
    enabled: ['analysis', 'structure'].includes(item.id),
  }))
  attachment.value = null
  error.value = ''
  success.value = ''
}
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>


















