<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PageHero from '@/Components/PageHero.vue';

const site = computed(() => usePage().props.site);
</script>

<template>
    <PageHero eyebrow="Legal" title="Privacy policy" />

    <section class="section">
        <div class="container-x max-w-3xl space-y-8">
            <div>
                <h2 class="text-2xl">What we collect</h2>
                <p class="mt-3">
                    When you use the contact form we receive the details you type in: your name, email address, optional phone number and company, the service
                    you are interested in, your budget range and your message. For spam protection we also record your IP address and browser details.
                </p>
            </div>
            <div>
                <h2 class="text-2xl">How we use it</h2>
                <p class="mt-3">The information is used only to reply to your enquiry. We do not sell it and we do not share it with third parties.</p>
            </div>
            <div>
                <h2 class="text-2xl">Deleting your data</h2>
                <p class="mt-3">
                    To have your message and details deleted, email
                    <a :href="`mailto:${site.email}`" class="font-semibold text-brand-dark underline">{{ site.email }}</a> and we will remove them.
                </p>
            </div>
            <div>
                <h2 class="text-2xl">Cookies</h2>
                <p class="mt-3">This website only uses the cookies needed to make the contact form work securely. It has no advertising or tracking cookies.</p>
            </div>
        </div>
    </section>
</template>
