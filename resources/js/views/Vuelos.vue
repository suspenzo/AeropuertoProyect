<template><div class="card shadow-sm mt-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Lista de Vuelos Registrados</h5>
        <button @click="abrirModalCrear" class="btn btn-primary btn-sm px-3">+ Nueva Vuelo</button>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th>Código</th>
                    <th>Ruta</th>
                    <th>Aerolinea</th>
                    <th>Salida</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="vuelo in vuelos" :key="vuelo.id">
                    <td class="fw-bold">{{ vuelo.nro_vuelo }}</td>
                    <td>{{ vuelo.itinerario }} </td>
                    <td>{{ vuelo.aerolinea_nombre }}</td>
                    <td>{{ vuelo.fecha_salida }}</td>
                    <td>${{ vuelo.precio_ticket }}</td>
                    <td class="acciones">
                        <button class="btn btn-sm btn-outline-success me-2" @click="prepararEdicion(vuelo)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" @click="confirmarEliminacion(vuelo.id)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div v-if="mostrarModal" class="modal-backdrop fade show"></div>
<div v-if="mostrarModal" class="modal fade show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" :class="editando ? 'bg-success text-white' : 'bg-primary text-white'">
                <h5 class="modal-title fw-bold">
                    {{ editando ? '✏️ Editar Vuelo: ' + nuevoVuelo.codigo_vuelo : '✈️ Registrar Nuevo Vuelo' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" @click="cerrarModal"></button>
            </div>

            <div class="modal-body p-4">
                <form @submit.prevent="guardarVuelo">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">CÓDIGO DE VUELO</label>
                            <input type="text" v-model="nuevoVuelo.codigo_vuelo" class="form-control" placeholder="Ej: AV-123" required :disabled="editando">
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold text-secondary">RUTA (ORIGEN - DESTINO)</label>
                            <select v-model="nuevoVuelo.ruta_id" class="form-select" required>
                                <option value="" disabled>Seleccione una ruta...</option>
                                <option v-for="ruta in rutas" :key="ruta.id" :value="ruta.id">
                                    {{ ruta.origen }} — {{ ruta.destino }}
                                </option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">AEROLÍNEA</label>
                                <select v-model="nuevoVuelo.aerolinea_id" class="form-select">
                                    <option v-for="a in aerolineas" :key="a.id" :value="a.id">{{ a.nombre }}</option>
                                </select>
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-secondary">AVIÓN / NAVE</label>
                                <select v-model="nuevoVuelo.nave_id" class="form-select">
                                    <option v-for="n in naves" :key="n.id" :value="n.id">{{ n.modelo_avion }} ({{ n.matricula }})</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-6">
                            <label class="form-label small fw-bold text-secondary">ASIENTOS</label>
                            <input type="number" v-model="nuevoVuelo.asientos_disponibles" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 col-6">
                            <label class="form-label small fw-bold text-secondary">PRECIO ($)</label>
                            <input type="number" step="0.01" v-model="nuevoVuelo.precio" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">FECHA DE SALIDA</label>
                            <input type="datetime-local" v-model="nuevoVuelo.fecha_salida" class="form-control" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="button" class="btn btn-light w-100 fw-bold" @click="cerrarModal">Cancelar</button>
                        <button type="submit" class="btn w-100 fw-bold text-white" :class="editando ? 'btn-success' : 'btn-primary'">
                            {{ editando ? 'Guardar Cambios' : 'Crear Vuelo' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// --- 1. ESTADOS ---
const vuelos = ref([]);
const mostrarModal = ref(false);
const editando = ref(false); 
const vueloIdSeleccionado = ref(null);

// Catálogos
const rutas = ref([]);
const aerolineas = ref([]);
const naves = ref([]);

// --- 2. FECHAS PARA EL FORMULARIO ---
const ahora = new Date();
const hoyConHora = ahora.toISOString().slice(0, 16);

// --- 3. ESTRUCTURA DEL FORMULARIO ---
const estructuraVueloInicial = {
    codigo_vuelo: '',
    asientos_disponibles: 100,
    precio: 0,
    ruta_id: '',
    aerolinea_id: '',
    nave_id: '',
    fecha_salida: hoyConHora
};
const nuevoVuelo = ref({ ...estructuraVueloInicial });

// --- 4. CARGA DE DATOS (API) ---
const cargarVuelos = async () => {
    try {
        const res = await axios.get('/api/vuelos');
        const datosBrutos = res.data.data || res.data;
        vuelos.value = datosBrutos.map(v => ({
            id: v.id,
            codigo_vuelo: v.nro_vuelo || v.codigo || 'S/N',
            ruta_nombre: v.itinerario || '---',
            fecha_salida: v.fecha_salida,
            precio: v.precio_ticket || 0,
            ...v 
        }));
    } catch (error) {
        console.error("Error al cargar vuelos", error);
    }
};

const cargarCatalogos = async () => {
    try {
        const [resRutas, resAero, resNaves] = await Promise.all([
            axios.get('/api/rutas'),
            axios.get('/api/aerolineas'),
            axios.get('/api/naves')
        ]);
        rutas.value = resRutas.data.data || resRutas.data;
        aerolineas.value = resAero.data.data || resAero.data;
        naves.value = resNaves.data.data || resNaves.data;
    } catch (error) {
        console.error("Error cargando catálogos:", error);
    }
};

// --- 5. ACCIONES (CRUD) ---
const abrirModalCrear = () => {
    editando.value = false;
    nuevoVuelo.value = { ...estructuraVueloInicial };
    mostrarModal.value = true;
};

const prepararEdicion = (vuelo) => {
    if (!vuelo || !vuelo.fecha_salida) return;
    editando.value = true;
    vueloIdSeleccionado.value = vuelo.id;
    
    nuevoVuelo.value = {
        codigo_vuelo: vuelo.nro_vuelo,
        ruta_id: vuelo.ruta_id, // Usar el ID real para el select
        asientos_disponibles: vuelo.asientos_libres,
        precio: vuelo.precio_ticket,
        aerolinea_id: vuelo.aerolinea_id, // Usar el ID real para el select
        nave_id: vuelo.avion?.id,
        fecha_salida: vuelo.fecha_salida.replace(' ', 'T').slice(0, 16)
    };
    mostrarModal.value = true;
};

const guardarVuelo = async () => {
    try {
        if (editando.value) {
            await axios.put(`/api/vuelos/${vueloIdSeleccionado.value}`, nuevoVuelo.value);
        } else {
            await axios.post('/api/vuelos', nuevoVuelo.value);
        }
        cerrarModal();
        cargarVuelos();
        alert(editando.value ? '¡Vuelo actualizado!' : '¡Vuelo registrado!');
    } catch (error) {
        console.error("Error:", error);
        alert('Error en la operación');
    }
};

const confirmarEliminacion = async (id) => {
    if (confirm('¿Estás seguro de eliminar este registro?')) {
        try {
            await axios.delete(`/api/vuelos/${id}`);
            cargarVuelos();
            alert('Registro eliminado');
        } catch (error) {
            console.error("Error al eliminar:", error);
        }
    }
};

const cerrarModal = () => {
    mostrarModal.value = false;
    editando.value = false;
    nuevoVuelo.value = { ...estructuraVueloInicial };
};

onMounted(() => {
    cargarCatalogos();
    cargarVuelos();
});
</script>