<template>
    <footer class="footer">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center gap-2">
                {{ currentYear }} © WebMail Client.
                <span class="text-sm-end d-none d-sm-inline">
                    Design & Develop by dev.Sana Mousa
                </span>
            </div>
        </div>
    </footer>
</template>
<script setup>
import { ref } from 'vue'

const currentYear = ref(new Date().getFullYear())
</script>
