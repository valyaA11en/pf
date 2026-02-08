import axios from 'axios'
import { invalidateGradesCache } from '../utils/gradesCache'

// Create axios instance with base configuration
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
  headers: {
    'Accept': 'application/json',
  },
})

// Add auth token to requests
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('authToken')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Handle errors globally
api.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status
    const url = error.config?.url || ''
    const isAuthRequest = url.includes('/auth/')
    if (status === 401 && !isAuthRequest) {
      localStorage.removeItem('authToken')
      localStorage.removeItem('user')
      window.location.href = '/'
    }
    return Promise.reject(error)
  }
)

const notifyGradesChanged = () => {
  invalidateGradesCache()
  try {
    window.dispatchEvent(new CustomEvent('grades:changed'))
  } catch (err) {
    // ignore
  }
}

// Tasks API
export const tasksAPI = {
  getAll(params = {}) {
    return api.get('/tasks', { params })
  },
  getByTeacher(teacherId, params = {}) {
    return api.get(`/tasks/teacher/${teacherId}`, { params })
  },
  getById(id) {
    return api.get(`/tasks/${id}`)
  },
  getStatistics(id) {
    return api.get(`/tasks/${id}/statistics`)
  },
  downloadAttachment(id) {
    return api.get(`/tasks/${id}/attachment`, {
      responseType: 'blob',
    })
  },
  create(data) {
    if (data instanceof FormData) {
      return api.post('/tasks', data)
    }
    return api.post('/tasks', data)
  },
  update(id, data) {
    if (data instanceof FormData) {
      data.append('_method', 'PUT')
      return api.post(`/tasks/${id}`, data)
    }
    return api.put(`/tasks/${id}`, data)
  },
  delete(id) {
    return api.delete(`/tasks/${id}`)
  },
}

// Submissions API
export const submissionsAPI = {
  getOverview() {
    return api.get('/submissions/overview')
  },
  getAll() {
    return api.get('/submissions')
  },
  getByTaskId(taskId) {
    return api.get(`/submissions/task/${taskId}`)
  },
  getByStudentId(studentId) {
    return api.get(`/submissions/student/${studentId}`)
  },
  getById(id) {
    return api.get(`/submissions/${id}`)
  },
  getMessages(submissionId) {
    return api.get(`/submissions/${submissionId}/messages`)
  },
  sendMessage(submissionId, content, type = 'text') {
    return api.post(`/submissions/${submissionId}/messages`, { content, type })
  },
  create(data) {
    if (data instanceof FormData) {
      return api.post('/submissions', data)
    }
    return api.post('/submissions', data)
  },
  update(id, data) {
    if (data instanceof FormData) {
      data.append('_method', 'PUT')
      return api.post(`/submissions/${id}`, data)
    }
    return api.put(`/submissions/${id}`, data)
  },
  submit(id) {
    return api.post(`/submissions/${id}/submit`)
  },
  grade(id, score, feedback) {
    return api.put(`/submissions/${id}/grade`, { score, feedback }).then((response) => {
      notifyGradesChanged()
      return response
    })
  },
  downloadFile(id) {
    return api.get(`/submissions/${id}/download`, {
      responseType: 'blob',
    })
  },
  setReaction(id, reaction) {
    return api.post(`/submissions/${id}/reaction`, { reaction })
  },
}

// Messages API
export const messagesAPI = {
  getConversations(params = {}) {
    return api.get('/conversations', { params })
  },
  getMessages(conversationId, params = {}) {
    return api.get(`/conversations/${conversationId}/messages`, { params })
  },
  sendMessage(conversationId, text) {
    return api.post(`/conversations/${conversationId}/messages`, { text })
  },
  createConversation(participantId) {
    return api.post('/conversations', { participant_id: participantId })
  },
}

// Grades API
export const gradesAPI = {
  getOverview() {
    return api.get('/grades/overview')
  },
  export(format = 'csv') {
    return api.get('/grades/export', {
      params: { format },
      responseType: 'blob',
    })
  },
  bulkUpdate(data) {
    return api.post('/grades/bulk', data).then((response) => {
      notifyGradesChanged()
      return response
    })
  },
  getById(id) {
    return api.get(`/grades/${id}`)
  },
  create(data) {
    return api.post('/grades', data).then((response) => {
      notifyGradesChanged()
      return response
    })
  },
  update(id, data) {
    return api.put(`/grades/${id}`, data).then((response) => {
      notifyGradesChanged()
      return response
    })
  },
  getTaskStatistics(taskId) {
    return api.get(`/grades/statistics/task/${taskId}`)
  },
  getStudentStatistics(studentId) {
    return api.get(`/grades/statistics/student/${studentId}`)
  },
  getDistribution(taskId) {
    return api.get(`/grades/distribution/${taskId}`)
  },
}

// Groups API
export const groupsAPI = {
  getAll() {
    return api.get('/groups')
  },
  getById(id) {
    return api.get(`/groups/${id}`)
  },
  create(data) {
    return api.post('/groups', data)
  },
  update(id, data) {
    return api.put(`/groups/${id}`, data)
  },
  delete(id) {
    return api.delete(`/groups/${id}`)
  },
  addStudent(groupId, studentId) {
    return api.post(`/groups/${groupId}/students`, { student_id: studentId })
  },
}

// Users API
export const usersAPI = {
  register(data) {
    return api.post('/auth/register', data)
  },
  login(email, password) {
    return api.post('/auth/login', { email, password })
  },
  logout() {
    return api.post('/auth/logout')
  },
  getCurrentUser() {
    return api.get('/user')
  },
  updateProfile(data) {
    return api.put('/user', data)
  },
  changePassword(data) {
    return api.put('/auth/password', data)
  },
  getSessions() {
    return api.get('/auth/sessions')
  },
  revokeOtherSessions() {
    return api.delete('/auth/sessions')
  },
  revokeSession(tokenId) {
    return api.delete(`/auth/sessions/${tokenId}`)
  },
  deleteAccount(data) {
    return api.delete('/auth/account', { data })
  },
  registerTeacher(data) {
    return api.post('/auth/register-teacher', data)
  },
}

// Analytics API
export const analyticsAPI = {
  getDashboardStats() {
    return api.get('/analytics/dashboard')
  },
  getSubmissionStats(startDate, endDate) {
    return api.get('/analytics/submissions', {
      params: { start_date: startDate, end_date: endDate },
    })
  },
  getGradeDistribution() {
    return api.get('/analytics/grades')
  },
}

export default api
