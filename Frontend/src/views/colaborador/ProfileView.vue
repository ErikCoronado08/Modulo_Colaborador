
<script setup>
</script>

<template>
  <main class="page profile-page">
    <section class="page-header">
      <div>
        <p class="small-label">Perfil</p>
        <h1>Tu perfil profesional</h1>
      </div>
    </section>

    <section class="profile-card">
      <div class="profile-main">
        <div class="profile-avatar">ED</div>
        <div>
          <div class="profile-name">
            <h2>Eduardo Martínez</h2>
            <div class="badges">
              <span class="badge verified">Verificado</span>
              <span class="badge pro">Pro</span>
            </div>
          </div>
          <p class="profile-meta">Ciudad de México · Miembro desde Enero 2023</p>
          <p class="profile-meta">eduardo.martinez@email.com · +52 55 1234 5678</p>
          <div class="profile-tags">
            <span>Mejor del mes</span>
            <span>Respuesta rápida</span>
            <span>Favorito de clientes</span>
          </div>
        </div>
      </div>
      <div class="profile-score">
        <div class="score-value">4.9/5</div>
        <p>156 reseñas</p>
      </div>
    </section>

    <section class="profile-panel">
      <div class="panel-block">
        <h3>Especialidades</h3>
        <div class="chip-list">
          <span>Limpieza</span>
          <span>Plomería</span>
          <span>Electricidad</span>
          <span>Jardinería</span>
          <span>Pintura</span>
        </div>
        <div class="chip-list active">
          <span>Limpieza profunda</span>
          <span>Limpieza de oficinas</span>
          <span>Plomería básica</span>
          <span>Instalaciones eléctricas</span>
        </div>
      </div>
      <div class="panel-block">
        <h3>Horarios de trabajo</h3>
        <div class="schedule-list">
          <div><label><input type="checkbox" checked /> Lunes</label><span>08:00 - 18:00</span></div>
          <div><label><input type="checkbox" checked /> Martes</label><span>08:00 - 18:00</span></div>
          <div><label><input type="checkbox" checked /> Miércoles</label><span>08:00 - 18:00</span></div>
          <div><label><input type="checkbox" checked /> Jueves</label><span>08:00 - 18:00</span></div>
          <div><label><input type="checkbox" checked /> Viernes</label><span>08:00 - 18:00</span></div>
          <div><label><input type="checkbox" checked /> Sábado</label><span>09:00 - 14:00</span></div>
          <div><label><input type="checkbox" /> Domingo</label><span>No disponible</span></div>
        </div>
      </div>
      <div class="panel-block">
        <h3>Zona de cobertura</h3>
        <div class="chip-list coverage">
          <span>Col. Roma Norte</span>
          <span>Col. Condesa</span>
          <span>Col. Polanco</span>
          <span>Col. Del Valle</span>
          <span>Col. Nápoles</span>
        </div>
      </div>
      <div class="panel-block rates-block">
        <h3>Tarifas personalizadas</h3>
        <div class="rates-row">
          <label>
            Tarifa por hora
            <div class="rate-input"><span>$</span><input type="text" value="150" /></div>
            <small>MXN/hr</small>
          </label>
          <label>
            Tarifa mínima
            <div class="rate-input"><span>$</span><input type="text" value="250" /></div>
            <small>MXN</small>
          </label>
        </div>
        <label class="full-width">
          Servicios con tarifas especiales
          <select>
            <option>Seleccionar servicio</option>
          </select>
        </label>
      </div>
    </section>
  </main>
</template>

<style scoped>
.page {
  display: grid;
  gap: 1.5rem;
  background: #fff7f0;
  padding: 1.5rem;
}

.page-header {
  padding: 1.2rem 1.4rem;
  border-radius: 1.8rem;
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
}

.page-header h1 {
  margin: 0;
  font-size: 2rem;
  color: #2b2118;
}

.small-label {
  text-transform: uppercase;
  color: #f4c9a1;
  letter-spacing: 0.12em;
  font-size: 0.75rem;
  margin-bottom: 0.5rem;
}

.profile-card,
.profile-panel {
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.65);
  border-radius: 1.75rem;
  padding: 1.5rem;
  display: grid;
  gap: 1.5rem;
  box-shadow: 0 24px 54px rgba(45, 28, 17, 0.05);
}

.profile-main {
  display: flex;
  gap: 1.5rem;
  align-items: center;
  flex-wrap: wrap;
}

.profile-avatar {
  width: 96px;
  height: 96px;
  border-radius: 999px;
  display: grid;
  place-items: center;
  font-size: 1.75rem;
  font-weight: 700;
  background: #F28729;
  color: #fff;
}

.profile-name {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.profile-name h2 {
  margin: 0;
  color: #732D14;
}

.badges {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.badge {
  border-radius: 999px;
  padding: 0.45rem 0.85rem;
  font-size: 0.8rem;
  font-weight: 700;
}

.badge.verified {
  background: #f5efe8;
  color: #2b2118;
}

.badge.pro {
  background: #f2762e;
  color: white;
}

.profile-meta {
  margin: 0.35rem 0 0;
  color: #7B6A5E;
}

.profile-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.profile-tags span {
  background: #fff6f0;
  color: #732d14;
  padding: 0.75rem 1rem;
  border-radius: 999px;
  font-size: 0.95rem;
}

.profile-score {
  align-self: center;
  text-align: right;
}

.score-value {
  font-size: 2rem;
  font-weight: 700;
  color: #732D14;
}

.panel-block h3 {
  margin: 0 0 0.75rem;
  color: #59130C;
}

.chip-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.chip-list span {
  background: #fff2e6;
  color: #732D14;
  border-radius: 999px;
  padding: 0.75rem 1rem;
  font-size: 0.95rem;
}

.chip-list.active span {
  background: #F28729;
  color: white;
}

.schedule-list {
  display: grid;
  gap: 0.75rem;
}

.schedule-list div {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.25rem;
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

.full-width {
  display: grid;
  gap: 0.5rem;
}

.full-width select {
  width: 100%;
  padding: 0.95rem 1rem;
  border-radius: 999px;
  border: 1px solid rgba(242, 114, 46, 0.24);
  background: #fff4e6;
  color: #732D14;
}

@media (max-width: 900px) {
  .profile-main {
    flex-direction: column;
    align-items: flex-start;
  }

  .profile-score {
    text-align: left;
  }
}
</style>

<style scoped>
/* Ensure profile view uses dark readable text */
.page { color: #2b2118 !important; }
.profile-card, .profile-panel { background: #fff !important; border-color: rgba(232,215,198,0.65) !important; }
.profile-card strong, .profile-card p, .profile-card .profile-meta, .profile-panel h3 { color: #2b2118 !important; }
.badge.verified { background: #f5efe8 !important; color: #2b2118 !important; }
</style>
