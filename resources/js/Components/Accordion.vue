<script setup>
import { ref } from 'vue';
import { ChevronDown } from 'lucide-vue-next';

defineProps({ items: { type: Array, required: true } }); // [{ id, question, answer }]
const open = ref(null);
</script>

<template>
    <div class="divide-y divide-line rounded-xl border border-line bg-white">
        <div v-for="item in items" :key="item.id">
            <h3 class="!font-sans text-base">
                <button
                    type="button"
                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold text-navy"
                    :aria-expanded="open === item.id"
                    :aria-controls="`faq-${item.id}`"
                    @click="open = open === item.id ? null : item.id"
                >
                    {{ item.question }}
                    <ChevronDown
                        class="h-5 w-5 shrink-0 text-brand-dark transition-transform"
                        :class="open === item.id ? 'rotate-180' : ''"
                        aria-hidden="true"
                    />
                </button>
            </h3>
            <div v-show="open === item.id" :id="`faq-${item.id}`" role="region" class="px-5 pb-5 text-ink">{{ item.answer }}</div>
        </div>
    </div>
</template>
