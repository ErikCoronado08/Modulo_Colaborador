<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const mensajesAPI = ref([])
const cargando = ref(true)

// Función para obtener los mensajes desde Laravel
const cargarMensajes = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/dashboard')
    mensajesAPI.value = respuesta.data.mensajes || []
  } catch (error) {
    console.error("Error al cargar los mensajes:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarMensajes()
})
</script>

<template>
  <main class="page messages-page">
    <section class="page-header">
      <div>
        <p class="small-label">Mensajes</p>
        <h1>Comunícate con tus clientes</h1>
      </div>
    </section>

    <section class="messages-grid">
      
      <!-- Panel Izquierdo: Lista de Conversaciones (Por ahora dejamos estos de ejemplo visual) -->
      <aside class="conversations-panel">
        <div class="panel-header">
          <h2>Conversaciones</h2>
          <input type="search" placeholder="Buscar conversación..." />
        </div>

        <div class="conversation-item active">
          <div class="avatar orange">MA</div>
          <div>
            <strong>María García</strong>
            <p>Último mensaje recibido...</p>
          </div>
          <span class="conversation-time">Hoy</span>
        </div>

        <div class="conversation-item">
          <div class="avatar green">CA</div>
          <div>
            <strong>Carlos Mendoza</strong>
            <p>¿A qué hora llegas?</p>
          </div>
          <span class="conversation-time">9:15 AM</span>
        </div>
      </aside>

      <!-- Panel Derecho: Chat Activo -->
      <section class="chat-panel">
        <div class="chat-header">
          <div>
            <strong>María García</strong>
            <span>En línea</span>
          </div>
        </div>

        <div class="chat-messages">
          <!-- Mostrar mensaje de carga -->
          <div v-if="cargando" class="text-center text-[#c85f10] text-sm font-bold py-4 animate-pulse">
            Cargando historial de chat...
          </div>
          
          <!-- Lista dinámica de mensajes desde MongoDB -->
          <template v-else>
            <!-- Mensaje de prueba simulado para dar contexto a la respuesta de Eduardo -->
            <div class="message received">
              <p>Hola Eduardo, ¿ya estás en camino?</p>
              <span>10:15 AM</span>
            </div>

            <!-- Aquí iteramos los mensajes reales que vienen de tu Base de Datos -->
            <div 
              v-for="msg in mensajesAPI" 
              :key="msg._id" 
              :class="['message', msg.tipo === 'enviado' ? 'sent' : 'received']"
            >
              <p>{{ msg.contenido }}</p>
              <span>{{ msg.hora }}</span>
            </div>
            
            <div v-if="mensajesAPI.length === 0" class="text-center text-gray-400 text-sm mt-4">
              No hay mensajes en esta conversación.
            </div>
          </template>
        </div>

        <div class="chat-input">
          <input type="text" placeholder="Escribe un mensaje..." />
          <button>Enviar</button>
        </div>
      </section>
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
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 1.5rem 1.75rem;
  box-shadow: 0 20px 45px rgba(45, 28, 17, 0.05);
}

.page-header h1 {
  margin: 0;
  font-size: 2rem;
  color: #2b2118;
}

.small-label {
  text-transform: uppercase;
  color: #c85f10;
  letter-spacing: 0.12em;
  font-size: 0.75rem;
  margin-bottom: 0.5rem;
}

.messages-grid {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 1.5rem;
}

.conversations-panel,
.chat-panel {
  background: #fff;
  border: 1px solid rgba(232, 215, 198, 0.6);
  border-radius: 1.75rem;
  padding: 1.25rem;
  box-shadow: 0 18px 30px rgba(45, 28, 17, 0.05);
}

.panel-header {
  display: grid;
  gap: 1rem;
  margin-bottom: 1rem;
}

.panel-header h2 {
  margin: 0;
  font-size: 1.2rem;
  color: #732D14;
}

.panel-header input {
  width: 100%;
  padding: 0.95rem 1rem;
  border-radius: 999px;
  border: 1px solid rgba(242, 114, 46, 0.18);
  background: #fff7f1;
  color: #732D14;
}

.panel-header input::placeholder {
  color: rgba(242, 114, 46, 0.6);
}

.conversation-item {
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 0.85rem;
  align-items: center;
  padding: 1rem;
  border-radius: 1.25rem;
  cursor: pointer;
  transition: background 0.2s ease, border-color 0.2s ease;
  border: 1px solid transparent;
}

.conversation-item:hover,
.conversation-item.active {
  background: #fff4f0;
  border-color: rgba(232, 215, 198, 0.65);
}

.avatar {
  width: 46px;
  height: 46px;
  display: grid;
  place-items: center;
  border-radius: 999px;
  color: white;
  font-weight: 700;
}

.avatar.orange { background: #F2762E; }
.avatar.green { background: #22c55e; }

.conversation-item strong {
  display: block;
}

.conversation-item p {
  margin: 0.35rem 0 0;
  color: #7B6A5E;
  font-size: 0.95rem;
}

.conversation-time {
  color: #e2c8b0;
  font-size: 0.85rem;
}

.chat-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(232, 215, 198, 0.6);
  padding-bottom: 1rem;
  margin-bottom: 1rem;
}

.chat-header strong {
  font-size: 1.1rem;
  color: #732D14;
}

.chat-header span {
  color: #22c55e;
  font-size: 0.95rem;
}

.chat-messages {
  display: grid;
  gap: 0.9rem;
}

.message {
  max-width: 74%;
  padding: 1rem 1.1rem;
  border-radius: 1.25rem;
  display: inline-grid;
  gap: 0.35rem;
}

.message.received {
  background: #fdf3ed;
  color: #5a432f;
}

.message.sent {
  background: #f28729;
  color: #fff;
  justify-self: end;
}

.chat-input {
  display: flex;
  gap: 0.75rem;
  margin-top: 1rem;
}

.chat-input input {
  flex: 1;
  padding: 1rem 1.25rem;
  border-radius: 999px;
  border: 1px solid rgba(242, 114, 46, 0.18);
  background: #fff7f1;
  color: #732D14;
}

.chat-input input::placeholder {
  color: rgba(115, 45, 20, 0.45);
}

.chat-input button {
  padding: 1rem 1.25rem;
  border-radius: 999px;
  border: none;
  background: #F2762E;
  color: white;
  cursor: pointer;
}

@media (max-width: 900px) {
  .messages-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<style scoped>
.page { color: #2b2118 !important; }
.conversations-panel, .chat-panel, .conversation-item, .chat-header, .panel-header { color: #2b2118 !important; }
.conversation-item strong, .conversation-item p, .conversation-time, .panel-header h2 { color: #5a4739 !important; }
.message.received, .message.sent { color: #2b2118 !important; }
.message.sent { color: #fff !important; }
.conversation-item { background: #fff !important; border-color: rgba(232,215,198,0.6) !important; }
</style>