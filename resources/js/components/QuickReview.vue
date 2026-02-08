<template>
  <div class="space-y-6">
    <!-- Выбор задания -->
    <div v-if="!selectedTask" class="grid-3">
      <div 
        v-for="task in tasks" 
        :key="task.id"
        @click="selectTask(task)"
        class="card-premium soft-panel card-floating cursor-pointer"
      >
        <h3 class="task-card-title">{{ task.title }}</h3>
        <div class="mt-4 space-y-2 text-sm">
          <div><span style="color: var(--text-muted)">Сдач:</span> <span class="font-medium">{{ task.submitted }}/{{ task.total }}</span></div>
          <div><span style="color: var(--text-muted)">Ожидают:</span> <span class="font-bold" style="color: var(--accent)">{{ task.total - task.reviewed }}</span></div>
        </div>
      </div>
    </div>

    <!-- Режим быстрой проверки -->
    <div v-else class="space-y-6">
      <div class="flex items-center gap-4 mb-6">
        <button @click="selectedTask = null" style="color: var(--text-muted)" class="hover:opacity-70">
          <ChevronLeft class="w-6 h-6" />
        </button>
        <h2 class="text-2xl font-bold" style="color: var(--text)">{{ selectedTask.title }}</h2>
      </div>

      <div class="grid md:grid-cols-3 gap-6">
        <!-- Список сдач -->
        <div class="card-premium soft-panel card-floating max-h-96 overflow-y-auto">
          <h3 class="font-semibold mb-4" style="color: var(--text)">Сдачи ({{ submissions.length }})</h3>
          <div class="space-y-2">
            <button 
              v-for="submission in submissions"
              :key="submission.id"
              @click="selectSubmission(submission)"
              class="w-full text-left p-3 border rounded-lg transition hover:border-accent"
              :class="{ 'border-accent': currentSubmission?.id === submission.id }"
            >
              <div class="font-medium text-sm" style="color: var(--text)">{{ submission.student }}</div>
              <div class="text-xs mt-1" style="color: var(--text-muted)">{{ submission.status }}</div>
            </button>
          </div>
        </div>

        <!-- Просмотр работы -->
        <div class="md:col-span-2 card-premium soft-panel card-floating">
          <div v-if="currentSubmission" class="space-y-6">
            <div>
              <h3 class="task-card-title">{{ currentSubmission.student }}</h3>
              <p class="text-sm mt-1" style="color: var(--text-muted)">Статус: <span class="font-medium">{{ currentSubmission.status }}</span></p>
            </div>

            <!-- Работа студента -->
            <div class="rounded-lg p-6 min-h-64" style="background-color: var(--surface-2); border: 1px solid var(--border);">
              <pre class="text-sm whitespace-pre-wrap" style="color: var(--text)">{{ currentSubmission.content }}</pre>
            </div>

            <!-- Оценка и комментарий -->
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text)">Оценка (0-100)</label>
                <input 
                  v-model.number="grade"
                  type="number"
                  min="0"
                  max="100"
                  class="input"
                />
              </div>

              <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text)">Комментарий</label>
                <textarea 
                  v-model="comment"
                  class="input"
                  rows="4"
                  placeholder="Введите ваш комментарий..."
                ></textarea>
              </div>

              <!-- Кнопки действий -->
              <div class="flex gap-3 pt-4 border-t" style="border-color: var(--border);">
                <button 
                  @click="previousSubmission"
                  :disabled="submissionIndex === 0"
                  class="btn btn-ghost"
                >
                  <ChevronLeft class="w-4 h-4" />
                </button>
                <span class="flex-1 flex items-center justify-center text-sm" style="color: var(--text-muted)">
                  {{ submissionIndex + 1 }} / {{ submissions.length }}
                </span>
                <button 
                  @click="nextSubmission"
                  :disabled="submissionIndex === submissions.length - 1"
                  class="btn btn-ghost"
                >
                  <ChevronRight class="w-4 h-4" />
                </button>
                <button @click="submitReview" class="btn btn-success">
                  <Send class="w-4 h-4" />
                  Отправить оценку
                </button>
              </div>
            </div>
          </div>
          <div v-else class="flex items-center justify-center h-96" style="color: var(--text-muted)">
            Выберите работу для проверки
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { ChevronLeft, ChevronRight, Send } from 'lucide-vue-next'

const props = defineProps({
  tasks: {
    type: Array,
    default: () => []
  }
})

const selectedTask = ref(null)
const submissions = ref([])
const currentSubmission = ref(null)
const grade = ref(null)
const comment = ref('')

const submissionIndex = computed(() => {
  return submissions.value.findIndex(s => s.id === currentSubmission.value?.id)
})

const selectTask = (task) => {
  selectedTask.value = task
  // Генерируем примеры сдач для демо
  submissions.value = [
    { id: 1, student: 'Иван Сидоров', status: 'Ожидает проверки', content: 'console.log("Hello World");\nlet x = 10;\nalert(x);' },
    { id: 2, student: 'Мария Смирнова', status: 'Ожидает проверки', content: 'function calc(a, b) {\n  return a + b;\n}\nconsole.log(calc(5, 3));' },
    { id: 3, student: 'Петр Иванов', status: 'Ожидает проверки', content: 'const arr = [1, 2, 3, 4, 5];\narr.forEach(el => console.log(el));' }
  ]
  currentSubmission.value = submissions.value[0]
  grade.value = null
  comment.value = ''
}

const selectSubmission = (submission) => {
  currentSubmission.value = submission
  grade.value = null
  comment.value = ''
}

const submitReview = () => {
  if (grade.value !== null) {
    console.log('Review submitted:', { submission: currentSubmission.value.id, grade: grade.value, comment: comment.value })
    alert(`Оценка ${grade.value} установлена для ${currentSubmission.value.student}`)
    nextSubmission()
  }
}

const nextSubmission = () => {
  if (submissionIndex.value < submissions.value.length - 1) {
    currentSubmission.value = submissions.value[submissionIndex.value + 1]
    grade.value = null
    comment.value = ''
  }
}

const previousSubmission = () => {
  if (submissionIndex.value > 0) {
    currentSubmission.value = submissions.value[submissionIndex.value - 1]
    grade.value = null
    comment.value = ''
  }
}
</script>
