<template>
  <Head title="Blog - M. Ayaz" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Title -->
      <div class="section-title-wrapper mb-5">
        <span class="bg-outline-text">BLOG</span>
        <h2 class="fg-solid-text">Blog Insights</h2>
      </div>

      <!-- Search Bar -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-6">
          <div class="glass-card p-3">
            <div class="input-group">
              <span class="input-group-text bg-transparent border-secondary border-opacity-20 text-muted"><i class="bi bi-search"></i></span>
              <input 
                type="text" 
                class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none" 
                style="color: var(--heading-color) !important;"
                placeholder="Search blog posts..."
                v-model="searchQuery"
              >
            </div>
          </div>
        </div>
      </div>

      <!-- Blogs Grid -->
      <div class="row g-4 justify-content-center" v-if="filteredPosts.length > 0">
        <div class="col-md-8 col-lg-6" v-for="post in filteredPosts" :key="post.id">
          <div class="glass-card h-100 hover-lift overflow-hidden d-flex flex-column">
            <!-- Article Banner -->
            <div class="position-relative overflow-hidden" style="height: 220px; border-bottom: 1px solid var(--border-color);">
              <img 
                v-if="post.cover_image" 
                :src="post.cover_image" 
                :alt="post.title" 
                class="w-100 h-100" 
                style="object-fit: cover; filter: grayscale(100%) contrast(1.15);"
              />
              <div v-else class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center" style="background: var(--table-header-bg) !important;">
                <i class="bi bi-journal-text display-2 text-secondary text-opacity-20" style="color: var(--heading-color) !important; opacity: 0.15;"></i>
              </div>
              <span class="position-absolute bottom-3 start-3 badge bg-dark text-white border border-secondary border-opacity-35" style="background-color: var(--heading-color) !important; color: var(--bg-color) !important; left: 1rem; bottom: 1rem; z-index: 2;">
                {{ formatDate(post.published_at) }}
              </span>
            </div>

            <!-- Content Body -->
            <div class="p-4 flex-grow-1">
              <div class="d-flex gap-2 mb-2">
                <span v-for="tag in post.tags" :key="tag" class="small fw-bold text-muted text-uppercase me-2">#{{ tag }}</span>
              </div>
              
              <h4 class="fw-bold text-white mb-2" style="color: var(--heading-color) !important;">{{ post.title }}</h4>
              <p class="text-muted small mb-4">{{ post.summary }}</p>
            </div>

            <!-- Read Link -->
            <div class="p-4 border-top border-secondary border-opacity-10 mt-auto" style="background-color: var(--table-header-bg);">
              <Link :href="`/blog/${post.slug}`" class="btn btn-outline-secondary btn-sm w-100 text-center">
                Read Article <i class="bi bi-arrow-right ms-1"></i>
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-5 glass-card">
        <i class="bi bi-journal-x display-1 text-muted opacity-50 mb-3"></i>
        <h4 class="text-white fw-bold" style="color: var(--heading-color) !important;">No Articles Found</h4>
        <p class="text-muted">No posts matched your search terms. Try searching something else.</p>
        <button class="btn btn-gradient px-4 mt-2" @click="searchQuery = ''">Reset Search</button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  posts: Array
});

const searchQuery = ref('');

const filteredPosts = computed(() => {
  return props.posts.filter(p => {
    return p.title.toLowerCase().includes(searchQuery.value.toLowerCase()) || 
           p.summary.toLowerCase().includes(searchQuery.value.toLowerCase());
  });
});

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
};
</script>

<style scoped>
.focus-none:focus {
  box-shadow: none;
  border-color: rgba(99, 102, 241, 0.4) !important;
}
.bottom-3 {
  bottom: 1rem;
}
.start-3 {
  left: 1rem;
}
</style>
