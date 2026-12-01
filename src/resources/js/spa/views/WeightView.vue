<template>
    <div class="pb-8">
        <!-- Page header -->
        <div class="mb-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-50 shadow-sm ring-1 ring-teal-100/80">
                    <span class="text-2xl leading-none">⚖️</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ weightPageTitle }}</h1>
                    <p class="mt-1 max-w-xl text-sm text-slate-500">
                        <template v-if="pet">{{ weightPageSubtitle }}</template>
                        <template v-else>Önce bir evcil hayvan seçin.</template>
                    </p>
                </div>
            </div>
            <button
                v-if="pet"
                type="button"
                class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-500/20 transition hover:from-teal-600 hover:to-cyan-700 hover:shadow-lg hover:shadow-teal-500/25 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:ring-offset-2"
                @click="openModal"
            >
                <svg class="h-4 w-4 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Ölçüm ekle
            </button>
        </div>

        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-br from-slate-50 to-white p-12 text-center">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">🐾</div>
            <p class="text-slate-500">Önce bir evcil hayvan ekleyin veya üstten seçin.</p>
        </div>

        <div v-else class="space-y-8">
            <!-- Stats -->
            <div v-if="!loading && items.length > 0" class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border app-card-tint p-5 shadow-sm ring-1 ring-slate-100/80">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Son ölçüm</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums tracking-tight text-slate-900">{{ latestWeight }} <span class="text-lg font-semibold text-slate-400">kg</span></p>
                    <p class="mt-1 text-sm text-slate-500">{{ latestDateLabel }}</p>
                </div>
                <div class="rounded-2xl border app-card-tint p-5 shadow-sm ring-1 ring-slate-100/80">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Değişim</p>
                    <p class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-bold tabular-nums tracking-tight" :class="trendClass">{{ trendSign }}{{ trendAbs }}</span>
                        <span class="text-lg font-semibold text-slate-400">kg</span>
                    </p>
                    <p class="mt-1 text-sm text-slate-500">{{ trendLabel }}</p>
                </div>
                <div class="rounded-2xl border app-card-tint p-5 shadow-sm ring-1 ring-slate-100/80">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Kayıt</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums tracking-tight text-slate-900">{{ items.length }}</p>
                    <p class="mt-1 text-sm text-slate-500">toplam ölçüm</p>
                </div>
            </div>

            <!-- Chart -->
            <div
                v-if="items.length > 1"
                class="overflow-hidden rounded-3xl border app-card-tint shadow-sm ring-1 ring-slate-100/80"
            >
                <div class="border-b border-slate-50 bg-gradient-to-r from-teal-50/40 via-white to-cyan-50/40 px-6 py-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Kilo eğrisi</h2>
                            <p class="text-xs text-slate-500">kg — zaman içindeki değişim</p>
                        </div>
                        <div class="flex items-center gap-4 text-xs tabular-nums">
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 font-medium text-teal-700">max {{ maxW }} kg</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-600">min {{ minW }} kg</span>
                        </div>
                    </div>
                </div>
                <div class="relative px-4 pb-4 pt-2 sm:px-6">
                    <div class="relative h-56 w-full sm:h-64">
                        <svg :viewBox="'0 0 ' + cW + ' ' + cH" class="h-full w-full" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="weightLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#0d9488" />
                                    <stop offset="100%" stop-color="#0891b2" />
                                </linearGradient>
                                <linearGradient id="weightAreaGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="#14b8a6" stop-opacity="0.35" />
                                    <stop offset="100%" stop-color="#14b8a6" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <!-- Grid -->
                            <line x1="0" :y1="cH * 0.25" :x2="cW" :y2="cH * 0.25" stroke="#f1f5f9" stroke-width="1" vector-effect="non-scaling-stroke" />
                            <line x1="0" :y1="cH * 0.5" :x2="cW" :y2="cH * 0.5" stroke="#f1f5f9" stroke-width="1" vector-effect="non-scaling-stroke" />
                            <line x1="0" :y1="cH * 0.75" :x2="cW" :y2="cH * 0.75" stroke="#f1f5f9" stroke-width="1" vector-effect="non-scaling-stroke" />
                            <!-- Area -->
                            <polygon :points="areaPts" fill="url(#weightAreaGrad)" vector-effect="non-scaling-stroke" />
                            <polyline :points="pts" fill="none" stroke="url(#weightLineGrad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                            <circle
                                v-for="(d, i) in dots"
                                :key="i"
                                :cx="d.x"
                                :cy="d.y"
                                r="5"
                                fill="white"
                                stroke="#0d9488"
                                stroke-width="2"
                                vector-effect="non-scaling-stroke"
                            />
                        </svg>
                        <div class="pointer-events-none absolute bottom-1 left-0 text-[11px] font-medium text-slate-400">{{ formatDateShort(items[0].measured_at) }}</div>
                        <div class="pointer-events-none absolute bottom-1 right-0 text-[11px] font-medium text-slate-400">{{ formatDateShort(items[items.length - 1].measured_at) }}</div>
                    </div>
                </div>
            </div>

            <!-- Loading / empty / list -->
            <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
                <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                <p class="mt-4 text-sm text-slate-500">Ölçümler yükleniyor…</p>
            </div>

            <div
                v-else-if="items.length === 0"
                class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center"
            >
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">📊</div>
                <h3 class="text-lg font-semibold text-slate-800">Henüz ölçüm yok</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">İlk kilo kaydını ekleyerek trend grafiğini ve geçmişi oluşturun.</p>
                <button
                    type="button"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-teal-600"
                    @click="openModal"
                >
                    İlk ölçümü ekle
                </button>
            </div>

            <ul v-else class="space-y-3">
                <li
                    v-for="w in reversedItems"
                    :key="w.id"
                    class="group grid grid-cols-[auto_minmax(0,1fr)] gap-x-3 gap-y-2.5 rounded-2xl border app-card-tint p-4 shadow-sm ring-1 ring-slate-100/60 transition hover:border-teal-100 hover:shadow-md hover:ring-teal-100/40 sm:gap-x-4 sm:p-5"
                >
                    <div class="flex items-center justify-center self-stretch">
                        <div
                            class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-teal-50 to-cyan-50 text-center ring-1 ring-teal-100/80"
                            aria-hidden="true"
                        >
                            <span class="text-[10px] font-bold uppercase leading-none text-teal-600/80">kg</span>
                            <span class="text-lg font-bold tabular-nums leading-tight text-slate-900">{{ formatWeightKg(w.weight_kg) }}</span>
                        </div>
                    </div>
                    <div class="flex min-w-0 items-center justify-between gap-2">
                        <p class="min-w-0 text-base font-semibold tabular-nums text-slate-900">{{ fmtDate(w.measured_at) }}</p>
                        <div class="flex shrink-0 items-center gap-0.5">
                            <button
                                type="button"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-teal-50 hover:text-teal-700 sm:h-9 sm:w-9 sm:rounded-xl"
                                title="Düzenle"
                                @click="openEdit(w)"
                            >
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </button>
                            <button
                                type="button"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600 sm:h-9 sm:w-9 sm:rounded-xl"
                                title="Sil"
                                @click="del(w)"
                            >
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-start-2 space-y-2.5">
                        <dl v-if="w.height_cm || w.chest_cm" class="max-w-md space-y-1 text-sm">
                            <div v-if="w.height_cm" class="grid grid-cols-[5rem_1fr] items-baseline gap-x-3">
                                <dt class="text-slate-500">Boy</dt>
                                <dd class="font-medium tabular-nums text-slate-800">{{ w.height_cm }} cm</dd>
                            </div>
                            <div v-if="w.chest_cm" class="grid grid-cols-[5rem_1fr] items-baseline gap-x-3">
                                <dt class="text-slate-500">Göğüs</dt>
                                <dd class="font-medium tabular-nums text-slate-800">{{ w.chest_cm }} cm</dd>
                            </div>
                        </dl>
                        <p
                            v-if="w.notes"
                            class="line-clamp-3 rounded-lg border border-slate-200/60 bg-slate-50/70 px-3 py-2 text-sm leading-relaxed text-slate-700"
                        >
                            {{ w.notes }}
                        </p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Modal -->
        <Teleport to="body">
            <Transition name="modal">
                <div
                    v-if="modalOpen"
                    class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center sm:p-6"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="weight-modal-title"
                >
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="modalOpen = false" />
                    <form
                        class="app-card-tint-deep relative z-10 w-full max-w-lg overflow-hidden rounded-3xl border shadow-2xl shadow-teal-900/15 ring-1 ring-teal-200/40"
                        @submit.prevent="submit"
                        @click.stop
                    >
                        <div class="relative border-b border-slate-100 bg-gradient-to-br from-teal-50/90 via-white to-cyan-50/50 px-6 pb-5 pt-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-teal-50 to-cyan-50 shadow-sm ring-1 ring-teal-200/50">
                                        <svg class="h-5 w-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" /></svg>
                                    </div>
                                    <div>
                                        <h3 id="weight-modal-title" class="text-lg font-bold text-slate-900">{{ editingId ? 'Ölçümü düzenle' : 'Yeni ölçüm' }}</h3>
                                        <p class="text-sm text-slate-500">{{ pet?.name }} için kilo ve isteğe bağlı ölçüler</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                    aria-label="Kapat"
                                    @click="modalOpen = false"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-5 px-6 py-6">
                            <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block sm:col-span-1">
                                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tarih</span>
                                    <input
                                        v-model="form.measured_at"
                                        type="date"
                                        required
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                                    />
                                </label>
                                <label class="block sm:col-span-1">
                                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Kilo (kg)</span>
                                    <div class="relative">
                                        <input
                                            v-model.number="form.weight_kg"
                                            type="number"
                                            step="0.1"
                                            min="0"
                                            required
                                            placeholder="0.0"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 pr-12 text-sm font-medium tabular-nums text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                                        />
                                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">kg</span>
                                    </div>
                                </label>
                            </div>

                            <div>
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">İsteğe bağlı ölçüler</p>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-medium text-slate-500">Boy (cm)</span>
                                        <input
                                            v-model.number="form.height_cm"
                                            type="number"
                                            step="0.1"
                                            min="0"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                                        />
                                    </label>
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-medium text-slate-500">Göğüs çevresi (cm)</span>
                                        <input
                                            v-model.number="form.chest_cm"
                                            type="number"
                                            step="0.1"
                                            min="0"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                                        />
                                    </label>
                                </div>
                            </div>

                            <label class="block">
                                <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Not</span>
                                <textarea
                                    v-model="form.notes"
                                    rows="3"
                                    placeholder="Örn. veteriner tartısı, sabah aç karnına…"
                                    class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100"
                                />
                            </label>
                        </div>

                        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-6 py-4 sm:flex-row sm:justify-end sm:gap-3">
                            <button
                                type="button"
                                class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-200/80 hover:text-slate-900"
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
                </div>
            </Transition>
        </Teleport>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { apiFetch } from '../api';
