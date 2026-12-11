<script setup>
import { useRouter } from 'vue-router'
import api from './api'
import { auth, clearLogin, setFlash } from './auth';
import { use } from 'react';

const router = useRouter()

async function logout() {
  try {
    await api.post('/auth/logout')
  } catch (e) {

  }
  clearLogin()
  setFlash('Logout success')

  router.replace({ name: 'login'})
}
</script>

<template>
  <nav class="navbar navbar-navy">
    <div class="container d-flex justify-content-between">
      <router-link class="navbar-brand ms-4" :to="auth.token ? '/dashboard' : '/login'">
        Installment Cars
      </router-link>

      <div class="d-flex align-items-center me-4">
        <template v-if="auth.token">
          <span class="nav-user me-3">{{ auth.name }}</span>
          <a href="#" class="nav-link p-0" @click.prevent="logout">Logout</a>
        </template>
        <router-link v-else class="nav-link p-0" to="/login">Login</router-link>
      </div>
    </div>
  </nav>

  <router-view />

  <footer class="footer-text text-center">Copyright &copy; 2026 - Web Tech ID</footer>
</template>