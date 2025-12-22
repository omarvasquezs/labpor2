<template>
    <MainLayout>
        <div class="mb-4 text-white">
            <small class="d-block text-secondary">Solicitudes De Arte > {{ isEditMode ? 'Editar' : 'Crear' }}</small>
            <h2 class="fw-bold">{{ isEditMode ? 'Editar Solicitud De Arte' : 'Crear Solicitud De Arte' }}</h2>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <form @submit.prevent="handleSubmit">
                    <div class="row g-4 mb-4">
                        <!-- Orden -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Orden<span
                                    class="text-danger">*</span></label>
                            <SearchableSelect v-model="form.orden_id" :options="ordenOptions"
                                placeholder="Seleccione una opción" :disabled="isEditMode" />
                        </div>

                        <!-- Diseñador -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Diseñador</label>
                            <SearchableSelect v-model="form.designer_id" :options="designerOptions"
                                placeholder="Seleccione una opción" />
                        </div>

                        <!-- Estado -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Estado<span
                                    class="text-danger">*</span></label>
                            <select class="form-select bg-white py-2" v-model="form.estado">
                                <option value="pendiente">Pendiente</option>
                                <option value="en_progreso">En Proceso</option>
                                <option value="aprobado">Aprobado</option>
                                <option value="rechazado">Rechazado</option>
                                <option value="revision">Revisión</option>
                            </select>
                        </div>

                        <!-- Iniciado (Fecha Inicio) -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Iniciado</label>
                            <input type="date" class="form-control bg-white py-2" v-model="form.fecha_inicio">
                        </div>

                        <!-- Aprobado -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Aprobado</label>
                            <input type="date" class="form-control bg-white py-2" v-model="form.fecha_aprobacion">
                        </div>
                        
                        <!-- Fecha Entrega (Optional/Hidden/Extra?) - Keeping as per schema but maybe not in main view if not in screenshot? 
                             Screenshot shows "Aprobado" on left, right side empty. Let's strictly follow screenshot layout.
                             Right side of Aprobado is empty.
                        -->
                        <div class="col-md-6"></div> 
                    </div>

                    <!-- Artes (Adjuntos) -->
                    <div class="mb-4">
                        <label class="form-label text-white fw-bold small">Artes (Adjuntos)</label>
                        <div class="upload-zone bg-white rounded-3 p-5 text-center position-relative">
                             <input type="file" class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer" 
                                    @change="handleFileUpload" multiple>
                            <p class="text-secondary mb-0" v-if="!selectedFiles.length">
                                Arrastra y suelta tus archivos o <span class="text-warning fw-bold">Examina</span>
                            </p>
                            <div v-else class="text-start">
                                <div v-for="(file, index) in selectedFiles" :key="index" class="text-success small">
                                    <i class="bi bi-check-circle me-1"></i> {{ file.name }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold text-white px-4 py-2"
                            style="background-color: #e67e22; border-color: #e67e22;">
                            {{ isEditMode ? 'Guardar Cambios' : 'Crear' }}
                        </button>
                         <button type="button" class="btn btn-light fw-bold px-4 py-2" v-if="!isEditMode">
                            Crear y crear otro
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
    orden_id: '',
    designer_id: null,
    estado: 'pendiente',
    fecha_inicio: '',
    fecha_aprobacion: '',
    // Legacy fields handling if needed, or ignored
    prioridad: 'Media'
});

const ordenOptions = ref([]);
const designerOptions = ref([]);
const selectedFiles = ref([]);

const handleFileUpload = (event) => {
    selectedFiles.value = Array.from(event.target.files);
};

const fetchDataForEdit = async () => {
    if (!isEditMode.value) return;
    try {
        const response = await axios.get(`/api/solicitudes/${route.params.id}`);
        const data = response.data;
        form.value = {
            orden_id: data.orden_id,
            designer_id: data.designer_id,
            estado: data.estado,
            fecha_inicio: data.fecha_inicio ? data.fecha_inicio.split('T')[0] : '',
            fecha_aprobacion: data.fecha_aprobacion ? data.fecha_aprobacion.split('T')[0] : '',
            prioridad: data.prioridad || 'Media'
        };
    } catch (error) {
        console.error('Error fetching solicitud:', error);
    }
};

const fetchOptions = async () => {
    try {
        const [ordenesRes, usersRes] = await Promise.all([
            axios.get('/api/ordenes'),
            axios.get('/api/usuarios')
        ]);

        ordenOptions.value = ordenesRes.data.map(o => ({
            value: o.id,
            label: `${o.codigo} - ${o.producto} (${o.cliente})`
        }));

        designerOptions.value = usersRes.data
            .filter(u => u.role === 'designer')
            .map(u => ({ value: u.id, label: u.name }));
            
        await fetchDataForEdit();
    } catch (error) {
        console.error('Error fetching options:', error);
    }
}

const handleSubmit = async () => {
    // Basic implementation without real file upload to DB logic yet
    try {
        if (isEditMode.value) {
            await axios.put(`/api/solicitudes/${route.params.id}`, form.value);
        } else {
            await axios.post('/api/solicitudes', form.value);
        }
        router.push('/solicitudes');
    } catch (error) {
        console.error('Error saving solicitud:', error);
    }
};

onMounted(() => {
    fetchOptions();
});
</script>

<style scoped>
.upload-zone {
    border: 2px dashed #dee2e6;
    transition: border-color 0.3s;
    cursor: pointer;
}

.upload-zone:hover {
    border-color: #e67e22;
}
</style>
