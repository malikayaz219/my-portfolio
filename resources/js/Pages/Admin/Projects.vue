<template>
  <Head title="Manage Projects - M. Ayaz" />
  
  <AdminLayout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-10">
      <h1 class="h2 text-white">{{ isEditing ? 'Edit Project' : 'Portfolio Projects' }}</h1>
      <button 
        v-if="!isEditing" 
        class="btn btn-gradient rounded-pill px-4" 
        @click="startCreate"
      >
        <i class="bi bi-plus-circle me-1"></i> Add Project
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
      <h3 class="fw-bold text-white mb-4">{{ editId ? 'Update Project Specs' : 'Publish New Project' }}</h3>
      
      <form @submit.prevent="submitForm">
        <div class="row g-4">
          <!-- Title -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Project Title</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.title }"
              placeholder="E.g. Custom E-Commerce Engine"
              v-model="form.title"
              required
            >
            <div v-if="form.errors.title" class="invalid-feedback">{{ form.errors.title }}</div>
          </div>

          <!-- Featured Switch -->
          <div class="col-md-6 d-flex align-items-end pb-2">
            <div class="form-check form-switch">
              <input 
                class="form-check-input bg-transparent border-secondary border-opacity-30 cursor-pointer" 
                type="checkbox" 
                role="switch" 
                id="isFeaturedSwitch"
                v-model="form.is_featured"
              >
              <label class="form-check-label text-white-50 cursor-pointer" for="isFeaturedSwitch">
                Feature on Public Homepage
              </label>
            </div>
          </div>

          <!-- Description (Short) -->
          <div class="col-12">
            <label class="form-label text-white small fw-medium">Short Description (Summary)</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.description }"
              placeholder="Short paragraph summarizing the application goals..."
              v-model="form.description"
              required
            >
            <div v-if="form.errors.description" class="invalid-feedback">{{ form.errors.description }}</div>
          </div>

          <!-- Tech Tags -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Tech Tags (Comma separated list)</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              placeholder="Laravel, Vue 3, Bootstrap 5, WebSockets"
              @input="handleTagsInput"
              :value="tagsInputString"
              required
            >
            <small class="text-muted d-block mt-1">Tags preview: 
              <span v-for="t in form.tags" :key="t" class="badge bg-secondary bg-opacity-20 me-1">{{ t }}</span>
            </small>
          </div>

          <!-- Project Thumbnail Image -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Project Image File (Optional)</label>
            <input 
              type="file" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white focus-none"
              :class="{ 'is-invalid': form.errors.image }"
              @input="form.image = $event.target.files[0]"
              accept="image/*"
            >
            <div v-if="form.errors.image" class="invalid-feedback">{{ form.errors.image }}</div>
          </div>

          <!-- Links -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">GitHub Code Link</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              placeholder="https://github.com/..."
              v-model="form.github_link"
            >
          </div>

          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Live Demo Link</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              placeholder="https://myproject.com"
              v-model="form.demo_link"
            >
          </div>

          <!-- Markdown Content Case Study -->
          <div class="col-12">
            <label class="form-label text-white small fw-medium">Project Markdown Case Study</label>
            <textarea 
              rows="8"
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none font-monospace small"
              :class="{ 'is-invalid': form.errors.content }"
              placeholder="## Project Overview\nWrite details using markdown headers, bold, and list formatting..."
              v-model="form.content"
              required
            ></textarea>
            <div v-if="form.errors.content" class="invalid-feedback">{{ form.errors.content }}</div>
          </div>

          <!-- Buttons -->
          <div class="col-12 d-flex justify-content-end gap-3 mt-4">
            <button type="button" class="btn btn-outline-light rounded-pill px-4" @click="cancelEdit">Cancel</button>
            <button 
              type="submit" 
              class="btn btn-gradient rounded-pill px-5" 
              :disabled="form.processing"
            >
              <span v-if="form.processing" class="spinner-border spinner-border-sm me-1"></span>
              {{ editId ? 'Save Changes' : 'Publish Project' }}
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- 2. Listing Section (Table View) -->
    <div class="glass-card p-4" v-else>
      <div class="table-responsive" v-if="projects.length > 0">
        <table class="table table-dark table-hover align-middle border-secondary border-opacity-10 mb-0">
          <thead>
            <tr>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Project</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Tech Stack</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Featured</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="proj in projects" :key="proj.id">
              <td class="border-secondary border-opacity-10">
                <span class="text-white fw-bold d-block">{{ proj.title }}</span>
                <small class="text-muted d-block text-truncate" style="max-width: 300px;">{{ proj.description }}</small>
              </td>
              <td class="border-secondary border-opacity-10">
                <span v-for="t in proj.tags" :key="t" class="badge bg-secondary bg-opacity-20 text-light me-1 small">
                  {{ t }}
                </span>
              </td>
              <td class="border-secondary border-opacity-10">
                <span class="badge rounded-pill" :class="proj.is_featured ? 'bg-primary bg-opacity-15 text-primary border border-primary border-opacity-25' : 'bg-secondary bg-opacity-20 text-muted'">
                  {{ proj.is_featured ? 'Yes' : 'No' }}
                </span>
              </td>
              <td class="border-secondary border-opacity-10 text-end">
                <button 
                  class="btn btn-sm btn-outline-primary rounded-circle me-1" 
                  title="Edit Project"
                  @click="startEdit(proj)"
                >
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button 
                  class="btn btn-sm btn-outline-danger rounded-circle" 
                  title="Delete Project"
                  @click="deleteProj(proj.id)"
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
        <i class="bi bi-folder-plus display-1 text-muted opacity-40 mb-3"></i>
        <h5 class="text-white">No projects found.</h5>
        <p class="text-muted">Click the Add Project button at the top to publish your first portfolio project!</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
  projects: Array
});

const isEditing = ref(false);
const isCreating = ref(false);
const editId = ref(null);
const tagsInputString = ref('');

const form = useForm({
  title: '',
  description: '',
  content: '',
  github_link: '',
  demo_link: '',
  tags: [],
  is_featured: false,
  image: null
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

const startEdit = (proj) => {
  isEditing.value = true;
  editId.value = proj.id;
  
  form.title = proj.title;
  form.description = proj.description;
  form.content = proj.content;
  form.github_link = proj.github_link || '';
  form.demo_link = proj.demo_link || '';
  form.tags = proj.tags || [];
  form.is_featured = !!proj.is_featured;
  form.image = null;
  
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
    // Inertia multipart PUT update simulation via POST
    // We send form data with Laravel _method spoofing to handle PUT on file uploads
    form.post(`/admin/projects/${editId.value}`, {
      onSuccess: () => {
        isEditing.value = false;
        editId.value = null;
        form.reset();
      }
    });
  } else {
    form.post('/admin/projects', {
      onSuccess: () => {
        isCreating.value = false;
        form.reset();
      }
    });
  }
};

const deleteProj = (id) => {
  if (confirm('Are you absolutely sure you want to delete this project? This will permanently erase the database record and uploaded file!')) {
    router.delete(`/admin/projects/${id}`);
  }
};
</script>

<style scoped>
.focus-none:focus {
  box-shadow: none;
  border-color: #6366f1 !important;
}
.cursor-pointer {
  cursor: pointer;
}
</style>
