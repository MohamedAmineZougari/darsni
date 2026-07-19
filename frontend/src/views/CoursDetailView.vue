<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useProgressionStore } from '../stores/progressionStore'

const router = useRouter()
const store = useProgressionStore()
const lang = ref('fr')

const cours = ref({
  id: 1,
  titre: 'Les équations du premier degré',
  matiere: 'Maths',
  niveau: '3e Collège',
  contenu_fr: '<p>Une équation du premier degré est de la forme <strong>ax + b = 0</strong>.</p>',
  contenu_darija: '<p>المعادلة من الدرجة الأولى فيها متغير واحد x. باش تحلها، خاصك تعزل x على حدة.</p>'
})
</script>

<template>
  <div class="max-w-4xl mx-auto px-4 py-8 pb-24 relative">
    <nav class="text-sm text-gray-500 mb-6">
      <span @click="router.push('/cours')" class="cursor-pointer hover:text-primary">{{ cours.matiere }}</span> &gt;
      <span>{{ cours.niveau }}</span>
    </nav>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
      <h1 class="text-3xl font-bold text-gray-800">{{ cours.titre }}</h1>
      <div class="flex items-center bg-gray-100 rounded-lg p-1">
        <button @click="lang = 'fr'" :class="['px-4 py-1 rounded-md text-sm font-medium transition', lang === 'fr' ? 'bg-white shadow text-primary' : 'text-gray-500']">Français 🇫🇷</button>
        <button @click="lang = 'darija'" :class="['px-4 py-1 rounded-md text-sm font-medium transition', lang === 'darija' ? 'bg-white shadow text-primary' : 'text-gray-500']">Darija 🇲🇦</button>
      </div>
    </div>

    <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-gray-100 prose max-w-none mb-8" 
         v-html="lang === 'fr' ? cours.contenu_fr : cours.contenu_darija">
    </div>

    <div class="flex gap-4 justify-center">
      <button @click="store.marquerCours(cours.id)" class="text-accent font-bold px-4 py-2 hover:bg-accent-light rounded transition">
        {{ store.coursVus.has(cours.id) ? '✅ Marqué comme lu' : 'Marquer comme lu' }}
      </button>
    </div>
  </div>
</template>