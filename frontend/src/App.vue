<script setup>
import NavBar from './components/NavBar.vue'
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <NavBar />
    <main class="flex-grow">
      <router-view></router-view>
    </main>
  </div>
</template>
