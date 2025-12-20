<template>
  <div class="login-layout d-flex align-items-center justify-content-center min-vh-100 position-relative">
    <!-- Background Overlay -->
    <div class="background-overlay"></div>

    <div class="card border-0 shadow-lg rounded-4 z-1 fade-in-up" style="width: 100%; max-width: 500px;">
      <div class="card-body p-5">
        <div class="text-center mb-4">
          <img :src="'/PORTUGAL-GRAPHICS-LOGO-1.png'" alt="Portugal Graphics" class="img-fluid mb-2"
            style="max-height: 60px;">
        </div>

        <h4 class="text-center fw-bold mb-4">Entre a su cuenta</h4>

        <form @submit.prevent="handleLogin">
          <div class="mb-3">
            <label class="form-label fw-bold small">Correo electrónico<span class="text-danger">*</span></label>
            <input type="email" class="form-control form-control-lg bg-light border-light" placeholder=""
              v-model="email">
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold small">Contraseña<span class="text-danger">*</span></label>
            <div class="input-group">
              <input :type="showPassword ? 'text' : 'password'"
                class="form-control form-control-lg bg-light border-light border-end-0" v-model="password">
              <span class="input-group-text bg-light border-light border-start-0 cursor-pointer"
                @click="showPassword = !showPassword">
                <i class="bi" :class="showPassword ? 'bi-eye' : 'bi-eye-slash'"></i>
              </span>
            </div>
            <div v-if="errorMessage" class="text-danger mt-2 small">{{ errorMessage }}</div>
          </div>

          <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label small" for="remember">Recordarme</label>
          </div>

          <button type="submit" class="btn btn-warning w-100 fw-bold text-white py-2"
            style="background-color: #e67e22; border-color: #e67e22;">
            Entrar
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const email = ref('');
const password = ref('');
const errorMessage = ref('');
const isLoading = ref(false);
const showPassword = ref(false);

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = '';

  try {
    // In a real app, this would be an API call
    // await new Promise(resolve => setTimeout(resolve, 1000));

    // For demo purposes:
    // if (email.value === 'admin@labpor.com' && password.value === 'password') {
    //   router.push('/dashboard');
    // } else {
    //    errorMessage.value = 'Credenciales inválidas';
    // }

    const response = await axios.post('/api/login', {
      email: email.value,
      password: password.value
    });

    const token = response.data.token;
    const user = response.data.user;

    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));

    // Configure axios defaults for future requests
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

    router.push('/dashboard');

  } catch (error) {
    if (error.response && error.response.status === 401) {
      errorMessage.value = 'Credenciales inválidas';
    } else {
      errorMessage.value = 'Ocurrió un error al iniciar sesión';
    }
    console.error(error);
  } finally {
    isLoading.value = false;
  }
};
</script>

<style scoped>
.login-layout {
  background-color: #0a192f;
}

.background-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-image: url('/labpor_background_optimized.png');
  background-size: cover;
  background-position: center;
  opacity: 0.5;
}

.form-control:focus {
  box-shadow: none;
  border-color: #e67e22;
  background-color: #fff;
}

.cursor-pointer {
  cursor: pointer;
}

.fade-in-up {
  animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
