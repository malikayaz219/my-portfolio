<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Code2, Compass, Handshake, MessagesSquare, PenTool, Quote, Rocket, ShieldCheck, Sparkles } from 'lucide-vue-next';
import Button from '@/Components/Button.vue';
import Card from '@/Components/Card.vue';
import SectionHeading from '@/Components/SectionHeading.vue';
import CtaBand from '@/Components/CtaBand.vue';
import ServiceIcon from '@/Components/ServiceIcon.vue';
import ProjectCard from '@/Components/ProjectCard.vue';

defineProps({ services: Array, projects: Array, testimonials: Array });

const tech = ['Laravel', 'Vue', 'React', 'Next.js', 'Inertia', 'Tailwind', 'Bootstrap', 'MySQL', 'Docker'];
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

            <!-- Visual: real project screenshots in browser frames (sample data) -->
            <div v-if="projects.length" class="relative mx-auto w-full max-w-xl pb-10 lg:pb-14">
                <div class="absolute -inset-6 -z-10 rounded-[40px] bg-gradient-to-tr from-sky/25 via-transparent to-brand/20 blur-2xl" aria-hidden="true"></div>
                <div class="overflow-hidden rounded-xl border border-line bg-white shadow-2xl shadow-navy/15">
                    <div class="flex items-center gap-1.5 border-b border-line bg-surface-alt px-3 py-2.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-300"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-300"></span
                        ><span class="h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                        <span class="ml-3 truncate rounded bg-white px-3 py-0.5 text-xs text-slate-500">{{ projects[0].title }}</span>
                    </div>
                    <img v-if="projects[0].image" :src="projects[0].image.url" :alt="projects[0].image.alt" width="1280" height="800" class="block w-full" />
                </div>
                <div
                    v-if="projects[1]?.image"
                    class="absolute -right-3 bottom-0 w-[58%] overflow-hidden rounded-xl border border-line bg-white shadow-2xl shadow-navy/25 sm:-right-6"
                >
                    <div class="flex items-center gap-1 border-b border-line bg-surface-alt px-2.5 py-1.5">
                        <span class="h-2 w-2 rounded-full bg-red-300"></span><span class="h-2 w-2 rounded-full bg-amber-300"></span
                        ><span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    </div>
                    <img :src="projects[1].image.url" :alt="projects[1].image.alt" width="1280" height="800" loading="lazy" class="block w-full" />
                </div>
                <div class="absolute -left-3 bottom-4 hidden items-center gap-2 rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-navy shadow-lg sm:flex">
                    <Rocket class="h-4 w-4 text-brand" aria-hidden="true" />Built with Laravel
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
        <div class="container-x">
            <div
                v-reveal
                class="relative grid items-center gap-8 overflow-hidden rounded-3xl bg-gradient-to-br from-navy to-brand-deep p-8 text-white shadow-xl shadow-navy/20 md:grid-cols-[240px_1fr] md:gap-12 md:p-12"
            >
                <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-sky/20 blur-3xl" aria-hidden="true"></div>
                <Quote class="absolute top-8 right-10 h-24 w-24 text-white/10" aria-hidden="true" />
                <div class="relative mx-auto w-48 md:w-full">
                    <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-2xl border-2 border-sky/60" aria-hidden="true"></div>
                    <img
                        src="/images/ayaz-480.webp"
                        srcset="/images/ayaz-480.webp 480w, /images/ayaz-800.webp 800w"
                        sizes="240px"
                        alt="Muhammad Ayaz, Founder and CEO of AI Brain Technologies"
                        width="1086"
                        height="1448"
                        loading="lazy"
                        class="relative aspect-[4/5] w-full rounded-2xl object-cover"
                        style="object-position: 50% 18%"
                    />
                </div>
                <div class="relative">
                    <p class="text-sm font-semibold tracking-wider text-sky uppercase">A note from the founder</p>
                    <p class="mt-4 font-heading text-2xl leading-snug font-semibold text-white md:text-[28px]">
                        “I build every project the way I would want my own business system built: simple, fast and easy to maintain. When you work with us, you
                        talk to me directly.”
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <p class="font-semibold">Muhammad Ayaz <span class="font-normal text-white/70">· Founder &amp; CEO</span></p>
                        <Button href="/about" variant="outline-light">Read more about the founder <ArrowRight class="h-4 w-4" aria-hidden="true" /></Button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <CtaBand />
</template>
