<script setup>
import { ref } from 'vue'

const isMobileMenuOpen = ref(false)
const isPremiumModalOpen = ref(false)

const links = [
  { path: '/', name: 'Accueil' },
  { path: '/cours', name: 'Cours' },
  { path: '/exercices', name: 'Exercices' },
  { path: '/annales', name: 'Annales' },
  { path: '/souwel', name: 'Souwel IA' }
]
</script>

<template>
  <header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
      <!-- Logo -->
      <router-link to="/" class="text-2xl font-bold text-primary tracking-tight">
        Darsni <span class="text-sm font-normal text-gray-500">دارسني</span>
      </router-link>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex gap-6 items-center">
        <router-link 
          v-for="link in links" :key="link.path" :to="link.path"
          class="text-gray-600 font-medium hover:text-primary transition px-2 py-1"
          active-class="text-primary border-b-2 border-primary"
        >
          {{ link.name }}
        </router-link>
        
        <button @click="isPremiumModalOpen = true" class="bg-amber-500 text-white font-bold px-4 py-2 rounded shadow hover:bg-amber-600 transition">
          Premium 29 MAD
        </button>
      </nav>

      <!-- Mobile Hamburger -->
      <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="md:hidden text-gray-600 p-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
      </button>
    </div>

    <!-- Mobile Menu Drawer -->
    <div v-if="isMobileMenuOpen" class="md:hidden bg-white border-b border-gray-100 p-4 flex flex-col gap-4">
      <router-link 
        v-for="link in links" :key="link.path" :to="link.path"
        @click="isMobileMenuOpen = false"
        class="text-gray-700 font-medium block py-2 border-b border-gray-50"
        active-class="text-primary font-bold"
      >
        {{ link.name }}
      </router-link>
      <button @click="isPremiumModalOpen = true" class="bg-amber-500 text-white font-bold px-4 py-3 rounded mt-2 text-center">
        Passer Premium (29 MAD)
      </button>
    </div>

    <!-- Simple Premium Modal -->
    <div v-if="isPremiumModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[100] px-4">
      <div class="bg-white p-8 rounded-xl max-w-sm w-full text-center">
        <h3 class="text-2xl font-bold mb-4 text-amber-500">Darsni Premium 🚀</h3>
        <p class="text-gray-600 mb-6">Débloque tous les cours, exercices illimités et requêtes IA sans limite pour seulement 29 MAD / mois.</p>
        <button class="w-full bg-amber-500 text-white font-bold py-3 rounded-lg mb-3">S'abonner maintenant</button>
        <button @click="isPremiumModalOpen = false" class="text-gray-500 text-sm hover:underline">Plus tard</button>
      </div>
    </div>
  </header>
</template>