<template>
    <div class="reservation-list">
        <ul v-if="reservations.length > 0">
            <li v-for="res in reservations" :key="res.id" class="reservation-item">
                {{ res.room.name }} — {{ formatDateTime(res.start_time) }} 〜 {{ formatDateTime(res.end_time) }}
                <button @click="$emit('edit-reservation', res)" class="edit-button">編集</button>
            </li>
        </ul>
        <p v-else-if="!loading" class="reservation-item">予約がありません。</p>
        <p v-else class="reservation-item">読み込み中...</p>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '@/plugins/axios'

const reservations = ref([])
const loading = ref(true)

const fetchReservations = async () => {
    loading.value = true
    try {
        const res = await axios.get('/api/reservations')
        reservations.value = res.data.reservations
    } catch (err) {
        console.error('予約取得に失敗しました', err)
    } finally {
        loading.value = false
    }
}

function formatDateTime(isoString) {
    const date = new Date(isoString)
    const yyyy = date.getFullYear()
    const mm = String(date.getMonth() + 1).padStart(2, '0')
    const dd = String(date.getDate()).padStart(2, '0')
    const hh = String(date.getHours()).padStart(2, '0')
    const mi = String(date.getMinutes()).padStart(2, '0')
    return `${yyyy}年${mm}月${dd}日 ${hh}:${mi}`
}

onMounted(fetchReservations)
</script>
