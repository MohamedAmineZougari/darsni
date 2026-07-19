import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useProgressionStore = defineStore('progression', () => {
  const coursVus = ref(new Set())
  const marquerCours = (id) => {
    coursVus.value.has(id) ? coursVus.value.delete(id) : coursVus.value.add(id)
  }
  return { coursVus, marquerCours }
})