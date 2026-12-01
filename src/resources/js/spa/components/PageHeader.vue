<template>
    <div class="mb-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex min-w-0 items-start gap-4">
            <div
                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl shadow-md ring-1 ring-black/[0.04]"
                :class="iconWrapClass"
            >
                <span class="text-2xl leading-none drop-shadow-sm">{{ emoji }}</span>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ title }}</h1>
                <p v-if="subtitle" class="mt-1.5 max-w-xl text-sm leading-relaxed text-slate-500">{{ subtitle }}</p>
            </div>
        </div>
        <div v-if="$slots.actions" class="flex shrink-0 flex-wrap items-center gap-3">
            <slot name="actions" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    emoji: { type: String, default: '📌' },
    /** teal | amber | violet | rose | slate */
    accent: { type: String, default: 'teal' },
});

const iconWrapClass = computed(() => {
    const m = {
        teal: 'bg-gradient-to-br from-teal-50 to-cyan-50 ring-teal-200/60',
        amber: 'bg-gradient-to-br from-amber-50 to-orange-50 ring-amber-200/60',
        violet: 'bg-gradient-to-br from-violet-50 to-indigo-50 ring-violet-200/60',
        rose: 'bg-gradient-to-br from-rose-50 to-pink-50 ring-rose-200/60',
        slate: 'bg-gradient-to-br from-slate-50 to-slate-100 ring-slate-200/60',
    };
    return m[props.accent] || m.teal;
});
</script>
