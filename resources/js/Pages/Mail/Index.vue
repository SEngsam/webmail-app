<template>
  <Layout>
    <!-- Sidebar -->
    <div class="mail-sidebar" :class="{ active: sidebarActive }" id="email-sidebar">
      <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between position-relative">
          <div>
            <h4>Inbox <span class="fs-6 text-muted fw-normal">Messages</span></h4>
            <span class="fs-12 text-muted">{{ totalMessages }} messages</span>
            <span class="fs-12 text-muted">{{ totalUnread }} Unread</span>
          </div>
          <div data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="bottom" aria-label="New Mail">
            <button class="btn btn-sm px-0 border-0" @click="isModalOpen = true">
              <i class="bi bi-pencil-square text-muted fs-5" loading="lazy"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="email-menu-sidebar-scroll px-5 mx-n5" data-simplebar>
        <MailSidebar :folders="folders" :activeFolder="activeFolder" @selectFolder="selectFolder" />
      </div>
    </div>

    <!-- Mail Box -->
    <div class="mail-box position-relative" id="emailList" v-show="showEmailList">
      <div class="p-4 border-bottom">
        <div class="d-flex align-items-center justify-content-between gap-4">
          <div class="d-flex align-items-center gap-4">
            <button type="button" class="btn btn-light icon-btn fs-5 d-xl-none" @click="toggleSidebar">
              <i class="ri-menu-2-fill" loading="lazy"></i>
            </button>
            <div class="form-check form-check-inline m-0 d-none d-md-block">
              <input class="form-check-input checkbox-primary" type="checkbox">
              <label class="form-check-label"></label>
            </div>

           
            <h5 class="mb-0 flex-shrink-0 d-none d-md-block">
              Mail inbox
              <sup class="fw-normal text-muted fs-12">
                <template v-if="!loading">{{ emails.length }} messages</template>
                <template v-else>
                  <span class="placeholder-glow">
                    <span class="placeholder col-2"></span>
                  </span>
                </template>
              </sup>
            </h5>
          </div>

          <div class="d-flex gap-3">
            <div class="form-icon">
              <input type="text" class="form-control form-control-icon" placeholder="Search Here ..." required>
              <i class="ri-search-2-line text-muted" loading="lazy"></i>
            </div>
            <button type="button" class="btn btn-light icon-btn">
              <i class="ri-reset-left-line" loading="lazy"></i>
            </button>
            <div class="dropdown">
              <button type="button" data-bs-toggle="dropdown" class="btn btn-light-light icon-btn text-muted">
                <i class="bi bi-three-dots-vertical" loading="lazy"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="bi bi-reply"></i> Reply</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-right"></i> Forward</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-envelope-open"></i> Mark as Read/Unread</a></li>
                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-exclamation-circle"></i> Report Spam</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-printer"></i> Print Email</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Mail list -->
      <div class="message-list-content" data-simplebar>
        <div v-if="loading" class="d-flex justify-content-center align-items-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>

        <MailList v-show="!loading" :emails="emails" :key="activeFolder" @openEmail="openEmail" />

        <div v-if="!loading && emails.length === 0" class="text-center py-5 text-muted">
          No emails found
        </div>
      </div>
    </div>

    <!-- Mail Preview -->
    <div class="w-100" id="emailDetails" v-show="!showEmailList && selectedEmail">
      <MailPreview :email="selectedEmail" @close="closeEmail" />
    </div>

    <!-- Mail Editor -->
    <MailEditor v-model:showModal="isModalOpen" />

    <div id="backdrop-overlay-email" class="app-chat-overlay" v-if="sidebarActive" @click="closeSidebar"></div>
  </Layout>
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue'
import { ref, computed, onMounted } from "vue";
import MailEditor from './MailEditor.vue';
import MailSidebar from './MailSidebar.vue';
import MailList from './MailList.vue';
import MailPreview from './MailPreview.vue';

const props = defineProps({
  totalMessages: Number,
  totalUnread: Number,
  folders: Array,
  activeFolder: String
})

const isModalOpen = ref(false);
const activeFolder = ref(props.activeFolder || 'INBOX');
const emails = ref([]);
const loading = ref(true);
const selectedEmail = ref(null);
const showEmailList = ref(true);
const sidebarActive = ref(false);
const windowWidth = ref(window.innerWidth);

// Cache لكل مجلد
const folderCache = ref(new Map());
let controller = new AbortController();

const selectFolder = async (folder) => {
  // إغلاق Mail Preview
  selectedEmail.value = null;
  showEmailList.value = true;

  const folderName = folder?.name || activeFolder.value;
  activeFolder.value = folderName;
  emails.value = [];
  loading.value = true;

  if (folderCache.value.has(folderName)) {
    emails.value = folderCache.value.get(folderName);
    loading.value = false;
    return;
  }

  if (controller) controller.abort();
  controller = new AbortController();
  const signal = controller.signal;

  try {
    const res = await fetch(`/mail/folder/${folderName}`, { signal });
    const data = await res.json();
    emails.value = data.messages || [];
    folderCache.value.set(folderName, emails.value);
  } catch (e) {
    if (e.name !== 'AbortError') console.error(e);
  } finally {
    loading.value = false;
  }
};

const openEmail = (email) => {
  selectedEmail.value = email;
  showEmailList.value = false;
};

const closeEmail = () => {
  selectedEmail.value = null;
  showEmailList.value = true;
};

const toggleSidebar = () => sidebarActive.value = true;
const closeSidebar = () => sidebarActive.value = false;

const handleResize = () => {
  window.requestAnimationFrame(() => {
    windowWidth.value = window.innerWidth;
    if (windowWidth.value <= 1199) sidebarActive.value = false;
  });
};

onMounted(() => {
  selectFolder({ name: props.activeFolder });
  window.addEventListener("resize", handleResize);
});
</script>
