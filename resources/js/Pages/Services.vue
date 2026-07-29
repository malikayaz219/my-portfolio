<template>
  <Head title="Services - M. Ayaz" />
  
  <AppLayout>
    <div class="container py-5">
      <!-- Title Section -->
      <div class="mb-5">
        <span class="text-primary fw-bold text-uppercase tracking-wider small">Services &amp; Capabilities</span>
        <h1 class="display-5 fw-bold text-white mt-1">What I Offer</h1>
      </div>

      <!-- Services Grid -->
      <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3" v-for="service in services" :key="service.id">
          <div class="preline-card p-4 hover-lift h-100 d-flex flex-column">
            <div class="fs-1 mb-3 text-primary"><i class="bi" :class="service.icon"></i></div>
            <h4 class="fw-bold text-white mb-3">{{ service.title }}</h4>
            <p class="text-muted small mb-0 flex-grow-1" style="line-height: 1.6;">{{ service.description }}</p>
          </div>
        </div>
      </div>

      <!-- Interactive Project Cost Estimator -->
      <div class="py-5 my-4">
        <div class="mb-5 text-center" style="max-width: 600px; margin: 0 auto;">
          <span class="text-primary fw-bold text-uppercase tracking-wider small">Interactive Tool</span>
          <h2 class="display-6 fw-bold text-white mt-1">Project Cost Estimator</h2>
        </div>

        <div class="preline-card p-4 p-md-5 position-relative overflow-hidden">
          <div class="row g-5">
            <!-- Left Side: Configurator -->
            <div class="col-lg-7">
              <div class="mb-4">
                <label class="form-label text-white fw-semibold mb-2 small text-primary">1. Select Project Type</label>
                <div class="row g-3">
                  <div class="col-6 col-md-4" v-for="type in projectTypes" :key="type.name">
                    <div 
                      class="preline-card p-3 text-center cursor-pointer hover-lift h-100" 
                      :class="selectedType.name === type.name ? 'border-primary' : ''"
                      @click="selectedType = type"
                    >
                      <div class="fs-2 text-primary mb-2"><i class="bi" :class="type.icon"></i></div>
                      <h6 class="fw-bold text-white mb-1 small">{{ type.name }}</h6>
                      <span class="preline-tag" style="font-size: 0.7rem;">${{ type.basePrice }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mb-4">
                <label class="form-label text-white fw-semibold mb-2 small text-primary">2. Additional Features</label>
                <div class="row g-3">
                  <div class="col-md-6" v-for="feature in additionalFeatures" :key="feature.name">
                    <div 
                      class="preline-card p-3 d-flex align-items-center justify-content-between cursor-pointer hover-lift"
                      :class="selectedFeatures.includes(feature) ? 'border-primary' : ''"
                      @click="toggleFeature(feature)"
                    >
                      <div class="d-flex align-items-center gap-2">
                        <i class="bi fs-5 text-primary" :class="selectedFeatures.includes(feature) ? 'bi-check-circle-fill' : 'bi-circle'"></i>
                        <span class="text-white small fw-medium">{{ feature.name }}</span>
                      </div>
                      <span class="text-muted small">+${{ feature.cost }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <div>
                <label class="form-label text-white fw-semibold mb-2 small text-primary">3. Approximate Timeline</label>
                <input 
                  type="range" 
                  class="form-range" 
                  min="1" 
                  max="12" 
                  v-model="timelineWeeks"
                >
                <div class="d-flex justify-content-between text-muted small mt-1">
                  <span>Urgent (1 Wk)</span>
                  <span class="text-white fw-bold">Target Duration: {{ timelineWeeks }} {{ timelineWeeks === 1 ? 'Week' : 'Weeks' }}</span>
                  <span>Standard (12 Wks)</span>
                </div>
              </div>
            </div>

            <!-- Right Side: Summary Card -->
            <div class="col-lg-5">
              <div class="preline-card p-4 h-100 d-flex flex-column justify-content-between" style="background-color: var(--table-header-bg);">
                <div>
                  <h4 class="fw-bold text-white mb-4">Estimate Summary</h4>
                  
                  <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-muted">Type ({{ selectedType.name }}):</span>
                    <span class="text-white fw-bold">${{ selectedType.basePrice }}</span>
                  </div>

                  <div class="mb-3 small" v-if="selectedFeatures.length > 0">
                    <span class="text-muted d-block mb-2">Add-ons:</span>
                    <div class="d-flex flex-column gap-2 ps-3">
                      <div class="d-flex justify-content-between text-muted" v-for="f in selectedFeatures" :key="f.name">
                        <span>+ {{ f.name }}</span>
                        <span class="text-white">${{ f.cost }}</span>
                      </div>
                    </div>
                  </div>

                  <div class="d-flex justify-content-between mb-4 small" v-if="timelineWeeks < 3">
                    <span class="text-muted">Rush Surcharge:</span>
                    <span class="text-warning fw-bold">+$150</span>
                  </div>
                  
                  <hr class="border-secondary border-opacity-25 my-3">
                </div>

                <div>
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-white fw-bold">Estimated Total:</span>
                    <span class="display-6 fw-bold text-gradient-preline">${{ calculateTotal() }}</span>
                  </div>
                  
                  <Link href="/contact" class="btn btn-preline w-100 py-3">
                    Submit Proposal Inquiry
                  </Link>
                  <p class="text-muted small text-center mt-3 mb-0" style="font-size: 0.75rem;">
                    *Note: Automated calculation. Final proposal specs will define actual pricing.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
  services: Array
});

const projectTypes = [
  { name: 'Landing Page', basePrice: 250, icon: 'bi-window-fullscreen' },
  { name: 'Custom Blog', basePrice: 400, icon: 'bi-journal-richtext' },
  { name: 'E-Commerce App', basePrice: 800, icon: 'bi-cart-fill' },
  { name: 'Custom CRM/SaaS', basePrice: 1200, icon: 'bi-window-sidebar' },
  { name: 'Custom Backend API', basePrice: 600, icon: 'bi-hdd-network-fill' },
  { name: 'Web Portal', basePrice: 700, icon: 'bi-grid-1x2-fill' }
];

const additionalFeatures = [
  { name: 'User Authentication', cost: 150 },
  { name: 'Payment Gateway', cost: 200 },
  { name: 'Real-time WebSockets', cost: 250 },
  { name: 'REST API Connector', cost: 150 },
  { name: 'Custom Admin CMS', cost: 300 },
  { name: 'Interactive Charts', cost: 180 }
];

const selectedType = ref(projectTypes[2]); // Default: E-Commerce
const selectedFeatures = ref([]);
const timelineWeeks = ref(4);

const toggleFeature = (feature) => {
  const index = selectedFeatures.value.indexOf(feature);
  if (index > -1) {
    selectedFeatures.value.splice(index, 1);
  } else {
    selectedFeatures.value.push(feature);
  }
};

const calculateTotal = () => {
  let total = selectedType.value.basePrice;
  selectedFeatures.value.forEach(f => total += f.cost);
  if (timelineWeeks.value < 3) {
    total += 150; // Rush charge
  }
  return total;
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
.border-primary {
  border-color: var(--accent-blue) !important;
}
</style>

