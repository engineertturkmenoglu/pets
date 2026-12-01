<template>
    <div class="pb-8">
        <PageHeader
            title="Aşılar"
            :subtitle="pet ? `${pet.name} — standart takvim ve harici aşı kayıtları` : 'Önce bir evcil hayvan seçin.'"
            emoji="💉"
            accent="teal"
        >
            <template v-if="pet" #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-teal-200/60 bg-gradient-to-br from-white/90 to-teal-50/50 px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-teal-300 hover:from-teal-50 hover:to-cyan-50 hover:text-teal-900"
                    @click="openManualModal"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Manuel aşı ekle
                </button>
            </template>
        </PageHeader>

        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white p-12 text-center text-slate-500">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">🐾</div>
            Önce bir evcil hayvan ekleyin.
        </div>

        <div v-else>
            <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
                <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                <p class="mt-4 text-sm text-slate-500">Yükleniyor…</p>
            </div>

            <section
                v-else
                class="overflow-hidden rounded-3xl border border-amber-100 bg-gradient-to-br from-amber-50/40 via-white to-orange-50/30 shadow-sm ring-1 ring-amber-100/60"
            >
                <div class="border-b border-amber-100/80 bg-gradient-to-r from-amber-50/80 to-orange-50/40 px-6 py-4">
                    <h2 class="text-lg font-bold text-slate-900">Standart aşı takvimi</h2>
                    <p class="mt-1 text-sm text-slate-500">Yaptırdığınız aşıyı işaretleyin; kayıt tek listede görünür.</p>
                </div>
                <div class="p-4 sm:p-6">
                    <p v-if="!standardVaccs.length" class="text-center text-sm text-slate-500">Bu tür için standart aşı bulunamadı.</p>
                    <ul v-else class="space-y-3">
                        <li
                            v-for="sv in standardVaccs"
                            :key="sv.id"
                            :class="[
                                'flex flex-wrap items-center justify-between gap-3 rounded-2xl border p-4 shadow-sm transition sm:p-5',
                                isDone(sv)
                                    ? 'border-emerald-200 bg-emerald-50/60 ring-1 ring-emerald-100/80'
                                    : 'border-teal-100/50 app-card-tint ring-1 ring-teal-100/45',
                            ]"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span v-if="isDone(sv)" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <p :class="['font-medium', isDone(sv) ? 'text-emerald-900' : 'text-slate-900']">{{ sv.label_tr }}</p>
                                    <span
                                        v-if="isDone(sv)"
                                        class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-emerald-800"
                                    >
                                        Yapıldı
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ sv.weeks_from_birth }} haftalık</p>
                                <template v-if="isDone(sv)">
                                    <p class="mt-2 text-sm font-medium text-emerald-800">
                                        Uygulama: {{ formatDate(recordFor(sv).administered_date) }}
                                    </p>
                                    <p v-if="recordFor(sv).next_due_date" class="mt-1 text-xs text-emerald-700/90">
                                        Sonraki öneri: {{ formatDate(recordFor(sv).next_due_date) }}
                                    </p>
                                </template>
                            </div>
                            <button
                                v-if="!isDone(sv)"
                                type="button"
                                class="shrink-0 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-4 py-2 text-xs font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
                                @click="markDone(sv)"
                            >
                                Yaptırdım
                            </button>
                            <span
                                v-else
                                class="shrink-0 rounded-xl border border-emerald-300/60 bg-emerald-50/90 px-3 py-2 text-xs font-semibold text-emerald-800"
                            >
                                Kayıtlı
                            </span>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Harici (standart listede olmayan) aşı kayıtları -->
            <section
                v-if="manualVaccinations.length > 0"
                class="mt-8 overflow-hidden rounded-3xl border app-card-tint shadow-sm ring-1 ring-slate-100/80"
            >
                <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                    <h2 class="text-lg font-bold text-slate-900">Harici / manuel aşılar</h2>
                    <p class="mt-1 text-sm text-slate-500">Takvimde yer almayan veya farklı isimle kaydettiğiniz aşılar.</p>
                </div>
                <ul class="divide-y divide-slate-100 p-4 sm:p-6">
                    <li
                        v-for="v in manualVaccinations"
                        :key="v.id"
                        class="border-b border-teal-100/40 py-4 first:pt-0 last:border-b-0 last:pb-0"
                    >
                        <div class="min-w-0 space-y-2.5">
                            <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                <p class="text-base font-semibold text-slate-900">{{ v.vaccine_name }}</p>
                                <time class="shrink-0 text-xs font-medium tabular-nums text-slate-500 sm:text-right">
                                    {{ formatDate(v.administered_date) }}
                                </time>
                            </div>
                            <dl class="max-w-lg space-y-1 text-sm">
                                <div v-if="v.next_due_date" class="grid grid-cols-[6rem_1fr] items-baseline gap-x-3 sm:grid-cols-[7rem_1fr]">
                                    <dt class="text-slate-500">Sonraki öneri</dt>
                                    <dd class="font-medium text-teal-800">{{ formatDate(v.next_due_date) }}</dd>
                                </div>
                                <div v-if="v.veterinarian_name" class="grid grid-cols-[6rem_1fr] items-baseline gap-x-3 sm:grid-cols-[7rem_1fr]">
                                    <dt class="text-slate-500">Veteriner</dt>
                                    <dd class="text-slate-800">{{ v.veterinarian_name }}</dd>
                                </div>
                            </dl>
                            <p
                                v-if="v.notes"
                                class="rounded-lg border border-slate-200/60 bg-slate-50/70 px-3 py-2 text-sm leading-relaxed text-slate-700"
                            >
                                {{ v.notes }}
                            </p>
                        </div>
                    </li>
                </ul>
            </section>
        </div>

        <AppModal v-model="manualModalOpen" title="Manuel aşı kaydı" :subtitle="pet ? `${pet.name} — takvimde olmayan aşı` : ''" emoji="💉" size="lg">
            <form class="space-y-5" @submit.prevent="submitManual">
                <p v-if="manualFormError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ manualFormError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Aşı adı</span>
                    <input
                        v-model="manualForm.vaccine_name"
                        type="text"
                        required
                        maxlength="255"
                        placeholder="Örn. L4, kuduz, özel karma…"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    />
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Uygulama tarihi</span>
                        <input
                            v-model="manualForm.administered_date"
                            type="date"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                        />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Sonraki doz (isteğe bağlı)</span>
                        <input
                            v-model="manualForm.next_due_date"
                            type="date"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                        />
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Veteriner / klinik (isteğe bağlı)</span>
                    <input
                        v-model="manualForm.veterinarian_name"
                        type="text"
                        maxlength="255"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                    />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Not</span>
                    <textarea
                        v-model="manualForm.notes"
                        rows="2"
                        class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                        placeholder="Seri no, marka vb."
                    />
                </label>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end sm:gap-3">
                    <button type="button" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100" @click="manualModalOpen = false">İptal</button>
                    <button
                        type="submit"
                        :disabled="manualSaving"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md disabled:opacity-50"
                    >
                        <span v-if="manualSaving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                        {{ manualSaving ? 'Kaydediliyor…' : 'Kaydet' }}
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
const vaccinations = ref([]);
const standardVaccs = ref([]);
const loading = ref(true);

