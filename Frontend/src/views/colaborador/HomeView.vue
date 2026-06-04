<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router' // Importante: Necesitamos el router
import axios from 'axios'

const router = useRouter() // Inicializamos el router
const perfil = ref({})
const servicios = ref([])
const transacciones = ref([])
const cargando = ref(true)

// Llama a la API de Laravel
const cargarDashboard = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    
    // 1. Asignamos los datos
    perfil.value = respuesta.data.perfil
    servicios.value = respuesta.data.servicios
    transacciones.value = respuesta.data.transacciones

    // 2. LÓGICA DE SEGURIDAD:
    // Si el estado del perfil es 'pendiente', impedimos el acceso y mandamos a espera
    if (perfil.value.estado === 'pendiente') {
      router.push({ name: 'espera-aprobacion' })
    }

  } catch (error) {
    console.error("Error al cargar el panel de control:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarDashboard()
})

// === CÁLCULOS DINÁMICOS (Se mantienen igual) ===
const primerNombre = computed(() => {
  if (!perfil.value.nombre_completo) return ''
  return perfil.value.nombre_completo.split(' ')[0]
})

const serviciosPendientes = computed(() => {
  return servicios.value.filter(s => s.estatus?.toLowerCase() === 'pendiente').length
})

const gananciasTotales = computed(() => {
  const total = transacciones.value.reduce((acc, tx) => acc + (tx.monto || 0), 0)
  return `$${total.toLocaleString('en-US', { minimumFractionDigits: 2 })} MXN`
})
</script>

<template>
  <main class="page home-page">
    
    <!-- Animación de carga mientras esperamos a MongoDB -->
    <div v-if="cargando" class="py-16 text-center text-[#c85f10] font-bold text-xl animate-pulse">
      Cargando tu panel de control...
    </div>

    <!-- Contenido principal cuando los datos están listos -->
    <template v-else>
      <section class="hero-panel">
        <div class="hero-left">
          <p class="small-label">Buenos días, {{ primerNombre }}</p>
          <h1>Tu panel de control</h1>
          <p class="hero-copy">Tienes {{ serviciosPendientes }} servicios programados para hoy. Controla tu agenda y tus ganancias desde un solo lugar.</p>
        </div>

        <div class="hero-right">
          <div class="hero-pill">
            <div>
              <span>Racha activa</span>
              <strong>{{ perfil.racha_dias }} días</strong>
            </div>
            <p>Mantén tu disponibilidad para continuar.</p>
          </div>
          <div class="hero-pill secondary">
            <span>Posición</span>
            <strong>Top 5%</strong>
          </div>
          <div class="hero-pill secondary">
            <span>Nivel</span>
            <strong>{{ perfil.nivel }}</strong>
          </div>
          <div class="hero-pill secondary">
            <span>Meta mensual</span>
            <strong>75%</strong>
          </div>
          <button class="button primary">Iniciar servicio</button>
        </div>
      </section>

      <section class="dashboard-overview">
        <div class="overview-card earnings-card">
          <div class="earnings-head">
            <div>
              <p class="small-label">Mis Ganancias</p>
              <strong>Resumen financiero</strong>
            </div>
            <button class="ghost-button">Ver detalles</button>
          </div>

          <div class="main-earnings">
            <div>
              <p>Ganancias generadas</p>
              <strong>{{ gananciasTotales }}</strong>
            </div>
            <span class="chip positive">+12.5%</span>
          </div>

          <div class="earnings-preview">
            <article>
              <span>Esta semana</span>
              <strong>$8,450</strong>
              <small>+8.3%</small>
            </article>
            <article>
              <span>Promedio/día</span>
              <strong>$1,207</strong>
              <small>Últimos 7 días</small>
            </article>
            <article>
              <span>Proyección</span>
              <strong>$36,335</strong>
              <small>este mes</small>
            </article>
          </div>

          <div class="progress-bar">
            <span style="width: 75%"></span>
          </div>
          <p class="progress-label">75% completado de la meta mensual</p>
        </div>

        <aside class="overview-card summary-card">
          <div class="summary-head">
            <div>
              <p class="small-label">Ganancias Semanales</p>
              <strong>Últimos 7 días</strong>
            </div>
            <button class="ghost-button">Ver más</button>
          </div>
          <div class="summary-top">
            <div>
              <strong>{{ gananciasTotales }}</strong>
              <span>Total semana</span>
            </div>
            <div>
              <strong>{{ servicios.length }}</strong>
              <span>Servicios totales</span>
            </div>
          </div>
          <div class="chart-placeholder">
            <span>Gráfica</span>
          </div>
          <div class="trend-chip positive">+18.5%</div>
        </aside>
      </section>

      <section class="metrics-row">
        <article class="metric-card">
          <div class="metric-icon icon-1">✓</div>
          <p>Servicios completados</p>
          <!-- Esto se puede volver un conteo de servicios completados después -->
          <strong>156</strong>
          <span class="metric-note positive">+12 esta semana</span>
        </article>
        <article class="metric-card">
          <div class="metric-icon icon-2">★</div>
          <p>Calificación promedio</p>
          <strong>{{ perfil.calificacion }}</strong>
          <span class="metric-note positive">+0.2 vs mes anterior</span>
        </article>
        <article class="metric-card">
          <div class="metric-icon icon-3">⏱</div>
          <p>Tiempo de respuesta</p>
          <strong>15 min</strong>
          <span class="metric-note positive">-5 min mejora</span>
        </article>
        <article class="metric-card">
          <div class="metric-icon icon-4">👥</div>
          <p>Clientes recurrentes</p>
          <strong>42</strong>
          <span class="metric-note positive">+8 este mes</span>
        </article>
      </section>
    </template>
  </main>
