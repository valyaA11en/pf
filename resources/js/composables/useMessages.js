import { ref, computed } from 'vue'
import { messagesAPI } from '../services/api'

const conversations = ref([])
const currentConversation = ref(null)
const messages = ref([])
const loading = ref(false)
const error = ref(null)
const lastMessageIds = new Map()
let pollTimer = null
let pollInFlight = false

export function useMessages() {
  // Fetch all conversations
  const fetchConversations = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await messagesAPI.getConversations()
      conversations.value = response.data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch conversations'
    } finally {
      loading.value = false
    }
  }

  // Fetch messages for conversation
  const fetchMessages = async (conversationId, { silent = false, afterId = null } = {}) => {
    if (!silent) {
      loading.value = true
    }
    error.value = null
    try {
      const params = {}
      if (afterId) params.after_id = afterId
      params.limit = silent ? 120 : 300

      const response = await messagesAPI.getMessages(conversationId, params)
      const incoming = response.data.data || []

      if (afterId) {
        if (incoming.length) {
          messages.value = [...messages.value, ...incoming]
        }
      } else {
        messages.value = incoming
      }

      const lastId = response.data.meta?.last_id ?? (messages.value[messages.value.length - 1]?.id)
      if (lastId) {
        lastMessageIds.set(conversationId, lastId)
      }

      const convo = conversations.value.find(c => c.id === conversationId)
      if (convo) {
        currentConversation.value = convo
        if (incoming.length) {
          const latest = incoming[incoming.length - 1]
          convo.lastMessage = latest.text
          convo.lastMessageId = latest.id
          convo.lastMessageAt = latest.created_at
        }
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch messages'
    } finally {
      if (!silent) {
        loading.value = false
      }
    }
  }

  const pollOnce = async (conversationId) => {
    if (pollInFlight) return
    if (document.visibilityState !== 'visible') return
    pollInFlight = true
    try {
      const afterId = lastMessageIds.get(conversationId)
      await fetchMessages(conversationId, { silent: true, afterId })
    } finally {
      pollInFlight = false
    }
  }

  const startPolling = (conversationId, interval = 5000) => {
    stopPolling()
    pollTimer = setInterval(() => {
      pollOnce(conversationId)
    }, interval)
  }

  const stopPolling = () => {
    if (pollTimer) {
      clearInterval(pollTimer)
      pollTimer = null
    }
  }

  // Send message
  const sendMessage = async (conversationId, text) => {
    loading.value = true
    error.value = null
    try {
      const response = await messagesAPI.sendMessage(conversationId, text)
      const msg = response.data.data
      messages.value.push(msg)
      lastMessageIds.set(conversationId, msg.id)
      const convo = conversations.value.find(c => c.id === conversationId)
      if (convo) {
        convo.lastMessage = msg.text
        convo.lastMessageId = msg.id
        convo.lastMessageAt = msg.created_at
      }
      return msg
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to send message'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  // Create new conversation
  const createConversation = async (participantId) => {
    loading.value = true
    error.value = null
    try {
      const response = await messagesAPI.createConversation(participantId)
      conversations.value.push(response.data.data)
      currentConversation.value = response.data.data
      messages.value = []
      return response.data.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create conversation'
      throw error.value
    } finally {
      loading.value = false
    }
  }

  // Select conversation
  const selectConversation = (conversationId) => {
    const convo = conversations.value.find(c => c.id === conversationId)
    if (convo) {
      currentConversation.value = convo
      fetchMessages(conversationId)
      startPolling(conversationId)
    }
  }

  return {
    conversations: computed(() => conversations.value),
    currentConversation: computed(() => currentConversation.value),
    messages: computed(() => messages.value),
    loading: computed(() => loading.value),
    error: computed(() => error.value),
    fetchConversations,
    fetchMessages,
    sendMessage,
    createConversation,
    selectConversation,
    startPolling,
    stopPolling,
  }
}
