<template>
    <div class="auth-container">
        <div class="auth-card">
            <h2 class="auth-title">ユーザー登録</h2>

            <form @submit.prevent="handleRegister" class="auth-form">
                <div class="form-group">
                    <label>ログインID</label>
                    <input type="text" v-model="registerForm.login_id" required />
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" v-model="registerForm.email" required />
                </div>

                <div class="form-group">
                    <label for="name">名前</label>
                    <input type="text" id="name" v-model="registerForm.name" required />
                </div>

                <div class="form-group">
                    <label>パスワード</label>
                    <input type="password" v-model="registerForm.password" required />
                </div>

                <div class="form-group">
                    <label>パスワード（確認）</label>
                    <input type="password" v-model="registerForm.password_confirmation" required />
                </div>

                <button type="submit" class="auth-button">登録</button>

                <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            </form>

            <!-- ログインページへのリンク -->
            <p class="switch-auth-link">
                すでにアカウントをお持ちですか？
                <router-link to="/webphp/room-reserve/public/login">ログインはこちら</router-link>
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from '@/plugins/axios'

const registerForm = ref({
    login_id: '',
    email: '',
    name: '',
    password: '',
    password_confirmation: ''
})

const errorMessage = ref('')

const handleRegister = async () => {
    errorMessage.value = ''
    try {
        const res = await axios.post('/api/register', registerForm.value)
        alert('登録成功: ' + res.data.user.login_id)
        window.location.href = '/webphp/room-reserve/public/login'
    } catch (e) {
        errorMessage.value = e.response?.data?.message || '登録に失敗しました'
    }
}
</script>

<style scoped></style>
