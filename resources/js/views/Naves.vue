<template>
    <div class="card shadow-sm border-0 bg-light">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold text-gray-800">Flota de Aeronaves</h2>
                <button @click="editando = false; form = {...formInicial}; mostrarModal = true" class="btn btn-primary shadow-sm fw-bold">
                    + Nueva Nave
                </button>
            </div>

            <div class="table-responsive bg-white rounded shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Matrícula</th>
                            <th>Modelo</th>
                            <th class="text-center">Capacidad</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="nave in naves" :key="nave.id">
                            <td class="ps-4 fw-bold text-primary">{{ nave.matricula }}</td>
                            <td>{{ nave.modelo_avion }}</td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">{{ nave.capacidad_maxima }} asientos</span>
                            </td>
                            <td class="text-center">
                                <button @click="prepararEdicion(nave)" class="btn btn-sm btn-link text-decoration-none">✏️</button>
                                <button @click="eliminarNave(nave.id)" class="btn btn-sm btn-link text-danger text-decoration-none">🗑️</button>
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
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold">{{ editando ? 'Editar Nave' : 'Registrar Nave' }}</h5>
                    <button @click="mostrarModal = false" class="btn-close btn-close-white"></button>
                </div>
                <form @submit.prevent="guardarNave" class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Selecione una Aerolinea</label>
                        <select v-model="form.aerolinea_id" class="form-control border-0 bg-light" required>
                            <option value="">Seleccione una aerolinea</option>
                            <option v-for="aerolinea in aerolineas" :value="aerolinea.id">
                                {{ aerolinea.nombre }}
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Matrícula (Código Único)</label>
                        <input v-model="form.matricula" type="text" class="form-control border-0 bg-light" placeholder="Ej. CP-2450" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Modelo</label>
                        <input v-model="form.modelo_avion" type="text" class="form-control border-0 bg-light" placeholder="Ej. Boeing 737" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Capacidad de Pasajeros</label>
                        <input v-model="form.capacidad_maxima" type="number" class="form-control border-0 bg-light" placeholder="Ej. 150" required>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold" :disabled="cargando">
        <span v-if="cargando" class="spinner-border spinner-border-sm me-2"></span>
        {{ cargando ? 'Guardando...' : 'Guardar Aeronave' }}
    </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const naves = ref([]);
const mostrarModal = ref(false);
const editando = ref(false);
const idSeleccionado = ref(null);
const aerolineas = ref([]);
const cargando = ref(false);

const formInicial = {
    matricula: '',
    modelo_avion: '',
    capacidad_maxima: '',
    aerolinea_id: ''
};
const form = ref({ ...formInicial });

const cargarNaves = async () => {
    try {
        const [resNaves, resAero] = await Promise.all([
            axios.get('/api/naves'),
            axios.get('/api/aerolineas') // Asegúrate de tener esta ruta en tu api.php
        ]);
        naves.value = resNaves.data.data || resNaves.data;
        aerolineas.value = resAero.data.data || resAero.data;
    } catch (error) {
        console.error("Error al cargar naves:", error);
    }
};

const guardarNave = async () => {
    try {
        cargando.value = true;
        // Preparamos el paquete de datos con los nombres exactos de la BD
        const payload = {
            matricula: form.value.matricula,
            modelo: form.value.modelo_avion,       // Convertimos para Laravel
            capacidad: form.value.capacidad_maxima, // Convertimos para Laravel
            aerolinea_id: form.value.aerolinea_id
        };

        if (editando.value) {
            // Petición de actualización
            await axios.put(`/api/naves/${idSeleccionado.value}`, payload);
            alert("Aeronave actualizada con éxito");
        } else {
            // Petición de creación
            await axios.post('/api/naves', payload);
            alert("Nueva aeronave registrada");
        }

        mostrarModal.value = false;
        await cargarNaves(); // Recargamos la lista
    } catch (error) {
        console.error(error);
        alert("Error al procesar la nave.");
    } finally {
        cargando.value = false; // Libera el botón al terminar (con éxito o error)
    }
};

const prepararEdicion = (nave) => {
    editando.value = true;
    idSeleccionado.value = nave.id;
    // Mapeamos manualmente para que el formulario reconozca los datos
    form.value = {
        matricula: nave.matricula,
        // Resource (modelo_avion) -> Formulario (modelo_avion)
        modelo_avion: nave.modelo_avion, 
        // Resource (capacidad_maxima) -> Formulario (capacidad_maxima)      
        capacidad_maxima: nave.capacidad_maxima, 
        // Extraemos el ID del objeto aerolinea que viene en el Resource
        aerolinea_id: nave.aerolinea ? nave.aerolinea.id : '' 
    };
    mostrarModal.value = true;
};

const eliminarNave = async (id) => {
    if (confirm('¿Eliminar esta aeronave?')) {
        await axios.delete(`/api/naves/${id}`);
        cargarNaves();
    }
};

onMounted(cargarNaves);
</script>