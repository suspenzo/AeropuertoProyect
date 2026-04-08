<template>
    <div class="card shadow-sm mt-4">
        <div class="card-body p-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Lista de Pasajeros Registrados</h5>
            <button @click="abrirModalCrear" class="btn btn-primary btn-sm px-3">+ Nuevo Pasajero</button>
        </div>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th>Nombre Completo</th>      
                        <th>Email</th>
                        <th>Documento (CI/NIT)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="pasajero in pasajeros" :key="pasajero.id">
                        <td class="fw-bold">{{ pasajero.nombre_completo }}</td>
                        <td>{{ pasajero.correo }}</td>
                        <td>{{ pasajero.documento_identidad }}</td>
                        <td class="acciones">
                            <button class="btn btn-sm btn-outline-success me-2" @click="prepararEdicion(pasajero)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" @click="eliminarPasajero(pasajero.id)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        </div>
        <div v-if="mostrarModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    {{ editando ? 'Editar Datos del Pasajero' : 'Registrar Nuevo Pasajero' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" @click="mostrarModal = false"></button>
            </div>

            <div class="modal-body p-4">
                <form @submit.prevent="guardarPasajero">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Nombre Completo</label>
                        <input 
                            v-model="form.nombre_completo" 
                            type="text" 
                            class="form-control border-0 bg-light py-2" 
                            required 
                            placeholder="Ej. Ario Fabián Loras"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Documento de Identidad</label>
                        <input 
                            v-model="form.dni_pasaporte" 
                            type="text" 
                            class="form-control border-0 bg-light py-2" 
                            required 
                            placeholder="Número de CI o Pasaporte"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Correo Electrónico</label>
                        <input 
                            v-model="form.email" 
                            type="email" 
                            class="form-control border-0 bg-light py-2" 
                            placeholder="usuario@ejemplo.com"
                        >
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                            {{ editando ? 'Guardar Cambios' : 'Confirmar Registro' }}
                        </button>
                        <button type="button" class="btn btn-link text-secondary text-decoration-none fw-bold" @click="mostrarModal = false">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const pasajeros = ref([]);
const mostrarModal = ref(false);
const editando = ref(false);
const idSeleccionado = ref(null);

const cargarPasajeros = async () => {
    try {
        const res = await axios.get('/api/pasajeros');
        pasajeros.value = res.data.data || res.data;
    } catch (error) {
        console.error("Error al cargar pasajeros:", error);
    }
};
const formInicial = {
    nombre_completo: '',
    dni_pasaporte: '',
    email: ''
};
const form = ref({ ...formInicial });

// Abrir modal para crear
const abrirModalCrear = () => {
    editando.value = false;
    form.value = { ...formInicial };
    mostrarModal.value = true;
};

// Preparar edición (Carga los datos en el modal)
const prepararEdicion = (pasajero) => {
    editando.value = true;
    idSeleccionado.value = pasajero.id;
    // Mapeamos los campos del Resource al formulario
    form.value = {
        nombre_completo: pasajero.nombre_completo,
        dni_pasaporte: pasajero.documento_identidad, // Ajustado a tu Resource
        email: pasajero.correo // Ajustado a tu Resource
    };
    mostrarModal.value = true;
};

// Guardar (Crear o Actualizar)
const guardarPasajero = async () => {
    try {
        if (editando.value) {
            await axios.put(`/api/pasajeros/${idSeleccionado.value}`, form.value);
            alert('Datos actualizados correctamente');
        } else {
            await axios.post('/api/pasajeros', form.value);
            alert('Pasajero registrado con éxito');
        }
        mostrarModal.value = false;
        cargarPasajeros(); // Tu función que hace el GET
    } catch (error) {
        console.error("Error al guardar:", error);
        alert('Error al procesar la solicitud. Revisa la consola.');
    }
};

// Eliminar
const eliminarPasajero = async (id) => {
    if (confirm('¿Estás seguro de eliminar este pasajero?')) {
        try {
            await axios.delete(`/api/pasajeros/${id}`);
            alert('Registro eliminado');
            cargarPasajeros();
        } catch (error) {
            console.error("Error al eliminar:", error);
            alert('No se pudo eliminar el pasajero.');
        }
    }
};

onMounted(() => {
    cargarPasajeros();
});
</script>