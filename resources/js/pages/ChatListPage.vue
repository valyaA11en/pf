<template>
  <div class="animate-fade-in">
    <div class="container container-lg stack-layout">
      <section class="card-premium soft-panel card-floating animate-slide-in-down">
        <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
          <div class="min-w-0">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: var(--text-lighter)">Messages</div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gradient">Сообщения</h1>
            <p class="text-sm mt-2" style="color: var(--text-muted)">
              Список ваших диалогов. Выберите собеседника, чтобы перейти в чат.
            </p>
            <div class="flex flex-wrap gap-2 mt-4">
              <span class="chip">Диалогов: {{ totalConversations }}</span>
              <span class="chip">Найдено: {{ filteredConversations.length }}</span>
              <span class="chip" v-if="pinnedCount">Закреплено: {{ pinnedCount }}</span>
              <span class="chip" v-if="unreadCount">Новые: {{ unreadCount }}</span>
            </div>
          </div>
          <div class="flex flex-wrap gap-2">
            <button @click="refreshConversations" class="btn btn-ghost hover:scale-105">Обновить</button>
            <router-link to="/dashboard" class="btn btn-ghost hover:scale-105">← Dashboard</router-link>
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
        <button @click="refreshConversations" class="btn btn-outline mt-4 hover:scale-105">Попробовать ещё раз</button>
      </div>

      <div v-else class="card-premium soft-panel card-floating chat-list animate-slide-in-up">
        <div class="flex items-center gap-2 mb-4">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="🔍 Поиск..."
            class="input w-full"
          />
          <button class="btn btn-ghost btn-sm" @click="searchQuery = ''">Очистить</button>
        </div>
        <div class="flex flex-wrap gap-2 mb-4 text-xs text-text-muted">
          <button class="chip" :class="{ active: filterMode === 'all' }" @click="filterMode = 'all'">
            Все
          </button>
          <button class="chip" :class="{ active: filterMode === 'unread' }" @click="filterMode = 'unread'">
            Непрочитанные
          </button>
          <button class="chip" :class="{ active: filterMode === 'pinned' }" @click="filterMode = 'pinned'">
            Закрепленные
          </button>
        </div>

        <div class="space-y-2 overflow-y-auto flex-1 chat-scroll chat-list-scroll">
          <div
            v-if="filteredConversations.length === 0"
            class="text-center py-8 text-text-muted text-sm animate-pulse"
          >
            Нет сообщений
          </div>
          <div
            v-for="(conv, index) in filteredConversations"
            :key="conv.id"
            :class="['chat-item', { 'chat-item-unread': isUnread(conv), 'chat-item-pinned': isPinned(conv.id) }, 'animate-slide-in-left']"
            :style="{ animationDelay: `${index * 0.04}s` }"
            @click="openConversation(conv.id)"
          >
            <div class="flex items-start gap-3">
              <div class="chat-avatar chat-avatar-primary">
                {{ getInitials(conv.name) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                  <p class="font-semibold text-sm" :class="{ 'chat-item-unread-title': isUnread(conv) }" style="color: var(--text)">
                    {{ conv.name }}
                  </p>
                  <span v-if="getMessageTime(conv)" class="text-[10px] text-text-muted">
                    {{ formatShortTime(getMessageTime(conv)) }}
                  </span>
                </div>
                <p
                  class="text-xs truncate"
                  :class="{ 'chat-item-unread-text': isUnread(conv) }"
                  style="color: var(--text-muted)"
                >
                  {{ conv.lastMessage || '—' }}
                </p>
              </div>
              <div class="flex flex-col items-end gap-2">
                <button class="chip" @click.stop="togglePin(conv.id)">
                  {{ isPinned(conv.id) ? '📌 Закреплено' : 'Закрепить' }}
                </button>
                <span v-if="isUnread(conv)" class="badge badge-warning">Новое</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useMessages } from '../composables/useMessages'

const router = useRouter()
const { conversations, loading, error, fetchConversations } = useMessages()

const searchQuery = ref('')
const filterMode = ref('all')
const pinnedIds = ref(new Set())
const readMap = ref({})

const pinnedKey = 'chat:pinned'
const readKey = 'chat:read'

const loadPinned = () => {
  try {
    const raw = localStorage.getItem(pinnedKey)
    pinnedIds.value = new Set(raw ? JSON.parse(raw) : [])
  } catch (err) {
    pinnedIds.value = new Set()
  }
}

const savePinned = () => {
  localStorage.setItem(pinnedKey, JSON.stringify([...pinnedIds.value]))
}

const togglePin = (id) => {
  if (pinnedIds.value.has(id)) {
    pinnedIds.value.delete(id)
  } else {
    pinnedIds.value.add(id)
  }
  savePinned()
}

const isPinned = (id) => pinnedIds.value.has(id)

const loadReadMap = () => {
  try {
    const raw = localStorage.getItem(readKey)
    readMap.value = raw ? JSON.parse(raw) : {}
  } catch (err) {
    readMap.value = {}
  }
}

const isUnread = (conv) => {
  const lastId = conv.lastMessageId || 0
  const readId = readMap.value[conv.id] || 0
  return lastId > readId
}

const totalConversations = computed(() => conversations.value.length)
const pinnedCount = computed(() => pinnedIds.value.size)
const unreadCount = computed(() => conversations.value.filter(isUnread).length)

const filteredConversations = computed(() => {
  let list = [...conversations.value]
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter((c) => c.name.toLowerCase().includes(q))
  }
  if (filterMode.value === 'unread') {
    list = list.filter(isUnread)
  }
  if (filterMode.value === 'pinned') {
    list = list.filter((c) => isPinned(c.id))
  }
  list.sort((a, b) => {
    const aPinned = isPinned(a.id)
    const bPinned = isPinned(b.id)
    if (aPinned !== bPinned) return aPinned ? -1 : 1
    const aTime = new Date(a.lastMessageAt || a.updatedAt || 0).getTime()
    const bTime = new Date(b.lastMessageAt || b.updatedAt || 0).getTime()
    return bTime - aTime
  })
  return list
})

const getInitials = (name) => {
  return name
    .split(' ')
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
}

const formatShortTime = (dateStr) => {
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return ''
  const now = new Date()
  const sameDay = date.toDateString() === now.toDateString()
  return sameDay
    ? date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' })
    : date.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit' })
}

const getMessageTime = (conv) => conv.lastMessageAt || conv.updatedAt

const openConversation = (id) => {
  router.push({ name: 'chat-dialog', params: { id } })
}

const refreshConversations = () => {
  fetchConversations()
}

const handleStorage = (event) => {
  if (event.key === pinnedKey) loadPinned()
  if (event.key === readKey) loadReadMap()
}

onMounted(() => {
  fetchConversations()
  loadPinned()
  loadReadMap()
  window.addEventListener('storage', handleStorage)
})

onBeforeUnmount(() => {
  window.removeEventListener('storage', handleStorage)
})
</script>
