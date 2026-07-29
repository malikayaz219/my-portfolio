<template>
  <Head title="Home - M. Ayaz" />
  
  <AppLayout>
    <!-- Hero Section -->
    <section class="position-relative py-5 overflow-hidden">
      <!-- Background subtle dot pattern -->
      <div class="hero-dot-pattern"></div>
      
      <div class="container py-5">
        <div class="row align-items-center gy-5">
          <!-- Text Details -->
          <div class="col-lg-7 text-center text-lg-start pe-lg-5 hero-text-col">
            <div class="section-title-wrapper mb-4">
              <span class="bg-outline-text" style="margin-bottom: -1.5rem; opacity: 0.08;">PORTFOLIO</span>
              <h1 class="display-3 fw-extrabold lh-tight fg-solid-text mb-1" style="font-size: clamp(2.5rem, 6vw, 4.5rem); letter-spacing: -2px; line-height: 0.95;">
                MUHAMMAD AYAZ
              </h1>
              <div class="text-gradient fw-bold text-uppercase mt-2" style="font-size: clamp(1.1rem, 2.5vw, 1.5rem); letter-spacing: 1px; background: linear-gradient(135deg, var(--heading-color) 40%, var(--muted-color) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Full Stack Web Developer
              </div>
            </div>
            
            <span class="badge bg-secondary bg-opacity-10 text-muted px-3 py-2 mb-4 fw-semibold text-uppercase tracking-wider small border border-secondary border-opacity-20">
              Available for Freelance &amp; Full-time Roles
            </span>
            
            <p class="lead text-muted mb-4 pe-lg-5" style="font-size: 1.15rem; line-height: 1.8;">
              Hi, I'm <strong style="color: var(--heading-color);">M. Ayaz</strong>. I'm a professional Full Stack Developer specializing in Laravel, Vue.js, and modern styling libraries. I design clean service-driven backends and interface responsive, premium front-ends.
            </p>
            <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mt-4">
              <Link href="/contact" class="btn btn-gradient btn-lg px-4">
                Let's Work Together <i class="bi bi-arrow-right-short ms-1"></i>
              </Link>
              <Link href="/portfolio" class="btn btn-outline-primary btn-lg px-4">
                View My Projects <i class="bi bi-arrow-up-right ms-2"></i>
              </Link>
            </div>
          </div>
          
          <!-- Preline Portrait Card -->
          <div class="col-lg-5 d-flex justify-content-center">
            <div class="preline-card p-3 position-relative" style="max-width: 380px;">
              <div class="rounded-2xl overflow-hidden mb-3" style="height: 380px; border-radius: 1rem;">
                <img 
                  src="/images/ayazportfolio.png" 
                  alt="Muhammad Ayaz" 
                  class="w-100 h-100" 
                  style="object-fit: cover;"
                />
              </div>
              <div class="d-flex align-items-center justify-content-between px-2 py-1">
                <div>
                  <h6 class="fw-bold text-white mb-0">M. Ayaz</h6>
                  <small class="text-muted">Full Stack Web Developer</small>
                </div>
                <span class="preline-tag">Laravel / Vue</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Core Skills / Tech Stack Section -->
    <section class="py-5 my-4 position-relative">
      <div class="container">
        <div class="text-center mb-5" style="max-width: 600px; margin: 0 auto;">
          <span class="text-primary fw-bold text-uppercase tracking-wider small">Technical Superpowers</span>
          <h2 class="display-6 fw-bold text-white mt-1">Built with Modern Tools</h2>
          <p class="text-muted">Specializing in end-to-end web engineering, clean architectural patterns, and performance tuning.</p>
        </div>
        
        <div class="row g-4 justify-content-center">
          <div class="col-6 col-md-4 col-lg-2" v-for="skill in skills" :key="skill.name">
            <div class="preline-card p-4 text-center hover-lift h-100 d-flex flex-column align-items-center justify-content-center">
              <div class="fs-1 mb-2 text-primary"><i :class="skill.icon"></i></div>
              <h6 class="fw-bold mb-1 text-white small">{{ skill.name }}</h6>
              <span class="preline-tag" style="font-size: 0.7rem;">{{ skill.level }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Projects Section -->
    <section class="py-5 my-4 position-relative">
      <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
          <div>
            <span class="text-primary fw-bold text-uppercase tracking-wider small">Selected Works</span>
            <h2 class="display-6 fw-bold text-white mt-1">Featured Projects</h2>
          </div>
          <div>
            <Link href="/portfolio" class="btn btn-preline-outline">
              View All Projects <i class="bi bi-arrow-right ms-1"></i>
            </Link>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-lg-6" v-for="project in featuredProjects" :key="project.id">
            <div class="preline-card h-100 hover-lift overflow-hidden d-flex flex-column">
              <!-- Project Banner Image -->
              <div class="position-relative overflow-hidden" style="height: 200px; border-bottom: 1px solid var(--border-color);">
                <img 
                  v-if="project.image_path" 
                  :src="project.image_path" 
                  :alt="project.title" 
                  class="w-100 h-100" 
                  style="object-fit: cover; filter: grayscale(100%) contrast(1.15);"
                />
                <div v-else class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center" style="background: var(--table-header-bg) !important;">
                  <i class="bi bi-laptop display-3 text-secondary text-opacity-20" style="color: var(--heading-color) !important; opacity: 0.15;"></i>
                </div>
                <span v-if="project.is_featured" class="position-absolute badge bg-dark text-white border border-secondary border-opacity-35" style="background-color: var(--heading-color) !important; color: var(--bg-color) !important; right: 1rem; top: 1rem; z-index: 2;">Featured</span>
              </div>

              <!-- Card Top Body -->
              <div class="p-4 flex-grow-1">
                <h4 class="fw-bold text-white mb-2">{{ project.title }}</h4>
                <p class="text-muted small mb-4">{{ project.description }}</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                  <span v-for="tag in project.tags" :key="tag" class="badge bg-secondary bg-opacity-10 text-muted px-2 py-1 small border border-secondary border-opacity-20">
                    {{ tag }}
                  </span>
                </div>
              </div>
              
              <!-- Card Actions -->
              <div class="p-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center mt-auto" style="background-color: var(--table-header-bg);">
                <Link :href="`/portfolio/${project.slug}`" class="fw-bold text-decoration-none text-uppercase small d-flex align-items-center gap-1" style="color: var(--heading-color) !important; letter-spacing: 0.5px;">
                  View Case Study <i class="bi bi-arrow-right ms-1"></i>
                </Link>
                <div class="d-flex gap-2">
                  <a v-if="project.github_link" :href="project.github_link" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="View Github Repository">
                    <i class="bi bi-github"></i>
                  </a>
                  <a v-if="project.demo_link && project.demo_link !== '#'" :href="project.demo_link" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="Live Preview">
                    <i class="bi bi-box-arrow-up-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Call-to-action Section -->
    <section class="py-5 position-relative">
      <div class="container">
        <div class="glass-card p-5 text-center position-relative overflow-hidden">
          <div class="section-title-wrapper text-center d-flex flex-column align-items-center mb-4">
            <span class="bg-outline-text">COLLABORATE</span>
            <h2 class="fg-solid-text">Let's Design Something Amazing</h2>
          </div>
          <p class="lead text-muted mx-auto mb-4" style="max-width: 600px;">
            Are you looking for a dedicated full-stack developer who values code quality, performance, and modern design? Let's discuss your next project.
          </p>
          <Link href="/contact" class="btn btn-gradient btn-lg px-5">
            Get Started Now
          </Link>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
  featuredProjects: Array
});

