<template>
  <div class="detail-shell p-8 bg-[#f8f9fa] min-h-screen font-sans text-gray-800">
    
    <!-- HEADER -->
    <header class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 mb-6">
      <div class="flex items-center gap-2 text-[12px] font-medium text-gray-500 uppercase tracking-wider">
        <span class="hover:text-[#bd4a18] cursor-pointer">Servicios</span> / 
        <span class="hover:text-[#bd4a18] cursor-pointer">Liquidaciones</span> / 
        <span class="text-[#bd4a18] font-bold">JB-1001</span>
      </div>
      
      <div class="flex items-center gap-6 w-full lg:w-auto">
        <button class="relative text-gray-500 hover:text-gray-800 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        </button>
        <div class="flex items-center gap-3 border-l border-gray-200 pl-6 cursor-pointer">
          <span class="text-[13px] font-medium text-gray-600 hidden sm:block">Andrés López</span>
          <img src="https://ui-avatars.com/api/?name=Andres+Lopez&background=b44512&color=fff&bold=true" class="w-8 h-8 rounded-full shadow-sm border border-gray-100">
        </div>
      </div>
    </header>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
      <div>
        <h1 class="text-[26px] font-bold text-gray-900">Detalle de Liquidación</h1>
        <p class="text-gray-500 text-[13px] font-medium mt-0.5">Información detallada sobre el cobro y transferencia del servicio.</p>
      </div>
      <div class="flex gap-3">
        <span class="bg-[#dcfce7] text-[#16a34a] px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider flex items-center gap-1.5">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg> Completada
        </span>
      </div>
    </div>

    <!-- NUEVO GRID ESTRUCTURADO (8 Columnas Izquierda / 4 Columnas Derecha) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      
      <!-- ================== COLUMNA IZQUIERDA (Contenido Principal) ================== -->
      <div class="lg:col-span-8 flex flex-col gap-6">
        
        <!-- Resumen Financiero -->
        <div v-if="cargando" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center text-[#bd4a18] font-bold animate-pulse">
          Cargando detalle financiero...
        </div>

        <div v-else-if="liquidacion" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
          <h3 class="font-bold text-gray-900 mb-5 text-[14px]">Resumen Financiero: {{ liquidacion.folio_servicio }}</h3>
          <div class="flex flex-col md:flex-row gap-6">
            <!-- Desglose -->
            <div class="flex-1 space-y-3 text-[13px]">
              <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-500 font-medium">Monto Bruto</span>
                <span class="font-bold text-gray-900">${{ liquidacion.desgloses?.monto_bruto?.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-500 font-medium">Comisión de Plataforma</span>
                <span class="font-bold text-[#dc2626]">-${{ liquidacion.desgloses?.comision?.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between py-2">
                <span class="text-gray-500 font-medium">Impuestos retenidos</span>
                <span class="font-bold text-[#dc2626]">-${{ liquidacion.desgloses?.impuestos?.toFixed(2) }}</span>
              </div>
            </div>
            <!-- Caja de Ganancia Neta -->
            <div class="md:w-[240px] bg-gray-50 rounded-lg p-5 flex flex-col justify-center border border-gray-100 border-l-[4px] border-l-[#bd4a18]">
              <span class="font-bold text-gray-900 text-[13px] mb-1">Ganancia Neta a Transferir</span>
              <span class="text-[26px] font-black text-[#bd4a18] leading-tight">${{ liquidacion.monto?.toFixed(2) }} <span class="text-[13px] font-bold">MXN</span></span>
            </div>
          </div>
        </div>

        <!-- Grid Interno: Cronograma y Notas (Comparten fila) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Línea de Tiempo -->
          <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
             <h3 class="font-bold text-gray-900 mb-5 text-[14px]">Línea de Tiempo</h3>
             <div class="space-y-5 relative">
               <div class="absolute left-[7px] top-2 bottom-2 w-px bg-gray-200"></div>
               <div v-for="paso in cronograma" :key="paso.titulo" class="flex items-start gap-4 relative z-10">
                 <div class="w-4 h-4 rounded-full mt-0.5 border-2 border-white ring-1 shadow-sm" :class="paso.completado ? 'bg-[#bd4a18] ring-[#bd4a18]' : 'bg-gray-100 ring-gray-300'"></div>
                 <div>
                   <p class="text-[13px] font-bold text-gray-900 leading-none">{{ paso.titulo }}</p>
                   <p class="text-[11px] text-gray-500 mt-1.5">{{ paso.fecha }}</p>
                 </div>
               </div>
             </div>
          </div>

          <!-- Anotaciones -->
          <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex flex-col">
            <div class="flex justify-between items-center mb-4">
              <h3 class="font-bold text-gray-900 text-[14px]">Anotaciones</h3>
              <button @click="guardarNotas" class="text-[11px] font-bold text-white bg-[#bd4a18] px-3 py-1.5 rounded-md hover:bg-[#9c3a10] transition-colors">Guardar</button>
            </div>
            <textarea v-model="notas" class="flex-1 w-full p-3 bg-gray-50 rounded-lg text-[13px] border border-gray-200 focus:outline-none focus:border-[#bd4a18] focus:ring-1 focus:ring-[#bd4a18] transition-all resize-none" placeholder="Escribe comentarios internos sobre el servicio..."></textarea>
          </div>

        </div>
      </div>

      <!-- ================== COLUMNA DERECHA (Sidebar Metadata) ================== -->
      <div class="lg:col-span-4 flex flex-col gap-6">
        
        <!-- Información General -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
          <h3 class="font-bold text-gray-900 mb-5 text-[14px]">Información General</h3>
          <div class="space-y-5 text-[13px]">
            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-100">
              <img src="https://ui-avatars.com/api/?name=Anna+Miarez&background=e5e7eb&color=374151" class="w-9 h-9 rounded-full">
              <div>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wide">Cliente</p>
                <p class="font-bold text-gray-900">Anna Míarez</p>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wide">Servicio</p>
                <p class="font-bold text-[#bd4a18] mt-0.5">Plomería</p>
              </div>
              <div>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wide">Método</p>
                <p class="font-bold text-gray-800 mt-0.5">Transferencia</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Documento de Facturación -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex flex-col">
          <div class="w-10 h-10 bg-orange-50 text-[#bd4a18] rounded-lg flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
          </div>
          <h3 class="font-bold text-gray-900 text-[15px] mb-1">Documento de Facturación</h3>
          <p class="text-[12px] text-gray-500 mb-6">Folio: JB-1001 • Generada el 25/07/2023</p>
          
          <button @click="descargarFactura" :disabled="descargando" class="w-full bg-white border border-[#bd4a18] text-[#bd4a18] hover:bg-orange-50 py-2.5 rounded-md font-bold text-[13px] transition-colors flex items-center justify-center gap-2 mt-auto">
            <template v-if="!descargando">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg> Descargar PDF
            </template>
            <span v-else>Generando archivo...</span>
          </button>
        </div>

      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const notas = ref('Servicio completado sin contratiempos.')
const descargando = ref(false)

// Variables reactivas
const liquidacion = ref(null)
const cargando = ref(true)

const cargarDetalle = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    
    // Para este detalle, tomamos la primera transacción que viene de Mongo
    if (respuesta.data.transacciones && respuesta.data.transacciones.length > 0) {
      liquidacion.value = respuesta.data.transacciones[0]
    }
  } catch (error) {
    console.error("Error al cargar la liquidación:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarDetalle()
})

const cronograma = [
  { titulo: 'Servicio Aprobado', fecha: '10:30 AM', completado: true },
  { titulo: 'Procesando Pago', fecha: '11:15 AM', completado: true },
  { titulo: 'Transferencia Bancaria', fecha: '01:45 PM', completado: true },
  { titulo: 'Liquidación Completada', fecha: '02:10 PM', completado: true },
]

const guardarNotas = () => {
  alert('Tus notas se han guardado exitosamente.')
}

const descargarFactura = () => {
  descargando.value = true
  setTimeout(() => {
    descargando.value = false
    alert(`Comprobante_${liquidacion.value?.folio_servicio || '0000'}.pdf descargado correctamente.`)
  }, 1500)
}
</script>

<style scoped>
/* DetalleLiquidacion: ensure dark text and solid card backgrounds */
.detail-shell { color: #2b2118 !important; }
.detail-shell .bg-white { background: #fff !important; }
.detail-shell .bg-white, .detail-shell .bg-white * { color: #2b2118 !important; }
.detail-shell h1, .detail-shell p, .detail-shell .font-bold { color: #2b2118 !important; }
</style>