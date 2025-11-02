<template>
  <ul class="message-list" id="mail-list">
    <li v-for="email in emails" :key="email.id"
        class="inbox-data d-flex gap-3 gap-md-4 gap-xxl-6 align-items-center py-3 px-4 border-bottom cursor-pointer position-relative"
        @click="$emit('openEmail', email)">
      <div class="form-check form-check-inline m-0">
        <input class="form-check-input checkbox-primary" :id="'emailCheckbox' + email.id" type="checkbox" value="option1">
        <label class="form-check-label" :for="'emailCheckbox' + email.id"></label>
      </div>
      
      <div class="important-mail" :class="{ active: email.important }">
        <i class="ri-star-fill"></i>
      </div>
      <div class="avatar-item avatar-md">
        <img class="img-fluid avatar-md" :src="generateSvgAvatar(email.from)"  alt="avatar image">
      </div>
      <h6 class="mb-0 flex-shrink-0">{{ email.from }}</h6>
      <div class="flex-grow-1 overflow-hidden">
        <p class="mb-0 text-muted text-truncate">{{ email.preview }}</p>
      </div>
      <div class="flex-shrink-0">{{ email.date }}</div>
      <div class="d-none d-md-flex flex-nowrap gap-1">
        <i class="ri-inbox-archive-line fs-5 text-muted px-1"></i>
        <i class="ri-delete-bin-line fs-5 text-muted px-1"></i>
        <i class="ri-mail-open-line fs-5 text-muted px-1"></i>
        <i class="ri-time-line fs-5 text-muted px-1"></i>
      </div>
    </li>
  </ul>
</template>

<script setup>
defineProps({
  emails: Array
})
defineEmits(['openEmail'])

function stringToColor(str) {
  let hash = 0;
  for (let i = 0; i < str.length; i++) {
    hash = str.charCodeAt(i) + ((hash << 5) - hash);
  }
  let color = '#';
  for (let i = 0; i < 3; i++) {
    const value = (hash >> (i * 8)) & 0xFF;
    color += ('00' + value.toString(16)).substr(-2);
  }
  return color;
}

function generateSvgAvatar(email) {
  const color = stringToColor(email);
  const letter = email.charAt(0).toUpperCase();
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40">
      <rect width="100%" height="100%" fill="${color}" />
      <text x="50%" y="50%" dy=".35em" text-anchor="middle" fill="white" font-size="20" font-family="Arial, sans-serif">${letter}</text>
    </svg>`;
  return `data:image/svg+xml;base64,${btoa(svg)}`;
}

</script>
