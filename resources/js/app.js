import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';

// Aquí importaremos tus componentes más adelante
// import Dashboard from './components/Dashboard.vue';

const app = createApp(App);

app.use(router);

app.mount('#app'); // Esto buscará un <div id="app"> en tu Blade y montará Vue allí. Asegúrate de tenerlo en tu layout principal (como resources/views/layouts/app.blade.php) para que Vue funcione correctamente.
