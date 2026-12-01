<template>
    <div class="pb-8">
        <PageHeader
            :title="activityTitle"
            :subtitle="activitySubtitle"
            emoji="🏃"
            accent="teal"
        >
            <template v-if="pet" #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
                    @click="openModal"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Aktivite ekle
                </button>
            </template>
        </PageHeader>

        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white p-12 text-center text-slate-500">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">🐾</div>
            Önce bir evcil hayvan ekleyin veya üstten seçin.
        </div>

        <div v-else>
            <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
                <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                <p class="mt-4 text-sm text-slate-500">Kayıtlar yükleniyor…</p>
            </div>

            <div
                v-else-if="items.length === 0"
                class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
            >
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-cyan-50 text-3xl ring-1 ring-cyan-100">🏃</div>
                <h3 class="text-lg font-semibold text-slate-800">Henüz aktivite kaydı yok</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">Yürüyüş ve oyunları ekleyerek takibi başlatın.</p>
                <button type="button" class="mt-6 inline-flex rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-teal-600" @click="openModal">İlk kaydı ekle</button>
            </div>

            <ul v-else class="space-y-3">
                <li
                    v-for="a in items"
                    :key="a.id"
                    class="group grid grid-cols-[auto_minmax(0,1fr)] gap-x-3 gap-y-2.5 rounded-2xl border app-card-tint p-4 shadow-sm ring-1 ring-slate-100/60 transition hover:border-cyan-100 hover:shadow-md sm:gap-x-4 sm:p-5"
                >
                    <div class="flex items-center justify-center self-stretch">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-teal-50 text-xl ring-1 ring-cyan-100/80"
                            aria-hidden="true"
                        >
                            {{ typeIcon(a.activity_type) }}
                        </div>
                    </div>
                    <div class="flex min-w-0 flex-col gap-1.5 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                        <h3 class="text-base font-semibold leading-snug text-slate-900">{{ typeLabel(a.activity_type) }}</h3>
                        <div class="flex shrink-0 items-center gap-2">
                            <time
                                class="text-xs font-medium tabular-nums text-slate-500"
                                :datetime="a.started_at"
                            >
                                {{ formatDateTime(a.started_at) }}
                            </time>
                            <div class="flex items-center gap-0.5">
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-teal-50 hover:text-teal-700 sm:h-9 sm:w-9 sm:rounded-xl"
                                    title="Düzenle"
                                    @click="openEdit(a)"
                                >
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600 sm:h-9 sm:w-9 sm:rounded-xl"
                                    title="Sil"
                                    @click="del(a)"
                                >
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-start-2 space-y-2.5">
                        <dl v-if="a.duration_minutes || a.distance_km" class="max-w-md space-y-1 text-sm">
                            <div v-if="a.duration_minutes" class="grid grid-cols-[5rem_1fr] items-baseline gap-x-3">
                                <dt class="text-slate-500">Süre</dt>
                                <dd class="font-semibold tabular-nums text-teal-800">{{ a.duration_minutes }} dk</dd>
                            </div>
                            <div v-if="a.distance_km" class="grid grid-cols-[5rem_1fr] items-baseline gap-x-3">
                                <dt class="text-slate-500">Mesafe</dt>
                                <dd class="font-semibold tabular-nums text-sky-800">{{ a.distance_km }} km</dd>
                            </div>
                        </dl>
                        <p
                            v-if="a.notes"
                            class="rounded-lg border border-slate-200/60 bg-slate-50/70 px-3 py-2 text-sm leading-relaxed text-slate-700"
                        >
                            {{ a.notes }}
                        </p>
                    </div>
                </li>
            </ul>
        </div>

        <AppModal v-model="modalOpen" :title="editingId ? 'Aktiviteyi düzenle' : 'Aktivite ekle'" :subtitle="pet ? `${pet.name} için hareket` : ''" emoji="🏃" size="lg">
            <form class="space-y-5" @submit.prevent="submit">
                <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select v-model="form.activity_type" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                        <option v-for="t in actTypes" :key="t.value" :value="t.value">{{ t.icon }} {{ t.label }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Zaman</span>
                    <input v-model="form.started_at" type="datetime-local" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-medium text-slate-500">Süre (dk)</span>
                        <input v-model.number="form.duration_minutes" type="number" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-medium text-slate-500">Mesafe (km)</span>
                        <input v-model.number="form.distance_km" type="number" step="0.1" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Not</span>
                    <textarea v-model="form.notes" rows="3" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end sm:gap-3">
                    <button type="button" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100" @click="modalOpen = false">İptal</button>
                    <button type="submit" :disabled="saving" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md disabled:opacity-50">
                        <span v-if="saving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                        {{ saving ? 'Kaydediliyor…' : 'Kaydet' }}
                    </button>
                </div>
            </form>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { apiFetch } from '../api';
import { store, getActivePet } from '../store';
import { activityNavLabel } from '../speciesFeatures';
import PageHeader from '../components/PageHeader.vue';
import AppModal from '../components/AppModal.vue';
import { formatDateTime } from '../utils/dateFormat';

const pet = computed(() => getActivePet());

const activityTitle = computed(() => activityNavLabel(pet.value?.species));
const activitySubtitle = computed(() => {
    if (!pet.value) return 'Önce bir evcil hayvan seçin.';
    if (pet.value.species === 'bird') {
        return `${pet.value.name} — uçma, oyun ve hareket`;
    }
    return `${pet.value.name} — yürüyüş, oyun, eğitim`;
});
const items = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);
const formError = ref('');
const form = ref({ activity_type: 'walk', started_at: '', duration_minutes: null, distance_km: null, notes: '' });

