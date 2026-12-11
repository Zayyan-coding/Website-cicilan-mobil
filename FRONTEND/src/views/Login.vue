<script setup>
import { ref, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import { saveLogin, flash, setFlash } from '../auth'

const router = useRouter()
const idCard = ref('')
const password = ref('')
const error =  ref('')
const loading = ref(false)

onBeforeUnmount(() => setFlash(''))

async function login() {
    error.value = ''
    loading.value = true
    try {
        const res = await api.post('/auth/login', {
            id_card_number: idCard.value,
            password: password.value,
        })
        saveLogin(res.data)
        setFlash('')
        router.replace({ name: 'dashboard'})
    } catch (e) {
        error.value = e.response?.data?.message || 'Something went wrong, please try again'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="container">
        <div class="card login-card shadow-sm">
            <div class="card_body">
                <h4 class="card-title fw-normal">Society Login</h4>
                <p class="text-muted small">Login using your ID card number and password</p>

                <div v-if="flash.text" class="alert alert-success py-2 small">{{ flash.text }}</div>
                <div v-if="error" class="alert alert-danger py-2 small">{{ error }}</div>

                <form @submit.prevent="login">
                    <div class="mb-3">
                        <label class="form-label" small>Password</label>
                        <input v-model="password" type="password" class="form-control form-control-sm" required />
                    </div>
                    <button class="btn btn-navy btn-sm w-100" :disabled="loading">Login</button>
                </form>
            </div>
        </div>
    </div>
</template>