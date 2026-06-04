import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/colaborador/HomeView.vue'
import AgendaView from '../views/colaborador/AgendaView.vue'
import MessagesView from '../views/colaborador/MessagesView.vue'
import ProfileView from '../views/colaborador/ProfileView.vue'
import AboutView from '../views/colaborador/AboutView.vue'
import BilleteraView from '../views/colaborador/Billetera.vue'
import DetalleLiquidacionView from '../views/colaborador/DetalleLiquidacion.vue'
import HistorialServiciosView from '../views/colaborador/HistorialServicios.vue'
import LoginView from '../views/colaborador/LoginView.vue'
import RegisterView from '../views/colaborador/RegisterView.vue'
import DocumentsView from '../views/colaborador/DocumentsView.vue'
import EsperaAprobacion from '../views/colaborador/EsperaAprobacion.vue' // Asegúrate de crear este archivo
import ServiciosView from '../views/colaborador/Servicios.view.vue' 

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/login', name: 'login', component: LoginView, meta: { guest: true } },
    { path: '/registro', name: 'register', component: RegisterView, meta: { guest: true } },
    { path: '/documentacion', name: 'documentacion', component: DocumentsView },
    { path: '/espera-aprobacion', name: 'espera-aprobacion', component: EsperaAprobacion }, // <--- Ruta agregada
    { path: '/', name: 'home', component: HomeView, meta: { requiresAuth: true } },
    { path: '/servicios', name: 'servicios', component: ServiciosView, meta: { requiresAuth: true } },
    { path: '/agenda', name: 'agenda', component: AgendaView, meta: { requiresAuth: true } },
    { path: '/mensajes', name: 'mensajes', component: MessagesView, meta: { requiresAuth: true } },
    { path: '/perfil', name: 'perfil', component: ProfileView, meta: { requiresAuth: true } },
    { path: '/about', name: 'about', component: AboutView, meta: { requiresAuth: true } },
    { path: '/billetera', name: 'billetera', component: BilleteraView, meta: { requiresAuth: true } },
    { path: '/detalle-liquidacion', name: 'detalle-liquidacion', component: DetalleLiquidacionView, meta: { requiresAuth: true } },
    { path: '/historial-servicios', name: 'historial-servicios', component: HistorialServiciosView, meta: { requiresAuth: true } },
    { path: '/:pathMatch(.*)*', redirect: '/login' },
  ],
})

// GUARDIA DE NAVEGACIÓN (Consolidada en un solo bloque)
router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem('authenticated') === 'true'

  if (to.meta.requiresAuth && !isAuthenticated) {
    next({ name: 'login' })
  } else if (to.meta.guest && isAuthenticated) {
    next({ name: 'home' })
  } else {
    next()
  }
})

export default router