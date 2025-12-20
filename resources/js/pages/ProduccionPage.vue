<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
      <h2 class="fw-bold">Producción</h2>
      <button class="btn btn-warning fw-bold text-dark px-4" @click="$router.push('/produccion/create')">
        Crear Registro de Producción
      </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3 text-center py-5">
      <div class="card-body">
        <div class="mb-3 text-secondary">
          <i class="bi bi-x-circle fs-1"></i>
        </div>
        <h5 class="text-secondary">No se encontraron registros</h5>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
</script>
