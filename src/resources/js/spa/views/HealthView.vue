<template>
    <div class="pb-8">
        <PageHeader
            title="Sağlık kayıtları"
            :subtitle="pet ? `${pet.name} — iç/dış parazit, vet, ilaç, bakım` : 'Önce bir evcil hayvan seçin.'"
            emoji="🏥"
            accent="rose"
        >
            <template v-if="pet" #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
                    @click="openModal"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Kayıt ekle
                </button>
            </template>
        </PageHeader>

        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white p-12 text-center text-slate-500">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-50 text-3xl ring-1 ring-rose-100">🐾</div>
            Önce bir evcil hayvan ekleyin.
        </div>

        <div v-else>
            <div class="mb-6 flex flex-wrap gap-2">
                <button
                    v-for="t in healthTypes"
                    :key="t.value"
                    type="button"
                    :class="[
                        'rounded-full px-4 py-2 text-xs font-semibold transition',
                        filter === t.value
                            ? 'bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-md'
                            : 'border border-teal-100/50 app-card-tint text-slate-600 ring-1 ring-teal-100/40 hover:border-teal-200 hover:text-teal-800',
                    ]"
                    @click="filter = filter === t.value ? null : t.value"
                >
                    {{ t.icon }} {{ t.label }}
                </button>
            </div>

            <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
                <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                <p class="mt-4 text-sm text-slate-500">Kayıtlar yükleniyor…</p>
            </div>

            <div
                v-else-if="filtered.length === 0"
                class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
            >
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-50 text-3xl ring-1 ring-rose-100">📋</div>
                <h3 class="text-lg font-semibold text-slate-800">Kayıt yok</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">Filtreyi temizleyin veya yeni kayıt ekleyin.</p>
                <button type="button" class="mt-6 inline-flex rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-teal-600" @click="openModal">Kayıt ekle</button>
            </div>

            <ul v-else class="space-y-3">
                <li
                    v-for="r in filtered"
                    :key="r.id"
                    class="group grid grid-cols-[auto_minmax(0,1fr)] gap-x-3 gap-y-2.5 rounded-2xl border app-card-tint p-4 shadow-sm ring-1 ring-slate-100/60 transition hover:border-rose-100 hover:shadow-md sm:gap-x-4 sm:p-5"
                >
                    <div class="flex items-center justify-center self-stretch">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-rose-50 to-pink-50 text-xl ring-1 ring-rose-100/80"
                            aria-hidden="true"
                        >
                            {{ tIcon(r.type) }}
                        </div>
                    </div>
                    <div class="flex min-w-0 flex-col gap-1.5 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                        <h3 class="text-base font-semibold leading-snug text-slate-900">{{ r.title }}</h3>
                        <div class="flex shrink-0 items-center gap-2">
                            <time class="text-xs font-medium tabular-nums text-slate-500">
                                {{ formatDate(r.record_date) }}
                            </time>
                            <div class="flex items-center gap-0.5">
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-teal-50 hover:text-teal-700 sm:h-9 sm:w-9 sm:rounded-xl"
                                    title="Düzenle"
                                    @click="openEdit(r)"
                                >
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600 sm:h-9 sm:w-9 sm:rounded-xl"
                                    title="Sil"
                                    @click="del(r)"
                                >
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-start-2 space-y-2.5">
                        <dl v-if="r.weight_kg" class="max-w-md text-sm">
                            <div class="grid grid-cols-[5rem_1fr] items-baseline gap-x-3">
                                <dt class="text-slate-500">Kilo</dt>
                                <dd class="font-semibold tabular-nums text-teal-800">{{ formatWeightKg(r.weight_kg) }} kg</dd>
                            </div>
                        </dl>
                        <p
                            v-if="r.notes"
                            class="rounded-lg border border-slate-200/60 bg-slate-50/70 px-3 py-2 text-sm leading-relaxed text-slate-700"
                        >
                            {{ r.notes }}
                        </p>
                    </div>
                </li>
            </ul>
        </div>

        <AppModal v-model="modalOpen" :title="editingId ? 'Kaydı düzenle' : 'Sağlık kaydı ekle'" :subtitle="pet ? `${pet.name}` : ''" emoji="🏥" size="lg">
            <form class="space-y-5" @submit.prevent="submit">
                <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select v-model="form.type" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                        <option v-for="t in healthTypes" :key="t.value" :value="t.value">{{ t.icon }} {{ t.label }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Başlık</span>
                    <input v-model="form.title" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tarih</span>
                    <input v-model="form.record_date" type="date" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label v-if="form.type === 'weight'" class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Kilo (kg)</span>
                    <input v-model.number="form.weight_kg" type="number" step="0.1" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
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
import PageHeader from '../components/PageHeader.vue';
import AppModal from '../components/AppModal.vue';
import { formatDate } from '../utils/dateFormat';
import { formatWeightKg } from '../utils/formatWeight';

const pet = computed(() => getActivePet());
const items = ref([]);
const loading = ref(true);
const filter = ref(null);
const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);
const formError = ref('');
const form = ref({ type: 'deworming', title: '', record_date: '', weight_kg: null, notes: '' });

