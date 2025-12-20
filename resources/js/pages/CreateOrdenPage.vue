<template>
  <MainLayout>
    <div class="mb-4 text-white">
      <small class="d-block text-secondary">Órdenes > Crear</small>
      <h2 class="fw-bold">Crear Orden</h2>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <form>
                <div class="row g-4 mb-4">
                    <!-- Código -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Código<span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-white py-2">
                    </div>

                    <!-- Cliente -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Cliente<span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-white py-2">
                    </div>

                    <!-- Tipo -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Tipo<span class="text-danger">*</span></label>
                        <select class="form-select bg-white py-2">
                            <option selected>Selecciona una opción</option>
                            <option>CAJA</option>
                            <option>ETIQUETA</option>
                        </select>
                    </div>

                     <!-- Cantidad -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Cantidad<span class="text-danger">*</span></label>
                        <input type="number" class="form-control bg-white py-2">
                    </div>

                     <!-- Estado -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Estado<span class="text-danger">*</span></label>
                        <select class="form-select bg-white py-2">
                            <option selected>Pendiente</option>
                            <option>En Progreso</option>
                        </select>
                    </div>

                     <!-- Fecha de Vencimiento -->
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold small">Fecha de Vencimiento</label>
                        <input type="date" class="form-control bg-white py-2" placeholder="mm/dd/yyyy">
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
