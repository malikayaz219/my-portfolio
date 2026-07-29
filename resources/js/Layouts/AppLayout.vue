<template>
  <div class="public-app position-relative">
    <!-- Floating Glass Header Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top glass-nav py-3" style="z-index: 100;">
      <div class="container">
        <!-- Brand Logo with Preline Gradient Badge -->
        <Link href="/" class="navbar-brand d-flex align-items-center gap-3 text-decoration-none">
          <div class="rounded-circle overflow-hidden p-1 bg-gradient-to-r" style="width: 40px; height: 40px; min-width: 40px; background: var(--gradient-preline);">
            <img src="/images/ayazportfolio.png" alt="M. Ayaz" class="w-100 h-100 rounded-circle" style="object-fit: cover; display: block; background: #ffffff;">
          </div>
          <div>
            <span class="fw-bold fs-5 d-block text-white" style="letter-spacing: -0.5px;">M. Ayaz</span>
            <span class="text-muted small font-mono" style="font-size: 0.7rem;">Full Stack Engineer</span>
          </div>
        </Link>

        <!-- Navbar Toggler for Mobile -->
        <button 
          class="navbar-toggler border-0" 
          type="button" 
          data-bs-toggle="collapse" 
          data-bs-target="#navbarNav" 
          aria-controls="navbarNav" 
          aria-expanded="false" 
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
            <li class="nav-item">
              <Link class="nav-link px-3" :class="{ active: $page.component === 'Home' }" href="/">
                Home
              </Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link px-3" :class="{ active: $page.component === 'About' }" href="/about">
                About
              </Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link px-3" :class="{ active: $page.component === 'Services' }" href="/services">
                Services
              </Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link px-3" :class="{ active: $page.component.startsWith('Projects/') }" href="/portfolio">
                Portfolio
              </Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link px-3" :class="{ active: $page.component.startsWith('Blog/') }" href="/blog">
                Blog
              </Link>
            </li>
          </ul>
          
          <div class="d-flex align-items-center gap-3">
            <Link href="/contact" class="btn btn-preline">
              Hire Me <i class="bi bi-arrow-right-short ms-1"></i>
            </Link>
            <!-- Theme Toggle Button -->
            <button @click="toggleTheme" class="btn btn-link text-muted p-0 border-0 fs-5 d-flex align-items-center hover-blue" title="Toggle Dark/Light Mode">
              <i class="bi" :class="currentTheme === 'dark' ? 'bi-sun-fill text-warning' : 'bi-moon-fill'"></i>
            </button>
            <!-- Admin Login Link -->
            <Link href="/admin/login" class="text-muted fs-6 text-decoration-none hover-blue" title="Admin Portal">
              <i class="bi bi-shield-lock"></i>
            </Link>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content Area -->
    <main style="padding-top: 100px; min-height: calc(100vh - 250px);">
      <!-- Flash Alert Notifications -->
      <div v-if="$page.props.flash && $page.props.flash.success" class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show preline-card text-success d-flex align-items-center" role="alert">
          <i class="bi bi-check-circle-fill me-2 fs-5"></i>
          <div>{{ $page.props.flash.success }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
      
      <div v-if="$page.props.flash && $page.props.flash.error" class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show preline-card text-danger d-flex align-items-center" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
          <div>{{ $page.props.flash.error }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>

      <!-- Dynamic Page Content Slot -->
      <slot></slot>
    </main>

    <!-- Preline UI Footer Section -->
    <footer class="mt-5 py-5 border-top footer-section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle overflow-hidden p-1" style="width: 36px; height: 36px; background: var(--gradient-preline);">
                <img src="/images/ayazportfolio.png" alt="M. Ayaz" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
              </div>
              <span class="fw-bold text-white fs-5">M. Ayaz</span>
            </div>
            <p class="text-muted mb-4 small" style="line-height: 1.7;">
              A full-stack software engineer crafting responsive, high-speed web apps with Laravel, Vue.js, and modern CSS architecture.
            </p>
            <div class="d-flex gap-3 fs-5">
              <a href="https://github.com/malikayaz219" target="_blank" rel="noopener noreferrer" class="text-muted hover-blue"><i class="bi bi-github"></i></a>
              <a href="https://linkedin.com/in/mayaz0764" target="_blank" rel="noopener noreferrer" class="text-muted hover-blue"><i class="bi bi-linkedin"></i></a>
              <a href="mailto:muhammadayaz0764@gmail.com" class="text-muted hover-blue"><i class="bi bi-envelope-fill"></i></a>
            </div>
          </div>

          <div class="col-6 col-lg-3 offset-lg-1">
            <h6 class="fw-bold text-white mb-3 text-uppercase tracking-wider small">Explore</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 small">
              <li><Link class="text-muted text-decoration-none hover-blue" href="/">Home</Link></li>
              <li><Link class="text-muted text-decoration-none hover-blue" href="/about">About Me</Link></li>
              <li><Link class="text-muted text-decoration-none hover-blue" href="/services">Services</Link></li>
              <li><Link class="text-muted text-decoration-none hover-blue" href="/portfolio">Portfolio</Link></li>
              <li><Link class="text-muted text-decoration-none hover-blue" href="/blog">Blog</Link></li>
            </ul>
          </div>

          <div class="col-6 col-lg-4">
            <h6 class="fw-bold text-white mb-3 text-uppercase tracking-wider small">Get In Touch</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 small">
              <li class="text-muted"><i class="bi bi-geo-alt-fill me-2 text-primary"></i> Pakistan (GMT+5)</li>
              <li class="text-muted"><i class="bi bi-envelope-fill me-2 text-primary"></i> muhammadayaz0764@gmail.com</li>
              <li class="text-muted"><i class="bi bi-phone-fill me-2 text-primary"></i> +92 306 1975787</li>
            </ul>
          </div>
        </div>

        <hr class="my-4" style="border-color: var(--border-color) !important;">

        <div class="row align-items-center gy-2 small text-muted">
          <div class="col-md-6 text-center text-md-start">
            &copy; 2026 M. Ayaz. All rights reserved.
          </div>
          <div class="col-md-6 text-center text-md-end">
            Built with Preline UI design system &bull; Laravel &amp; Vue.js
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const currentTheme = ref('dark');

onMounted(() => {
  const activeTheme = localStorage.getItem('portfolio-theme') || 'dark';
  currentTheme.value = activeTheme;
  document.documentElement.setAttribute('data-theme', activeTheme);
});

const toggleTheme = () => {
  const newTheme = currentTheme.value === 'dark' ? 'light' : 'dark';
  currentTheme.value = newTheme;
  localStorage.setItem('portfolio-theme', newTheme);
  document.documentElement.setAttribute('data-theme', newTheme);
};
</script>

<style scoped>
.footer-section {
  background-color: var(--footer-bg);
  border-color: var(--border-color) !important;
}
</style>

