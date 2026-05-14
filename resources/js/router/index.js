import { createRouter, createWebHistory } from 'vue-router';
import Login from '@/components/Login.vue';
import Dashboard from '@/components/Dashboard.vue';
import { useAuthStore } from '@/stores/auth';
import FormProduct from "@/components/FormProduct.vue";
import Categories from "@/components/Categories.vue";
import FormCategory from "@/components/FormCategory.vue";

const routes = [
    { path: '/login', component: Login, meta: { guest: true } },
    { path: '/', component: Dashboard, meta: { requiresAuth: true } },
    { path: '/product/edit/:id', component: FormProduct, meta: { auth: true, requiresAuth: true } },
    { path: '/product/add', component: FormProduct, meta: { auth: true, requiresAuth: true } },
    { path: '/categories', component: Categories, meta: { auth: true, requiresAuth: true } },
    { path: '/categories/edit/:id', component: FormCategory, meta: { auth: true, requiresAuth: true } },
    { path: '/categories/add', component: FormCategory, meta: { auth: true, requiresAuth: true } },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    const auth = useAuthStore();

    if (to.meta.requiresAuth && !auth.isLoggedIn) next('/login');
    else if (to.meta.guest && auth.isLoggedIn) next('/');
    else next();
});

export default router;
