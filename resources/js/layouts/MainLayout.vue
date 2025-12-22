<template>
  <div class="main-layout">
    <!-- Sidebar -->
    <aside class="sidebar bg-white shadow-sm d-flex flex-column">
      <div class="sidebar-header p-3 text-center">
        <img :src="'/PORTUGAL-GRAPHICS-LOGO-1.png'" alt="Portugal Graphics" class="img-fluid logo">
      </div>

      <nav class="sidebar-nav flex-grow-1 mt-4">
        <router-link to="/dashboard" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-house-door me-3 fs-5"></i>
          <span>Escritorio</span>
        </router-link>

        <router-link to="/solicitudes" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-file-earmark-text me-3 fs-5"></i>
          <span>Solicitudes de Arte</span>
        </router-link>

        <router-link to="/ordenes" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-box-seam me-3 fs-5"></i>
          <span>Órdenes</span>
        </router-link>

        <router-link to="/produccion" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-gear me-3 fs-5"></i>
          <span>Producción</span>
        </router-link>

        <router-link to="/etapas" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-diagram-3 me-3 fs-5"></i>
          <span>Etapas de Producción</span>
        </router-link>

        <router-link to="/usuarios" class="nav-link d-flex align-items-center px-4 py-3 text-secondary"
          active-class="active">
          <i class="bi bi-people me-3 fs-5"></i>
          <span>Usuarios</span>
        </router-link>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content d-flex flex-column">
      <!-- Topbar -->
      <header class="topbar bg-white shadow-sm py-2 px-4 d-flex justify-content-end align-items-center">
        <div class="d-flex align-items-center gap-3">
          <button class="btn btn-link text-secondary p-0" @click="showNotifications = !showNotifications">
            <i class="bi bi-bell fs-5"></i>
          </button>
          <div class="position-relative">
            <div
              class="avatar rounded-circle bg-dark text-white d-flex align-items-center justify-content-center cursor-pointer"
              style="width: 32px; height: 32px; font-size: 0.8rem;" @click="showUserMenu = !showUserMenu">
              AU
            </div>

            <!-- User Dropdown -->
            <div v-if="showUserMenu"
              class="user-dropdown bg-white shadow-sm rounded-3 py-2 position-absolute end-0 mt-2">
              <div class="px-3 py-2 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-secondary"></i>
                <span class="fw-bold small text-dark">Admin User</span>
              </div>
              <a href="#" @click.prevent="handleLogout"
                class="dropdown-item px-3 py-2 d-flex align-items-center gap-2 text-danger">
                <i class="bi bi-box-arrow-left"></i>
                <span>Salir</span>
              </a>
            </div>
          </div>
        </div>
      </header>

      <!-- Click outside listener for user menu -->
      <div v-if="showUserMenu" class="dropdown-backdrop" @click="showUserMenu = false"></div>

      <!-- Page Content -->
      <div class="content-body flex-grow-1 p-4 position-relative">
        <!-- Background Overlay -->
        <div class="background-overlay"></div>

        <!-- Slot for page content -->
        <div class="position-relative z-1">
          <slot></slot>
        </div>
      </div>
    </main>

    <!-- Notification Sidebar -->
    <div v-if="showNotifications" class="notification-backdrop" @click="showNotifications = false"></div>
    <div class="notification-sidebar bg-white shadow-lg" :class="{ 'show': showNotifications }">
      <div class="d-flex justify-content-end p-3">
        <button type="button" class="btn-close" aria-label="Close" @click="showNotifications = false"></button>
      </div>
      <div class="d-flex flex-column align-items-center justify-content-center h-50">
        <div class="bell-icon-wrapper mb-3 text-secondary">
          <i class="bi bi-bell-slash" style="font-size: 2rem;"></i>
        </div>
        <h6 class="fw-bold mb-1">No hay notificaciones</h6>
        <small class="text-secondary text-muted">Por favor, compruebe más tarde</small>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { useUIStore } from '@/stores/ui';

const showNotifications = ref(false);
const showUserMenu = ref(false);
const router = useRouter();

const handleLogout = async () => {
  const uiStore = useUIStore();
  uiStore.startLoading();
  try {
    await axios.post('/api/logout');
  } catch (error) {
    console.error('Logout error', error);
  } finally {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    delete axios.defaults.headers.common['Authorization'];
    router.push('/login');
    // Stop loading slightly after navigation or let login page handle it, but for safety stop here
    // However, since we navigate immediately, let's keep it spinning until the new page mounts or short delay ??
    // Actually, simply stopping it here is fine.
    uiStore.stopLoading();
  }
};
</script>

<style scoped>
.main-layout {
  display: flex;
  min-height: 100vh;
  background-color: #0a192f;
  /* Dark fallback */
}

/* Sidebar Styling */
.sidebar {
  width: 260px;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 1000;
  transition: all 0.3s;
}

.logo {
  max-height: 150px;
  /* Increased to 150px */
  width: 100%;
  /* Use full width of container */
  object-fit: contain;
}

.nav-link {
  transition: all 0.2s;
  border-left: 4px solid transparent;
  font-weight: 500;
}

.nav-link:hover {
  background-color: #f8f9fa;
  color: #333 !important;
}

.nav-link.active {
  background-color: #fff5f0;
  /* Light orange tint */
  color: #ff7f50 !important;
  /* Orange accent */
  border-left-color: #ff7f50;
}

/* Main Content Styling */
.main-content {
  margin-left: 260px;
  width: calc(100% - 260px);
  min-height: 100vh;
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
  opacity: 0.4;
  /* Adjust opacity to make text readable */
  z-index: 0;
}

.topbar {
  z-index: 1060; /* Higher than backdrop */
  height: 60px;
  position: sticky;
  top: 0;
}

/* Notification Sidebar */
.notification-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.2);
  z-index: 1040;
}

.notification-sidebar {
  position: fixed;
  top: 0;
  right: -450px;
  /* Start off-screen */
  width: 450px;
  height: 100vh;
  background-color: white;
  z-index: 1050;
  /* Above everything */
  transition: right 0.3s ease-in-out;
  display: flex;
  flex-direction: column;
}

.notification-sidebar.show {
  right: 0;
}

.bell-icon-wrapper {
  /* Optional: circle background if needed, but screenshot shows plain icon */
}

/* User Dropdown */
.cursor-pointer {
  cursor: pointer;
}

.user-dropdown {
  width: 200px;
  z-index: 1060;
}

.dropdown-item {
  text-decoration: none;
  transition: background-color 0.2s;
  font-size: 0.9rem;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
}

.dropdown-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  z-index: 1050;
  /* Lower than topbar (1060) but above content */
  background: transparent;
}
</style>
