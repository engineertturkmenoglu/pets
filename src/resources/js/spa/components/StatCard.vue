<template>
    <div
        class="group rounded-2xl border app-card-tint p-5 shadow-sm ring-1 ring-teal-100/40 transition duration-300 hover:-translate-y-0.5 hover:shadow-md hover:ring-teal-200/50"
        :class="accentBorderClass"
    >
        <div class="mb-2 flex items-center gap-2 text-teal-900/55">
            <span class="text-lg transition-transform duration-300 group-hover:scale-110">{{ icon }}</span>
            <span class="text-xs font-semibold uppercase tracking-wide">{{ label }}</span>
        </div>
        <p class="text-xl font-bold tracking-tight text-slate-900">{{ value }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    icon: String,
    label: String,
    value: String,
    /** teal | amber | blue | purple — sol vurgu çizgisi */
    color: { type: String, default: 'teal' },
});

const accentBorderClass = computed(() => {
    const m = {
        teal: 'border-l-[3px] border-l-teal-500/90',
        amber: 'border-l-[3px] border-l-amber-400/90',
        blue: 'border-l-[3px] border-l-sky-500/90',
        purple: 'border-l-[3px] border-l-violet-500/90',
    };
    return m[props.color] || m.teal;
});
</script>
