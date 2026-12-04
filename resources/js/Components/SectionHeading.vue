<script setup>
defineProps({
    eyebrow: String,
    title: { type: String, required: true },
    text: String,
    center: Boolean,
    tag: { type: String, default: 'h2' },
    light: Boolean,
});
</script>

<template>
    <div class="mb-10 max-w-2xl lg:mb-14" :class="center ? 'mx-auto text-center' : ''">
        <p v-if="eyebrow" class="mb-2 text-sm font-semibold tracking-wider uppercase" :class="light ? 'text-sky' : 'text-brand-dark'">{{ eyebrow }}</p>
        <component :is="tag" class="text-3xl sm:text-4xl" :class="light ? '!text-white' : ''">{{ title }}</component>
        <p v-if="text" class="mt-4 text-lg" :class="light ? 'text-white/80' : ''">{{ text }}</p>
    </div>
</template>
