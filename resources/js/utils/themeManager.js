// resources/js/utils/themeManager.js

const THEME_KEY = 'theme'

/**
 * Доступные темы
 * - light: стандартная светлая
 * - dark: тёмная
 * - academic: "академическая"
 */
export const THEMES = ['light', 'dark', 'academic']

export function getSavedTheme() {
  try {
    const saved = localStorage.getItem(THEME_KEY)
    if (THEMES.includes(saved)) return saved
  } catch (e) {}
  return 'light'
}

/**
 * Применяет тему на уровне <html>
 * 1) выставляет data-theme
 * 2) небольшой fallback переменных, чтобы тема работала уже сейчас
 *    (потом мы перенесём всё в global css и эти setProperty можно будет убрать)
 */
export function applyTheme(themeId) {
  const theme = THEMES.includes(themeId) ? themeId : 'light'
  const root = document.documentElement

  root.setAttribute('data-theme', theme)

  // Fallback: базовые переменные (чтобы сразу было видно эффект).
  // Следующим шагом перенесём всё в CSS (data-theme селекторы),
  // и этот блок можно будет удалить.
  switch (theme) {
    case 'dark':
      root.style.setProperty('--light', '#0b1220')
      root.style.setProperty('--text', '#ffffff')
      root.style.setProperty('--text-muted', '#b6c0d1')
      root.style.setProperty('--text-lighter', '#8ea0bf')
      root.style.setProperty('--border', 'rgba(255,255,255,0.12)')
      root.style.setProperty('--accent', '#7c3aed')
      root.style.setProperty('--accent-light', '#a78bfa')
      break

    case 'academic':
      root.style.setProperty('--light', '#f5f5f7')
      root.style.setProperty('--text', '#111827')
      root.style.setProperty('--text-muted', '#4b5563')
      root.style.setProperty('--text-lighter', '#6b7280')
      root.style.setProperty('--border', 'rgba(15,23,42,0.10)')
      root.style.setProperty('--accent', '#2563eb')
      root.style.setProperty('--accent-light', '#60a5fa')
      break

    case 'light':
    default:
      root.style.setProperty('--light', '#ffffff')
      root.style.setProperty('--text', '#0f172a')
      root.style.setProperty('--text-muted', '#475569')
      root.style.setProperty('--text-lighter', '#64748b')
      root.style.setProperty('--border', 'rgba(15,23,42,0.10)')
      root.style.setProperty('--accent', '#3b82f6')
      root.style.setProperty('--accent-light', '#93c5fd')
      break
  }

  return theme
}

/**
 * Сохраняет тему и применяет
 */
export function setTheme(themeId) {
  const theme = THEMES.includes(themeId) ? themeId : 'light'
  try {
    localStorage.setItem(THEME_KEY, theme)
  } catch (e) {}
  applyTheme(theme)
  return theme
}

/**
 * Инициализация темы при старте приложения
 */
export function initTheme() {
  const saved = getSavedTheme()
  applyTheme(saved)
  return saved
}
