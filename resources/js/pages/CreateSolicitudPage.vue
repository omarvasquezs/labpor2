<template>
  <MainLayout>
    <div class="mb-4 text-white">
      <small class="d-block text-secondary">Solicitudes De Arte > Crear</small>
      <h2 class="fw-bold">Crear Solicitud De Arte</h2>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <form>
                <div class="row g-4 mb-4">
                    <!-- Orden -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Orden<span class="text-danger">*</span></label>
                        <select class="form-select bg-white py-2">
                            <option selected>Seleccione una opción</option>
                            <option value="1">123456</option>
                        </select>
                    </div>

                    <!-- Diseñador -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Diseñador</label>
                        <select class="form-select bg-white py-2">
                            <option selected>Seleccione una opción</option>
                            <option value="ivet">Ivet Designer</option>
                            <option value="juan">Juan Operator</option>
                        </select>
                    </div>

                    <!-- Estado -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Estado<span class="text-danger">*</span></label>
                        <select class="form-select bg-white py-2">
                            <option selected>Pendiente</option>
                            <option>En Proceso</option>
                            <option>Aprobado</option>
                        </select>
                    </div>

                     <!-- Iniciado -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Iniciado</label>
                        <input type="datetime-local" class="form-control bg-white py-2">
                    </div>

                     <!-- Aprobado -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Aprobado</label>
                        <input type="datetime-local" class="form-control bg-white py-2">
                    </div>
                </div>

                <!-- Artes (Adjuntos) -->
                <div class="mb-4">
                    <label class="form-label text-white fw-bold small">Artes (Adjuntos)</label>
                    <div class="upload-zone bg-white rounded-3 p-5 text-center">
                        <p class="text-secondary mb-0">
                            Arrastra y suelta tus archivos o <a href="#" class="text-warning text-decoration-none fw-bold">Examina</a>
                        </p>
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
