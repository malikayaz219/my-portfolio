<template>
  <div>
    <!-- Top Header Bar -->
    <header class="navbar sticky-top glass-nav flex-md-nowrap p-0 shadow">
      <Link class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-5 fw-bold" href="/admin">
        <span class="text-gradient">MA Admin</span>
      </Link>
      <button 
        class="navbar-toggler position-absolute d-md-none collapsed border-0" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#sidebarMenu" 
        aria-controls="sidebarMenu" 
        aria-expanded="false" 
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="w-100"></div>
      
      <div class="navbar-nav flex-row px-3">
        <div class="nav-item text-nowrap d-flex align-items-center gap-3">
          <span class="text-muted small">Welcome, <strong>M. Ayaz</strong></span>
          <!-- Theme Toggle Button -->
          <button @click="toggleTheme" class="btn btn-link text-muted p-0 border-0 fs-5 d-flex align-items-center" title="Toggle Theme">
            <i class="bi" :class="currentTheme === 'dark' ? 'bi-sun-fill text-warning' : 'bi-moon-fill'"></i>
          </button>
          <Link href="/" class="btn btn-sm btn-outline-light rounded-pill px-3">
            <i class="bi bi-globe me-1"></i> View Site
          </Link>
          <button @click="logout" class="btn btn-sm btn-gradient rounded-pill px-3">
            Logout
          </button>
        </div>
      </div>
    </header>

    <div class="container-fluid">
      <div class="row">
        <!-- Sidebar Navigation Menu -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse min-vh-100 border-end border-secondary border-opacity-10 py-4">
          <div class="position-sticky pt-3">
            <ul class="nav flex-column gap-2">
              <li class="nav-item">
                <Link 
                  class="nav-link rounded px-3 py-2 text-white-50 d-flex align-items-center gap-2" 
                  :class="{ 'bg-primary bg-opacity-15 text-white active-link': $page.component === 'Admin/Dashboard' }" 
                  href="/admin"
                >
                  <i class="bi bi-speedometer2"></i> Dashboard
                </Link>
              </li>
              <li class="nav-item">
                <Link 
                  class="nav-link rounded px-3 py-2 text-white-50 d-flex align-items-center gap-2" 
                  :class="{ 'bg-primary bg-opacity-15 text-white active-link': $page.component === 'Admin/Projects' }" 
                  href="/admin/projects"
                >
                  <i class="bi bi-folder2-open"></i> Projects CMS
                </Link>
              </li>
              <li class="nav-item">
                <Link 
                  class="nav-link rounded px-3 py-2 text-white-50 d-flex align-items-center gap-2" 
                  :class="{ 'bg-primary bg-opacity-15 text-white active-link': $page.component === 'Admin/Blogs' }" 
                  href="/admin/blogs"
                >
                  <i class="bi bi-file-post"></i> Blogs CMS
                </Link>
              </li>
              <li class="nav-item">
                <Link 
                  class="nav-link rounded px-3 py-2 text-white-50 d-flex align-items-center gap-2" 
                  :class="{ 'bg-primary bg-opacity-15 text-white active-link': $page.component === 'Admin/Experiences' }" 
                  href="/admin/experiences"
                >
                  <i class="bi bi-clock-history"></i> Experience CMS
                </Link>
              </li>
              <li class="nav-item">
                <Link 
                  class="nav-link rounded px-3 py-2 text-white-50 d-flex align-items-center gap-2" 
                  :class="{ 'bg-primary bg-opacity-15 text-white active-link': $page.component === 'Admin/Messages' }" 
                  href="/admin/messages"
                >
                  <i class="bi bi-envelope"></i> Contact Inbox
                  <span v-if="$page.props.unreadCount > 0" class="badge bg-danger rounded-pill ms-auto small">
                    {{ $page.props.unreadCount }}
                  </span>
                </Link>
              </li>
            </ul>
          </div>
        </nav>

        <!-- CMS Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
          <!-- Flash notifications -->
          <div v-if="$page.props.flash && $page.props.flash.success" class="alert alert-success alert-dismissible fade show glass-card border-success text-success d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ $page.props.flash.success }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          
          <div v-if="$page.props.flash && $page.props.flash.error" class="alert alert-danger alert-dismissible fade show glass-card border-danger text-danger d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ $page.props.flash.error }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>

          <slot></slot>
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const currentTheme = ref('light');

onMounted(() => {
  const activeTheme = localStorage.getItem('portfolio-theme') || 'light';
  currentTheme.value = activeTheme;
  document.documentElement.setAttribute('data-theme', activeTheme);
});

const toggleTheme = () => {
  const newTheme = currentTheme.value === 'dark' ? 'light' : 'dark';
  currentTheme.value = newTheme;
  localStorage.setItem('portfolio-theme', newTheme);
  document.documentElement.setAttribute('data-theme', newTheme);
};

const logout = () => {
  router.post('/admin/logout');
};
</script>

<style scoped>
.sidebar .nav-link {
  transition: all 0.2s ease-in-out;
}
.sidebar .nav-link:hover {
  color: #fff !important;
  background-color: rgba(255, 255, 255, 0.05);
}
.active-link {
  color: #fff !important;
  font-weight: 600;
}
@media (max-width: 767.98px) {
  .sidebar {
    position: static;
    min-height: auto !important;
  }
}
</style>
