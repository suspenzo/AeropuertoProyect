<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Bienvenido al Sistema Aeroportuario ✈️</h1>
            <p class="text-lg text-gray-600 mt-2 font-medium">Gestión de operaciones en tiempo real</p>
        </div>

        <div class="card shadow-sm border-0 mb-5 bg-light">
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">DESDE:</label>
                        <input type="date" v-model="fechaInicio" class="form-control border-0 shadow-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">HASTA:</label>
                        <input type="date" v-model="fechaFin" class="form-control border-0 shadow-sm">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button @click="limpiarFiltros" class="btn btn-white shadow-sm w-100 fw-bold">Limpiar</button>
                        <button @click="loadDashboardData" class="btn btn-primary shadow-sm w-100 fw-bold">🔄 Actualizar</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loading" class="flex flex-col items-center justify-center my-32">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <p class="mt-4 text-gray-500 font-medium animate-pulse">Sincronizando con la torre de control...</p>
        </div>

        <div v-else>
    <div class="row g-4 mb-5">
        
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-custom h-100 shadow-sm border-0" style="border-top: 4px solid #0d6efd !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">🏢</div>
                    <div class="ms-3">
                        <h2 class="card-label mb-0">Vuelos en Curso</h2>
                        <p class="card-value">{{ stats?.totales_rapidos?.vuelos_en_curso || 0 }}</p>
                    </div>
                </div>
                <a href="/vuelos" class="card-link text-primary">Ver radar &rarr;</a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-custom h-100 shadow-sm border-0" style="border-top: 4px solid #198754 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-success bg-opacity-10 text-success">🛫</div>
                    <div class="ms-3">
                        <h2 class="card-label mb-0">Ocupación</h2>
                        <p class="card-value">{{ stats?.ocupacion_global_porcentaje || 0 }}%</p>
                    </div>
                </div>
                <div class="progress mb-2" style="height: 6px;">
                    <div class="progress-bar bg-success" role="progressbar" :style="{width: (stats?.ocupacion_global_porcentaje || 0) + '%' }"></div>
                </div>
                <a href="/reportes" class="card-link text-success">Detalles de carga</a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-custom h-100 shadow-sm border-0" style="border-top: 4px solid #6f42c1 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-purple bg-opacity-10" style="color: #6f42c1;">🗺️</div>
                    <div class="ms-3">
                        <h2 class="card-label mb-0">Rutas Activas</h2>
                        <p class="card-value">{{ stats?.totales_rapidos?.rutas_activas || 0 }}</p>
                    </div>
                </div>
                <a href="/rutas" class="card-link" style="color: #6f42c1;">Lista de rutas</a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-custom h-100 shadow-sm border-0" style="border-top: 4px solid #fd7e14 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">💺</div>
                    <div class="ms-3">
                        <h2 class="card-label mb-0">Disponibles</h2>
                        <p class="card-value">{{ stats?.totales_rapidos?.asientos_libres_total || 0 }}</p>
                    </div>
                </div>
                <span class="text-muted small">Espacios en flota</span>
            </div>
        </div>

    </div> <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h3 class="h5 mb-0 fw-bold">Rutas más Populares</h3>
            <button @click="abrirModalCrear" class="btn btn-primary btn-sm px-3">+ Nuevo Vuelo</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Origen</th>
                        <th>Destino</th>
                        <th class="text-center">Reservas</th>
                        <th class="text-center pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(ruta, index) in stats?.rutas_top" :key="index">
                        <td class="ps-4 fw-bold text-dark">{{ ruta.origen }}</td>
                        <td class="text-secondary">{{ ruta.destino }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3">
                                {{ ruta.total_reservas }}
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <button @click="prepararEdicion(ruta)" class="btn btn-sm btn-link text-decoration-none">✏️</button>
                            <button @click="confirmarEliminacion(ruta.vuelo_id)" class="btn btn-sm btn-link text-decoration-none text-danger">🗑️</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// --- 1. ESTADOS DE LA INTERFAZ ---
const loading = ref(true);
const mostrarModal = ref(false);
const editando = ref(false); 
const vueloIdSeleccionado = ref(null);
const stats = ref(null);

// --- 2. ESTADOS DE FILTROS (FECHAS) ---
const hoy = new Date().toISOString().substr(0, 10);
const fechaInicio = ref('2025-01-01');
const fechaFin = ref(hoy);

// --- 3. ESTADOS DEL FORMULARIO ---
const nuevoVuelo = ref({
    codigo_vuelo: '',
    origen: '',
    destino: '',
    asientos_disponibles: 100,
    precio: 0,
    aerolinea_id: 1, // ID por defecto de BOA
    nave_id: 1       // ID por defecto de flota
});

// --- 4. FUNCIONES DEL DASHBOARD (DATOS) ---
const loadDashboardData = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/dashboard/stats', {
            params: {
                desde: fechaInicio.value,
                hasta: fechaFin.value
            }
        });
        stats.value = response.data;
    } catch (error) {
        console.error("Error cargando el dashboard:", error);
    } finally {
        loading.value = false;
    }
};

