<template>
    <MainLayout>
        <div class="mb-4 text-white">
            <small class="d-block text-secondary">Órdenes > {{ isEditMode ? 'Editar' : 'Crear' }}</small>
            <h2 class="fw-bold">{{ isEditMode ? 'Editar Orden' : 'Crear Orden' }}</h2>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <form @submit.prevent="handleSubmit">
                    <div class="row g-4 mb-4">
                        <!-- Código -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Código<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-white py-2" v-model="form.codigo" required>
                        </div>

                        <!-- Cliente -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Cliente<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-white py-2" v-model="form.cliente" required>
                        </div>

                        <!-- Tipo (Mapped to 'producto' in DB) -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Producto / Tipo<span
                                    class="text-danger">*</span></label>
                            <select class="form-select bg-white py-2" v-model="form.producto">
                                <option value="">Selecciona una opción</option>
                                <option value="CAJA">CAJA</option>
                                <option value="ETIQUETA">ETIQUETA</option>
                                <option value="OTRO">OTRO</option>
                            </select>
                        </div>

                        <!-- Cantidad -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Cantidad<span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control bg-white py-2" v-model="form.cantidad" required>
                        </div>

                        <!-- Estado -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Estado<span
                                    class="text-danger">*</span></label>
                            <select class="form-select bg-white py-2" v-model="form.estado">
                                <option value="pendiente">Pendiente</option>
                                <option value="en_progreso">En Progreso</option>
                                <option value="completado">Completado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>

                        <!-- Fecha de Vencimiento / Entrega -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Fecha de Entrega</label>
                            <input type="date" class="form-control bg-white py-2" v-model="form.fecha_entrega">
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
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const isEditMode = computed(() => !!route.params.id);

const form = ref({
    codigo: '',
    cliente: '',
    producto: '', // Was 'Tipo' in UI mock
    cantidad: 0,
    estado: 'pendiente',
    fecha_entrega: '',
    progreso: 0 // Optional, maybe not in form initially
});

const fetchDataForEdit = async () => {
    if (!isEditMode.value) return;
    try {
        const response = await axios.get(`/api/ordenes/${route.params.id}`);
        const data = response.data;
        form.value = {
            codigo: data.codigo,
            cliente: data.cliente,
            producto: data.producto,
            cantidad: data.cantidad,
            estado: data.estado,
            fecha_entrega: data.fecha_entrega ? data.fecha_entrega.split('T')[0] : '', // Format date if needed
            progreso: data.progreso
        };
    } catch (error) {
        console.error('Error fetching orden:', error);
    }
};

const handleSubmit = async () => {
    try {
        if (isEditMode.value) {
            await axios.put(`/api/ordenes/${route.params.id}`, form.value);
        } else {
            await axios.post('/api/ordenes', form.value);
        }
        router.push('/ordenes');
    } catch (error) {
        console.error('Error saving orden:', error);
    }
};

onMounted(() => {
    fetchDataForEdit();
});
</script>
