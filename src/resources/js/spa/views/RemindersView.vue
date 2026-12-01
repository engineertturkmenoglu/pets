<template>
    <div class="pb-8">
        <PageHeader title="Hatırlatıcılar" subtitle="Randevular, ilaç zamanları ve notlar" emoji="🔔" accent="violet">
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
                    @click="openModal"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Yeni hatırlatıcı
                </button>
            </template>
        </PageHeader>

        <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
            <p class="mt-4 text-sm text-slate-500">Yükleniyor…</p>
        </div>

        <div
            v-else-if="items.length === 0"
            class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
        >
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-50 text-3xl ring-1 ring-violet-100">🔔</div>
            <h3 class="text-lg font-semibold text-slate-800">Henüz hatırlatıcı yok</h3>
            <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">Aşı ve kontroller için tarih ekleyin.</p>
            <button type="button" class="mt-6 inline-flex rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-teal-600" @click="openModal">Hatırlatıcı oluştur</button>
        </div>

        <ul v-else class="space-y-3">
            <li
                v-for="r in items"
                :key="r.id"
                :class="[
                    'flex flex-col gap-4 rounded-2xl border p-4 shadow-sm ring-1 transition sm:flex-row sm:items-start sm:justify-between sm:gap-4 sm:p-5',
                    r.is_completed
                        ? 'border-teal-100/50 app-card-tint opacity-70 ring-teal-100/50'
                        : isOverdue(r)
                          ? 'border-red-100 bg-red-50/50 ring-red-100/80'
                          : 'border-teal-100/50 app-card-tint ring-teal-100/50 hover:border-violet-200',
                ]"
            >
                <div class="flex min-w-0 flex-1 gap-3">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-50 to-indigo-50 text-lg ring-1 ring-violet-100/80"
                        aria-hidden="true"
                    >
                        {{ tIcon(r.type) }}
                    </div>
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                            <h3 class="text-base font-semibold leading-snug text-slate-900">{{ r.title }}</h3>
                            <time class="shrink-0 text-xs font-medium tabular-nums text-slate-500 sm:text-right">
                                {{ formatDate(r.due_date) }}
                            </time>
                        </div>
                        <p v-if="isOverdue(r) && !r.is_completed" class="text-xs font-semibold text-red-600">Gecikmiş</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 sm:pt-0.5">
                    <button
                        v-if="!r.is_completed"
                        type="button"
                        class="rounded-xl border border-teal-300/60 bg-gradient-to-r from-teal-50 to-cyan-50 px-4 py-2 text-sm font-semibold text-teal-800 shadow-sm transition hover:from-teal-100 hover:to-cyan-100"
                        @click="complete(r)"
                    >
                        Tamamla
                    </button>
                    <span v-else class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Tamamlandı</span>
                </div>
            </li>
        </ul>

        <AppModal v-model="modalOpen" title="Yeni hatırlatıcı" subtitle="Seçili pet için hatırlatma" emoji="🔔" size="md">
            <form class="space-y-5" @submit.prevent="create">
                <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select v-model="form.type" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                        <option value="vaccination">Aşı</option>
                        <option value="vet_appointment">Veteriner randevusu</option>
                        <option value="medication">İlaç</option>
                        <option value="grooming">Bakım</option>
                        <option value="other">Diğer</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Başlık</span>
                    <input v-model="form.title" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tarih</span>
                    <input v-model="form.due_date" type="date" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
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

const pet = computed(() => getActivePet());
const items = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const saving = ref(false);
const formError = ref('');
const form = ref({ type: 'vaccination', title: '', due_date: '' });

const tIcons = { vaccination: '💉', vet_appointment: '🏥', medication: '💊', grooming: '✂️', other: '📌' };
function tIcon(t) { return tIcons[t] || '📌'; }
function isOverdue(r) { return new Date(r.due_date) < new Date() && !r.is_completed; }

async function load() {
    loading.value = true;
    try {
        const q = pet.value ? `?pet_id=${pet.value.id}` : '';
        const r = await apiFetch(`/reminders${q}`);
        items.value = r.data || [];
    } catch {
        items.value = [];
    } finally {
        loading.value = false;
    }
}

function openModal() {
    form.value = { type: 'vaccination', title: '', due_date: new Date().toISOString().slice(0, 10) };
    formError.value = '';
    modalOpen.value = true;
}

async function create() {
    formError.value = '';
    saving.value = true;
    try {
        await apiFetch('/reminders', { method: 'POST', json: { ...form.value, pet_id: pet.value?.id } });
        modalOpen.value = false;
        await load();
    } catch (e) {
        formError.value = e.body?.errors ? Object.values(e.body.errors).flat().join(' ') : e.message;
    } finally {
        saving.value = false;
    }
}

async function complete(r) {
    try {
        await apiFetch(`/reminders/${r.id}/complete`, { method: 'PUT', json: {} });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

onMounted(load);
watch(() => store.activePetId, load);
</script>
