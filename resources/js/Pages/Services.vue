<script setup>
import { Check, Code2, Compass, PenTool, Rocket } from 'lucide-vue-next';
import PageHero from '@/Components/PageHero.vue';
import Card from '@/Components/Card.vue';
import SectionHeading from '@/Components/SectionHeading.vue';
import ServiceIcon from '@/Components/ServiceIcon.vue';
import TechChip from '@/Components/TechChip.vue';
import Accordion from '@/Components/Accordion.vue';
import CtaBand from '@/Components/CtaBand.vue';

defineProps({ services: Array, faqs: Array });

const stack = [
    ['Backend', ['Laravel', 'PHP 8.3', 'MySQL', 'REST APIs']],
    ['Frontend', ['Vue', 'React', 'Next.js', 'Inertia', 'Blade']],
    ['Styling', ['Tailwind', 'Bootstrap']],
    ['Admin & tools', ['Filament', 'Sanctum / Passport', 'Cashier', 'Git']],
];
const steps = [
    { icon: Compass, title: 'Discover', text: 'Scope, timeline and cost agreed up front.' },
    { icon: PenTool, title: 'Design', text: 'Screens and flows reviewed before coding.' },
    { icon: Code2, title: 'Build', text: 'Regular demos while we build.' },
    { icon: Rocket, title: 'Launch & Support', text: 'Deployment, training and ongoing care.' },
];
</script>

<template>
    <PageHero
        eyebrow="Services"
        title="From a company website to a full ERP, we build it on Laravel."
        text="Pick a service below or tell us what you need, and we will recommend the simplest approach that works."
    />

    <section class="section">
        <div class="container-x grid gap-5 lg:grid-cols-2">
            <Card v-for="s in services" :key="s.id" v-reveal :hover="false" class="flex flex-col">
                <div class="flex items-center gap-4">
                    <ServiceIcon :name="s.icon" />
                    <h2 class="text-xl">{{ s.title }}</h2>
                </div>
                <p class="mt-4">
                    {{ s.summary }} <span v-if="s.description">{{ s.description }}</span>
                </p>
                <ul class="mt-4 space-y-2">
                    <li v-for="b in s.bullets" :key="b" class="flex items-start gap-2 text-[15px]">
                        <Check class="mt-0.5 h-4 w-4 shrink-0 text-brand-dark" aria-hidden="true" />{{ b }}
                    </li>
                </ul>
                <div class="mt-5 flex flex-wrap gap-2">
                    <TechChip v-for="t in s.stack" :key="t">{{ t }}</TechChip>
                </div>
            </Card>
        </div>
    </section>

    <section class="section bg-surface-alt">
        <div class="container-x">
            <SectionHeading eyebrow="Tech stack" title="Tools we use every day" />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <Card v-for="[label, items] in stack" :key="label" :hover="false">
                    <h3 class="text-base">{{ label }}</h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <TechChip v-for="i in items" :key="i">{{ i }}</TechChip>
                    </div>
                </Card>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <SectionHeading eyebrow="Process" title="How a project runs" center />
            <ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <li v-for="(s, i) in steps" :key="s.title" class="rounded-xl border border-line bg-white p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-brand-dark text-white"
                        ><component :is="s.icon" class="h-5 w-5" aria-hidden="true"
                    /></span>
                    <h3 class="mt-4 text-lg">{{ i + 1 }}. {{ s.title }}</h3>
                    <p class="mt-2 text-[15px]">{{ s.text }}</p>
                </li>
            </ol>
        </div>
    </section>

    <section v-if="faqs.length" class="section bg-surface-alt">
        <div class="container-x max-w-3xl">
            <SectionHeading eyebrow="FAQ" title="Common questions" center />
            <Accordion :items="faqs" />
        </div>
    </section>

    <CtaBand />
</template>
