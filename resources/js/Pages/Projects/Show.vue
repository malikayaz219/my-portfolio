<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Check } from 'lucide-vue-next';
import PageHero from '@/Components/PageHero.vue';
import Card from '@/Components/Card.vue';
import TechChip from '@/Components/TechChip.vue';
import Lightbox from '@/Components/Lightbox.vue';
import CtaBand from '@/Components/CtaBand.vue';

defineProps({ project: Object, prev: Object, next: Object });
</script>

<template>
    <PageHero :eyebrow="project.industry" :title="project.title" :text="project.tagline">
        <p v-if="project.clientName" class="mt-3 font-semibold text-navy">Built for {{ project.clientName }}</p>
        <div class="mt-5 flex flex-wrap gap-2">
            <TechChip v-for="t in project.stack" :key="t">{{ t }}</TechChip>
        </div>
    </PageHero>

    <section class="section">
        <div class="container-x grid gap-5 lg:grid-cols-2">
            <Card v-if="project.challenge" :hover="false"
                ><h2 class="text-2xl">The challenge</h2>
                <p class="mt-3">{{ project.challenge }}</p></Card
            >
            <Card v-if="project.solution" :hover="false"
                ><h2 class="text-2xl">The solution</h2>
                <p class="mt-3">{{ project.solution }}</p></Card
            >
        </div>
    </section>

    <section class="section bg-surface-alt !pt-16">
        <div class="container-x grid gap-10 lg:grid-cols-[2fr_1fr]">
            <div v-if="project.features.length">
                <h2 class="text-2xl">Key features</h2>
                <ul class="mt-5 space-y-3">
                    <li v-for="f in project.features" :key="f" class="flex items-start gap-3">
                        <Check class="mt-1 h-5 w-5 shrink-0 text-brand-dark" aria-hidden="true" />{{ f }}
                    </li>
                </ul>
            </div>
            <div v-if="project.modules.length">
                <h2 class="text-2xl">Modules</h2>
                <div class="mt-5 flex flex-wrap gap-2">
                    <TechChip v-for="m in project.modules" :key="m">{{ m }}</TechChip>
                </div>
            </div>
        </div>
    </section>

    <section v-if="project.images.length" class="section">
        <div class="container-x">
            <h2 class="mb-2 text-2xl">Screenshots</h2>
            <p class="mb-6 text-sm">Sample data for illustration only. Select an image to enlarge.</p>
            <Lightbox :images="project.images" />
        </div>
    </section>

    <section class="border-t border-line py-8">
        <div class="container-x flex flex-wrap items-center justify-between gap-4">
            <Link v-if="prev" :href="`/projects/${prev.slug}`" class="inline-flex items-center gap-2 font-semibold text-brand-dark hover:underline"
                ><ArrowLeft class="h-4 w-4" aria-hidden="true" />{{ prev.title }}</Link
            ><span v-else></span>
            <Link v-if="next" :href="`/projects/${next.slug}`" class="inline-flex items-center gap-2 font-semibold text-brand-dark hover:underline"
                >{{ next.title }}<ArrowRight class="h-4 w-4" aria-hidden="true"
            /></Link>
        </div>
    </section>

    <CtaBand title="Want something similar?" text="Tell us about your project and we will reply within 24 hours." />
</template>
