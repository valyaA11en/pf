<template>
  <div class="auth-wrap">
    <div class="auth-card card-premium animate-scale-in">
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="mx-auto w-14 h-14 rounded-2xl flex items-center justify-center font-black text-white shadow-lg"
             style="background: linear-gradient(135deg, var(--accent), var(--accent-light));">
          TS
        </div>

        <h2 class="section-title mt-4">
          {{ isLogin ? 'Вход в Teacher Studio' : 'Регистрация' }}
        </h2>

        <p class="text-sm mt-2" style="color: var(--text-muted)">
          {{ isLogin
            ? 'Продолжайте работу с заданиями, группами и оценками.'
            : 'Создайте аккаунт, чтобы управлять учебным процессом.' }}
        </p>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Role (Register only) -->
        <div v-if="!isLogin" class="space-y-2">
          <div class="flex items-center justify-between">
            <label class="text-sm font-medium" style="color: var(--text)">Выберите роль</label>
            <span v-if="errors.role" class="text-xs" style="color: var(--danger)">{{ errors.role[0] }}</span>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <button
              type="button"
              @click="form.role = 'teacher'"
              class="role-card"
              :class="{ 'role-card-active': form.role === 'teacher' }"
            >
              <div class="text-2xl">👩‍🏫</div>
              <div class="mt-2 font-semibold">Педагог</div>
              <div class="text-xs mt-1" style="color: var(--text-muted)">
                Создавать задания, проверять и общаться
              </div>
            </button>

            <button
              type="button"
              @click="form.role = 'student'"
              class="role-card"
              :class="{ 'role-card-active': form.role === 'student' }"
            >
              <div class="text-2xl">🎓</div>
              <div class="mt-2 font-semibold">Студент</div>
              <div class="text-xs mt-1" style="color: var(--text-muted)">
                Сдавать работы и получать обратную связь
              </div>
            </button>
          </div>

          <div v-if="!form.role" class="text-xs" style="color: var(--text-muted)">
            Советуем выбрать роль сразу — так интерфейс будет “под вас”.
          </div>
        </div>

        <!-- Name (Register only) -->
        <div v-if="!isLogin" class="space-y-1">
          <label class="text-sm font-medium" style="color: var(--text)">Имя</label>
          <input
            v-model.trim="form.name"
            type="text"
            placeholder="Например: Иван Петров"
            class="input"
            :class="{ 'input-error': !!errors.name }"
            autocomplete="name"
            required
          />
          <div v-if="errors.name" class="text-xs" style="color: var(--danger)">{{ errors.name[0] }}</div>
        </div>

        <!-- Email -->
        <div class="space-y-1">
          <label class="text-sm font-medium" style="color: var(--text)">Email</label>
          <input
            v-model.trim="form.email"
            type="email"
            placeholder="name@example.com"
            class="input"
            :class="{ 'input-error': !!errors.email }"
            autocomplete="email"
            required
          />
          <div v-if="errors.email" class="text-xs" style="color: var(--danger)">{{ errors.email[0] }}</div>
        </div>

        <!-- Password -->
        <div class="space-y-1">
          <label class="text-sm font-medium" style="color: var(--text)">Пароль</label>
          <div class="relative">
            <input
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Минимум 6 символов"
              class="input pr-12"
              :class="{ 'input-error': !!errors.password }"
              autocomplete="current-password"
              required
            />
            <button
              type="button"
              class="pass-toggle"
              @click="showPassword = !showPassword"
              :title="showPassword ? 'Скрыть пароль' : 'Показать пароль'"
            >
              {{ showPassword ? '🙈' : '👁️' }}
            </button>
          </div>
          <div v-if="errors.password" class="text-xs" style="color: var(--danger)">{{ errors.password[0] }}</div>
        </div>

        <!-- Password confirmation (Register only) -->
        <div v-if="!isLogin" class="space-y-1">
          <label class="text-sm font-medium" style="color: var(--text)">Подтверждение пароля</label>
          <input
            v-model="form.password_confirmation"
            :type="showPassword ? 'text' : 'password'"
            placeholder="Повторите пароль"
            class="input"
            autocomplete="new-password"
            required
          />
          <div v-if="passwordMismatch" class="text-xs" style="color: var(--danger)">
            Пароли не совпадают
          </div>
        </div>

        <!-- Global Error -->
        <div
          v-if="errorMessage"
          class="p-3 rounded-lg text-sm"
          style="background-color: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); color: var(--danger);"
        >
          {{ errorMessage }}
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="btn btn-success w-full hover:scale-105"
          :disabled="loading || (!isLogin && !canRegister)"
        >
          <span v-if="loading">⏳ Загрузка...</span>
          <span v-else>{{ isLogin ? 'Войти' : 'Создать аккаунт' }}</span>
        </button>

        <!-- Helper -->
        <div class="text-xs text-center mt-2" style="color: var(--text-muted)">
          {{ isLogin ? 'Нет аккаунта?' : 'Уже есть аккаунт?' }}
          <button type="button" class="link" @click="toggleMode">
            {{ isLogin ? 'Зарегистрироваться' : 'Войти' }}
          </button>
        </div>

        <div class="text-xs text-center" style="color: var(--text-muted)">
          Нажимая кнопку, вы соглашаетесь соблюдать правила платформы.
        </div>
      </form>

      <!-- Footer hint -->
      <div class="mt-6 pt-5 text-center" style="border-top: 1px solid var(--border);">
        <p class="text-xs" style="color: var(--text-muted)">
          💡 Совет: после входа откройте “⚡ Быстрая проверка” — это самый быстрый способ держать контроль.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const emit = defineEmits(['auth'])
