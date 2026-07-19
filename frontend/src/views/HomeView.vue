<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const matieres = [
  { nom: 'Maths', icon: 'M4 4h16v16H4z', color: 'bg-blue-100 text-blue-600', cours: 24 },
  { nom: 'Physique', icon: 'M12 2v20M17 5l-10 14', color: 'bg-green-100 text-green-600', cours: 18 },
  { nom: 'SVT', icon: 'M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10', color: 'bg-emerald-100 text-emerald-600', cours: 15 },
  { nom: 'Fran�ais', icon: 'M4 6h16M4 12h16M4 18h7', color: 'bg-purple-100 text-purple-600', cours: 32 },
  { nom: 'Arabe', icon: 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7', color: 'bg-amber-100 text-amber-600', cours: 20 },
  { nom: 'Anglais', icon: 'M5 12h14M12 5v14', color: 'bg-red-100 text-red-600', cours: 28 }
]
</script>

<template>
  <div class="min-h-screen flex flex-col bg-slate-50">
    <!-- Hero Section -->
    <section class="bg-primary text-white py-20 px-4 text-center">
      <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
          ???? ???????? ????????? <br>
          <span class="text-primary-light">Apprends en darija et en fran�ais</span>
        </h1>
        <p class="text-lg md:text-xl mb-8 opacity-90">La premi�re plateforme de soutien scolaire adapt�e aux �l�ves marocains (Coll�ge & Lyc�e).</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <button @click="router.push('/cours')" class="px-8 py-3 bg-white text-primary font-bold rounded-lg shadow-lg hover:bg-gray-100 transition">Commencer � apprendre</button>
          <button @click="router.push('/souwel')" class="px-8 py-3 bg-accent text-white font-bold rounded-lg shadow-lg hover:bg-accent-light hover:text-accent transition">Poser une question � l'IA</button>
        </div>
      </div>
    </section>

    <!-- Stats Bar -->
    <section class="bg-white py-8 border-b">
      <div class="max-w-6xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div><p class="text-3xl font-bold text-primary">6M+</p><p class="text-gray-500 text-sm">�l�ves au Maroc</p></div>
        <div><p class="text-3xl font-bold text-primary">12</p><p class="text-gray-500 text-sm">Mati�res</p></div>
        <div><p class="text-3xl font-bold text-primary">500+</p><p class="text-gray-500 text-sm">Exercices</p></div>
        <div><p class="text-3xl font-bold text-primary">100%</p><p class="text-gray-500 text-sm">Mode Offline</p></div>
      </div>
    </section>

    <!-- Grille Mati�res -->
    <section class="py-16 px-4 max-w-6xl mx-auto flex-grow">
      <h2 class="text-2xl font-bold mb-8 text-center text-gray-800">Nos Mati�res</h2>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        <div v-for="mat in matieres" :key="mat.nom" @click="router.push('/cours?matiere=' + mat.nom)" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition cursor-pointer border border-gray-100 flex flex-col items-center text-center">
          <div :class="['p-4 rounded-full mb-4', mat.color]">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="mat.icon"></path></svg>
          </div>
          <h3 class="font-bold text-lg">{{ mat.nom }}</h3>
          <p class="text-sm text-gray-500">{{ mat.cours }} cours</p>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 text-center mt-auto">
      <p>Darsni � 2025 � Made in Morocco ????</p>
    </footer>
  </div>
</template>