const skills = [
  { name: 'PHP / Laravel', level: 'Expert', icon: 'bi-filetype-php', iconColor: 'text-primary' },
  { name: 'Vue.js / Inertia', level: 'Advanced', icon: 'bi-hexagon-fill', iconColor: 'text-success' },
  { name: 'SQL Databases', level: 'Advanced', icon: 'bi-database-fill', iconColor: 'text-info' },
  { name: 'Bootstrap 5', level: 'Expert', icon: 'bi-bootstrap-fill', iconColor: 'text-secondary' },
  { name: 'HTML5 & CSS3', level: 'Expert', icon: 'bi-filetype-html', iconColor: 'text-warning' },
  { name: 'Git / CI-CD', level: 'Advanced', icon: 'bi-git', iconColor: 'text-danger' }
];
</script>

<style scoped>
.hero-dot-pattern {
  background-image: radial-gradient(var(--border-color) 1px, transparent 1px);
  background-size: 24px 24px;
  opacity: 0.5;
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  pointer-events: none;
  z-index: 0;
}

.hero-text-col {
  position: relative;
  z-index: 1;
}

@media (min-width: 992px) {
  .hero-text-col {
    border-right: 1px solid var(--border-color);
  }
}

.outer-dashed-circle {
  position: absolute;
  width: 300px;
  height: 300px;
  border: 1px dashed var(--border-color);
  border-radius: 50%;
  pointer-events: none;
  z-index: 1;
  animation: rotate-slow 25s linear infinite;
}

@keyframes rotate-slow {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

@media (min-width: 992px) {
  .outer-dashed-circle {
    width: 390px;
    height: 390px;
  }
}

.profile-avatar-container {
  width: 280px;
  height: 280px;
  max-width: 100%;
  border: 2px solid var(--border-color);
  border-radius: 50%;
  overflow: hidden;
  transition: transform 0.3s ease, border-color 0.3s ease;
}
.profile-avatar-container:hover {
  transform: scale(1.03);
  border-color: var(--heading-color);
}
@media (min-width: 992px) {
  .profile-avatar-container {
    width: 360px;
    height: 360px;
  }
}
</style>
