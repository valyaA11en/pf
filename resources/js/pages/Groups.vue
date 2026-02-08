<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div>
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Community hub</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Управление группами</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">Создавайте, анализируйте и модерируйте группы за пару кликов.</p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Всего групп: {{ groups.length }}</span>
              <span class="chip">Студентов: {{ totalStudents }}</span>
              <span class="chip">Средний размер: {{ avgGroupSize }}</span>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button @click="openCreateModal" class="btn btn-accent hover:scale-105">➕ Создать группу</button>
            <router-link to="/dashboard" class="btn btn-ghost hover:scale-105">← Dashboard</router-link>
          </div>
        </div>
      </section>

      <!-- Statistics -->
      <div class="panel-grid animate-slide-in-up">
        <div class="stat-box">
          <div class="stat-box-label">Всего групп</div>
          <div class="stat-box-value text-gradient">{{ groups.length }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-label">Студентов</div>
          <div class="stat-box-value text-gradient">{{ totalStudents }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-label">Средний размер</div>
          <div class="stat-box-value text-gradient">{{ avgGroupSize }}</div>
        </div>
      </div>

      <!-- Search and Filter -->
      <div class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="flex flex-col md:flex-row gap-3">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="🔍 Поиск группы по названию..."
            class="input w-full"
          />
          <select class="select md:w-56">
            <option>Все курсы</option>
            <option>10 класс</option>
            <option>11 класс</option>
          </select>
          <button @click="searchQuery = ''" class="btn btn-ghost btn-sm">Очистить</button>
        </div>
        <div class="flex flex-wrap items-center gap-2 mt-3 text-xs text-text-muted">
          <span class="chip">Найдено: {{ filteredGroups.length }}</span>
          <span v-if="selectedGroup" class="chip">Выбрана: {{ selectedGroup.name }}</span>
        </div>
      </div>

      <!-- Groups Grid -->
      <div v-if="loading" class="card-premium soft-panel card-floating p-10 text-center animate-slide-in-up">
        <div class="spinner-lg mx-auto mb-4"></div>
        <p class="text-text-muted">Загружаем группы...</p>
      </div>

      <div v-else-if="error" class="card-premium soft-panel card-floating p-8 text-center animate-slide-in-up">
        <div class="text-3xl mb-2">⚠️</div>
        <p class="text-text-muted">{{ error }}</p>
        <button @click="loadGroups" class="btn btn-ghost mt-4">Повторить</button>
      </div>

      <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 animate-slide-in-up">
        <div 
          v-for="(group, index) in filteredGroups" 
          :key="group.id"
          class="card-premium soft-panel card-floating cursor-pointer animate-fade-in"
          :style="{ animationDelay: `${index * 0.1}s` }"
          @click="selectGroup(group)"
        >
          <!-- Group Header -->
          <div class="flex items-start justify-between mb-4">
            <div>
              <div class="text-2xl mb-1">{{ group.emoji }}</div>
              <h3 class="font-bold text-text text-lg">{{ group.name }}</h3>
              <p class="text-xs text-text-muted">{{ group.year }} год</p>
            </div>
            <div class="rounded p-2 text-center" style="background: rgba(14, 165, 164, 0.12)">
              <p class="text-2xl font-bold text-gradient">{{ group.students_count }}</p>
              <p class="text-xs text-text-muted">студентов</p>
            </div>
          </div>

          <!-- Group Info -->
          <div class="space-y-2 mb-4 text-sm">
            <div class="flex justify-between text-text-muted">
              <span>📚 Предмет:</span>
              <span class="font-semibold text-text">{{ group.subject }}</span>
            </div>
            <div class="flex justify-between text-text-muted">
              <span>👨‍🏫 Кабинет:</span>
              <span class="font-semibold text-text">{{ group.room }}</span>
            </div>
            <div class="flex justify-between text-text-muted">
              <span>⏰ Начало:</span>
              <span class="font-semibold text-text">{{ group.start_time || '—' }}</span>
            </div>
          </div>

          <!-- Students Preview -->
          <div class="mb-4">
            <p class="text-xs font-semibold text-text-muted mb-2">Студенты:</p>
            <div class="flex flex-wrap gap-1">
              <span 
                v-for="(student, i) in group.students.slice(0, 3)"
                :key="i"
                class="text-xs badge"
                :style="{ 
                  backgroundColor: 'rgba(14, 165, 164, 0.12)',
                  color: 'var(--accent)'
                }"
              >
                {{ student.shortName }}
              </span>
              <span v-if="group.students.length > 3" class="text-xs text-text-muted">
                +{{ group.students.length - 3 }}
              </span>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex gap-2">
            <button @click.stop="openEditModal(group)" class="flex-1 btn btn-ghost text-xs hover:scale-105">✏️ Изменить</button>
            <button @click.stop="openStudentsModal(group)" class="flex-1 btn btn-ghost text-xs hover:scale-105">👥 Студенты</button>
            <button @click.stop="openDeleteModal(group)" class="flex-1 btn btn-danger text-xs hover:scale-105">🗑️ Удалить</button>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredGroups.length === 0" class="md:col-span-2 lg:col-span-3 card-premium soft-panel p-12 text-center">
          <div class="text-4xl mb-3">📭</div>
          <p class="text-text-muted mb-3">Нет групп для отображения</p>
          <button @click="openCreateModal" class="btn btn-accent">
            ➕ Создать первую группу
          </button>
        </div>
      </div>

      <!-- Selected Group Details -->
      <div v-if="selectedGroup" class="mt-8 animate-slide-in-up">
        <div class="card-premium soft-panel card-floating">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text text-lg">📊 Детали группы: {{ selectedGroup.name }}</h3>
            <button @click="selectedGroup = null" class="text-text-muted hover:text-text">✕</button>
          </div>

          <div class="grid md:grid-cols-2 gap-6">
            <div>
              <h4 class="font-semibold text-text mb-3">📋 Информация</h4>
              <div class="space-y-2 text-sm">
                <p><strong>Название:</strong> {{ selectedGroup.name }}</p>
                <p><strong>Год обучения:</strong> {{ selectedGroup.year }}</p>
                <p><strong>Предмет:</strong> {{ selectedGroup.subject }}</p>
                <p><strong>Кабинет:</strong> {{ selectedGroup.room }}</p>
                <p><strong>Время:</strong> {{ selectedGroup.start_time || '—' }} - {{ selectedGroup.end_time || '—' }}</p>
                <p><strong>Дней в неделю:</strong> {{ selectedGroup.days_per_week || '—' }}</p>
              </div>
            </div>

            <div>
              <h4 class="font-semibold text-text mb-3">👥 Студенты ({{ selectedGroup.students.length }})</h4>
              <div class="space-y-2 max-h-64 overflow-y-auto">
                <div
                  v-for="student in selectedGroup.students"
                  :key="student.id"
                  class="flex items-center justify-between p-2 rounded bg-light hover:bg-border transition"
                >
                  <span class="text-sm text-text">{{ student.name }}</span>
                  <span class="text-xs text-text-muted">{{ student.status || 'Активный' }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 animate-fade-in">
      <div class="card-premium soft-panel card-floating max-w-md w-full mx-4 animate-scale-in">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-bold text-text text-lg">
            {{ showEditModal ? '✏️ Изменить группу' : '➕ Создать группу' }}
          </h3>
          <button 
            @click="closeModals"
            class="text-text-muted hover:text-text text-xl"
          >
            ✕
          </button>
        </div>

        <div class="space-y-3 mb-4">
          <div>
            <label class="form-label">Название группы</label>
            <input v-model="formData.name" type="text" class="input w-full" placeholder="10 &quot;А&quot;">
          </div>
          <div>
            <label class="form-label">Год обучения</label>
            <select v-model="formData.year" class="input w-full">
              <option value="1 курс">1 курс</option>
              <option value="2 курс">2 курс</option>
              <option value="3 курс">3 курс</option>
              <option value="10 класс">10 класс</option>
              <option value="11 класс">11 класс</option>
            </select>
          </div>
          <div>
            <label class="form-label">Предмет</label>
            <input v-model="formData.subject" type="text" class="input w-full" placeholder="Русский язык">
          </div>
          <div>
            <label class="form-label">Кабинет</label>
            <input v-model="formData.room" type="text" class="input w-full" placeholder="201">
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Начало</label>
              <input v-model="formData.start_time" type="time" class="input w-full">
            </div>
            <div>
              <label class="form-label">Конец</label>
              <input v-model="formData.end_time" type="time" class="input w-full">
            </div>
          </div>
        </div>

        <div class="flex gap-2">
          <button 
            @click="saveGroup"
            class="flex-1 btn btn-accent hover:scale-105"
          >
            💾 Сохранить
          </button>
          <button 
            @click="closeModals"
            class="flex-1 btn btn-ghost hover:scale-105"
          >
            ❌ Отмена
          </button>
        </div>
      </div>
    </div>

    <!-- Students Management Modal -->
    <div v-if="showStudentsModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 animate-fade-in">
      <div class="card-premium soft-panel card-floating max-w-lg w-full mx-4 animate-scale-in">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-bold text-text text-lg">
            👥 Управление студентами: {{ editingGroup?.name }}
          </h3>
          <button 
            @click="showStudentsModal = false"
            class="text-text-muted hover:text-text text-xl"
          >
            ✕
          </button>
        </div>

        <div class="mb-4 max-h-96 overflow-y-auto">
          <div 
            v-for="student in editingGroup?.students"
            :key="student.id"
            class="flex items-center justify-between p-3 rounded bg-light hover:bg-border transition mb-2"
          >
            <div class="flex-1">
              <p class="font-semibold text-text text-sm">{{ student.name }}</p>
              <p class="text-xs text-text-muted">{{ student.status }}</p>
            </div>
            <span class="text-xs text-text-muted">ID: {{ student.id }}</span>
          </div>
        </div>

        <div class="border-t border-border pt-4 mb-4">
          <label class="form-label">Добавить студента (по ID)</label>
          <div class="flex gap-2">
            <input 
              v-model="newStudentId"
              type="number" 
              min="1"
              placeholder="ID студента"
              class="input flex-1"
            />
            <button 
              @click="addStudent"
              class="btn btn-success hover:scale-105"
            >
              ➕
            </button>
          </div>
        </div>

        <button 
          @click="showStudentsModal = false"
          class="w-full btn btn-ghost hover:scale-105"
        >
          ✓ Готово
        </button>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 animate-fade-in">
      <div class="card-premium soft-panel card-floating max-w-sm w-full mx-4 animate-scale-in">
        <div class="text-4xl text-center mb-4">⚠️</div>
        <h3 class="font-bold text-text text-lg text-center mb-2">
          Удалить группу?
        </h3>
        <p class="text-text-muted text-center text-sm mb-4">
          Вы уверены, что хотите удалить группу "{{ deleteGroup?.name }}"? Это действие нельзя отменить.
        </p>

        <div class="flex gap-2">
          <button 
            @click="confirmDelete"
            class="flex-1 btn btn-danger hover:scale-105"
          >
            🗑️ Удалить
          </button>
          <button 
            @click="showDeleteModal = false; deleteGroup = null"
            class="flex-1 btn btn-ghost hover:scale-105"
          >
            ❌ Отмена
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { groupsAPI } from '../services/api'

const searchQuery = ref('')
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showStudentsModal = ref(false)
const showDeleteModal = ref(false)
const selectedGroup = ref(null)
const editingGroup = ref(null)
const deleteGroup = ref(null)
const newStudentId = ref('')
const loading = ref(false)
const error = ref(null)

const formData = ref({
  name: '',
  year: '10 класс',
  subject: '',
  room: '',
  start_time: '09:00',
  end_time: '09:45',
  days_per_week: 3
})

const groups = ref([])

const normalizeStudent = (student) => {
  const name = student?.name || 'Без имени'
  return {
    id: student.id,
    name,
    shortName: name.split(' ').map(n => n[0]).join('.').slice(0, 4),
    status: student.is_active === false ? 'Неактивный' : 'Активный',
  }
}

const pickEmoji = (subject) => {
  if (!subject) return '📚'
  const value = subject.toLowerCase()
  if (value.includes('мат')) return '➗'
  if (value.includes('истор')) return '🏛️'
  if (value.includes('информ')) return '💻'
  if (value.includes('рус')) return '📖'
  return '📚'
}

const normalizeGroup = (group) => {
  const students = (group.students || []).map(normalizeStudent)
  return {
    ...group,
    emoji: pickEmoji(group.subject),
    students,
    students_count: students.length,
  }
}

const filteredGroups = computed(() => {
  if (!searchQuery.value) return groups.value
  return groups.value.filter(g => 
    g.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

const totalStudents = computed(() => 
  groups.value.reduce((sum, g) => sum + (g.students?.length || 0), 0)
)

const avgGroupSize = computed(() => {
  if (groups.value.length === 0) return 0
  return Math.round(totalStudents.value / groups.value.length)
})

const loadGroups = async () => {
  loading.value = true
  error.value = null
  try {
    const response = await groupsAPI.getAll()
    const data = response.data.data || []
    groups.value = data.map(normalizeGroup)
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить группы'
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  formData.value = { name: '', year: '10 класс', subject: '', room: '', start_time: '09:00', end_time: '09:45', days_per_week: 3 }
  showCreateModal.value = true
}

const openEditModal = (group) => {
  formData.value = {
    name: group.name,
    year: group.year,
    subject: group.subject,
    room: group.room,
    start_time: group.start_time || '09:00',
    end_time: group.end_time || '09:45',
    days_per_week: group.days_per_week || 3,
  }
  editingGroup.value = group
  showEditModal.value = true
}

const openStudentsModal = (group) => {
  editingGroup.value = group
  showStudentsModal.value = true
  newStudentId.value = ''
}

const openDeleteModal = (group) => {
  deleteGroup.value = group
  showDeleteModal.value = true
}

const selectGroup = (group) => {
  selectedGroup.value = group
}

const closeModals = () => {
  showCreateModal.value = false
  showEditModal.value = false
  showDeleteModal.value = false
  showStudentsModal.value = false
  editingGroup.value = null
  deleteGroup.value = null
}

const saveGroup = async () => {
  if (!formData.value.name || !formData.value.subject) {
    alert('Заполните название и предмет')
    return
  }

  try {
    if (showEditModal.value && editingGroup.value) {
      const response = await groupsAPI.update(editingGroup.value.id, formData.value)
      const updated = normalizeGroup(response.data.data)
      const idx = groups.value.findIndex(g => g.id === editingGroup.value.id)
      if (idx !== -1) groups.value[idx] = updated
      if (selectedGroup.value?.id === updated.id) selectedGroup.value = updated
    } else {
      const response = await groupsAPI.create(formData.value)
      const created = normalizeGroup(response.data.data)
      groups.value.unshift(created)
    }
    closeModals()
  } catch (err) {
    alert(err.response?.data?.message || 'Не удалось сохранить группу')
  }
}

const addStudent = async () => {
  if (!newStudentId.value || !editingGroup.value) return
  try {
    const response = await groupsAPI.addStudent(editingGroup.value.id, Number(newStudentId.value))
    const updated = normalizeGroup(response.data.data)
    const idx = groups.value.findIndex(g => g.id === updated.id)
    if (idx !== -1) groups.value[idx] = updated
    editingGroup.value = updated
    if (selectedGroup.value?.id === updated.id) selectedGroup.value = updated
    newStudentId.value = ''
  } catch (err) {
    alert(err.response?.data?.message || 'Не удалось добавить студента')
  }
}

const confirmDelete = async () => {
  if (!deleteGroup.value) return
  try {
    await groupsAPI.delete(deleteGroup.value.id)
    groups.value = groups.value.filter(g => g.id !== deleteGroup.value.id)
    selectedGroup.value = null
    closeModals()
  } catch (err) {
    alert(err.response?.data?.message || 'Не удалось удалить группу')
  }
}

onMounted(() => {
  loadGroups()
})
</script>
