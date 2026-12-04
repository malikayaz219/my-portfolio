<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Code2, Compass, Handshake, MessagesSquare, PenTool, Rocket, ShieldCheck, Sparkles } from 'lucide-vue-next';
import Button from '@/Components/Button.vue';
import Card from '@/Components/Card.vue';
import SectionHeading from '@/Components/SectionHeading.vue';
import CtaBand from '@/Components/CtaBand.vue';
import ServiceIcon from '@/Components/ServiceIcon.vue';
import ProjectCard from '@/Components/ProjectCard.vue';

defineProps({ services: Array, projects: Array, testimonials: Array });

const tech = ['Laravel', 'Vue', 'React', 'Next.js', 'Inertia', 'Tailwind', 'Bootstrap', 'MySQL'];
const steps = [
    { icon: Compass, title: 'Discover', text: 'We learn how your business works and agree on scope, timeline and cost.' },
    { icon: PenTool, title: 'Design', text: 'Clear screens and flows you can review before any code is written.' },
    { icon: Code2, title: 'Build', text: 'Clean Laravel code, shared in regular demos so there are no surprises.' },
    { icon: Rocket, title: 'Launch & Support', text: 'We deploy, train your team and stay available after launch.' },
];
const why = [
    { icon: ShieldCheck, title: 'Laravel specialists', text: 'Laravel is all we do, so you get depth instead of guesswork.' },
    { icon: Sparkles, title: 'Clean, maintainable code', text: 'Readable, tested and documented so any developer can continue it.' },
    { icon: MessagesSquare, title: 'Direct communication with the founder', text: 'You talk to the person building your product, with no middlemen.' },
];
</script>

