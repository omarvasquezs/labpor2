<template>
  <LoadingSpinner />
  <router-view v-slot="{ Component }">
    <transition name="fade" mode="out-in">
      <component :is="Component" />
    </transition>
  </router-view>
</template>

<script setup>
import LoadingSpinner from './LoadingSpinner.vue';
</script>
