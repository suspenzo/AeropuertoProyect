<template>
    <div class="card shadow-sm border-0 bg-light">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold text-gray-800">Control de Reservas</h2>
                <button @click="mostrarModal = true" class="btn btn-primary shadow-sm fw-bold">
                    + Nueva Reserva
                </button>
            </div>

            <div class="table-responsive bg-white rounded shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Pasajero</th>
                            <th>Vuelo</th>
                            <th>Asiento</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="reserva in reservas" :key="reserva.reserva_nro">
                            <td class="ps-4 fw-bold">{{ reserva.pasajero?.nombre }}
                                <br>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">
                                Doc: {{ reserva.pasajero?.documento }}
                                </small></td>
                            <td>
                                <span class="fw-bold">{{ reserva.vuelo?.codigo }}</span>
                                <br>
                                <small class="text-secondary">{{ reserva.vuelo?.ruta }}</small></td>
                            <td>
                                <span class="badge bg-secondary">{{ reserva.asiento }}</span></td>
                            <td class="text-center">
                                <span :class="reserva.estado === 'confirmada' ? 'badge bg-success' : 'badge bg-warning'">
                                    {{ reserva.estado }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button @click="cancelarReserva(reserva.reserva_nro)" class="btn btn-sm btn-link text-danger text-decoration-none fw-bold">Cancelar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div v-if="mostrarModal" class="modal fade show d-block" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Nueva Reserva</h5>
                    <button @click="cerrarModal" class="btn-close btn-close-white"></button>
                </div>
                <form @submit.prevent="guardarReserva" class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Seleccionar Pasajero</label>
                        <select v-model="form.pasajero_id" class="form-select border-0 bg-light" required>
                            <option value="">Seleccione un pasajero...</option>
                            <option v-for="p in pasajeros" :key="p.id" :value="p.id">
                                {{ p.nombre_completo }} - {{ p.documento_identidad }}
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Seleccionar Vuelo</label>
                        <select v-model="form.vuelo_id" class="form-select border-0 bg-light" required>
                            <option value="">Seleccione un vuelo...</option>
                            <option v-for="v in vuelos" :key="v.id" :value="v.id">
                                {{ v.nro_vuelo }} | {{ v.itinerario }}
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Asiento</label>
                        <input v-model="form.asiento" type="text" class="form-control border-0 bg-light" placeholder="Ej. 12A" required>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold">Confirmar Reserva</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// --- ESTADOS ---
const reservas = ref([]);
const pasajeros = ref([]);
const vuelos = ref([]);
const mostrarModal = ref(false);
const loading = ref(false);

const form = ref({
    pasajero_id: '',
    vuelo_id: '',
    asiento: '',
    estado: 'confirmada'
});

// --- CARGA DE DATOS ---
const cargarDatos = async () => {
    try {
        const res = await axios.get('/api/reservas');
        // Si usas Resource, los datos están en res.data.data
        reservas.value = res.data.data || res.data;
    } catch (error) {
        console.error("Error cargando reservas:", error);
    }
};

const guardarReserva = async () => {
    try {
        await axios.post('/api/reservas', form.value);
        alert('¡Reserva creada exitosamente!');
        cerrarModal();
        cargarDatos();
    } catch (error) {
        const mensaje = error.response?.data?.error || 'Error al crear la reserva';
        alert(mensaje);
    }
};

const cerrarModal = () => {
    mostrarModal.value = false;
    form.value = { pasajero_id: '', vuelo_id: '', asiento: '', estado: 'confirmada' };
};

const cancelarReserva = async (id) => {
    // Usamos una confirmación nativa para evitar cancelaciones accidentales
    if (confirm('¿Estás seguro de que deseas cancelar esta reserva? El asiento será liberado.')) {
        try {
            // Llamada a la API usando el ID de la reserva
            await axios.delete(`/api/reservas/${id}`);
            
            // Mensaje de éxito
            alert('Reserva cancelada exitosamente.');
            
            // Recargamos la lista de reservas y los vuelos para ver el asiento liberado
            await cargarDatos(); 
            
        } catch (error) {
            console.error("Error al cancelar:", error);
            alert('Hubo un error al intentar cancelar la reserva.');
        }
    }
};

const cargarPasajeros = async () => {
    try {
        const res = await axios.get('/api/pasajeros');
        // Importante: Si usas Resource, la lista está en res.data.data
        pasajeros.value = res.data.data || res.data;
        console.log("Pasajeros cargados:", pasajeros.value); // Revisa esto en la consola
    } catch (error) {
        console.error("Error al cargar pasajeros:", error);
    }
};

const cargarVuelos = async () => {
    try {
        const res = await axios.get('/api/vuelos');
        // Importante: Si usas Resource, la lista está en res.data.data
        vuelos.value = res.data.data || res.data;
        console.log("Vuelos cargados:", vuelos.value); // Revisa esto en la consola
    } catch (error) {
        console.error("Error al cargar vuelos:", error);
    }
};

onMounted(() => {
    cargarDatos();
    cargarPasajeros();
    cargarVuelos();
});
</script>