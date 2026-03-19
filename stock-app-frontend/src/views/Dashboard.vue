<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <!-- Cartes -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <StatsCard title="Produits" :value="totalProducts" icon="" />
      <StatsCard title="Rupture" :value="outOfStock" icon="⚠️" />
      <StatsCard title="Ventes" :value="totalSales" icon="" />
    </div>

    <!-- Graphique -->
    <div class="bg-white p-5 rounded-xl shadow">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-bold">Statistiques des ventes</h2>
        <div class="flex gap-3">
          <button class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300" @click="exportPDF">
            Export PDF
          </button>
          <button class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300" @click="exportExcel">
            Export Excel
          </button>
        </div>
      </div>
      <Chart />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '../services/api'
import StatsCard from '../components/StatsCard.vue'
import Chart from '../components/Chart.vue'

const totalProducts = ref(0)
const outOfStock = ref(0)
const totalSales = ref(0)

const exportPDF = () => {
  window.open('http://localhost:8000/api/export/pdf', '_blank')
}

const exportExcel = () => {
  window.open('http://localhost:8000/api/export/excel', '_blank')
}

onMounted(async () => {
  const res = await api.get('/dashboard')

  totalProducts.value = res.data.total_products
  outOfStock.value = res.data.out_of_stock
  totalSales.value = res.data.total_sales
})
</script>
