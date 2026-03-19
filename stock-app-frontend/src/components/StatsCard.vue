<template>
  <div class= bg-white p-5 rounded-xl shadow flex justify-between items-center>
    <div>
      <p class=text-gray-500>{{ title }}</p>
      <h2 class=text-2xl font-bold>{{ value }}</h2>
    </div>
    <div class=text-3xl>{{ icon }}</div>
  </div>
</template>

<script setup lang=ts>
defineProps<{
  title: string
  value: number
  icon: string
}>()
</script>