const limpiarFiltros = () => {
    fechaInicio.value = '2025-01-01';
    fechaFin.value = hoy;
    loadDashboardData();
};

// --- 5. FUNCIONES DEL MODAL (CREAR/EDITAR/ELIMINAR) ---
const abrirModalCrear = () => {
    editando.value = false; // Importante resetear a false
    mostrarModal.value = true;
};

const cerrarModal = () => {
    mostrarModal.value = false;
    editando.value = false;
    vueloIdSeleccionado.value = null;
    nuevoVuelo.value = { 
        codigo_vuelo: '', 
        origen: '', 
        destino: '', 
        asientos_disponibles: 100, 
        precio: 0, 
        aerolinea_id: 1, 
        nave_id: 1 
    };
};

const prepararEdicion = (ruta) => {
    editando.value = true;
    vueloIdSeleccionado.value = ruta.vuelo_id;
    
    // Llenamos el formulario con los datos de la fila de la tabla
    nuevoVuelo.value = {
        codigo_vuelo: 'BO-' + ruta.vuelo_id, 
        origen: ruta.origen,
        destino: ruta.destino,
        asientos_disponibles: 100,
        precio: 0,
        aerolinea_id: 1,
        nave_id: 1
    };
    mostrarModal.value = true;
};

const guardarVuelo = async () => {
    try {
        if (editando.value) {
            await axios.put(`/api/vuelos/${vueloIdSeleccionado.value}`, nuevoVuelo.value);
            alert('¡Vuelo actualizado!');
        } else {
            await axios.post('/api/vuelos', nuevoVuelo.value);
            alert('¡Vuelo registrado!');
        }
        cerrarModal();
        await loadDashboardData(); 
    } catch (error) {
        console.error("Error:", error);
        alert('Error en la operación');
    }
};

const confirmarEliminacion = async (id) => {
    if (confirm('¿Estás seguro de eliminar este registro?')) {
        try {
            await axios.delete(`/api/vuelos/${id}`);
            await loadDashboardData(); 
            alert('Registro eliminado correctamente');
        } catch (error) {
            console.error("Error al eliminar:", error);
            alert('No se pudo eliminar el registro');
        }
    }
};

// --- 6. CICLO DE VIDA ---
onMounted(loadDashboardData);
</script>

<style scoped>
.card-custom {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    transition: transform 0.3s ease;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.icon-box {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.card-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: #8898aa;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: #32325d;
    margin: 0;
}

.card-link {
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    margin-top: 10px;
    display: inline-block;
}

.card-link:hover {
    text-decoration: underline;
}

/* Clases de apoyo */
.bg-purple { background-color: rgba(111, 66, 193, 0.1); }

.btn-white {
    background: white;
    color: #555;
    border: 1px solid #eee;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
}
.fw-black {
    font-weight: 900;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.05);
}
</style>