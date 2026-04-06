import { createRouter, createWebHistory } from "vue-router";

import Login from "../pages/Login.vue";
import Register from "../pages/Register.vue";
import Dashboard from "../pages/Dashboard.vue";
import Loans from "../pages/Loans.vue";

const routes = [
    { path: "/", component: Login },
    { path: "/register", component: Register },
    { path: "/dashboard", component: Dashboard },
    { path: "/loans", component: Loans },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;