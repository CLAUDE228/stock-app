<template>
  <div class="flex h-screen bg-gray-100">
    
    <!-- Sidebar -->
    <Sidebar />

    <!-- Main -->
    <div class="flex-1 flex flex-col">

      <!-- Navbar -->
      <Navbar />

      <!-- Content -->
      <main class="p-6 overflow-y-auto">
        <router-view />
      </main>

    </div>
  </div>
</template>

<script setup lang="ts">
import Sidebar from './components/Sidebar.vue'
import Navbar from './components/Navbar.vue'
</script>
