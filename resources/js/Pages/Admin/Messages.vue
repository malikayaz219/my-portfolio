<template>
  <Head title="Contact Inbox - M. Ayaz" />
  
  <AdminLayout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-10">
      <h1 class="h2 text-white">Contact Inbox</h1>
      <span class="badge bg-danger rounded-pill px-3 py-2 small" v-if="unreadCount > 0">
        {{ unreadCount }} Unread
      </span>
    </div>

    <!-- Master-Detail Split Layout -->
    <div class="row g-4">
      <!-- 1. Left Side: Messages list -->
      <div class="col-lg-5">
        <div class="glass-card p-3 overflow-auto" style="max-height: 700px;">
          <h5 class="fw-bold text-white mb-3 px-2">Messages</h5>
          
          <div class="d-flex flex-column gap-2" v-if="messages.length > 0">
            <div 
              v-for="msg in messages" 
              :key="msg.id" 
              class="glass-card p-3 cursor-pointer border-opacity-15 hover-lift transition-all"
              :class="[
                selectedMessage && selectedMessage.id === msg.id ? 'border-primary bg-primary bg-opacity-10' : '',
                !msg.is_read ? 'border-danger border-opacity-30' : ''
              ]"
              @click="selectMessage(msg)"
            >
              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-white fw-bold text-truncate small" style="max-width: 180px;">{{ msg.name }}</span>
                <small class="text-muted small fs-6">{{ formatShortDate(msg.created_at) }}</small>
              </div>
              <h6 class="text-white-50 text-truncate mb-2 small">{{ msg.subject || 'No Subject' }}</h6>
              <p class="text-muted text-truncate mb-0 small" style="font-size: 0.85rem;">{{ msg.message }}</p>
              
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="badge rounded-pill" :class="msg.is_read ? 'bg-secondary bg-opacity-20 text-muted' : 'bg-danger bg-opacity-15 text-danger border border-danger border-opacity-20'">
                  {{ msg.is_read ? 'Read' : 'New' }}
                </span>
                <div class="d-flex gap-1">
                  <button 
                    v-if="!msg.is_read"
                    class="btn btn-xs btn-outline-success rounded-circle"
                    title="Mark Read"
                    @click.stop="markRead(msg.id)"
                  >
                    <i class="bi bi-check-lg small"></i>
                  </button>
                  <button 
                    class="btn btn-xs btn-outline-danger rounded-circle"
                    title="Delete"
                    @click.stop="deleteMsg(msg.id)"
                  >
                    <i class="bi bi-trash small"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty Inbox -->
          <div v-else class="text-center py-5">
            <i class="bi bi-mailbox display-1 text-muted opacity-40 mb-3"></i>
            <h6 class="text-white">Your inbox is empty.</h6>
          </div>
        </div>
      </div>

      <!-- 2. Right Side: Message Details -->
      <div class="col-lg-7">
        <div class="glass-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between border-opacity-25" v-if="selectedMessage">
          <div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
              <div>
                <h4 class="fw-bold text-white mb-1">{{ selectedMessage.subject || 'No Subject' }}</h4>
                <div class="small mt-2">
                  <span class="text-muted">From: </span>
                  <strong class="text-white">{{ selectedMessage.name }}</strong> 
                  <a :href="`mailto:${selectedMessage.email}`" class="text-gradient text-decoration-none ms-1">&lt;{{ selectedMessage.email }}&gt;</a>
                </div>
              </div>
              <span class="text-muted small">{{ formatFullDate(selectedMessage.created_at) }}</span>
            </div>

            <hr class="border-secondary border-opacity-20 my-4">

            <div class="message-content text-white-50 lh-lg whitespace-pre-wrap">
              {{ selectedMessage.message }}
            </div>
          </div>

          <!-- Actions -->
          <div class="d-flex justify-content-end gap-2 mt-5">
            <button 
              v-if="!selectedMessage.is_read" 
              class="btn btn-outline-success rounded-pill px-4" 
              @click="markRead(selectedMessage.id)"
            >
              <i class="bi bi-check2-circle me-1"></i> Mark as Read
            </button>
            <button 
              class="btn btn-outline-danger rounded-pill px-4" 
              @click="deleteMsg(selectedMessage.id)"
            >
              <i class="bi bi-trash me-1"></i> Delete Message
            </button>
          </div>
        </div>

        <!-- No Message Selected placeholder -->
        <div class="glass-card p-5 h-100 d-flex flex-column align-items-center justify-content-center border-dashed" v-else>
          <i class="bi bi-envelope-open display-2 text-muted opacity-30 mb-3"></i>
          <h5 class="text-white-50">Select a message to view details</h5>
          <p class="text-muted small">Choose any contact submission from the inbox panel on the left.</p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  messages: Array
});

const selectedMessage = ref(null);

const unreadCount = computed(() => {
  return props.messages.filter(m => !m.is_read).length;
});

const selectMessage = (msg) => {
  selectedMessage.value = msg;
  // If the message is unread, automatically mark it as read on the backend when opened
  if (!msg.is_read) {
    markRead(msg.id);
  }
};

const markRead = (id) => {
  router.post(`/admin/messages/${id}/read`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      // Update local object status to match backend
      if (selectedMessage.value && selectedMessage.value.id === id) {
        selectedMessage.value.is_read = true;
      }
      const localMsg = props.messages.find(m => m.id === id);
      if (localMsg) localMsg.is_read = true;
    }
  });
};

const deleteMsg = (id) => {
  if (confirm('Delete this message permanently from database storage?')) {
    router.delete(`/admin/messages/${id}`, {
      onSuccess: () => {
        if (selectedMessage.value && selectedMessage.value.id === id) {
          selectedMessage.value = null;
        }
      }
    });
  }
};

const formatShortDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
};

const formatFullDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { 
    weekday: 'long', 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
.whitespace-pre-wrap {
  white-space: pre-wrap;
}
.border-primary {
  border-color: #6366f1 !important;
}
.border-dashed {
  border-style: dashed !important;
}
.btn-xs {
  padding: 0.15rem 0.35rem;
  font-size: 0.75rem;
}
</style>
