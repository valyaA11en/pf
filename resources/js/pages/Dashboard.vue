<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="dash-hero card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0 flex-1">
            <div class="flex items-center gap-4">
              <div class="dash-avatar">{{ initials }}</div>
              <div class="min-w-0">
                <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Teacher Studio</div>
                <h1 class="text-2xl md:text-4xl font-extrabold text-gradient truncate">
                  {{ greeting }}, {{ user?.name || 'преподаватель' }} 👋
                </h1>
                <p class="text-sm mt-2" style="color: var(--text-muted)">
                  Здесь — всё, что нужно на сегодня: проверки, сроки, сообщения и быстрые действия.
                </p>
              </div>
            </div>

            <div class="dash-quick mt-6">
              <router-link to="/quick-review" class="btn btn-success hover:scale-105">⚡ Быстрая проверка</router-link>
              <router-link to="/tasks/create" class="btn btn-accent hover:scale-105">➕ Новое задание</router-link>
              <router-link to="/chat" class="btn btn-ghost hover:scale-105">💬 Сообщения</router-link>
              <router-link to="/groups" class="btn btn-ghost hover:scale-105">👥 Группы</router-link>
            </div>
          </div>

          <div class="dash-summary">
            <div class="sum-card">
              <div class="sum-label">Активных заданий</div>
              <div class="sum-value">{{ activeTasksCount }}</div>
            </div>
            <div class="sum-card">
              <div class="sum-label">Ожидают проверки</div>
              <div class="sum-value" :style="{ color: pendingTotal > 0 ? 'var(--warning)' : 'var(--text)' }">
                {{ pendingTotal }}
              </div>
            </div>
            <div class="sum-card">
              <div class="sum-label">Средняя оценка</div>
              <div class="sum-value">{{ avgGradeText }}</div>
            </div>
          </div>
        </div>
      </section>

      <section class="grid lg:grid-cols-3 gap-6">
        <div class="card-premium soft-panel card-floating lg:col-span-2 animate-slide-in-up">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold" style="color: var(--text)">🔥 Сейчас важно</h2>
            <router-link to="/grades" class="text-sm font-semibold hover:opacity-80" :style="{ color: 'var(--accent)' }">
              Все оценки →
            </router-link>
          </div>

          <div class="grid md:grid-cols-3 gap-4">
            <div class="now-card">
              <div class="now-title">⏳ Проверить работы</div>
              <div class="now-value" :style="{ color: pendingTotal > 0 ? 'var(--warning)' : 'var(--text)' }">
                {{ pendingTotal }}
              </div>
              <div class="now-sub" style="color: var(--text-muted)">ожидают проверки</div>
              <router-link to="/quick-review" class="btn btn-success btn-sm mt-3 justify-center">Открыть</router-link>
            </div>

            <div class="now-card">
              <div class="now-title">📅 Дедлайн скоро</div>
              <div class="now-value" :style="{ color: soonDeadlines.length ? 'var(--warning)' : 'var(--text)' }">
                {{ soonDeadlines.length }}
              </div>
              <div class="now-sub" style="color: var(--text-muted)">заданий ≤ 3 дней</div>
              <button class="btn btn-ghost btn-sm mt-3 justify-center" @click="scrollToTasks">Показать</button>
            </div>

            <div class="now-card">
              <div class="now-title">💬 Диалоги</div>
              <div class="now-value">{{ conversationsCount }}</div>
              <div class="now-sub" style="color: var(--text-muted)">активных</div>
              <router-link to="/chat" class="btn btn-ghost btn-sm mt-3 justify-center">Перейти</router-link>
            </div>
          </div>

          <div v-if="soonDeadlines.length" class="mt-5 dash-alert">
            <div class="font-bold" style="color: var(--warning)">Сроки поджимают</div>
            <div class="text-sm mt-1" style="color: var(--text-muted)">
              {{ soonDeadlines.map(t => t.title).slice(0, 3).join(' • ') }}
              <span v-if="soonDeadlines.length > 3"> • и ещё {{ soonDeadlines.length - 3 }}</span>
            </div>
          </div>
          <div v-if="lateSubmissionsCount" class="mt-4 dash-alert" style="border: 1px solid rgba(239, 68, 68, 0.25); background: rgba(239, 68, 68, 0.08);">
            <div class="font-bold" style="color: var(--danger)">Есть сдачи с опозданием</div>
            <div class="text-sm mt-1" style="color: var(--text-muted)">
              Всего: {{ lateSubmissionsCount }} • Проверьте в «Быстрой проверке».
            </div>
          </div>
        </div>

        <aside class="card-premium soft-panel card-floating animate-slide-in-up">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold" style="color: var(--text)">🧭 Навигация</h2>
          </div>

          <div class="space-y-2">
            <router-link to="/account" class="nav-tile">
              <span>👤 Профиль</span>
              <span class="arrow">→</span>
            </router-link>
            <router-link to="/groups" class="nav-tile">
              <span>👥 Управление группами</span>
              <span class="arrow">→</span>
            </router-link>
            <router-link to="/grades" class="nav-tile">
              <span>⭐ Оценки</span>
              <span class="arrow">→</span>
            </router-link>
            <router-link to="/tasks/create" class="nav-tile">
              <span>➕ Создать задание</span>
              <span class="arrow">→</span>
            </router-link>
          </div>

          <div class="mt-4 p-3 rounded-lg" style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.18)">
            <div class="text-sm font-bold" style="color: var(--accent-dark)">Совет дня</div>
            <div class="text-xs mt-1" style="color: var(--text-muted)">
              Проводите проверку “батчами” по 10–15 минут — так проще держать темп.
            </div>
          </div>
        </aside>
      </section>

      <section ref="tasksSection" class="space-y-4">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-xl font-extrabold" style="color: var(--text)">📚 Мои задания</h2>
            <p class="text-sm" style="color: var(--text-muted)">Управляйте активными заданиями и прогрессом сдач.</p>
          </div>
          <router-link to="/tasks/create" class="btn btn-accent btn-sm hover:scale-105">➕ Добавить</router-link>
        </div>

        <div v-if="loading" class="card-premium soft-panel p-10 text-center">
          <div class="spinner-lg mx-auto mb-4"></div>
          <p style="color: var(--text-muted)">Загружаем задания…</p>
        </div>

        <div v-else-if="error" class="card-premium soft-panel p-10 text-center">
          <div class="text-4xl mb-3">⚠️</div>
          <p style="color: var(--text-muted)">{{ error }}</p>
          <button class="btn btn-ghost mt-4" @click="loadDashboard">Повторить</button>
        </div>

        <div v-else-if="tasks.length === 0" class="card-premium soft-panel p-10 text-center">
          <div class="text-4xl mb-3">📭</div>
          <p style="color: var(--text-muted)">Заданий пока нет. Создайте первое — и начнём!</p>
          <router-link to="/tasks/create" class="btn btn-accent mt-4">Создать</router-link>
        </div>

        <div v-else class="grid md:grid-cols-2 gap-6">
          <TaskCard
            v-for="(task, index) in tasks"
            :key="task.id"
            :task="task"
            class="animate-slide-in-up"
            :style="{ animationDelay: `${index * 0.05}s` }"
            @review="goQuickReview"
            @messages="goChat"
            @open="openTask"
          />
        </div>
      </section>

      <section class="grid md:grid-cols-2 gap-6">
        <div class="card-premium soft-panel card-floating">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold" style="color: var(--text)">👥 Группы</h2>
            <router-link to="/groups" class="text-sm font-semibold hover:opacity-80" :style="{ color: 'var(--accent)' }">
              Все →
            </router-link>
          </div>

          <div class="space-y-3">
            <div v-if="groupLoading" class="text-sm" style="color: var(--text-muted)">Загружаем группы…</div>
            <div v-else-if="groups.length === 0" class="text-sm" style="color: var(--text-muted)">Групп пока нет.</div>
            <div v-else v-for="g in groups" :key="g.id" class="group-row">
              <div class="min-w-0">
                <div class="font-bold truncate" style="color: var(--text)">{{ g.name }}</div>
                <div class="text-xs truncate" style="color: var(--text-muted)">{{ g.subject || 'Без предмета' }} • Кабинет {{ g.room || '—' }}</div>
              </div>
              <div class="group-pill">{{ g.students_count }} 👩‍🎓</div>
            </div>

            <router-link to="/groups" class="btn btn-ghost w-full justify-center">Управлять группами</router-link>
          </div>
        </div>

        <div class="card-premium soft-panel card-floating">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold" style="color: var(--text)">📈 Аналитика</h2>
            <router-link to="/grades" class="text-sm font-semibold hover:opacity-80" :style="{ color: 'var(--accent)' }">
              Подробнее →
            </router-link>
          </div>

          <div class="grid grid-cols-3 gap-3">
            <div class="kpi">
              <div class="kpi-label">Оценено</div>
              <div class="kpi-value">{{ analytics.reviewed }}</div>
            </div>
            <div class="kpi">
              <div class="kpi-label">Сдач</div>
              <div class="kpi-value">{{ analytics.submitted }}</div>
            </div>
            <div class="kpi">
              <div class="kpi-label">Средняя</div>
              <div class="kpi-value">{{ avgGradeKpi }}</div>
            </div>
          </div>

          <div class="mt-4 text-sm" style="color: var(--text-muted)">
            Подсказка: в “Оценках” можно фильтровать по заданию и сортировать результаты.
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import TaskCard from '../components/TaskCard.vue'
import { analyticsAPI, groupsAPI, messagesAPI, tasksAPI } from '../services/api'
const router = useRouter()

