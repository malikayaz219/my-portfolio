<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Clock, Eye, Github, LifeBuoy, Linkedin, MapPin, ShieldCheck, Target, Telescope } from 'lucide-vue-next';
import PageHero from '@/Components/PageHero.vue';
import Card from '@/Components/Card.vue';
import SectionHeading from '@/Components/SectionHeading.vue';
import TechChip from '@/Components/TechChip.vue';
import CtaBand from '@/Components/CtaBand.vue';

defineProps({ timeline: Array });
const site = computed(() => usePage().props.site);

const values = [
    { icon: ShieldCheck, title: 'Quality', text: 'Clean, tested code that holds up as your business grows.' },
    { icon: Eye, title: 'Transparency', text: 'Clear scope, honest timelines and regular progress demos.' },
    { icon: Clock, title: 'On-time delivery', text: 'We plan carefully and ship when we say we will.' },
    { icon: LifeBuoy, title: 'Long-term support', text: 'We stay with you after launch, not just until the invoice.' },
];
const skills = [
    'PHP & Laravel',
    'Drupal CMS',
    'Vue.js 3 & Inertia.js',
    'SQL database design',
    'RESTful APIs',
    'WebSockets (Reverb)',
    'CSS3 & Bootstrap 5',
    'Docker & containerized deployment',
    'Git',
];
</script>

<template>
    <PageHero eyebrow="About us" title="Software built around one thing: Laravel.">
        <p class="mt-5 max-w-2xl text-lg">
            AI Brain Technologies is a software company focused on one thing: building reliable web applications with Laravel. We help businesses replace
            spreadsheets and manual work with systems their teams actually enjoy using.
        </p>
    </PageHero>

    <section class="section">
        <div class="container-x grid gap-5 md:grid-cols-2">
            <Card v-reveal :hover="false">
                <Target class="h-7 w-7 text-brand-dark" aria-hidden="true" />
                <h2 class="mt-4 text-2xl">Our mission</h2>
                <p class="mt-3">To give every business a reliable, well-built web application that saves time and removes manual work.</p>
            </Card>
            <Card v-reveal :hover="false">
                <Telescope class="h-7 w-7 text-brand-dark" aria-hidden="true" />
                <h2 class="mt-4 text-2xl">Our vision</h2>
                <p class="mt-3">To be the Laravel team businesses trust first, known for clean code, honest communication and long-term partnerships.</p>
            </Card>
        </div>
    </section>

    <section class="section bg-surface-alt">
        <div class="container-x grid items-start gap-10 lg:grid-cols-[340px_1fr] lg:gap-14">
            <div v-reveal>
                <img
                    src="/images/ayaz-800.webp"
                    srcset="/images/ayaz-480.webp 480w, /images/ayaz-800.webp 800w"
                    sizes="(min-width:1024px) 340px, 80vw"
                    alt="Muhammad Ayaz, Founder and CEO of AI Brain Technologies"
                    width="1086"
                    height="1448"
                    loading="lazy"
                    class="mx-auto aspect-[4/5] w-full max-w-sm rounded-2xl border border-line object-cover"
                    style="object-position: 50% 18%"
                />
            </div>
            <div v-reveal>
                <p class="text-sm font-semibold tracking-wider text-brand-dark uppercase">Meet the founder</p>
                <h2 class="mt-2 text-3xl sm:text-4xl">Muhammad Ayaz</h2>
                <p class="mt-1 font-medium text-navy">Founder &amp; CEO, AI Brain Technologies</p>
                <p class="mt-2 inline-flex items-center gap-1.5 text-sm"><MapPin class="h-4 w-4" aria-hidden="true" />Ahmadpur East, Bahawalpur, Punjab, Pakistan</p>
                <p class="mt-5 text-lg">
                    Results-driven Full Stack Web Developer specializing in Laravel and Vue.js. Writes clean, modular code, uses the Service-Repository design
                    pattern and optimizes database queries to support high-performance business systems.
                </p>

                <h3 class="mt-8 text-lg">Skills</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    <TechChip v-for="s in skills" :key="s">{{ s }}</TechChip>
                </div>

                <h3 class="mt-8 text-lg">Background</h3>
                <ol class="mt-4 space-y-5 border-l-2 border-line pl-6">
                    <li v-for="t in timeline" :key="t.title" class="relative">
                        <span class="absolute top-1.5 -left-[31px] h-3 w-3 rounded-full border-2 border-white bg-brand"></span>
                        <p class="text-sm font-semibold text-brand-dark">{{ t.when }}</p>
                        <p class="font-semibold text-navy">{{ t.title }}, {{ t.where }}</p>
                        <p class="mt-1 text-[15px]">{{ t.detail }}</p>
                    </li>
                </ol>

                <div class="mt-8 flex gap-4">
                    <a
                        :href="site.github"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 font-semibold text-brand-dark hover:underline"
                        ><Github class="h-5 w-5" aria-hidden="true" />GitHub</a
                    >
                    <a
                        :href="site.linkedin"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 font-semibold text-brand-dark hover:underline"
                        ><Linkedin class="h-5 w-5" aria-hidden="true" />LinkedIn</a
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <SectionHeading eyebrow="Our values" title="How we work with you" center />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <Card v-for="v in values" :key="v.title" v-reveal>
                    <component :is="v.icon" class="h-7 w-7 text-brand-dark" aria-hidden="true" />
                    <h3 class="mt-4 text-lg">{{ v.title }}</h3>
                    <p class="mt-2 text-[15px]">{{ v.text }}</p>
                </Card>
            </div>
        </div>
    </section>

    <CtaBand />
</template>
