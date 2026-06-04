<template>
  <div class="billetera-shell p-8 bg-[#f8f9fa] min-h-screen font-sans text-gray-800">
    
    <header class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 mb-8">
      <h1 class="text-[22px] font-bold text-[#b44512]">Billetera / Dashboard</h1>
      
      <div class="flex items-center gap-6 w-full lg:w-auto">
        <div class="relative w-full lg:w-[320px]">
          <svg class="w-4 h-4 text-gray-400 absolute left-4 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          <input v-model="searchQuery" type="text" placeholder="Buscar servicio, folio..." class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-full text-[13px] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#b44512]/20 focus:border-[#b44512]/40 transition-all">
        </div>
        
        <button class="relative text-gray-500 hover:text-gray-800 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
          <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-[#bd4a18] text-white text-[8px] font-bold flex items-center justify-center rounded-full border border-white">2</span>
        </button>

        <div class="flex items-center gap-3 border-l border-gray-200 pl-6 cursor-pointer">
          <span class="text-[13px] font-medium text-gray-600 hidden sm:block">Andrés López</span>
          <img src="https://ui-avatars.com/api/?name=Andres+Lopez&background=b44512&color=fff&bold=true" class="w-8 h-8 rounded-full shadow-sm border border-gray-100">
        </div>
      </div>
    </header>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
      
      <div class="xl:col-span-5 bg-white rounded-xl shadow-sm border border-gray-100 border-l-[6px] border-l-[#bd4a18] p-6 flex flex-col justify-between relative overflow-hidden">
        <div class="flex justify-between items-start">
          <div class="flex items-center gap-2 text-gray-500 text-[12px] font-bold uppercase tracking-wide">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Saldo Disponible
          </div>
          <span class="bg-green-50 text-green-600 text-[10px] px-2.5 py-1 rounded-full flex items-center gap-1.5 font-bold tracking-wider uppercase">
            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Live
          </span>
        </div>

        <div class="mt-4 mb-4">
          <h1 v-if="cargando" class="text-[28px] font-bold text-gray-400">Calculando...</h1>
          <h1 v-else class="text-[38px] font-black text-gray-900 tracking-tight leading-none mb-1">
            ${{ perfil.saldo_disponible ? perfil.saldo_disponible.toLocaleString('en-US', {minimumFractionDigits: 2}) : '0.00' }} 
            <span class="text-[18px] font-bold text-gray-400 ml-1">MXN</span>
          </h1>
          <p class="text-gray-500 text-[12px] font-medium">Listo para retirar a tu cuenta bancaria</p>
        </div>

        <div class="flex gap-3">
          <button @click="showWithdrawModal = true" class="bg-[#bd4a18] hover:bg-[#9c3a10] text-white px-5 py-2.5 rounded-md font-bold text-[12px] transition-colors shadow-sm">Retirar ganancias</button>
          <button class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-md font-bold text-[12px] transition-colors">Transferir a banco</button>
        </div>
      </div>

      <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-center">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-gray-50 rounded-lg flex items-center justify-center text-gray-500 border border-gray-100"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg></div>
            <div>
              <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Dinero en tránsito</p>
              <p class="text-[24px] font-black text-gray-900 leading-tight mt-0.5">$1,000.00</p>
              <p class="text-[10px] text-[#d97706] mt-1 font-bold">En proceso de liberación</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-center">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center text-[#bd4a18] border border-orange-100/50"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg></div>
            <div>
              <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Ganancias mensuales</p>
              <p class="text-[24px] font-black text-gray-900 leading-tight mt-0.5">$1,721.00 <span class="text-[12px] text-[#16a34a] ml-1">+28%</span></p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-center">
           <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 border border-blue-100/50"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
            <div>
              <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Clientes activos</p>
              <p class="text-[24px] font-black text-gray-900 leading-tight mt-0.5">18 <span class="text-[12px] text-[#16a34a] ml-1">+5</span></p>
            </div>
          </div>
        </div>
         <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-center">
           <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600 border border-green-100/50"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            <div>
              <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide">Completados</p>
              <p class="text-[24px] font-black text-gray-900 leading-tight mt-0.5">208 <span class="text-[12px] text-[#16a34a] ml-1">+15%</span></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
      
      <div class="xl:col-span-6 bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col">
        <div class="flex justify-between items-center mb-6">
          <h3 class="font-bold text-gray-900 text-[14px]">Crecimiento Mensual</h3>
          <select class="text-[11px] border border-gray-200 rounded-md px-2 py-1 text-gray-600 bg-gray-50 outline-none"><option>Ingresos (6M)</option></select>
        </div>
        <div class="relative flex-1 min-h-[140px] flex">
          <div class="relative flex-1 h-[140px]">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="absolute inset-0 w-full h-[140px] z-10">
              <defs>
                <linearGradient id="brandGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#bd4a18" stop-opacity="0.15"/>
                  <stop offset="100%" stop-color="#bd4a18" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0,95 C15,65 25,60 40,65 S55,30 65,55 S80,35 100,20 L100,100 L0,100 Z" fill="url(#brandGrad)" />
              <path d="M0,95 C15,65 25,60 40,65 S55,30 65,55 S80,35 100,20" fill="none" stroke="#bd4a18" stroke-width="3" stroke-linecap="round" />
            </svg>
          </div>
        </div>
      </div>

      <div class="xl:col-span-3 bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col">
         <div class="flex justify-between items-center mb-6">
          <h3 class="font-bold text-gray-900 text-[14px]">Semanales</h3>
        </div>
        <div class="relative flex-1 min-h-[140px] flex">
          <div class="relative flex-1 h-[140px] flex items-end justify-between gap-1.5">
            <div v-for="h in [45, 85, 65, 75, 50, 85, 35]" :key="h" :style="{ height: h + '%' }" :class="h === 75 ? 'bg-[#bd4a18]' : 'bg-[#e5e7eb]'" class="w-full rounded-t-[3px] z-10"></div>
          </div>
        </div>
      </div>

      <div class="xl:col-span-3 bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col items-center">
         <h3 class="font-bold text-gray-900 text-[14px] w-full text-left mb-4">Distribución</h3>
         <div class="relative w-28 h-28 mb-4 shrink-0">
            <svg viewBox="0 0 36 36" class="w-full h-full rotate-[-90deg]">
              <circle cx="18" cy="18" r="15" fill="none" stroke="#e5e7eb" stroke-width="4.5"></circle>
              <circle cx="18" cy="18" r="15" fill="none" stroke="#bd4a18" stroke-width="4.5" stroke-dasharray="40 100"></circle>
              <circle cx="18" cy="18" r="15" fill="none" stroke="#16a34a" stroke-width="4.5" stroke-dasharray="25 100" stroke-dashoffset="-40"></circle>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center"><span class="font-black text-[18px] text-gray-900">208</span></div>
         </div>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col">
      <div class="flex justify-between items-center p-5 border-b border-gray-100">
        <h3 class="font-bold text-gray-900 text-[14px]">Transacciones Recientes <span v-if="searchQuery" class="text-gray-400 font-normal ml-2">(Filtradas)</span></h3>
        <button class="flex items-center gap-1.5 px-3 py-1.5 border border-gray-200 rounded-md text-[12px] text-gray-700 hover:bg-gray-50 font-bold transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg> Filtros
        </button>
      </div>

      <div class="overflow-x-auto flex-1">
        <table class="w-full text-left text-[12px] text-gray-700 border-collapse">
          <thead class="bg-gray-50/80 text-gray-500 uppercase tracking-wider font-bold">
            <tr>
              <th class="py-4 px-6">Folio / Cliente</th>
              <th class="py-4 px-6">Servicio</th>
              <th class="py-4 px-6">Fecha</th>
              <th class="py-4 px-6">Estado</th>
              <th class="py-4 px-6 text-right">Monto</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="tx in filteredTransactions" :key="tx.folio" class="hover:bg-gray-50/50 transition-colors">
              <td class="py-3 px-6">
                <div class="flex items-center gap-3">
                  <img :src="`https://ui-avatars.com/api/?name=${tx.cliente.replace(' ', '+')}&background=random`" class="w-8 h-8 rounded-full">
                  <div>
                    <p class="font-bold text-gray-900 text-[13px]">{{ tx.cliente }}</p>
                    <p class="text-[11px] text-gray-500">{{ tx.folio }}</p>
                  </div>
                </div>
              </td>
              <td class="py-3 px-6 font-medium">{{ tx.servicio }}</td>
              <td class="py-3 px-6">{{ tx.fecha }}</td>
              <td class="py-3 px-6">
                <span :class="getBadgeClass(tx.estado)" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                  {{ tx.estado }}
                </span>
              </td>
              <td class="py-3 px-6 text-right font-bold text-gray-900 text-[13px]">{{ tx.monto }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="showWithdrawModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-xl w-full max-w-md shadow-2xl overflow-hidden flex flex-col">
        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
          <h3 class="font-bold text-gray-900 text-[15px]">Retirar Ganancias</h3>
          <button @click="showWithdrawModal = false" class="text-gray-400 hover:text-gray-800"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <div class="p-6 flex-1 space-y-6">
          <div>
            <label class="block text-[12px] font-bold text-gray-700 mb-2">Monto a retirar (MXN)</label>
            <input v-model="withdrawAmount" type="number" placeholder="$ 0.00" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-md text-sm focus:outline-none focus:border-[#bd4a18] focus:ring-1 focus:ring-[#bd4a18] font-bold text-gray-900">
          </div>
        </div>
        <div class="p-5 border-t border-gray-100 bg-gray-50 flex gap-3">
          <button @click="showWithdrawModal = false" class="flex-1 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-md font-bold text-[12px]">Cancelar</button>
          <button @click="showWithdrawModal = false" class="flex-1 py-2.5 bg-[#bd4a18] text-white rounded-md font-bold text-[12px]">Confirmar Retiro</button>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const searchQuery = ref('')
const showWithdrawModal = ref(false)
const withdrawAmount = ref('')

// Variables reactivas vacías que se llenarán con la base de datos
const perfil = ref({})
const transacciones = ref([])
const cargando = ref(true)

// Llamada a la API
const cargarBilletera = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    perfil.value = respuesta.data.perfil
    
    // Mapeamos los datos de Mongo para que coincidan con tu tabla
    transacciones.value = respuesta.data.transacciones.map(tx => ({
      folio: tx.folio_servicio,
      cliente: tx.cliente,
      servicio: tx.servicio,
      fecha: tx.fecha_transaccion,
      estado: tx.estado,
      monto: `$${tx.monto.toFixed(2)}`
    }))
  } catch (error) {
    console.error("Error al cargar la billetera:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarBilletera()
})

const filteredTransactions = computed(() => {
  if (!searchQuery.value) return transacciones.value
  const query = searchQuery.value.toLowerCase()
  return transacciones.value.filter(tx => 
    tx.folio.toLowerCase().includes(query) ||
    tx.cliente.toLowerCase().includes(query) ||
    tx.servicio.toLowerCase().includes(query)
  )
})

const getBadgeClass = (estatus) => {
  if (!estatus) return 'bg-gray-100 text-gray-600'
  const statusLower = estatus.toLowerCase()
  if (statusLower === 'completado') return 'bg-[#dcfce7] text-[#16a34a]'
  if (statusLower === 'pendiente') return 'bg-[#ffedd5] text-[#d97706]'
  if (statusLower === 'cancelado') return 'bg-[#fee2e2] text-[#dc2626]'
  return 'bg-gray-100 text-gray-600'
}
</script>

<style scoped>
/* Billetera: ensure readable colors and solid cards */
.billetera-shell { color: #2b2118 !important; }
.billetera-shell .bg-white { background: #fff !important; }
.billetera-shell .bg-white, .billetera-shell .bg-white * { color: #2b2118 !important; }
.billetera-shell .text-gray-900 { color: #2b2118 !important; }
</style>