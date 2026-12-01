<template>
    <div class="pb-8">
        <router-link
            to="/pets"
            class="mb-6 inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-teal-700 transition hover:bg-teal-50"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            Listeye dön
        </router-link>

        <p v-if="loadError" class="mb-6 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ loadError }}</p>

        <div v-else-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
            <p class="mt-4 text-sm text-slate-500">Yükleniyor…</p>
        </div>

        <div v-else-if="pet">
            <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
                <div class="flex min-w-0 items-start gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-50 text-2xl shadow-sm ring-1 ring-teal-100/80">🐾</div>
                    <div class="min-w-0">
                        <h1 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ pet.name }}</h1>
                        <p class="mt-1 text-sm text-slate-500">Profil ve sağlık geçmişi</p>
                    </div>
                </div>
            </div>

            <div class="mb-8 max-w-full overflow-x-auto pb-1 [-webkit-overflow-scrolling:touch]">
                <div class="inline-flex min-w-max rounded-2xl border border-slate-200 bg-slate-50/80 p-1 ring-1 ring-slate-100">
                <button
                    type="button"
                    :class="[
                        'rounded-xl px-3 py-2 text-sm font-semibold transition sm:px-4',
                        activeTab === 'info'
                            ? 'bg-gradient-to-br from-teal-50 to-cyan-50 text-teal-950 shadow-sm ring-1 ring-teal-200/60'
                            : 'text-slate-500 hover:text-slate-800',
                    ]"
                    @click="activeTab = 'info'"
                >
                    Bilgiler
                </button>
                <button
                    type="button"
                    :class="[
                        'rounded-xl px-3 py-2 text-sm font-semibold transition sm:px-4',
                        activeTab === 'health'
                            ? 'bg-gradient-to-br from-teal-50 to-cyan-50 text-teal-950 shadow-sm ring-1 ring-teal-200/60'
                            : 'text-slate-500 hover:text-slate-800',
                    ]"
                    @click="activeTab = 'health'"
                >
                    Sağlık geçmişi
                </button>
                </div>
            </div>

            <form v-if="activeTab === 'info'" class="max-w-xl space-y-5 rounded-3xl border app-card-tint p-6 shadow-sm ring-1 ring-teal-100/50 sm:p-8" @submit.prevent="save">
                <p v-if="saveError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ saveError }}</p>
                <p v-if="savedMsg" class="rounded-xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm text-teal-800">{{ savedMsg }}</p>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">İsim</span>
                    <input v-model="edit.name" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select v-model="edit.species" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" @change="onSpeciesChange">
                        <option v-for="s in speciesOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Irk</span>
                    <select v-model="edit.breed_standard_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                        <option :value="null">Seçiniz (isteğe bağlı)</option>
                        <option v-for="b in filteredBreeds" :key="b.id" :value="b.id">{{ b.name_tr }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Doğum tarihi</span>
                    <DatePicker
                        v-model:value="edit.birth_date"
                        type="date"
                        format="YYYY-MM-DD"
                        value-type="YYYY-MM-DD"
                        placeholder="Tarih seçin"
                        :clearable="true"
                        input-class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Notlar</span>
                    <textarea v-model="edit.notes" rows="3" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/50 px-4 py-3">
                    <input v-model="edit.is_neutered" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500" />
                    <span class="text-sm text-slate-700">Kısırlaştırılmış</span>
                </label>

                <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-6">
                    <button
                        type="submit"
                        :disabled="saving"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md disabled:opacity-50"
                    >
                        <span v-if="saving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                        {{ saving ? 'Kaydediliyor…' : 'Kaydet' }}
                    </button>
                    <button type="button" class="rounded-xl border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50" @click="remove">
                        Sil
                    </button>
                </div>
            </form>

            <div v-else-if="activeTab === 'health'" class="max-w-3xl space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-slate-900">Sağlık kayıtları</h2>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
                        @click="openHealthModal"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Kayıt ekle
                    </button>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="t in healthTypes"
                        :key="t.value"
                        type="button"
                        :class="[
                            'rounded-full px-3 py-1.5 text-xs font-semibold transition',
                            healthFilter === t.value
                                ? 'bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-md'
                                : 'border border-teal-100/50 app-card-tint text-slate-600 ring-1 ring-teal-100/40 hover:border-teal-200',
                        ]"
                        @click="healthFilter = t.value"
                    >
                        {{ t.icon }} {{ t.label }}
                    </button>
                    <button
                        type="button"
                        :class="[
                            'rounded-full px-3 py-1.5 text-xs font-semibold transition',
                            healthFilter === null
                                ? 'bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-md'
                                : 'border border-teal-100/50 app-card-tint text-slate-600 ring-1 ring-teal-100/40 hover:border-teal-200',
                        ]"
                        @click="healthFilter = null"
                    >
                        Tümü
                    </button>
                </div>

                <div v-if="loadingHealth" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-16 shadow-sm">
                    <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                    <p class="mt-4 text-sm text-slate-500">Kayıtlar yükleniyor…</p>
                </div>
                <div
                    v-else-if="filteredHealthRecords.length === 0"
                    class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-14 text-center text-slate-500"
                >
                    Henüz kayıt yok.
                </div>
                <ul v-else class="space-y-3">
                    <li
                        v-for="r in filteredHealthRecords"
                        :key="r.id"
                        class="group grid grid-cols-[auto_minmax(0,1fr)] gap-x-3 gap-y-2 rounded-2xl border app-card-tint p-4 shadow-sm ring-1 ring-slate-100/60 transition hover:border-teal-100 sm:gap-x-4 sm:p-5"
                    >
                        <div class="flex items-center justify-center self-stretch">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-lg ring-1 ring-teal-100"
                                aria-hidden="true"
                            >
                                {{ typeIcon(r.type) }}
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
                                        @click="openHealthEdit(r)"
                                    >
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600 sm:h-9 sm:w-9 sm:rounded-xl"
                                        title="Sil"
                                        @click="deleteHealthRecord(r)"
                                    >
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-start-2 space-y-2">
                            <p v-if="r.weight_kg" class="text-sm font-medium text-teal-800">Kilo: {{ formatWeightKg(r.weight_kg) }} kg</p>
                            <p v-if="r.notes" class="text-sm leading-relaxed text-slate-600">{{ r.notes }}</p>
                        </div>
                    </li>
                </ul>

                <AppModal v-model="healthModalOpen" :title="healthEditingId ? 'Kaydı düzenle' : 'Yeni sağlık kaydı'" subtitle="Bu evcil hayvan için" emoji="🏥" size="lg">
                    <form class="space-y-5" @submit.prevent="saveHealthRecord">
                        <p v-if="healthFormError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ healthFormError }}</p>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                            <select v-model="healthForm.type" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                                <option v-for="t in healthTypes" :key="t.value" :value="t.value">{{ t.icon }} {{ t.label }}</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Başlık</span>
                            <input v-model="healthForm.title" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tarih</span>
                            <DatePicker
                                v-model:value="healthForm.record_date"
                                type="date"
                                format="YYYY-MM-DD"
                                value-type="YYYY-MM-DD"
                                placeholder="Tarih seçin"
                                :clearable="false"
                                input-class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                            />
                        </label>
                        <label v-if="healthForm.type === 'weight'" class="block">
                            <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Kilo (kg)</span>
                            <input v-model.number="healthForm.weight_kg" type="number" step="0.1" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Notlar (isteğe bağlı)</span>
                            <textarea v-model="healthForm.notes" rows="3" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                        </label>
                        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end sm:gap-3">
                            <button type="button" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100" @click="healthModalOpen = false">İptal</button>
                            <button type="submit" :disabled="savingHealth" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md disabled:opacity-50">
                                <span v-if="savingHealth" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                                {{ savingHealth ? 'Kaydediliyor…' : 'Kaydet' }}
                            </button>
                        </div>
                    </form>
                </AppModal>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import DatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';
