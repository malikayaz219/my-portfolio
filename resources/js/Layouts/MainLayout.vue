<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Github, Linkedin, Mail, Menu, MessageCircle, Phone, X } from 'lucide-vue-next';
import Logo from '@/Components/Logo.vue';
import Button from '@/Components/Button.vue';
import SeoHead from '@/Components/SeoHead.vue';

const page = usePage();
const site = computed(() => page.props.site);
const seo = computed(() => page.props.seo);
const menuOpen = ref(false);
const year = new Date().getFullYear();

const links = [
    { label: 'Home', href: '/' },
    { label: 'About', href: '/about' },
    { label: 'Services', href: '/services' },
    { label: 'Projects', href: '/projects' },
    { label: 'Contact', href: '/contact' },
];

const isActive = (href) => (href === '/' ? page.url === '/' : page.url.startsWith(href));
watch(
    () => page.url,
    () => (menuOpen.value = false),
);
</script>

<template>
    <SeoHead v-if="seo" :seo="seo" />
    <a href="#main" class="sr-only z-[60] rounded bg-white px-4 py-2 font-semibold text-navy focus:not-sr-only focus:fixed focus:top-4 focus:left-4"
        >Skip to content</a
    >

    <header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
        <div class="container-x flex h-[68px] items-center justify-between gap-4">
            <Link href="/" aria-label="AI Brain Technologies, home"><Logo /></Link>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
                <Link
                    v-for="l in links"
                    :key="l.href"
                    :href="l.href"
                    class="rounded-md px-3 py-2 text-[15px] font-medium transition hover:text-brand-dark"
                    :class="isActive(l.href) ? 'text-brand-dark' : 'text-navy'"
                    :aria-current="isActive(l.href) ? 'page' : undefined"
                    >{{ l.label }}</Link
                >
                <Button href="/contact" class="ml-3">Start a Project</Button>
            </nav>

            <button
                type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-line text-navy lg:hidden"
                :aria-expanded="menuOpen"
                aria-controls="mobile-menu"
                aria-label="Toggle menu"
                @click="menuOpen = !menuOpen"
            >
                <X v-if="menuOpen" class="h-5 w-5" /><Menu v-else class="h-5 w-5" />
            </button>
        </div>

        <nav v-show="menuOpen" id="mobile-menu" class="border-t border-line bg-white lg:hidden" aria-label="Mobile">
            <div class="container-x flex flex-col gap-1 py-4">
                <Link
                    v-for="l in links"
                    :key="l.href"
                    :href="l.href"
                    class="rounded-lg px-3 py-3 font-medium"
                    :class="isActive(l.href) ? 'bg-surface-alt text-brand-dark' : 'text-navy'"
                    >{{ l.label }}</Link
                >
                <Button href="/contact" block class="mt-2">Start a Project</Button>
            </div>
        </nav>
    </header>

    <main id="main"><slot /></main>

    <footer class="border-t border-white/10 bg-navy text-sm text-white/80">
        <div class="container-x grid gap-8 py-8 md:grid-cols-2 lg:grid-cols-[2fr_1fr_1.4fr]">
            <div>
                <Logo light />
                <p class="mt-3 max-w-md">Laravel web apps that run your business. {{ site.tagline }}</p>
                <div class="mt-4 flex gap-3">
                    <a
                        :href="site.github"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="GitHub, founder profile"
                        class="rounded-lg border border-white/30 p-2 hover:bg-white/10"
                        ><Github class="h-5 w-5"
                    /></a>
                    <a
                        :href="site.linkedin"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="LinkedIn, founder profile"
                        class="rounded-lg border border-white/30 p-2 hover:bg-white/10"
                        ><Linkedin class="h-5 w-5"
                    /></a>
                </div>
            </div>
            <div>
                <h2 class="mb-3 text-base !text-white">Quick links</h2>
                <ul class="space-y-1.5">
                    <li v-for="l in links" :key="l.href">
                        <Link :href="l.href" class="hover:text-white">{{ l.label }}</Link>
                    </li>
                    <li><Link href="/privacy" class="hover:text-white">Privacy</Link></li>
                </ul>
            </div>
            <div>
                <h2 class="mb-3 text-base !text-white">Get in touch</h2>
                <ul class="space-y-2">
                    <li>
                        <a :href="`mailto:${site.email}`" class="inline-flex items-start gap-2 hover:text-white"
                            ><Mail class="mt-1 h-4 w-4 shrink-0" />{{ site.email }}</a
                        >
                    </li>
                    <li>
                        <a :href="`tel:${site.phone.replace(/\s/g, '')}`" class="inline-flex items-center gap-2 hover:text-white"
                            ><Phone class="h-4 w-4" />{{ site.phone }}</a
                        >
                    </li>
                    <li>
                        <Button :href="site.whatsapp" variant="outline-light"><MessageCircle class="h-4 w-4" />WhatsApp</Button>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/15 py-4 text-center text-xs">© {{ year }} AI Brain Technologies</div>
    </footer>
</template>
