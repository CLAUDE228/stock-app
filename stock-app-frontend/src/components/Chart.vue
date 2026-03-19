<template>
  <div>
    <select v-model="type" class="mb-4 border rounded px-3 py-2 w-full max-w-xs" aria-label="Type de statistique">
      <option value="daily">Journalier</option>
      <option value="monthly">Mensuel</option>
      <option value="yearly">Annuel</option>
    </select>
    <div class="relative w-full h-64">
      <canvas ref="chartRef"></canvas>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted, ref, watch } from "vue"
import Chart from "chart.js/auto"
import type { Chart as ChartJS } from "chart.js"
import api from "../services/api"

const chartRef = ref<HTMLCanvasElement | null>(null)
const type = ref<"daily" | "monthly" | "yearly">("daily")
let chartInstance: ChartJS | null = null

const buildUrl = () => {
  if (type.value === "monthly") {
    return "/sales-monthly"
  }
  if (type.value === "yearly") {
    return "/sales-yearly"
  }
  return "/sales-stats"
}

const loadData = async () => {
  if (!chartRef.value) return
  
  try {
    const res = await api.get(buildUrl())
    const dataArray = Array.isArray(res.data) ? res.data : []
    const labels = dataArray.map((item: any) => item.date ?? item.month ?? item.year ?? "")
    const data = dataArray.map((item: any) => item.total)

    if (chartInstance) {
      chartInstance.destroy()
    }
    
    chartInstance = new Chart(chartRef.value, {
      type: "bar",
      data: {
        labels,
        datasets: [
          {
            label: "Ventes",
            data,
            backgroundColor: "rgba(59, 130, 246, 0.5)",
            borderColor: "rgb(59, 130, 246)",
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false
      }
    })
  } catch (error) {
    console.warn("API non disponible (Backend vide), impossible de charger le graphique pour l'instant.")
  }
}

onMounted(() => {
  loadData()
})

watch(type, () => {
  loadData()
})
</script>
