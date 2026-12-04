<script setup>
defineProps({ light: Boolean });
</script>

<template>
    <span class="inline-flex items-center gap-2.5">
        <img src="/images/logo-mark.svg" alt="" width="46" height="38" class="h-9 w-auto" :class="light ? 'rounded bg-white p-1' : ''" />
        <span class="font-heading text-[17px] leading-tight font-bold tracking-tight" :class="light ? 'text-white' : 'text-navy'">
            AI Brain <span class="block text-[11px] font-semibold tracking-[0.22em] uppercase" :class="light ? 'text-white/70' : 'text-ink'">Technologies</span>
        </span>
    </span>
</template>
