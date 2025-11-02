<template>
  <div class="quick-reply position-relative">
    <div class="mb-2">
      <button class="btn btn-light-light rounded-pill icon-btn text-body" data-bs-toggle="modal" data-bs-target="#replyModal"><i class="ri-reply-line"></i></button>
      <button class="btn btn-light-light rounded-pill icon-btn text-body"><i class="bi bi-pin-angle"></i></button>
      <button class="btn btn-light-light rounded-pill icon-btn text-body"><i class="ri-inbox-archive-line"></i></button>
      <button class="btn btn-light-danger rounded-pill icon-btn delete"><i class="ri-delete-bin-line"></i></button>
    </div>
    <textarea class="form-control" rows="6" placeholder="Type your reply..."></textarea>
    <div class="position-absolute bottom-0 end-0 mb-3 me-3">
      <button class="btn btn-primary rounded-pill icon-btn"><i class="ri-send-plane-line"></i></button>
    </div>
  </div>
</template>

<script setup>
</script>
