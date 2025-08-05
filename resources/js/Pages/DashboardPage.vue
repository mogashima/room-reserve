<template>
    <NavigationComponent />
    <div class="dashboard-container">
        <div class="dashboard-card">
            <h2 class="dashboard-title">ようこそ、{{ user.name }} さん！</h2>

            <ul class="user-info">
                <li><strong>ログインID:</strong> {{ user.login_id }}</li>
                <li><strong>メールアドレス:</strong> {{ user.email }}</li>
                <li><strong>名前:</strong> {{ user.name }}</li>
            </ul>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from '@/plugins/axios'
import { useRouter } from 'vue-router'
import NavigationComponent from '@/components/NavigationComponent.vue'

const router = useRouter()

const user = ref({
    login_id: '',
    email: '',
    name: '',
})

const fetchUser = async () => {
    try {
        const res = await axios.get('/api/user')
        user.value = res.data
    } catch (err) {
        router.push('/webphp/room-reserve/public/login')
    }
}

const logout = async () => {
    await axios.post('/api/logout')
    router.push('/webphp/room-reserve/public/login')
}

onMounted(fetchUser)
</script>

<style scoped></style>
