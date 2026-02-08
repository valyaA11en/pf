// resources/js/app.js

import './bootstrap'
import '../css/app.css'

import { createApp } from 'vue'
import router from './router'

// theme init (global)
import { initTheme } from './utils/themeManager'
import { useAuth } from './composables/useAuth'

// ---- Init theme before mount so there is no "flash" of wrong theme
initTheme()

// ---- Apply UI settings (compact/reduced motion) from localStorage
const applyUiSettings = () => {
  const root = document.documentElement
  let settings = null
  try {
    settings = JSON.parse(localStorage.getItem('settings') || 'null')
  } catch (e) {
    settings = null
  }
  const compact = settings?.compactMode ? 'true' : 'false'
  const reduced = settings?.reducedMotion ? 'true' : 'false'
  root.setAttribute('data-compact', compact)
  root.setAttribute('data-reduced-motion', reduced)
}
applyUiSettings()

// ---- Sync auth state from storage on startup
const { syncAuthFromStorage, initializeAuth } = useAuth()
syncAuthFromStorage()
initializeAuth().catch(() => {})

// ---- Root app
import App from './App.vue'

createApp(App)
  .use(router)
  .mount('#app')
