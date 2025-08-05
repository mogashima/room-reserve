<template>
    <div>
        <h1>ログイン</h1>
        <form @submit.prevent="login">
            <input v-model="email" type="email" placeholder="Email" required />
            <input v-model="password" type="password" placeholder="Password" required />
            <button type="submit">ログイン</button>
            <p v-if="error" style="color:red">{{ error }}</p>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from '@/plugins/axios'

const email = ref('')
const password = ref('')
const error = ref('')

const login = async () => {
    error.value = ''
    try {
        // CSRFクッキーを取得
        await axios.get('/sanctum/csrf-cookie')

        // ログイン
        await axios.post('/api/login', {
            email: email.value,
            password: password.value
        })

        // 認証成功後の処理
        alert('ログイン成功')
    } catch (err) {
        error.value = 'ログインに失敗しました'
    }
}
</script>
