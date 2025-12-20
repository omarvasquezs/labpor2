<template>
  <MainLayout>
    <div class="mb-4 text-white">
      <small class="d-block text-secondary">Users > Crear</small>
      <h2 class="fw-bold">Crear User</h2>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <form>
                <div class="row g-4 mb-4">
                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-white py-2">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control bg-white py-2">
                    </div>

                    <!-- Role -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Role<span class="text-danger">*</span></label>
                        <select class="form-select bg-white py-2">
                            <option selected>Client</option>
                            <option>Admin</option>
                            <option>Designer</option>
                        </select>
                    </div>

                     <!-- Password -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Password<span class="text-danger">*</span></label>
                        <input type="password" class="form-control bg-white py-2">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-bold text-white px-4 py-2" style="background-color: #e67e22; border-color: #e67e22;">Crear</button>
                    <button type="button" class="btn btn-light fw-bold px-4 py-2">Crear y crear otro</button>
                    <button type="button" class="btn btn-outline-light fw-bold px-4 py-2" @click="$router.back()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
</script>
