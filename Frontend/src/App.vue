<script setup>
import { computed } from 'vue'
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const showShell = computed(() => !['login', 'register', 'documents'].includes(route.name))

const logout = () => {
  localStorage.removeItem('authenticated')
  router.push({ name: 'login' })
}
</script>

<template>
  <div v-if="showShell" class="app-shell">
    <aside class="sidebar">
      <div class="sidebar-top">
        <div class="brand">
          <div class="brand-logo">JOBHUB</div>
          <p>Portal del colaborador</p>
        </div>

        <div class="profile-summary">
          <div class="avatar">ED</div>
          <div class="profile-text">
            <strong>Eduardo M.</strong>
            <span class="subtitle">Nivel Pro</span>
          </div>
          <div class="rating">4.9</div>
        </div>
      </div>

      <nav class="nav-links">
        <RouterLink to="/" exact-active-class="active">Inicio</RouterLink>
        <RouterLink to="/servicios" exact-active-class="active">Servicios</RouterLink>
        <RouterLink to="/agenda" exact-active-class="active">Agenda</RouterLink>
        <RouterLink to="/mensajes" exact-active-class="active">Mensajes</RouterLink>
        <RouterLink to="/perfil" exact-active-class="active">Perfil</RouterLink>
        <RouterLink to="/billetera" exact-active-class="active">Billetera</RouterLink>
        <RouterLink to="/historial-servicios" exact-active-class="active">Historial</RouterLink>
        <RouterLink to="/detalle-liquidacion" exact-active-class="active">Liquidación</RouterLink>
      </nav>

      <div class="sidebar-footer">
        <button class="ghost-button" type="button">Ajustes</button>
        <button class="ghost-button" type="button">Ayuda</button>
        <button class="ghost-button logout" type="button" @click="logout">Cerrar sesión</button>
      </div>
    </aside>

    <div class="content-wrapper">
      <header class="topbar">
        <div class="topbar-left">
          <div class="label-pill">Inicio</div>
          <h1>Buenos días, Eduardo</h1>
          <p class="topbar-copy">Tienes 4 servicios programados para hoy.</p>
        </div>

        <div class="topbar-right">
          <div class="search-card">
            <input type="search" placeholder="Buscar servicios, clientes, ubicaciones..." />
          </div>
          <div class="top-actions">
            <div class="status-chip positive">+12% esta semana</div>
            <div class="availability-card">
              <span>Disponibilidad</span>
              <button class="toggle active" aria-label="Toggle disponibilidad" type="button"></button>
            </div>
            <div class="user-chip">
              <span class="user-initials">ED</span>
              <div>
                <strong>Eduardo</strong>
                <small>Colaborador Pro</small>
              </div>
            </div>
          </div>
        </div>
      </header>

      <main class="app-content">
        <RouterView />
      </main>
    </div>
  </div>

  <div v-else class="auth-shell">
    <RouterView />
  </div>
</template>

