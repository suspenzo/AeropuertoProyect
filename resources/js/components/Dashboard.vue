<template>
    <div class="container mt-5">
    <h1 class="mb-4">Panel de Control - Aeropuerto Proyect</h1>

    <div v-if="loading" class="text-center">
        <div class="spinner-border text-primary" role="status"></div>
        <p>Cargando estadísticas de vuelos...</p>
    </div>

    <div v-else class="row">
        <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
            <h5 class="card-title">Vuelos en Curso</h5>
            <p class="card-text h2">{{ stats?.totales_rapidos?.vuelos_en_curso || 0 }}</p>
            </div>
        </div>
        </div>

        <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
            <h5 class="card-title">Ocupación Global</h5>
            <p class="card-text h2">{{ stats?.ocupacion_global_porcentaje || 0 }}%</p>
            </div>
        </div>
        </div>

        <div class="col-12 mt-4">
        <div class="card">
            <div class="card-header">Rutas más Populares</div>
            <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Reservas</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(ruta, index) in stats.rutas_top" :key="index">
                    <td>{{ ruta.origen }}</td>
                    <td>{{ ruta.destino }}</td>
                    <td>{{ ruta.total_reservas }}</td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
        </div>
    </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const stats = ref(null);
const loading = ref(true);

const loadDashboardData = async () => {
    try {
    // Axios detecta automáticamente tu dominio de Laragon
    const response = await axios.get('/api/dashboard/stats');
    stats.value = response.data;
    } catch (error) {
    console.error("Error cargando el dashboard:", error);
    } finally {
    loading.value = false;
    }
};

onMounted(loadDashboardData);
</script>


<style scoped>
/* El atributo 'scoped' hace que estos estilos SOLO afecten a este componente */

.card {
    border: none;
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
}

.bg-info {
    background: linear-gradient(45deg, #17a2b8, #117a8b) !important;
}

.bg-success {
    background: linear-gradient(45deg, #28a745, #1e7e34) !important;
}

.table {
    background-color: white;
    border-radius: 8px;
    overflow: hidden;
}
</style>