<template>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-b from-surface-alt to-white">
        <div class="container-x grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
            <div>
                <p class="mb-4 inline-flex rounded-full border border-line bg-white px-3 py-1 text-sm font-semibold text-brand-dark">
                    Smarter Solutions. Brighter Future.
                </p>
                <h1 class="text-4xl leading-tight sm:text-5xl lg:text-[56px]">Laravel web apps that run your business.</h1>
                <p class="mt-6 max-w-xl text-lg">
                    AI Brain Technologies builds fast, secure web applications, CRMs and portals with Laravel and modern frontends like Vue, React and Next.js.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <Button href="/contact">Start a Project</Button>
                    <Button href="/projects" variant="secondary">See Our Work</Button>
                </div>
            </div>

            <!-- Illustration: code + dashboard card (pure CSS) -->
            <div class="relative mx-auto w-full max-w-lg" aria-hidden="true">
                <div class="rounded-2xl border border-line bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-1.5">
                        <span class="h-3 w-3 rounded-full bg-red-300"></span><span class="h-3 w-3 rounded-full bg-amber-300"></span
                        ><span class="h-3 w-3 rounded-full bg-emerald-300"></span><span class="ml-3 h-3 w-32 rounded bg-surface-alt"></span>
                    </div>
                    <div class="mt-5 grid grid-cols-3 gap-3">
                        <div v-for="(n, i) in ['128', '342', '96%']" :key="n" class="rounded-lg border border-line p-3">
                            <div class="h-2 w-10 rounded bg-surface-alt"></div>
                            <div class="mt-2 font-heading text-xl font-bold text-navy">{{ n }}</div>
                            <div class="mt-1 h-1.5 rounded bg-sky/30">
                                <div class="h-full rounded bg-brand" :style="{ width: [70, 55, 90][i] + '%' }"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex h-28 items-end gap-2 rounded-lg bg-surface-alt p-3">
                        <div
                            v-for="h in [40, 62, 48, 80, 58, 92, 70, 100]"
                            :key="h"
                            class="flex-1 rounded-t bg-brand"
                            :style="{ height: h + '%', opacity: 0.45 + h / 200 }"
                        ></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tech strip -->
    <section class="border-y border-line bg-white py-6" aria-label="Technologies we use">
        <div class="container-x flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[15px] font-semibold text-navy">
            <span v-for="t in tech" :key="t" class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-sky"></span>{{ t }}</span>
        </div>
    </section>

    <!-- Services preview -->
    <section class="section">
        <div class="container-x">
            <SectionHeading
                eyebrow="What we do"
                title="Everything your business needs on the web"
                text="From a company website to a full ERP, we build it on Laravel."
            />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <Card v-for="(s, i) in services.slice(0, 6)" :key="s.id" v-reveal="{ delay: (i % 3) * 80 }">
                    <ServiceIcon :name="s.icon" />
                    <h3 class="mt-4 text-lg">{{ s.title }}</h3>
                    <p class="mt-2 text-[15px]">{{ s.summary }}</p>
                </Card>
            </div>
            <Link href="/services" class="mt-8 inline-flex items-center gap-1 font-semibold text-brand-dark hover:underline"
                >All services <ArrowRight class="h-4 w-4" aria-hidden="true"
            /></Link>
        </div>
    </section>

    <!-- Featured projects -->
    <section class="section bg-surface-alt">
        <div class="container-x">
            <SectionHeading
                eyebrow="Our work"
                title="Real systems for real businesses"
                text="A selection of applications we have built. Screenshots use sample data."
            />
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div v-for="(p, i) in projects" :key="p.id" v-reveal="{ delay: (i % 4) * 80 }"><ProjectCard :project="p" /></div>
            </div>
            <Link href="/projects" class="mt-8 inline-flex items-center gap-1 font-semibold text-brand-dark hover:underline"
                >All projects <ArrowRight class="h-4 w-4" aria-hidden="true"
            /></Link>
        </div>
    </section>

    <!-- How we work -->
    <section class="section">
        <div class="container-x">
            <SectionHeading eyebrow="How we work" title="A simple process, in four steps" center />
            <ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <li v-for="(s, i) in steps" :key="s.title" v-reveal="{ delay: i * 80 }" class="rounded-xl border border-line bg-white p-6">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-brand-dark text-white"
                            ><component :is="s.icon" class="h-5 w-5" aria-hidden="true"
                        /></span>
                        <span class="font-heading text-3xl font-bold text-line">{{ i + 1 }}</span>
                    </div>
                    <h3 class="mt-4 text-lg">{{ s.title }}</h3>
                    <p class="mt-2 text-[15px]">{{ s.text }}</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- Why us -->
    <section class="section bg-surface-alt">
        <div class="container-x">
            <SectionHeading eyebrow="Why AI Brain Technologies" title="Built on focus, not buzzwords" />
            <div class="grid gap-5 md:grid-cols-3">
                <Card v-for="w in why" :key="w.title" v-reveal>
                    <component :is="w.icon" class="h-7 w-7 text-brand-dark" aria-hidden="true" />
                    <h3 class="mt-4 text-lg">{{ w.title }}</h3>
                    <p class="mt-2 text-[15px]">{{ w.text }}</p>
                </Card>
            </div>
        </div>
    </section>

    <!-- Testimonials (only when published ones exist) -->
    <section v-if="testimonials.length" class="section">
        <div class="container-x">
            <SectionHeading eyebrow="Kind words" title="What clients say" />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="t in testimonials" :key="t.id" as="figure" :hover="false">
                    <blockquote class="text-[15px]">“{{ t.quote }}”</blockquote>
                    <figcaption class="mt-4 text-sm font-semibold text-navy">
                        {{ t.name }}<span v-if="t.company" class="font-normal text-ink">, {{ t.company }}</span>
                    </figcaption>
                </Card>
            </div>
        </div>
    </section>

    <!-- Founder note -->
    <section class="section">
        <div v-reveal class="container-x grid items-center gap-8 md:grid-cols-[220px_1fr] md:gap-12">
            <img
                src="/images/ayaz-480.webp"
                srcset="/images/ayaz-480.webp 480w, /images/ayaz-800.webp 800w"
                sizes="220px"
                alt="Muhammad Ayaz, Founder and CEO of AI Brain Technologies"
                width="1086"
                height="1448"
                loading="lazy"
                class="mx-auto aspect-[4/5] w-48 rounded-2xl border border-line object-cover md:w-full"
                style="object-position: 50% 18%"
            />
            <div>
                <p class="text-sm font-semibold tracking-wider text-brand-dark uppercase">A note from the founder</p>
                <p class="mt-3 text-xl leading-relaxed font-medium text-navy">
                    “I build every project the way I would want my own business system built: simple, fast and easy to maintain. When you work with us, you talk
                    to me directly.”
                </p>
                <p class="mt-4 font-semibold text-navy">Muhammad Ayaz <span class="font-normal text-ink">· Founder &amp; CEO</span></p>
                <Link href="/about" class="mt-4 inline-flex items-center gap-1 font-semibold text-brand-dark hover:underline"
                    >Read more about the founder <ArrowRight class="h-4 w-4" aria-hidden="true"
                /></Link>
            </div>
        </div>
    </section>

    <CtaBand />
</template>