const actTypes = [
    { value: 'walk', label: 'Yürüyüş', icon: '🚶' },
    { value: 'play', label: 'Oyun', icon: '🎾' },
    { value: 'training', label: 'Eğitim', icon: '🎓' },
    { value: 'swim', label: 'Yüzme', icon: '🏊' },
    { value: 'park', label: 'Park', icon: '🌳' },
    { value: 'other', label: 'Diğer', icon: '📝' },
];
function typeIcon(t) { return actTypes.find((a) => a.value === t)?.icon || '🏃'; }
function typeLabel(t) { return actTypes.find((a) => a.value === t)?.label || t; }

function toDatetimeLocal(s) {
    if (!s) return '';
    const d = new Date(s);
    if (Number.isNaN(d.getTime())) return String(s).slice(0, 16);
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

async function load() {
    if (!pet.value) {
        loading.value = false;
        items.value = [];
        return;
    }
    loading.value = true;
    try {
        const r = await apiFetch(`/pets/${pet.value.id}/activities`);
        items.value = r.data || [];
    } catch {
        items.value = [];
    } finally {
        loading.value = false;
    }
}

function openModal() {
    editingId.value = null;
    form.value = { activity_type: 'walk', started_at: new Date().toISOString().slice(0, 16), duration_minutes: null, distance_km: null, notes: '' };
    formError.value = '';
    modalOpen.value = true;
}

function openEdit(a) {
    editingId.value = a.id;
    form.value = {
        activity_type: a.activity_type,
        started_at: toDatetimeLocal(a.started_at),
        duration_minutes: a.duration_minutes != null ? Number(a.duration_minutes) : null,
        distance_km: a.distance_km != null ? Number(a.distance_km) : null,
        notes: a.notes || '',
    };
    formError.value = '';
    modalOpen.value = true;
}

async function submit() {
    formError.value = '';
    saving.value = true;
    try {
        if (editingId.value) {
            await apiFetch(`/pets/${pet.value.id}/activities/${editingId.value}`, { method: 'PATCH', json: form.value });
        } else {
            await apiFetch(`/pets/${pet.value.id}/activities`, { method: 'POST', json: form.value });
        }
        modalOpen.value = false;
        editingId.value = null;
        await load();
    } catch (e) {
        formError.value = e.body?.errors ? Object.values(e.body.errors).flat().join(' ') : e.message;
    } finally {
        saving.value = false;
    }
}

async function del(a) {
    if (!confirm('Bu kaydı silmek istediğinize emin misiniz?')) return;
    try {
        await apiFetch(`/pets/${pet.value.id}/activities/${a.id}`, { method: 'DELETE' });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => { if (v) load(); });
</script>
