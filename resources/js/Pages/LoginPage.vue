<template>
    <div class="auth-container">
        <div class="auth-card">
            <h2 class="auth-title">ログイン</h2>

            <form @submit.prevent="handleLogin" class="auth-form">
                <div class="form-group">
                    <label>ログインID</label>
                    <input type="text" v-model="loginForm.login_id" required />
                </div>

                <div class="form-group">
                    <label>パスワード</label>
                    <input type="password" v-model="loginForm.password" required />
                </div>

                <button type="submit" class="auth-button">ログイン</button>

                <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            </form>

            <p class="switch-auth-link">
                アカウントをお持ちでないですか？
                <router-link to="/webphp/room-reserve/public/register">登録はこちら</router-link>
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import axios from '@/plugins/axios'
import { useRouter } from 'vue-router'

const router = useRouter()

const loginForm = ref({
    login_id: '',
    password: '',
})

const errorMessage = ref('')

const handleLogin = async () => {
    errorMessage.value = ''
    try {
        const response = await axios.post('/api/login', loginForm.value)
        router.push('/webphp/room-reserve/public')
    } catch (error: any) {
        errorMessage.value = error.response?.data?.message || 'ログインに失敗しました'
    }
}
</script>

<style scoped></style>
