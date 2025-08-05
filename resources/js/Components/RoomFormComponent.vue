<template>
    <div class="room-create-wrapper">
        <form @submit.prevent="submitRoom" class="room-create-form">
            <div class="form-group">
                <label for="name">会議室名</label>
                <input id="name" type="text" v-model="room.name" required />
            </div>

            <div class="form-group">
                <label for="capacity">定員</label>
                <input id="capacity" type="number" v-model="room.capacity" required min="1" />
            </div>

            <div class="form-group">
                <label for="location">場所</label>
                <input id="location" type="text" v-model="room.location" required />
            </div>

            <button type="submit" class="edit-button">
                {{ isEditMode ? '更新する' : '登録する' }}
            </button>

            <button v-if="isEditMode" type="button" class="delete-button" @click="deleteRoom">
                削除する
            </button>

            <button v-if="isEditMode" type="button" class="cancel-button" @click="cancelEdit">
                キャンセル
            </button>

            <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
        </form>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import axios from '@/plugins/axios'
import { defineProps, defineEmits } from 'vue'

const props = defineProps({
    editRoomData: {
        type: Object,
        default: null,
    },
})

const emit = defineEmits(['saved', 'deleted', 'cancel'])

const isEditMode = ref(false)
const room = ref({
    id: null,
    name: '',
    capacity: 1,
    location: '',
})
const errorMessage = ref('')
const successMessage = ref('')

const resetForm = () => {
    room.value = { id: null, name: '', capacity: 1, location: '' }
    isEditMode.value = false
    errorMessage.value = ''
    successMessage.value = ''
}

watch(
    () => props.editRoomData,
    (newVal) => {
        if (newVal) {
            room.value = { ...newVal }
            isEditMode.value = true
            errorMessage.value = ''
            successMessage.value = ''
        } else {
            resetForm()
        }
    },
    { immediate: true }
)

const submitRoom = async () => {
    errorMessage.value = ''
    successMessage.value = ''

    try {
        if (isEditMode.value) {
            await axios.put(`/api/rooms/${room.value.id}`, room.value)
            successMessage.value = '会議室を更新しました。'
        } else {
            await axios.post('/api/rooms', room.value)
            successMessage.value = '会議室を登録しました。'
            resetForm()
        }
        emit('saved')
    } catch (error) {
        errorMessage.value = error.response?.data?.message || '登録に失敗しました。'
    }
}

const deleteRoom = async () => {
    if (!confirm('本当にこの会議室を削除しますか？')) {
        return
    }
    errorMessage.value = ''
    successMessage.value = ''

    try {
        await axios.delete(`/api/rooms/${room.value.id}`)
        successMessage.value = '会議室を削除しました。'
        resetForm()
        emit('deleted')
    } catch (error) {
        errorMessage.value = error.response?.data?.message || '削除に失敗しました。'
    }
}

const cancelEdit = () => {
    resetForm()
    emit('cancel')
}
</script>

<style scoped></style>
