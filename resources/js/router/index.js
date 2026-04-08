import { createRouter, createWebHistory } from 'vue-router';
// Importamos las vistas
import Dashboard from '../views/Dashboard.vue';
import Vuelos from '../views/Vuelos.vue';
import Pasajeros from '../views/Pasajeros.vue';
import Reservas from '../views/Reservas.vue';
import Naves from '../views/Naves.vue';

const routes = [
    {
        path: '/',
        name: 'dashboard',
        component: Dashboard
    },
    {
        path: '/vuelos',
        name: 'vuelos',
        component: Vuelos
    },
    {
        path: '/pasajeros',
        name: 'pasajeros',
        component: Pasajeros
    },
    {
        path: '/reservas',
        name: 'reservas',
        component: Reservas
    },
    {
        path: '/naves',
        name: 'naves',
        component: Naves
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;