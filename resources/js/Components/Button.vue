<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    variant: { type: String, default: 'primary' }, // primary | secondary | light | outline-light
    type: { type: String, default: 'button' },
    block: Boolean,
});

const external = computed(() => props.href && /^(https?:|mailto:|tel:)/.test(props.href));

const classes = computed(() => [
    'inline-flex h-11 items-center justify-center gap-2 rounded-lg px-5 text-[15px] font-semibold transition duration-200 hover:-translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0',
    props.block ? 'w-full' : '',
    {
        primary: 'bg-brand-dark text-white hover:bg-brand-deep',
        secondary: 'border border-brand-dark bg-white text-brand-dark hover:bg-surface-alt',
        light: 'bg-white text-navy hover:bg-surface-alt',
        'outline-light': 'border border-white/60 text-white hover:bg-white/10',
    }[props.variant],
]);
</script>

<template>
    <a
        v-if="external"
        :href="href"
        :class="classes"
        :target="href.startsWith('http') ? '_blank' : undefined"
        :rel="href.startsWith('http') ? 'noopener noreferrer' : undefined"
    >
        <slot />
    </a>
    <Link v-else-if="href" :href="href" :class="classes"><slot /></Link>
    <button v-else :type="type" :class="classes"><slot /></button>
</template>
