<template>
  <div class="px-5 mx-n5" style="height: calc(100vh - 510px);" data-simplebar>
    <h5 class="mt-5">Subject: {{ email?.subject }}</h5>
    <div class="mail-body">
      <p class="text-muted fs-15">{{ email?.preview }}</p>
      <slot></slot>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({ email: Object });
</script>
