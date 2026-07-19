<script setup>
import { ref } from 'vue'

const annales = ref([
  { id: 1, annee: 2024, matiere: 'Maths', region: 'Casablanca-Settat', duree_minutes: 180, nb_exercices: 4 },
  { id: 2, annee: 2023, matiere: 'SVT', region: 'Marrakech-Safi', duree_minutes: 120, nb_exercices: 3 }
])

const simulateExam = () => alert('Le mode simulation de timer sera bientôt disponible !')
</script>

<template>
  <div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-2">Annales du BAC</h1>
    <p class="text-gray-500 mb-8">Entraîne-toi avec les examens nationaux et régionaux des années précédentes.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="a in annales" :key="a.id" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col h-full">
        <div class="flex justify-between items-start mb-4">
          <span class="bg-primary text-white text-xs font-bold px-2 py-1 rounded">{{ a.annee }}</span>
          <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">{{ a.region }}</span>
        </div>
        <h3 class="font-bold text-xl mb-1">{{ a.matiere }}</h3>
        <p class="text-sm text-gray-500 mb-6">{{ a.nb_exercices }} exercices • {{ a.duree_minutes }} minutes</p>
        
        <div class="mt-auto flex flex-col gap-2">
          <button @click="simulateExam" class="w-full bg-accent text-white font-medium py-2 rounded hover:bg-accent-light hover:text-accent transition">
            Simuler l'examen
          </button>
        </div>
      </div>
    </div>
  </div>
</template>