import { apiFetch } from '../api';
import AppModal from '../components/AppModal.vue';
import { formatDate } from '../utils/dateFormat';
import { formatWeightKg } from '../utils/formatWeight';

const props = defineProps({
    id: { type: String, required: true },
});

const router = useRouter();
const pet = ref(null);
const edit = ref({});
const loading = ref(true);
const loadError = ref('');
const saving = ref(false);
const saveError = ref('');
const savedMsg = ref('');
const allBreeds = ref([]);
const activeTab = ref('info');
const healthRecords = ref([]);
const loadingHealth = ref(false);
const healthFilter = ref(null);
const healthModalOpen = ref(false);
const healthEditingId = ref(null);
const savingHealth = ref(false);
const healthFormError = ref('');

const healthForm = ref({
    type: 'weight',
    title: '',
    record_date: '',
    weight_kg: null,
    notes: '',
});

const healthTypes = [
    { value: 'weight', label: 'Kilo', icon: '⚖️' },
    { value: 'deworming', label: 'İç parazit', icon: '💊' },
    { value: 'flea_tick', label: 'Dış parazit', icon: '🦟' },
    { value: 'grooming', label: 'Bakım', icon: '✂️' },
    { value: 'vet_visit', label: 'Veteriner', icon: '🏥' },
    { value: 'medication', label: 'İlaç', icon: '💉' },
    { value: 'dental', label: 'Diş bakımı', icon: '🦷' },
    { value: 'eye_care', label: 'Göz bakımı', icon: '👁️' },
    { value: 'nutrition', label: 'Beslenme', icon: '🥗' },
    { value: 'cage_hygiene', label: 'Kafes hijyeni', icon: '🏠' },
    { value: 'litter_hygiene', label: 'Kum hijyeni', icon: '🧹' },
    { value: 'other', label: 'Diğer', icon: '📝' },
];

const speciesOptions = [
    { value: 'dog', label: 'Köpek' },
    { value: 'cat', label: 'Kedi' },
    { value: 'bird', label: 'Kuş' },
    { value: 'rodent', label: 'Kemirgen' },
    { value: 'reptile', label: 'Sürüngen' },
    { value: 'fish', label: 'Balık' },
];

