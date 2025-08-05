<template>
  <NavigationComponent />
  <div class="reservation-page">
    <div v-if="showList" class="reservation-container">
      <div class="reservation-header">
        <h3>予約一覧</h3>
        <button @click="showList = false" class="add-button">新規予約</button>
      </div>
      <ReservationListComponent @edit-reservation="handleEdit" />
    </div>

    <div v-else class="reservation-container">
      <div class="reservation-header">
        <h3>{{ editingReservation ? '予約の編集' : '新規予約' }}</h3>
        <button @click="cancelEdit" class="back-button">一覧へ戻る</button>
      </div>
      <ReservationFormComponent :editReservationData="editingReservation" @saved="handleSaved" @cancel="cancelEdit" />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import NavigationComponent from '@/components/NavigationComponent.vue'
import ReservationListComponent from '@/components/ReservationListComponent.vue'
import ReservationFormComponent from '@/components/ReservationFormComponent.vue'

const showList = ref(true)
const editingReservation = ref(null)

function handleEdit(reservation) {
  editingReservation.value = reservation
  showList.value = false
}

function cancelEdit() {
  editingReservation.value = null
  showList.value = true
}

function handleSaved() {
  editingReservation.value = null
  showList.value = true
}
</script>
