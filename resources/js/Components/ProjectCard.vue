<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';

defineProps({ project: { type: Object, required: true } });
</script>

<template>
    <Link
        :href="`/projects/${project.slug}`"
        class="group flex h-full flex-col overflow-hidden rounded-xl border border-line bg-white transition duration-200 hover:-translate-y-0.5 hover:border-sky/60"
    >
        <div class="aspect-[16/10] overflow-hidden bg-surface-alt">
            <img
                v-if="project.image"
                :src="project.image.url"
                :alt="project.image.alt"
                width="1280"
                height="800"
                loading="lazy"
                class="h-full w-full object-cover object-top transition duration-300 group-hover:scale-[1.02]"
            />
        </div>
        <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-semibold tracking-wider text-brand-dark uppercase">{{ project.industry }}</p>
            <h3 class="mt-1 text-lg">{{ project.title }}</h3>
            <p class="mt-2 flex-1 text-[15px]">{{ project.tagline }}</p>
            <p v-if="project.clientName" class="mt-3 text-sm font-medium text-navy">Built for {{ project.clientName }}</p>
            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-dark"
                >View project <ArrowRight class="h-4 w-4 transition group-hover:translate-x-0.5" aria-hidden="true"
            /></span>
        </div>
    </Link>
</template>
