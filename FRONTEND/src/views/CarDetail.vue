<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'
import { rupiah } from '../utils'
import { setFlash } from '../auth'

const route = useRoute()
const router = useRouter()

const car = ref(null)
const income = ref(0)
const months = ref(null)
const notes = ref('')
const sending = ref(false)

const nominal = computed(() => {
  if (!car.value || !months.value) return 0
  return Math.floor(Number(car.value.price) / months.value)
})

const enough = computed(() => income.value >= nominal.value)

onMounted(async () => {
  try {
    const [c, v] = await Promise.all([
      api.get('/instalment_cars/' + route.params.id),
      api.get('/validations'),
    ])
    car.value = c.data.instalment
    income.value = Number(v.data.validation?.income || 0)
    months.value = car.value.available_month[0]?.month ?? null
  } catch (e) {
    setFlash(e.response?.data?.message || 'Car not found', 'danger')
    router.replace({ name: 'dashboard' })
  }
})

async function apply() {
  if (!enough.value) return
  sending.value = true
  try {
    const res = await api.post('/applications', {
      instalment_id: car.value.id,
      months: months.value,
      notes: notes.value,
    })
    setFlash(res.data.message)
  } catch (e) {
    setFlash(e.response?.data?.message || 'Failed to apply', 'danger')
  } finally {
    sending.value = false
    router.replace({ name: 'dashboard' })
  }
}
</script>

<template>
  <template v-if="car">
    <div class="page-header text-center">
      <div class="container">
        <h1>{{ car.car }}</h1>
        <small class="text-muted">Brand : {{ car.brand }}</small>
      </div>
    </div>

    <div class="container px-5">
      <h4 class="fw-normal mb-1">Description</h4>
      <p class="small">{{ car.description }}</p>

      <h4 class="fw-normal">Price : <span class="badge badge-navy fs-6">{{ rupiah(car.price) }}</span></h4>

      <h4 class="fw-normal mt-4">Select Months</h4>
      <select v-model="months" class="form-select form-select-sm mb-3">
        <option v-for="m in car.available_month" :key="m.month" :value="m.month">{{ m.description }}</option>
      </select>

      <h4 class="fw-normal">Nominal/Month : <span class="badge badge-navy fs-6">{{ rupiah(nominal) }}</span></h4>

      <div v-if="!enough" class="alert alert-danger py-2 small mt-3">
        Your income ({{ rupiah(income) }}) is not enough for this instalment.
      </div>

      <label class="small mt-3 mb-1">Notes</label>
      <textarea v-model="notes" rows="4" class="form-control form-control-sm mb-3"
        placeholder="Explain why your installment should be approved"></textarea>

      <button class="btn btn-navy" :disabled="!enough || sending" @click="apply">Apply</button>
    </div>
  </template>
</template>