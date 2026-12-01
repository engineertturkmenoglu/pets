<template>
    <div class="pb-10">
        <div v-if="!store.user" class="rounded-3xl border border-dashed border-slate-200 bg-gradient-to-b from-slate-50/80 to-white px-6 py-16 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-3xl ring-1 ring-teal-100">👤</div>
            <p class="text-slate-600">Oturum bilgisi yüklenemedi.</p>
        </div>

        <div v-else class="space-y-8">
            <!-- Üst hero -->
            <div
                class="relative overflow-hidden rounded-3xl border border-teal-100/90 bg-gradient-to-br from-teal-50/95 via-white to-cyan-50/40 shadow-[0_20px_50px_-24px_rgba(13,148,136,0.35)] ring-1 ring-teal-100/50"
            >
                <div
                    class="pointer-events-none absolute -right-20 -top-24 h-56 w-56 rounded-full bg-cyan-400/15 blur-3xl"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute -bottom-16 left-1/4 h-40 w-40 rounded-full bg-teal-400/10 blur-3xl"
                    aria-hidden="true"
                />
                <div class="relative flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                    <div class="flex items-center gap-5">
                        <div
                            class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-600 text-xl font-bold uppercase tracking-tight text-white shadow-lg shadow-teal-600/25 ring-2 ring-white/40"
                        >
                            {{ userInitials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-teal-700/80">Hesabınız</p>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ store.user.name }}</h1>
                            <p class="mt-1 truncate text-sm text-slate-500">{{ store.user.email }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-teal-800 shadow-sm ring-1 ring-teal-100/80"
                                >
                                    <span aria-hidden="true">🐾</span>
                                    {{ petCount }} evcil hayvan
                                </span>
                                <span
                                    v-if="isDemo"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-amber-100/90 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-amber-900 ring-1 ring-amber-200/80"
                                >
                                    Demo
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex shrink-0 flex-col gap-2 sm:items-end">
                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Panel</p>
                        <div class="flex flex-wrap gap-2">
                            <router-link
                                to="/"
                                class="inline-flex items-center gap-2 rounded-xl border border-teal-200/80 bg-white/90 px-4 py-2.5 text-sm font-semibold text-teal-900 shadow-sm transition hover:border-teal-300 hover:bg-teal-50/80"
                            >
                                <span aria-hidden="true">📊</span>
                                Özet
                            </router-link>
                            <router-link
                                to="/pets"
                                class="inline-flex items-center gap-2 rounded-xl border border-teal-200/80 bg-white/90 px-4 py-2.5 text-sm font-semibold text-teal-900 shadow-sm transition hover:border-teal-300 hover:bg-teal-50/80"
                            >
                                <span aria-hidden="true">🐾</span>
                                Petlerim
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="isDemo"
                class="flex gap-3 rounded-2xl border-2 border-amber-200/90 bg-gradient-to-r from-amber-50 to-orange-50 px-4 py-3 shadow-sm ring-1 ring-amber-100"
            >
                <span class="text-xl" aria-hidden="true">✨</span>
                <div>
                    <p class="text-sm font-semibold text-amber-950">Demo hesap</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-amber-900/85">
                        Bu oturum örnek verilerle çalışır. Kendi hesabınız için kayıt olabilirsiniz.
                    </p>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                <!-- Sol: kısayol / ipucu (aside) -->
                <aside class="space-y-4 lg:col-span-4">
                    <div
                        class="sticky top-24 space-y-4 rounded-3xl border border-slate-200/80 bg-gradient-to-b from-white to-slate-50/80 p-5 shadow-sm ring-1 ring-slate-100/80"
                    >
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Menü</p>
                        <nav class="space-y-1">
                            <router-link
                                to="/notifications"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-teal-50 hover:text-teal-900"
                            >
                                <span class="text-lg" aria-hidden="true">🔔</span>
                                Bildirimler
                            </router-link>
                            <router-link
                                to="/reminders"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-teal-50 hover:text-teal-900"
                            >
                                <span class="text-lg" aria-hidden="true">⏰</span>
                                Hatırlatıcılar
                            </router-link>
                            <router-link
                                to="/pets"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-teal-50 hover:text-teal-900"
                            >
                                <span class="text-lg" aria-hidden="true">➕</span>
                                Yeni pet ekle
                            </router-link>
                        </nav>
                    </div>
                    <div
                        class="rounded-2xl border border-teal-100/80 bg-gradient-to-br from-teal-50/50 to-cyan-50/30 px-4 py-4 text-sm leading-relaxed text-slate-600 ring-1 ring-teal-100/40"
                    >
                        <p class="font-semibold text-teal-900">Gizlilik</p>
                        <p class="mt-1 text-xs text-slate-600">
                            Adres ve telefon bilgileri yalnızca hesabınıza bağlıdır; yakın veteriner önerileri gibi özellikler için kullanılabilir.
                        </p>
                    </div>
                </aside>

                <!-- Sağ: formlar -->
                <div class="space-y-6 lg:col-span-8">
                    <form class="space-y-6" @submit.prevent="save">
                        <p v-if="formError" class="rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">{{ formError }}</p>
                        <p v-if="savedMsg" class="rounded-xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm text-teal-800">{{ savedMsg }}</p>

                        <section
                            class="overflow-hidden rounded-3xl border app-card-tint shadow-md ring-1 ring-slate-100/60"
                        >
                            <div
                                class="flex items-center gap-3 border-b border-teal-100/60 bg-gradient-to-r from-teal-50/40 to-cyan-50/30 px-5 py-4"
                            >
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg shadow-sm ring-1 ring-teal-100/80"
                                    aria-hidden="true"
                                >
                                    ✉️
                                </span>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-900">Hesap</h2>
                                    <p class="text-xs text-slate-500">Kimlik ve iletişim</p>
                                </div>
                            </div>
                            <div class="space-y-5 p-5 sm:p-6">
                                <div>
                                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">E-posta</span>
                                    <p
                                        class="rounded-xl border border-slate-200/80 bg-slate-50/90 px-4 py-3 text-sm font-medium text-slate-800"
                                    >
                                        {{ store.user.email }}
                                    </p>
                                    <p class="mt-1 max-w-md text-xs text-slate-400">E-posta değişikliği için yönetici ile iletişime geçin.</p>
                                </div>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-slate-700">Ad soyad</span>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        required
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                                    />
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-slate-700">Telefon</span>
                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        placeholder="05xx xxx xx xx"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                                    />
                                </label>
                            </div>
                        </section>

                        <section
                            class="overflow-hidden rounded-3xl border app-card-tint shadow-md ring-1 ring-slate-100/60"
                        >
                            <div
                                class="flex items-center gap-3 border-b border-teal-100/60 bg-gradient-to-r from-teal-50/40 to-cyan-50/30 px-5 py-4"
                            >
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg shadow-sm ring-1 ring-teal-100/80"
                                    aria-hidden="true"
                                >
                                    📍
                                </span>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-900">Konum</h2>
                                    <p class="text-xs text-slate-500">İl, ilçe ve adres</p>
                                </div>
                            </div>
                            <div class="space-y-5 p-5 sm:p-6">
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <label class="block sm:col-span-1">
                                        <span class="mb-1.5 block text-sm font-medium text-slate-700">İl</span>
                                        <select
                                            v-model="form.province"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                                        >
                                            <option value="">Seçin</option>
                                            <option v-for="p in provinces" :key="p" :value="p">{{ p }}</option>
                                        </select>
                                    </label>
                                    <label class="block sm:col-span-1">
                                        <span class="mb-1.5 block text-sm font-medium text-slate-700">İlçe</span>
                                        <select
                                            v-model="form.district"
                                            :disabled="!form.province"
                                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100 disabled:cursor-not-allowed disabled:opacity-60"
                                        >
                                            <option value="">{{ form.province ? 'İlçe seçin' : 'Önce il seçin' }}</option>
                                            <option v-for="d in districtOptions" :key="d" :value="d">{{ d }}</option>
                                        </select>
                                    </label>
                                </div>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-slate-700">Açık adres</span>
                                    <textarea
                                        v-model="form.address"
                                        rows="3"
                                        placeholder="Mahalle, sokak, bina no…"
                                        class="w-full resize-none rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                                    />
                                </label>
                            </div>
                        </section>

                        <div class="flex justify-end border-t border-slate-100 pt-2">
                            <button
                                type="submit"
                                :disabled="saving"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-600/20 transition hover:from-teal-600 hover:to-cyan-700 disabled:opacity-50"
                            >
                                <span v-if="saving" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                                {{ saving ? 'Kaydediliyor…' : 'Değişiklikleri kaydet' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { apiFetch } from '../api';
import { store } from '../store';
import { getDistrictsForProvince } from '../data/trDistricts';
import { TR_PROVINCES } from '../data/trProvinces';

const provinces = TR_PROVINCES;

const districtOptions = computed(() => {
    const base = getDistrictsForProvince(form.province);
    const d = (form.district || '').trim();
    if (d && !base.includes(d)) {
        return [d, ...base].sort((a, b) => a.localeCompare(b, 'tr'));
    }
    return base;
});

const saving = ref(false);
const formError = ref('');
const savedMsg = ref('');

const isDemo = computed(() => store.user?.email === 'demo@petai.local');

const petCount = computed(() => store.pets?.length ?? 0);

const userInitials = computed(() => {
    const n = (store.user?.name || '?').trim();
    const parts = n.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }
    return n.slice(0, 2).toUpperCase() || '?';
});

const form = reactive({
    name: '',
    phone: '',
    province: '',
    district: '',
    address: '',
});

function syncFromUser() {
    const u = store.user;
    if (!u) return;
    form.name = u.name || '';
    form.phone = u.phone || '';
    form.province = u.province || '';
    form.district = u.district || '';
    form.address = u.address || '';
}

watch(() => store.user, syncFromUser, { immediate: true });

watch(
    () => form.province,
    (next, prev) => {
        if (prev === undefined || prev === '') return;
        const opts = getDistrictsForProvince(next);
        if (form.district && !opts.includes(form.district)) {
            form.district = '';
        }
    },
);

function firstValidationMessage(body) {
    if (!body?.errors || typeof body.errors !== 'object') return null;
    for (const v of Object.values(body.errors)) {
        if (Array.isArray(v) && v[0]) return v[0];
        if (typeof v === 'string') return v;
    }
    return null;
}

async function save() {
    formError.value = '';
    savedMsg.value = '';
    saving.value = true;
    try {
        const updated = await apiFetch('/auth/profile', {
            method: 'PATCH',
            json: {
                name: form.name.trim(),
                phone: form.phone.trim() || null,
                province: form.province || null,
                district: form.district || null,
                address: form.address.trim() || null,
            },
        });
        store.user = updated;
        savedMsg.value = 'Profiliniz güncellendi.';
    } catch (e) {
        formError.value = firstValidationMessage(e.body) || e.message || 'Kayıt başarısız.';
    } finally {
        saving.value = false;
    }
}
</script>
