<template>
    <header class="app-header" id="appHeader">
        <div class="container-fluid w-100">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-inline-flex align-items-center gap-2">
                    <a href="index.html" class="align-items-end logo-main d-none me-5">
                        <img height="35" width="34" class="logo-dark" alt="Dark Logo" src="/assets/images/logo-md.png">
                        <h3 class="text-body-emphasis fw-bolder mb-0 ms-1">WebMail</h3>
                    </a>
                    <button type="button" class="vertical-toggle btn header-btn" id="toggleSidebar"
                        aria-label="Toggle Sidebar">
                        <i class="bi bi-arrow-bar-left header-icon"></i>
                    </button>
                    <button type="button" class="horizontal-toggle btn header-btn d-none" id="toggleHorizontal"
                        aria-label="Toggle Menu">
                        <i class="ri-menu-2-line header-icon"></i>
                    </button>

                </div>
                <div class="flex-shrink-0 d-flex align-items-center gap-4">
                    <div class="d-flex gap-2 align-items-center">




                    </div>
                    <div class="dark-mode-btn" id="toggleMode">
                        <button class="btn header-btn" :class="{ active: theme === 'light' }" type="button"
                            aria-label="Switch to light mode" @click="switchToLight">
                            <i class="bi bi-brightness-high"></i>
                        </button>
                        <button class="btn header-btn" :class="{ active: theme === 'dark' }" type="button"
                            aria-label="Switch to Dark mode" @click="switchToDark">
                            <i class="bi bi-moon-stars"></i>
                        </button>





                    </div>
                    <div class="dropdown pe-dropdown-mega d-none d-md-block">
                        <button class="header-profile-btn btn gap-1 text-start" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <div class="d-none d-xl-block pe-2">
                                <span class="d-block mb-0 fs-12 fw-semibold">Jaydon Levin</span>
                                <span class="d-block mb-0 fs-10 text-muted">jaydon@gmail.com</span>
                            </div>
                            <span class="header-btn btn position-relative">
                                <img src="/assets/images/avatar/avatar-3.jpg" alt="Avatar Image"
                                    class="img-fluid rounded-circle">
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-mega-sm header-dropdown-menu p-3">
                            <div class="border-bottom pb-2 mb-2 d-flex align-items-center gap-2">
                                <img src="/assets/images/avatar/avatar-3.jpg" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)">
                                        <h6 class="mb-0 lh-base">Jaydon Levin</h6>
                                    </a>
                                    <p class="mb-0 fs-13 text-muted">jaydon@gmail.com</p>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-1 border-bottom pb-1">
                                <li><a class="dropdown-item" href="pages-profile.html"><i class="bi bi-person me-2"></i>
                                        View Profile</a></li>
                                <li><a class="dropdown-item" href="pages-profile.html"><i class="bi bi-gear me-2"></i>
                                        Settings</a></li>
                                <li><a class="dropdown-item" href="pages-billing-subscription.html"><i
                                            class="bi bi-award me-2"></i> Subscription</a></li>
                            </ul>
                            <ul class="list-unstyled mb-1 border-bottom pb-1">
                                <li><a class="dropdown-item" href="javascript:void(0)"><i class="bi bi-clock me-2"></i>
                                        ChangLog</a></li>
                                <li><a class="dropdown-item" href="pages-pricing.html"><i
                                            class="bi bi-currency-dollar"></i> Pricing</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0)"><i
                                            class="bi bi-headset me-2"></i> Support</a></li>
                            </ul>
                            <ul class="list-unstyled mb-0">
                                <li>
                                    <button type="button" class="dropdown-item" @click="logout">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useThemeSettings } from '@/composables/themeSettings.js'
import { Inertia } from '@inertiajs/inertia'
const { theme, setTheme } = useThemeSettings()


function switchToLight() {
    setTheme('light')
}

function switchToDark() {
    setTheme('dark')
}
onMounted(() => {
    if (typeof initializeAppFeatures === 'function') {
        initializeAppFeatures()
    }
})

const logout = () => {
    Inertia.post(route('mail.logout'))
}
</script>