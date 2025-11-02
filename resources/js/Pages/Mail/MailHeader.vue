<template>
  <div class="mail-header">
    <div class="d-flex align-items-center">
      <button class="btn btn-light-light rounded-pill icon-btn text-body ms-3 fs-4 me-4" @click="$emit('close-email')">
        <i class="bi bi-arrow-left"></i>
      </button>
      <img :src="email?.avatar" class="avatar-md me-2 rounded-circle" alt="Sender Avatar">
      <div>
        <h6 class="mb-0 flex-shrink-0">
          {{ email?.from }}
          <i v-if="email?.important" class="ri-star-fill text-warning ms-1"></i>
        </h6>
        <p class="mb-0 text-muted">{{ email?.fromEmail }}</p>
      </div>
    </div>
    <div>
      <span class="text-muted d-none d-md-inline-block">{{ email?.date }}</span>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({ email: Object });
const emits = defineEmits(['close-email']);
</script>
