// resources/js/router/index.js
import { createRouter, createWebHistory } from 'vue-router'


import RegisterPage from '@/Pages/RegisterPage.vue'
import Login from '@/Pages/LoginPage.vue'
import Dashboard from '@/Pages/DashboardPage.vue'
import Reservation from '@/Pages/ReservationPage.vue'
import Room from '@/Pages/RoomPage.vue'

const routes = [
    { path: '/webphp/room-reserve/public/register', name: 'register', component: RegisterPage },
    { path: '/webphp/room-reserve/public/login', name: 'login', component: Login },
    { path: '/webphp/room-reserve/public/', name: 'dashboard', component: Dashboard },
    { path: '/webphp/room-reserve/public/reservation', name: 'reservation', component: Reservation },
    { path: '/webphp/room-reserve/public/room', name: 'room', component: Room },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router
