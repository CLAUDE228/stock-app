<template>
  <div class="bg-white shadow px-6 py-4 flex justify-between items-center">
    
    <!-- Titre -->
    <h1 class="text-xl font-bold text-blue-600 flex items-center gap-2">
      📦 Stock Manager
    </h1>

    <!-- Actions -->
    <div class="flex items-center gap-4">

      <!-- Notification -->
      <button class="relative">
        🔔
        <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs px-1 rounded-full">
          3
        </span>
      </button>

      <!-- User -->
      <div class="flex items-center gap-2">
        <span class="text-gray-600">Admin</span>
        <div class="w-8 h-8 bg-blue-500 text-white flex items-center justify-center rounded-full">
          A
        </div>
      </div>

    </div>
  </div>
</template>
