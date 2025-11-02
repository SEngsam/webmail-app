<template>
    <div class="ltr:mr-2 ltr:lg:mr-4 rtl:mr-0 rtl:ml-2 rtl:lg:mr-0 rtl:lg:ml-4 ml-auto block xl:hidden">
        <button @click="toggleSidebar" id="toggle-menu-hide-2" class="button-menu-mobile-2 flex rounded-full md:mr-0 relative">
            <i class="ti ti-chevrons-left top-icon text-3xl"></i>
        </button>
    </div>
</template>
 <script setup>
import { ref, onMounted, watch } from 'vue'

// reactive state for body attribute
const sidebarSize = ref('collapsed') // can be 'default' or 'collapsed'

// set initial attribute when component mounts
onMounted(() => {
  document.body.setAttribute('data-sidebar-size', sidebarSize.value)
})

// watch state changes and update <body> automatically
watch(sidebarSize, (newValue) => {
  document.body.setAttribute('data-sidebar-size', newValue)
})

// toggle function
function toggleSidebar() {
  sidebarSize.value = sidebarSize.value === 'collapsed' ? 'default' : 'collapsed'
}
</script>