<template>
      <div class="leftbar-tab min-w-[260px] z-[99] duration-300 print:hidden">
    <div class="flex w-[60px] bg-iconbar dark:bg-slate-800 py-4 items-center fixed top-0 z-[99]
            rounded-[100px] m-4 flex-col h-[calc(100%-30px)]">
      <a href="/" class="block text-center logo">
        <span>
          <img :src="logoUrl" alt="logo-small" class="logo-sm
                  h-8">
        </span>
      </a>

      <div class="icon-body max-h-full w-full overflow-hidden">
        <div class="relative h-full">
          <ul class="flex-col w-[60px] items-center mt-[60px] flex-1 border-b-0 tab-menu" id="tab-menu"
            data-tabs-toggle="#Icon-menu">
            <li class="my-0 flex justify-center menu-items" role="presentation">
              <button class="inline-block py-4 px-4 text-sm font-medium relative
                      text-center text-gray-700 rounded-t-lg border-0
                      border-transparent hover:text-primary-500
                      dark:text-gray-400 dark:hover:text-primary-400 menu-link" id="Dashboards-tab"
                data-tabs-target="#Dashboards" type="button" role="tab" aria-controls="Dashboards"
                aria-selected="false">
                <i class="ti ti-smart-home text-3xl"></i>
              </button>
            </li>
            <li class="my-0 flex justify-center menu-items" role="presentation">
              <button class="inline-block py-4 px-4 text-sm font-medium relative
                      text-center text-gray-700 rounded-t-lg border-0
                      border-transparent hover:text-primary-500
                      dark:text-gray-400 dark:hover:text-primary-400 menu-link" id="Apps-tab" data-tabs-target="#Apps"
                type="button" role="tab" aria-controls="Apps" aria-selected="false">
                <i class="ti ti-apps text-3xl"></i>
              </button>
            </li>
            <li class="my-0 flex justify-center menu-items" role="presentation">
              <button class="inline-block py-4 px-4 text-sm font-medium relative
                      text-center text-gray-700 rounded-t-lg border-0
                      border-transparent hover:text-primary-500
                      dark:text-gray-400 dark:hover:text-primary-400 menu-link" id="Uikit-tab"
                data-tabs-target="#Uikit" type="button" role="tab" aria-controls="Uikit" aria-selected="false">
                <i class="ti ti-planet text-3xl"></i>
              </button>
            </li>
            <li class="my-0 flex justify-center menu-items" role="presentation">
              <button class="inline-block py-4 px-4 text-sm font-medium relative
                      text-center text-gray-700 rounded-t-lg border-0
                      border-transparent hover:text-primary-500
                      dark:text-gray-400 dark:hover:text-primary-400 menu-link" id="Pages-tab"
                data-tabs-target="#Pages" type="button" role="tab" aria-controls="Pages" aria-selected="false">
                <i class="ti ti-files text-3xl"></i>
              </button>
            </li>
            <li class="my-0 flex justify-center menu-items" role="presentation">
              <button class="inline-block py-4 px-4 text-sm font-medium relative
                      text-center text-gray-700 rounded-t-lg border-0
                      border-transparent hover:text-primary-500
                      dark:text-gray-400 dark:hover:text-primary-400 menu-link" id="Authentication-tab"
                data-tabs-target="#Authentication" type="button" role="tab" aria-controls="Authentication"
                aria-selected="false">
                <i class="ti ti-shield-lock text-3xl"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
      <div class="flex flex-col items-center mt-auto bg-iconbar dark:bg-slate-800 shrink-0">
        <a href="">
          <img :src="user_avatar_3" alt="" class="rounded-full w-8 h-8">
        </a>
      </div>
    </div>
    <div
      class="main-menu-inner h-full w-[200px] my-4  fixed top-0 z-[99] left-[calc(60px+16px)] rtl:right-[calc(60px+16px)] rtl:left-0 rounded-lg transition delay-150 duration-300 ease-in-out">
      <div class="main-menu-inner-logo">
        <div class="flex items-center">
          <a href="index.html" class="leading-[60px]">
            <img :src="logo_2" alt="" class="inline-block dark:hidden h-[15px] ltr:ml-4 rtl:ml-0 rtl:mr-4">
            <img :src="logo" alt="" class=" hidden dark:inline-block h-[15px] ltr:ml-4 rtl:ml-0 rtl:mr-4">
          </a>
          <div class="ltr:mr-2 ltr:lg:mr-4 rtl:mr-0 rtl:ml-2 rtl:lg:mr-0 rtl:lg:ml-4 ml-auto block xl:hidden">
            <button   id="toggle-menu-hide-2" class="button-menu-mobile-2 flex rounded-full md:mr-0 relative">
              <i class="ti ti-chevrons-left top-icon text-3xl"></i>
            </button>
          </div>
          
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
const logoUrl = ref('/assets/images/logo-sm.png');
const logo_2 = ref('/assets/images/logo-2.png');
const logo = ref('/assets/images/logo.png');
const user_avatar_3 = ref('/assets/images/users/avatar-3.jpg');

const sidebarSize = ref('collapsed')

// Initialize <body> on first mount
onMounted(() => {
  document.body.setAttribute('data-sidebar-size', sidebarSize.value)
})

// Watch and update <body> whenever sidebarSize changes
watch(sidebarSize, (val) => {
  document.body.setAttribute('data-sidebar-size', val)
})

// Toggle function
function toggleSidebar() {
  sidebarSize.value = sidebarSize.value === 'collapsed' ? 'default' : 'collapsed'
}
</script>

<style scoped>
.button-menu-mobile-2 {
  z-index: 200;
  pointer-events: auto;
}
</style>