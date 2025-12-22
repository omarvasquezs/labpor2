<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
      <h2 class="fw-bold">Producción</h2>
      <button class="btn btn-warning fw-bold text-dark px-4" @click="$router.push('/produccion/create')">
        Crear Registro de Producción
      </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-body p-4">
        <!-- Table -->
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr class="text-secondary" style="font-size: 0.9rem;">
                <th>ID</th>
                <th>Etapa</th>
                <th>Operador</th>
                <th>Cantidad Buena</th>
                <th>Fecha</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in productionRecords" :key="item.id">
                <td>#{{ item.id }}</td>
                <td>{{ item.etapa ? item.etapa.nombre : '-' }}</td>
                <td>{{ item.operador ? item.operador.name : '-' }}</td>
                <td>{{ item.cantidad_buena }}</td>
                <td>{{ new Date(item.created_at).toLocaleDateString() }}</td>
                <td class="text-end">
                  <router-link :to="`/produccion/${item.id}/edit`" class="text-warning text-decoration-none me-2">
                    <i class="bi bi-pencil-square"></i> Editar
                  </router-link>
                  <a href="#" class="text-danger text-decoration-none"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
              <tr v-if="productionRecords.length === 0">
                <td colspan="6" class="text-center py-4 text-secondary">
                  No se encontraron registros.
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

const productionRecords = ref([]);

const fetchData = async () => {
  try {
    const response = await axios.get('/api/produccion');
    productionRecords.value = response.data;
  } catch (error) {
    console.error('Error fetching production records:', error);
  }
};

onMounted(() => {
  fetchData();
});
</script>
