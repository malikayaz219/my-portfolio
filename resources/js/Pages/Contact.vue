<template>
  <Head title="Contact - M. Ayaz" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Header -->
      <div class="mb-5">
        <span class="text-primary fw-bold text-uppercase tracking-wider small">Let's Connect</span>
        <h1 class="display-5 fw-bold text-white mt-1">Get In Touch</h1>
        <p class="text-muted" style="max-width: 600px;">
          Have a new project proposal, job opportunity, or technical inquiry? Send a message below or schedule a call.
        </p>
      </div>

      <div class="row g-5">
        <!-- Contact Details & Call Booking -->
        <div class="col-lg-5">
          <!-- Info Cards -->
          <div class="preline-card p-4 mb-4">
            <h4 class="fw-bold text-white mb-4">Contact Information</h4>
            
            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-envelope-fill fs-5"></i>
              </div>
              <div>
                <small class="text-muted d-block small">Email Address</small>
                <a href="mailto:muhammadayaz0764@gmail.com" class="text-white text-decoration-none hover-blue">muhammadayaz0764@gmail.com</a>
              </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-phone-fill fs-5"></i>
              </div>
              <div>
                <small class="text-muted d-block small">Phone / WhatsApp</small>
                <a href="tel:+923061975787" class="text-white text-decoration-none hover-blue">+92 306 1975787</a>
              </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="rounded-circle bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-geo-alt-fill fs-5"></i>
              </div>
              <div>
                <small class="text-muted d-block small">Location</small>
                <span class="text-white">Pakistan (GMT+5)</span>
              </div>
            </div>

            <hr class="border-secondary border-opacity-20 my-4">

            <!-- Social Shortcuts -->
            <div class="d-flex gap-3">
              <a href="https://github.com/malikayaz219" target="_blank" rel="noopener" class="btn btn-preline-outline btn-sm">
                <i class="bi bi-github me-1"></i> GitHub
              </a>
              <a href="https://linkedin.com/in/mayaz0764" target="_blank" rel="noopener" class="btn btn-preline-outline btn-sm">
                <i class="bi bi-linkedin me-1"></i> LinkedIn
              </a>
            </div>
          </div>

          <!-- Schedule Booking Mock -->
          <div class="preline-card p-4">
            <h5 class="fw-bold text-white mb-2"><i class="bi bi-calendar-event text-primary me-2"></i>Discovery Call</h5>
            <p class="text-muted small mb-4">Schedule a 15-minute Google Meet introduction call.</p>
            
            <div class="d-flex flex-column gap-2">
              <div class="preline-card p-3 cursor-pointer d-flex justify-content-between align-items-center hover-lift" @click="mockBookCall">
                <div class="small">
                  <span class="text-white fw-bold d-block">Introductory Chat</span>
                  <span class="text-muted">15 Mins &bull; Google Meet</span>
                </div>
                <i class="bi bi-chevron-right text-primary"></i>
              </div>
              <div class="preline-card p-3 cursor-pointer d-flex justify-content-between align-items-center hover-lift" @click="mockBookCall">
                <div class="small">
                  <span class="text-white fw-bold d-block">Technical Deep Dive</span>
                  <span class="text-muted">30 Mins &bull; Google Meet</span>
                </div>
                <i class="bi bi-chevron-right text-primary"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form Box -->
        <div class="col-lg-7">
          <div class="preline-card p-4 p-md-5 hover-lift h-100">
            <h4 class="fw-bold text-white mb-4">Send a Message</h4>
            
            <form @submit.prevent="submitForm">
              <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                  <label class="form-label text-white small fw-medium">Your Name</label>
                  <input 
                    type="text" 
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.name }"
                    placeholder="John Doe"
                    v-model="form.name"
                  >
                  <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                  <label class="form-label text-white small fw-medium">Your Email</label>
                  <input 
                    type="email" 
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.email }"
                    placeholder="john@example.com"
                    v-model="form.email"
                  >
                  <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
                </div>

                <!-- Subject -->
                <div class="col-12">
                  <label class="form-label text-white small fw-medium">Subject (Optional)</label>
                  <input 
                    type="text" 
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.subject }"
                    placeholder="Project Proposal / Engineering Position"
                    v-model="form.subject"
                  >
                  <div v-if="form.errors.subject" class="invalid-feedback">{{ form.errors.subject }}</div>
                </div>

                <!-- Message -->
                <div class="col-12">
                  <label class="form-label text-white small fw-medium">Your Message</label>
                  <textarea 
                    rows="5" 
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.message }"
                    placeholder="Tell me about your project specs, details, or timeline..."
                    v-model="form.message"
                  ></textarea>
                  <div v-if="form.errors.message" class="invalid-feedback">{{ form.errors.message }}</div>
                </div>

                <!-- Button -->
                <div class="col-12 mt-4">
                  <button 
                    type="submit" 
                    class="btn btn-preline w-100 py-3 d-flex align-items-center justify-content-center gap-2"
                    :disabled="form.processing"
                  >
                    <span v-if="form.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span v-else><i class="bi bi-send-fill me-1"></i> Send Message</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
  name: '',
  email: '',
  subject: '',
  message: ''
});

const submitForm = () => {
  form.post('/contact', {
    onSuccess: () => {
      form.reset();
    }
  });
};

const mockBookCall = () => {
  alert('Calendar scheduling widget placeholder. Replace with your Calendly or Google Calendar link!');
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
</style>