import { store, getActivePet } from '../store';
import { weightNavLabel } from '../speciesFeatures';
import { formatDate as fmtDate, formatDateShort } from '../utils/dateFormat';
import { formatWeightKg } from '../utils/formatWeight';

const pet = computed(() => getActivePet());

const weightPageTitle = computed(() => weightNavLabel(pet.value?.species));
const weightPageSubtitle = computed(() => {
    if (!pet.value) return '';
    const n = pet.value.name;
    const s = pet.value.species;
    if (s === 'bird' || s === 'rodent') {
        return `${n} için ağırlık geçmişi — küçük türlerde ölçüleri gram olarak da kaydedebilirsiniz (kg alanına 0.05 = 50 g).`;
    }
    if (s === 'reptile') {
        return `${n} için kilo ve isteğe bağlı boy/göğüs — trendleri tek bakışta görün.`;
    }
    return `${n} için büyüme ve kilo geçmişi — trendleri tek bakışta görün.`;
});
const items = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);
const formError = ref('');
const form = ref({ measured_at: '', weight_kg: null, height_cm: null, chest_cm: null, notes: '' });

const cW = 400;
const cH = 160;

const weights = computed(() => items.value.map((w) => parseFloat(w.weight_kg)));
const minW = computed(() => (weights.value.length ? formatWeightKg(Math.min(...weights.value)) : '0'));
const maxW = computed(() => (weights.value.length ? formatWeightKg(Math.max(...weights.value)) : '0'));

