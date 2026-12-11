<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import { setFlash } from '../auth'

const router = useRouter()
const working = ref('yes')
const error = ref('')
const sending = ref(false)

const form = reactive({
  job: '',
  job_description: '',
  income: '',
  reason_accepted: '',
})

async function send() {
  error.value = ''

  if (!form.reason_accepted.trim()) {
    error.value = 'Reason accepted is required'
    return
  }

 
  const body = { reason_accepted: form.reason_accepted }
  if (working.value === 'yes') {
    body.job = form.job
    body.job_description = form.job_description
    body.income = form.income
  }

  sending.value = true
  try {
    const res = await api.post('/validation', body)
    setFlash(res.data.message)
    router.replace({ name: 'dashboard' })
  } catch (e) {
    const data = e.response?.data
    error.value = data?.message || 'Failed to send request'
    if (data?.errors) {
      error.value += ': ' + Object.values(data.errors).flat().join(' ')
    }
  } finally {
    sending.value = false
  }
}
</script>

<template>
  <div class="page-header">
    <div class="container px-5"><h1>Request Data Validation</h1></div>
  </div>

  <div class="container px-5">
    <div v-if="error" class="alert alert-danger py-2 small">{{ error }}</div>

    <form @submit.prevent="send">
      <div class="d-flex align-items-center mb-3">
        <label class="small me-2">Are you working?</label>
        <select v-model="working" class="form-select form-select-sm w-auto">
          <option value="yes">Yes, I have</option>
          <option value="no">No, I don't</option>
        </select>
      </div>

      <div v-if="working === 'yes'" style="max-width: 540px">
        <input v-model="form.job" type="text" class="form-control form-control-sm mb-2" placeholder="Your Job" />
        <textarea v-model="form.job_description" rows="4" class="form-control form-control-sm mb-2"
          placeholder="describe what you do in your job"></textarea>
        <input v-model="form.income" type="number" min="0" class="form-control form-control-sm mb-3"
          placeholder="Income (Rp)" />
      </div>

      <label class="small mb-1">Reason Accepted</label>
      <textarea v-model="form.reason_accepted" rows="5" class="form-control form-control-sm mb-4"
        placeholder="Explain why you should be accepted"></textarea>

      <button class="btn btn-navy btn-sm" :disabled="sending">Send Request</button>
    </form>
  </div>
</template>