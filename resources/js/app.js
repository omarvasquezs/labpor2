import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
import * as bootstrap from 'bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './components/App.vue';

// Importar layouts y componentes globales


const app = createApp(App);
const pinia = createPinia();

// Make bootstrap globally available
import axios from 'axios';

window.bootstrap = bootstrap;

// Restore token
const token = localStorage.getItem('token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Global Axios Interceptor for 401s
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            delete axios.defaults.headers.common['Authorization'];
            router.push('/login');
        }
        return Promise.reject(error);
    }
);

app.use(pinia);
app.use(router);

if (document.getElementById('app')) {
    app.mount('#app');
}