const healthTypes = [
    { value: 'deworming', label: 'İç parazit', icon: '💊' },
    { value: 'flea_tick', label: 'Dış parazit', icon: '🦟' },
    { value: 'grooming', label: 'Bakım', icon: '✂️' },
    { value: 'vet_visit', label: 'Veteriner', icon: '🏥' },
    { value: 'dental', label: 'Diş bakımı', icon: '🦷' },
    { value: 'eye_care', label: 'Göz bakımı', icon: '👁️' },
    { value: 'medication', label: 'İlaç', icon: '💉' },
    { value: 'weight', label: 'Kilo', icon: '⚖️' },
    { value: 'nutrition', label: 'Beslenme', icon: '🥗' },
    { value: 'other', label: 'Diğer', icon: '📝' },
];
function tIcon(t) { return healthTypes.find((h) => h.value === t)?.icon || '📝'; }

const filtered = computed(() => (filter.value ? items.value.filter((r) => r.type === filter.value) : items.value));

async function load() {
    if (!pet.value) {
        loading.value = false;
        items.value = [];
        return;
    }
    loading.value = true;
    try {
        const r = await apiFetch(`/pets/${pet.value.id}/health-records`);
        items.value = r.data || [];
    } catch {
        items.value = [];
    } finally {
        loading.value = false;
    }
}

function openModal() {
    editingId.value = null;
    form.value = { type: 'deworming', title: '', record_date: new Date().toISOString().slice(0, 10), weight_kg: null, notes: '' };
    formError.value = '';
    modalOpen.value = true;
}

function openEdit(r) {
    editingId.value = r.id;
    form.value = {
        type: r.type,
        title: r.title || '',
        record_date: String(r.record_date).slice(0, 10),
        weight_kg: r.weight_kg != null ? Number(r.weight_kg) : null,
        notes: r.notes || '',
    };
    formError.value = '';
    modalOpen.value = true;
}

async function submit() {
    formError.value = '';
    saving.value = true;
    try {
        const payload = {
            type: form.value.type,
            title: form.value.title.trim(),
            record_date: form.value.record_date,
            weight_kg: form.value.weight_kg || null,
            notes: form.value.notes || null,
        };
        if (editingId.value) {
            await apiFetch(`/pets/${pet.value.id}/health-records/${editingId.value}`, { method: 'PATCH', json: payload });
        } else {
            await apiFetch(`/pets/${pet.value.id}/health-records`, { method: 'POST', json: payload });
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

async function del(r) {
    if (!confirm('Bu kaydı silmek istediğinize emin misiniz?')) return;
    try {
        await apiFetch(`/pets/${pet.value.id}/health-records/${r.id}`, { method: 'DELETE' });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => { if (v) load(); });
</script>
