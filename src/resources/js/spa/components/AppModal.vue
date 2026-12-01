<template>
    <Teleport to="body">
        <Transition name="app-modal">
            <div
                v-if="modelValue"
                class="fixed inset-0 z-50 flex items-end justify-center p-4 pb-[max(1rem,env(safe-area-inset-bottom))] sm:items-center sm:p-6"
                role="dialog"
                aria-modal="true"
                :aria-labelledby="titleId"
            >
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="close" />
                <div
                    class="app-card-tint-deep relative z-10 max-h-[min(92vh,720px)] w-full overflow-y-auto rounded-3xl border shadow-2xl shadow-teal-900/12 ring-1 ring-teal-200/40"
                    :class="maxWidthClass"
                    @click.stop
                >
                    <div
                        v-if="title || subtitle || emoji || $slots.header"
                        class="relative border-b border-slate-100/90 bg-gradient-to-br from-teal-50 via-white to-cyan-50/60 px-6 pb-5 pt-6"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <div v-if="emoji" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-50 to-cyan-50 shadow-md ring-1 ring-teal-200/50">
                                    <span class="text-xl">{{ emoji }}</span>
                                </div>
                                <div class="min-w-0">
                                    <h3 :id="titleId" class="text-lg font-bold text-slate-900">{{ title }}</h3>
                                    <p v-if="subtitle" class="text-sm text-slate-500">{{ subtitle }}</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                aria-label="Kapat"
                                @click="close"
                            >
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <slot name="header" />
                    </div>
                    <div :class="bodyPaddingClass">
                        <slot />
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    emoji: { type: String, default: '' },
    /** sm | md | lg */
    size: { type: String, default: 'md' },
    /** p-0 ile tam genişlik form kullanımı */
    flushBody: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const uid = Math.random().toString(36).slice(2);
const titleId = computed(() => `app-modal-title-${uid}`);

const maxWidthClass = computed(() => {
    const m = { sm: 'max-w-sm', md: 'max-w-md', lg: 'max-w-lg', xl: 'max-w-xl' };
    return m[props.size] || m.md;
});

const bodyPaddingClass = computed(() => (props.flushBody ? '' : 'px-6 py-6'));

function close() {
    emit('update:modelValue', false);
}
</script>

<style scoped>
.app-modal-enter-active,
.app-modal-leave-active {
    transition: opacity 0.2s ease;
}
.app-modal-enter-active .relative.z-10,
.app-modal-leave-active .relative.z-10 {
    transition: transform 0.25s ease, opacity 0.2s ease;
}
.app-modal-enter-from,
.app-modal-leave-to {
    opacity: 0;
}
.app-modal-enter-from .relative.z-10,
.app-modal-leave-to .relative.z-10 {
    opacity: 0;
    transform: translateY(12px) scale(0.98);
}
@media (min-width: 640px) {
    .app-modal-enter-from .relative.z-10,
    .app-modal-leave-to .relative.z-10 {
        transform: scale(0.96);
    }
}
</style>
