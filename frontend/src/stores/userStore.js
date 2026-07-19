import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useUserStore = defineStore('user', () => {
  const isPremium = ref(false)
  const userId = ref('guest')
  return { isPremium, userId }
})