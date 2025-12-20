<template>
    <MainLayout>
        <div class="mb-4 text-white">
            <small class="d-block text-secondary">Registros De Producción > Crear</small>
            <h2 class="fw-bold">Crear Registro De Producción</h2>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <form>
                    <div class="row g-4 mb-4">
                        <!-- Etapa de Producción -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Etapa de Producción<span
                                    class="text-danger">*</span></label>
                            <SearchableSelect v-model="form.etapa" :options="etapaOptions"
                                placeholder="Seleccione una opción" />
                        </div>

                        <!-- Operador -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Operador</label>
                            <SearchableSelect v-model="form.operador" :options="operadorOptions"
                                placeholder="Seleccione una opción" />
                        </div>

                        <!-- Cantidad Buena -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Cantidad Buena<span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control bg-white py-2" v-model="form.cantidadBuena">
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
                            style="background-color: #e67e22; border-color: #e67e22;">Crear</button>
                        <button type="button" class="btn btn-light fw-bold px-4 py-2">Crear y crear otro</button>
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
import { ref, onMounted } from 'vue';
import axios from 'axios';

const form = ref({
    etapa: '',
    operador: '',
    cantidadBuena: 0,
    notas: ''
});

const etapaOptions = ref([]);
const operadorOptions = ref([]);

const fetchData = async () => {
    try {
        const [etapasRes, usersRes] = await Promise.all([
            axios.get('/api/etapas'),
            axios.get('/api/usuarios')
        ]);

        etapaOptions.value = etapasRes.data.map(e => ({
            value: e.id, // sending ID
            label: e.nombre
        }));

        // Filter for operators or show all with label
        operadorOptions.value = usersRes.data
            .filter(u => u.role === 'operator') // Client side filter for now
            .map(u => ({
                value: u.id,
                label: u.name
            }));

    } catch (error) {
        console.error('Error fetching options:', error);
    }
};

onMounted(() => {
    fetchData();
});
</script>
