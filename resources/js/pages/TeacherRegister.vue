<template>
  <div class="container container-lg py-10">
    <div class="register-shell">
      <div class="register-card animate-slide-in-down">
        <div class="card-premium soft-panel">
          <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Регистрация</div>
          <h1 class="text-3xl font-extrabold text-gradient mt-2">Профиль преподавателя</h1>
          <p class="text-sm text-text-muted mt-3">
            Создайте учетную запись, чтобы получить доступ к заданиям, оценкам, группам и аналитике.
          </p>

          <div class="section-divider"></div>

          <div class="space-y-3">
            <div class="flex items-center gap-3">
              <span class="badge badge-accent">01</span>
              <div>
                <div class="font-bold" style="color: var(--text)">Единый кабинет</div>
                <div class="text-xs text-text-muted">Доступ ко всем ключевым инструментам преподавателя.</div>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="badge badge-accent">02</span>
              <div>
                <div class="font-bold" style="color: var(--text)">Быстрые проверки</div>
                <div class="text-xs text-text-muted">Массовые оценки и комментарии за несколько кликов.</div>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="badge badge-accent">03</span>
              <div>
                <div class="font-bold" style="color: var(--text)">Аналитика курса</div>
                <div class="text-xs text-text-muted">Понимание прогресса по группам и заданиям.</div>
              </div>
            </div>
          </div>

          <div class="section-divider"></div>

          <div class="flex flex-wrap gap-2">
            <span class="chip">Без скрытых платежей</span>
            <span class="chip">Поддержка 24/7</span>
            <span class="chip">Демо режим</span>
          </div>
        </div>
      </div>

      <div class="register-card animate-slide-in-up">
        <div class="card-premium soft-panel">
          <div class="flex items-center justify-between mb-4">
            <div>
              <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Шаг 1 из 1</div>
              <h2 class="text-xl font-extrabold" style="color: var(--text)">Заполните данные</h2>
            </div>
            <span class="badge badge-primary">Teacher</span>
          </div>

          <form class="space-y-4" @submit.prevent="handleRegister">
            <div>
              <label class="form-label">Имя и фамилия</label>
              <input
                v-model="form.name"
                type="text"
                class="input"
                placeholder="Например, Анна Иванова"
                autocomplete="name"
                @input="clearFieldError('name')"
                required
              />
              <div v-if="fieldErrors.name" class="form-error">{{ fieldErrors.name }}</div>
            </div>

            <div>
              <label class="form-label">Email</label>
              <input
                v-model="form.email"
                type="email"
                class="input"
                placeholder="teacher@school.edu"
                autocomplete="email"
                @input="clearFieldError('email')"
                required
              />
              <div v-if="fieldErrors.email" class="form-error">{{ fieldErrors.email }}</div>
            </div>

            <div>
              <label class="form-label">Пароль</label>
              <div class="flex gap-2">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  class="input flex-1"
                  placeholder="Минимум 8 символов"
                  autocomplete="new-password"
                  @input="clearFieldError('password')"
                  required
                />
                <button
                  type="button"
                  class="btn btn-ghost btn-sm"
                  @click="showPassword = !showPassword"
                >
                  {{ showPassword ? 'Скрыть' : 'Показать' }}
                </button>
              </div>
              <div class="password-meter mt-3">
                <div
                  class="password-meter-bar"
                  :style="{ width: passwordPercent + '%', background: passwordColor }"
                ></div>
              </div>
              <div class="text-xs text-text-muted mt-2">Надежность: {{ passwordLabel }}</div>
              <div v-if="fieldErrors.password" class="form-error">{{ fieldErrors.password }}</div>
            </div>

            <div>
              <label class="form-label">Подтверждение пароля</label>
              <div class="flex gap-2">
                <input
                  v-model="form.password_confirmation"
                  :type="showConfirm ? 'text' : 'password'"
                  class="input flex-1"
                  placeholder="Повторите пароль"
                  autocomplete="new-password"
                  @input="clearFieldError('password_confirmation')"
                  required
                />
                <button
                  type="button"
                  class="btn btn-ghost btn-sm"
                  @click="showConfirm = !showConfirm"
                >
                  {{ showConfirm ? 'Скрыть' : 'Показать' }}
                </button>
              </div>
              <div v-if="fieldErrors.password_confirmation" class="form-error">{{ fieldErrors.password_confirmation }}</div>
            </div>

            <div v-if="formError" class="form-error">{{ formError }}</div>

            <button
              type="submit"
              class="btn btn-accent w-full justify-center"
              :disabled="isSubmitting"
            >
              {{ isSubmitting ? 'Создаем аккаунт...' : 'Создать аккаунт' }}
            </button>
          </form>

          <div class="text-xs text-text-muted mt-4">
            Уже есть аккаунт? <router-link :to="{ path: '/', hash: '#signin' }" class="link-accent">Войти</router-link>
            <span class="mx-2">·</span>
            <router-link to="/register/student" class="link-accent">Я студент</router-link>
          </div>
        </div>

        <div class="card-premium soft-panel animate-fade-in">
          <div class="text-sm font-bold" style="color: var(--text)">Что дальше?</div>
          <p class="text-xs text-text-muted mt-2">
            После регистрации мы перенаправим вас в личный кабинет преподавателя. Вы сможете создать
            первое задание и добавить группу студентов.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { usersAPI } from '../services/api'

const router = useRouter()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const fieldErrors = ref({})
const formError = ref('')
const isSubmitting = ref(false)
const showPassword = ref(false)
const showConfirm = ref(false)

const passwordScore = computed(() => {
  const pwd = form.value.password || ''
  let score = 0
  if (pwd.length >= 8) score += 1
  if (/[A-ZА-Я]/.test(pwd)) score += 1
  if (/[0-9]/.test(pwd)) score += 1
  if (/[^A-Za-zА-Яа-я0-9]/.test(pwd)) score += 1
  return score
})

const passwordPercent = computed(() => (passwordScore.value / 4) * 100)
const passwordLabel = computed(() => {
  if (passwordScore.value <= 1) return 'слабый'
  if (passwordScore.value === 2) return 'средний'
  if (passwordScore.value === 3) return 'хороший'
  return 'отличный'
})

const passwordColor = computed(() => {
  if (passwordScore.value <= 1) return 'rgba(239, 68, 68, 0.85)'
  if (passwordScore.value === 2) return 'rgba(245, 158, 11, 0.9)'
  if (passwordScore.value === 3) return 'rgba(59, 130, 246, 0.85)'
  return 'rgba(22, 163, 74, 0.9)'
})

const clearFieldError = (field) => {
  if (fieldErrors.value[field]) {
    fieldErrors.value = { ...fieldErrors.value, [field]: '' }
  }
}

const handleRegister = async () => {
  isSubmitting.value = true
  formError.value = ''
  fieldErrors.value = {}
  try {
    const payload = {
      ...form.value,
      role: 'teacher',
    }
    const response = await usersAPI.registerTeacher(payload)
    const token = response.data?.token
    const user = response.data?.user
    if (token) {
      localStorage.setItem('authToken', token)
    }
    if (user) {
      localStorage.setItem('user', JSON.stringify(user))
    }
    await router.push({ name: 'dashboard' })
  } catch (err) {
    const data = err.response?.data
    formError.value = data?.message || 'Не удалось завершить регистрацию. Проверьте данные.'
    if (data?.errors) {
      const normalized = Object.entries(data.errors).reduce((acc, [key, value]) => {
        acc[key] = Array.isArray(value) ? value[0] : String(value)
        return acc
      }, {})
      fieldErrors.value = normalized
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>
