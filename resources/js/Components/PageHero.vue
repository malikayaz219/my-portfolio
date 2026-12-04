<script setup>
defineProps({ eyebrow: String, title: { type: String, required: true }, text: String });
</script>

<template>
    <section class="border-b border-line bg-surface-alt py-14 lg:py-20">
        <div class="container-x max-w-4xl">
            <p v-if="eyebrow" class="mb-2 text-sm font-semibold tracking-wider text-brand-dark uppercase">{{ eyebrow }}</p>
            <h1 class="text-4xl sm:text-5xl">{{ title }}</h1>
            <p v-if="text" class="mt-5 max-w-2xl text-lg">{{ text }}</p>
            <slot />
        </div>
    </section>
</template>