const router = useRouter()
const auth = useAuth()

const isLogin = ref(true)
const loading = ref(false)
const showPassword = ref(false)
const errorMessage = ref('')
const errors = ref({})

const createEmptyForm = () => ({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: ''
})

const form = reactive(createEmptyForm())

const passwordMismatch = computed(() => {
  if (isLogin.value) return false
  if (!form.password_confirmation) return false
  return form.password !== form.password_confirmation
})

const canRegister = computed(() => {
  // Simple client-side UX check; server still validates
  return (
    !!form.role &&
    !!form.name?.trim() &&
    !!form.email?.trim() &&
    !!form.password &&
    !passwordMismatch.value
  )
})

const resetForm = () => {
  Object.assign(form, createEmptyForm())
  errors.value = {}
  errorMessage.value = ''
  showPassword.value = false
}

const toggleMode = () => {
  isLogin.value = !isLogin.value
  resetForm()
}

const handleSubmit = async () => {
  loading.value = true
  errorMessage.value = ''
  errors.value = {}

  // UX: quick client-side check for registration
  if (!isLogin.value && !canRegister.value) {
    loading.value = false
    errorMessage.value = '\u041f\u0440\u043e\u0432\u0435\u0440\u044c\u0442\u0435 \u043f\u043e\u043b\u044f: \u0440\u043e\u043b\u044c, \u0438\u043c\u044f, email \u0438 \u0441\u043e\u0432\u043f\u0430\u0434\u0435\u043d\u0438\u0435 \u043f\u0430\u0440\u043e\u043b\u044f.'
    return
  }

  try {
    const response = isLogin.value
      ? await auth.login(form.email, form.password)
      : await auth.register({ ...form })

    const authUser = auth.user.value || response?.user || response?.data?.user
    if (!authUser) {
      errorMessage.value = '\u041d\u0435 \u0443\u0434\u0430\u043b\u043e\u0441\u044c \u043f\u043e\u043b\u0443\u0447\u0438\u0442\u044c \u043f\u0440\u043e\u0444\u0438\u043b\u044c \u043f\u043e\u043b\u044c\u0437\u043e\u0432\u0430\u0442\u0435\u043b\u044f. \u041f\u043e\u043f\u0440\u043e\u0431\u0443\u0439\u0442\u0435 \u0435\u0449\u0451 \u0440\u0430\u0437.'
      return
    }

    errors.value = {}
    emit('auth', authUser)

    try {
      window.dispatchEvent(new CustomEvent('auth:login', { detail: authUser }))
    } catch (e) {}

    router.push({ name: 'dashboard' })
  } catch (error) {
    errors.value = auth.validationErrors.value || {}
    errorMessage.value = typeof error === 'string'
      ? error
      : (error?.message || '\u041f\u0440\u043e\u0438\u0437\u043e\u0448\u043b\u0430 \u043e\u0448\u0438\u0431\u043a\u0430. \u041f\u043e\u043f\u0440\u043e\u0431\u0443\u0439\u0442\u0435 \u043f\u043e\u0437\u0436\u0435.')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.auth-wrap {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  background:
    radial-gradient(1200px 600px at 10% 10%, rgba(99, 102, 241, 0.16), transparent 55%),
    radial-gradient(1200px 600px at 90% 30%, rgba(244, 114, 182, 0.14), transparent 55%),
    radial-gradient(900px 500px at 60% 100%, rgba(251, 191, 36, 0.10), transparent 60%),
    linear-gradient(135deg, var(--primary), var(--primary-light));
}

.auth-card {
  width: 100%;
  max-width: 440px;
}

.role-card {
  text-align: left;
  border-radius: 14px;
  border: 1px solid var(--border);
  padding: 14px;
  background: var(--light);
  transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
  cursor: pointer;
}
.role-card:hover {
  transform: translateY(-2px);
  border-color: var(--accent);
  box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}
.role-card-active {
  border-color: var(--accent);
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  position: relative;
}
.role-card-active::after {
  content: "✓";
  position: absolute;
  top: 10px;
  right: 10px;
  font-weight: 800;
  color: var(--accent);
}

.input-error {
  border-color: rgba(239, 68, 68, 0.55) !important;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
}

.pass-toggle {
  position: absolute;
  top: 50%;
  right: 10px;
  transform: translateY(-50%);
  font-size: 16px;
  padding: 6px 8px;
  border-radius: 10px;
  background: transparent;
  border: 1px solid var(--border);
  cursor: pointer;
}
.pass-toggle:hover {
  opacity: 0.85;
}

.link {
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  margin-left: 6px;
  font-weight: 700;
  color: var(--accent);
  text-decoration: underline;
}
.link:hover {
  opacity: 0.85;
}
</style>
