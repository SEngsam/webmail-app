<script setup>
import { watch, defineProps, defineEmits, onMounted, ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const sending = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

const toEmail = ref('')
const subject = ref('')
const content = ref('')

// Props & Emits
const props = defineProps({
  showModal: Boolean
})
const emit = defineEmits(['update:showModal'])

// Modal reference & Bootstrap instance
let bsModal = null
const modalRef = ref(null)

// Quill dynamic load
const QuillEditor = ref(null)
const loadQuill = async () => {
  if (!QuillEditor.value) {
    const module = await import('@vueup/vue-quill')
    QuillEditor.value = module.QuillEditor
    await import('@vueup/vue-quill/dist/vue-quill.snow.css')
  }
}

onMounted(() => {
  bsModal = new bootstrap.Modal(modalRef.value, {
    backdrop: false,
    keyboard: true
  })

  modalRef.value.addEventListener('hidden.bs.modal', () => {
    emit('update:showModal', false)
  })
})

watch(
  () => props.showModal,
  async (newVal) => {
    if (newVal) {
      await loadQuill()       // تحميل Quill عند فتح المودال
      bsModal.show()
    } else bsModal.hide()
  }
)

// إرسال البريد
function sendMail() {
  sending.value = true
  successMessage.value = ''
  errorMessage.value = ''

  Inertia.post('/mail/send', {
    to: toEmail.value,
    subject: subject.value,
    content: content.value
  }, {
    onSuccess: () => {
      successMessage.value = 'Email sent successfully!'
      toEmail.value = ''
      subject.value = ''
      content.value = ''
      sending.value = false
    },
    onError: (errors) => {
      errorMessage.value = errors.message || 'Failed to send email.'
      sending.value = false
    }
  })
}
</script>

<template>
  <div class="modal" tabindex="-1" ref="modalRef">
    <div class="modal-dialog" style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Compose New Mail</h5>
          <button type="button" class="btn-close" @click="emit('update:showModal', false)"></button>
        </div>
        <div class="modal-body">
          <input v-model="toEmail" type="email" class="form-control mb-2" placeholder="To:" />
          <input v-model="subject" type="text" class="form-control mb-2" placeholder="Subject:" />
          <component v-if="QuillEditor" :is="QuillEditor" v-model:content="content" theme="snow" style="height:200px" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="emit('update:showModal', false)">Close</button>
          <button type="button" class="btn btn-primary" @click="sendMail" :disabled="sending">
            {{ sending ? 'Sending...' : 'Send' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style>
.modal-dialog {
  position: fixed;
  bottom: 20px;
  right: 20px;
  margin: 0;
  max-width: 500px;
}
</style>
