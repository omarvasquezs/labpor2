<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
      <div>
        <small class="d-block text-secondary">Órdenes > Listado</small>
        <h2 class="fw-bold">Órdenes</h2>
      </div>
      <router-link to="/ordenes/create" class="btn btn-warning fw-bold text-dark px-4">
        Crear Orden
      </router-link>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-body p-4">
        <!-- Filters -->
        <div class="d-flex justify-content-end mb-3">
          <div class="input-group" style="width: 300px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control border-start-0 ps-0" placeholder="Buscar">
            <button class="btn btn-outline-secondary"><i class="bi bi-grid-3x3-gap-fill"></i></button>
          </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr class="text-secondary" style="font-size: 0.9rem;">
                <th>Código</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Vencimiento</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in ordenes" :key="item.id">
                <td><input type="checkbox" class="form-check-input me-2"> {{ item.codigo }}</td>
                <td>{{ item.cliente }}</td>
                <td>{{ item.producto }}</td>
                <td>{{ item.cantidad }}</td>
                <td>
                  <span class="badge bg-warning text-dark border border-warning bg-opacity-25">{{ item.estado }}</span>
                </td>
                <td>{{ item.fecha_entrega }}</td>
                <td class="text-end">
                  <router-link :to="`/ordenes/${item.id}/edit`" class="text-warning text-decoration-none me-2">
                    <i class="bi bi-pencil-square"></i> Editar
                  </router-link>
                  <a href="#" class="text-danger text-decoration-none"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const ordenes = ref([]);

const fetchData = async () => {
  try {
    const response = await axios.get('/api/ordenes');
    ordenes.value = response.data;
  } catch (error) {
    console.error('Error fetching ordenes:', error);
  }
};

onMounted(() => {
  fetchData();
});
</script>