</template>

<style scoped>
.page {
  --surface: #FFFFFF;
  --surface-alt: #F9F3EA;
  --surface-strong: #F0E3D2;
  --text: #2B2118;
  --muted: #6D6258;
  --primary: #C85F10;
  --primary-dark: #92421E;
  --border: #E8D7C6;
  --shadow: rgba(45, 28, 17, 0.08);
  display: grid;
  gap: 1.75rem;
  padding: 0;
  background: transparent;
}

.hero-panel {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1.5rem;
  padding: 1.75rem;
  border-radius: 2rem;
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  box-shadow: 0 25px 60px rgba(45, 28, 17, 0.06);
  align-items: center;
}

.hero-left {
  display: grid;
  gap: 0.75rem;
}

.hero-left h1 {
  margin: 0;
  font-size: clamp(2.25rem, 3vw, 3rem);
  color: var(--text);
  line-height: 1.05;
}

.hero-copy {
  margin: 0;
  color: var(--muted);
  max-width: 520px;
  font-size: 1rem;
  line-height: 1.8;
}

.hero-right {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.hero-pill {
  display: grid;
  gap: 0.35rem;
  padding: 1rem 1.15rem;
  border-radius: 1.5rem;
  background: var(--surface-alt);
  color: var(--text);
  border: 1px solid rgba(232, 215, 198, 0.8);
}

.hero-pill span {
  font-weight: 700;
  color: var(--primary);
}

.hero-pill strong {
  font-size: 1.45rem;
  color: var(--text);
}

.hero-pill.secondary {
  background: var(--surface-strong);
}

.button.primary {
  padding: 1rem 1.6rem;
  border-radius: 999px;
  border: none;
  background: linear-gradient(135deg, #ff8a3f, #d64419);
  color: #fff;
  font-weight: 700;
  cursor: pointer;
  width: fit-content;
}

.dashboard-overview {
  display: grid;
  gap: 1.5rem;
  grid-template-columns: 1.8fr 1fr;
}

.overview-card {
  border-radius: 2rem;
  padding: 2rem;
  position: relative;
  background: var(--surface);
  border: 1px solid var(--border);
  box-shadow: 0 25px 60px var(--shadow);
  color: var(--text);
}

.earnings-card {
  background: linear-gradient(180deg, #7a2d14 0%, #d86020 100%);
  color: #fff;
  box-shadow: 0 30px 80px rgba(120, 34, 13, 0.22);
}

.earnings-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.earnings-head strong {
  color: var(--text);
}

.earnings-head .ghost-button {
  background: #fff;
  border-color: var(--border);
  color: var(--text);
}

.main-earnings {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  margin: 2rem 0 1.8rem;
  padding: 1.6rem;
  border-radius: 1.8rem;
  background: rgba(255, 255, 255, 0.14);
  border: 1px solid rgba(255, 255, 255, 0.18);
}

.main-earnings p,
.main-earnings span {
  margin: 0;
  color: rgba(255, 255, 255, 0.75);
}

.main-earnings strong {
  font-size: 2rem;
  color: #fff;
}

.earnings-preview {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

.earnings-preview article {
  padding: 1rem;
  border-radius: 1.5rem;
  background: rgba(255, 255, 255, 0.12);
}

.earnings-preview span,
.earnings-preview small {
  color: rgba(255, 255, 255, 0.7);
}

.earnings-preview strong {
  display: block;
  font-size: 1.45rem;
  margin-top: 0.6rem;
  color: var(--text);
}

.progress-bar {
  height: 0.75rem;
  border-radius: 999px;
  background: var(--border);
  overflow: hidden;
  margin: 1.8rem 0 0.75rem;
}

.progress-bar span {
  display: block;
  height: 100%;
  border-radius: 999px;
  background: var(--primary);
}

.progress-label {
  margin: 0;
  font-size: 0.95rem;
  color: var(--muted);
}

.summary-card {
  background: var(--surface);
  border: 1px solid var(--border);
  box-shadow: 0 25px 60px var(--shadow);
}

.summary-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.summary-head strong {
  font-size: 1.1rem;
  color: var(--text);
}

.summary-top {
  display: grid;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.summary-top div {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.summary-top strong {
  font-size: 1.75rem;
  color: var(--text);
}

.summary-top span {
  color: var(--muted);
}

.chart-placeholder {
  min-height: 220px;
  border-radius: 1.75rem;
  background: var(--surface-alt);
  display: grid;
  place-items: center;
  color: var(--muted);
}

.trend-chip {
  margin-top: 1.25rem;
  display: inline-flex;
  padding: 0.8rem 1rem;
  border-radius: 999px;
  background: var(--primary);
  color: var(--surface);
  font-weight: 700;
}

.metrics-row {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.metric-card {
  padding: 1.5rem;
  border-radius: 1.75rem;
  background: var(--surface);
  border: 1px solid var(--border);
  box-shadow: 0 18px 32px var(--shadow);
}

.metric-icon {
  width: 44px;
  height: 44px;
  display: grid;
  place-items: center;
  border-radius: 1rem;
  margin-bottom: 1rem;
  color: white;
}

.icon-1 { background: #F28729; }
.icon-2 { background: #22c55e; }
.icon-3 { background: #3b82f6; }
.icon-4 { background: #a855f7; }

.metric-card p {
  margin: 0 0 0.35rem;
  color: var(--muted);
}

.metric-card strong {
  display: block;
  margin-top: 0.6rem;
  font-size: 1.9rem;
  color: var(--text);
}

.metric-note {
  display: inline-block;
  margin-top: 0.75rem;
  color: #16a34a;
}

@media (max-width: 1200px) {
  .hero-panel,
  .dashboard-overview,
  .metrics-row {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 760px) {
  .hero-panel {
    padding: 1.25rem;
  }

  .hero-left h1 {
    font-size: 2rem;
  }
}
</style>