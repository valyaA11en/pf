<template>
  <div class="tasks-wrap space-y-5">
    <!-- Header / Controls -->
    <div class="card-premium tasks-head card-floating">
      <div class="flex flex-col md:flex-row md:items-center gap-4 justify-between">
        <div>
          <h2 class="text-xl font-bold" style="color: var(--text)">Задания</h2>
          <p class="text-sm mt-1" style="color: var(--text-muted)">
            Быстро управляйте заданиями и следите за сроками
          </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
          <div class="relative flex-1 sm:w-72">
            <input
              v-model="query"
              type="text"
              class="input w-full pl-10"
              placeholder="Поиск по названию или описанию…"
            />
            <span class="search-ico">🔎</span>
          </div>

          <select v-model="sort" class="select sm:w-56">
            <option value="due_asc">Срок: ближе</option>
            <option value="due_desc">Срок: дальше</option>
            <option value="title">Название</option>
            <option value="max_grade_desc">Макс. балл</option>
            <option value="active_first">Сначала активные</option>
          </select>
        </div>
      </div>

      <!-- Quick filters -->
      <div class="mt-4 flex flex-wrap gap-2">
        <button
          type="button"
          class="chip"
          :class="{ 'chip-active': filter === 'all' }"
          @click="filter = 'all'"
        >
          Все <span class="chip-count">{{ tasks.length }}</span>
        </button>
        <button
          type="button"
          class="chip"
          :class="{ 'chip-active': filter === 'active' }"
          @click="filter = 'active'"
        >
          Активные <span class="chip-count">{{ activeCount }}</span>
        </button>
        <button
          type="button"
          class="chip"
          :class="{ 'chip-active': filter === 'inactive' }"
          @click="filter = 'inactive'"
        >
          Неактивные <span class="chip-count">{{ inactiveCount }}</span>
        </button>
        <button
          type="button"
          class="chip"
          :class="{ 'chip-active': filter === 'soon' }"
          @click="filter = 'soon'"
        >
          Срок скоро <span class="chip-count">{{ soonCount }}</span>
        </button>
        <button
          type="button"
          class="chip"
          :class="{ 'chip-active': filter === 'overdue' }"
          @click="filter = 'overdue'"
        >
          Просрочено <span class="chip-count">{{ overdueCount }}</span>
        </button>
      </div>
    </div>

    <!-- Empty state -->
    <div v-if="filteredSorted.length === 0" class="card-premium empty-state">
      <div class="text-5xl mb-3">📭</div>
      <h3 class="text-lg font-bold" style="color: var(--text)">Заданий не найдено</h3>
      <p class="text-sm mt-2" style="color: var(--text-muted)">
        Попробуйте изменить фильтр или строку поиска.
      </p>
      <div class="mt-5 flex flex-wrap gap-2 justify-center">
        <button class="btn btn-ghost" @click="resetControls">Сбросить фильтры</button>
      </div>
    </div>

    <!-- Grid -->
    <div v-else class="grid md:grid-cols-2 gap-4">
      <div
        v-for="task in filteredSorted"
        :key="task.id"
        class="task-tile card-premium card-floating"
        :class="{ 'task-tile-overdue': isOverdue(task.due_date) && task.is_active }"
      >
        <!-- Top row -->
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <h3 class="text-lg font-bold truncate" style="color: var(--text)">
              {{ task.title }}
            </h3>

            <p class="text-sm mt-1 line-clamp-2" style="color: var(--text-muted)">
              {{ task.description || '—' }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex gap-2 flex-shrink-0">
            <button
              class="icon-btn"
              title="Редактировать"
              @click="$emit('edit', task)"
            >
              ✎
            </button>
            <button
              class="icon-btn danger"
              title="Удалить"
              @click="$emit('delete', task.id)"
            >
              🗑
            </button>
          </div>
        </div>

        <!-- Badges row -->
        <div class="mt-4 flex flex-wrap gap-2">
          <span v-if="task.is_active" class="badge badge-success">✓ Активно</span>
          <span v-else class="badge badge-warning">⏸ Неактивно</span>

          <span class="badge badge-primary">Макс: {{ task.max_grade }}</span>

          <span
            class="badge"
            :style="deadlineBadgeStyle(task.due_date, task.is_active)"
          >
            📅 {{ formatDate(task.due_date) }}
          </span>

          <span v-if="task.is_active && isSoon(task.due_date)" class="badge badge-warning">
            ⏳ Срок скоро
          </span>

          <span v-if="task.is_active && isOverdue(task.due_date)" class="badge badge-danger">
            ⚠️ Просрочено
          </span>
        </div>

        <!-- Bottom info -->
        <div class="mt-5 pt-4 flex items-center justify-between gap-3"
             style="border-top: 1px solid var(--border);">
          <div class="text-xs" style="color: var(--text-muted)">
            {{ task.is_active ? 'Доступно для сдачи' : 'Скрыто от студентов' }}
          </div>

          <div class="flex items-center gap-2">
            <div class="mini-dot" :class="task.is_active ? 'dot-on' : 'dot-off'"></div>
            <div class="text-xs font-semibold" :style="{ color: task.is_active ? 'var(--accent)' : 'var(--text-muted)' }">
              {{ task.is_active ? 'Online' : 'Paused' }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Hint -->
    <div class="text-xs text-center mt-2" style="color: var(--text-muted)">
      💡 Совет: держите “Срок скоро” пустым — так студенты меньше откладывают.
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  tasks: {
    type: Array,
    default: () => []
  }
})

