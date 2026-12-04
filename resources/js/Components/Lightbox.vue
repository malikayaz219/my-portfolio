<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { ChevronLeft, ChevronRight, X } from 'lucide-vue-next';

const props = defineProps({ images: { type: Array, required: true } }); // [{ url, alt }]
const current = ref(null);
const closeBtn = ref(null);
let opener = null;

const isOpen = computed(() => current.value !== null);

function open(i, event) {
    opener = event?.currentTarget ?? null;
    current.value = i;
}
function close() {
    current.value = null;
    opener?.focus();
}
const step = (d) => (current.value = (current.value + d + props.images.length) % props.images.length);

function onKey(e) {
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') step(1);
    if (e.key === 'ArrowLeft') step(-1);
}

watch(isOpen, async (v) => {
    if (v) {
        window.addEventListener('keydown', onKey);
        document.body.style.overflow = 'hidden';
        await nextTick();
        closeBtn.value?.focus();
    } else {
        window.removeEventListener('keydown', onKey);
        document.body.style.overflow = '';
    }
});
onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKey);
    document.body.style.overflow = '';
});
</script>

<template>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <button
            v-for="(img, i) in images"
            :key="img.url"
            type="button"
            class="group overflow-hidden rounded-xl border border-line bg-white text-left transition hover:-translate-y-0.5"
            :aria-label="`Enlarge: ${img.alt}`"
            @click="open(i, $event)"
        >
            <img :src="img.url" :alt="img.alt" width="1280" height="800" loading="lazy" class="aspect-[16/10] w-full object-cover object-top" />
        </button>
    </div>

    <Teleport to="body">
        <div
            v-if="isOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-navy/90 p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Screenshot viewer"
            @click.self="close"
        >
            <button ref="closeBtn" type="button" class="absolute top-4 right-4 rounded-full bg-white p-2 text-navy" aria-label="Close" @click="close">
                <X class="h-6 w-6" />
            </button>
            <button
                v-if="images.length > 1"
                type="button"
                class="absolute left-2 rounded-full bg-white p-2 text-navy sm:left-6"
                aria-label="Previous screenshot"
                @click="step(-1)"
            >
                <ChevronLeft class="h-6 w-6" />
            </button>
            <img :src="images[current].url" :alt="images[current].alt" class="max-h-[85vh] max-w-full rounded-lg bg-white object-contain" />
            <button
                v-if="images.length > 1"
                type="button"
                class="absolute right-2 rounded-full bg-white p-2 text-navy sm:right-6"
                aria-label="Next screenshot"
                @click="step(1)"
            >
                <ChevronRight class="h-6 w-6" />
            </button>
        </div>
    </Teleport>
</template>
