<script setup>
defineProps({ as: { type: String, default: 'div' }, hover: { type: Boolean, default: true } });
</script>

<template>
    <component
        :is="as"
        class="rounded-xl border border-line bg-white p-6 transition duration-200"
        :class="hover ? 'hover:-translate-y-0.5 hover:border-sky/60' : ''"
    >
        <slot />
    </component>
</template>
