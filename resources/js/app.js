import './bootstrap';
import * as bootstrap from 'bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './components/App.vue';

// Importar layouts y componentes globales


const app = createApp(App);
const pinia = createPinia();

// Make bootstrap globally available
window.bootstrap = bootstrap;

app.use(pinia);
app.use(router);

if (document.getElementById('app')) {
    app.mount('#app');
}
