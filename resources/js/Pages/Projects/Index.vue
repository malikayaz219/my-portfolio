<script setup>
import { computed, ref } from 'vue';
import PageHero from '@/Components/PageHero.vue';
import ProjectCard from '@/Components/ProjectCard.vue';
import CtaBand from '@/Components/CtaBand.vue';

const props = defineProps({ projects: Array, industries: Array });
const active = ref('All');
const shown = computed(() => (active.value === 'All' ? props.projects : props.projects.filter((p) => p.industry === active.value)));
</script>

<template>
    <PageHero
        eyebrow="Projects"
        title="Applications we have built"
        text="Education, non-profit, healthcare and finance. Every screenshot uses sample data only."
    />

    <section class="section">
        <div class="container-x">
            <div class="mb-8 flex flex-wrap gap-2" role="group" aria-label="Filter by industry">
                <button
                    v-for="i in ['All', ...industries]"
                    :key="i"
                    type="button"
                    :aria-pressed="active === i"
                    class="h-10 rounded-full border px-4 text-sm font-semibold transition"
                    :class="active === i ? 'border-brand-dark bg-brand-dark text-white' : 'border-line bg-white text-navy hover:border-sky'"
                    @click="active = i"
                >
                    {{ i }}
                </button>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ProjectCard v-for="p in shown" :key="p.id" :project="p" />
            </div>
            <p v-if="!shown.length" class="py-10 text-center">No projects in this category yet.</p>
        </div>
    </section>

    <CtaBand title="Want something similar?" />
</template>
