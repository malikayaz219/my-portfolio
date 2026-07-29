<template>
  <Head title="Portfolio Projects - M. Ayaz" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Header -->
      <div class="mb-5">
        <span class="text-primary fw-bold text-uppercase tracking-wider small">Selected Works</span>
        <h1 class="display-5 fw-bold text-white mt-1">Portfolio Showcase</h1>
        <p class="text-muted" style="max-width: 600px;">Explore a collection of web applications, custom platforms, and backend REST APIs engineered by M. Ayaz.</p>
      </div>

      <!-- Filters & Search Bar -->
      <div class="preline-card p-4 mb-5">
        <div class="row g-3 align-items-center">
          <div class="col-md-5">
            <div class="input-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input 
                type="text" 
                class="form-control border-start-0" 
                placeholder="Search projects..."
                v-model="searchQuery"
              >
            </div>
          </div>
          
          <div class="col-md-7">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
              <button 
                class="btn btn-sm" 
                :class="selectedTag === null ? 'btn-preline' : 'btn-preline-outline'"
                @click="selectedTag = null"
              >
                All
              </button>
              <button 
                v-for="tag in allTags" 
                :key="tag" 
                class="btn btn-sm" 
                :class="selectedTag === tag ? 'btn-preline' : 'btn-preline-outline'"
                @click="selectedTag = tag"
              >
                {{ tag }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Projects Grid -->
      <div class="row g-4" v-if="filteredProjects.length > 0">
        <div class="col-md-6 col-lg-4" v-for="project in filteredProjects" :key="project.id">
          <div class="preline-card h-100 hover-lift overflow-hidden d-flex flex-column">
            <!-- Project Image -->
            <div class="position-relative overflow-hidden" style="height: 190px; border-bottom: 1px solid var(--border-color);">
              <img 
                v-if="project.image_path" 
                :src="project.image_path" 
                :alt="project.title" 
                class="w-100 h-100" 
                style="object-fit: cover;"
              />
              <div v-else class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: var(--table-header-bg);">
                <i class="bi bi-laptop display-3 text-muted opacity-25"></i>
              </div>
              <span v-if="project.is_featured" class="position-absolute badge bg-primary text-white" style="right: 1rem; top: 1rem; border-radius: 9999px; padding: 0.35rem 0.75rem;">Featured</span>
            </div>

            <!-- Content -->
            <div class="p-4 flex-grow-1">
              <h5 class="fw-bold text-white mb-2">{{ project.title }}</h5>
              <p class="text-muted small mb-3" style="line-height: 1.6;">{{ project.description }}</p>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span v-for="tag in project.tags" :key="tag" class="preline-tag">
                  {{ tag }}
                </span>
              </div>
            </div>

            <!-- Footer Action Links -->
            <div class="p-4 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center mt-auto" style="background-color: var(--table-header-bg);">
              <Link :href="`/portfolio/${project.slug}`" class="fw-bold text-decoration-none text-primary small d-flex align-items-center gap-1">
                Details <i class="bi bi-arrow-right ms-1"></i>
              </Link>
              
              <div class="d-flex gap-3 fs-5">
                <a v-if="project.github_link" :href="project.github_link" target="_blank" rel="noopener" class="text-muted hover-blue" title="GitHub">
                  <i class="bi bi-github"></i>
                </a>
                <a v-if="project.demo_link && project.demo_link !== '#'" :href="project.demo_link" target="_blank" rel="noopener" class="text-muted hover-blue" title="Live Preview">
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-5 preline-card">
        <i class="bi bi-folder-x display-1 text-muted opacity-50 mb-3"></i>
        <h4 class="text-white fw-bold">No Projects Found</h4>
        <p class="text-muted">Try modifying your search or tag filters.</p>
        <button class="btn btn-preline px-4 mt-2" @click="resetFilters">Reset Filters</button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  projects: Array
});

const searchQuery = ref('');
const selectedTag = ref(null);

const allTags = computed(() => {
  const tagsSet = new Set();
  props.projects.forEach(p => {
    if (p.tags && Array.isArray(p.tags)) {
      p.tags.forEach(t => tagsSet.add(t));
    }
  });
  return Array.from(tagsSet);
});

const filteredProjects = computed(() => {
  return props.projects.filter(p => {
    const matchesSearch = p.title.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesTag = selectedTag.value === null || (p.tags && p.tags.includes(selectedTag.value));
    return matchesSearch && matchesTag;
  });
});

const resetFilters = () => {
  searchQuery.value = '';
  selectedTag.value = null;
};
</script>

