<template>
  <div class="space-y-6">
    <div class="bg-white rounded-xl shadow p-6">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Ventes</h1>
        <div class="flex gap-2">
          <button
            class="px-4 py-1 rounded border border-gray-300 text-sm hover:bg-gray-100"
            @click="exportPDF"
          >
            Export PDF
          </button>
          <button
            class="px-4 py-1 rounded border border-gray-300 text-sm hover:bg-gray-100"
            @click="exportExcel"
          >
            Export Excel
          </button>
        </div>
      </div>

      <div class="grid gap-4 sm:grid-cols-2 items-end">
        <div>
          <label class="block text-gray-600 mb-1">Produit</label>
          <select
            v-model="productId"
            class="w-full border border-gray-300 rounded-md px-3 py-2"
          >
            <option
              v-for="p in products"
              :key="p.id"
              :value="p.id"
            >
              {{ p.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-gray-600 mb-1">Quantité</label>
          <input
            v-model.number="quantity"
            type="number"
            min="1"
            placeholder="Quantité"
            class="w-full border border-gray-300 rounded-md px-3 py-2"
          />
        </div>

        <button
          class="bg-blue-600 text-white rounded-md px-6 py-2 hover:bg-blue-500 transition-colors"
          @click="sell"
          :disabled="!productId"
        >
          Vendre
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '../services/api'

const products = ref<any[]>([])
const productId = ref<number | null>(null)
const quantity = ref(1)

const fetchProducts = async () => {
  const res = await api.get('/products')
  products.value = res.data
  if (!productId.value && products.value.length) {
    productId.value = products.value[0].id
  }
}

const sell = async () => {
  if (!productId.value) return

  try {
    await api.post('/sales', {
      product_id: productId.value,
      quantity: quantity.value
    })
    await fetchProducts()
    alert('✅ Vente réussie')
  } catch (error: any) {
    alert(error?.response?.data?.message || 'Erreur')
  }
}

const exportPDF = () => {
  window.open('http://localhost:8000/api/export/pdf', '_blank')
}

const exportExcel = () => {
  window.open('http://localhost:8000/api/export/excel', '_blank')
}

onMounted(fetchProducts)
</script>
