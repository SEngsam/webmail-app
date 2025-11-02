<template>
  <!-- begin::App -->
  <div id="layout-wrapper">
    <!-- Begin Header -->
    <Header   />
    <!-- END Header -->
    <main class="app-wrapper">
      <div class="container-fluid">
        <div class="d-flex mail-wrapper">
          <slot></slot>
        </div>
      </div>
    </main>
    <div
      class="progress-wrap d-flex align-items-center justify-content-center cursor-pointer h-40px w-40px position-fixed"
      id="progress-scroll">
      <svg class="progress-circle w-100 h-100 position-absolute" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="45" class="progress" />
      </svg>
      <i class="ri-arrow-up-line fs-16 z-1 position-relative text-primary"></i>
    </div>
    <!-- END scroll top -->
    <!-- Begin Footer -->
    <Footer />
    <!-- END Footer -->
  </div>
  <!-- End Begin page -->
</template>
<script setup>
import Header from '@Components/Header.vue'
import Footer from '@Components/Footer.vue'
import { useThemeSettings } from '../Composables/ThemeSettings.js'  
// const { theme, layout, contentWidth, dir, themeColors, handleReset   } = useThemeSettings()
 

</script>