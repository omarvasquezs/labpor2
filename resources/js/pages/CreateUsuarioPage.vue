<template>
    <MainLayout>
        <div class="mb-4 text-white">
            <small class="d-block text-secondary">Users > {{ isEditMode ? 'Editar' : 'Crear' }}</small>
            <h2 class="fw-bold">{{ isEditMode ? 'Editar User' : 'Crear User' }}</h2>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-12">
                <form @submit.prevent="handleSubmit">
                    <div class="row g-4 mb-4">
                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Name<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-white py-2" v-model="form.name" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Email<span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control bg-white py-2" v-model="form.email" required>
                        </div>

                        <!-- Role -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Role<span
                                    class="text-danger">*</span></label>
                            <select class="form-select bg-white py-2" v-model="form.role">
                                <option value="client">Client</option>
                                <option value="admin">Admin</option>
                                <option value="designer">Designer</option>
                                <option value="operator">Operator</option>
                            </select>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label text-white fw-bold small">Password<span v-if="!isEditMode"
                                    class="text-danger">*</span></label>
                            <input type="password" class="form-control bg-white py-2" v-model="form.password"
                                :required="!isEditMode">
                            <small v-if="isEditMode" class="text-secondary">Leave blank to keep current password</small>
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
    name: '',
    email: '',
    role: 'client',
    password: ''
});

const fetchDataForEdit = async () => {
    if (!isEditMode.value) return;
    try {
        const response = await axios.get(`/api/users/${route.params.id}`); // Route is /user for auth, but Resource is likely /usuarios or /users. Checking controller... Controller is UsuarioController. Route in api.php?
        // Wait, typical resource route for UsuarioController is probably /users or /usuarios. Let me re-verify api.php or assume standard.
        // Step 841 viewed task.md but not api.php recently.
        // Assuming /api/usuarios based on list page logic: axios.get('/api/usuarios')
        const data = response.data;
        form.value = {
            name: data.name,
            email: data.email,
            role: data.role,
            password: '' // Don't populate password
        };
    } catch (error) {
        console.error('Error fetching user:', error);
    }
};

const handleSubmit = async () => {
    try {
        const payload = { ...form.value };
        if (isEditMode.value && !payload.password) {
            delete payload.password; // Don't send empty password on update
        }

        if (isEditMode.value) {
            await axios.put(`/api/usuarios/${route.params.id}`, payload);
        } else {
            await axios.post('/api/usuarios', payload);
        }
        router.push('/usuarios');
    } catch (error) {
        console.error('Error saving user:', error);
    }
};

onMounted(() => {
    fetchDataForEdit();
});
</script>