<style scoped>
.app-shell {
  --primary: #C85F10;
  --primary-dark: #92421E;
  --primary-soft: #FFF2E3;
  --surface: #FFFFFF;
  --surface-alt: #F8F1E8;
  --text: #2B2118;
  --muted: #6D6258;
  --border: #E8D7C6;
  --shadow: rgba(40, 20, 10, 0.08);
  min-height: 100vh;
  display: grid;
  grid-template-columns: 280px 1fr;
  background: linear-gradient(180deg, #fff9f3 0%, #fbf1e6 100%);
}

.sidebar {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 2rem 1.75rem;
  background: linear-gradient(180deg, #7c2d0f 0%, #2b140a 100%);
  color: #fff;
}

.sidebar-top {
  display: grid;
  gap: 1.75rem;
}

.brand {
  display: grid;
  gap: 0.35rem;
}

.brand-logo {
  font-size: 1.25rem;
  font-weight: 900;
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: #fff;
}

.sidebar p {
  margin: 0;
  color: rgba(255, 242, 224, 0.78);
  font-size: 0.95rem;
}

.profile-summary {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border-radius: 1.6rem;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.avatar {
  width: 52px;
  height: 52px;
  border-radius: 999px;
  display: grid;
  place-items: center;
  background: #f8f0e7;
  color: #2d1c11;
  font-weight: 800;
}

.profile-text strong {
  display: block;
  color: #fff;
}

.subtitle {
  display: block;
  color: rgba(255, 255, 255, 0.75);
  font-size: 0.9rem;
}

.rating {
  padding: 0.45rem 0.9rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  font-weight: 700;
}

.nav-links {
  display: grid;
  gap: 0.85rem;
}

.nav-links a {
  display: flex;
  align-items: center;
  padding: 1rem 1.2rem;
  border-radius: 1.35rem;
  color: rgba(255, 255, 255, 0.92);
  text-decoration: none;
  font-weight: 700;
  background: rgba(255, 255, 255, 0.06);
  transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.nav-links a.active,
.nav-links a:hover {
  background: rgba(255, 255, 255, 0.18);
  color: #fff;
  transform: translateX(2px);
}

.sidebar-footer {
  display: grid;
  gap: 0.75rem;
}

.ghost-button {
  width: 100%;
  padding: 0.95rem 1rem;
  border: 1px solid rgba(255, 255, 255, 0.18);
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.08);
  color: rgba(255, 255, 255, 0.92);
  text-align: left;
  cursor: pointer;
}

.logout {
  border-color: rgba(255, 255, 255, 0.28);
  color: #ffd9b9;
}

.content-wrapper {
  display: grid;
  gap: 1.25rem;
  padding: 1.75rem 2rem 2rem;
}

.topbar {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.5rem;
  padding: 1.75rem;
  border-radius: 1.8rem;
  background: #fff;
  border: 1px solid rgba(206, 175, 143, 0.24);
  box-shadow: 0 20px 55px rgba(45, 28, 17, 0.08);
}

.topbar-left {
  display: grid;
  gap: 0.75rem;
}

.label-pill {
  display: inline-flex;
  align-items: center;
  padding: 0.55rem 1rem;
  border-radius: 999px;
  background: rgba(200, 95, 16, 0.12);
  color: var(--text);
  font-weight: 700;
  letter-spacing: 0.04em;
}

.topbar-left h1 {
  margin: 0;
  font-size: clamp(2rem, 3vw, 2.5rem);
  color: var(--text);
}

.topbar-copy {
  margin: 0;
  color: var(--muted);
  font-size: 1rem;
}

.topbar-right {
  display: grid;
  gap: 1rem;
}

.search-card {
  display: grid;
}

.search-card input {
  width: 100%;
  padding: 1rem 1.35rem;
  border-radius: 999px;
  border: 1px solid var(--border);
  background: #fff;
  color: var(--text);
  box-shadow: inset 0 0 0 1px rgba(45, 28, 17, 0.04);
}

.search-card input::placeholder {
  color: rgba(45, 28, 17, 0.45);
}

.top-actions {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  align-items: center;
}

.status-chip {
  padding: 0.85rem 1rem;
  border-radius: 999px;
  font-weight: 700;
  background: rgba(200, 95, 16, 0.14);
  color: var(--text);
}

.availability-card {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.85rem 1rem;
  border-radius: 999px;
  border: 1px solid rgba(200, 95, 16, 0.18);
  background: rgba(255, 255, 255, 0.9);
}

.toggle {
  width: 44px;
  height: 24px;
  border-radius: 999px;
  border: 1px solid rgba(45, 28, 17, 0.12);
  background: rgba(255, 255, 255, 0.85);
  position: relative;
  cursor: pointer;
}

.toggle::after {
  content: '';
  position: absolute;
  top: 3px;
  left: 3px;
  width: 18px;
  height: 18px;
  border-radius: 999px;
  background: var(--surface);
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
  transition: transform 0.2s ease;
}

.toggle.active {
  background: rgba(200, 95, 16, 0.9);
}

.toggle.active::after {
  transform: translateX(20px);
}

.user-chip {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.9rem 1rem;
  border-radius: 999px;
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: #fff;
}

.user-initials {
  width: 40px;
  height: 40px;
  border-radius: 999px;
  display: grid;
  place-items: center;
  background: #fff;
  color: var(--text);
  font-weight: 700;
}

.user-chip strong,
.user-chip small {
  display: block;
}

.user-chip small {
  color: rgba(255, 255, 255, 0.82);
}

.app-content {
  display: grid;
  gap: 1.5rem;
}

.auth-shell {
  min-height: 100vh;
  display: grid;
  place-items: center;
  background: linear-gradient(180deg, #fff8f0 0%, #9c7c59 100%);
  padding: 2rem;
}

@media (max-width: 1180px) {
  .app-shell {
    grid-template-columns: 1fr;
  }

  .sidebar {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
  }

  .topbar {
    padding: 1.5rem;
  }
}
</style>