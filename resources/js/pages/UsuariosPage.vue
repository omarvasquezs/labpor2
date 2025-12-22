<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
      <div>
        <small class="d-block text-secondary">Users > Listado</small>
        <h2 class="fw-bold">Users</h2>
      </div>
      <router-link to="/usuarios/create" class="btn btn-warning fw-bold text-dark px-4">
        Crear user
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
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th class="text-end"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in usuarios" :key="item.email">
                <td><input type="checkbox" class="form-check-input me-2"> {{ item.name }}</td>
                <td>{{ item.email }}</td>
                <td>
                  <span class="badge" :class="getRoleBadgeClass(item.role)">
                    {{ item.role }}
                  </span>
                </td>
                <td class="text-end">
                  <router-link :to="`/usuarios/${item.id}/edit`" class="text-warning text-decoration-none me-2">
                    <i class="bi bi-pencil-square"></i> Editar
                  </router-link>
                  <a href="#" class="text-warning text-decoration-none"><i class="bi bi-key"></i> Cambiar Contraseña</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <span class="text-secondary">Se muestran de 1 a 4 de 4 resultados</span>
          <nav>
            <ul class="pagination mb-0">
              <li class="page-item disabled"><a class="page-link" href="#">&lt;</a></li>
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item disabled"><a class="page-link" href="#">&gt;</a></li>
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

const usuarios = ref([]);

const fetchData = async () => {
  try {
    const response = await axios.get('/api/usuarios');
    usuarios.value = response.data;
  } catch (error) {
    console.error('Error fetching usuarios:', error);
  }
};

onMounted(() => {
  fetchData();
});

const getRoleBadgeClass = (role) => {
  switch (role) {
    case 'admin': return 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25';
    case 'designer': return 'bg-success bg-opacity-10 text-success border border-success border-opacity-25';
    case 'client': return 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25';
    default: return 'bg-secondary text-white';
  }
}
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