const openTask = (task) => {
  router.push({ name: 'task-details', params: { id: task.id } })
}

const user = ref(null)
const tasksSection = ref(null)
const tasks = ref([])
const loading = ref(false)
const error = ref(null)
const analytics = ref({ total: 0, submitted: 0, reviewed: 0, avg_grade: 0 })

const groups = ref([])
const groupLoading = ref(false)
const conversationsCount = ref(0)

const initials = computed(() => {
  const n = user.value?.name || ''
  if (!n.trim()) return 'TS'
  return n
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map(s => s[0].toUpperCase())
    .join('')
})

const greeting = computed(() => {
  const h = new Date().getHours()
  if (h < 6) return 'Доброй ночи'
  if (h < 12) return 'Доброе утро'
  if (h < 18) return 'Добрый день'
  return 'Добрый вечер'
})

const activeTasksCount = computed(() => tasks.value.filter(t => t.is_active).length)

const pendingTotal = computed(() => {
  return tasks.value.reduce((sum, t) => {
    const total = Number(t.total ?? 0)
    const reviewed = Number(t.reviewed ?? 0)
    return sum + Math.max(0, total - reviewed)
  }, 0)
})

const avgGradeText = computed(() => {
  const graded = tasks.value.filter(t => typeof t.avgGrade === 'number')
  if (!graded.length) return '—'
  const avg = graded.reduce((s, t) => s + t.avgGrade, 0) / graded.length
  return avg.toFixed(1)
})

