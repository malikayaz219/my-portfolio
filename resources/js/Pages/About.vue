<template>
  <Head title="About Me - M. Ayaz" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Title Section -->
      <div class="mb-5">
        <span class="text-primary fw-bold text-uppercase tracking-wider small">Biography &amp; Background</span>
        <h1 class="display-5 fw-bold text-white mt-1">Who is M. Ayaz?</h1>
      </div>

      <!-- Biography Section -->
      <div class="row gy-5 align-items-center mb-5">
        <div class="col-lg-6">
          <div class="preline-card p-4 p-md-5 hover-lift">
            <h3 class="fw-bold text-white mb-3">
              Full Stack <span class="text-gradient-preline">Software Developer</span>
            </h3>
            <p class="text-muted">
              I am a dedicated Full Stack Engineer with a passion for building scalable, high-performance web solutions. Specialized in the PHP/Laravel ecosystem, Vue 3, and modern CSS architecture.
            </p>
            <p class="text-muted">
              My engineering philosophy focuses on writing clean, modular code, adhering to SOLID principles, and crafting intuitive user interfaces using Tailwind CSS and Bootstrap.
            </p>
            <p class="text-muted mb-4">
              I enjoy solving complex architectural challenges and delivering high-value products that elevate user experience.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <Link href="/contact" class="btn btn-preline">Get In Touch</Link>
              <a href="/cv" target="_blank" class="btn btn-preline-outline">
                <i class="bi bi-file-earmark-person me-2"></i> View CV Online
              </a>
            </div>




          </div>
        </div>

        <div class="col-lg-6">
          <div class="row g-4">
            <div class="col-md-6" v-for="philosophy in philosophies" :key="philosophy.title">
              <div class="preline-card p-4 hover-lift h-100">
                <div class="fs-2 mb-3 text-primary"><i :class="philosophy.icon"></i></div>
                <h5 class="fw-bold text-white mb-2">{{ philosophy.title }}</h5>
                <p class="text-muted small mb-0">{{ philosophy.description }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Timeline Section -->
      <div class="py-5 my-4 position-relative">
        <div class="mb-5 text-center" style="max-width: 600px; margin: 0 auto;">
          <span class="text-primary fw-bold text-uppercase tracking-wider small">Career Journey</span>
          <h2 class="display-6 fw-bold text-white mt-1">Experience &amp; Education</h2>
        </div>

        <div class="position-relative">
          <div class="row gy-4">
            <div 
              v-for="item in experiences" 
              :key="item.id" 
              class="col-12 col-md-6"
            >
              <div class="preline-card p-4 hover-lift h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="preline-tag font-mono">
                      {{ formatDate(item.start_date) }} &mdash; {{ item.is_current ? 'Present' : formatDate(item.end_date) }}
                    </span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 px-3 py-1 rounded-pill small">
                      <i :class="item.type === 'work' ? 'bi-briefcase-fill me-1' : 'bi-mortarboard-fill me-1'"></i>
                      {{ item.type === 'work' ? 'Experience' : 'Education' }}
                    </span>
                  </div>

                  <h4 class="fw-bold text-white mb-1">{{ item.role_title }}</h4>
                  <h6 class="fw-semibold text-primary mb-3">{{ item.organization }} <span v-if="item.location" class="text-muted small">({{ item.location }})</span></h6>
                  <p class="text-muted small mb-0" style="line-height: 1.6;">{{ item.description }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
  experiences: Array
});

const philosophies = [
  {
    title: 'Clean Code Standards',
    description: 'Adhering to DRY principles, service-repository patterns, and modular structures.',
    icon: 'bi-box-seam'
  },
  {
    title: 'User Experience First',
    description: 'Creating accessible, responsive, and aesthetically stunning interfaces.',
    icon: 'bi-palette'
  },
  {
    title: 'Performance & Speed',
    description: 'Optimizing database queries, caching strategies, and asset compression.',
    icon: 'bi-lightning-charge'
  },
  {
    title: 'Continuous Learning',
    description: 'Keeping up with modern frameworks, security standards, and web trends.',
    icon: 'bi-journal-code'
  }
];

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
};
</script>


