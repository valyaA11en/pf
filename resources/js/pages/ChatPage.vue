<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <!-- Hero -->
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Messages</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Коммуникации</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Быстрые диалоги со студентами и коллегами, контекст по заданиям и статусам.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Диалогов: {{ totalConversations }}</span>
              <span class="chip">Активный: {{ activeConversationLabel }}</span>
              <span class="chip">Сообщений: {{ activeMessagesCount }}</span>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button @click="refreshConversations" class="btn btn-ghost hover:scale-105">Обновить</button>
            <router-link to="/dashboard" class="btn btn-ghost hover:scale-105">← Dashboard</router-link>
          </div>
        </div>
      </section>

      <!-- Loading -->
      <div v-if="loading" class="card-premium text-center py-12 animate-slide-in-up">
        <div class="spinner-lg mx-auto"></div>
        <p class="mt-4 text-text-muted">Загрузка сообщений...</p>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="card-premium bg-red-50 border border-red-200 p-6 animate-slide-in-up">
        <div class="text-red-700 font-semibold">⚠️ Ошибка</div>
        <div class="text-red-600 text-sm mt-2">{{ error }}</div>
        <button @click="refreshConversations" class="btn btn-outline mt-4 hover:scale-105">Попробовать ещё раз</button>
      </div>

      <!-- Chat Layout -->
      <div v-else class="chat-shell animate-slide-in-up">
        <!-- Conversations List -->
        <div class="card-premium soft-panel card-floating chat-list animate-slide-in-left">
          <div class="flex items-center gap-2 mb-4">
            <input 
              v-model="searchQuery"
              type="text"
              placeholder="🔍 Поиск..."
              class="input w-full"
            />
            <button class="btn btn-ghost btn-sm" @click="searchQuery = ''">Очистить</button>
          </div>

          <div class="space-y-2 overflow-y-auto flex-1 chat-scroll">
            <div 
              v-if="filteredConversations.length === 0"
              class="text-center py-8 text-text-muted text-sm animate-pulse"
            >
              Нет сообщений
            </div>
            <div 
              v-for="(conv, index) in filteredConversations" 
              :key="conv.id"
              @click="selectConversation(conv.id)"
              :class="[
                currentConversation?.id === conv.id ? 'chat-item active' : 'chat-item',
                'animate-slide-in-left'
              ]"
              :style="{ animationDelay: `${index * 0.05}s` }"
            >
              <div class="flex items-start gap-3">
                <div class="chat-avatar chat-avatar-primary">
                  {{ getInitials(conv.name) }}
                </div>
                <div class="flex-1 min-w-0">
                  <p class="font-semibold text-sm" style="color: var(--text)">{{ conv.name }}</p>
                  <p class="text-xs truncate" style="color: var(--text-muted)">{{ conv.lastMessage || '—' }}</p>
                </div>
                <span v-if="currentConversation?.id === conv.id" class="chip active">Активно</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Chat Window -->
        <div v-if="selectedConversation" class="card-premium soft-panel card-floating chat-window animate-slide-in-right">
          <!-- Header -->
          <div class="chat-window-header">
            <div>
              <h2 class="text-lg font-bold text-text">{{ selectedConversation.name }}</h2>
              <p class="text-xs mt-1" style="color: var(--text-muted)">{{ selectedConversation.role }}</p>
            </div>
            <div class="chat-window-meta">
              <span class="chip">Диалог</span>
              <div class="chat-avatar chat-avatar-primary">
                {{ getInitials(selectedConversation.name) }}
              </div>
            </div>
          </div>

          <!-- Messages -->
          <div ref="messagesContainer" class="flex-1 overflow-y-auto mb-4 space-y-3 chat-scroll">
            <div v-if="selectedConversation.messages.length === 0" class="text-sm text-text-muted text-center py-8">
              Пока нет сообщений — напишите первым.
            </div>
            <div v-for="(msg, index) in selectedConversation.messages" :key="msg.id" :class="msg.sender === 'me' ? 'flex justify-end' : 'flex'" class="animate-slide-in-up" :style="{ animationDelay: `${index * 0.02}s` }">
              <div v-if="msg.sender !== 'me'" class="flex gap-3 max-w-xs">
                <div class="chat-avatar">{{ getInitials(selectedConversation.name).charAt(0) }}</div>
                <div class="chat-bubble chat-bubble-muted">
                  {{ msg.text }}
                </div>
              </div>
              <div v-else class="flex gap-3 max-w-xs flex-row-reverse">
                <div class="chat-avatar chat-avatar-accent">
                  Я
                </div>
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

          <!-- Input -->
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

        <!-- Empty State -->
        <div v-else class="card-premium soft-panel card-floating chat-window flex items-center justify-center">
          <div class="text-center">
            <MessageSquare class="w-12 h-12 mx-auto mb-4" style="color: var(--text-lighter)" />
            <p style="color: var(--text-muted)">Выберите беседу, чтобы начать общение</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, onBeforeUnmount, watch, nextTick } from 'vue'
import { Send, MessageSquare } from 'lucide-vue-next'
import { useMessages } from '../composables/useMessages'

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
  stopPolling
} = useMessages()

const selectedConversation = computed(() => currentConversation.value ? {
  ...currentConversation.value,
  messages: messages.value || []
} : null)

const searchQuery = ref('')
const newMessage = ref('')
const sending = ref(false)
const messagesContainer = ref(null)

const quickReplies = [
  'Здравствуйте! Подскажите, пожалуйста...',
  'Спасибо, принято!',
  'Отлично, продолжаем.',
  'Нужна небольшая доработка.',
]

const filteredConversations = computed(() => {
  if (!searchQuery.value) return conversations.value
  return conversations.value.filter(c => 
    c.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

const totalConversations = computed(() => conversations.value.length)
const activeConversationLabel = computed(() => selectedConversation.value?.name || 'Не выбрано')
const activeMessagesCount = computed(() => selectedConversation.value?.messages?.length || 0)

const getInitials = (name) => {
  return name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

const handleSendMessage = async () => {
  if (!newMessage.value.trim() || !currentConversation.value) return
  
  try {
    sending.value = true
    await sendMessage(currentConversation.value.id, newMessage.value)
    newMessage.value = ''
    await scrollToBottom()
  } catch (err) {
    console.error('Error sending message:', err)
  } finally {
    sending.value = false
  }
}

const refreshConversations = () => {
  fetchConversations()
  if (currentConversation.value) {
    startPolling(currentConversation.value.id)
  }
}

watch(currentConversation, (val) => {
  if (val?.id) {
    startPolling(val.id)
  } else {
    stopPolling()
  }
})

const scrollToBottom = async () => {
  await nextTick()
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
  }
}

watch(
  () => selectedConversation.value?.messages?.length,
  () => {
    scrollToBottom()
  }
)

onMounted(() => {
  fetchConversations()
})

onBeforeUnmount(() => {
  stopPolling()
})
</script>

<style scoped>
</style>
