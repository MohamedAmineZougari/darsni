<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../utils/api'

const route = useRoute()
const router = useRouter()

const cours = ref([])
const loading = ref(true)
const error = ref(false)

const filters = ref({
  niveau: route.query.niveau || 'Tous',
  matiere: route.query.matiere || 'Toutes'
})

const fetchCours = async () => {
  loading.value = true
  error.value = false
  try {
    const params = {}
    if (filters.value.niveau !== 'Tous') params.niveau = filters.value.niveau
    if (filters.value.matiere !== 'Toutes') params.matiere = filters.value.matiere
    
    // On appelle la vraie API WordPress !
    cours.value = await api.getCours(params)
  } catch (e) {
    error.value = true
  } finally {
    loading.value = false
  }
}

onMounted(fetchCours)
watch(filters, fetchCours, { deep: true })
</script>

<template>
  <div class="max-w-6xl mx-auto px-4 py-8 flex flex-col md:flex-row gap-8">
    <aside class="w-full md:w-64 flex-shrink-0">
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-24">
        <h3 class="font-bold text-lg mb-4">Filtres</h3>
        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
          <select v-model="filters.niveau" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-gray-50">
            <option>Tous</option>
            <option>Collège</option>
            <option>Lycée</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
          <select v-model="filters.matiere" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-gray-50">
            <option>Toutes</option>
            <option>Maths</option>
            <option>Physique</option>
            <option>SVT</option>
            <option>Français</option>
          </select>
        </div>
      </div>
    </aside>

    <main class="flex-grow">
      <div v-if="loading" class="text-center py-12">Chargement...</div>
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div v-for="c in cours" :key="c.id" @click="router.push('/cours/' + c.id)" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition cursor-pointer border border-gray-100">
          <div class="flex justify-between items-start mb-4">
            <span class="bg-primary-light text-primary text-xs font-bold px-2 py-1 rounded">{{ c.matiere }}</span>
            <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">{{ c.niveau }}</span>
          </div>
          <h3 class="font-bold text-lg mb-2">{{ c.titre }}</h3>
          <p class="text-gray-500 text-sm mb-4">{{ c.description }}</p>
          <div class="text-xs text-gray-400">⏱ {{ c.duree_min }} min</div>
        </div>
      </div>
    </main>
  </div>
</template>