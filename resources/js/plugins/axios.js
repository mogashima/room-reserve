import axios from 'axios'
import router from '@/router' // Vue Routerを使っている前提

axios.defaults.baseURL = 'http://localhost/webphp/room-reserve/public'
axios.defaults.withCredentials = true

// 401エラーが返ってきたときの処理を追加
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            router.push('/webphp/room-reserve/public/login')
        }
        return Promise.reject(error)
    }
)

export default axios
