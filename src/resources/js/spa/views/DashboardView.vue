<template>
    <div class="pb-8">
        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white p-12 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">🐾</div>
            <p class="text-lg font-medium text-slate-700">Henüz evcil hayvan yok.</p>
            <router-link
                to="/pets"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:from-teal-600 hover:to-cyan-700"
            >
                Evcil hayvan ekle
            </router-link>
        </div>

        <div v-else>
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-start gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-50 text-2xl shadow-sm ring-1 ring-teal-100/80">📊</div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ pet.name }}</h1>
                        <p class="mt-1 text-sm text-slate-500">{{ speciesLabel(pet.species) }}{{ breedLine(pet) }}</p>
                    </div>
                </div>
            </div>

            <p
                v-if="pet?.species === 'fish'"
                class="mb-6 rounded-2xl border border-cyan-100 bg-cyan-50/80 px-4 py-3 text-sm text-cyan-900 ring-1 ring-cyan-100/60"
            >
                <span class="font-semibold">Balık profili:</span>
                Kilo, aktivite ve aşı bölümleri bu tür için kapalı. Tank beslenmesi, su değişimi ve gözlem için
                <router-link to="/feeding" class="font-medium text-cyan-800 underline decoration-cyan-300 hover:text-cyan-950">beslenme</router-link>,
                <router-link to="/health" class="font-medium text-cyan-800 underline decoration-cyan-300 hover:text-cyan-950">sağlık kayıtları</router-link>
                ve
                <router-link to="/care-schedule" class="font-medium text-cyan-800 underline decoration-cyan-300 hover:text-cyan-950">bakım takvimini</router-link>
                kullanın.
            </p>

            <!-- Care alerts -->
            <div
                v-if="data && data.care_alerts && data.care_alerts.length > 0"
                class="mb-8 overflow-hidden rounded-3xl border border-red-100 bg-gradient-to-br from-red-50/80 to-white shadow-sm ring-1 ring-red-100/60"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-red-100/80 bg-gradient-to-r from-red-50/90 to-rose-50/40 px-5 py-4">
                    <p class="font-semibold text-red-800">⚠️ {{ data.care_alerts.length }} bakım uyarısı</p>
                    <router-link to="/care-schedule" class="text-sm font-semibold text-teal-700 hover:text-teal-800">Takvime git →</router-link>
                </div>
                <ul class="space-y-2 p-4 sm:p-5">
                    <li v-for="(alert, i) in data.care_alerts.slice(0, 5)" :key="i" class="flex flex-wrap items-center gap-2 text-sm">
                        <span :class="alert.status === 'overdue' || alert.status === 'never_done' ? 'text-red-500' : 'text-amber-500'">
                            {{ alert.status === 'overdue' ? '🔴' : alert.status === 'never_done' ? '🔴' : '🟡' }}
                        </span>
                        <span class="font-medium text-slate-800">{{ alert.label }}</span>
                        <span class="text-xs text-slate-500">
                            {{
                                alert.status === 'never_done'
                                    ? '— hiç yapılmamış'
                                    : alert.status === 'overdue'
                                      ? `— ${alert.days_overdue} gün gecikmiş`
                                      : '— yakında yapılmalı'
                            }}
                        </span>
                    </li>
                </ul>
            </div>

            <div
                v-if="data && data.overdue_reminders_count > 0"
                class="mb-8 rounded-2xl border border-amber-100 bg-amber-50/60 px-5 py-4 text-sm font-medium text-amber-900 ring-1 ring-amber-100/80"
            >
                🔔 {{ data.overdue_reminders_count }} gecikmiş hatırlatıcı var!
            </div>

            <div v-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
                <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
                <p class="mt-4 text-sm text-slate-500">Özet yükleniyor…</p>
            </div>

            <div v-else-if="data" class="space-y-8">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <StatCard icon="🍖" label="Bugün beslenme" :value="data.today_feedings + ' öğün'" color="amber" />
                    <StatCard v-if="feat.activity" icon="🏃" label="Bugün aktivite" :value="data.today_activity_minutes + ' dk'" color="blue" />
                    <StatCard v-if="feat.weight" icon="⚖️" :label="weightStatLabel" :value="data.last_weight ? formatWeightKg(data.last_weight.weight_kg) + ' kg' : '—'" color="teal" />
                    <StatCard v-if="feat.vaccinations" icon="💉" label="Son aşı" :value="data.last_vaccination ? data.last_vaccination.vaccine_name : '—'" color="purple" />
                </div>

                <div v-if="showParasiteRow" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <CareAlert
                        icon="💊"
                        label="Son iç parazit"
                        :record="data.last_deworming"
                        :interval="data.deworming_interval_days ?? 90"
                        :next-due="data.next_deworming_due || ''"
                    />
                    <CareAlert
                        icon="🦟"
                        label="Son dış parazit"
                        :record="data.last_flea_tick"
                        :interval="data.flea_tick_interval_days ?? 30"
                        :next-due="data.next_flea_tick_due || ''"
                    />
                    <CareAlert v-if="feat.vaccinations" icon="💉" label="Son aşı" :record="data.last_vaccination" :interval="365" date-field="administered_date" />
                </div>

                <div
                    v-if="feat.weight && data.weight_history && data.weight_history.length > 1"
                    class="overflow-hidden rounded-3xl border app-card-tint shadow-sm ring-1 ring-slate-100/80"
                >
                    <div class="border-b border-slate-50 bg-gradient-to-r from-teal-50/40 via-white to-cyan-50/40 px-6 py-4">
                        <h2 class="text-sm font-semibold text-slate-900">{{ weightChartTitle }}</h2>
                        <p class="text-xs text-slate-500">{{ weightChartSubtitle }}</p>
                    </div>
                    <div class="relative h-52 w-full px-4 pb-6 pt-2 sm:h-56">
                        <svg :viewBox="'0 0 ' + chartW + ' ' + chartH" class="h-full w-full" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="dashLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#0d9488" />
                                    <stop offset="100%" stop-color="#0891b2" />
                                </linearGradient>
                                <linearGradient id="dashAreaGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="#14b8a6" stop-opacity="0.3" />
                                    <stop offset="100%" stop-color="#14b8a6" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <polygon :points="chartAreaPts" fill="url(#dashAreaGrad)" vector-effect="non-scaling-stroke" />
                            <polyline :points="chartPoints" fill="none" stroke="url(#dashLineGrad)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                            <circle v-for="(pt, i) in chartDots" :key="i" :cx="pt.x" :cy="pt.y" r="4" fill="white" stroke="#0d9488" stroke-width="2" vector-effect="non-scaling-stroke" />
                        </svg>
                        <div class="pointer-events-none absolute bottom-2 left-4 text-[11px] text-slate-400">{{ formatDateShort(data.weight_history[0].measured_at) }}</div>
                        <div class="pointer-events-none absolute bottom-2 right-4 text-[11px] text-slate-400">{{ formatDateShort(data.weight_history[data.weight_history.length - 1].measured_at) }}</div>
                    </div>
                </div>

                <div class="rounded-3xl border app-card-tint p-5 shadow-sm ring-1 ring-slate-100/80 sm:p-6">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-400">Yaklaşan hatırlatıcılar</h2>
                    <ul v-if="data.upcoming_reminders && data.upcoming_reminders.length" class="space-y-3">
                        <li
                            v-for="r in data.upcoming_reminders"
                            :key="r.id"
                            class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 text-sm ring-1 ring-slate-100/50"
                        >
                            <span class="text-lg">🔔</span>
                            <div class="min-w-0 flex-1">
                                <span class="font-medium text-slate-900">{{ r.title }}</span>
                                <span class="ml-2 text-xs text-slate-500">{{ formatDate(r.due_date) }}</span>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-slate-500">Yaklaşan hatırlatıcı yok.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { apiFetch } from '../api';
