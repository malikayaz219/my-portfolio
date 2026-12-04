<script setup>
import { computed } from 'vue';
import { Code, Globe, Layers, LayoutDashboard, Plug, Server, ShoppingCart, Wrench } from 'lucide-vue-next';

const props = defineProps({ name: String });
const map = {
    code: Code,
    'layout-dashboard': LayoutDashboard,
    globe: Globe,
    layers: Layers,
    plug: Plug,
    'shopping-cart': ShoppingCart,
    wrench: Wrench,
    server: Server,
};
const icon = computed(() => map[props.name] ?? Code);
</script>

<template>
    <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-sky/10 text-brand-dark">
        <component :is="icon" class="h-5 w-5" aria-hidden="true" />
    </span>
</template>
