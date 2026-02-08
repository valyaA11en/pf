import { ref, computed } from 'vue'
import { tasksAPI, submissionsAPI } from '../services/api'

// State
const tasks = ref([])
const currentTask = ref(null)
const submissions = ref([])
const loading = ref(false)
const error = ref(null)

export function useTasks() {
  const fetchTasks = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.getAll()
      tasks.value = response.data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch tasks'
    } finally {
      loading.value = false
    }
  }

  const fetchTeacherTasks = async (teacherId) => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.getByTeacher(teacherId)
      tasks.value = response.data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch teacher tasks'
    } finally {
      loading.value = false
    }
  }

  const fetchTask = async (id) => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.getById(id)
      currentTask.value = response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch task'
    } finally {
      loading.value = false
    }
  }

  const fetchTaskStatistics = async (taskId) => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.getStatistics(taskId)
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch task statistics'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const createTask = async (data) => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.create(data)
      tasks.value.push(response.data.data)
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create task'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const updateTask = async (id, data) => {
    loading.value = true
    error.value = null
    try {
      const response = await tasksAPI.update(id, data)
      const index = tasks.value.findIndex((t) => t.id === id)
      if (index !== -1) {
        tasks.value[index] = response.data.data
      }
      if (currentTask.value?.id === id) {
        currentTask.value = response.data.data
      }
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update task'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const deleteTask = async (id) => {
    loading.value = true
    error.value = null
    try {
      await tasksAPI.delete(id)
      tasks.value = tasks.value.filter((t) => t.id !== id)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete task'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const fetchSubmissions = async (taskId) => {
    loading.value = true
    error.value = null
    try {
      const response = await submissionsAPI.getByTaskId(taskId)
      submissions.value = response.data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch submissions'
    } finally {
      loading.value = false
    }
  }

  const fetchStudentSubmissions = async (studentId) => {
    loading.value = true
    error.value = null
    try {
      const response = await submissionsAPI.getByStudentId(studentId)
      submissions.value = response.data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch student submissions'
    } finally {
      loading.value = false
    }
  }

  const submitSubmission = async (submissionId) => {
    loading.value = true
    error.value = null
    try {
      const response = await submissionsAPI.submit(submissionId)
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to submit submission'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  const gradeSubmission = async (submissionId, score, feedback) => {
    loading.value = true
    error.value = null
    try {
      const response = await submissionsAPI.grade(submissionId, score, feedback)
      const index = submissions.value.findIndex((s) => s.id === submissionId)
      if (index !== -1) {
        submissions.value[index] = response.data.data
      }
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to grade submission'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  return {
    tasks: computed(() => tasks.value),
    currentTask: computed(() => currentTask.value),
    submissions: computed(() => submissions.value),
    loading: computed(() => loading.value),
    error: computed(() => error.value),
    fetchTasks,
    fetchTeacherTasks,
    fetchTask,
    fetchTaskStatistics,
    createTask,
    updateTask,
    deleteTask,
    fetchSubmissions,
    fetchStudentSubmissions,
    submitSubmission,
    gradeSubmission,
  }
}