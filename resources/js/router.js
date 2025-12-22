import { createRouter, createWebHistory } from 'vue-router';

const routes = [
    {
        path: '/',
        redirect: '/dashboard'
    },
    {
        path: '/login',
        name: 'login',
        component: () => import('@/pages/LoginPage.vue')
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: () => import('@/pages/DashboardPage.vue')
    },
    {
        path: '/solicitudes',
        name: 'solicitudes',
        component: () => import('@/pages/SolicitudesPage.vue')
    },
    {
        path: '/solicitudes/create',
        name: 'solicitudes.create',
        component: () => import('@/pages/CreateSolicitudPage.vue')
    },
    {
        path: '/solicitudes/:id/edit',
        name: 'solicitudes.edit',
        component: () => import('@/pages/CreateSolicitudPage.vue')
    },
    {
        path: '/ordenes',
        name: 'ordenes',
        component: () => import('@/pages/OrdenesPage.vue')
    },
    {
        path: '/ordenes/create',
        name: 'ordenes.create',
        component: () => import('@/pages/CreateOrdenPage.vue')
    },
    {
        path: '/ordenes/:id/edit',
        name: 'ordenes.edit',
        component: () => import('@/pages/CreateOrdenPage.vue')
    },
    {
        path: '/produccion',
        name: 'produccion',
        component: () => import('@/pages/ProduccionPage.vue')
    },
    {
        path: '/produccion/create',
        name: 'produccion.create',
        component: () => import('@/pages/CreateProduccionPage.vue')
    },
    {
        path: '/produccion/:id/edit',
        name: 'produccion.edit',
        component: () => import('@/pages/CreateProduccionPage.vue')
    },
    {
        path: '/etapas',
        name: 'etapas',
        component: () => import('@/pages/EtapasPage.vue')
    },
    {
        path: '/etapas/create',
        name: 'etapas.create',
        component: () => import('@/pages/CreateEtapaPage.vue')
    },
    {
        path: '/etapas/:id/edit',
        name: 'etapas.edit',
        component: () => import('@/pages/CreateEtapaPage.vue')
    },
    {
        path: '/usuarios',
        name: 'usuarios',
        component: () => import('@/pages/UsuariosPage.vue')
    },
    {
        path: '/usuarios/create',
        name: 'usuarios.create',
        component: () => import('@/pages/CreateUsuarioPage.vue')
    },
    {
        path: '/usuarios/:id/edit',
        name: 'usuarios.edit',
        component: () => import('@/pages/CreateUsuarioPage.vue')
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const publicPages = ['/login'];
    const authRequired = !publicPages.includes(to.path);
    const loggedIn = localStorage.getItem('token');

    if (authRequired && !loggedIn) {
        return next('/login');
    }

    if (loggedIn && to.path === '/login') {
        // Optionally redirect to dashboard if already logged in
        return next('/dashboard');
    }

    next();
});

export default router;
