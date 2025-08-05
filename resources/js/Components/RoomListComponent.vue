<template>
    <div class="room-list">
        <ul v-if="Array.isArray(rooms) && rooms.length > 0">
            <li v-for="room in rooms" :key="room.id" class="room-item">
                {{ room.name }} — 定員: {{ room.capacity }}名 — 場所: {{ room.location }}
                <button class="edit-button" @click="$emit('edit-room', room)">編集</button>
            </li>
        </ul>
        <p v-else-if="!loading" class="room-item">会議室が登録されていません。</p>
        <p v-else class="room-item">読み込み中...</p>
    </div>
</template>

<script setup>
import { ref, onMounted, defineEmits } from 'vue'
import axios from '@/plugins/axios'

const rooms = ref([])
const loading = ref(true)

async function fetchRooms() {
    loading.value = true
    try {
        const res = await axios.get('/api/rooms')
        rooms.value = res.data.rooms
    } catch (error) {
        console.error('会議室一覧の取得に失敗しました:', error)
    } finally {
        loading.value = false
    }
}

onMounted(fetchRooms)

const emit = defineEmits(['edit-room'])
</script>
