<template>
  <Head :title="post.title + ' - M. Ayaz'" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Breadcrumb Navigation -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><Link href="/blog" class="text-muted text-decoration-none hover-white">Blog</Link></li>
          <li class="breadcrumb-item active text-white" aria-current="page" style="color: var(--heading-color) !important;">{{ post.title }}</li>
        </ol>
      </nav>

      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="glass-card p-4 p-md-5">
            <!-- Article Header -->
            <div class="mb-4 text-center">
              <div class="d-flex gap-2 justify-content-center mb-2">
                <span v-for="tag in post.tags" :key="tag" class="small fw-bold text-muted text-uppercase me-2">#{{ tag }}</span>
              </div>
              <h1 class="display-5 fw-extrabold text-white mb-3" style="color: var(--heading-color) !important;">{{ post.title }}</h1>
              
              <div class="d-flex align-items-center justify-content-center gap-3 text-muted small">
                <span>By <strong style="color: var(--heading-color) !important;">M. Ayaz</strong></span>
                <span>•</span>
                <span>Published on {{ formatDate(post.published_at) }}</span>
              </div>
            </div>

            <!-- Cover/Banner -->
            <div class="rounded-3 overflow-hidden mb-5" style="height: 320px; border: 1px solid var(--border-color);">
              <img 
                v-if="post.cover_image" 
                :src="post.cover_image" 
                :alt="post.title" 
                class="w-100 h-100" 
                style="object-fit: cover; filter: grayscale(100%) contrast(1.15);"
              />
              <div v-else class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center" style="background: var(--table-header-bg) !important;">
                <i class="bi bi-file-earmark-code display-1 text-secondary text-opacity-20" style="color: var(--heading-color) !important; opacity: 0.15;"></i>
              </div>
            </div>

            <!-- Content Area -->
            <article class="article-body text-muted lh-lg" v-html="parsedContent"></article>

            <hr class="border-secondary border-opacity-25 my-5">

            <!-- Footer Navigation -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
              <Link href="/blog" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-2"></i> Back to Blog Articles
              </Link>
              <div class="d-flex gap-2 align-items-center text-muted">
                <span>Share:</span>
                <a :href="`https://twitter.com/intent/tweet?text=${encodeURIComponent(post.title)}&url=${encodeURIComponent(currentUrl())}`" target="_blank" class="btn btn-sm btn-outline-secondary" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-twitter-x"></i></a>
                <a :href="`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl())}`" target="_blank" class="btn btn-sm btn-outline-secondary" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-linkedin"></i></a>
              </div>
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
  post: Object
});

const parsedContent = computed(() => {
  if (!props.post || !props.post.content) return '';
  let txt = props.post.content;

  // Escape basic html
  txt = txt
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;");

  // Headers
  txt = txt.replace(/^### (.*$)/gim, '<h5 class="fw-bold mt-4 mb-3" style="color: var(--heading-color) !important;">$1</h5>');
  txt = txt.replace(/^## (.*$)/gim, '<h4 class="fw-bold mt-4 mb-3" style="color: var(--heading-color) !important;">$1</h4>');
  txt = txt.replace(/^# (.*$)/gim, '<h3 class="fw-bold mt-4 mb-3" style="color: var(--heading-color) !important;">$1</h3>');

  // Bold Text
  txt = txt.replace(/\*\*(.*?)\*\*/g, '<strong style="color: var(--heading-color) !important;">$1</strong>');

  // Inline Code Blocks
  txt = txt.replace(/`(.*?)`/g, '<code class="px-2 py-0.5 border border-secondary border-opacity-20 font-monospace" style="background: var(--table-header-bg); color: var(--heading-color) !important; border-radius: 4px;">$1</code>');

  // Multi-line code block simulation
  txt = txt.replace(/```php\n([\s\S]*?)```/g, '<pre class="p-3 border border-secondary border-opacity-20 font-monospace overflow-x-auto my-4" style="background: var(--table-header-bg); color: var(--heading-color) !important; border-radius: 4px;">$1</pre>');
  txt = txt.replace(/```\n([\s\S]*?)```/g, '<pre class="p-3 border border-secondary border-opacity-20 font-monospace overflow-x-auto my-4" style="background: var(--table-header-bg); color: var(--heading-color) !important; border-radius: 4px;">$1</pre>');

  // Unordered lists
  txt = txt.replace(/^\- (.*$)/gim, '<li class="mb-2">$1</li>');
  txt = txt.replace(/(<li>.*<\/li>)/g, '<ul class="ps-3">$1</ul>');

  // Numbered list items
  txt = txt.replace(/^\d+\.\s(.*$)/gim, '<li class="mb-2">$1</li>');
  txt = txt.replace(/(<li>.*<\/li>)/g, '<ol class="ps-3">$1</ol>');

  // Linebreaks
  txt = txt.replace(/\n/g, '<br>');

  return txt;
});

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
};

const currentUrl = () => {
  return typeof window !== 'undefined' ? window.location.href : '';
};
</script>

<style>
.article-body {
  font-size: 1.08rem;
  letter-spacing: -0.1px;
}
.article-body pre {
  font-size: 0.9rem;
  line-height: 1.5;
}
</style>
