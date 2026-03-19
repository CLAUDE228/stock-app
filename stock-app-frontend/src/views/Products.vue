<template>
  <div class="space-y-6">
    <div class="bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold mb-4">Produits</h1>

      <div class="grid gap-4 sm:grid-cols-2">
        <input
          v-model="search"
          placeholder="Recherche produit..."
          class="border border-gray-300 rounded-md px-3 py-2"
        />
      </div>

      <form @submit.prevent="addProduct" class="grid gap-4 sm:grid-cols-4 mt-4">
        <input
          v-model="name"
          placeholder="Nom"
          required
          class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
        />
        <input
          v-model.number="price"
          type="number"
          placeholder="Prix"
          required
          class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
        />
        <input
          v-model.number="quantity"
          type="number"
          placeholder="Quantité"
          required
          class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
        />
        <button
          class="bg-blue-600 text-white rounded-md px-6 py-2 hover:bg-blue-500 transition-colors"
        >
          {{ productId ? 'Mettre à jour' : 'Ajouter' }}
        </button>
      </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
      <h2 class="text-xl font-semibold mb-4">Liste des produits</h2>

      <ul class="space-y-3">
        <li
          v-for="p in filteredProducts"
          :key="p.id"
          class="flex items-center justify-between border-b border-gray-200 pb-3"
        >
          <div>
            <p class="font-medium">{{ p.name }}</p>
            <p class="text-sm" :class="p.quantity === 0 ? 'text-red-600 font-bold' : 'text-green-600'">
              <span v-if="p.quantity === 0">Rupture</span>
              <span v-else>{{ p.quantity }} en stock</span>
            </p>
          </div>

          <div class="flex gap-2">
            <button
              class="text-sm text-blue-600 hover:underline"
              @click="editProduct(p)"
            >
              ✏️
            </button>
            <button
              class="text-sm text-red-600 hover:underline"
              @click="deleteProduct(p.id)"
            >
              Supprimer
            </button>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, onMounted } from 'vue'
import api from '../services/api'

const products = ref<any[]>([])
const name = ref('')
const price = ref(0)
const quantity = ref(0)
const search = ref('')
const productId = ref<number | null>(null)

const fetchProducts = async () => {
  const res = await api.get('/products')
  products.value = res.data
}

const addProduct = async () => {
  if (productId.value) {
    await api.put(`/products/${productId.value}`, {
      name: name.value,
      price: price.value,
      quantity: quantity.value
    })
  } else {
    await api.post('/products', {
      name: name.value,
      price: price.value,
      quantity: quantity.value
    })
  }

  productId.value = null
  name.value = ''
  price.value = 0
  quantity.value = 0
  fetchProducts()
}

const deleteProduct = async (id: number) => {
  await api.delete(`/products/${id}`)
  fetchProducts()
}

const editProduct = (product: any) => {
  name.value = product.name
  price.value = product.price
  quantity.value = product.quantity
  productId.value = product.id
}

const filteredProducts = computed(() =>
  products.value.filter((p: any) =>
    p.name.toLowerCase().includes(search.value.toLowerCase())
  )
)

onMounted(fetchProducts)
</script>
