import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  { path: '/', name: 'home', component: () => import('../pages/Home.vue') },
  { path: '/register/teacher', name: 'teacher-register', component: () => import('../pages/TeacherRegister.vue') },
  { path: '/register/student', name: 'student-register', component: () => import('../pages/StudentRegister.vue') },
  { path: '/dashboard', name: 'dashboard', component: () => import('../pages/Dashboard.vue'), meta: { requiresAuth: true } },
  { path: '/tasks', name: 'teacher-tasks', component: () => import('../pages/TeacherTasks.vue'), meta: { requiresAuth: true, role: 'teacher' } },
  { path: '/student', name: 'student-dashboard', component: () => import('../pages/StudentDashboard.vue'), meta: { requiresAuth: true, role: 'student' } },
  { path: '/student/grades', name: 'student-grades', component: () => import('../pages/StudentGrades.vue'), meta: { requiresAuth: true, role: 'student' } },
  { path: '/grades', name: 'grades', component: () => import('../pages/Grades.vue'), meta: { requiresAuth: true, role: 'teacher' } },
  { path: '/groups', name: 'groups', component: () => import('../pages/Groups.vue'), meta: { requiresAuth: true, role: 'teacher' } },
  { path: '/account', name: 'account', component: () => import('../pages/Account.vue'), meta: { requiresAuth: true } },
  { path: '/quick-review', name: 'quick-review', component: () => import('../pages/QuickReviewPage.vue'), meta: { requiresAuth: true, role: 'teacher' } },
  { path: '/chat', name: 'chat', component: () => import('../pages/ChatListPage.vue'), meta: { requiresAuth: true } },
  { path: '/chat/:id', name: 'chat-dialog', component: () => import('../pages/ChatDialogPage.vue'), meta: { requiresAuth: true } },
  { path: '/tasks/create', name: 'task-create', component: () => import('../pages/TaskCreate.vue'), meta: { requiresAuth: true, role: 'teacher' } },

  // ✅ NEW: Task Details (просмотр задания + сдача/проверка)
  { path: '/tasks/:id', name: 'task-details', component: () => import('../pages/TaskDetailsPage.vue'), meta: { requiresAuth: true } },

  { path: '/teacher/:id', name: 'teacher-profile', component: () => import('../pages/TeacherProfilePage.vue'), meta: { requiresAuth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const requiresAuth = to.matched.some((route) => route.meta?.requiresAuth)
  if (requiresAuth && !localStorage.getItem('authToken')) {
    return { name: 'home' }
  }

  const rawUser = localStorage.getItem('user')
  const user = rawUser ? JSON.parse(rawUser) : null

  if (to.name === 'dashboard' && user?.role === 'student') {
    return { name: 'student-dashboard' }
  }

  const role = to.meta?.role
  if (role) {
    if (!user || user.role !== role) {
      return { name: user?.role === 'student' ? 'student-dashboard' : 'dashboard' }
    }
  }

  return true
})

export default router
