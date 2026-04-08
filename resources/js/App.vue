<template>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <router-link to="/" class="navbar-brand">AeropuertoProyect ✈️</router-link>
                <div class="navbar-nav">
                    <router-link to="/" class="nav-link">Inicio (Dashboard)</router-link>
                    <router-link to="/vuelos" class="nav-link">Gestionar Vuelos</router-link>
                    <router-link to="/pasajeros" class="nav-link">Pasajeros</router-link>
                    <router-link to="/reservas" class="nav-link">Reservas</router-link>
                    <router-link to="/naves" class="nav-link">Naves</router-link>
                </div>
            </div>
        </nav>

    <div class="container">
        <router-view></router-view>
    </div>
    </div>
</template>