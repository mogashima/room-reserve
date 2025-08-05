<template>
    <div class="reservation-form-wrapper">
        <form @submit.prevent="submitReservation" class="reservation-form">
            <div class="form-group">
                <label>タイトル</label>
                <input type="text" v-model="form.title" required />
            </div>

            <div class="form-group">
                <label>説明（任意）</label>
                <textarea v-model="form.description" rows="3" />
            </div>

            <div class="form-group">
                <label>会議室</label>
                <select v-model="form.room_id" required>
                    <option value="" disabled>選択してください</option>
                    <option v-for="room in rooms" :value="room.id" :key="room.id">
                        {{ room.name }}
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>開始日時</label>
                <input type="datetime-local" v-model="form.start_time" required />
            </div>

            <div class="form-group">
                <label>終了日時</label>
                <input type="datetime-local" v-model="form.end_time" required />
            </div>

            <button type="submit" class="edit-button">
                {{ isEditMode ? '更新する' : '予約する' }}
            </button>

            <button v-if="isEditMode" type="button" class="cancel-button" @click="$emit('cancel')">
                キャンセル
            </button>

            <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
        </form>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'
import axios from '@/plugins/axios'

const props = defineProps({
    editReservationData: { type: Object, default: null },
})
const emit = defineEmits(['saved', 'cancel'])

const isEditMode = ref(false)
const form = ref({
    title: '',
    description: '',
    room_id: '',
    start_time: '',
    end_time: '',
})
const rooms = ref([])
const errorMessage = ref('')
const successMessage = ref('')

const resetForm = () => {
    form.value = {
        title: '',
        description: '',
        room_id: '',
        start_time: '',
        end_time: '',
    }
    isEditMode.value = false
    errorMessage.value = ''
    successMessage.value = ''
}

watch(
    () => props.editReservationData,
    (val) => {
        if (val) {
            form.value = { ...val }
            isEditMode.value = true
        } else {
            resetForm()
        }
    },
    { immediate: true }
)

const fetchRooms = async () => {
    const res = await axios.get('/api/rooms')
    rooms.value = res.data.rooms
}

const submitReservation = async () => {
    errorMessage.value = ''
    successMessage.value = ''
    try {
        if (isEditMode.value) {
            await axios.put(`/api/reservations/${form.value.id}`, form.value)
            successMessage.value = '予約を更新しました。'
        } else {
            await axios.post('/api/reservations', form.value)
            successMessage.value = '予約を作成しました。'
        }
        emit('saved')
        resetForm()
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'エラーが発生しました。'
    }
}

onMounted(fetchRooms)
</script>
