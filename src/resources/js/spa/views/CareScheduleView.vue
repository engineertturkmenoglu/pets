<template>
    <div class="pb-8">
        <!-- Başlık -->
        <div class="mb-8 flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-50 text-2xl shadow-sm ring-1 ring-teal-100/80">📋</div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Bakım rehberi & takvim</h1>
                <p class="mt-1 max-w-xl text-sm text-slate-500">{{ pet?.name }} — veteriner standartlarına uygun bakım planı ve eğitici rehber</p>
            </div>
        </div>

        <div v-if="!pet" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white p-12 text-center text-slate-500">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">🐾</div>
            Önce bir evcil hayvan ekleyin.
        </div>

        <div v-else-if="loading" class="flex flex-col items-center justify-center rounded-3xl border app-card-tint py-20 shadow-sm">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-teal-500 border-t-transparent" />
            <p class="mt-4 text-sm text-slate-500">Yükleniyor…</p>
        </div>

        <div v-else-if="items.length === 0" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center text-slate-500">
            Bu tür için standart bakım takvimi bulunamadı.
        </div>

        <div v-else>
            <!-- Özet pano -->
            <div class="mb-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-center">
                    <p class="text-2xl font-bold text-red-600">{{ overdueCount }}</p>
                    <p class="mt-1 text-xs text-red-600">Süresi geçmiş</p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-center">
                    <p class="text-2xl font-bold text-amber-600">{{ warningCount }}</p>
                    <p class="mt-1 text-xs text-amber-600">Yaklaşan</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-center">
                    <p class="text-2xl font-bold text-emerald-600">{{ currentCount }}</p>
                    <p class="mt-1 text-xs text-emerald-600">Güncel</p>
                </div>
                <div class="app-card-tint rounded-xl border p-4 text-center">
                    <p class="text-2xl font-bold text-slate-700">{{ items.length }}</p>
                    <p class="mt-1 text-xs text-slate-500">Toplam bakım</p>
                </div>
            </div>

            <!-- Kategori filtreleri -->
            <div class="mb-6 flex flex-wrap gap-2">
                <button
                    v-for="cat in categories"
                    :key="cat.key"
                    type="button"
                    :class="[
                        'rounded-full px-4 py-1.5 text-xs font-semibold transition-all',
                        activeCategory === cat.key
                            ? 'bg-teal-500 text-white shadow-md'
                            : 'border border-teal-100/50 app-card-tint text-slate-600 hover:border-teal-300',
                    ]"
                    @click="activeCategory = cat.key"
                >
                    {{ cat.icon }} {{ cat.label }} ({{ countByCategory(cat.key) }})
                </button>
            </div>

            <!-- Bakım kartları -->
            <div class="space-y-4">
                <div
                    v-for="item in filteredItems"
                    :key="item.id"
                    :class="['overflow-hidden rounded-2xl border transition-all', alertBorderClass(item)]"
                >
                    <!-- Kart başlığı -->
                    <div
                        :class="['flex cursor-pointer items-start justify-between gap-3 p-5', alertBgClass(item)]"
                        @click="toggle(item.id)"
                    >
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-lg">{{ careIcon(item.care_type) }}</span>
                                <h3 class="font-semibold text-slate-900">{{ item.label_tr }}</h3>
                                <span :class="['rounded-full px-2 py-0.5 text-[10px] font-bold uppercase', importanceBadge(item.importance)]">
                                    {{ importanceLabel(item.importance) }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ item.description_tr }}</p>

                            <!-- Durum çubuğu -->
                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <template v-if="lastDone(item)">
                                    <div class="flex items-center gap-2">
                                        <div :class="['h-2.5 w-2.5 rounded-full', statusDot(item)]"></div>
                                        <span class="text-sm text-slate-700">
                                            Son: {{ formatDate(lastDone(item).date) }}
                                            <span class="text-xs text-slate-500">({{ lastDone(item).daysAgo }} gün önce)</span>
                                        </span>
                                        <span :class="['text-xs font-semibold', statusTextClass(item)]">
                                            {{ statusText(item) }}
                                        </span>
                                    </div>
                                    <p v-if="nextDueDateStr(item)" class="mt-1.5 w-full text-sm font-medium text-teal-900">
                                        Sonraki önerilen:
                                        <span class="tabular-nums">{{ formatDate(nextDueDateStr(item)) }}</span>
                                        <span v-if="nextDueIsPast(item)" class="ml-1 text-xs font-semibold text-red-600">(gecikmiş)</span>
                                    </p>
                                    <!-- İlerleme çubuğu -->
                                    <div class="hidden w-full flex-1 items-center gap-2 sm:flex">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-200">
                                            <div
                                                :class="['h-full rounded-full transition-all', progressBarColor(item)]"
                                                :style="{ width: progressPercent(item) + '%' }"
                                            ></div>
                                        </div>
                                        <span class="whitespace-nowrap text-[10px] text-slate-400">{{ daysRemaining(item) }}</span>
                                    </div>
                                </template>
                                <div v-else class="flex items-center gap-2">
                                    <div class="h-2.5 w-2.5 animate-pulse rounded-full bg-red-500"></div>
                                    <span class="text-sm font-medium text-red-600">Hiç yapılmamış — hemen yapılmalı</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="whitespace-nowrap rounded-lg bg-teal-500 px-3 py-2 text-xs font-semibold text-white hover:bg-teal-600"
                                @click.stop="markDone(item)"
                            >
                                ✓ Yaptırdım
                            </button>
                            <svg
                                :class="['h-5 w-5 text-slate-500 transition-transform', expanded.has(item.id) ? 'rotate-180' : '']"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Genişletilmiş içerik -->
                    <transition name="expand">
                        <div v-if="expanded.has(item.id)" class="border-t border-slate-100 bg-slate-50/50">
                            <!-- Sekmeler -->
                            <div class="flex overflow-x-auto border-b border-slate-100">
                                <button
                                    v-for="tab in getAvailableTabs(item)"
                                    :key="tab.key"
                                    type="button"
                                    :class="[
                                        'whitespace-nowrap px-4 py-2.5 text-xs font-medium transition-colors',
                                        activeTab[item.id] === tab.key
                                            ? 'border-b-2 border-teal-500 text-teal-600'
                                            : 'text-slate-400 hover:text-slate-600',
                                    ]"
                                    @click="activeTab[item.id] = tab.key"
                                >
                                    {{ tab.icon }} {{ tab.label }}
                                </button>
                            </div>

                            <div class="p-5">
                                <!-- Neden önemli -->
                                <div v-if="activeTab[item.id] === 'why' && item.why_tr" class="prose-content">
                                    <h4>Neden önemli?</h4>
                                    <p>{{ item.why_tr }}</p>
                                </div>

                                <!-- Nasıl yapılır -->
                                <div v-if="activeTab[item.id] === 'how' && item.how_tr" class="prose-content">
                                    <h4>Nasıl yapılır?</h4>
                                    <p>{{ item.how_tr }}</p>
                                </div>

                                <!-- Belirtiler -->
                                <div v-if="activeTab[item.id] === 'symptoms' && item.symptoms_tr" class="prose-content">
                                    <h4>Dikkat edilmesi gerekenler</h4>
                                    <div class="whitespace-pre-line">{{ item.symptoms_tr }}</div>
                                </div>

                                <!-- İpuçları -->
                                <div v-if="activeTab[item.id] === 'tips' && item.tips_tr" class="prose-content">
                                    <h4>Pratik ipuçları</h4>
                                    <div class="whitespace-pre-line">{{ item.tips_tr }}</div>
                                </div>

                                <!-- Uyarı -->
                                <div v-if="item.warning_tr && ['why', 'how', 'symptoms', 'tips'].includes(activeTab[item.id])" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                                    <p class="text-sm font-semibold text-red-600">⚠️ Uyarı</p>
                                    <p class="mt-1 text-sm text-red-500">{{ item.warning_tr }}</p>
                                </div>

                                <!-- Ek notlar -->
                                <div v-if="(item.season_note_tr || item.age_note_tr) && ['why', 'how', 'symptoms', 'tips'].includes(activeTab[item.id])" class="mt-4 flex flex-wrap gap-3">
                                    <div v-if="item.season_note_tr" class="min-w-[200px] flex-1 rounded-xl border border-blue-200 bg-blue-50 p-3">
                                        <p class="text-xs font-semibold text-blue-600">🌤 Mevsimsel not</p>
                                        <p class="mt-1 text-xs text-blue-500">{{ item.season_note_tr }}</p>
                                    </div>
                                    <div v-if="item.age_note_tr" class="min-w-[200px] flex-1 rounded-xl border border-purple-200 bg-purple-50 p-3">
                                        <p class="text-xs font-semibold text-purple-600">🐾 Yaşa özel not</p>
                                        <p class="mt-1 text-xs text-purple-500">{{ item.age_note_tr }}</p>
                                    </div>
                                </div>

                                <!-- Geçmiş kayıtlar -->
                                <div v-if="activeTab[item.id] === 'history'">
                                    <h4 class="mb-3 text-sm font-semibold text-slate-900">Geçmiş kayıtlar</h4>
                                    <div v-if="getHistory(item).length === 0" class="text-sm text-slate-400">Henüz kayıt yok.</div>
                                    <ul v-else class="space-y-2">
                                        <li
                                            v-for="rec in getHistory(item)"
                                            :key="rec.id"
                                            class="flex items-start gap-3 rounded-xl border border-teal-100/50 bg-gradient-to-r from-teal-50/40 to-slate-50/50 px-4 py-3 text-slate-800"
                                        >
                                            <div class="min-w-0 flex-1 space-y-1.5">
                                                <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-3">
                                                    <span class="text-sm font-semibold text-slate-900">{{ rec.title }}</span>
                                                    <time class="shrink-0 text-xs font-medium tabular-nums text-slate-500 sm:text-right">
                                                        {{ formatDate(rec.record_date) }}
                                                    </time>
                                                </div>
                                                <p v-if="rec.notes" class="text-sm leading-relaxed text-slate-600">{{ rec.notes }}</p>
                                            </div>
                                            <div class="flex shrink-0 flex-col gap-1 sm:flex-row sm:items-center sm:gap-2">
                                                <button type="button" class="text-xs font-medium text-teal-600 hover:text-teal-800" @click="openHealthEdit(rec)">Düzenle</button>
                                                <button type="button" class="text-xs text-red-500 hover:text-red-700" @click="deleteRecord(rec)">Sil</button>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>
        </div>

        <AppModal v-model="healthEditOpen" title="Kaydı düzenle" :subtitle="pet ? pet.name : ''" emoji="🏥" size="lg">
            <form class="space-y-4" @submit.prevent="saveHealthEdit">
                <p v-if="healthEditError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ healthEditError }}</p>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tür</span>
                    <select v-model="healthEditForm.type" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100">
                        <option v-for="t in healthEditTypes" :key="t.value" :value="t.value">{{ t.icon }} {{ t.label }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Başlık</span>
                    <input v-model="healthEditForm.title" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tarih</span>
                    <input v-model="healthEditForm.record_date" type="date" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label v-if="healthEditForm.type === 'weight'" class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Kilo (kg)</span>
                    <input v-model.number="healthEditForm.weight_kg" type="number" step="0.1" class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Not</span>
                    <textarea v-model="healthEditForm.notes" rows="3" class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none focus:border-teal-400 focus:bg-teal-50/80 focus:ring-2 focus:ring-teal-100" />
                </label>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end sm:gap-3">
                    <button type="button" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100" @click="healthEditOpen = false">İptal</button>
                    <button type="submit" :disabled="healthEditSaving" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md disabled:opacity-50">
                        <span v-if="healthEditSaving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                        {{ healthEditSaving ? 'Kaydediliyor…' : 'Kaydet' }}
                    </button>
                </div>
            </form>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { apiFetch } from '../api';
import { formatDate } from '../utils/dateFormat';
import { store, getActivePet } from '../store';
import AppModal from '../components/AppModal.vue';

const pet = computed(() => getActivePet());
const items = ref([]);
const healthRecords = ref([]);
const loading = ref(true);
const expanded = reactive(new Set());
const activeTab = reactive({});
const activeCategory = ref('all');

const healthEditOpen = ref(false);
const healthEditSaving = ref(false);
const healthEditError = ref('');
const healthEditId = ref(null);
const healthEditForm = ref({ type: 'deworming', title: '', record_date: '', weight_kg: null, notes: '' });

const healthEditTypes = [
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

const categories = [
    { key: 'all', icon: '📋', label: 'Tümü' },
    { key: 'parasite', icon: '🦠', label: 'Parazit Koruma' },
    { key: 'health', icon: '🏥', label: 'Sağlık Kontrol' },
    { key: 'hygiene', icon: '✨', label: 'Bakım & Hijyen' },
    { key: 'nutrition', icon: '🥗', label: 'Beslenme' },
];

const careIcons = {
    deworming: '💊', flea_tick: '🦟', vet_checkup: '🏥', dental: '🦷',
    grooming: '✂️', nail_trim: '💅', ear_cleaning: '👂', eye_cleaning: '👁️',
    weight_check: '⚖️', nutrition_review: '🥗', litter_hygiene: '🧹',
    cage_cleaning: '🏠',
};
function careIcon(t) { return careIcons[t] || '📋'; }

const typeToHealthType = {
    deworming: 'deworming', flea_tick: 'flea_tick', vet_checkup: 'vet_visit',
    dental: 'vet_visit', grooming: 'grooming', nail_trim: 'grooming',
    ear_cleaning: 'grooming', eye_cleaning: 'grooming', weight_check: 'weight',
    nutrition_review: 'other', litter_hygiene: 'other', cage_cleaning: 'other',
};

const allTabs = [
    { key: 'why', icon: '❓', label: 'Neden?', field: 'why_tr' },
    { key: 'how', icon: '📖', label: 'Nasıl?', field: 'how_tr' },
    { key: 'symptoms', icon: '🔍', label: 'Belirtiler', field: 'symptoms_tr' },
    { key: 'tips', icon: '💡', label: 'İpuçları', field: 'tips_tr' },
    { key: 'history', icon: '📜', label: 'Geçmiş', field: null },
];

function getAvailableTabs(item) {
    return allTabs.filter(t => !t.field || item[t.field]);
}

function toggle(id) {
    if (expanded.has(id)) {
        expanded.delete(id);
    } else {
        expanded.add(id);
        if (!activeTab[id]) {
            const tabs = getAvailableTabs(items.value.find(i => i.id === id));
            activeTab[id] = tabs[0]?.key || 'why';
        }
    }
}

const filteredItems = computed(() => {
    if (activeCategory.value === 'all') return items.value;
    return items.value.filter(i => i.category === activeCategory.value);
});

function countByCategory(cat) {
    if (cat === 'all') return items.value.length;
    return items.value.filter(i => i.category === cat).length;
}

function lastDone(item) {
    const ht = typeToHealthType[item.care_type] || item.care_type;
    const match = healthRecords.value
        .filter(r => r.type === ht)
        .sort((a, b) => new Date(b.record_date) - new Date(a.record_date))[0];
    if (!match) return null;
    const d = new Date(match.record_date);
    const daysAgo = Math.floor((new Date() - d) / 86400000);
    return { date: match.record_date, daysAgo };
}

function addDaysToIso(isoDate, days) {
    const n = Number(days);
    if (!isoDate || !Number.isFinite(n)) return '';
    const d = new Date(`${String(isoDate).slice(0, 10)}T12:00:00`);
    if (Number.isNaN(d.getTime())) return '';
    d.setDate(d.getDate() + n);
    if (Number.isNaN(d.getTime())) return '';
    return d.toISOString().slice(0, 10);
}

/** Son işlemden interval_days sonra önerilen tarih (YYYY-MM-DD) */
function nextDueDateStr(item) {
    const ld = lastDone(item);
    if (!ld) return '';
    const int = Number(item.interval_days);
    if (!Number.isFinite(int) || int <= 0) return '';
    return addDaysToIso(ld.date, int);
}

function nextDueIsPast(item) {
    const s = nextDueDateStr(item);
    if (!s) return false;
    const t = new Date(`${s}T12:00:00`);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return t < today;
}

function getHistory(item) {
    const ht = typeToHealthType[item.care_type] || item.care_type;
    return healthRecords.value
        .filter(r => r.type === ht)
        .sort((a, b) => new Date(b.record_date) - new Date(a.record_date));
}

function intervalDays(item) {
    const n = Number(item?.interval_days);
    return Number.isFinite(n) && n > 0 ? n : null;
}

function isOverdue(item) {
    const ld = lastDone(item);
    const int = intervalDays(item);
    if (!ld) return true;
    if (!int) return false;
    return ld.daysAgo > int;
}
function isWarning(item) {
    const ld = lastDone(item);
    const int = intervalDays(item);
    if (!ld || !int || isOverdue(item)) return false;
    return ld.daysAgo > int * 0.75;
}

const overdueCount = computed(() => items.value.filter(i => isOverdue(i)).length);
const warningCount = computed(() => items.value.filter(i => isWarning(i)).length);
const currentCount = computed(() => items.value.filter(i => !isOverdue(i) && !isWarning(i)).length);

function statusText(item) {
    if (isOverdue(item)) return 'Süresi geçti!';
    if (isWarning(item)) return 'Yakında yapılmalı';
    return 'Güncel ✓';
}
function statusTextClass(item) {
    if (isOverdue(item)) return 'text-red-600';
    if (isWarning(item)) return 'text-amber-600';
    return 'text-emerald-600';
}
function statusDot(item) {
    if (isOverdue(item)) return 'bg-red-500 animate-pulse';
    if (isWarning(item)) return 'bg-amber-500';
    return 'bg-emerald-500';
}

function alertBorderClass(item) {
    if (isOverdue(item)) return 'border-red-200';
    if (isWarning(item)) return 'border-amber-200';
    return 'border-emerald-200';
}
function alertBgClass(item) {
    if (isOverdue(item)) return 'bg-red-50';
    if (isWarning(item)) return 'bg-amber-50';
    return 'bg-emerald-50/50';
}

function progressPercent(item) {
    const ld = lastDone(item);
    const int = intervalDays(item);
    if (!ld || !int) return 0;
    return Math.min(100, Math.round((ld.daysAgo / int) * 100));
}
function progressBarColor(item) {
    const p = progressPercent(item);
    if (p >= 100) return 'bg-red-500';
    if (p >= 75) return 'bg-amber-500';
    return 'bg-emerald-500';
}
function daysRemaining(item) {
    const ld = lastDone(item);
    const int = intervalDays(item);
    if (!ld) return 'Gecikmiş';
    if (!int) return '—';
    const remaining = int - ld.daysAgo;
    if (remaining <= 0) return `${Math.abs(remaining)} gün gecikmiş`;
    return `${remaining} gün kaldı`;
}

function importanceBadge(imp) {
    if (imp === 'critical') return 'bg-red-100 text-red-600 ring-1 ring-red-200';
    if (imp === 'high') return 'bg-amber-100 text-amber-600 ring-1 ring-amber-200';
    if (imp === 'medium') return 'bg-blue-100 text-blue-600 ring-1 ring-blue-200';
    return 'bg-slate-100 text-slate-500 ring-1 ring-slate-200';
}
function importanceLabel(imp) {
    if (imp === 'critical') return 'Kritik';
    if (imp === 'high') return 'Yüksek';
    if (imp === 'medium') return 'Orta';
    return 'Düşük';
}

async function load() {
    if (!pet.value) {
        loading.value = false;
        return;
    }
    if (!pet.value.species) {
        items.value = [];
        healthRecords.value = [];
        loading.value = false;
        return;
    }
    loading.value = true;
    try {
        const [schedules, records] = await Promise.all([
            apiFetch(`/reference/standard-care?species=${encodeURIComponent(pet.value.species)}`),
            apiFetch(`/pets/${pet.value.id}/health-records`),
        ]);
        const raw = schedules?.data ?? schedules;
        items.value = Array.isArray(raw) ? raw : [];
        healthRecords.value = Array.isArray(records?.data) ? records.data : [];
    } catch {
        items.value = [];
        healthRecords.value = [];
    } finally {
        loading.value = false;
    }
}

async function markDone(item) {
    const ht = typeToHealthType[item.care_type] || item.care_type;
    const today = new Date().toISOString().split('T')[0];
    try {
        await apiFetch(`/pets/${pet.value.id}/health-records`, {
            method: 'POST',
            json: { type: ht, title: item.label_tr, record_date: today },
        });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

async function deleteRecord(rec) {
    if (!confirm('Bu kaydı silmek istediğinize emin misiniz?')) return;
    try {
        await apiFetch(`/pets/${pet.value.id}/health-records/${rec.id}`, { method: 'DELETE' });
        await load();
    } catch (e) {
        alert(e.message);
    }
}

function openHealthEdit(rec) {
    healthEditId.value = rec.id;
    healthEditForm.value = {
        type: rec.type,
        title: rec.title || '',
        record_date: String(rec.record_date).slice(0, 10),
        weight_kg: rec.weight_kg != null ? Number(rec.weight_kg) : null,
        notes: rec.notes || '',
    };
    healthEditError.value = '';
    healthEditOpen.value = true;
}

async function saveHealthEdit() {
    healthEditError.value = '';
    healthEditSaving.value = true;
    try {
        const payload = {
            type: healthEditForm.value.type,
            title: healthEditForm.value.title.trim(),
            record_date: healthEditForm.value.record_date,
            weight_kg: healthEditForm.value.weight_kg || null,
            notes: healthEditForm.value.notes || null,
        };
        await apiFetch(`/pets/${pet.value.id}/health-records/${healthEditId.value}`, { method: 'PATCH', json: payload });
        healthEditOpen.value = false;
        healthEditId.value = null;
        await load();
    } catch (e) {
        const errs = e.body?.errors;
        healthEditError.value = errs ? Object.values(errs).flat().join(' ') : e.message;
    } finally {
        healthEditSaving.value = false;
    }
}

onMounted(load);
watch(() => store.activePetId, load);
watch(pet, (v) => { if (v) load(); });
</script>

<style scoped>
@reference "tailwindcss";

.prose-content h4 {
    @apply mb-2 text-sm font-semibold text-teal-600;
}
.prose-content p,
.prose-content div {
    @apply text-sm leading-relaxed text-slate-600;
}
.expand-enter-active,
.expand-leave-active {
    transition: all 0.25s ease;
    overflow: hidden;
}
.expand-enter-from,
.expand-leave-to {
    opacity: 0;
    max-height: 0;
}
.expand-enter-to,
.expand-leave-from {
    opacity: 1;
    max-height: 2000px;
}
</style>
