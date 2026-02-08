<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div>
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Profile</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Мой профиль</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">Управляйте данными, темой и персональными настройками.</p>
            <div v-if="user" class="flex flex-wrap gap-2 mt-4">
              <span class="chip">{{ user.role === 'teacher' ? 'Педагог' : 'Студент' }}</span>
              <span class="chip">{{ user.email }}</span>
            </div>
          </div>
          <router-link :to="backRoute" class="btn btn-ghost hover:scale-105">{{ backLabel }}</router-link>
        </div>
      </section>

            <div v-if="user" class="space-y-6">
        <div class="flex flex-wrap gap-2">
          <button class="chip" :class="{ active: activeTab === 'profile' }" @click="activeTab = 'profile'">Профиль</button>
          <button class="chip" :class="{ active: activeTab === 'preferences' }" @click="activeTab = 'preferences'">Внешний вид</button>
          <button class="chip" :class="{ active: activeTab === 'security' }" @click="activeTab = 'security'">Безопасность</button>
        </div>

        <div v-show="activeTab === 'profile'" class="grid lg:grid-cols-3 gap-6">
          <div class="lg:col-span-2 space-y-6">
            <div class="card-premium soft-panel card-lg card-floating">
              <div class="flex flex-col md:flex-row items-start gap-6 mb-6">
                <div
                  class="w-24 h-24 rounded-lg flex items-center justify-center text-3xl font-bold text-white"
                  style="background: var(--gradient-primary);"
                >
                  {{ getInitials(user.name) }}
                </div>
                <div>
                  <h2 class="text-3xl font-bold" style="color: var(--text)">{{ user.name }}</h2>
                  <p class="mt-2" style="color: var(--text-muted)">
                    {{ user.role === 'teacher' ? 'Педагог' : 'Студент' }}
                  </p>
                  <p class="text-sm mt-1" style="color: var(--text-lighter)">{{ user.email }}</p>
                </div>
                <div class="md:ml-auto flex flex-wrap gap-2">
                  <button @click="saveChanges" class="btn btn-accent" :disabled="saving || !hasChanges">
                    {{ saving ? 'Сохраняем...' : 'Сохранить' }}
                  </button>
                  <button @click="resetProfileForm" class="btn btn-ghost" :disabled="saving">Отменить</button>
                </div>
              </div>

              <div class="grid md:grid-cols-2 gap-6 pt-6" style="border-top: 1px solid var(--border);">
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--text)">Имя</label>
                  <input v-model="form.name" type="text" class="input" />
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--text)">Email</label>
                  <input
                    v-model="form.email"
                    type="email"
                    disabled
                    class="input"
                    :style="{ backgroundColor: 'var(--surface-2)' }"
                  />
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium mb-2" style="color: var(--text)">Биография</label>
                  <textarea
                    v-model="form.bio"
                    rows="4"
                    class="input"
                    placeholder="Расскажите о себе..."
                  ></textarea>
                </div>
              </div>

              <div class="mt-6">
                <div class="flex items-center justify-between text-xs text-text-muted mb-2">
                  <span>Заполненность профиля</span>
                  <span>{{ profileCompletion }}%</span>
                </div>
                <div class="progress progress-lg">
                  <div class="progress-bar" :style="{ width: profileCompletion + '%' }"></div>
                </div>
              </div>

              <div class="mt-6 text-xs" style="color: var(--text-muted)">
                Подсказка: изменения синхронизируются с сервером и сохраняются в вашем аккаунте.
              </div>
            </div>

            <div class="card-premium soft-panel card-floating">
              <h3 class="section-title mb-4">Состояние аккаунта</h3>
              <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div class="p-3 rounded-lg" style="border: 1px solid var(--border); background: var(--surface-2);">
                  <div class="text-xs text-text-muted">Последняя синхронизация</div>
                  <div class="font-semibold text-text mt-1">{{ lastSyncText }}</div>
                </div>
                <div class="p-3 rounded-lg" style="border: 1px solid var(--border); background: var(--surface-2);">
                  <div class="text-xs text-text-muted">Текущая тема</div>
                  <div class="font-semibold text-text mt-1">{{ uiSummary.theme }}</div>
                </div>
                <div class="p-3 rounded-lg" style="border: 1px solid var(--border); background: var(--surface-2);">
                  <div class="text-xs text-text-muted">Интерфейс</div>
                  <div class="font-semibold text-text mt-1">{{ uiSummary.compact }}</div>
                </div>
                <div class="p-3 rounded-lg" style="border: 1px solid var(--border); background: var(--surface-2);">
                  <div class="text-xs text-text-muted">Анимации</div>
                  <div class="font-semibold text-text mt-1">{{ uiSummary.motion }}</div>
                </div>
              </div>
            </div>
          </div>

          <aside class="space-y-6">
            <div class="card-premium soft-panel card-floating">
              <h3 class="font-bold text-text mb-4">Сводка</h3>
              <div v-if="statsLoading" class="text-sm text-text-muted">Загружаем статистику...</div>
              <div v-else class="grid grid-cols-2 gap-3">
                <div v-for="card in statsCards" :key="card.label" class="stat-box">
                  <div class="stat-box-label">{{ card.label }}</div>
                  <div class="stat-box-value">{{ card.value }}</div>
                </div>
              </div>
            </div>

            <div class="card-premium soft-panel card-floating">
              <h3 class="font-bold text-text mb-4">Профиль готов</h3>
              <div class="flex items-center gap-4">
                <div class="profile-ring" :style="{ background: `conic-gradient(var(--accent) ${profileCompletion}%, rgba(148, 163, 184, 0.18) ${profileCompletion}% 100%)` }">
                  <div class="profile-ring-inner">
                    <div class="text-lg font-bold">{{ profileCompletion }}%</div>
                    <div class="text-[10px] text-text-muted">заполнено</div>
                  </div>
                </div>
                <div class="text-xs text-text-muted">
                  Добавьте пару деталей, чтобы профиль выглядел профессионально и вызывал доверие у студентов.
                </div>
              </div>
            </div>
          </aside>
        </div>

        <div v-show="activeTab === 'preferences'" class="space-y-6">
          <div class="card-premium soft-panel card-lg card-floating animate-slide-in-up">
            <h3 class="section-title mb-6">🎨 Тема и внешний вид</h3>

            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium mb-4" style="color: var(--text)">Выберите тему</label>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <button
                    v-for="themeOption in themes"
                    :key="themeOption.id"
                    @click="selectTheme(themeOption.id)"
                    class="p-4 rounded-lg border-2 transition hover:scale-[1.02] text-left"
                    :style="{
                      borderColor: currentTheme === themeOption.id ? 'var(--accent)' : 'var(--border)',
                      backgroundColor: themeOption.bgColor,
                      color: themeOption.textColor
                    }"
                  >
                    <div class="font-semibold text-sm mb-2">{{ themeOption.name }}</div>
                    <div class="text-xs opacity-75">{{ themeOption.description }}</div>
                    <div v-if="currentTheme === themeOption.id" class="mt-2 text-lg">✓</div>
                  </button>
                </div>
              </div>

              <div style="border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <p class="text-sm font-medium mb-3" style="color: var(--text)">Предпросмотр</p>

                <div class="grid grid-cols-2 gap-3">
                  <div class="p-3 rounded" :style="{ background: 'var(--surface-2)', color: 'var(--text)', border: '1px solid var(--border)' }">
                    <p class="text-sm">Основной текст</p>
                  </div>
                  <div class="p-3 rounded" :style="{ background: 'var(--accent)', color: 'white' }">
                    <p class="text-sm">Акцентный цвет</p>
                  </div>

                  <button class="btn btn-success text-xs">Кнопка</button>

                  <div class="p-3 rounded" :style="{ border: '1px solid var(--border)', background: 'var(--surface-2)' }">
                    <p class="text-xs text-center" style="color: var(--text-muted)">Граница</p>
                  </div>
                </div>
              </div>

              <div style="border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <p class="text-sm font-medium mb-3" style="color: var(--text)">⚙️ Дополнительные параметры</p>

                <div class="space-y-3">
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input v-model="settings.compactMode" type="checkbox" class="w-4 h-4 accent" />
                    <span class="text-sm" style="color: var(--text)">Компактный режим</span>
                  </label>

                  <label class="flex items-center gap-3 cursor-pointer">
                    <input v-model="settings.reducedMotion" type="checkbox" class="w-4 h-4 accent" />
                    <span class="text-sm" style="color: var(--text)">Меньше анимаций</span>
                  </label>

                  <label class="flex items-center gap-3 cursor-pointer">
                    <input v-model="settings.notifications" type="checkbox" class="w-4 h-4 accent" />
                    <span class="text-sm" style="color: var(--text)">Уведомления</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="mt-6 flex gap-3 pt-6" style="border-top: 1px solid var(--border);">
              <button @click="saveThemeSettings" class="btn btn-success">
                💾 Сохранить настройки
              </button>
              <button @click="resetTheme" class="btn btn-ghost">
                ↩ По умолчанию
              </button>
            </div>
          </div>

          <div class="card-premium soft-panel card-floating">
            <h3 class="font-bold text-text mb-3">Текущие настройки</h3>
            <div class="flex flex-wrap gap-2 text-xs text-text-muted">
              <span class="chip">Тема: {{ uiSummary.theme }}</span>
              <span class="chip">Интерфейс: {{ uiSummary.compact }}</span>
              <span class="chip">Анимации: {{ uiSummary.motion }}</span>
              <span class="chip">Уведомления: {{ uiSummary.notifications }}</span>
            </div>
          </div>
        </div>

        <div v-show="activeTab === 'security'" class="grid lg:grid-cols-3 gap-6">
          <div class="card-premium soft-panel card-lg card-floating lg:col-span-2">
            <h3 class="section-title mb-6">Безопасность</h3>

            <div class="space-y-8">
              <div>
                <h4 class="font-semibold text-text mb-3">Смена пароля</h4>
                <div class="grid md:grid-cols-2 gap-4">
                  <div class="md:col-span-2">
                    <label class="form-label">Текущий пароль</label>
                    <input v-model="passwordForm.current_password" type="password" class="input w-full" />
                  </div>
                  <div>
                    <label class="form-label">Новый пароль</label>
                    <input v-model="passwordForm.password" type="password" class="input w-full" />
                  </div>
                  <div>
                    <label class="form-label">Подтверждение</label>
                    <input v-model="passwordForm.password_confirmation" type="password" class="input w-full" />
                  </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                  <button class="btn btn-accent" :disabled="passwordLoading" @click="handleChangePassword">
                    {{ passwordLoading ? 'Сохраняем...' : 'Обновить пароль' }}
                  </button>
                  <button class="btn btn-ghost" :disabled="passwordLoading" @click="resetPasswordForm">
                    Сбросить
                  </button>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-text mb-3">Активные сессии</h4>
                <div v-if="sessionsLoading" class="text-sm text-text-muted">Загружаем сессии...</div>
                <div v-else-if="sessions.length === 0" class="text-sm text-text-muted">Сессии не найдены.</div>
                <div v-else class="space-y-2">
                  <div
                    v-for="session in sessions"
                    :key="session.id"
                    class="flex items-center justify-between gap-3 p-3 rounded-lg"
                    style="border: 1px solid var(--border); background: var(--surface-2);"
                  >
                    <div>
                      <div class="text-sm font-semibold text-text">
                        {{ session.name || 'Сессия' }}
                        <span v-if="session.current" class="chip ml-2">Текущая</span>
                      </div>
                      <div class="text-xs text-text-muted">
                        Использовано: {{ session.last_used_at || '—' }}
                      </div>
                      <div class="text-xs text-text-muted">
                        Создано: {{ session.created_at || '—' }}
                      </div>
                    </div>
                    <button
                      class="btn btn-ghost btn-sm"
                      :disabled="session.current || sessionsLoading"
                      @click="revokeSession(session.id)"
                    >
                      Завершить
                    </button>
                  </div>
                </div>

                <button
                  class="btn btn-ghost btn-sm mt-3"
                  :disabled="sessionsLoading || sessions.length <= 1"
                  @click="revokeOtherSessions"
                >
                  Завершить остальные сессии
                </button>
              </div>

              <div>
                <h4 class="font-semibold text-text mb-3">Удаление аккаунта</h4>
                <p class="text-xs text-text-muted mb-3">
                  Это действие необратимо. Для подтверждения введите DELETE и текущий пароль.
                </p>
                <div class="grid md:grid-cols-2 gap-4">
                  <div>
                    <label class="form-label">Подтверждение</label>
                    <input v-model="deleteForm.confirm" class="input w-full" placeholder="DELETE" />
                  </div>
                  <div>
                    <label class="form-label">Пароль</label>
                    <input v-model="deleteForm.password" type="password" class="input w-full" />
                  </div>
                </div>
                <div class="mt-4">
                  <button
                    class="btn btn-danger"
                    :disabled="deleteLoading || !canDeleteAccount"
                    @click="handleDeleteAccount"
                  >
                    {{ deleteLoading ? 'Удаляем...' : 'Удалить аккаунт' }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <aside class="card-premium soft-panel card-floating">
            <h3 class="font-bold text-text mb-4">Сессии и доступ</h3>
            <div class="space-y-3 text-sm">
              <div class="flex items-center justify-between">
                <span class="text-text-muted">Последняя синхронизация</span>
                <span class="font-semibold text-text">{{ lastSyncText }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-text-muted">Уведомления</span>
                <span class="font-semibold text-text">{{ uiSummary.notifications }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-text-muted">Роль</span>
                <span class="font-semibold text-text">{{ user.role === 'teacher' ? 'Педагог' : 'Студент' }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-text-muted">Сессий</span>
                <span class="font-semibold text-text">{{ sessions.length }}</span>
              </div>
            </div>
          </aside>
        </div>
      </div><div v-else class="text-center py-12">
        <p style="color: var(--text-muted)">Загрузка профиля...</p>
      </div>
    </div>
  </div>

  <div v-if="toast.visible" class="fixed top-6 right-6 z-50 animate-fade-in">
    <div :class="['card-premium soft-panel card-floating px-4 py-3 border', toastMeta.classes]">
      <div class="text-sm font-semibold">{{ toastMeta.title }}</div>
      <div class="text-xs text-text-muted mt-1">{{ toast.message }}</div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue'
import { useRouter } from 'vue-router'
import { analyticsAPI, gradesAPI, groupsAPI, tasksAPI, usersAPI } from '../services/api'
import { setTheme, getSavedTheme, applyTheme } from '../utils/themeManager'

const router = useRouter()

const user = ref(null)
const form = ref({ name: '', email: '', bio: '' })
const saving = ref(false)
const toast = ref({ visible: false, message: '', type: 'info' })
let toastTimer = null
const passwordForm = ref({ current_password: '', password: '', password_confirmation: '' })
const passwordLoading = ref(false)
const sessions = ref([])
const sessionsLoading = ref(false)
const deleteForm = ref({ confirm: '', password: '' })
const deleteLoading = ref(false)

const activeTab = ref('profile')
const currentTheme = ref('light')
const statsLoading = ref(false)
const stats = ref({
  students: 0,
  tasks: 0,
  completion: 0,
  avgGrade: 0,
  submissions: 0,
  reviewed: 0,
})

const themes = [
  {
    id: 'light',
    name: 'Светлая',
    description: 'Чисто и контрастно',
    bgColor: '#ffffff',
    textColor: '#0f172a'
  },
  {
    id: 'dark',
    name: 'Тёмная',
    description: 'Комфортно вечером',
    bgColor: '#0b1220',
    textColor: '#ffffff'
  },
  {
    id: 'academic',
    name: 'Академическая',
    description: 'Сдержанный профессиональный стиль',
    bgColor: '#f5f5f7',
    textColor: '#111827'
  }
]

const settings = ref({
  compactMode: false,
  reducedMotion: false,
  notifications: true
})

const SETTINGS_KEY = 'settings'

const getInitials = (name) => {
  return (name || '')
    .split(' ')
    .filter(Boolean)
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

const backRoute = computed(() => (user.value?.role === 'student' ? '/student' : '/dashboard'))
const backLabel = computed(() => (user.value?.role === 'student' ? '← Мои задания' : '← Dashboard'))

const showToast = (message, type = 'info') => {
  toast.value = { visible: true, message, type }
  if (toastTimer) clearTimeout(toastTimer)
  toastTimer = setTimeout(() => {
    toast.value.visible = false
  }, 3200)
}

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

const hasChanges = computed(() => {
  if (!user.value) return false
  return form.value.name !== user.value.name || form.value.bio !== (user.value.bio || '')
})

const canDeleteAccount = computed(() => {
  return deleteForm.value.confirm === 'DELETE' && deleteForm.value.password.length >= 6
})

const statsCards = computed(() => {
  if (user.value?.role === 'teacher') {
    return [
      { label: 'Студентов', value: stats.value.students },
      { label: 'Заданий', value: stats.value.tasks },
      { label: 'Проверено', value: `${stats.value.completion}%` },
      { label: 'Средняя', value: stats.value.avgGrade ? Number(stats.value.avgGrade).toFixed(1) : '—' },
    ]
  }

  return [
    { label: 'Сдач', value: stats.value.submissions },
    { label: 'Оценено', value: stats.value.reviewed },
    { label: 'Прогресс', value: `${stats.value.completion}%` },
    { label: 'Средняя', value: stats.value.avgGrade ? Number(stats.value.avgGrade).toFixed(1) : '—' },
  ]
})

const profileCompletion = computed(() => {
  if (!user.value) return 0
  const items = [
    user.value?.name,
    user.value?.email,
    user.value?.bio,
    currentTheme.value,
  ]
  const filled = items.filter(Boolean).length
  return Math.round((filled / items.length) * 100)
})

const lastSyncText = computed(() => {
  const stamp = user.value?.updated_at || user.value?.created_at
  if (!stamp) return '—'
  const date = new Date(stamp)
  if (Number.isNaN(date.getTime())) return '—'
  return date.toLocaleString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })
})

const uiSummary = computed(() => {
  const theme = themes.find((t) => t.id === currentTheme.value)?.name || currentTheme.value
  return {
    theme,
    compact: settings.value.compactMode ? 'Компактный' : 'Стандартный',
    motion: settings.value.reducedMotion ? 'Минимум анимаций' : 'Полные анимации',
    notifications: settings.value.notifications ? 'Включены' : 'Выключены',
  }
})

const saveChanges = async () => {
  if (!user.value || saving.value) return
  if (!hasChanges.value) return
  saving.value = true
  try {
    const payload = {
      name: form.value.name,
      bio: form.value.bio || null,
    }
    const response = await usersAPI.updateProfile(payload)
    const updatedUser = response.data?.user || { ...user.value, ...payload }
    user.value = updatedUser
    localStorage.setItem('user', JSON.stringify(updatedUser))
    showToast('Профиль успешно обновлен', 'success')
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось обновить профиль', 'error')
  } finally {
    saving.value = false
  }
}

const resetProfileForm = () => {
  if (!user.value) return
  form.value = { name: user.value.name, email: user.value.email, bio: user.value.bio || '' }
}

const resetPasswordForm = () => {
  passwordForm.value = { current_password: '', password: '', password_confirmation: '' }
}

const handleChangePassword = async () => {
  if (passwordLoading.value) return
  if (!passwordForm.value.current_password || !passwordForm.value.password || !passwordForm.value.password_confirmation) {
    showToast('Заполните все поля пароля', 'error')
    return
  }
  passwordLoading.value = true
  try {
    await usersAPI.changePassword(passwordForm.value)
    showToast('Пароль обновлен', 'success')
    resetPasswordForm()
    await loadSessions()
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось обновить пароль', 'error')
  } finally {
    passwordLoading.value = false
  }
}

const loadSessions = async () => {
  sessionsLoading.value = true
  try {
    const response = await usersAPI.getSessions()
    sessions.value = response.data.data || []
  } catch (err) {
    sessions.value = []
  } finally {
    sessionsLoading.value = false
  }
}

const revokeSession = async (tokenId) => {
  try {
    await usersAPI.revokeSession(tokenId)
    showToast('Сессия завершена', 'success')
    await loadSessions()
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось завершить сессию', 'error')
  }
}

const revokeOtherSessions = async () => {
  try {
    await usersAPI.revokeOtherSessions()
    showToast('Остальные сессии завершены', 'success')
    await loadSessions()
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось завершить сессии', 'error')
  }
}

const handleDeleteAccount = async () => {
  if (!canDeleteAccount.value || deleteLoading.value) return
  deleteLoading.value = true
  try {
    await usersAPI.deleteAccount({ password: deleteForm.value.password })
    localStorage.removeItem('authToken')
    localStorage.removeItem('user')
    showToast('Аккаунт удален', 'success')
    router.push({ name: 'home' })
  } catch (err) {
    showToast(err.response?.data?.message || 'Не удалось удалить аккаунт', 'error')
  } finally {
    deleteLoading.value = false
  }
}

const loadStats = async () => {
  if (!user.value) return
  statsLoading.value = true
  try {
    if (user.value.role === 'teacher') {
      const [analyticsRes, groupsRes, tasksRes] = await Promise.allSettled([
        analyticsAPI.getDashboardStats(),
        groupsAPI.getAll(),
        tasksAPI.getByTeacher(user.value.id),
      ])

      const analytics = analyticsRes.status === 'fulfilled' ? (analyticsRes.value.data.data || {}) : {}
      const groups = groupsRes.status === 'fulfilled' ? (groupsRes.value.data.data || []) : []
      const tasks = tasksRes.status === 'fulfilled' ? (tasksRes.value.data.data || []) : []
      const students = groups.reduce((sum, g) => sum + (g.students?.length || g.students_count || 0), 0)
      const submitted = Number(analytics.submitted || 0)
      const reviewed = Number(analytics.reviewed || 0)
      const completion = submitted ? Math.round((reviewed / submitted) * 100) : 0

      stats.value = {
        students,
        tasks: tasks.length || Number(analytics.total || 0),
        completion,
        avgGrade: Number(analytics.avg_grade || 0),
        submissions: submitted,
        reviewed,
      }
      return
    }

    const overviewRes = await gradesAPI.getOverview()
    const overview = overviewRes.data.data || {}
    const submissions = overview.submissions || []
    const graded = submissions.filter((s) => s.grade).length
    const avg = graded
      ? submissions.reduce((sum, s) => sum + (s.grade?.grade || 0), 0) / graded
      : 0
    const completion = submissions.length ? Math.round((graded / submissions.length) * 100) : 0

    stats.value = {
      students: 0,
      tasks: 0,
      completion,
      avgGrade: Number(avg.toFixed(1)),
      submissions: submissions.length,
      reviewed: graded,
    }
  } catch (err) {
    // ignore stats failures
  } finally {
    statsLoading.value = false
  }
}

const selectTheme = (themeId) => {
  currentTheme.value = setTheme(themeId) // saves + applies
}

const applyUiSettings = () => {
  const root = document.documentElement
  root.setAttribute('data-compact', settings.value.compactMode ? 'true' : 'false')
  root.setAttribute('data-reduced-motion', settings.value.reducedMotion ? 'true' : 'false')
}

const saveThemeSettings = () => {
  try {
    localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings.value))
  } catch (e) {}

  applyUiSettings()
  showToast('Настройки сохранены', 'success')
}

const resetTheme = () => {
  currentTheme.value = 'light'
  settings.value = { compactMode: false, reducedMotion: false, notifications: true }

  // apply theme via manager
  setTheme('light')

  // reset UI settings
  applyUiSettings()

  try {
    localStorage.removeItem('theme')
    localStorage.removeItem(SETTINGS_KEY)
  } catch (e) {}

  showToast('Настройки сброшены', 'info')
}

onMounted(() => {
  const userStr = localStorage.getItem('user')
  if (!userStr) {
    router.push({ name: 'home' })
    return
  }

  const localUser = JSON.parse(userStr)
  user.value = localUser
  form.value = {
    name: localUser.name,
    email: localUser.email,
    bio: localUser.bio || ''
  }
  loadStats()
  if (activeTab.value === 'security') {
    loadSessions()
  }

  usersAPI.getCurrentUser()
    .then((response) => {
      const freshUser = response.data || response.data?.data || response.data?.user
      if (freshUser) {
        user.value = freshUser
        localStorage.setItem('user', JSON.stringify(freshUser))
        form.value = {
          name: freshUser.name,
          email: freshUser.email,
          bio: freshUser.bio || ''
        }
        loadStats()
      }
    })
    .catch(() => {})

  // Theme
  const savedTheme = getSavedTheme()
  currentTheme.value = savedTheme
  applyTheme(savedTheme)

  // Settings
  const savedSettings = localStorage.getItem(SETTINGS_KEY)
  if (savedSettings) {
    try {
      settings.value = JSON.parse(savedSettings)
    } catch (e) {}
  }
  applyUiSettings()
})

// If user toggles checkboxes, apply instantly (UX)
watch(settings, applyUiSettings, { deep: true })

watch(activeTab, (tab) => {
  if (tab === 'security') {
    loadSessions()
  }
})
</script>

<style scoped>
.profile-ring {
  width: 88px;
  height: 88px;
  border-radius: 999px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 8px;
}

.profile-ring-inner {
  width: 100%;
  height: 100%;
  border-radius: 999px;
  background: var(--surface);
  border: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
}
</style>



