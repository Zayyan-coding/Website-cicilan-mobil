import { createRouter, createWebHashHistory } from 'vue-router'
import { auth } from './auth'
import Login from './views/Login.vue'
import Dashboard from './views/Dashboard.vue'
import RequestValidation from './views/RequestValidation.vue'
import Cars from './views/Cars.vue'
import CarDetail from './views/CarDetail.vue'

const routes = [
  { path: '/', redirect: '/dashboard' },
  { path: '/login', name: 'login', component: Login, meta: { guest: true } },
  { path: '/dashboard', name: 'dashboard', component: Dashboard, meta: { auth: true } },
  { path: '/validation', name: 'validation', component: RequestValidation, meta: { auth: true } },
  { path: '/cars', name: 'cars', component: Cars, meta: { auth: true } },
  { path: '/cars/:id', name: 'car-detail', component: CarDetail, meta: { auth: true } },
]

const router = createRouter({
  history: createWebHashHistory(),
  routes,
})

router.beforeEach((to) => {
  if (to.meta.auth && !auth.token) return { name: 'login' }
  if (to.meta.guest && auth.token) return { name: 'dashboard' }
})

export default router