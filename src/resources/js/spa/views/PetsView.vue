<template>
    <div class="pb-8">
        <PageHeader title="Evcil hayvanlar" subtitle="Tüm dostlarınızı buradan yönetin." emoji="🐾" accent="teal">
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-500/20 transition hover:from-teal-600 hover:to-cyan-700 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:ring-offset-2"
                    @click="openModal"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Yeni ekle
                </button>
            </template>
        </PageHeader>

        <p v-if="loadError" class="mb-6 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ loadError }}</p>

        <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
            <p class="mt-4 text-sm text-slate-500">Liste yükleniyor…</p>
        </div>

        <div
            v-else-if="pets.length === 0"
            class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
        >
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">🐾</div>
            <h3 class="text-lg font-semibold text-slate-800">Henüz kayıt yok</h3>
            <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">İlk evcil hayvanınızı ekleyerek takibe başlayın.</p>
            <button
                type="button"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-teal-600"
                @click="openModal"
            >
                Yeni ekle
            </button>
        </div>

        <ul v-else class="grid gap-4 sm:grid-cols-2">
            <li v-for="p in pets" :key="p.id">
                <router-link
                    :to="'/pets/' + p.id"
                    class="group flex h-full flex-col justify-between rounded-2xl border app-card-tint p-5 shadow-sm ring-1 ring-slate-100/60 transition hover:border-teal-200 hover:shadow-md hover:ring-teal-100/50"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-slate-900 group-hover:text-teal-800">{{ p.name }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ speciesLabel(p.species) }}</p>
                            <p v-if="p.breed" class="mt-0.5 text-xs text-slate-400">{{ p.breed }}</p>
                        </div>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-400 transition group-hover:bg-teal-50 group-hover:text-teal-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    </div>
                </router-link>
            </li>
        </ul>

        <AppModal v-model="modalOpen" title="Yeni evcil hayvan" subtitle="Temel bilgileri doldurun" emoji="🐾" size="lg">
            <form class="space-y-5" @submit.prevent="createPet">
                <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">İsim</span>
                    <input
                        v-model="form.name"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select
                        v-model="form.species"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                        @change="onSpeciesChange"
                    >
                        <option v-for="s in speciesOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Irk</span>
                    <select
                        v-model="form.breed_standard_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    >
                        <option :value="null">Seçiniz (isteğe bağlı)</option>
                        <option v-for="b in filteredBreeds" :key="b.id" :value="b.id">{{ b.name_tr }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Doğum tarihi (isteğe bağlı)</span>
                    <DatePicker
                        v-model:value="form.birth_date"
                        type="date"
                        format="YYYY-MM-DD"
                        value-type="YYYY-MM-DD"
                        placeholder="Tarih seçin"
                        :clearable="true"
                        input-class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    />
                </label>
                <div class="mt-2 flex flex-col-reverse gap-2 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end sm:gap-3">
                    <button
                        type="button"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                        @click="modalOpen = false"
                    >
                        İptal
                    </button>
                    <button
                        type="submit"
                        :disabled="saving"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-500/20 transition hover:from-teal-600 hover:to-cyan-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="saving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                        {{ saving ? 'Kaydediliyor…' : 'Kaydet' }}
                    </button>
                </div>
            </form>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import DatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';
import { apiFetch } from '../api';
import PageHeader from '../components/PageHeader.vue';
import AppModal from '../components/AppModal.vue';

const pets = ref([]);
const loading = ref(true);
const loadError = ref('');
const modalOpen = ref(false);
const saving = ref(false);
const formError = ref('');
const allBreeds = ref([]);

const speciesOptions = [
    { value: 'dog', label: 'Köpek' },
    { value: 'cat', label: 'Kedi' },
    { value: 'bird', label: 'Kuş' },
    { value: 'rodent', label: 'Kemirgen' },
    { value: 'reptile', label: 'Sürüngen' },
    { value: 'fish', label: 'Balık' },
];

const form = ref({
    name: '',
    species: 'dog',
    breed_standard_id: null,
    birth_date: '',
});

const filteredBreeds = computed(() => allBreeds.value.filter((b) => b.species === form.value.species));

function speciesLabel(s) {
    return speciesOptions.find((o) => o.value === s)?.label || s;
}

async function load() {
    loading.value = true;
    loadError.value = '';
    try {
        const res = await apiFetch('/pets');
        pets.value = res.data || [];
    } catch (e) {
        loadError.value = e.message;
        pets.value = [];
    } finally {
        loading.value = false;
    }
}

async function loadBreeds() {
    try {
        const res = await apiFetch('/reference/breeds?hide_generic=1');
        allBreeds.value = Array.isArray(res) ? res : [];
    } catch {
        allBreeds.value = [];
    }
}

function openModal() {
    formError.value = '';
    form.value = { name: '', species: 'dog', breed_standard_id: null, birth_date: '' };
    modalOpen.value = true;
}

function onSpeciesChange() {
    form.value.breed_standard_id = null;
}

async function createPet() {
    formError.value = '';
    saving.value = true;
    try {
        const payload = {
            name: form.value.name.trim(),
            species: form.value.species,
            breed_standard_id: form.value.breed_standard_id || null,
            birth_date: form.value.birth_date || null,
        };
        await apiFetch('/pets', { method: 'POST', json: payload });
        modalOpen.value = false;
        await load();
    } catch (e) {
        const errs = e.body?.errors;
        formError.value = errs ? Object.values(errs).flat().join(' ') : e.message;
    } finally {
        saving.value = false;
    }
}

onMounted(() => {
    load();
    loadBreeds();
});
</script>
