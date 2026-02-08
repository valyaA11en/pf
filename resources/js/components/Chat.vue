<template>
  <div class="card-premium soft-panel card-floating flex flex-col h-full">
    <!-- Header -->
    <div class="flex items-center justify-between p-4" style="border-bottom: 1px solid var(--border);">
      <div class="flex items-center gap-2">
        <h3 class="task-card-title">Обсуждение</h3>
        <span class="chip">Сообщений: {{ messages.length }}</span>
      </div>
      <button @click="toggleMinimize" class="hover:opacity-70" style="color: var(--text-muted)">
        <ChevronDown :class="{ 'rotate-180': !minimized }" class="w-5 h-5" />
      </button>
    </div>

    <!-- Messages Container -->
    <div v-if="!minimized" class="flex-1 overflow-y-auto p-4 space-y-3">
      <div v-for="msg in messages" :key="msg.id" :class="[
        'flex gap-2',
        msg.sender_role === 'teacher' ? 'justify-end' : 'justify-start'
      ]">
        <!-- Student Message -->
        <div v-if="msg.sender_role === 'student'" class="flex gap-2 max-w-xs">
          <div class="chat-avatar chat-avatar-primary">
            {{ msg.sender_initials }}
          </div>
          <div>
            <p class="text-xs" style="color: var(--text-muted)">{{ msg.sender_name }}</p>
            <div class="chat-bubble chat-bubble-muted">
              {{ msg.content }}
            </div>
            <p class="text-xs mt-1" style="color: var(--text-lighter)">{{ formatTime(msg.created_at) }}</p>
          </div>
        </div>

        <!-- Teacher Message -->
        <div v-else class="flex gap-2 max-w-xs flex-row-reverse">
          <div class="chat-avatar chat-avatar-accent">
            {{ msg.sender_initials }}
          </div>
          <div class="text-right">
            <p class="text-xs" style="color: var(--text-muted)">{{ msg.sender_name }}</p>
            <div class="chat-bubble chat-bubble-accent">
              {{ msg.content }}
            </div>
            <p class="text-xs mt-1" style="color: var(--text-lighter)">{{ formatTime(msg.created_at) }}</p>
          </div>
        </div>
      </div>

      <!-- Scroll anchor -->
      <div ref="messagesEnd"></div>
    </div>

    <!-- Input Area -->
    <div v-if="!minimized" class="p-4" style="border-top: 1px solid var(--border);">
      <div class="chat-input">
        <input
          v-model="newMessage"
          @keyup.enter="sendMessage"
          type="text"
          placeholder="Ваше сообщение..."
          class="input flex-1"
        />
        <button
          @click="sendMessage"
          :disabled="!newMessage.trim()"
          class="btn btn-success"
        >
          <Send class="w-4 h-4" />
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick, onBeforeUnmount } from 'vue'
import { messagesAPI } from '../services/api'
import { ChevronDown, Send } from 'lucide-vue-next'

const props = defineProps({
  taskId: Number,
  submissionId: Number
})

const messages = ref([])
const newMessage = ref('')
const minimized = ref(false)
const messagesEnd = ref(null)
const currentUser = ref(null)
let pollTimer = null
let pollInFlight = false
let lastMessageId = 0

onMounted(() => {
  loadMessages()
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  currentUser.value = user
  startPolling()
})

onBeforeUnmount(() => {
  stopPolling()
})

const loadMessages = async (afterId = null) => {
  if (!props.submissionId) {
    messages.value = []
    lastMessageId = 0
    return
  }
  try {
    const params = {}
    if (afterId) params.after_id = afterId
    params.limit = afterId ? 120 : 300

    const response = await messagesAPI.getMessages(props.submissionId, params)
    const data = response.data.data || []
    const mapped = data.map(msg => ({
      id: msg.id,
      content: msg.text || msg.content,
      sender_role: msg.sender_role,
      sender_name: msg.sender_name,
      sender_initials: msg.sender_initials || getInitials(msg.sender_name || ''),
      created_at: msg.created_at,
      type: msg.type || 'text',
    }))

    if (afterId) {
      if (mapped.length) {
        messages.value = [...messages.value, ...mapped]
      }
    } else {
      messages.value = mapped
    }

    lastMessageId = response.data.meta?.last_id || (messages.value[messages.value.length - 1]?.id ?? lastMessageId)
  } catch (error) {
    console.error('Failed to load messages', error)
  }
}

const startPolling = () => {
  stopPolling()
  if (!props.submissionId) return
  pollTimer = setInterval(async () => {
    if (pollInFlight) return
    if (document.visibilityState !== 'visible') return
    pollInFlight = true
    try {
      await loadMessages(lastMessageId)
    } finally {
      pollInFlight = false
    }
  }, 6000)
}

const stopPolling = () => {
  if (pollTimer) {
    clearInterval(pollTimer)
    pollTimer = null
  }
}

const sendMessage = async () => {
  if (!newMessage.value.trim()) return
  if (!props.submissionId) return

  try {
    const response = await messagesAPI.sendMessage(props.submissionId, newMessage.value)
    const msg = response.data.data
    messages.value.push({
      id: msg.id,
      content: msg.text || msg.content,
      sender_role: msg.sender_role,
      sender_name: msg.sender_name,
      sender_initials: msg.sender_initials || getInitials(msg.sender_name || ''),
      created_at: msg.created_at,
      type: msg.type || 'text',
    })
    lastMessageId = msg.id
  } catch (error) {
    console.error('Failed to send message', error)
  }

  newMessage.value = ''

  await nextTick(() => {
    scrollToBottom()
  })
}

const scrollToBottom = () => {
  messagesEnd.value?.scrollIntoView({ behavior: 'smooth' })
}

const toggleMinimize = () => {
  minimized.value = !minimized.value
}

const formatTime = (date) => {
  return new Date(date).toLocaleTimeString('ru-RU', {
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getInitials = (name) => {
  return name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

watch(messages, scrollToBottom, { deep: true })

watch(() => props.submissionId, () => {
  loadMessages()
  startPolling()
})
</script>
