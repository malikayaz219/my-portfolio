<template>
  <Head title="Manage Blogs - M. Ayaz" />
  
  <AdminLayout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-10">
      <h1 class="h2 text-white">{{ isEditing ? 'Edit Blog Post' : 'Blog Articles' }}</h1>
      <button 
        v-if="!isEditing" 
        class="btn btn-gradient rounded-pill px-4" 
        @click="startCreate"
      >
        <i class="bi bi-plus-circle me-1"></i> Add Post
      </button>
      <button 
        v-else 
        class="btn btn-outline-light rounded-pill px-4" 
        @click="cancelEdit"
      >
        <i class="bi bi-arrow-left me-1"></i> Back to List
      </button>
    </div>

    <!-- 1. Form Section (Create/Edit View) -->
    <div class="glass-card p-4 p-md-5 mb-5 animate-fade-in" v-if="isEditing || isCreating">
      <h3 class="fw-bold text-white mb-4">{{ editId ? 'Update Article Details' : 'Write New Article' }}</h3>
      
      <form @submit.prevent="submitForm">
        <div class="row g-4">
          <!-- Title -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Article Title</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.title }"
              placeholder="E.g. mastering service layers in laravel"
              v-model="form.title"
              required
            >
            <div v-if="form.errors.title" class="invalid-feedback">{{ form.errors.title }}</div>
          </div>

          <!-- Status Draft/Publish -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Status</label>
            <select 
              class="form-select bg-dark border-secondary border-opacity-20 text-white focus-none"
              v-model="form.status"
              required
            >
              <option value="draft">Draft (Hidden from public)</option>
              <option value="published">Published (Visible on blog section)</option>
            </select>
          </div>

          <!-- Summary -->
          <div class="col-12">
            <label class="form-label text-white small fw-medium">Short Summary</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.summary }"
              placeholder="Enter a brief summary for the dashboard feed..."
              v-model="form.summary"
              required
            >
            <div v-if="form.errors.summary" class="invalid-feedback">{{ form.errors.summary }}</div>
          </div>

          <!-- Tags -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Tags (Comma separated list)</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              placeholder="Architecture, PHP, Laravel"
              @input="handleTagsInput"
              :value="tagsInputString"
              required
            >
            <small class="text-muted d-block mt-1">Tags preview: 
              <span v-for="t in form.tags" :key="t" class="badge bg-secondary bg-opacity-20 me-1">#{{ t }}</span>
            </small>
          </div>

          <!-- Cover Image File -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Cover Image (Optional)</label>
            <input 
              type="file" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white focus-none"
              :class="{ 'is-invalid': form.errors.cover }"
              @input="form.cover = $event.target.files[0]"
              accept="image/*"
            >
            <div v-if="form.errors.cover" class="invalid-feedback">{{ form.errors.cover }}</div>
          </div>

          <!-- Markdown Content -->
          <div class="col-12">
            <label class="form-label text-white small fw-medium">Article Content (Markdown supported)</label>
            <textarea 
              rows="12"
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none font-monospace small"
              :class="{ 'is-invalid': form.errors.content }"
              placeholder="Write your article contents here..."
              v-model="form.content"
              required
            ></textarea>
            <div v-if="form.errors.content" class="invalid-feedback">{{ form.errors.content }}</div>
          </div>

          <!-- Actions -->
          <div class="col-12 d-flex justify-content-end gap-3 mt-4">
            <button type="button" class="btn btn-outline-light rounded-pill px-4" @click="cancelEdit">Cancel</button>
            <button 
              type="submit" 
              class="btn btn-gradient rounded-pill px-5" 
              :disabled="form.processing"
            >
              <span v-if="form.processing" class="spinner-border spinner-border-sm me-1"></span>
              {{ editId ? 'Save Changes' : 'Publish Post' }}
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- 2. Listing Table Section -->
    <div class="glass-card p-4" v-else>
      <div class="table-responsive" v-if="blogs.length > 0">
        <table class="table table-dark table-hover align-middle border-secondary border-opacity-10 mb-0">
          <thead>
            <tr>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Article</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Tags</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Status</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="blog in blogs" :key="blog.id">
              <td class="border-secondary border-opacity-10">
                <span class="text-white fw-bold d-block">{{ blog.title }}</span>
                <small class="text-muted d-block text-truncate" style="max-width: 300px;">{{ blog.summary }}</small>
              </td>
              <td class="border-secondary border-opacity-10">
                <span v-for="t in blog.tags" :key="t" class="badge bg-secondary bg-opacity-20 text-light me-1 small">
                  #{{ t }}
                </span>
              </td>
              <td class="border-secondary border-opacity-10">
                <span class="badge rounded-pill" :class="blog.status === 'published' ? 'bg-success bg-opacity-15 text-success border border-success border-opacity-25' : 'bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25'">
                  {{ blog.status === 'published' ? 'Published' : 'Draft' }}
                </span>
              </td>
              <td class="border-secondary border-opacity-10 text-end">
                <button 
                  class="btn btn-sm btn-outline-primary rounded-circle me-1" 
                  title="Edit Post"
                  @click="startEdit(blog)"
                >
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button 
                  class="btn btn-sm btn-outline-danger rounded-circle" 
                  title="Delete Post"
                  @click="deleteBlog(blog.id)"
                >
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <!-- Empty Listing State -->
      <div v-else class="text-center py-5">
        <i class="bi bi-journal-plus display-1 text-muted opacity-40 mb-3"></i>
        <h5 class="text-white">No articles found.</h5>
        <p class="text-muted">Click the Add Post button at the top to draft your first educational post!</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
  blogs: Array
});

const isEditing = ref(false);
const isCreating = ref(false);
const editId = ref(null);
const tagsInputString = ref('');

const form = useForm({
  title: '',
  summary: '',
  content: '',
  tags: [],
  status: 'draft',
  cover: null
});

const handleTagsInput = (e) => {
  tagsInputString.value = e.target.value;
  form.tags = e.target.value
    .split(',')
    .map(tag => tag.trim())
    .filter(tag => tag.length > 0);
};

const startCreate = () => {
  isCreating.value = true;
  editId.value = null;
  tagsInputString.value = '';
  form.reset();
};

const startEdit = (blog) => {
  isEditing.value = true;
  editId.value = blog.id;
  
  form.title = blog.title;
  form.summary = blog.summary;
  form.content = blog.content;
  form.tags = blog.tags || [];
  form.status = blog.status;
  form.cover = null;
  
  tagsInputString.value = form.tags.join(', ');
};

const cancelEdit = () => {
  isEditing.value = false;
  isCreating.value = false;
  editId.value = null;
  form.reset();
};

const submitForm = () => {
  if (editId.value) {
    // Laravel Inertia multipart PUT via POST spoof
    form.post(`/admin/blogs/${editId.value}`, {
      onSuccess: () => {
        isEditing.value = false;
        editId.value = null;
        form.reset();
      }
    });
  } else {
    form.post('/admin/blogs', {
      onSuccess: () => {
        isCreating.value = false;
        form.reset();
      }
    });
  }
};

const deleteBlog = (id) => {
  if (confirm('Are you absolutely sure you want to delete this blog post? This action is irreversible!')) {
    router.delete(`/admin/blogs/${id}`);
  }
};
</script>

<style scoped>
.focus-none:focus {
  box-shadow: none;
  border-color: #6366f1 !important;
}
</style>
