<template>
  <div class="w-64 bg-blue-600 text-white flex flex-col p-5">

    <!-- Logo -->
    <h2 class="text-2xl font-bold mb-8 flex items-center gap-2">
      📊 Dashboard
    </h2>

    <!-- Menu -->
    <nav class="flex flex-col gap-3">

      <router-link 
        to="/" 
        class="p-3 rounded hover:bg-blue-500 transition flex items-center gap-2"
        active-class="bg-blue-500"
      >
        📊 Dashboard
      </router-link>

      <router-link 
        to="/products" 
        class="p-3 rounded hover:bg-blue-500 transition flex items-center gap-2"
        active-class="bg-blue-500"
      >
        📦 Produits
      </router-link>

      <router-link 
        to="/sales" 
        class="p-3 rounded hover:bg-blue-500 transition flex items-center gap-2"
        active-class="bg-blue-500"
      >
        💰 Ventes
      </router-link>

      <router-link 
        to="/stock-history" 
        class="p-3 rounded hover:bg-blue-500 transition flex items-center gap-2"
        active-class="bg-blue-500"
      >
        📦 Historique Stock
      </router-link>

    </nav>
  </div>
</template>
