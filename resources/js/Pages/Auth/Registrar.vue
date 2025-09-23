<script setup>
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const name = ref('')
const email = ref('')
const password = ref('')
const phone = ref('')
const acceptedTerms = ref(false)

const registrar = () => {
    if (!acceptedTerms.value) {
        alert('Você precisa aceitar os termos de uso.')
        return
    }

    Inertia.post('/api/auth/registrar', {
        name: name.value,
        email: email.value,
        password: password.value,
        phone: phone.value,
    })
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('/images/bg_registrar.jpg')">
    <div class="bg-black/80 p-10 rounded-xl w-full max-w-md text-white">
      <h1 class="text-3xl font-bold mb-2 text-center">CRIE SUA CONTA</h1>
      <p class="text-center mb-6 text-gray-300">Preencha os dados abaixo para criar sua conta</p>

      <div class="space-y-4">
        <input v-model="name" type="text" placeholder="Digite seu nome completo" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />
        <input v-model="email" type="email" placeholder="Digite seu email" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />
        <input v-model="password" type="password" placeholder="Digite uma senha segura" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />
        <input v-model="phone" type="text" placeholder="Digite seu telefone" class="w-full p-3 rounded bg-gray-800 placeholder-gray-400" />

        <label class="flex items-center space-x-2 text-gray-300">
          <input type="checkbox" v-model="acceptedTerms" class="rounded" />
          <span>Li e aceito os <a href="#" class="text-green-400 underline">termos de uso</a> e a <a href="#" class="text-green-400 underline">política de privacidade</a></span>
        </label>

        <button @click="register" class="w-full py-3 bg-green-500 rounded font-bold hover:bg-green-600 transition">
          Criar Conta
        </button>
      </div>
    </div>
  </div>
</template>
