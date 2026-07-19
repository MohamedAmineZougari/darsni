<script setup>
import { ref } from 'vue'

const messages = ref([{ role: 'ia', content: 'Salam ! Ana Souwel, l\'assistant dialek. Kifash n9der n3awnek lyouma ?' }])
const input = ref('')

const send = () => {
  if (!input.value.trim()) return
  messages.value.push({ role: 'user', content: input.value })
  input.value = ''
  setTimeout(() => {
    messages.value.push({ role: 'ia', content: 'Je suis connecté, mais j\'attends que l\'API Gemini soit configurée côté WordPress !' })
  }, 1000)
}
</script>

<template>
  <div class="max-w-3xl mx-auto px-4 py-8 flex flex-col h-[calc(100vh-80px)]">
    <div class="text-center mb-6">
      <h1 class="text-3xl font-bold text-primary flex items-center justify-center gap-2">
        <span class="text-4xl">🤖</span> Souwel سوّل
      </h1>
      <p class="text-gray-500">Ton tuteur IA intelligent</p>
    </div>

    <div class="flex-grow bg-white rounded-xl shadow-sm border border-gray-100 p-4 overflow-y-auto mb-4 flex flex-col gap-4">
      <div v-for="(msg, i) in messages" :key="i" :class="['max-w-[85%] rounded-2xl p-4', msg.role === 'user' ? 'bg-primary text-white self-end rounded-br-sm' : 'bg-gray-100 text-gray-800 self-start rounded-bl-sm']">
        {{ msg.content }}
      </div>
    </div>

    <form @submit.prevent="send" class="flex gap-2">
      <input v-model="input" type="text" placeholder="Pose ta question ici..." class="flex-grow border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary shadow-sm" />
      <button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">Envoyer</button>
    </form>
  </div>
</template>