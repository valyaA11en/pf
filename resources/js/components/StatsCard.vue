<template>
  <div class="card-premium soft-panel card-floating">
    <div class="flex flex-col">
      <div class="analytics-title">{{ title }}</div>
      <div class="analytics-value mt-2">{{ value }}</div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  value: [String, Number],
  color: String
})
</script>