const soonDeadlines = computed(() => {
  const now = Date.now()
  const threeDays = 3 * 24 * 60 * 60 * 1000

  return tasks.value.filter(t => {
    if (!t.is_active) return false
    const d = new Date(t.deadline || t.due_date)
    if (Number.isNaN(d.getTime())) return false
    const end = new Date(d)
    end.setHours(23, 59, 59, 999)
    const diff = end.getTime() - now
    return diff >= 0 && diff <= threeDays
  })
})

const lateSubmissionsCount = computed(() => {
  return tasks.value.reduce((sum, t) => sum + (t.lateCount || 0), 0)
})

const loadGroups = async () => {
  groupLoading.value = true
  try {
    const response = await groupsAPI.getAll()
    const data = response.data.data || []
    groups.value = data.map((group) => ({
      ...group,
      students_count: group.students?.length || 0,
    }))
  } catch (err) {
    groups.value = []
  } finally {
    groupLoading.value = false
  }
}

const loadConversations = async () => {
  try {
    const response = await messagesAPI.getConversations()
    conversationsCount.value = (response.data.data || []).length
  } catch (err) {
    conversationsCount.value = 0
  }
}

const avgGradeKpi = computed(() => {
  const value = analytics.value?.avg_grade ?? 0
  if (!value) return '—'
  return Number(value).toFixed(1)
})

const scrollToTasks = () => {
  tasksSection.value?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}

// действия с TaskCard
const goQuickReview = (task) => {
  // сейчас у тебя quick-review без параметров — просто открываем страницу
  router.push({ name: 'quick-review' })
}

const goChat = (task) => {
  router.push({ name: 'chat' })
}

const normalizeTask = (task) => {
  const submissions = task.submissions || []
  const submitted = submissions.filter((s) => s.is_submitted).length
  const reviewed = submissions.filter((s) => s.grade).length
  const avgGrade = reviewed
    ? submissions.reduce((sum, s) => sum + (s.grade?.grade || 0), 0) / reviewed
    : null
  const lateCount = submissions.filter((s) => {
    if (s.is_late !== undefined && s.is_late !== null) return s.is_late
    if (!s.submitted_at || !task.due_date) return false
    return new Date(s.submitted_at).getTime() > new Date(task.due_date).getTime()
  }).length

  return {
    ...task,
    deadline: task.due_date,
    total: submissions.length,
    submitted,
    reviewed,
    avgGrade: avgGrade ? Number(avgGrade.toFixed(1)) : null,
    lateCount,
    priority: task.priority || guessPriority(task.due_date),
  }
}

