<script setup>
import Button from './Button.vue';

defineProps({
    title: { type: String, default: "Have an idea? Let's build it." },
    text: { type: String, default: 'Tell us what you need and we will reply within 24 hours.' },
});
</script>

<template>
    <section class="bg-navy py-10 lg:py-12">
        <div v-reveal class="container-x flex flex-col items-start gap-6 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <h2 class="text-2xl !text-white sm:text-3xl">{{ title }}</h2>
                <p class="mt-2 text-white/80">{{ text }}</p>
            </div>
            <Button href="/contact" variant="light">Contact us</Button>
        </div>
    </section>
</template>
