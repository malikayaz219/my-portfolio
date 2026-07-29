<template>
  <Head title="Admin Dashboard - M. Ayaz" />
  
  <AdminLayout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-10">
      <h1 class="h2 text-white">Dashboard Overview</h1>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-4 mb-5">
      <div class="col-sm-6 col-lg-3" v-for="stat in statCards" :key="stat.title">
        <div class="glass-card p-4 d-flex align-items-center justify-content-between hover-lift">
          <div>
            <span class="text-muted small text-uppercase tracking-wider">{{ stat.title }}</span>
            <h2 class="fw-bold text-white mb-0 mt-1">{{ stat.value }}</h2>
          </div>
          <div class="fs-1 text-gradient"><i class="bi" :class="stat.icon"></i></div>
        </div>
      </div>
    </div>

    <!-- Recent Contact Messages -->
    <div class="glass-card p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-white mb-0">Recent Inbox Messages</h4>
        <Link href="/admin/messages" class="btn btn-sm btn-outline-primary rounded-pill px-3">
          View Inbox <i class="bi bi-arrow-right ms-1"></i>
        </Link>
      </div>

      <div class="table-responsive" v-if="recentMessages.length > 0">
        <table class="table table-dark table-hover align-middle border-secondary border-opacity-10">
          <thead>
            <tr>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Sender</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Subject</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Date</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase">Status</th>
              <th scope="col" class="border-secondary border-opacity-10 text-muted small text-uppercase text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="msg in recentMessages" :key="msg.id">
              <td class="border-secondary border-opacity-10">
                <span class="text-white fw-bold d-block">{{ msg.name }}</span>
                <small class="text-muted">{{ msg.email }}</small>
              </td>
              <td class="border-secondary border-opacity-10 text-white">{{ msg.subject || 'No Subject' }}</td>
              <td class="border-secondary border-opacity-10 text-muted small">{{ formatDate(msg.created_at) }}</td>
              <td class="border-secondary border-opacity-10">
                <span class="badge rounded-pill" :class="msg.is_read ? 'bg-secondary bg-opacity-20 text-muted' : 'bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25'">
                  {{ msg.is_read ? 'Read' : 'New' }}
                </span>
              </td>
              <td class="border-secondary border-opacity-10 text-end">
                <button 
                  v-if="!msg.is_read" 
                  class="btn btn-sm btn-outline-success rounded-circle me-1" 
                  title="Mark as Read"
                  @click="markRead(msg.id)"
                >
                  <i class="bi bi-check-lg"></i>
                </button>
                <Link 
                  href="/admin/messages" 
                  class="btn btn-sm btn-outline-light rounded-circle" 
                  title="View Details"
                >
                  <i class="bi bi-eye"></i>
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <!-- Empty State -->
      <div v-else class="text-center py-5">
        <i class="bi bi-inbox display-1 text-muted opacity-40 mb-3"></i>
        <h5 class="text-white">Your inbox is clear!</h5>
        <p class="text-muted">Any message submission from the contact form will appear here.</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  stats: Object,
  recentMessages: Array
});

const statCards = computed(() => [
  { title: 'Total Projects', value: props.stats.totalProjects, icon: 'bi-folder2-open' },
  { title: 'Blog Articles', value: props.stats.totalBlogs, icon: 'bi-file-post' },
  { title: 'New Messages', value: props.stats.unreadMessages, icon: 'bi-envelope-exclamation-fill' },
  { title: 'Total Messages', value: props.stats.totalMessages, icon: 'bi-inbox-fill' }
]);

const markRead = (id) => {
  router.post(`/admin/messages/${id}/read`);
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>
