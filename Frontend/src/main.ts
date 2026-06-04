import './assets/main.css'

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import axios from 'axios'

// CONFIGURACIÓN GLOBAL DE AXIOS
// Antes de que cualquier petición salga de Vue, le pegamos el Token de seguridad
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  
  // ESTA ES LA LÍNEA NUEVA: Le dice a Laravel que siempre responda en JSON
  config.headers['Accept'] = 'application/json' 
  
  return config
})

const app = createApp(App)

app.use(router)

app.mount('#app')