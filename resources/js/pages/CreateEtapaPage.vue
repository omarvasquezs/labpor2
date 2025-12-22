<template>
  <MainLayout>
    <div class="mb-4 text-white">
      <small class="d-block text-secondary">Etapas De Producción > {{ isEditMode ? 'Editar' : 'Crear' }}</small>
      <h2 class="fw-bold">{{ isEditMode ? 'Editar Etapa De Producción' : 'Crear Etapa De Producción' }}</h2>
    </div>

    <!-- Form -->
    <div class="row">
      <div class="col-12">
        <form @submit.prevent="handleSubmit">
          <div class="row g-4 mb-4">
            <!-- Orden -->
            <div class="col-md-6">
              <label class="form-label text-white fw-bold small">Orden<span class="text-danger">*</span></label>
              <SearchableSelect v-model="form.codigo_orden" :options="ordenOptions"
                placeholder="Seleccione una opción" />
            </div>

            <!-- Nombre -->
            <div class="col-md-6">
              <label class="form-label text-white fw-bold small">Nombre<span class="text-danger">*</span></label>
              <input type="text" class="form-control bg-white py-2" v-model="form.nombre">
            </div>

            <!-- Estado -->
            <div class="col-md-6">
              <label class="form-label text-white fw-bold small">Estado<span class="text-danger">*</span></label>
              <SearchableSelect v-model="form.estado" :options="estadoOptions" placeholder="Seleccione una opción" />
            </div>

            <!-- Bloqueado -->
            <div class="col-md-6 d-flex align-items-center mt-5">
              <div class="form-check form-switch ps-0 d-flex align-items-center">
                <input class="custom-switch" type="checkbox" id="bloqueado" v-model="form.bloqueado">
                <label class="form-check-label text-white fw-bold small ms-3" for="bloqueado">Bloqueado<span
                    class="text-danger">*</span></label>
              </div>
            </div>
          </div>

          <!-- Buttons -->
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-bold text-white px-4 py-2"
              style="background-color: #e67e22; border-color: #e67e22;">
              {{ isEditMode ? 'Guardar Cambios' : 'Crear' }}
            </button>
            <button type="button" class="btn btn-outline-light fw-bold px-4 py-2"
              @click="$router.back()">Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
import SearchableSelect from '@/components/SearchableSelect.vue';
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const isEditMode = computed(() => !!route.params.id);

const form = ref({
  codigo_orden: '', // Changed from 'orden' to match DB field (assuming 'codigo_orden' based on migrations)
  nombre: '',
  estado: 'pendiente',
  bloqueado: false
});

const ordenOptions = ref([]);

const estadoOptions = [
  { value: 'pendiente', label: 'Pendiente' },
  { value: 'progreso', label: 'En Progreso' },
  { value: 'completado', label: 'Completado' },
];

const fetchDataForEdit = async () => {
  if (!isEditMode.value) return;
  try {
    const response = await axios.get(`/api/etapas/${route.params.id}`);
    const data = response.data;
    form.value = {
      codigo_orden: data.codigo_orden,
      nombre: data.nombre,
      estado: data.estado,
      bloqueado: !!data.bloqueado
    };
  } catch (error) {
    console.error('Error fetching etapa:', error);
  }
};

const fetchData = async () => {
  try {
    const response = await axios.get('/api/ordenes');
    ordenOptions.value = response.data.map(o => ({
      value: o.codigo,
      label: o.codigo
    }));
    await fetchDataForEdit();
  } catch (error) {
    console.error('Error fetching ordenes:', error);
  }
};

const handleSubmit = async () => {
  try {
    if (isEditMode.value) {
      await axios.put(`/api/etapas/${route.params.id}`, form.value);
    } else {
      await axios.post('/api/etapas', form.value);
    }
    router.push('/etapas');
  } catch (error) {
    console.error('Error saving etapa:', error);
  }
};

onMounted(() => {
  fetchData();
});
</script>

<style scoped>
/* Custom Switch Styling to match screenshot */
.custom-switch {
  appearance: none;
  width: 48px;
  height: 26px;
  background-color: #e9ecef;
  border-radius: 20px;
  position: relative;
  cursor: pointer;
  transition: background-color 0.2s;
  outline: none;
}

.custom-switch::after {
  content: '';
  position: absolute;
  top: 3px;
  left: 3px;
  width: 20px;
  height: 20px;
  background-color: white;
  border-radius: 50%;
  transition: transform 0.2s;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

.custom-switch:checked {
  background-color: #e67e22;
  /* Orange accent */
}

.custom-switch:checked::after {
  transform: translateX(22px);
}
</style>
