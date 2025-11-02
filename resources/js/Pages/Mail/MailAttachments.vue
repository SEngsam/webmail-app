<template>
  <div v-if="selectedEmail?.attachments?.length">
    <h6 class="mt-4">Attachments:</h6>
    <div class="d-flex flex-wrap gap-3">
      <div v-for="(file, index) in selectedEmail.attachments" :key="index" class="attachment">
        <div>
          <strong>{{ file.name }}</strong>
          <small class="d-block text-muted">{{ file.size }} • {{ file.actionText }}</small>
        </div>
        <div
          class="h-40px w-40px rounded-pill text-muted bg-light-subtle d-flex justify-content-center align-items-center fs-5"
        >
          <i class="bi bi-file-earmark-arrow-down"></i>
        </div>
      </div>

 
        
     
        
            
    </div>
  </div>
</template>
<script setup>
defineProps({
  selectedEmail: Object
})
</script>