<template>
  <Head title="Manage Timeline - M. Ayaz" />
  
  <AdminLayout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-10">
      <h1 class="h2 text-white">{{ isEditing ? 'Edit Event' : 'Career Timeline CMS' }}</h1>
      <button 
        v-if="!isEditing" 
        class="btn btn-gradient rounded-pill px-4" 
        @click="startCreate"
      >
        <i class="bi bi-plus-circle me-1"></i> Add Event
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
      <h3 class="fw-bold text-white mb-4">{{ editId ? 'Update Event Settings' : 'Create New Timeline Event' }}</h3>
      
      <form @submit.prevent="submitForm">
        <div class="row g-4">
          <!-- Event Type -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Event Type</label>
            <select 
              class="form-select bg-dark border-secondary border-opacity-20 text-white focus-none"
              v-model="form.type"
              required
            >
              <option value="work">Work Experience / Job</option>
              <option value="education">Education / Degree</option>
            </select>
          </div>

          <!-- Role / Degree Title -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Role or Degree Title</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.role_title }"
              placeholder="E.g. Senior Full Stack Developer"
              v-model="form.role_title"
              required
            >
            <div v-if="form.errors.role_title" class="invalid-feedback">{{ form.errors.role_title }}</div>
          </div>

          <!-- Company / University -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Company or Institution</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.organization }"
              placeholder="E.g. Tech Solutions Inc."
              v-model="form.organization"
              required
            >
            <div v-if="form.errors.organization" class="invalid-feedback">{{ form.errors.organization }}</div>
          </div>

          <!-- Location -->
          <div class="col-md-6">
            <label class="form-label text-white small fw-medium">Location (Optional)</label>
            <input 
              type="text" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              placeholder="E.g. Lahore, Pakistan"
              v-model="form.location"
            >
          </div>

          <!-- Start Date -->
          <div class="col-md-4">
            <label class="form-label text-white small fw-medium">Start Date</label>
            <input 
              type="date" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white focus-none"
              :class="{ 'is-invalid': form.errors.start_date }"
              v-model="form.start_date"
              required
            >
            <div v-if="form.errors.start_date" class="invalid-feedback">{{ form.errors.start_date }}</div>
          </div>

          <!-- End Date -->
          <div class="col-md-4" v-if="!form.is_current">
            <label class="form-label text-white small fw-medium">End Date</label>
            <input 
              type="date" 
              class="form-control bg-transparent border-secondary border-opacity-20 text-white focus-none"
              :class="{ 'is-invalid': form.errors.end_date }"
              v-model="form.end_date"
            >
            <div v-if="form.errors.end_date" class="invalid-feedback">{{ form.errors.end_date }}</div>
          </div>

          <!-- Current Checkbox -->
          <div class="col-md-4 d-flex align-items-end pb-2">
            <div class="form-check form-switch">
              <input 
                class="form-check-input bg-transparent border-secondary border-opacity-30 cursor-pointer" 
                type="checkbox" 
                role="switch" 
                id="isCurrentSwitch"
                v-model="form.is_current"
              >
              <label class="form-check-label text-white-50 cursor-pointer" for="isCurrentSwitch">
                Currently Active Role / Studying Here
              </label>
            </div>
          </div>

          <!-- Description -->
          <div class="col-12">
            <label class="form-label text-white small fw-medium">Description (Key achievements / Coursework)</label>
            <textarea 
              rows="5"
              class="form-control bg-transparent border-secondary border-opacity-20 text-white placeholder-muted focus-none"
              :class="{ 'is-invalid': form.errors.description }"
              placeholder="Describe roles, tasks completed, database technologies used, and outcomes..."
              v-model="form.description"
            ></textarea>
            <div v-if="form.errors.description" class="invalid-feedback">{{ form.errors.description }}</div>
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
              {{ editId ? 'Save Changes' : 'Create Event' }}
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- 2. Listing Table Section -->
    <div class="glass-card p-4" v-else>
      <div class="table-responsive" v-if="experiences.length > 0">
        <table class="table table-dark table-hover align-middle border-secondary border-opacity-10 mb-0">
          <thead>
            <tr>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Timeline Event</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Organization</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Duration</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="exp in experiences" :key="exp.id">
              <td class="border-secondary border-opacity-10">
                <div class="d-flex align-items-center gap-2">
                  <i 
                    class="bi" 
                    :class="exp.type === 'work' ? 'bi-briefcase-fill text-primary' : 'bi-mortarboard-fill text-secondary'"
                  ></i>
                  <span class="text-white fw-bold">{{ exp.role_title }}</span>
                </div>
              </td>
              <td class="border-secondary border-opacity-10 text-white">{{ exp.organization }} <span v-if="exp.location" class="text-muted small">({{ exp.location }})</span></td>
              <td class="border-secondary border-opacity-10 text-muted small">
                {{ formatDate(exp.start_date) }} - {{ exp.is_current ? 'Present' : formatDate(exp.end_date) }}
              </td>
              <td class="border-secondary border-opacity-10 text-end">
                <button 
                  class="btn btn-sm btn-outline-primary rounded-circle me-1" 
                  title="Edit Event"
                  @click="startEdit(exp)"
                >
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button 
                  class="btn btn-sm btn-outline-danger rounded-circle" 
                  title="Delete Event"
                  @click="deleteExperience(exp.id)"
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
        <i class="bi bi-calendar-x display-1 text-muted opacity-40 mb-3"></i>
        <h5 class="text-white">No timeline events found.</h5>
        <p class="text-muted">Click the Add Event button at the top to configure your education or job history milestones!</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
  experiences: Array
});

const isEditing = ref(false);
const isCreating = ref(false);
const editId = ref(null);

const form = useForm({
  type: 'work',
  role_title: '',
  organization: '',
  location: '',
  description: '',
  start_date: '',
  end_date: '',
  is_current: false
});

// Format dates from database format 'YYYY-MM-DD...' to 'YYYY-MM-DD' for date input fields
const formatInputDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
};

const startCreate = () => {
  isCreating.value = true;
  editId.value = null;
  form.reset();
};

const startEdit = (exp) => {
  isEditing.value = true;
  editId.value = exp.id;
  
  form.type = exp.type;
  form.role_title = exp.role_title;
  form.organization = exp.organization;
  form.location = exp.location || '';
  form.description = exp.description || '';
  form.start_date = formatInputDate(exp.start_date);
  form.end_date = exp.end_date ? formatInputDate(exp.end_date) : '';
  form.is_current = !!exp.is_current;
};

const cancelEdit = () => {
  isEditing.value = false;
  isCreating.value = false;
  editId.value = null;
  form.reset();
};

const submitForm = () => {
  // If is_current is true, clean up end_date before sending
  if (form.is_current) {
    form.end_date = '';
  }

  if (editId.value) {
    form.put(`/admin/experiences/${editId.value}`, {
      onSuccess: () => {
        isEditing.value = false;
        editId.value = null;
        form.reset();
      }
    });
  } else {
    form.post('/admin/experiences', {
      onSuccess: () => {
        isCreating.value = false;
        form.reset();
      }
    });
  }
};

const deleteExperience = (id) => {
  if (confirm('Are you sure you want to delete this career/education history block?')) {
    router.delete(`/admin/experiences/${id}`);
  }
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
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
