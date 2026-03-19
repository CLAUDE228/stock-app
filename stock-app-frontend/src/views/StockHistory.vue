<template>
  <div class="space-y-6">
    <div class="bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold mb-4">Historique des stocks</h1>

      <ul class="space-y-3">
        <li v-for="item in history" :key="item.id" class="border-b border-gray-200 pb-3">
          <p>
            <strong>{{ item.product?.name }}</strong> - {{ item.quantity }} ({{ item.type }})
          </p>
          <p class="text-sm text-gray-500">{{ item.created_at }}</p>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '../services/api'

const history = ref<any[]>([])

onMounted(async () => {
  const res = await api.get('/stock-history')
  history.value = res.data
})
</script>