import { store, getActivePet } from '../store';
import { getSpeciesFeatures, weightNavLabel } from '../speciesFeatures';
import StatCard from '../components/StatCard.vue';
import CareAlert from '../components/CareAlert.vue';
import { formatDate, formatDateShort } from '../utils/dateFormat';
import { formatWeightKg } from '../utils/formatWeight';

const data = ref(null);
const loading = ref(false);

const pet = computed(() => getActivePet());

const feat = computed(() => getSpeciesFeatures(pet.value?.species));

const speciesMap = { dog: 'Köpek', cat: 'Kedi', bird: 'Kuş', rodent: 'Kemirgen', reptile: 'Sürüngen', fish: 'Balık' };
function speciesLabel(s) { return speciesMap[s] || s; }

function breedLine(p) {
    const manual = (p.breed || '').trim();
    if (manual) return ` · ${manual}`;
    return '';
}

const weightStatLabel = computed(() => {
    const s = pet.value?.species;
    if (s === 'bird' || s === 'rodent') return 'Son ağırlık';
    return 'Son kilo';
});

const weightChartTitle = computed(() => `${weightNavLabel(pet.value?.species)} — grafik`);
const weightChartSubtitle = computed(() => {
    const s = pet.value?.species;
    if (s === 'bird' || s === 'rodent') return 'kg — küçük türlerde tartımı gram ile de not edebilirsiniz';
    return 'kg — son ölçümler';
});

/** Balıkta mamul iç/dış parazit takibi genelde kullanılmaz */
const showParasiteRow = computed(() => pet.value?.species !== 'fish');

const chartW = 400;
const chartH = 150;

const chartPoints = computed(() => {
    const wh = data.value?.weight_history || [];
    if (wh.length < 2) return '';
    const weights = wh.map((w) => parseFloat(w.weight_kg));
    const mn = Math.min(...weights) * 0.95;
    const mx = Math.max(...weights) * 1.05;
    const range = mx - mn || 1;
    return wh
        .map((w, i) => {
            const x = (i / (wh.length - 1)) * chartW;
            const y = chartH - ((parseFloat(w.weight_kg) - mn) / range) * chartH;
            return `${x},${y}`;
        })
        .join(' ');
});

const chartAreaPts = computed(() => {
    const line = chartPoints.value;
    if (!line) return '';
    return `0,${chartH} ${line} ${chartW},${chartH}`;
});

const chartDots = computed(() => {
    const wh = data.value?.weight_history || [];
    if (wh.length < 2) return [];
    const weights = wh.map((w) => parseFloat(w.weight_kg));
    const mn = Math.min(...weights) * 0.95;
    const mx = Math.max(...weights) * 1.05;
    const range = mx - mn || 1;
    return wh.map((w, i) => ({
        x: (i / (wh.length - 1)) * chartW,
        y: chartH - ((parseFloat(w.weight_kg) - mn) / range) * chartH,
    }));
});

async function load() {
    if (!pet.value) {
        data.value = null;
        return;
    }
    loading.value = true;
    try {
        data.value = await apiFetch(`/pets/${pet.value.id}/dashboard`);
    } catch {
        data.value = null;
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => { if (v) load(); });
</script>
