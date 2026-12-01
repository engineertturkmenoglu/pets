<template>
    <div class="pb-8">
        <PageHeader title="Bildirimler" subtitle="Bakım hatırlatmaları ve sistem bildirimleri" emoji="🔔" accent="slate">
            <template #actions>
                <button
                    v-if="unreadCount > 0"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-teal-200/50 bg-gradient-to-br from-white/90 to-teal-50/40 px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-teal-300 hover:from-teal-50 hover:to-cyan-50 hover:text-teal-900"
                    @click="markAllRead"
                >
                    Tümünü okundu yap
                    <span class="rounded-full bg-teal-100 px-2 py-0.5 text-xs font-bold text-teal-800">{{ unreadCount }}</span>
                </button>
            </template>
        </PageHeader>

        <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
            <p class="mt-4 text-sm text-slate-500">Bildirimler yükleniyor…</p>
        </div>

        <div
            v-else-if="notifications.length === 0"
            class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
        >
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl ring-1 ring-slate-200">🔔</div>
            <h3 class="text-lg font-semibold text-slate-800">Henüz bildirim yok</h3>
            <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">Bakım hatırlatmaları burada görünecek.</p>
        </div>

        <div v-else class="space-y-3">
            <div
                v-for="n in notifications"
                :key="n.id"
                :class="[
                    'flex cursor-pointer gap-4 rounded-2xl border p-4 shadow-sm ring-1 transition sm:p-5',
                    !n.read_at
                        ? 'border-teal-100 bg-teal-50/40 ring-teal-100/80 hover:bg-teal-50/70'
                        : 'border-teal-100/50 app-card-tint ring-teal-100/45 hover:border-teal-200 hover:shadow-md',
                ]"
                @click="handleClick(n)"
            >
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl text-xl ring-1" :class="iconBg(n)">
                    {{ notifIcon(n) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900">{{ n.data.title }}</p>
                            <p class="mt-0.5 text-sm text-slate-600">{{ n.data.body }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <span v-if="!n.read_at" class="h-2.5 w-2.5 rounded-full bg-teal-500" />
                            <span :class="statusBadge(n)" class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide">{{ statusLabel(n) }}</span>
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span>{{ formatDateTime(n.created_at) }}</span>
                        <span>{{ timeAgo(n.created_at) }}</span>
                        <span v-if="n.data.pet_name" class="rounded-full bg-teal-50/90 px-2 py-0.5 ring-1 ring-teal-200/60">🐾 {{ n.data.pet_name }}</span>
                        <span v-if="n.data.care_type" class="rounded-full bg-cyan-50/90 px-2 py-0.5 ring-1 ring-cyan-200/60">{{ careLabel(n.data.care_type) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { apiFetch } from '../api';
import { setActivePet } from '../store';
import PageHeader from '../components/PageHeader.vue';
import { formatDateTime } from '../utils/dateFormat';

const router = useRouter();
const notifications = ref([]);
const unreadCount = ref(0);
const loading = ref(true);

async function load() {
    loading.value = true;
    try {
        const res = await apiFetch('/notifications');
        notifications.value = res.data || [];
        unreadCount.value = res.unread_count || 0;
    } catch {
        notifications.value = [];
    } finally {
        loading.value = false;
    }
}

async function markAllRead() {
    try {
        await apiFetch('/notifications/mark-all-read', { method: 'POST', json: {} });
        notifications.value = notifications.value.map((n) => ({ ...n, read_at: n.read_at || new Date().toISOString() }));
        unreadCount.value = 0;
    } catch { /* ignore */ }
}

async function handleClick(n) {
    if (!n.read_at) {
        try {
            await apiFetch(`/notifications/${n.id}/read`, { method: 'PUT', json: {} });
            n.read_at = new Date().toISOString();
            unreadCount.value = Math.max(0, unreadCount.value - 1);
        } catch { /* ignore */ }
    }

    if (n.data.pet_id) {
        setActivePet(n.data.pet_id);
    }
    if (n.data.category === 'care_reminder') {
        router.push('/care-schedule');
    }
}

function notifIcon(n) {
    const ct = n.data.care_type;
    if (ct === 'deworming') return '💊';
    if (ct === 'flea_tick') return '🦟';
    if (ct === 'vet_checkup') return '🏥';
    if (ct === 'dental') return '🦷';
    if (ct === 'weight_check') return '⚖️';
    if (ct === 'grooming' || ct === 'nail_trim' || ct === 'ear_cleaning') return '✂️';
    if (ct === 'eye_cleaning') return '👁️';
    if (ct === 'nutrition_review') return '🥗';
    if (n.type === 'VaccinationDueNotification') return '💉';
    return '🔔';
}

function iconBg(n) {
    const s = n.data.status;
    if (s === 'overdue' || s === 'never_done') return 'bg-red-50 ring-red-100';
    if (s === 'due_soon') return 'bg-amber-50 ring-amber-100';
    return 'bg-slate-50 ring-slate-200';
}

function statusBadge(n) {
    const s = n.data.status;
    if (s === 'overdue') return 'bg-red-100 text-red-700';
    if (s === 'never_done') return 'bg-red-100 text-red-700';
    if (s === 'due_soon') return 'bg-amber-100 text-amber-800';
    return 'bg-slate-100 text-slate-600';
}

function statusLabel(n) {
    const s = n.data.status;
    if (s === 'overdue') return 'Gecikmiş';
    if (s === 'never_done') return 'Yapılmadı';
    if (s === 'due_soon') return 'Yaklaşıyor';
    return 'Bilgi';
}

const careLabels = {
    deworming: 'İç parazit',
    flea_tick: 'Dış parazit',
    vet_checkup: 'Vet. kontrolü',
    dental: 'Diş bakımı',
    grooming: 'Bakım',
    nail_trim: 'Tırnak',
    ear_cleaning: 'Kulak',
    eye_cleaning: 'Göz',
    weight_check: 'Kilo',
    nutrition_review: 'Beslenme',
};
function careLabel(t) { return careLabels[t] || t; }

function timeAgo(dateStr) {
    const d = new Date(dateStr);
    const diff = Math.floor((new Date() - d) / 1000);
    if (diff < 60) return 'Az önce';
    if (diff < 3600) return `${Math.floor(diff / 60)} dk önce`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} saat önce`;
    if (diff < 604800) return `${Math.floor(diff / 86400)} gün önce`;
    return '';
}

onMounted(load);
</script>
