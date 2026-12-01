<template>
    <router-link
        :to="to"
        class="group mb-0.5 flex items-center gap-2 rounded-lg px-2 py-1.5 text-xs font-medium leading-snug text-slate-600 transition-all duration-200 hover:bg-teal-100/50 hover:text-teal-950"
        active-class="!bg-gradient-to-r !from-teal-50 !to-cyan-50/60 !text-teal-900 !shadow-sm !ring-1 !ring-teal-100/80 !font-semibold"
        @click="onNavClick"
    >
        <span class="flex w-5 shrink-0 justify-center text-sm transition-transform duration-200 group-hover:scale-110">{{ icon }}</span>
        <span class="min-w-0 flex-1 truncate">{{ label }}</span>
    </router-link>
</template>

<script setup>
import { inject } from 'vue';

const props = defineProps({
    to: { type: String, required: true },
    icon: { type: String, required: true },
    label: { type: String, required: true },
    /** true ise mobilde menüyü kapatma (ör. Profil) */
    skipMobileClose: { type: Boolean, default: false },
});

const closeMobileSidebar = inject('closeMobileSidebar', null);

function onNavClick() {
    if (!props.skipMobileClose) {
        closeMobileSidebar?.();
    }
}
</script>
