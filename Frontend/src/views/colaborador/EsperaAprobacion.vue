<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const volverAlLogin = () => {
  // 1. Limpiamos el rastro de que el usuario está "logueado"
  localStorage.removeItem('token')
  localStorage.removeItem('authenticated')
  
  // 2. Ahora sí, el router nos dejará pasar a la vista pública de login
  router.push('/login')
}
</script>

<template>
  <div class="shell">
    <div class="card">
      <div class="icon">⏳</div>
      <h1>Documentación en revisión</h1>
      <p>Gracias por registrarte en JobHub. Tu expediente está siendo validado por nuestro equipo administrativo.</p>
      <p><b>Recibirás un correo electrónico cuando tu cuenta sea aprobada.</b></p>
      
      <!-- Cambiamos el click directo por nuestra nueva función -->
      <button @click="volverAlLogin" class="btn">Volver al login</button>
    </div>
  </div>
</template>

<style scoped>
.shell { display: grid; place-items: center; min-height: 100vh; background: #fff7f0; }
.card { background: white; padding: 40px; border-radius: 24px; text-align: center; max-width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
.icon { font-size: 50px; margin-bottom: 15px; }
.btn { margin-top: 20px; padding: 12px 25px; background: #D96B1C; color: white; border-radius: 10px; border: none; cursor: pointer; transition: 0.3s; }
.btn:hover { background: #B1541A; transform: translateY(-2px); }
</style>