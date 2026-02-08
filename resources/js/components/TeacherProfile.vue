<template>
  <div class="space-y-6">
    <!-- Header профиля -->
    <div class="card-premium card-lg soft-panel card-floating">
      <div class="flex items-start gap-6">
        <!-- Аватар -->
        <div class="flex-shrink-0">
          <div class="w-24 h-24 rounded-lg flex items-center justify-center text-3xl font-bold text-white" style="background: var(--gradient-primary);">
            {{ getInitials(teacher.name) }}
          </div>
        </div>

        <!-- Информация -->
        <div class="flex-1">
          <h1 class="text-3xl font-bold" style="color: var(--text)">{{ teacher.name }}</h1>
          <p class="text-lg mt-1" style="color: var(--text-muted)">{{ teacher.subject || 'Преподаватель' }}</p>
          
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
            <div>
              <div class="text-2xl font-bold" style="color: var(--text)">{{ teacher.students ?? '—' }}</div>
              <div class="text-sm" style="color: var(--text-muted)">Студентов</div>
            </div>
            <div>
              <div class="text-2xl font-bold" style="color: var(--text)">{{ teacher.tasks ?? '—' }}</div>
              <div class="text-sm" style="color: var(--text-muted)">Активных заданий</div>
            </div>
            <div>
              <div class="text-2xl font-bold" style="color: var(--text)">{{ teacher.avgRating ?? '—' }}</div>
              <div class="text-sm" style="color: var(--text-muted)">Средняя оценка</div>
            </div>
            <div>
              <div class="text-2xl font-bold" style="color: var(--text)">{{ teacher.completionRate ?? 0 }}%</div>
              <div class="text-sm" style="color: var(--text-muted)">Завершено</div>
            </div>
          </div>

          <div class="mt-6 flex gap-3">
            <button class="btn btn-primary btn-sm">
              <Edit2 class="w-4 h-4" />
              Редактировать
            </button>
            <button class="btn btn-ghost btn-sm">
              <Settings class="w-4 h-4" />
              Настройки
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Информация -->
    <div class="grid md:grid-cols-2 gap-6">
      <!-- Описание -->
      <div class="card-premium soft-panel card-floating">
        <h3 class="task-card-title mb-4">О преподавателе</h3>
        <p class="text-sm leading-relaxed" style="color: var(--text-muted)">
          {{ teacher.bio || 'Опытный преподаватель с глубокими знаниями в своём предмете. Готов помогать студентам в достижении их образовательных целей.' }}
        </p>
      </div>

      <!-- Контакты -->
      <div class="card-premium soft-panel card-floating">
        <h3 class="task-card-title mb-4">Контакты</h3>
        <div class="space-y-3">
          <div class="flex items-center gap-3">
            <Mail class="w-5 h-5" style="color: var(--text-lighter)" />
            <span style="color: var(--text)">{{ teacher.email }}</span>
          </div>
          <div class="flex items-center gap-3">
            <Phone class="w-5 h-5" style="color: var(--text-lighter)" />
            <span style="color: var(--text)">{{ teacher.phone || 'Не указан' }}</span>
          </div>
          <div class="flex items-center gap-3">
            <MapPin class="w-5 h-5" style="color: var(--text-lighter)" />
            <span style="color: var(--text)">{{ teacher.office || 'Не указан' }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Статистика преподавателя -->
    <div class="card-premium soft-panel card-floating">
      <h3 class="task-card-title mb-6">Статистика</h3>
      <div class="grid-4">
        <div class="stat-box">
          <div class="stat-box-value">{{ teacher.lessonsPerWeek ?? '—' }}</div>
          <div class="stat-box-label">Уроков в неделю</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-value">{{ teacher.avgResponseTime ?? '—' }}</div>
          <div class="stat-box-label">Время ответа</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-value">{{ teacher.completionRate ?? 0 }}%</div>
          <div class="stat-box-label">Завершено заданий</div>
        </div>
        <div class="stat-box">
          <div class="stat-box-value">{{ teacher.membersYear ?? '—' }}</div>
          <div class="stat-box-label">Лет на платформе</div>
        </div>
      </div>
    </div>

    <!-- Расписание -->
    <div class="card-premium soft-panel card-floating">
      <h3 class="task-card-title mb-4">Расписание приёма</h3>
      <div v-if="teacher.schedule && teacher.schedule.length" class="space-y-2">
        <div v-for="time in teacher.schedule" :key="time.day" class="flex justify-between items-center p-3 rounded" style="background-color: var(--surface-2); border: 1px solid var(--border);">
          <span class="font-medium" style="color: var(--text)">{{ time.day }}</span>
          <span style="color: var(--text-muted)">{{ time.time }}</span>
        </div>
      </div>
      <div v-else class="text-sm" style="color: var(--text-muted)">
        Расписание пока не задано.
      </div>
    </div>
  </div>
</template>

<script setup>
import { Mail, Phone, MapPin, Edit2, Settings } from 'lucide-vue-next'

defineProps({
  teacher: {
    type: Object,
    default: () => ({
      name: 'Педагог',
      subject: '',
      students: 0,
      tasks: 0,
      avgRating: 0,
      email: '',
      phone: '',
      office: '',
      bio: '',
      lessonsPerWeek: 0,
      avgResponseTime: 0,
      completionRate: 0,
      membersYear: 0,
      schedule: []
    })
  }
})

const getInitials = (name) => {
  return name.split(' ').map(n => n[0]).join('').toUpperCase()
}
</script>
