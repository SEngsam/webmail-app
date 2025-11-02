<template>
    <div class="mail-list">
        <a v-for="folder in folders" :key="folder.name" href="javascript:void(0)" class="d-flex text-muted"
            :class="{ active: folder.name.toLowerCase() === activeFolder.toLowerCase() }"
            @click.prevent="selectFolderHandler(folder)">
            <i :class="folder.icon + ' me-3 text-muted'"></i>
            {{ folder.name }}
            <span class="text-muted ms-auto" v-if="folder.total">({{ folder.total }})</span>

        </a>


        <div class="accordion" id="accordionExample">
            <!-- <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
              <div>
                <a href="javascript:void(0)" class="d-flex text-muted"><i
                    class="ri-delete-bin-5-fill me-3 text-muted"></i>Trash<span
                    class="text-muted ms-auto">(15)</span></a>
                <a href="javascript:void(0)" class="d-flex text-muted"><i
                    class="ri-star-fill me-3 text-muted"></i>Starred<span class="text-muted ms-auto">(8)</span></a>
              </div>
            </div> -->
            <!-- <div class="accordion-item border-0">
              <h2 class="accordion-header">
                <button
                  class="accordion-button px-3 py-2 text-muted fw-normal shadow-none fs-14 bg-transparent collapsed"
                  type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false"
                  aria-controls="collapseOne">
                  Show me hidden
                </button>
              </h2>
            </div> -->
            <div class="d-flex justify-content-between align-items-center my-2">
                <div class="flex-grow-1">
                    <p class="mb-0 text-muted">Labels</p>
                </div>
                <button data-bs-toggle="modal" data-bs-target="#exampleModal"
                    class="btn btn-sm border-0 text-muted material-shadow-none fw-semibold"><i
                        class="bi bi-three-dots-vertical"></i></button>
            </div>
            <div class="mail-list">
                <a href="javascript:void(0)" class="d-flex text-muted"><i
                        class="ri-square-line me-3 text-info"></i><span class="mail-list-link"
                        data-type="label">Work</span>
                    <span class="text-muted ms-auto">(5)</span></a>
                <a href="javascript:void(0)" class="d-flex text-muted"><i
                        class="ri-square-line me-3 text-warning"></i><span class="mail-list-link"
                        data-type="label">Friends</span></a>
                <a href="javascript:void(0)" class="d-flex text-muted"><i
                        class="ri-square-line me-3 text-primary"></i><span class="mail-list-link"
                        data-type="label">Meeting</span> <span class="text-muted ms-auto">(2)</span></a>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div>
                        <a href="javascript:void(0)" class="d-flex text-muted"><i
                                class="ri-square-line me-3 text-danger"></i><span class="mail-list-link"
                                data-type="label">Events</span></a>
                        <a href="javascript:void(0)" class="d-flex text-muted"><i
                                class="ri-square-line me-3 text-warning"></i><span class="mail-list-link"
                                data-type="label">Appointment</span></a>
                    </div>
                </div>
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button
                            class="accordion-button px-3 py-2 text-muted fw-normal shadow-none fs-14 bg-transparent collapsed"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            Show me hidden
                        </button>
                    </h2>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center my-2">
                <div class="flex-grow-1">
                    <p class="mb-0 text-muted">Upcoming Meetings</p>
                </div>
                <button class="bg-transparent border-0"><i class="ri-calendar-fill text-muted"></i></button>
            </div>
            <div class="d-flex align-items-center gap-2 p-2 my-4 border rounded-2 position-relative">
                <div class="d-flex justify-content-center align-items-center avatar-lg bg-light rounded-2">
                    <div class="text-center">
                        <h6 class="mb-0"><del>15</del></h6>
                        <p class="mb-0 fs-10"><del>Min</del></p>
                    </div>
                    <div href="#!" class="position-absolute top-0 end-0 fs-18 z-1 text-danger">
                        <i class="bi bi-dot"></i>
                    </div>
                </div>
                <div>
                    <h6 class="fs-14 mb-1"><del>Developer Meeting</del></h6>
                    <div class="d-flex text-muted">
                        <span class="fs-10"><i class="ri-time-line"></i> <del>9:00
                                AM</del></span>
                    </div>
                </div>
            </div>
            <div
                class="d-flex align-items-center gap-2 p-2 mt-4 border border-primary-subtle rounded-2 position-relative">
                <div
                    class="d-flex justify-content-center align-items-center avatar-lg bg-primary-subtle text-primary rounded-2">
                    <div class="text-center">
                        <h6 class="mb-0 text-primary">25</h6>
                        <p class="mb-0 fs-10">Min</p>
                    </div>
                    <div href="#!" class="position-absolute top-0 end-0 fs-18 z-1 text-success">
                        <i class="bi bi-dot"></i>
                    </div>
                </div>
                <div>
                    <h6 class="fs-14 mb-1">Alex Meeting</h6>
                    <div class="d-flex text-muted">
                        <span class="fs-10"><i class="ri-time-line"></i> 10:00 AM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    folders: Array,
    activeFolder: String
});

const emit = defineEmits(['selectFolder']);

const selectFolderHandler = (folder) => {
    emit('selectFolder', folder);
}
</script>