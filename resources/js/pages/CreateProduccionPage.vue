<template>
    <MainLayout>
        <div class="mb-4 text-white">
            <small class="d-block text-secondary">Registros De Producción > {{ isEditMode ? 'Editar' : 'Crear'
                }}</small>
            <h2 class="fw-bold">{{ isEditMode ? 'Editar Registro De Producción' : 'Crear Registro De Producción' }}</h2>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <form @submit.prevent="handleSubmit">
                    <div class="row g-4 mb-4">
                        <!-- Etapa de Producción -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Etapa de Producción<span
                                    class="text-danger">*</span></label>
                            <SearchableSelect v-model="form.etapa_id" :options="etapaOptions"
                                placeholder="Seleccione una opción" />
                        </div>

                        <!-- Operador -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Operador</label>
                            <SearchableSelect v-model="form.operador_id" :options="operadorOptions"
                                placeholder="Seleccione una opción" />
                        </div>

                        <!-- Cantidad Buena -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Cantidad Buena<span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control bg-white py-2" v-model="form.cantidad_buena">
                        </div>

                        <!-- Notas -->
                        <div class="col-12">
                            <label class="form-label text-white fw-bold small">Notas</label>
                            <textarea class="form-control bg-white py-2" rows="3" v-model="form.notas"></textarea>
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
    etapa_id: '', // Changed from 'etapa' to match DB field
    operador_id: '', // Changed from 'operador' to match DB field
    cantidad_buena: 0, // Changed camelCase to snake_case if DB demands or mapper needed, checking controller suggests snake_case in input
    notas: ''
});

const etapaOptions = ref([]);
const operadorOptions = ref([]);

const fetchDataForEdit = async () => {
    if (!isEditMode.value) return;
    try {
        const response = await axios.get(`/api/produccion/${route.params.id}`);
        const data = response.data;
        // Map backend data to form
        form.value = {
            etapa_id: data.etapa_id,
            operador_id: data.operador_id,
            cantidad_buena: data.cantidad_buena,
            notas: data.notas
        };
    } catch (error) {
        console.error('Error fetching production record:', error);
    }
};

const fetchData = async () => {
    try {
        const [etapasRes, usersRes] = await Promise.all([
            axios.get('/api/etapas'),
            axios.get('/api/usuarios')
        ]);

        etapaOptions.value = etapasRes.data.map(e => ({
            value: e.id,
            label: e.nombre
        }));

        operadorOptions.value = usersRes.data
            .filter(u => u.role === 'operator')
            .map(u => ({
                value: u.id,
                label: u.name
            }));

        await fetchDataForEdit();

    } catch (error) {
        console.error('Error fetching options:', error);
    }
};

const handleSubmit = async () => {
    try {
        if (isEditMode.value) {
            await axios.put(`/api/produccion/${route.params.id}`, form.value);
        } else {
            await axios.post('/api/produccion', form.value);
        }
        router.push('/produccion');
    } catch (error) {
        console.error('Error saving production record:', error);
    }
};

onMounted(() => {
    fetchData();
});
</script>
