<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
      <div>
        <small class="d-block text-secondary">Solicitudes De Arte > Listado</small>
        <h2 class="fw-bold">Solicitudes De Arte</h2>
      </div>
      <router-link to="/solicitudes/create" class="btn btn-warning fw-bold text-dark px-4">
        Crear Solicitud de Arte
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
                <th>No Solicitud</th>
                <th>Título</th> <!-- Renamed from Orden -->
                <th>Cliente</th> <!-- Added -->
                <th>Diseñador</th>
                <th>Estado</th>
                <th>Entrega</th> <!-- Renamed from Aprobado -->
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in solicitudes" :key="item.id">
                <td><input type="checkbox" class="form-check-input me-2"> {{ item.id }}</td>
                <td>{{ item.orden ? `${item.orden.codigo} - ${item.orden.producto}` : item.titulo }}</td>
                <td>{{ item.orden ? item.orden.cliente : item.cliente }}</td>
                <td>{{ item.designer ? item.designer.name : '-' }}</td>
                <td>
                  <span class="badge bg-light text-dark border">{{ item.estado }}</span>
                </td>
                <td>{{ item.fecha_entrega }}</td>
                <td class="text-end">
                  <router-link :to="`/solicitudes/${item.id}/edit`" class="text-warning text-decoration-none me-2">
                    <i class="bi bi-pencil-square"></i> Editar
                  </router-link>
                  <a href="#" class="text-danger text-decoration-none"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <span class="text-secondary">Se muestran de 1 a 10 de 18 resultados</span>
          <nav>
            <ul class="pagination mb-0">
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">></a></li>
            </ul>
          </nav>
        </div>

      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const solicitudes = ref([]);

const fetchData = async () => {
  try {
    const response = await axios.get('/api/solicitudes');
    solicitudes.value = response.data;
  } catch (error) {
    console.error('Error fetching solicitudes:', error);
  }
};

onMounted(() => {
  fetchData();
});
</script>

<style scoped>
.page-link {
  color: #333;
  border: none;
  margin: 0 2px;
}

.page-item.active .page-link {
  background-color: #fcece4;
  color: #e67e22;
  font-weight: bold;
}
</style>
