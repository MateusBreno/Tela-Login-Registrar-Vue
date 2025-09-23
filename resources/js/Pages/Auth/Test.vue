<script setup>
import { ref } from 'vue'

const contador = ref(0)
</script>

<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Vue está funcionando! 🎉</h1>
    <p>Contador: {{ contador }}</p>
    <button @click="contador++" class="bg-blue-500 text-white px-4 py-2 rounded mt-2">
      Aumentar
    </button>
  </div>
</template>
