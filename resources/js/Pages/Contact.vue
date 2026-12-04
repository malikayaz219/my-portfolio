<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { CheckCircle2, Mail, MessageCircle, Phone } from 'lucide-vue-next';
import PageHero from '@/Components/PageHero.vue';
import Button from '@/Components/Button.vue';

defineProps({ services: Array, budgets: Array });

const page = usePage();
const site = computed(() => page.props.site);
const success = computed(() => page.props.flash?.success);

const form = useForm({ name: '', email: '', phone: '', company: '', service: '', budget: '', message: '', website: '' });
const submit = () => form.post('/contact', { preserveScroll: true, onSuccess: () => form.reset() });
</script>

<template>
    <PageHero eyebrow="Contact" title="Tell us about your project." text="Fill in the form and we will reply within 24 hours." />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-[1fr_340px]">
            <div>
                <div v-if="success" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-900" role="status">
                    <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0" aria-hidden="true" />
                    <p>{{ success }}</p>
                </div>

                <form class="grid gap-5 sm:grid-cols-2" novalidate @submit.prevent="submit">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-navy">Name *</label>
                        <input
                            id="name"
                            v-model="form.name"
                            class="field"
                            :class="{ 'field-error': form.errors.name }"
                            autocomplete="name"
                            required
                            :aria-invalid="!!form.errors.name"
                            aria-describedby="name-error"
                        />
                        <p v-if="form.errors.name" id="name-error" class="mt-1 text-sm text-red-700">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-navy">Email *</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="field"
                            :class="{ 'field-error': form.errors.email }"
                            autocomplete="email"
                            required
                            :aria-invalid="!!form.errors.email"
                            aria-describedby="email-error"
                        />
                        <p v-if="form.errors.email" id="email-error" class="mt-1 text-sm text-red-700">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-semibold text-navy">Phone</label>
                        <input id="phone" v-model="form.phone" type="tel" class="field" autocomplete="tel" />
                        <p v-if="form.errors.phone" class="mt-1 text-sm text-red-700">{{ form.errors.phone }}</p>
                    </div>
                    <div>
                        <label for="company" class="mb-1.5 block text-sm font-semibold text-navy">Company</label>
                        <input id="company" v-model="form.company" class="field" autocomplete="organization" />
                    </div>
                    <div>
                        <label for="service" class="mb-1.5 block text-sm font-semibold text-navy">Service</label>
                        <select id="service" v-model="form.service" class="field">
                            <option value="">Select a service</option>
                            <option v-for="s in services" :key="s" :value="s">{{ s }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="budget" class="mb-1.5 block text-sm font-semibold text-navy">Budget (optional)</label>
                        <select id="budget" v-model="form.budget" class="field">
                            <option value="">Select a budget</option>
                            <option v-for="b in budgets" :key="b" :value="b">{{ b }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="mb-1.5 block text-sm font-semibold text-navy">Message *</label>
                        <textarea
                            id="message"
                            v-model="form.message"
                            rows="6"
                            class="field !h-auto py-3"
                            :class="{ 'field-error': form.errors.message }"
                            required
                            :aria-invalid="!!form.errors.message"
                            aria-describedby="message-error"
                        ></textarea>
                        <p v-if="form.errors.message" id="message-error" class="mt-1 text-sm text-red-700">{{ form.errors.message }}</p>
                    </div>

                    <!-- Honeypot: hidden from people, bots fill it in -->
                    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input id="website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                    </div>

                    <div class="sm:col-span-2">
                        <Button type="submit" :class="form.processing ? 'pointer-events-none opacity-70' : ''">{{
                            form.processing ? 'Sending...' : 'Send message'
                        }}</Button>
                    </div>
                </form>
            </div>

            <aside class="h-fit rounded-xl border border-line bg-surface-alt p-6">
                <h2 class="text-xl">Prefer to talk?</h2>
                <ul class="mt-5 space-y-4">
                    <li>
                        <a :href="`mailto:${site.email}`" class="inline-flex items-start gap-3 font-medium break-all text-navy hover:text-brand-dark"
                            ><Mail class="mt-0.5 h-5 w-5 shrink-0 text-brand-dark" aria-hidden="true" />{{ site.email }}</a
                        >
                    </li>
                    <li>
                        <a :href="`tel:${site.phone.replace(/\s/g, '')}`" class="inline-flex items-center gap-3 font-medium text-navy hover:text-brand-dark"
                            ><Phone class="h-5 w-5 text-brand-dark" aria-hidden="true" />{{ site.phone }}</a
                        >
                    </li>
                    <li>
                        <Button :href="site.whatsapp" block><MessageCircle class="h-4 w-4" aria-hidden="true" />Chat on WhatsApp</Button>
                    </li>
                </ul>
                <p class="mt-5 text-sm">We reply within 24 hours.</p>
            </aside>
        </div>
    </section>
</template>