const pts = computed(() => {
    const w = weights.value;
    if (w.length < 2) return '';
    const mn = Math.min(...w) * 0.95;
    const mx = Math.max(...w) * 1.05;
    const r = mx - mn || 1;
    return w.map((v, i) => `${(i / (w.length - 1)) * cW},${cH - ((v - mn) / r) * cH}`).join(' ');
});

const areaPts = computed(() => {
    const line = pts.value;
    if (!line) return '';
    return `0,${cH} ${line} ${cW},${cH}`;
});

const dots = computed(() => {
    const w = weights.value;
    if (w.length < 2) return [];
    const mn = Math.min(...w) * 0.95;
    const mx = Math.max(...w) * 1.05;
    const r = mx - mn || 1;
    return w.map((v, i) => ({
        x: (i / (w.length - 1)) * cW,
        y: cH - ((v - mn) / r) * cH,
    }));
});

const sortedByDate = computed(() => [...items.value].sort((a, b) => String(a.measured_at).localeCompare(String(b.measured_at))));
const reversedItems = computed(() => [...sortedByDate.value].reverse());

const latestWeight = computed(() => {
    if (!sortedByDate.value.length) return '—';
    const last = sortedByDate.value[sortedByDate.value.length - 1];
    return formatWeightKg(last.weight_kg);
});

