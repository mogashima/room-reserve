<template>
    <NavigationComponent />
    <div class="room-page">
        <div v-if="showList" class="room-container">
            <div class="reservation-header">
                <h3>会議室一覧</h3>
                <button @click="startCreate" class="add-button">新規予約</button>
            </div>
            <RoomListComponent @edit-room="startEdit" @deleted="refreshList" />
        </div>

        <div v-else class="room-container">
            <div class="room-header">
                <h3>{{ selectedRoom ? '会議室の編集' : '会議室の登録' }}</h3>
                <button @click="cancelEditOrCreate" class="back-button">一覧へ戻る</button>
            </div>
            <RoomFormComponent :editRoomData="selectedRoom" @saved="onSaved" @cancel="cancelEditOrCreate" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import NavigationComponent from '@/components/NavigationComponent.vue'
import RoomListComponent from '@/components/RoomListComponent.vue'
import RoomFormComponent from '@/components/RoomFormComponent.vue'

const showList = ref(true)
const selectedRoom = ref(null)

function startCreate() {
    selectedRoom.value = null
    showList.value = false
}

function startEdit(room) {
    selectedRoom.value = room
    showList.value = false
}

function cancelEditOrCreate() {
    selectedRoom.value = null
    showList.value = true
}

function onSaved() {
    selectedRoom.value = null
    showList.value = true
    // もしRoomListComponentのデータ更新が必要なら、イベントで対応
}

function refreshList() {
    // 今は空でもよいですし、
    // もしRoomListComponentにrefを渡してfetchRooms()を呼びたい場合はここに書く
    console.log('削除完了後のリフレッシュ呼ばれた')
}
</script>