const filteredBreeds = computed(() => {
    return allBreeds.value.filter((b) => b.species === edit.value.species);
});

const filteredHealthRecords = computed(() => {
    if (!healthFilter.value) return healthRecords.value;
    return healthRecords.value.filter((r) => r.type === healthFilter.value);
});

function mapPetToEdit(p) {
    return {
        name: p.name || '',
        species: p.species || 'dog',
        breed_standard_id: p.breed_standard_id || null,
        birth_date: p.birth_date || '',
        notes: p.notes || '',
        is_neutered: !!p.is_neutered,
    };
}

async function loadBreeds() {
    try {
        const res = await apiFetch('/reference/breeds?hide_generic=1');
        allBreeds.value = Array.isArray(res) ? res : [];
    } catch {
        allBreeds.value = [];
    }
}

async function load() {
    loading.value = true;
    loadError.value = '';
    pet.value = null;
    try {
        const res = await apiFetch(`/pets/${props.id}`);
        const p = res.data || res;
        pet.value = p;
        edit.value = mapPetToEdit(p);
        loadHealthRecords();
    } catch (e) {
        loadError.value = e.message;
    } finally {
        loading.value = false;
    }
}

async function loadHealthRecords() {
    loadingHealth.value = true;
    try {
        const res = await apiFetch(`/pets/${props.id}/health-records`);
        healthRecords.value = res.data || [];
    } catch {
        healthRecords.value = [];
    } finally {
        loadingHealth.value = false;
    }
}

function typeIcon(t) {
    return healthTypes.find((ht) => ht.value === t)?.icon || '📝';
}

function openHealthModal() {
    healthEditingId.value = null;
    healthForm.value = {
        type: 'weight',
        title: '',
        record_date: new Date().toISOString().slice(0, 10),
        weight_kg: null,
        notes: '',
    };
    healthFormError.value = '';
    healthModalOpen.value = true;
}

function openHealthEdit(r) {
    healthEditingId.value = r.id;
    healthForm.value = {
        type: r.type,
        title: r.title || '',
        record_date: String(r.record_date).slice(0, 10),
        weight_kg: r.weight_kg != null ? Number(r.weight_kg) : null,
        notes: r.notes || '',
    };
    healthFormError.value = '';
    healthModalOpen.value = true;
}

async function saveHealthRecord() {
    healthFormError.value = '';
    savingHealth.value = true;
    try {
        const payload = {
            type: healthForm.value.type,
            title: healthForm.value.title.trim(),
            record_date: healthForm.value.record_date,
            weight_kg: healthForm.value.weight_kg || null,
            notes: healthForm.value.notes || null,
        };
        if (healthEditingId.value) {
            await apiFetch(`/pets/${props.id}/health-records/${healthEditingId.value}`, { method: 'PATCH', json: payload });
        } else {
            await apiFetch(`/pets/${props.id}/health-records`, { method: 'POST', json: payload });
        }
        healthModalOpen.value = false;
        healthEditingId.value = null;
        await loadHealthRecords();
    } catch (e) {
        const errs = e.body?.errors;
        healthFormError.value = errs ? Object.values(errs).flat().join(' ') : e.message;
    } finally {
        savingHealth.value = false;
    }
}

async function deleteHealthRecord(r) {
    if (!confirm('Bu kaydı silmek istediğinize emin misiniz?')) return;
    try {
        await apiFetch(`/pets/${props.id}/health-records/${r.id}`, { method: 'DELETE' });
        await loadHealthRecords();
    } catch (e) {
        alert(e.message);
    }
}

function onSpeciesChange() {
    edit.value.breed_standard_id = null;
}

async function save() {
    saveError.value = '';
    savedMsg.value = '';
    saving.value = true;
    try {
        const payload = {
            name: edit.value.name.trim(),
            species: edit.value.species,
            breed_standard_id: edit.value.breed_standard_id || null,
            birth_date: edit.value.birth_date || null,
            notes: edit.value.notes || null,
            is_neutered: edit.value.is_neutered,
        };
        const res = await apiFetch(`/pets/${props.id}`, { method: 'PATCH', json: payload });
        const p = res.data || res;
        pet.value = p;
        edit.value = mapPetToEdit(p);
        savedMsg.value = 'Kaydedildi.';
        setTimeout(() => {
            savedMsg.value = '';
        }, 2500);
    } catch (e) {
        const errs = e.body?.errors;
        saveError.value = errs ? Object.values(errs).flat().join(' ') : e.message;
    } finally {
        saving.value = false;
    }
}

async function remove() {
    if (!confirm('Bu kaydı silmek istediğinize emin misiniz?')) {
        return;
    }
    try {
        await apiFetch(`/pets/${props.id}`, { method: 'DELETE' });
        router.push({ name: 'pets' });
    } catch (e) {
        saveError.value = e.message;
    }
}

onMounted(() => {
    loadBreeds();
    load();
});
watch(
    () => props.id,
    () => load(),
);
</script>
