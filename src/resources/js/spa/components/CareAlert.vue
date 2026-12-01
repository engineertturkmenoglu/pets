<template>
    <div :class="['rounded-xl border p-4', alertClass]">
        <div class="flex items-center gap-2">
            <span class="text-lg">{{ icon }}</span>
            <span class="text-sm font-semibold">{{ label }}</span>
        </div>
        <p v-if="record" class="mt-1 text-sm">
            {{ formattedRecordDate }}
            <span class="ml-1 text-xs opacity-70">({{ daysAgo }} gün önce)</span>
        </p>
        <p v-else class="mt-1 text-sm opacity-70">Kayıt yok</p>
        <p v-if="nextDueFormatted" class="mt-2 text-sm font-medium text-slate-800">
            Sonraki önerilen: <span class="tabular-nums">{{ nextDueFormatted }}</span>
            <span v-if="nextDueIsPast" class="ml-1 text-xs font-semibold text-red-600">(gecikmiş)</span>
        </p>
        <p v-else-if="!record" class="mt-1 text-xs text-slate-600">
            Standart aralık: her {{ interval }} günde bir — kayıt ekleyince sonraki tarih hesaplanır.
        </p>
        <p class="mt-1 text-xs font-medium">{{ statusText }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { formatDate } from '../utils/dateFormat';

const props = defineProps({
    icon: String,
    label: String,
    record: { type: [Object, null], default: null },
    interval: Number,
    /** Sunucudan gelen sonraki tarih (YYYY-MM-DD); yoksa son kayıt + interval hesaplanır */
    nextDue: { type: String, default: '' },
    dateField: { type: String, default: 'record_date' },
});

const recordDate = computed(() => props.record?.[props.dateField] || '');
const formattedRecordDate = computed(() => (recordDate.value ? formatDate(recordDate.value) : ''));
const daysAgo = computed(() => {
    if (!recordDate.value) return 999;
    return Math.floor((new Date() - new Date(recordDate.value)) / 86400000);
});
function addDaysIso(isoDate, days) {
    const n = Number(days);
    if (!isoDate || !Number.isFinite(n)) return '';
    const d = new Date(`${String(isoDate).slice(0, 10)}T12:00:00`);
    if (Number.isNaN(d.getTime())) return '';
    d.setDate(d.getDate() + n);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

const nextDueIso = computed(() => {
    if (props.nextDue) return props.nextDue;
    if (!recordDate.value) return '';
    const int = Number(props.interval);
    if (!Number.isFinite(int) || int <= 0) return '';
    return addDaysIso(recordDate.value, int);
});

const nextDueFormatted = computed(() => {
    const iso = nextDueIso.value;
    if (!iso) return '';
    return formatDate(iso);
});

const nextDueIsPast = computed(() => {
    const iso = nextDueIso.value;
    if (!iso) return false;
    const t = new Date(`${iso}T12:00:00`);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return t < today;
});

const isOverdue = computed(() => daysAgo.value > props.interval);
const isWarning = computed(() => !isOverdue.value && daysAgo.value > props.interval * 0.8);

const alertClass = computed(() => {
    if (!props.record || isOverdue.value) return 'border-red-200 bg-red-50 text-red-700';
    if (isWarning.value) return 'border-amber-200 bg-amber-50 text-amber-700';
    return 'border-emerald-200 bg-emerald-50 text-emerald-700';
});
const statusText = computed(() => {
    if (!props.record) return 'Hiç yapılmamış — acil yapılmalı';
    if (isOverdue.value) return 'Süresi geçti — yenilenmeli!';
    if (isWarning.value) return 'Yakında yenilenmeli';
    return 'Güncel ✓';
});
</script>
