<template>
  <div class="animate-fade-in">
    <div v-if="loading" class="text-center py-12">
      <div class="spinner-lg mx-auto mb-4"></div>
      <p style="color: var(--text-muted)">Загрузка профиля…</p>
    </div>
    <div v-else-if="error" class="text-center py-12">
      <div class="text-3xl mb-2">⚠️</div>
      <p style="color: var(--text-muted)">{{ error }}</p>
      <button @click="loadTeacher" class="btn btn-ghost mt-4">Повторить</button>
    </div>
    <div v-else-if="teacher" class="container container-lg stack-layout">
      <TeacherProfile :teacher="teacher" />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { analyticsAPI, groupsAPI, tasksAPI, usersAPI } from '../services/api'
import TeacherProfile from '../components/TeacherProfile.vue'

const teacher = ref(null)
const loading = ref(false)
const error = ref('')

const buildSchedule = (groups) => {
  return groups
    .filter((g) => g.start_time || g.end_time)
    .map((g) => ({
      day: g.name,
      time: `${g.start_time || '—'} - ${g.end_time || '—'}`,
    }))
}

const loadTeacher = async () => {
  loading.value = true
  error.value = ''
  try {
    const userResponse = await usersAPI.getCurrentUser()
    const user = userResponse.data

    let analytics = { total: 0, submitted: 0, reviewed: 0, avg_grade: 0 }
    let groups = []
    let tasks = []

    if (user?.role === 'teacher') {
      const [analyticsRes, groupsRes, tasksRes] = await Promise.allSettled([
        analyticsAPI.getDashboardStats(),
        groupsAPI.getAll(),
        tasksAPI.getByTeacher(user.id),
      ])

      if (analyticsRes.status === 'fulfilled') {
        analytics = analyticsRes.value.data.data || analytics
      }
      if (groupsRes.status === 'fulfilled') {
        groups = groupsRes.value.data.data || []
      }
      if (tasksRes.status === 'fulfilled') {
        tasks = tasksRes.value.data.data || []
      }
    }

    const studentsCount = groups.reduce((sum, g) => sum + (g.students?.length || g.students_count || 0), 0)
    const completionRate = analytics.submitted
      ? Math.round((analytics.reviewed / analytics.submitted) * 100)
      : 0
    const yearsOnPlatform = user?.created_at
      ? new Date().getFullYear() - new Date(user.created_at).getFullYear() + 1
      : '—'

    teacher.value = {
      ...user,
      students: studentsCount,
      tasks: tasks.length || analytics.total || 0,
      avgRating: analytics.avg_grade ? Number(analytics.avg_grade).toFixed(1) : '—',
      completionRate,
      lessonsPerWeek: groups.reduce((sum, g) => sum + (g.days_per_week || 0), 0) || '—',
      avgResponseTime: '—',
      membersYear: yearsOnPlatform,
      schedule: buildSchedule(groups),
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Не удалось загрузить профиль'
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await loadTeacher()
})
</script>
