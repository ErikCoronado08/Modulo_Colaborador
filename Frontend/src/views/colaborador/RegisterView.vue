<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const form = ref({
  name: '',
  email: '',
  phone: '',
  birthdate: '',
  address: '',
  gender: '',
  experience: '',
  password: '' // Campo agregado
})

const error = ref('')
const cargando = ref(false)

const submitRegister = async () => {
  error.value = ''
  cargando.value = true

  try {
    const respuesta = await axios.post('http://127.0.0.1:8000/api/register', {
      nombre_completo: form.value.name,
      email: form.value.email,
      telefono: form.value.phone,
      password: form.value.password,
      birthdate: form.value.birthdate,
      address: form.value.address,
      gender: form.value.gender,
      experience: form.value.experience
    })
    
    // DEBUG: Si el código llega aquí, la petición fue exitosa
    console.log("Respuesta del servidor:", respuesta.data)
    
    localStorage.setItem('token', respuesta.data.access_token)
    localStorage.setItem('authenticated', 'true')
    
    // DEBUG: Si falla aquí, significa que el error es en el router
    console.log("Intentando redirigir...")
    router.push({ name: 'documentacion' }) 
    
  } catch (e) {
    // DEBUG: Esto nos dirá el error real que está escondido
    console.error("ERROR DETECTADO:", e)
    
    if (e.response) {
      console.error("Datos del error:", e.response.data)
      error.value = e.response.data.message || 'Error en la respuesta del servidor.'
    } else {
      error.value = 'Error inesperado: ' + e.message
    }
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <main class="register-shell">
    <header class="header">
      <div class="logo">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-AokdUL8z2YaHPUM6VOHW53xZRVUPix.png" alt="JobHub Logo">
        <div class="logo-text">
          <div class="logo-title">JOB<span>HUB</span></div>
          <div class="logo-subtitle">CONECTANDO OPORTUNIDADES</div>
        </div>
      </div>
    </header>

    <main class="main-container">
      <div class="content-wrapper">
        <section class="left-section">
          <h1 class="hero-title">Crea tu cuenta y accede a miles de <span>oportunidades</span></h1>
          <p class="hero-subtitle">Completa tus datos para comenzar a conectar con trabajos y clientes.</p>
          <div class="features">
            <div class="feature-item">
              <div class="feature-icon">✓</div>
              <div class="feature-content">
                <h3>Perfil profesional</h3>
                <p>Destaca tus habilidades y experiencia.</p>
              </div>
            </div>
            <div class="feature-item">
              <div class="feature-icon">⚡</div>
              <div class="feature-content">
                <h3>Más oportunidades</h3>
                <p>Encuentra trabajos cerca de ti.</p>
              </div>
            </div>
            <div class="feature-item">
              <div class="feature-icon">🔒</div>
              <div class="feature-content">
                <h3>Seguro y confiable</h3>
                <p>Protegemos tu información.</p>
              </div>
            </div>
          </div>
        </section>

        <section class="right-section">
          <div class="register-card">
            <div class="form-header">
              <h2 class="form-title">Crear Cuenta</h2>
              <p class="step-indicator">Paso <span class="step-number">1</span> de 2</p>
              <div class="progress-bar"><div class="progress-fill"></div></div>
            </div>
            <form @submit.prevent="submitRegister" class="register-form">
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Nombre completo</label>
                  <input v-model="form.name" type="text" class="form-input" placeholder="Ingresa tu nombre completo" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Correo electrónico</label>
                  <input v-model="form.email" type="email" class="form-input" placeholder="Ingresa tu correo" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Contraseña</label>
                  <input v-model="form.password" type="password" class="form-input" placeholder="********" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Número de teléfono</label>
                  <input v-model="form.phone" type="tel" class="form-input" placeholder="Ingresa tu teléfono" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Fecha de nacimiento</label>
                  <input v-model="form.birthdate" type="date" class="form-input" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Dirección</label>
                  <input v-model="form.address" type="text" class="form-input" placeholder="Ingresa tu dirección" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Género</label>
                  <select v-model="form.gender" class="form-select" required>
                    <option value="">Selecciona tu género</option>
                    <option value="male">Masculino</option>
                    <option value="female">Femenino</option>
                    <option value="other">Otro</option>
                    <option value="prefer_not_say">Prefiero no decir</option>
                  </select>
                </div>
                <div class="form-group full-width">
                  <label class="form-label">Experiencia laboral</label>
                  <textarea v-model="form.experience" class="form-textarea" placeholder="Cuéntanos sobre tu experiencia laboral"></textarea>
                </div>
              </div>
              <p class="error-message" v-if="error">{{ error }}</p>
              <button type="submit" class="btn-submit" :disabled="cargando">
                {{ cargando ? 'Registrando...' : 'Continuar a documentación' }}
              </button>
            </form>
            <div class="divider">o</div>
            <p class="login-link">¿Ya tienes cuenta? <router-link to="/login">Iniciar sesión</router-link></p>
          </div>
        </section>
      </div>
    </main>
  </main>
</template>

<style scoped>
/* Tu estilo original permanece intacto */
*{margin:0;padding:0;box-sizing:border-box;}
.register-shell{--primary:#D96B1C;--primary-dark:#B1541A;--primary-soft:#FFF1E6;--surface:#FFFFFF;--text:#1F1F1F;--muted:#6B6B6B;font-family:'Poppins',sans-serif;min-height:100vh;overflow-x:hidden;background:#fff7f0;color:var(--text);}
.header{width:100%;padding:20px 50px;background:var(--surface);border-bottom:1px solid rgba(0,0,0,.08);position:relative;z-index:10;}
.logo{display:flex;align-items:center;gap:15px;}.logo img{width:60px;height:60px;object-fit:contain;}.logo-text{display:flex;flex-direction:column;}.logo-title{font-size:28px;font-weight:700;color:var(--text);line-height:1;}.logo-title span{color:var(--primary);}.logo-subtitle{font-size:10px;letter-spacing:2px;color:var(--primary);margin-top:5px;}
.main-container{min-height:calc(100vh - 90px);display:flex;justify-content:center;align-items:center;padding:50px 25px;}.content-wrapper{width:100%;max-width:1400px;display:flex;align-items:center;justify-content:space-between;gap:70px;}.left-section{flex:1;max-width:600px;}.hero-title{font-size:58px;line-height:1.1;font-weight:700;color:var(--text);margin-bottom:20px;}.hero-title span{color:var(--primary);}.hero-subtitle{font-size:18px;color:var(--muted);line-height:1.8;margin-bottom:35px;}.features{display:flex;flex-direction:column;gap:18px;}.feature-item{display:flex;gap:18px;align-items:flex-start;background:#fff;padding:25px;border-radius:18px;border:1px solid #ececec;box-shadow:0 2px 10px rgba(0,0,0,.04);}.feature-icon{width:55px;height:55px;background:var(--primary-soft);border-radius:14px;display:flex;justify-content:center;align-items:center;color:var(--primary);font-size:22px;}.feature-content h3{font-size:18px;color:var(--text);margin-bottom:4px;}.feature-content p{color:var(--muted);font-size:14px;line-height:1.6;}
.right-section{width:100%;max-width:650px;}.register-card{width:100%;background:#fff;border:1px solid #e8e8e8;border-radius:24px;padding:40px;box-shadow:0 10px 30px rgba(0,0,0,.05);}.form-header{text-align:center;margin-bottom:35px;}.form-title{font-size:34px;font-weight:700;color:var(--text);margin-bottom:8px;}.step-indicator{color:var(--muted);font-size:14px;margin-bottom:18px;}.step-number{color:var(--primary);font-weight:700;}.progress-bar{width:100%;height:6px;background:#ececec;border-radius:10px;overflow:hidden;}.progress-fill{width:50%;height:100%;background:var(--primary);}.register-form{display:grid;gap:1rem;}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}.form-group{display:flex;flex-direction:column;}.full-width{grid-column:1 / -1;}.form-label{margin-bottom:8px;font-size:14px;font-weight:500;color:#333;}.form-input,.form-select,.form-textarea{width:100%;background:#f4f7fc;border:1px solid #dfe3ea;border-radius:12px;color:#333;font-size:14px;font-family:'Poppins',sans-serif;padding:14px 14px 14px 45px;transition:.3s;}.form-textarea{min-height:120px;resize:none;}.form-input:focus,.form-select:focus,.form-textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(217,107,28,.12);}.btn-submit{width:100%;margin-top:25px;padding:16px;border:none;border-radius:12px;background:var(--primary);color:var(--surface);font-size:15px;font-weight:600;cursor:pointer;display:flex;justify-content:center;align-items:center;gap:10px;transition:.3s;}.btn-submit:hover{background:var(--primary-dark);transform:translateY(-2px);}.divider{text-align:center;margin:25px 0 15px;color:#999;}.login-link{text-align:center;font-size:14px;color:var(--muted);}.login-link a{color:var(--primary);text-decoration:none;font-weight:600;}.login-link a:hover{text-decoration:underline;}.error-message{margin-top:6px;color:#e74c3c;font-size:12px;}
@media(max-width:1100px){.content-wrapper{flex-direction:column;}.left-section{text-align:center;max-width:800px;}.hero-title{font-size:48px;}}@media(max-width:768px){.header{padding:15px 20px;}.hero-title{font-size:38px;}.hero-subtitle{font-size:15px;}.register-card{padding:25px;}.form-grid{grid-template-columns:1fr;}.form-title{font-size:28px;}}
</style>