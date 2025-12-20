<template>
  <MainLayout>
    <div class="dashboard-header mb-4">
      <h2 class="text-white fw-bold">Escritorio</h2>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <h6 class="text-secondary mb-2">Solicitudes Activas</h6>
            <h2 class="fw-bold mb-0">{{ stats.activeSolicitudes }}</h2>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <h6 class="text-secondary mb-2">En Trabajo</h6>
            <h2 class="fw-bold mb-0">3</h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-4">Solicitudes por Área (En Trabajo)</h6>
            <div class="chart-container" style="height: 300px; position: relative;">
              <Doughnut :data="areaChartData" :options="chartOptions" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-4">Solicitudes por Diseñador (En Trabajo)</h6>
            <div class="chart-container" style="height: 300px; position: relative;">
              <Bar :data="designerChartData" :options="chartOptions" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement
} from 'chart.js';
import { Bar, Doughnut } from 'vue-chartjs';
import { ref, onMounted } from 'vue';
import axios from 'axios';

ChartJS.register(CategoryScale, LinearScale, BarElement, ArcElement, Title, Tooltip, Legend);

const stats = ref({
  activeSolicitudes: 0,
  productionRate: '0%',
  completedOrders: 0,
  activeUsers: 0
});

const areaChartData = ref({
  labels: [],
  datasets: [{ backgroundColor: ['#f0ad4e', '#4285f4', '#ea4335'], data: [] }]
});

const designerChartData = ref({
  labels: [],
  datasets: [{ label: 'Solicitudes', backgroundColor: '#4285f4', data: [] }]
});

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'right'
    }
  }
};

const fetchData = async () => {
  try {
    const response = await axios.get('/api/dashboard-stats');
    const data = response.data;

    stats.value = data.stats;

    // Transform chart data if needed, assuming API returns structure for charts or we map it here
    // For now mapping chartData from API to Area Chart
    if (data.chartData) {
      areaChartData.value = {
        labels: data.chartData.map(item => item.label),
        datasets: [{
          backgroundColor: ['#f0ad4e', '#4285f4', '#ea4335', '#34a853'],
          data: data.chartData.map(item => item.value)
        }]
      };
    }
  } catch (error) {
    console.error('Error fetching dashboard data:', error);
  }
};

onMounted(() => {
  fetchData();
});
</script>

<style scoped>
.card {
  transition: transform 0.2s;
}

.card:hover {
  transform: translateY(-2px);
}
</style>