const manualModalOpen = ref(false);
const manualSaving = ref(false);
const manualFormError = ref('');
const manualForm = ref({
    vaccine_name: '',
    administered_date: '',
    next_due_date: '',
    veterinarian_name: '',
    notes: '',
});

const standardLabels = computed(() => new Set(standardVaccs.value.map((sv) => sv.label_tr)));

/** Standart satırlarla eşleşmeyen kayıtlar (harici / farklı isim) */
const manualVaccinations = computed(() =>
    vaccinations.value.filter((v) => !standardLabels.value.has(v.vaccine_name)),
);

function recordFor(sv) {
    return vaccinations.value.find((v) => v.vaccine_name === sv.label_tr);
}

function isDone(sv) {
    return !!recordFor(sv);
}

async function load() {
    if (!pet.value) {
        loading.value = false;
        vaccinations.value = [];
        standardVaccs.value = [];
        return;
    }
    loading.value = true;
    try {
        const [vRes, sRes] = await Promise.all([
            apiFetch(`/pets/${pet.value.id}/vaccinations`),
            apiFetch(`/reference/standard-vaccinations?species=${pet.value.species}`),
        ]);
        vaccinations.value = vRes.data || [];
        standardVaccs.value = Array.isArray(sRes) ? sRes : [];
    } catch {
        vaccinations.value = [];
        standardVaccs.value = [];
    } finally {
        loading.value = false;
    }
}

async function markDone(sv) {
    const today = new Date().toISOString().split('T')[0];
    try {
        await apiFetch(`/pets/${pet.value.id}/vaccinations`, { method: 'POST', json: { vaccine_name: sv.label_tr, administered_date: today } });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

function openManualModal() {
    manualFormError.value = '';
    manualForm.value = {
        vaccine_name: '',
        administered_date: new Date().toISOString().split('T')[0],
        next_due_date: '',
        veterinarian_name: '',
        notes: '',
    };
    manualModalOpen.value = true;
}

async function submitManual() {
    if (!pet.value) return;
    manualFormError.value = '';
    manualSaving.value = true;
    try {
        const payload = {
            vaccine_name: manualForm.value.vaccine_name.trim(),
            administered_date: manualForm.value.administered_date || null,
            next_due_date: manualForm.value.next_due_date || null,
            veterinarian_name: manualForm.value.veterinarian_name?.trim() || null,
            notes: manualForm.value.notes?.trim() || null,
        };
        await apiFetch(`/pets/${pet.value.id}/vaccinations`, { method: 'POST', json: payload });
        manualModalOpen.value = false;
        await load();
    } catch (e) {
        manualFormError.value = e.body?.errors ? Object.values(e.body.errors).flat().join(' ') : e.message;
    } finally {
        manualSaving.value = false;
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => { if (v) load(); });
</script>
