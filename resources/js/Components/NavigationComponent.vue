<template>
    <nav class="navigation-bar">
        <div class="nav-left">
            <router-link to="/webphp/room-reserve/public" class="nav-logo">
                会議室予約システム
            </router-link>
            <router-link to="/webphp/room-reserve/public/room" class="nav-link">
                会議室
            </router-link>
            <router-link to="/webphp/room-reserve/public/reservation" class="nav-link">
                予約
            </router-link>
        </div>

        <div class="nav-right" v-if="user">
            <span class="user-name">{{ user.name }}さん</span>
            <button @click="logout" class="logout-button">ログアウト</button>
        </div>
    </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '@/plugins/axios'
import { useRouter } from 'vue-router'

const user = ref(null)
const router = useRouter()

onMounted(async () => {
    try {
        const res = await axios.get('/api/user')
        user.value = res.data
    } catch (error) {
        user.value = null
    }
})

const logout = async () => {
    try {
        await axios.post('/api/logout')
        router.push('/webphp/room-reserve/public/login')
    } catch (error) {
        alert('ログアウトに失敗しました')
    }
}
</script>

<style scoped></style>