defineEmits(['edit', 'delete'])

const query = ref('')
const sort = ref('due_asc')
const filter = ref('all')

const normalize = (s) => (s || '').toString().toLowerCase().trim()

const isOverdue = (dateStr) => {
  if (!dateStr) return false
  const d = new Date(dateStr)
  d.setHours(23, 59, 59, 999)
  return d.getTime() < Date.now()
}

const isSoon = (dateStr) => {
  if (!dateStr) return false
  const d = new Date(dateStr)
  d.setHours(23, 59, 59, 999)
  const diff = d.getTime() - Date.now()
  const days = diff / (1000 * 60 * 60 * 24)
  return days >= 0 && days <= 3
}

const formatDate = (date) => {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('ru-RU', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

const deadlineBadgeStyle = (dateStr, isActive) => {
  if (!isActive) {
    return { backgroundColor: 'rgba(100,116,139,0.10)', color: 'var(--text-muted)' }
  }
  if (isOverdue(dateStr)) {
    return { backgroundColor: 'rgba(239,68,68,0.12)', color: 'var(--danger)' }
  }
  if (isSoon(dateStr)) {
    return { backgroundColor: 'rgba(245,158,11,0.12)', color: 'var(--warning)' }
  }
  return { backgroundColor: 'rgba(34,197,94,0.10)', color: 'var(--accent-dark)' }
}

const filtered = computed(() => {
  let list = props.tasks || []

  // text filter
  const q = normalize(query.value)
  if (q) {
    list = list.filter(t => {
      const hay = `${normalize(t.title)} ${normalize(t.description)}`
      return hay.includes(q)
    })
  }

  // status filter
  switch (filter.value) {
    case 'active':
      list = list.filter(t => !!t.is_active)
      break
    case 'inactive':
      list = list.filter(t => !t.is_active)
      break
    case 'soon':
      list = list.filter(t => !!t.is_active && isSoon(t.due_date))
      break
    case 'overdue':
      list = list.filter(t => !!t.is_active && isOverdue(t.due_date))
      break
    case 'all':
    default:
      break
  }

  return list
})

const filteredSorted = computed(() => {
  const list = [...filtered.value]

  const byDue = (a, b) => {
    const ad = a.due_date ? new Date(a.due_date).getTime() : Number.POSITIVE_INFINITY
    const bd = b.due_date ? new Date(b.due_date).getTime() : Number.POSITIVE_INFINITY
    return ad - bd
  }

  switch (sort.value) {
    case 'due_desc':
      list.sort((a, b) => byDue(b, a))
      break
    case 'title':
      list.sort((a, b) => normalize(a.title).localeCompare(normalize(b.title)))
      break
    case 'max_grade_desc':
      list.sort((a, b) => (Number(b.max_grade) || 0) - (Number(a.max_grade) || 0))
      break
    case 'active_first':
      list.sort((a, b) => Number(!!b.is_active) - Number(!!a.is_active) || byDue(a, b))
      break
    case 'due_asc':
    default:
      list.sort(byDue)
  }

  return list
})

const activeCount = computed(() => (props.tasks || []).filter(t => !!t.is_active).length)
const inactiveCount = computed(() => (props.tasks || []).filter(t => !t.is_active).length)
const soonCount = computed(() => (props.tasks || []).filter(t => !!t.is_active && isSoon(t.due_date)).length)
const overdueCount = computed(() => (props.tasks || []).filter(t => !!t.is_active && isOverdue(t.due_date)).length)

const resetControls = () => {
  query.value = ''
  sort.value = 'due_asc'
  filter.value = 'all'
}
</script>

<style scoped>
.tasks-head {
  padding: 18px;
}

.search-ico {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  opacity: 0.7;
}

.chip {
  border: 1px solid var(--border);
  background: rgba(255, 255, 255, 0.7);
  color: var(--text);
  padding: 8px 12px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all .15s ease;
}
.chip:hover {
  transform: translateY(-1px);
  border-color: var(--accent);
}
.chip-active {
  border-color: var(--accent);
  background: rgba(34, 197, 94, 0.10);
  color: var(--accent-dark);
}
.chip-count {
  background: rgba(100,116,139,0.12);
  color: var(--text-muted);
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 12px;
}

.empty-state {
  text-align: center;
  padding: 44px 20px;
}

.task-tile {
  padding: 18px;
  transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
}
.task-tile:hover {
  transform: translateY(-2px);
  box-shadow: 0 14px 40px rgba(0,0,0,0.08);
  border-color: rgba(34,197,94,0.35);
}

.task-tile-overdue {
  border-color: rgba(239,68,68,0.35);
}

.icon-btn {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: rgba(255,255,255,0.8);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all .15s ease;
}
.icon-btn:hover {
  transform: translateY(-1px);
  border-color: var(--accent);
}
.icon-btn.danger:hover {
  border-color: rgba(239,68,68,0.55);
  background: rgba(239,68,68,0.08);
}

.mini-dot {
  width: 8px;
  height: 8px;
  border-radius: 999px;
}
.dot-on {
  background: var(--accent);
  box-shadow: 0 0 0 4px rgba(34,197,94,0.15);
}
.dot-off {
  background: rgba(100,116,139,0.6);
  box-shadow: 0 0 0 4px rgba(100,116,139,0.12);
}

/* clamp helper */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
