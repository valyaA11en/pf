<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Dialog</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">
              {{ selectedConversation?.name || 'Диалог' }}
            </h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              {{ selectedConversation?.role || 'Сообщения с выбранным собеседником.' }}
            </p>
          </div>
          <div class="flex flex-wrap gap-2">
            <button @click="refreshConversation" class="btn btn-ghost hover:scale-105">Обновить</button>
            <router-link to="/chat" class="btn btn-ghost hover:scale-105">← К списку</router-link>
          </div>
        </div>
      </section>

      <div v-if="loading" class="card-premium text-center py-12 animate-slide-in-up">
        <div class="spinner-lg mx-auto"></div>
        <p class="mt-4 text-text-muted">Загрузка сообщений...</p>
      </div>

      <div v-else-if="error" class="card-premium bg-red-50 border border-red-200 p-6 animate-slide-in-up">
        <div class="text-red-700 font-semibold">⚠️ Ошибка</div>
        <div class="text-red-600 text-sm mt-2">{{ error }}</div>
        <button @click="refreshConversation" class="btn btn-outline mt-4 hover:scale-105">Попробовать ещё раз</button>
      </div>

      <div v-else class="card-premium soft-panel card-floating chat-window animate-slide-in-up">
        <div class="chat-window-header">
          <div>
            <h2 class="text-lg font-bold text-text">{{ selectedConversation?.name || 'Диалог' }}</h2>
            <p class="text-xs mt-1" style="color: var(--text-muted)">{{ selectedConversation?.role || '—' }}</p>
          </div>
          <div class="chat-window-meta">
            <span class="chip">Диалог</span>
            <div class="chat-avatar chat-avatar-primary">
              {{ selectedConversation ? getInitials(selectedConversation.name) : '—' }}
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2 mb-3">
          <input
            v-model="messageQuery"
            type="text"
            placeholder="🔍 Поиск по сообщениям..."
            class="input w-full"
          />
          <button class="btn btn-ghost btn-sm" @click="messageQuery = ''">Очистить</button>
        </div>

        <div ref="messagesContainer" class="flex-1 overflow-y-auto mb-4 space-y-3 chat-scroll">
          <div v-if="filteredMessages.length === 0" class="text-sm text-text-muted text-center py-8">
            {{ messageQuery ? 'Ничего не найдено.' : 'Пока нет сообщений — напишите первым.' }}
          </div>
          <div
            v-for="(msg, index) in filteredMessages"
            :key="msg.id"
            :class="msg.sender === 'me' ? 'flex justify-end' : 'flex'"
            class="animate-slide-in-up"
            :style="{ animationDelay: `${index * 0.02}s` }"
          >
            <div v-if="msg.sender !== 'me'" class="flex gap-3 max-w-xs">
              <div class="chat-avatar">{{ selectedConversation ? getInitials(selectedConversation.name).charAt(0) : '—' }}</div>
              <div class="chat-bubble chat-bubble-muted">
                {{ msg.text }}
              </div>
            </div>
            <div v-else class="flex gap-3 max-w-xs flex-row-reverse">
              <div class="chat-avatar chat-avatar-accent">Я</div>
              <div class="chat-bubble chat-bubble-accent">
                {{ msg.text }}
              </div>
            </div>
          </div>
        </div>

        <div class="chat-quick">
          <button
            v-for="reply in quickReplies"
            :key="reply"
            class="chip"
            @click="newMessage = reply"
          >
            {{ reply }}
          </button>
        </div>

        <div class="chat-input">
          <input
            v-model="newMessage"
            @keyup.enter="handleSendMessage"
            type="text"
            placeholder="Введите сообщение..."
            class="input flex-1"
            :disabled="sending"
          />
          <button @click="handleSendMessage" class="btn btn-success" :disabled="sending">
            <Send class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Send } from 'lucide-vue-next'
import { useMessages } from '../composables/useMessages'

const route = useRoute()
const {
  conversations,
  currentConversation,
  messages,
  loading,
  error,
  fetchConversations,
  fetchMessages,
  sendMessage,
  selectConversation,
  startPolling,
  stopPolling,
} = useMessages()

const newMessage = ref('')
const sending = ref(false)
const messagesContainer = ref(null)
const conversationOverride = ref(null)
const messageQuery = ref('')

const readKey = 'chat:read'

const quickReplies = [
  'Здравствуйте! Подскажите, пожалуйста...',
  'Спасибо, принято!',
  'Отлично, продолжаем.',
  'Нужна небольшая доработка.',
]

const conversationId = computed(() => {
  const raw = route.params.id
  const parsed = Number(raw)
  return Number.isNaN(parsed) ? raw : parsed
})

const selectedConversation = computed(() => {
  const base = currentConversation.value || conversationOverride.value
  return base ? { ...base, messages: messages.value || [] } : null
})

const filteredMessages = computed(() => {
  const list = selectedConversation.value?.messages || []
  if (!messageQuery.value) return list
  const q = messageQuery.value.toLowerCase()
  return list.filter((msg) => msg.text?.toLowerCase().includes(q))
})

const getInitials = (name) => {
  return name
    .split(' ')
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

const scrollToBottom = async () => {
  await nextTick()
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
  }
}

const markAsRead = () => {
  const convId = conversationId.value
  if (!convId) return
  const lastId = selectedConversation.value?.messages?.slice(-1)[0]?.id || selectedConversation.value?.lastMessageId
  if (!lastId) return
  try {
    const raw = localStorage.getItem(readKey)
    const map = raw ? JSON.parse(raw) : {}
    if ((map[convId] || 0) < lastId) {
      map[convId] = lastId
      localStorage.setItem(readKey, JSON.stringify(map))
      try {
        window.dispatchEvent(new CustomEvent('chat:read'))
      } catch (err) {
        // ignore
      }
    }
  } catch (err) {
    // ignore storage errors
  }
}

const handleSendMessage = async () => {
  if (!newMessage.value.trim() || !conversationId.value) return
  try {
    sending.value = true
    await sendMessage(conversationId.value, newMessage.value)
    newMessage.value = ''
    await scrollToBottom()
    markAsRead()
  } catch (err) {
    console.error('Error sending message:', err)
  } finally {
    sending.value = false
  }
}

const refreshConversation = () => {
  if (!conversationId.value) return
  fetchConversations().then(() => {
    selectConversation(conversationId.value)
  })
}

const ensureConversation = async () => {
  if (!conversationId.value) return
  await fetchConversations()
  const exists = conversations.value.find((c) => c.id === conversationId.value)
  if (exists) {
    conversationOverride.value = null
    selectConversation(conversationId.value)
  } else {
    await fetchMessages(conversationId.value)
    conversationOverride.value = {
      id: conversationId.value,
      name: `Диалог #${conversationId.value}`,
      role: '—',
    }
    startPolling(conversationId.value)
  }
}

watch(conversationId, () => {
  ensureConversation()
})

watch(
  () => selectedConversation.value?.messages?.length,
  () => {
    scrollToBottom()
    markAsRead()
  }
)

onMounted(() => {
  ensureConversation()
})

onBeforeUnmount(() => {
  stopPolling()
})
</script>
