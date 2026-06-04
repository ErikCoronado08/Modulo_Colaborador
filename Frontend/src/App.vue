<script setup>
import { computed, ref, onMounted } from 'vue'
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const showShell = computed(() => 
  !['login', 'register', 'documentacion', 'espera-aprobacion'].includes(route.name))

// Variables para guardar lo que llegue de MongoDB
const perfil = ref(null)
const cargando = ref(true)

// Función que llama a tu API en Laravel
const cargarDatosPerfil = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    perfil.value = respuesta.data.perfil
  } catch (error) {
    console.error("Error conectando con la API:", error)
  } finally {
    cargando.value = false
  }
}

// Se ejecuta solito al cargar la página
onMounted(() => {
  cargarDatosPerfil()
})

const logout = () => {
  localStorage.removeItem('authenticated')
  router.push({ name: 'login' })
}
</script>

<template>
  <div v-if="showShell" class="flex min-h-screen bg-gray-50 font-sans text-gray-800">
    
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between flex-shrink-0">
      
      <div>
        <div class="h-20 flex items-center px-6 border-b border-gray-100">
  <div class="flex items-center gap-2">
    
    <img src="./assets/Logo1.png" alt="Logo JobHub" class="w-10 h-10 object-contain" />
    
    <div>
      <div class="font-black text-xl text-gray-900 tracking-tight">JobHub</div>
      <div class="text-[9px] font-bold text-gray-400 tracking-widest uppercase mt-0.5">Portal del Colaborador</div>
    </div>
  </div>
</div>

        <nav class="p-4 space-y-1">
          <RouterLink to="/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Inicio
          </RouterLink>

          <RouterLink to="/servicios" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            Servicios
          </RouterLink>

          <RouterLink to="/agenda" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Agenda
          </RouterLink>

           <RouterLink to="/mensajes" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            Mensajes
          </RouterLink>

           <RouterLink to="/perfil" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Perfil
          </RouterLink>

          <RouterLink to="/billetera" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            Billetera
          </RouterLink>

          <RouterLink to="/historial-servicios" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            Historial
          </RouterLink>

          <RouterLink to="/detalle-liquidacion" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-[#C85F10] transition-colors" exact-active-class="bg-[#C85F10] text-white shadow-md shadow-orange-500/20 hover:bg-[#C85F10] hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Liquidación
          </RouterLink>
        </nav>
      </div>

      <div class="p-6">
        <button @click="logout" class="flex items-center gap-3 w-full px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
          Cerrar sesión
        </button>
      </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
      
      <header class="h-20 bg-white border-b border-gray-200 px-8 flex justify-between items-center shrink-0">
        
        <div class="relative w-96">
          <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          <input type="search" placeholder="Buscar servicios, clientes, ubicaciones..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-1 focus:ring-[#C85F10]/50 transition-shadow">
        </div>

        <div class="flex items-center gap-6">
          
          <div class="flex items-center gap-2 text-sm font-bold text-gray-600 mr-2">
            Disponibilidad
            <div class="w-10 h-6 bg-[#C85F10] rounded-full relative cursor-pointer shadow-inner">
              <div class="w-4 h-4 bg-white rounded-full absolute right-1 top-1 shadow-sm"></div>
            </div>
          </div>

          <div v-if="cargando" class="text-sm font-bold text-gray-500">
            Cargando perfil...
          </div>
          
          <div v-else class="flex items-center gap-3 pl-6 border-l border-gray-200">
            <div class="text-right hidden sm:block">
              <div class="text-sm font-bold text-gray-800">{{ perfil.nombre_completo }}</div>
              <div class="text-[10px] font-bold text-[#C85F10] uppercase tracking-wide">Nivel {{ perfil.nivel }}</div>
            </div>
            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center font-bold text-[#C85F10] border border-orange-200">
              {{ perfil.nombre_completo.charAt(0) }}
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto p-8 bg-gray-50">
        <RouterView />
      </main>

    </div>
  </div>

  <div v-else class="min-h-screen bg-gray-50 grid place-items-center p-8">
    <RouterView />
  </div>
</template>

<style>
body {
  background-color: #f9fafb;
}
</style>