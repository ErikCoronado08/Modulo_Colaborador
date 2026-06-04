<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios' // <-- ¡Faltaba importar axios!

const router = useRouter()
const email = ref('')
const password = ref('')
const error = ref('')
const showPassword = ref(false)
const cargando = ref(false)

const submitLogin = async () => {
  if (!email.value || !password.value) {
    error.value = 'Completa tu correo y contraseña.'
    return
  }
  
  error.value = ''
  cargando.value = true

  try {
    // 1. Hacemos la petición REAL a tu base de datos
   const respuesta = await axios.post('http://127.0.0.1:8000/api/login', {
      email: email.value,
      password: password.value
    }, {
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })

    // 2. Guardamos la "llave" (Token) que nos dio Laravel
    localStorage.setItem('token', respuesta.data.access_token)
    localStorage.setItem('authenticated', 'true')
    
    // 3. Entramos al panel
    router.push({ name: 'home' })
  } catch (e) {
    if (e.response && e.response.status === 422) {
      error.value = e.response.data.errors.email[0]
    } else {
      error.value = 'Ocurrió un error al intentar iniciar sesión. Verifica tus datos.'
    }
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <main class="login-shell">
    <div class="login-card">
      <div class="login-header">
        <div class="login-brand">
          <span>JOB</span>HUB
        </div>
        <p>Ingresa a tu cuenta de colaborador</p>
      </div>

      <form class="login-form" @submit.prevent="submitLogin">
        <div class="form-group">
          <label>Correo electrónico</label>
          <input v-model="email" type="email" placeholder="Ingresa tu correo" autocomplete="username" />
        </div>
        <div class="form-group">
          <label>Contraseña</label>
          <div class="password-wrapper">
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Ingresa tu contraseña"
              autocomplete="current-password"
            />
            <button class="password-toggle" type="button" @click="showPassword = !showPassword">
              {{ showPassword ? 'Ocultar' : 'Mostrar' }}
            </button>
          </div>
        </div>

        <p class="error-message" v-if="error">{{ error }}</p>
        
        <!-- Botón dinámico que se deshabilita mientras carga -->
        <button type="submit" class="btn-submit" :disabled="cargando">
          {{ cargando ? 'Iniciando sesión...' : 'Iniciar sesión' }}
        </button>
      </form>

      <p class="auth-note">
        ¿No tienes cuenta? <router-link to="/registro">Regístrate</router-link>
      </p>
    </div>
  </main>
</template>

<style scoped>
.login-shell {
  font-family: 'Poppins', sans-serif;
  --primary: #D96B1C;
  --primary-dark: #B1541A;
  --surface: #FFFFFF;
  --muted: #6B6B6B;
  --text: #1F1F1F;
  min-height: 100vh;
  display: grid;
  place-items: center;
  padding: 40px;
  background: linear-gradient(180deg, #fff7f0 0%, #fff 100%);
}
.login-card { width: 100%; max-width: 420px; background: var(--surface); border-radius: 24px; box-shadow: 0 18px 45px rgba(217,107,28,.12); padding: 32px; }
.login-header { margin-bottom: 32px; text-align: center; }
.login-brand { font-size: 34px; font-weight: 900; color: #222; letter-spacing: 0.12em; }
.login-brand span { color: var(--primary); }
.login-header p { color: var(--muted); margin-top: 14px; line-height: 1.6; }
.login-form { display: grid; gap: 20px; }
.form-group { display: grid; gap: 10px; }
.form-group label { font-size: 14px; font-weight: 600; color: #444; }
input { width: 100%; padding: 14px 16px; border: 1px solid #e5e5e8; border-radius: 14px; background: #fafafa; font-size: 14px; color: #202020; transition: .2s; }
input:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 4px rgba(217,107,28,.16); }
.password-wrapper { position: relative; }
.password-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: none; color: var(--primary); font-weight: 700; cursor: pointer; padding: 0; }
.btn-submit { width: 100%; padding: 14px 16px; border: none; border-radius: 14px; background: var(--primary); color: var(--surface); font-size: 15px; font-weight: 700; cursor: pointer; transition: .2s; }
.btn-submit:hover:not(:disabled) { background: var(--primary-dark); }
.btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }
.auth-note { margin-top: 18px; color: var(--muted); font-size: 14px; text-align: center; }
.auth-note a { color: var(--primary); font-weight: 700; text-decoration: none; }
.error-message { color: #cf3737; font-size: 13px; margin-top: -8px; }
</style>