<template>
  <div class="mail-preview" v-if="email">
    <!-- Header -->
    <div class="mail-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom">
      <div class="d-flex align-items-center">
        <button class="btn btn-light-light rounded-pill icon-btn text-body me-3 fs-4" @click="$emit('close')">
          <i class="bi bi-arrow-left"></i>
        </button>
        <img :src="email.avatar" class="avatar-md me-2 rounded-circle" alt="Sender Avatar">
        <div>
          <h6 class="mb-0">{{ email.from }} 
            <i v-if="email.important" class="ri-star-fill text-warning ms-1"></i>
          </h6>
          <p class="mb-0 text-muted">{{ email.fromEmail }}</p>
        </div>
      </div>
      <div>
        <span class="text-muted d-none d-md-inline-block">{{ email.date }}</span>
      </div>
    </div>

    <!-- Body -->
    <div class="px-5 mx-n5" data-simplebar style="height: calc(100vh - 510px);">
      <h5 class="mt-5">Subject: {{ email.subject[0] }}</h5>
      <div class="mail-body">
        <p class="text-muted fs-15">{{ email.preview }}</p>
        <iframe v-if="email.body" :srcdoc="email.body" class="w-100 border-0" style="min-height:500px"></iframe>
        <MailAttachments v-if="email.attachments" :selectedEmail="email" />
      </div>
    </div>

    <!-- Quick Reply -->
    <div class="quick-reply position-relative px-5 py-3 border-top">
      <div class="mb-2 d-flex gap-2">
        <button class="btn btn-light-light rounded-pill icon-btn text-body" data-bs-toggle="modal" data-bs-target="#replyModal">
          <i class="ri-reply-line"></i>
        </button>
        <button class="btn btn-light-light rounded-pill icon-btn text-body"><i class="bi bi-pin-angle"></i></button>
        <button class="btn btn-light-light rounded-pill icon-btn text-body"><i class="ri-inbox-archive-line"></i></button>
        <button class="btn btn-light-danger rounded-pill icon-btn delete"><i class="ri-delete-bin-line"></i></button>
      </div>
      <textarea class="form-control" rows="6" placeholder="Type your reply..."></textarea>
      <div class="position-absolute bottom-0 end-0 mb-3 me-3">
        <button class="btn btn-primary rounded-pill icon-btn"><i class="ri-send-plane-line"></i></button>
      </div>
    </div>
  </div>
</template>

<script setup>
import MailAttachments from './MailAttachments.vue';

const props = defineProps({
  email: Object
})

const emit = defineEmits(['close']);
</script>
