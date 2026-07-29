<template>
  <Head title="Admin Login - M. Ayaz" />
  
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="glass-card p-4 p-md-5 text-center position-relative overflow-hidden" style="width: 450px;">
      <!-- Glow background -->
      <div class="position-absolute top-0 start-50 translate-middle-x rounded-full" style="width: 250px; height: 150px; background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%); filter: blur(30px); z-index: -1;"></div>

      <h2 class="fw-bold text-white mb-2">Admin Portal</h2>
      <p class="text-muted small mb-4">Log in to manage your portfolio site resources.</p>

      <form @submit.prevent="submit">
        <!-- Email -->
        <div class="mb-3 text-start">
          <label class="form-label text-white small fw-medium">Email Address</label>
          <input 
            type="email" 
            class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
            :class="{ 'is-invalid': form.errors.email }"
            placeholder="admin@example.com"
            v-model="form.email"
            required
          >
          <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
        </div>

        <!-- Password -->
        <div class="mb-4 text-start">
          <label class="form-label text-white small fw-medium">Password</label>
          <input 
            type="password" 
            class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
            :class="{ 'is-invalid': form.errors.password }"
            placeholder="••••••••"
            v-model="form.password"
            required
          >
          <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
        </div>

        <button 
          type="submit" 
          class="btn btn-gradient w-100 py-3 rounded-pill fw-semibold"
          :disabled="form.processing"
        >
          <span v-if="form.processing" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
          Log In
        </button>
      </form>

      <div class="mt-4">
        <Link href="/" class="text-muted small text-decoration-none hover-white">
          <i class="bi bi-arrow-left me-1"></i> Back to public site
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: ''
});

const submit = () => {
  form.post('/admin/login', {
    onFinish: () => form.reset('password')
  });
};
</script>

<style scoped>
.focus-none:focus {
  box-shadow: none;
  border-color: #6366f1 !important;
}
</style>
