<script setup>
import { ref } from 'vue'

const score = ref(0)
const finished = ref(false)

const finish = () => finished.value = true
const reset = () => { score.value = 0; finished.value = false }
</script>

<template>
  <div class="max-w-3xl mx-auto px-4 py-12">
    <div v-if="finished" class="bg-white p-8 rounded-xl shadow-lg text-center border border-gray-100">
      <div class="text-6xl mb-4">🎉</div>
      <h2 class="text-3xl font-bold mb-2">Exercice terminé !</h2>
      <button @click="reset" class="mt-4 bg-primary text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">Réessayer</button>
    </div>

    <div v-else class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-gray-100">
      <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-8">Exemple de QCM</h2>
      <p class="mb-4">Ceci est un composant d'exercice en attente de l'API WordPress.</p>
      <button @click="finish" class="bg-accent text-white px-6 py-2 rounded font-bold hover:bg-accent-light hover:text-accent transition">Terminer l'exercice</button>
    </div>
  </div>
</template>