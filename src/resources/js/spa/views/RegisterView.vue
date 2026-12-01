<template>
    <div class="relative flex min-h-screen flex-col bg-slate-950 lg:flex-row">
        <div
            class="relative order-2 flex min-h-[240px] flex-1 flex-col overflow-hidden px-6 py-8 sm:min-h-0 sm:px-10 sm:py-10 lg:order-none lg:max-w-[min(100%,480px)] lg:shrink-0 lg:px-10 lg:py-12"
        >
            <div class="login-bg-breathe pointer-events-none absolute inset-0 bg-gradient-to-br from-teal-900 via-slate-900 to-cyan-950"></div>
            <div class="login-orb pointer-events-none absolute -left-24 top-1/4 h-72 w-72 rounded-full bg-teal-500/20 blur-3xl"></div>
            <div class="relative z-10 flex shrink-0 items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-2xl shadow-lg ring-1 ring-white/10 backdrop-blur-sm">🐾</span>
                <div>
                    <p class="text-lg font-bold tracking-tight text-white">PetAI</p>
                    <p class="text-xs font-medium text-teal-200/90">Yeni hesap</p>
                </div>
            </div>
            <div class="relative z-10 mt-8 flex flex-1 flex-col justify-center gap-6 lg:mt-10">
                <h1 class="text-balance text-2xl font-bold leading-tight tracking-tight text-white sm:text-3xl">
                    Birkaç adımda hesabınızı oluşturun
                </h1>
                <p class="max-w-md text-sm leading-relaxed text-slate-300">
                    İletişim ve konum bilgileri, yakın veteriner önerileri ve gelecekteki özellikler için kullanılır; istediğiniz zaman profilden güncelleyebilirsiniz.
                </p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold text-teal-200">Hesap</p>
                        <p class="mt-1 text-sm text-slate-300">Ad, e-posta ve güvenli şifre</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold text-teal-200">Konum</p>
                        <p class="mt-1 text-sm text-slate-300">İl, ilçe ve isteğe bağlı adres</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400">
                    Zaten hesabınız var mı?
                    <router-link :to="{ name: 'login' }" class="font-semibold text-teal-300 hover:text-white"> Giriş yapın </router-link>
                </p>
            </div>
        </div>

        <div class="order-1 flex flex-1 flex-col justify-center bg-slate-50 px-4 py-8 sm:px-8 lg:order-none lg:overflow-y-auto lg:py-14 lg:px-12 xl:px-16">
            <div class="mx-auto w-full max-w-lg">
                <div class="mb-6 lg:hidden">
                    <p class="text-center text-xl font-bold text-slate-900">Kayıt ol</p>
                    <p class="mt-1 text-center text-sm text-slate-500">Tüm alanları doldurun</p>
                </div>

                <form
                    id="kayit-formu"
                    class="scroll-mt-24 rounded-2xl border border-teal-200/50 bg-gradient-to-br from-white/95 via-teal-50/30 to-cyan-50/40 p-6 shadow-xl shadow-teal-900/10 ring-1 ring-teal-100/60 sm:p-8"
                    @submit.prevent="submit"
                >
                    <div class="mb-6 hidden lg:block">
                        <h2 class="text-xl font-bold tracking-tight text-slate-900">Hesap oluştur</h2>
                        <p class="mt-1 text-sm text-slate-500">Bilgileriniz hesabınıza özel olarak saklanır.</p>
                    </div>

                    <div v-if="errorMsg" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ errorMsg }}
                    </div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-teal-700/80">Hesap</p>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">Ad soyad</span>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            autocomplete="name"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">E-posta</span>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            autocomplete="email"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">Şifre</span>
                        <input
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>
                    <label class="mb-6 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">Şifre (tekrar)</span>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-teal-700/80">İletişim ve konum</p>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">Telefon (isteğe bağlı)</span>
                        <input
                            v-model="form.phone"
                            type="tel"
                            autocomplete="tel"
                            placeholder="05xx xxx xx xx"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">İl</span>
                        <select
                            v-model="form.province"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        >
                            <option disabled value="">İl seçin</option>
                            <option v-for="p in provinces" :key="p" :value="p">{{ p }}</option>
                        </select>
                    </label>
                    <label class="mb-4 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">İlçe</span>
                        <select
                            v-model="form.district"
                            required
                            :disabled="!form.province"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <option disabled value="">{{ form.province ? 'İlçe seçin' : 'Önce il seçin' }}</option>
                            <option v-for="d in districtOptions" :key="d" :value="d">{{ d }}</option>
                        </select>
                    </label>
                    <label class="mb-6 block">
                        <span class="mb-1.5 block text-sm font-medium text-slate-700">Açık adres (isteğe bağlı)</span>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            placeholder="Mahalle, sokak, bina no…"
                            class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-teal-600/25 transition hover:from-teal-700 hover:to-cyan-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" aria-hidden="true"></span>
                        {{ loading ? 'Kayıt yapılıyor…' : 'Hesabı oluştur' }}
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-slate-500">
                    <router-link :to="{ name: 'login' }" class="font-medium text-teal-700 hover:text-teal-900">Giriş sayfasına dön</router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { apiFetch, setToken } from '../api';
import { loadUser } from '../store';
import { getDistrictsForProvince } from '../data/trDistricts';
import { TR_PROVINCES } from '../data/trProvinces';

const router = useRouter();
const route = useRoute();

onMounted(() => {
    if (route.hash === '#kayit-formu') {
        requestAnimationFrame(() => {
            document.getElementById('kayit-formu')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }
});
const provinces = TR_PROVINCES;
const loading = ref(false);
const errorMsg = ref('');

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    phone: '',
    province: '',
    district: '',
    address: '',
});

const districtOptions = computed(() => getDistrictsForProvince(form.province));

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
    const vals = Object.values(body.errors);
    for (const v of vals) {
        if (Array.isArray(v) && v[0]) return v[0];
        if (typeof v === 'string') return v;
    }
    return null;
}

async function submit() {
    errorMsg.value = '';
    loading.value = true;
    try {
        const payload = {
            name: form.name.trim(),
            email: form.email.trim(),
            password: form.password,
            password_confirmation: form.password_confirmation,
            phone: form.phone.trim() || null,
            province: form.province,
            district: form.district,
            address: form.address.trim() || null,
        };
        const data = await apiFetch('/auth/register', {
            method: 'POST',
            json: payload,
        });
        if (data.token) {
            setToken(data.token);
        }
        await loadUser();
        router.replace({ name: 'home' });
    } catch (e) {
        errorMsg.value = firstValidationMessage(e.body) || e.message || 'Kayıt başarısız.';
    } finally {
        loading.value = false;
    }
}
</script>
