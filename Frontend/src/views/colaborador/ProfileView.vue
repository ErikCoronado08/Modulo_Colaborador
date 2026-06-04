<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const perfil = ref({})
const cargando = ref(true)

// Función para obtener los datos del perfil desde Laravel
const cargarPerfil = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    perfil.value = respuesta.data.perfil || {}
  } catch (error) {
    console.error("Error al cargar el perfil:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarPerfil()
})
</script>

<template>
  <main class="page profile-page">
    <section class="page-header">
      <div>
        <p class="small-label">Perfil</p>
        <h1>Tu perfil profesional</h1>
      </div>
    </section>

    <div v-if="cargando" class="py-12 text-center text-[#c85f10] font-bold animate-pulse text-lg">
      Cargando información del perfil...
    </div>

    <template v-else>
      <section class="profile-card">
        <div class="profile-main">
          <div class="profile-avatar">{{ perfil.nombre_completo ? perfil.nombre_completo.charAt(0) : 'U' }}</div>
          <div>
            <div class="profile-name">
              <h2>{{ perfil.nombre_completo }}</h2>
              <div class="badges">
                <span v-if="perfil.estado === 'Activo'" class="badge verified">Verificado</span>
                <span class="badge pro">{{ perfil.nivel }}</span>
              </div>
            </div>
            <p class="profile-meta">Ciudad de México · Miembro desde Enero 2023</p>
            <p class="profile-meta">{{ perfil.email }} · {{ perfil.telefono }}</p>
            <div class="profile-tags">
              <span>Mejor del mes</span>
              <span>Respuesta rápida</span>
              <span>Favorito de clientes</span>
            </div>
          </div>
        </div>
        <div class="profile-score">
          <div class="score-value">{{ perfil.calificacion }}/5</div>
          <p>156 reseñas</p>
        </div>
      </section>

      <section class="profile-panel">
        <div class="panel-block">
          <h3>Especialidades</h3>
          <div class="chip-list">
            <span v-for="(especialidad, index) in perfil.especialidades" :key="index">
              {{ especialidad }}
            </span>
            <span v-if="!perfil.especialidades || perfil.especialidades.length === 0" class="text-gray-400">
              Sin especialidades registradas
            </span>
          </div>
        </div>

        <div class="panel-block">
          <h3>Sobre mí</h3>
          <p class="about-text">
            Profesional con más de 5 años de experiencia brindando servicios de alta calidad. 
            Comprometido con la puntualidad y la satisfacción total del cliente en cada trabajo realizado.
          </p>
        </div>

        <div class="panel-block">
          <div class="block-header">
            <h3>Disponibilidad y Tarifas</h3>
            <button class="edit-btn">Editar</button>
          </div>
          
          <div class="schedule-list">
            <label><input type="checkbox" checked disabled> Lunes a Viernes (09:00 - 18:00)</label>
            <label><input type="checkbox" checked disabled> Sábados (09:00 - 14:00)</label>
            <label><input type="checkbox" disabled> Domingos</label>
            <label><input type="checkbox" checked disabled> Urgencias 24/7</label>
          </div>

          <div class="rates-row mt-4">
            <div>
              <label class="small-label">Tarifa base por hora</label>
              <div class="rate-input">
                <span>$</span>
                <input type="text" value="350" readonly>
                <span>MXN</span>
              </div>
            </div>
            <div>
              <label class="small-label">Costo mínimo de visita</label>
              <div class="rate-input">
                <span>$</span>
                <input type="text" value="200" readonly>
                <span>MXN</span>
              </div>
            </div>
          </div>
        </div>
      </section>
    </template>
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

.profile-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 2rem;
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 2rem;
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
}

.profile-main {
  display: flex;
  gap: 1.5rem;
  align-items: center;
}

.profile-avatar {
  width: 90px;
  height: 90px;
  border-radius: 1.5rem;
  background: #f28729;
  color: white;
  display: grid;
  place-items: center;
  font-size: 2.5rem;
  font-weight: 700;
  box-shadow: 0 10px 25px rgba(242, 135, 41, 0.3);
}

.profile-name {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 0.5rem;
}

.profile-name h2 {
  margin: 0;
  font-size: 1.75rem;
  color: #2b2118;
}

.badges {
  display: flex;
  gap: 0.5rem;
}

.badge {
  padding: 0.35rem 0.85rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.badge.verified {
  background: #dcfce7;
  color: #16a34a;
}

.badge.pro {
  background: #2b2118;
  color: #fff;
}

.profile-meta {
  margin: 0 0 0.35rem;
  color: #732D14;
  font-size: 0.95rem;
}

.profile-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 0.85rem;
}

.profile-tags span {
  padding: 0.35rem 0.75rem;
  border-radius: 0.5rem;
  background: #fff4e6;
  color: #c85f10;
  font-size: 0.8rem;
  font-weight: 600;
}

.profile-score {
  text-align: center;
  padding: 1.5rem 2.5rem;
  border-radius: 1.25rem;
  background: #fff7f0;
  border: 1px solid rgba(232, 215, 198, 0.5);
}

.score-value {
  font-size: 2.5rem;
  font-weight: 800;
  color: #2b2118;
  line-height: 1;
  margin-bottom: 0.5rem;
}

.profile-score p {
  margin: 0;
  color: #732D14;
  font-weight: 600;
}

.profile-panel {
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 2rem;
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
  display: grid;
  gap: 2.5rem;
}

.panel-block h3 {
  margin: 0 0 1rem;
  color: #2b2118;
  font-size: 1.25rem;
}

.chip-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.chip-list span {
  padding: 0.6rem 1.25rem;
  border-radius: 999px;
  border: 1px solid rgba(242, 114, 46, 0.3);
  color: #c85f10;
  font-weight: 600;
  background: #fffcf9;
}

.about-text {
  margin: 0;
  line-height: 1.7;
  color: #5a4739;
}

.block-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.edit-btn {
  background: transparent;
  border: none;
  color: #c85f10;
  font-weight: 700;
  cursor: pointer;
  padding: 0.5rem 1rem;
}

.edit-btn:hover {
  text-decoration: underline;
}

.schedule-list {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  padding: 1.5rem 1.25rem;
  border-radius: 1.25rem;
  border: 1px solid rgba(242, 114, 46, 0.14);
  background: #fff3e8;
}

.schedule-list label {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-weight: 600;
}

.rates-row {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
}

.rate-input {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 0.5rem;
  padding: 0.85rem 1rem;
  border: 1px solid rgba(242, 114, 46, 0.24);
  border-radius: 999px;
  background: #fff4e6;
}

.rate-input span {
  color: #6b7280;
}

.rate-input input {
  border: none;
  background: transparent;
  outline: none;
  width: 3rem;
  font-weight: 700;
}

.mt-4 {
  margin-top: 1rem;
}
</style>