const latestDateLabel = computed(() => {
    if (!sortedByDate.value.length) return '';
    return fmtDate(sortedByDate.value[sortedByDate.value.length - 1].measured_at);
});

const weightDelta = computed(() => {
    if (sortedByDate.value.length < 2) return null;
    const prev = parseFloat(sortedByDate.value[sortedByDate.value.length - 2].weight_kg);
    const last = parseFloat(sortedByDate.value[sortedByDate.value.length - 1].weight_kg);
    return Math.round((last - prev) * 10) / 10;
});

const trendAbs = computed(() => {
    if (weightDelta.value === null) return '—';
    return Math.abs(weightDelta.value).toFixed(1);
});

const trendSign = computed(() => {
    if (weightDelta.value === null || weightDelta.value === 0) return '';
    return weightDelta.value > 0 ? '+' : '−';
});

const trendClass = computed(() => {
    if (weightDelta.value === null || weightDelta.value === 0) return 'text-slate-900';
    if (weightDelta.value > 0) return 'text-teal-700';
    return 'text-amber-700';
});

const trendLabel = computed(() => {
    if (sortedByDate.value.length < 2) return 'Karşılaştırma için en az 2 kayıt gerekir';
    return 'önceki ölçüme göre';
});

async function load() {
    if (!pet.value) {
        loading.value = false;
        items.value = [];
        return;
    }
    loading.value = true;
    try {
        const r = await apiFetch(`/pets/${pet.value.id}/weights`);
        items.value = r.data || [];
    } catch {
        items.value = [];
    } finally {
        loading.value = false;
    }
}

function openModal() {
    editingId.value = null;
    form.value = {
        measured_at: new Date().toISOString().slice(0, 10),
        weight_kg: null,
        height_cm: null,
        chest_cm: null,
        notes: '',
    };
    formError.value = '';
    modalOpen.value = true;
}

function openEdit(w) {
    editingId.value = w.id;
    form.value = {
        measured_at: String(w.measured_at).slice(0, 10),
        weight_kg: w.weight_kg != null ? Number(w.weight_kg) : null,
        height_cm: w.height_cm != null ? Number(w.height_cm) : null,
        chest_cm: w.chest_cm != null ? Number(w.chest_cm) : null,
        notes: w.notes || '',
    };
    formError.value = '';
    modalOpen.value = true;
}

async function submit() {
    formError.value = '';
    saving.value = true;
    try {
        if (editingId.value) {
            await apiFetch(`/pets/${pet.value.id}/weights/${editingId.value}`, { method: 'PATCH', json: form.value });
        } else {
            await apiFetch(`/pets/${pet.value.id}/weights`, { method: 'POST', json: form.value });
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

async function del(w) {
    if (!confirm('Bu ölçümü silmek istediğinize emin misiniz?')) return;
    try {
        await apiFetch(`/pets/${pet.value.id}/weights/${w.id}`, { method: 'DELETE' });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => {
    if (v) load();
});
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.2s ease;
}
.modal-enter-active form,
.modal-leave-active form {
    transition: transform 0.25s ease, opacity 0.2s ease;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
.modal-enter-from form,
.modal-leave-to form {
    opacity: 0;
    transform: translateY(12px) scale(0.98);
}
@media (min-width: 640px) {
    .modal-enter-from form,
    .modal-leave-to form {
        transform: scale(0.96);
    }
}
</style>