const guessPriority = (dueDate) => {
  if (!dueDate) return 'Средний'
  const diff = new Date(dueDate).getTime() - Date.now()
  const days = diff / (1000 * 60 * 60 * 24)
  if (days <= 2) return 'Высокий'
  if (days <= 6) return 'Средний'
  return 'Низкий'
}

const loadDashboard = async () => {
  loading.value = true
  error.value = null
  try {
    if (user.value?.role === 'teacher') {
      const response = await tasksAPI.getByTeacher(user.value.id)
      tasks.value = (response.data.data || []).map(normalizeTask)
    } else {
      const response = await tasksAPI.getAll()
      tasks.value = (response.data.data || []).map(normalizeTask)
    }

    const analyticsResponse = await analyticsAPI.getDashboardStats()
    analytics.value = analyticsResponse.data.data || { total: 0, submitted: 0, reviewed: 0, avg_grade: 0 }
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить задания'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  const userStr = localStorage.getItem('user')
  user.value = userStr ? JSON.parse(userStr) : null
  loadDashboard()
  loadGroups()
  loadConversations()
})
</script>

<style scoped>
.dash-hero {
  border-radius: 24px;
  overflow: hidden;
  position: relative;
  border: 1px solid rgba(14, 165, 164, 0.18);
  background: linear-gradient(135deg, rgba(34, 211, 238, 0.12), rgba(37, 99, 235, 0.08));
  box-shadow: var(--shadow-md);
}
.dash-hero::after {
  content: "";
  position: absolute;
  width: 280px;
  height: 280px;
  border-radius: 999px;
  background: radial-gradient(circle, rgba(34, 211, 238, 0.28), transparent 65%);
  top: -140px;
  right: -120px;
  pointer-events: none;
}
.dash-avatar {
  width: 52px;
  height: 52px;
  border-radius: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 900;
  color: white;
  background: var(--gradient-primary);
  box-shadow: var(--shadow-sm);
  flex-shrink: 0;
}
.dash-quick {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.dash-summary {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
  min-width: 320px;
  width: 100%;
  max-width: 460px;
}
.sum-card {
  border: 1px solid var(--border);
  background: rgba(255,255,255,0.92);
  border-radius: 18px;
  padding: 12px;
  box-shadow: var(--shadow-sm);
}
.sum-label {
  font-size: 11px;
  color: var(--text-muted);
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.sum-value {
  margin-top: 6px;
  font-size: 22px;
  font-weight: 900;
  color: var(--text);
}

.now-card {
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 14px;
  background: rgba(255,255,255,0.9);
  box-shadow: var(--shadow-sm);
}
.now-title {
  font-weight: 900;
  color: var(--text);
  font-size: 13px;
}
.now-value {
  margin-top: 8px;
  font-size: 28px;
  font-weight: 900;
}
.now-sub {
  margin-top: 2px;
  font-size: 12px;
}

.dash-alert {
  border-radius: 18px;
  padding: 12px;
  border: 1px solid rgba(245,158,11,0.25);
  background: rgba(245,158,11,0.08);
}

.nav-tile {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 12px;
  border-radius: 16px;
  border: 1px solid var(--border);
  background: rgba(255,255,255,0.9);
  font-weight: 800;
  color: var(--text);
  transition: transform .15s ease, box-shadow .15s ease;
}
.nav-tile:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
.arrow {
  opacity: 0.5;
}

.group-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 12px;
  border: 1px solid var(--border);
  border-radius: 18px;
  background: rgba(255,255,255,0.9);
  box-shadow: var(--shadow-sm);
}
.group-pill {
  font-size: 12px;
  font-weight: 900;
  padding: 6px 10px;
  border-radius: 999px;
  border: 1px solid rgba(14, 165, 164, 0.22);
  background: rgba(14, 165, 164, 0.12);
  color: var(--accent);
  flex-shrink: 0;
}

.kpi {
  border: 1px solid var(--border);
  background: rgba(14, 165, 164, 0.08);
  border-radius: 18px;
  padding: 12px;
}
.kpi-label {
  font-size: 11px;
  color: var(--text-muted);
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.kpi-value {
  margin-top: 6px;
  font-size: 20px;
  font-weight: 900;
  color: var(--text);
}
</style>
