<template>
  <div class="position-fixed top-0 bottom-0 end-0 start-0 z-0 bg-pattern"></div>
  <div class="auth-pattern-shapes d-none d-lg-block"></div>
  <div class="auth-pattern-outline d-none d-lg-block"></div>
  <div class="auth-pattern-shape extra d-none d-lg-block"></div>
  <div class="auth-pattern-extra d-none d-lg-block"></div>

  <header class="px-3 px-md-8 py-5 position-absolute top-0 d-flex justify-content-between align-items-center w-100 z-1">
    <a href="/" class="d-flex align-items-end logo-main">
      <img height="35" class="logo-dark" alt="Dark Logo" src="/assets/images/logo-md.png" />
      <h3 class="text-body-emphasis fw-bolder mb-0 ms-1">WebMail</h3>
    </a>
    <ul class="list-inline mb-0">
      <li class="list-inline-item pe-4 border-end">
        <a href="#!" class="link-body-emphasis">Support</a>
      </li>
    </ul>
  </header>

  <div class="container">
    <div class="row justify-content-center align-items-center min-vh-100 pt-20 pb-10">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card mx-xxl-8 shadow-none">
          <div class="card-body p-8">
            <h3 class="text-center mb-4">Sign in</h3>
            <p class="text-center mb-4">Use your email and password</p>

            <div v-if="serverError" class="alert alert-danger text-center">
              {{ serverError }}
            </div>

            <form @submit.prevent="submit">
              <!-- Email -->
              <div class="mb-4">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input v-model="form.email" type="email" class="form-control" :class="{ 'is-invalid': errors.email }"
                  id="email" placeholder="Enter your email" required />
                <div v-if="errors.email" class="invalid-feedback">
                  {{ errors.email }}
                </div>
              </div>

              <!-- Password -->
              <div class="mb-4">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input v-model="form.password" :type="showPassword ? 'text' : 'password'" class="form-control"
                    :class="{ 'is-invalid': errors.email }" id="password" placeholder="Enter your password" required />
                  <button type="button" @click="togglePassword"
                    class="btn btn-link position-absolute end-0 top-0 text-muted">
                    <i :class="showPassword ? 'ri-eye-line' : 'ri-eye-off-line'"></i>
                  </button>
                  <div v-if="errors.password" class="invalid-feedback d-block mt-1">
                    {{ errors.password }}
                  </div>
                </div>
              </div>

              <!-- Remember -->
              <div class="mb-4 form-check">
                <input type="checkbox" v-model="remember" class="form-check-input" id="rememberMe" />
                <label class="form-check-label" for="rememberMe">Remember me</label>
              </div>

              <!-- Submit -->
              <button type="submit" class="btn btn-primary w-100" :disabled="loading"> <span v-if="loading"
                  class="spinner-border spinner-border-sm me-2" role="status"></span>
                Sign In</button>
            </form>
          </div>
        </div>

        <p class="text-center mt-3 fs-13">© 2025 Webmail Client. Crafted with ❤️ by dev.Sana Mousa</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { usePage } from '@inertiajs/inertia-vue3'

const form = reactive({ email: '', password: '' })
const remember = ref(false)
const showPassword = ref(false)
const serverError = ref('')
const loading = ref(false)

const togglePassword = () => {
  showPassword.value = !showPassword.value
}

const page = usePage()
const errors = reactive({ email: '', password: '' })

const submit = () => {
  serverError.value = ''
  errors.email = ''
  errors.password = ''

  loading.value = true
  Inertia.post(route('mail.login.post'), { ...form, remember: remember.value }, {

    onSuccess: (page) => {
      loading.value = false

    },
    onError: (errs) => {
      loading.value = false
      console.log('Validation Errors:', errs.errors) // Debugging line
      if (errs.errors) errors.email = errs.errors[0]
      if (errs.password) errors.password = errs.password
      if (!errs.email && !errs.password && errs.message) serverError.value = errs.message
    }
  })
}
</script>
