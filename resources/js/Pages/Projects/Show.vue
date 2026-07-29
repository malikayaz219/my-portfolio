<template>
  <Head :title="project.title + ' - M. Ayaz'" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Breadcrumb Navigation -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><Link href="/portfolio" class="text-muted text-decoration-none hover-blue">Portfolio</Link></li>
          <li class="breadcrumb-item active text-white" aria-current="page">{{ project.title }}</li>
        </ol>
      </nav>

      <div class="row g-5">
        <!-- Main Case Study Content -->
        <div class="col-lg-8">
          <div class="preline-card p-4 p-md-5 mb-4">
            <!-- Project Hero Banner Image -->
            <div class="rounded-2xl overflow-hidden mb-5" style="height: 320px; border: 1px solid var(--border-color); border-radius: 1rem;">
              <img 
                v-if="project.image_path" 
                :src="project.image_path" 
                :alt="project.title" 
                class="w-100 h-100" 
                style="object-fit: cover;"
              />
              <div v-else class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: var(--table-header-bg);">
                <div class="text-center">
                  <i class="bi bi-laptop display-1 text-muted opacity-25 mb-2 d-block"></i>
                  <h3 class="fw-bold text-white mb-0">{{ project.title }}</h3>
                </div>
              </div>
            </div>

            <!-- Parsed Case Study Body -->
            <div class="case-study-content text-muted lh-lg" v-html="parsedContent"></div>
          </div>
        </div>

        <!-- Sidebar Specifications -->
        <div class="col-lg-4">
          <div class="preline-card p-4 position-sticky" style="top: 100px;">
            <h4 class="fw-bold text-white mb-4">Project Overview</h4>
            
            <div class="mb-4">
              <label class="text-primary small text-uppercase tracking-wider fw-bold d-block mb-2">Technologies Used</label>
              <div class="d-flex flex-wrap gap-2">
                <span v-for="tag in project.tags" :key="tag" class="preline-tag">
                  {{ tag }}
                </span>
              </div>
            </div>

            <div class="mb-4">
              <label class="text-primary small text-uppercase tracking-wider fw-bold d-block mb-2">Project Links</label>
              <div class="d-flex flex-column gap-2">
                <a v-if="project.github_link" :href="project.github_link" target="_blank" rel="noopener" class="btn btn-preline-outline w-100 text-start d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-github me-2"></i> GitHub Repository</span>
                  <i class="bi bi-arrow-up-right-short fs-5"></i>
                </a>
                <a v-if="project.demo_link && project.demo_link !== '#'" :href="project.demo_link" target="_blank" rel="noopener" class="btn btn-preline w-100 text-start d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-box-arrow-up-right me-2"></i> Live Demo</span>
                  <i class="bi bi-arrow-up-right-short fs-5"></i>
                </a>
              </div>
            </div>

            <hr class="border-secondary border-opacity-25 my-4">

            <div>
              <Link href="/portfolio" class="btn btn-preline-outline w-100">
                <i class="bi bi-arrow-left me-2"></i> Back to Portfolio
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  project: Object
});

const parsedContent = computed(() => {
  if (!props.project || !props.project.content) return '';
  let txt = props.project.content;

  txt = txt
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;");

  txt = txt.replace(/^### (.*$)/gim, '<h5 class="fw-bold text-white mt-4 mb-3">$1</h5>');
  txt = txt.replace(/^## (.*$)/gim, '<h4 class="fw-bold text-white mt-4 mb-3">$1</h4>');
  txt = txt.replace(/^# (.*$)/gim, '<h3 class="fw-bold text-white mt-4 mb-3">$1</h3>');

  txt = txt.replace(/\*\*(.*?)\*\*/g, '<strong class="text-white">$1</strong>');
  txt = txt.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" class="text-primary fw-bold text-decoration-none">$1</a>');
  txt = txt.replace(/^\- (.*$)/gim, '<li class="mb-2">$1</li>');
  txt = txt.replace(/(<li>.*<\/li>)/g, '<ul class="ps-3">$1</ul>');
  txt = txt.replace(/\n/g, '<br>');

  return txt;
});
</script>

<style>
.case-study-content {
  font-size: 1.05rem;
}
.case-study-content h3, .case-study-content h4, .case-study-content h5 {
  letter-spacing: -0.3px;
}
.case-study-content ul {
  margin-bottom: 1.5rem;
}
</style>

