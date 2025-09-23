<script setup>
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const email = ref('')
const password = ref('')

const login = () => {
    Inertia.post('/api/auth/login', {
        email: email.value,
        password: password.value,
    })
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('images/bg_registrar.jpg')">
    <div class="bg-black/80 p-10 rounded-xl w-full max-w-md text-white">
      <h1 class="text-3xl font-bold mb-2 text-center">ENTRAR</h1>
      <p class="text-center mb-6 text-gray-300">Digite seus dados para acessar sua conta</p>

      <div class="space-y-4">
        <input v-model="email" type="email" placeholder="Digite seu email" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />
        <input v-model="password" type="password" placeholder="Digite sua senha" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />

        <a href="/esqueci-senha" class="text-green-400 text-sm underline hover:text-green-500 block text-right">
          Esqueci minha senha
        </a>

        <button @click="login" class="w-full py-3 bg-green-500 rounded font-bold hover:bg-green-600 transition">
          Entrar
        </button>

        <p class="text-gray-300 text-center mt-4">
          Não tem uma conta? 
          <a href="/registrar" class="text-green-400 underline hover:text-green-500">Crie aqui</a>
        </p>
      </div>
    </div>
  </div>
</template>
