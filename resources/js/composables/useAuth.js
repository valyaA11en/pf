import { ref, computed } from 'vue'
import { usersAPI } from '../services/api'

// Global state
const user = ref(null)
const isAuthenticated = ref(!!localStorage.getItem('authToken'))
const isTeacher = ref(false)
const loading = ref(false)
const error = ref(null)
const validationErrors = ref({})

export function useAuth() {
  const setSession = ({ token, user: nextUser }) => {
    if (token) {
      localStorage.setItem('authToken', token)
      isAuthenticated.value = true
    }
    if (nextUser) {
      user.value = nextUser
      localStorage.setItem('user', JSON.stringify(nextUser))
      isTeacher.value = nextUser?.role === 'teacher'
    }
  }

  const clearSession = () => {
    localStorage.removeItem('authToken')
    localStorage.removeItem('user')
    user.value = null
    isAuthenticated.value = false
    isTeacher.value = false
  }

  const syncAuthFromStorage = () => {
    const token = localStorage.getItem('authToken')
    const storedUser = localStorage.getItem('user')

    if (token) {
      isAuthenticated.value = true
      if (storedUser) {
        try {
          const parsed = JSON.parse(storedUser)
          user.value = parsed
          isTeacher.value = parsed?.role === 'teacher'
        } catch (e) {
          localStorage.removeItem('user')
        }
      }
      return
    }

    if (storedUser) {
      localStorage.removeItem('user')
    }
    user.value = null
    isAuthenticated.value = false
    isTeacher.value = false
  }

  // Initialize from localStorage
  const initializeAuth = async () => {
    syncAuthFromStorage()
    if (localStorage.getItem('authToken')) {
      try {
        const response = await usersAPI.getCurrentUser()
        const payload = response.data?.data ?? response.data?.user ?? response.data
        setSession({ user: payload })
      } catch (err) {
        clearSession()
      }
    }
  }

  const login = async (email, password) => {
    loading.value = true
    error.value = null
    validationErrors.value = {}
    try {
      const response = await usersAPI.login(email, password)
      const payload = response.data?.data ?? response.data
      setSession({ token: payload?.token, user: payload?.user ?? payload?.data?.user ?? null })
      return payload
    } catch (err) {
      validationErrors.value = err.response?.data?.errors || {}
      error.value = err.response?.data?.message || 'Login failed'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const register = async (data) => {
    loading.value = true
    error.value = null
    validationErrors.value = {}
    try {
      const response = await usersAPI.register(data)
      const payload = response.data?.data ?? response.data
      setSession({ token: payload?.token, user: payload?.user ?? payload?.data?.user ?? null })
      return payload
    } catch (err) {
      validationErrors.value = err.response?.data?.errors || {}
      error.value = err.response?.data?.message || 'Registration failed'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const registerTeacher = async (data) => {
    loading.value = true
    error.value = null
    validationErrors.value = {}
    try {
      const response = await usersAPI.registerTeacher(data)
      const payload = response.data?.data ?? response.data
      setSession({ token: payload?.token, user: payload?.user ?? payload?.data?.user ?? null })
      return payload
    } catch (err) {
      validationErrors.value = err.response?.data?.errors || {}
      error.value = err.response?.data?.message || 'Registration failed'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    try {
      await usersAPI.logout()
    } catch (err) {
      console.error('Logout error:', err)
    } finally {
      clearSession()
    }
  }

  const updateProfile = async (data) => {
    loading.value = true
    error.value = null
    try {
      const response = await usersAPI.updateProfile(data)
      const payload = response.data?.user ?? response.data?.data ?? response.data
      if (payload) {
        user.value = payload
        localStorage.setItem('user', JSON.stringify(payload))
      }
      return payload
    } catch (err) {
      error.value = err.response?.data?.message || 'Update failed'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  return {
    user: computed(() => user.value),
    isAuthenticated: computed(() => isAuthenticated.value),
    isTeacher: computed(() => isTeacher.value),
    loading: computed(() => loading.value),
    error: computed(() => error.value),
    validationErrors: computed(() => validationErrors.value),
    syncAuthFromStorage,
    initializeAuth,
    login,
    register,
    registerTeacher,
    logout,
    updateProfile,
  }
}
