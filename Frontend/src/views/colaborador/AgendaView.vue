<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const serviciosAgenda = ref([])
const cargando = ref(true)

// Función para obtener los servicios desde Laravel
const cargarAgenda = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    
    // Mapeamos los datos de Mongo específicamente para el formato de la Agenda
    serviciosAgenda.value = respuesta.data.servicios.map(s => {
      // Extraemos solo la hora de la fecha guardada
      const fechaObj = new Date(s.fecha)
      const horaFormateada = fechaObj.toLocaleTimeString('es-MX', {
        hour: '2-digit', minute: '2-digit'
      })

      return {
        id: s._id || s.folio,
        cliente: s.cliente,
        servicio: s.servicio,
        hora: horaFormateada,
        estado: s.estatus,
        // Agregamos el monto real formateado
        monto: `$${s.monto.toLocaleString('en-US', {minimumFractionDigits: 2})}`
      }
    })
  } catch (error) {
    console.error("Error al cargar la agenda:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarAgenda()
})

// Función para asignar el color de la tarjeta según el estado
const getClassPorEstado = (estado) => {
  const estatus = estado.toLowerCase()
  if (estatus === 'completado') return 'confirmed'
  if (estatus === 'en proceso' || estatus === 'en progreso') return 'progress'
  return 'pending' // Por defecto para Pendiente, Cancelado, etc.
}
</script>

<template>
  <main class="page agenda-page">
    <section class="page-header">
      <div>
        <p class="small-label">Agenda</p>
        <h1>Gestiona tus servicios programados</h1>
      </div>
      <div class="header-actions">
        <button class="ghost-button">Filtrar</button>
        <button class="button primary">+ Nuevo servicio</button>
      </div>
    </section>

    <section class="calendar-card">
      <div class="calendar-top">
        <div>
          <p class="small-label">Junio 2026</p>
          <strong>Visión semanal</strong>
        </div>
        <button class="ghost-button">Hoy</button>
      </div>
      <div class="week-days">
        <div class="day-item"><span>Lun</span><strong>15</strong></div>
        <div class="day-item active"><span>Mar</span><strong>16</strong></div>
        <div class="day-item"><span>Mié</span><strong>17</strong></div>
        <div class="day-item"><span>Jue</span><strong>18</strong></div>
        <div class="day-item"><span>Vie</span><strong>19</strong></div>
        <div class="day-item"><span>Sáb</span><strong>20</strong></div>
        <div class="day-item"><span>Dom</span><strong>21</strong></div>
      </div>
    </section>

    <section class="service-list">
      <div class="section-title">Servicios Programados</div>

      <!-- Estado de carga -->
      <div v-if="cargando" class="py-8 text-center text-[#c85f10] font-bold animate-pulse">
        Cargando agenda...
      </div>

      <!-- Lista dinámica de servicios -->
      <template v-else>
        <article 
          v-for="item in serviciosAgenda" 
          :key="item.id" 
          :class="['service-card', getClassPorEstado(item.estado)]"
        >
          <div class="service-color"></div>
          <div>
            <strong>{{ item.cliente }}</strong>
            <p>{{ item.servicio }} · Ubicación por confirmar</p>
            <small>{{ item.hora }} · {{ item.estado }}</small>
          </div>
          <span class="service-price">{{ item.monto }}</span>
        </article>

        <!-- Mensaje si no hay servicios -->
        <div v-if="serviciosAgenda.length === 0" class="py-8 text-center text-gray-500 font-medium">
          No tienes servicios programados para hoy.
        </div>
      </template>

    </section>
  </main>
</template>

<style scoped>
.page {
  display: grid;
  gap: 1.5rem;
  background: #fff7f0;
  padding: 1.5rem;
  color: #2b2118;
}

.page-header {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: center;
  flex-wrap: wrap;
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 1.5rem 1.75rem;
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
}

.page-header h1 {
  margin: 0.35rem 0 0;
  font-size: 2rem;
  color: #2b2118;
}

.small-label {
  margin: 0;
  color: #c85f10;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.header-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.button,
.ghost-button {
  border: 1px solid transparent;
  border-radius: 999px;
  padding: 0.95rem 1.35rem;
  font-size: 0.95rem;
  cursor: pointer;
}

.button.primary {
  background: linear-gradient(135deg, #f28729, #d6531d);
  color: #fff;
}

.ghost-button {
  background: #fff;
  color: #2b2118;
  border-color: rgba(232, 215, 198, 0.7);
}

.calendar-card,
.service-card {
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.65);
  border-radius: 1.75rem;
  padding: 1.5rem;
  box-shadow: 0 18px 30px rgba(45, 28, 17, 0.05);
}

.calendar-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.week-days {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  gap: 0.85rem;
  margin-top: 1rem;
}

.day-item {
  padding: 1rem;
  border-radius: 1.25rem;
  text-align: center;
  background: #fff7f0;
  color: #732d14;
}

.day-item.active {
  background: #f28729;
  color: #fff;
}

.day-item span,
.day-item strong {
  display: block;
}

.day-item span {
  font-size: 0.85rem;
  color: #c85f10;
}

.section-title {
  font-size: 1.1rem;
  font-weight: 700;
  margin: 0 0 1rem;
  color: #2b2118;
}

.service-card {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 1rem;
  align-items: center;
  margin-bottom: 1rem;
}

.service-color {
  width: 12px;
  height: 100%;
  border-radius: 999px;
  background: #f28729;
}

.service-card {
  color: #2b2118;
}

.service-card strong,
.service-card p,
.service-card small,
.service-card .service-price {
  color: #2b2118;
}

.service-price {
  font-weight: 700;
}

/* Colores dinámicos basados en la función getClassPorEstado */
.service-card.progress .service-color {
  background: #F2762E;
}

.service-card.pending .service-color {
  background: #732D14;
}

@media (max-width: 900px) {
  .week-days {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}
</style>