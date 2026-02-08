<template>
  <div class="landing-shell">
    <section class="landing-hero container">
      <div class="hero-grid">
        <div class="hero-copy animate-slide-in-down">
          <div class="badge badge-accent">Teacher Studio · единый портал обучения</div>
          <h1 class="hero-title">
            Современный учебный кабинет для преподавателя и студента —
            с понятным прогрессом и быстрыми проверками.
          </h1>
          <p class="hero-lede">
            Планируйте задания, управляйте группами, проверяйте работы в одном потоке и
            держите диалог со студентами без перегрузки.
          </p>
          <div class="hero-actions">
            <router-link to="/register/teacher" class="btn btn-accent btn-lg hover:scale-105">
              Я преподаватель
            </router-link>
            <router-link to="/register/student" class="btn btn-ghost btn-lg hover:scale-105">
              Я студент
            </router-link>
            <a href="#features" class="btn btn-ghost btn-lg hover:scale-105">
              Посмотреть возможности
            </a>
          </div>
          <div class="flex flex-wrap gap-2 mt-6">
            <span class="chip">Панель преподавателя</span>
            <span class="chip">Быстрые проверки</span>
            <span class="chip">Авто-аналитика</span>
            <span class="chip">Чаты по заданиям</span>
          </div>
        </div>

        <div class="hero-side animate-slide-in-up">
          <div id="signin" class="card-premium soft-panel hero-login">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Вход</div>
                <div class="text-lg font-extrabold" style="color: var(--text)">Вернуться к работе</div>
              </div>
              <span class="badge badge-primary">Secure</span>
            </div>

            <form class="space-y-3 mt-4" @submit.prevent="handleLogin">
              <div>
                <label class="form-label">Email</label>
                <input
                  v-model="loginForm.email"
                  type="email"
                  class="input"
                  placeholder="name@school.edu"
                  autocomplete="email"
                  required
                />
              </div>
              <div>
                <label class="form-label">Пароль</label>
                <input
                  v-model="loginForm.password"
                  type="password"
                  class="input"
                  placeholder="Введите пароль"
                  autocomplete="current-password"
                  required
                />
              </div>

              <div v-if="loginError" class="form-error">{{ loginError }}</div>

              <button
                type="submit"
                class="btn btn-success w-full justify-center"
                :disabled="loginLoading"
              >
                {{ loginLoading ? 'Входим...' : 'Войти' }}
              </button>
            </form>

            <div class="text-xs text-text-muted mt-3">
              Нет аккаунта? <router-link to="/register/teacher" class="link-accent">Создать</router-link>
            </div>
          </div>

          <div class="hero-mini-grid">
            <div class="hero-mini-card animate-fade-in">
              <div class="text-xs text-text-muted">Оценено сегодня</div>
              <div class="text-2xl font-extrabold" style="color: var(--text)">18</div>
              <div class="text-xs text-text-muted">быстрых проверок</div>
            </div>
            <div class="hero-mini-card animate-fade-in" style="animation-delay: 0.1s">
              <div class="text-xs text-text-muted">Средняя оценка</div>
              <div class="text-2xl font-extrabold text-gradient">4.7</div>
              <div class="text-xs text-text-muted">по курсам</div>
            </div>
            <div class="hero-mini-card animate-fade-in" style="animation-delay: 0.2s">
              <div class="text-xs text-text-muted">Вопросы в чатах</div>
              <div class="text-2xl font-extrabold" style="color: var(--text)">6</div>
              <div class="text-xs text-text-muted">нуждаются в ответе</div>
            </div>
            <div class="hero-mini-card animate-fade-in" style="animation-delay: 0.3s">
              <div class="text-xs text-text-muted">Ближайшие дедлайны</div>
              <div class="text-2xl font-extrabold" style="color: var(--warning)">3</div>
              <div class="text-xs text-text-muted">за 48 часов</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="features" class="container py-10">
      <div class="card-premium soft-panel card-floating feature-switch animate-slide-in-up">
        <div class="section-header">
          <div>
            <h2 class="section-title">Сценарии работы</h2>
            <p class="section-desc">Переключайтесь между ролями и смотрите, как меняется опыт.</p>
          </div>
          <div class="switcher-tabs">
            <button
              v-for="option in lensOptions"
              :key="option.key"
              class="chip"
              :class="{ active: activeLens === option.key }"
              @click="activeLens = option.key"
            >
              {{ option.label }}
            </button>
          </div>
        </div>

        <div class="switcher-panel">
          <div>
            <h3 class="text-xl font-extrabold" style="color: var(--text)">{{ activeLensData.title }}</h3>
            <p class="text-sm text-text-muted mt-2">{{ activeLensData.description }}</p>

            <div class="feature-items">
              <div v-for="item in activeLensData.items" :key="item" class="feature-item">
                <span class="pulse-dot"></span>
                <span>{{ item }}</span>
              </div>
            </div>

            <div class="hero-actions">
              <router-link to="/register/teacher" class="btn btn-accent btn-sm">Начать</router-link>
              <a href="#flow" class="btn btn-ghost btn-sm">Посмотреть процесс</a>
            </div>
          </div>

          <div class="grid gap-3">
            <div v-for="stat in activeLensData.stats" :key="stat.label" class="stat-box">
              <div class="stat-box-label">{{ stat.label }}</div>
              <div class="stat-box-value">{{ stat.value }}</div>
            </div>
            <div class="stat-box" style="border-style: dashed">
              <div class="stat-box-label">Фокус недели</div>
              <div class="stat-box-value" style="font-size: 1.1rem">{{ activeLensData.focus }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="flow" class="container py-10">
      <div class="card-premium soft-panel card-floating animate-slide-in-up">
        <div class="section-header">
          <div>
            <h2 class="section-title">Как устроен процесс</h2>
            <p class="section-desc">Четкий ритм: назначили — приняли — проверили — дали обратную связь.</p>
          </div>
          <router-link to="/register/teacher" class="btn btn-success btn-sm">Начать сегодня</router-link>
        </div>

        <div class="flow-grid mt-6">
          <div class="card-premium soft-panel">
            <div class="badge badge-accent">01</div>
            <h3 class="font-extrabold mt-3" style="color: var(--text)">Создайте задание</h3>
            <p class="text-sm text-text-muted mt-2">Название, дедлайн, критерии — всё на одном экране без лишних форм.</p>
          </div>
          <div class="card-premium soft-panel">
            <div class="badge badge-accent">02</div>
            <h3 class="font-extrabold mt-3" style="color: var(--text)">Получайте сдачи</h3>
            <p class="text-sm text-text-muted mt-2">Система показывает, кто сдал и кто требует внимания прямо на дашборде.</p>
          </div>
          <div class="card-premium soft-panel">
            <div class="badge badge-accent">03</div>
            <h3 class="font-extrabold mt-3" style="color: var(--text)">Проверяйте быстро</h3>
            <p class="text-sm text-text-muted mt-2">Оценки, комментарии и история изменений сохраняются в одном потоке.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="container py-10">
      <div class="panel-grid animate-slide-in-up">
        <div class="card-premium soft-panel">
          <div class="text-2xl">🎯</div>
          <h3 class="font-extrabold mt-3" style="color: var(--text)">Дисциплина без хаоса</h3>
          <p class="text-sm text-text-muted mt-2">
            Распределение по группам, дедлайны и напоминания помогают удерживать учебный ритм.
          </p>
        </div>
        <div class="card-premium soft-panel">
          <div class="text-2xl">📈</div>
          <h3 class="font-extrabold mt-3" style="color: var(--text)">Понятная аналитика</h3>
          <p class="text-sm text-text-muted mt-2">
            Динамика оценок, активности и сдач в удобном виде для быстрой диагностики.
          </p>
        </div>
        <div class="card-premium soft-panel">
          <div class="text-2xl">💬</div>
          <h3 class="font-extrabold mt-3" style="color: var(--text)">Коммуникация</h3>
          <p class="text-sm text-text-muted mt-2">
            Все обсуждения — рядом с заданиями: преподаватель видит контекст, студент — фокус.
          </p>
        </div>
      </div>
    </section>

    <section id="cta" class="container py-10">
      <div class="card-premium soft-panel card-floating animate-scale-in">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div>
            <h2 class="section-title">Готовы перейти на новый уровень учебного процесса?</h2>
            <p class="section-desc">Заполните регистрацию и откройте персональный кабинет преподавателя.</p>
          </div>
          <div class="flex gap-3 flex-wrap">
            <router-link to="/register/teacher" class="btn btn-accent hover:scale-105">Для преподавателя</router-link>
            <router-link to="/register/student" class="btn btn-ghost hover:scale-105">Для студента</router-link>
            <a href="#signin" class="btn btn-ghost hover:scale-105">Войти</a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { usersAPI } from '../services/api'

const router = useRouter()

const loginForm = ref({
  email: '',
  password: '',
})
const loginLoading = ref(false)
const loginError = ref('')

const lensOptions = [
  {
    key: 'teacher',
    label: 'Преподаватель',
    title: 'Управляйте курсами без перегрузки',
    description: 'Все задачи преподавателя собраны в едином потоке: от постановки задач до быстрой проверки.',
    items: [
      'Дедлайны, группировка и массовые оценки',
      'Единое пространство для переписки со студентами',
      'Авто-агрегация статистики по задачам',
    ],
    stats: [
      { label: 'Активные группы', value: '6' },
      { label: 'Заданий на проверке', value: '14' },
    ],
    focus: 'Быстрая проверка по чек-листу',
  },
  {
    key: 'student',
    label: 'Студент',
    title: 'Прозрачный прогресс и понятные дедлайны',
    description: 'Студент видит статус сдачи, комментарии и задачи без хаотичных чатов.',
    items: [
      'Понятный статус выполнения по каждому заданию',
      'Комментарии и рекомендации от преподавателя',
      'Планирование нагрузки на неделю',
    ],
    stats: [
      { label: 'Текущих заданий', value: '5' },
      { label: 'Комментариев от преподавателя', value: '3' },
    ],
    focus: 'Приоритеты и обратная связь',
  },
]

const activeLens = ref(lensOptions[0].key)
const activeLensData = computed(() => lensOptions.find((option) => option.key === activeLens.value) || lensOptions[0])

const handleLogin = async () => {
  loginLoading.value = true
  loginError.value = ''
  try {
    const response = await usersAPI.login(loginForm.value.email, loginForm.value.password)
    const token = response.data?.token
    const user = response.data?.user
    if (token) {
      localStorage.setItem('authToken', token)
    }
    if (user) {
      localStorage.setItem('user', JSON.stringify(user))
    }
    if (user?.role === 'student') {
      await router.push({ name: 'student-dashboard' })
    } else {
      await router.push({ name: 'dashboard' })
    }
  } catch (err) {
    loginError.value = err.response?.data?.message || 'Не удалось войти. Проверьте данные.'
  } finally {
    loginLoading.value = false
  }
}
</script>
