<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../api'

const cars = ref([])
const applied = ref([])

const appliedIds = computed(() => applied.value.map((a) => a.id))
const hasApplied = computed(() => applied.value.length > 0)

const monthText = (car) => car.available_month.map((m) => m.description).join(', ')

onMounted(async () => {
  const [c, a] = await Promise.all([api.get('/instalment_cars'), api.get('/applications')])
  cars.value = c.data.cars
  applied.value = a.data.instalments
})
</script>

<template>
  <div class="page-header">
    <div class="container px-5"><h1>Cars</h1></div>
  </div>

  <div class="container px-5">
    <h5 class="fw-light text-muted mb-3">List of Cars</h5>

    <div v-for="car in cars" :key="car.id"
      :class="['car-item row align-items-center g-2 mx-0', { done: appliedIds.includes(car.id) }]">
      <div class="col-md-5">
        <div class="car-name">{{ car.car }}</div>
        <small>{{ car.description }}</small>
      </div>
      <div class="col-md-4 months">
        <strong class="small">Available Month</strong><br />
        <small>{{ monthText(car) }}</small>
      </div>
      <div class="col-md-3">
        <div v-if="appliedIds.includes(car.id)" class="submitted-box">Instalment has been submitted</div>
        <router-link v-else :to="'/cars/' + car.id" class="btn btn-danger btn-sm w-100">Detail</router-link>
      </div>
    </div>

    <p v-if="hasApplied" class="small text-muted">
      You already have an application, so no other car can be submitted.
    </p>
  </div>
</template>