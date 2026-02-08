const CACHE_KEY = 'grades_cache_v1'
const CACHE_TTL_MS = 5 * 60 * 1000

export const getGradesCache = () => {
  try {
    const raw = sessionStorage.getItem(CACHE_KEY)
    if (!raw) return null
    const parsed = JSON.parse(raw)
    if (Date.now() - parsed.timestamp > CACHE_TTL_MS) return null
    return parsed
  } catch (err) {
    return null
  }
}

export const setGradesCache = (data) => {
  try {
    sessionStorage.setItem(CACHE_KEY, JSON.stringify({
      timestamp: Date.now(),
      ...data,
    }))
  } catch (err) {
    // ignore
  }
}

export const invalidateGradesCache = () => {
  try {
    sessionStorage.removeItem(CACHE_KEY)
  } catch (err) {
    // ignore
  }
}

export const GRADES_CACHE_KEY = CACHE_KEY
export const GRADES_CACHE_TTL_MS = CACHE_TTL_MS
