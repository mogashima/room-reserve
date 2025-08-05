import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router'; // Vue Router を使う場合
import axios from './plugins/axios'; // Axiosのカスタム設定（任意）

const app = createApp(App);

// 必要に応じてグローバルプロパティ登録（例: axios）
app.config.globalProperties.$axios = axios;

app.use(router);
app.mount('#app');
