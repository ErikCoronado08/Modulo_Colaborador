<template>
  <div class="historial-shell p-8 bg-[#f8f9fa] min-h-screen font-sans text-gray-800">
    
    <header class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 mb-4">
      <h1 class="text-[22px] font-bold text-[#b44512]">Historial de Servicios</h1>
      
      <div class="flex items-center gap-6 w-full lg:w-auto">
        <div class="relative w-full lg:w-[320px]">
          <svg class="w-4 h-4 text-gray-400 absolute left-4 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          <input v-model="searchQuery" type="text" placeholder="Buscar servicio, cliente..." class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-full text-[13px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#b44512]/20 focus:border-[#b44512]/40 transition-all">
        </div>
        
        <button class="relative text-gray-500 hover:text-gray-800 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        </button>

        <div class="flex items-center gap-3 border-l border-gray-200 pl-6 cursor-pointer">
          <span class="text-[13px] font-medium text-gray-600 hidden sm:block">Andrés López</span>
          <img src="https://ui-avatars.com/api/?name=Andres+Lopez&background=b44512&color=fff&bold=true" class="w-8 h-8 rounded-full shadow-sm border border-gray-100">
        </div>
      </div>
    </header>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <p class="text-[13px] text-gray-500 font-medium">Administre la información, documentación y estado de los servicios de la plataforma.</p>
      <button class="bg-[#bd4a18] hover:bg-[#9c3a10] text-white px-5 py-2.5 rounded-md font-bold text-[13px] flex items-center gap-2 shadow-md transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Registrar cobro
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
      
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-[6px] border-l-[#bd4a18] p-5 flex flex-col justify-between relative">
        <div class="absolute top-4 right-4 bg-green-50 text-green-600 text-[10px] font-bold px-2 py-0.5 rounded-full">+12%</div>
        <div class="w-8 h-8 bg-orange-50 text-[#bd4a18] rounded-md flex items-center justify-center mb-3">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
        </div>
        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Servicios Activos</p>
        <p class="text-[28px] font-black text-gray-900 leading-none mt-1">1,248</p>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-[6px] border-l-[#d97706] p-5 flex flex-col justify-between relative">
        <div class="absolute top-4 right-4 text-[#d97706] text-[10px] font-bold px-2 py-0.5">24 urgentes</div>
        <div class="w-8 h-8 bg-amber-50 text-[#d97706] rounded-md flex items-center justify-center mb-3">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Pendientes de Cobro</p>
        <p class="text-[28px] font-black text-gray-900 leading-none mt-1">86</p>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-[6px] border-l-[#dc2626] p-5 flex flex-col justify-between relative">
        <div class="absolute top-4 right-4 bg-red-50 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded-full">-2%</div>
        <div class="w-8 h-8 bg-red-50 text-[#dc2626] rounded-md flex items-center justify-center mb-3">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
        </div>
        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Cancelados</p>
        <p class="text-[28px] font-black text-gray-900 leading-none mt-1">12</p>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-[6px] border-l-[#9ca3af] p-5 flex flex-col justify-between">
        <div class="w-8 h-8 bg-gray-100 text-gray-500 rounded-md flex items-center justify-center mb-3">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Sin Calificar</p>
        <p class="text-[28px] font-black text-gray-900 leading-none mt-1">45</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative">
      
      <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2">
            <span class="text-[13px] text-gray-500 font-medium">Estado:</span>
            <select class="text-[13px] font-bold text-gray-700 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5 focus:outline-none">
              <option>Todos</option>
            </select>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[13px] text-gray-500 font-medium">Método:</span>
            <select class="text-[13px] font-bold text-gray-700 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5 focus:outline-none">
              <option>Todos</option>
            </select>
          </div>
        </div>
        <div class="flex items-center gap-4">
          <button class="flex items-center gap-1.5 text-[13px] font-bold text-[#bd4a18] hover:underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Exportar
          </button>
          <button class="flex items-center gap-1.5 text-[13px] font-bold text-gray-700 hover:text-gray-900">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
            Más filtros
          </button>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="text-[11px] text-gray-500 font-bold bg-white border-b border-gray-100 uppercase tracking-wider">
              <th class="px-6 py-4">Servicio / Cliente</th>
              <th class="px-6 py-4">Método</th>
              <th class="px-6 py-4">Estado</th>
              <th class="px-6 py-4">Monto</th>
              <th class="px-6 py-4">Registro</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-if="cargando">
              <td colspan="5" class="py-12 text-center text-[#bd4a18] font-bold text-[13px] animate-pulse">
                Cargando servicios...
              </td>
            </tr>

            <tr v-else v-for="fila in filteredServicios" :key="fila.folio" class="hover:bg-gray-50/50 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <img :src="`https://ui-avatars.com/api/?name=${fila.cliente.replace(' ', '+')}&background=random`" class="w-10 h-10 rounded-full shadow-sm">
                  <div>
                    <p class="font-bold text-[13px] text-gray-900">{{ fila.cliente }}</p>
                    <p class="text-[11px] text-gray-500 font-medium">{{ fila.servicio }} - {{ fila.folio }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <p class="text-[13px] text-gray-700 font-medium">{{ fila.metodo }}</p>
              </td>
              <td class="px-6 py-4">
                <span :class="getBadgeClass(fila.estatus)" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                  {{ fila.estatus }}
                </span>
              </td>
              <td class="px-6 py-4">
                <p class="text-[13px] font-bold text-gray-900">{{ fila.monto }}</p>
              </td>
              <td class="px-6 py-4">
                <p class="text-[13px] text-gray-600 font-medium">{{ fila.fecha }}</p>
              </td>
            </tr>
            
            <tr v-if="!cargando && filteredServicios.length === 0">
              <td colspan="5" class="py-12 text-center text-gray-400 font-medium text-[13px]">
                No hay resultados para "{{ searchQuery }}"
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 bg-white flex justify-between items-center border-t border-gray-100">
        <span class="text-[12px] text-gray-500 font-medium">Mostrando {{ filteredServicios.length }} de 1,248 servicios</span>
        <div class="flex items-center gap-1 text-[12px]">
          <button class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-500 font-bold">&lt;</button>
          <button class="w-7 h-7 flex items-center justify-center rounded-md bg-[#bd4a18] text-white font-bold shadow-sm">1</button>
          <button class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-700 font-bold">2</button>
          <button class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-700 font-bold">3</button>
          <span class="px-1 text-gray-400">...</span>
          <button class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-700 font-bold">48</button>
          <button class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-500 font-bold">&gt;</button>
        </div>
      </div>
    </div>

    <button class="fixed bottom-8 right-8 w-14 h-14 bg-[#bd4a18] hover:bg-[#9c3a10] text-white rounded-full flex items-center justify-center shadow-lg shadow-orange-900/30 transition-transform hover:scale-105 active:scale-95">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
    </button>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const searchQuery = ref('')
const servicios = ref([])
const cargando = ref(true)

// Función para obtener los servicios desde Laravel
const cargarHistorial = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    
    // Mapeamos los datos de Mongo para la tabla
    servicios.value = respuesta.data.servicios.map(s => {
      // Formatear la fecha para que se vea como "15/06/2026"
      const fechaObj = new Date(s.fecha)
      const fechaFormateada = fechaObj.toLocaleDateString('es-MX', {
        day: '2-digit', month: '2-digit', year: 'numeric'
      })

      return {
        folio: s.folio,
        cliente: s.cliente,
        servicio: s.servicio,
        fecha: fechaFormateada,
        estatus: s.estatus,
        metodo: s.metodo_pago,
        monto: `$${s.monto.toLocaleString('en-US', {minimumFractionDigits: 2})}`
      }
    })
  } catch (error) {
    console.error("Error al cargar el historial:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarHistorial()
})

const filteredServicios = computed(() => {
  if (!searchQuery.value) return servicios.value
  const query = searchQuery.value.toLowerCase()
  return servicios.value.filter(s => 
    s.folio.toLowerCase().includes(query) ||
    s.cliente.toLowerCase().includes(query) ||
    s.servicio.toLowerCase().includes(query) ||
    s.estatus.toLowerCase().includes(query)
  )
})

const getBadgeClass = (estatus) => {
  if (!estatus) return 'bg-gray-100 text-gray-600'
  const statusLower = estatus.toLowerCase()
  if (statusLower === 'completado' || statusLower === 'activo') return 'bg-[#dcfce7] text-[#16a34a]' 
  if (statusLower === 'pendiente') return 'bg-[#ffedd5] text-[#d97706]' 
  if (statusLower === 'cancelado' || statusLower === 'suspendido') return 'bg-[#fee2e2] text-[#dc2626]' 
  if (statusLower === 'verificado') return 'bg-[#dbeafe] text-[#2563eb]' 
  return 'bg-gray-100 text-gray-600'
}
</script>

<style scoped>
/* HistorialServicios: readable colors and solid backgrounds */
.historial-shell { color: #2b2118 !important; }
.historial-shell .bg-white { background: #fff !important; }
.historial-shell .bg-white, .historial-shell .bg-white * { color: #2b2118 !important; }
.historial-shell .text-gray-900 { color: #2b2118 !important; }
</style>