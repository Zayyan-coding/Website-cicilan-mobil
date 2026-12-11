<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import api from '../api'
import { rupiah, formatDate } from '../utils'
import { flash, setFlash } from '../auth'

const validation = ref(null)
const applications = ref([])
const loading = ref(true)

const applyList = computed(() => {
    const list = []
    applications.value.forEach((car) => {
        car.applications.forEach((app) => list.push({ car, app}))
    })
    return list
})

const statusClass = (s) =>
   ({ pending: 'bg-info', accepted: 'bg-success', rejected: 'bg-danger'}[s] || 'bg-secondary')

const cap = (s) => s.charAt(0).toUpperCase() + s.slice (1)

onBeforeUnmount(() => setFlash(''))

onMounted(async () => {
    try{
        const v = await api.get('.validations')
        validation.value = v.data.validation
        if (validation.value && validation.value.status === 'accepted') {
            const a = await api.get('/applications')
            applications.value = a.data.intalments
        }
    } finally {
        loading.value = false
    }
})
</script>

<template>
    <div class="page-header">
        <div class="container px-5"><h1>Dashboard</h1></div>
    </div>

    <div class="container px-5">
        <div v-if="flash.text" :class="['alert', 'alert-' + flash.type, 'py-2', 'small']">
            {{ flash.text }}
        </div>

        <h5 class="section-title">My Data Validation</h5>

        <div v-if="!loading">
            <div v-if="!validation" class="card info-card">
                <div class="card-header">Data Validation</div>
                <div class="card-body p-2">
                    <router-link to="/validation" class="btn btn-navy btn-sm w-100">+ Request validation</router-link>
                </div>
            </div>

            <div v-else class="card info-card">
                <div class="card-header">Data Validation</div>
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <th>Status</th>
                            <td><span :class="['badge', statusClass(validation.status)]">{{ cap(validation.status) }}</span></td>
                        </tr>
                        <tr><th>Job</th><td>{{ validation.job || '-' }}</td></tr>
                        <tr><th>Income/Month</th><td>{{ validation.income ? rupiah(validation.income) : '-' }}</td></tr>
                        <tr><th>Validator</th><td>{{ validation.validator?.name || '-' }}</td></tr>
                        <tr><th>Validator Notes</th><td>{{ validation.validator_notes || '-' }}</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-5 mb-2">
                <h5 class="section-title mb-0">My Installment Cars</h5>
                <router-link
                  v-if="validation && validation.status === 'accepted'"
                  to="/cars"
                  class="btn btn-navy btn-sm px-5"
                >
                  + Add Installment Cars
            </router-link>
            </div>
        </div>

        <div v-if="!loading && (!validation || validation.status !== 'accepted')" class="alert alert-warning py-2 small">
            Your Validation must be approved by validator to Installment Cars.
        </div>

        <div v-for="(item, i) in applyList" :key="i" class="card info-card mb-3" style="max-width: 460px">
            <div class="card-header">{{ item.car.car }}</div>
            <table class="table table-sm mb-0">
                <tbody>
                    <tr><th>Description</th><td>{{ item.car.description }}</td></tr>
                    <tr><th>Price</th><td>{{ rupiah(item.car.price) }}</td></tr>
                    <tr>
                        <th>Installment</th>
                        <td>
                            {{ item.app.month }} Months
                            <span :class="['badge ms-1', statusClass(item.app.apply_status)]">{{ cap(item.app.apply_status) }}</span>
                        </td>
                    </tr>
                    <tr><th>Apply Date</th><td>{{ formatDate(item.app.date)  }}</td></tr>
                    <tr><th>Notes</th><td>{{ item.app.notes || '-' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</template>