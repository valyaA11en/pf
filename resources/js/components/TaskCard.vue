<template>
  <div
    class="task-card cursor-pointer"
    role="button"
    tabindex="0"
    @click="openTask"
    @keyup.enter="openTask"
    @keyup.space.prevent="openTask"
    :aria-label="`Открыть задание: ${task.title}`"
  >
    <div class="task-card-header">
      <div class="flex-1 min-w-0">
        <div class="task-card-title truncate">{{ task.title }}</div>
        <div class="task-card-desc line-clamp-2">{{ task.description }}</div>
      </div>

      <span :class="getPriorityBadge(task.priority)" class="badge whitespace-nowrap">
        {{ task.priority }}
      </span>
    </div>

    <!-- Task Stats -->
    <div class="task-stats">
      <div class="stat-box">
        <div class="stat-box-value">{{ task.submitted }}</div>
        <div class="stat-box-label">Сдали из {{ task.total }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-box-value">{{ task.reviewed }}</div>
        <div class="stat-box-label">Проверено</div>
      </div>
      <div class="stat-box">
        <div class="stat-box-value">{{ task.avgGrade || '-' }}</div>
        <div class="stat-box-label">Средняя оценка</div>
      </div>
    </div>

    <!-- Progress Track -->
    <div class="progress-track">
      <div class="progress-label">
        <span>Прогресс проверки</span>
        <span>{{ progressPercent }}%</span>
      </div>
      <div class="progress">
        <div class="progress-bar" :style="{ width: progressPercent + '%' }"></div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-2">
      <!-- Открыть/проверить -->
      <button
        class="quick-review-btn flex-1 justify-center"
        type="button"
        @click.stop="openTask"
      >
        <CheckCircle class="w-4 h-4" />
        Проверить
      </button>

      <!-- Сообщения -->
      <router-link
        to="/chat"
        class="btn btn-ghost flex-1 inline-flex items-center justify-center gap-2"
        @click.stop
      >
        <MessageSquare class="w-4 h-4" />
        Сообщения
      </router-link>
    </div>

    <!-- Footer -->
    <div class="text-xs-muted mt-3">
      Срок: {{ formatDate(task.deadline || task.due_date) }}
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { CheckCircle, MessageSquare } from 'lucide-vue-next'

const router = useRouter()

const props = defineProps({
  task: {
    type: Object,
    required: true
  }
})

const progressPercent = computed(() => {
  const total = Number(props.task.total || 0)
  const reviewed = Number(props.task.reviewed || 0)
  if (!total) return 0
  return Math.round((reviewed / total) * 100)
})

const openTask = () => {
  // пока используем прямой path, т.к. роут /tasks/:id добавим следующим шагом
  router.push(`/tasks/${props.task.id}`)
}

const getPriorityBadge = (priority) => {
  const badges = {
    'Высокий': 'badge-danger',
    'Средний': 'badge-warning',
    'Низкий': 'badge-success'
  }
  return badges[priority] || 'badge-info'
}

const formatDate = (date) => {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('ru-RU', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}
</script>
