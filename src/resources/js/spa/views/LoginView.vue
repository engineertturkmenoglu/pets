<template>
    <div class="relative flex h-dvh max-h-dvh flex-col overflow-hidden bg-slate-950 lg:flex-row">
        <!-- Sol: marka + tanıtım (dolu içerik; taşarsa yalnız bu sütunda kayar) -->
        <div
            class="relative flex min-h-0 flex-1 flex-col overflow-y-auto overscroll-y-contain px-6 py-8 sm:px-10 sm:py-10 lg:h-full lg:max-w-[min(100%,600px)] lg:flex-none lg:shrink-0 lg:px-12 lg:py-12"
        >
            <div class="login-bg-breathe pointer-events-none absolute inset-0 bg-gradient-to-br from-teal-900 via-slate-900 to-cyan-950"></div>
            <div class="login-orb pointer-events-none absolute -left-24 top-1/4 h-80 w-80 rounded-full bg-teal-500/25 blur-3xl"></div>
            <div class="login-orb login-orb--b pointer-events-none absolute -right-20 bottom-1/4 h-72 w-72 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="login-orb login-orb--c pointer-events-none absolute left-1/3 top-[42%] h-52 w-52 -translate-x-1/2 rounded-full bg-violet-500/18 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.035\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-90"></div>

            <div class="login-fade-up relative z-10 flex shrink-0 items-center gap-3">
                <span class="login-logo-bob flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-2xl shadow-lg ring-1 ring-white/10 backdrop-blur-sm">🐾</span>
                <div>
                    <p class="text-lg font-bold tracking-tight text-white">PetAI</p>
                    <p class="text-xs font-medium text-teal-200/90">Evcil hayvan bakım platformu</p>
                </div>
            </div>

            <div class="relative z-10 mt-8 flex flex-col gap-7 pb-2 sm:gap-8 lg:mt-10 lg:gap-9 lg:pb-4">
                <div>
                    <p class="login-fade-up login-delay-1 mb-3 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-teal-200/95 backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-400 opacity-40"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-teal-400"></span>
                        </span>
                        AI analiz · akıllı bildirimler
                    </p>
                    <h1 class="login-title-gradient login-fade-up login-delay-2 text-balance text-3xl font-bold leading-[1.15] tracking-tight sm:text-4xl lg:text-[2.35rem]">
                        Dostlarınızın bakımını tek yerden yönetin
                    </h1>
                    <p class="login-fade-up login-delay-3 mt-4 max-w-lg text-base leading-relaxed text-slate-300">
                        Kayıtlarınız yapay zeka ile analiz edilerek özetlenir; <strong class="font-semibold text-white">akıllı bildirimler</strong> önemli bakım ve hatırlatıcıları önceliklendirir. Özet ekran, beslenme, sağlık, takvim ve AI danışman — hepsi düzenli bir arayüzde.
                    </p>
                </div>

                <dl class="login-fade-up login-delay-4 grid grid-cols-3 gap-3 sm:gap-4">
                    <div class="login-stat-card rounded-2xl border border-white/10 bg-white/[0.06] px-3 py-3 text-center backdrop-blur-sm sm:px-4 sm:py-4">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Tür desteği</dt>
                        <dd class="mt-1 text-lg font-bold tabular-nums text-white sm:text-xl">6+</dd>
                        <dd class="text-[11px] text-slate-400">köpekten balığa</dd>
                    </div>
                    <div class="login-stat-card rounded-2xl border border-white/10 bg-white/[0.06] px-3 py-3 text-center backdrop-blur-sm sm:px-4 sm:py-4">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Modüller</dt>
                        <dd class="mt-1 text-lg font-bold tabular-nums text-white sm:text-xl">12+</dd>
                        <dd class="text-[11px] text-slate-400">takip alanı</dd>
                    </div>
                    <div class="login-stat-card rounded-2xl border border-white/10 bg-white/[0.06] px-3 py-3 text-center backdrop-blur-sm sm:px-4 sm:py-4">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Anlık</dt>
                        <dd class="mt-1 text-lg font-bold text-white sm:text-xl">Özet</dd>
                        <dd class="text-[11px] text-slate-400">dashboard</dd>
                    </div>
                </dl>

                <div class="login-fade-up login-delay-5 grid gap-3 sm:grid-cols-2">
                    <div class="login-feature-card rounded-xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm">
                        <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500/25 text-base ring-1 ring-teal-400/30">📊</span>
                            AI destekli özet
                        </div>
                        <p class="text-xs leading-relaxed text-slate-400">Verilerden eğilim ve özet; kilo eğrisi, hatırlatıcılar ve bakım uyarıları tek bakışta.</p>
                    </div>
                    <div class="login-feature-card rounded-xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm">
                        <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-500/25 text-base ring-1 ring-cyan-400/30">📅</span>
                            Bakım takvimi
                        </div>
                        <p class="text-xs leading-relaxed text-slate-400">Parazit, aşı ve rutin işler için tarih bazlı takip.</p>
                    </div>
                    <div class="login-feature-card rounded-xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm">
                        <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/20 text-base ring-1 ring-emerald-400/25">🏥</span>
                            Sağlık kayıtları
                        </div>
                        <p class="text-xs leading-relaxed text-slate-400">Geçmiş müşahede ve notlar; türe göre özelleşmiş alanlar.</p>
                    </div>
                    <div class="login-feature-card rounded-xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-sm">
                        <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/20 text-base ring-1 ring-violet-400/25">🤖</span>
                            AI danışman
                        </div>
                        <p class="text-xs leading-relaxed text-slate-400">Sohbet, bağlama duyarlı yanıtlar ve kayıtlarınıza dayalı analiz önerileri.</p>
                    </div>
                </div>

                <div class="login-violet-glow login-fade-up login-delay-6 rounded-xl border border-violet-400/25 bg-gradient-to-br from-violet-500/15 to-transparent p-4 backdrop-blur-sm ring-1 ring-violet-400/20">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-500/30 text-base ring-1 ring-violet-400/40" aria-hidden="true">🔔</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Akıllı bildirimler</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-400">Takvim ve kayıtlarınızla uyumlu; yapay zeka önceliği belirleyerek gecikmiş bakım ve önemli uyarıları öne çıkarır.</p>
                        </div>
                    </div>
                </div>

                <ul class="login-fade-up login-delay-7 space-y-3 text-sm text-slate-200">
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/30 text-teal-200 ring-1 ring-teal-400/30">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span>Çoklu evcil hayvan profili; aktif pet ile anında geçiş</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/30 text-teal-200 ring-1 ring-teal-400/30">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span>Türe özel ekranlar (ör. balık için ağırlık / aktivite gizleme)</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-500/30 text-teal-200 ring-1 ring-teal-400/30">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <span>Akıllı bildirimler: AI ile önceliklendirilmiş uyarılar ve gecikmiş hatırlatıcı vurgusu</span>
                    </li>
                </ul>

                <figure class="login-fade-up login-delay-8 rounded-2xl border border-white/10 bg-gradient-to-br from-white/[0.08] to-transparent p-5 backdrop-blur-sm">
                    <blockquote class="text-sm leading-relaxed text-slate-200">
                        «Artık mama saatleri ve aşı tarihleri dağınık notlarda değil; hepsi düzenli ve hatırlatıyor.»
                    </blockquote>
                    <figcaption class="mt-4 flex items-center gap-3 border-t border-white/10 pt-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-cyan-600 text-sm font-bold text-white shadow-md">
                            AY
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Ayşe Y.</p>
                            <p class="text-xs text-slate-400">İki kedi, bir köpek — İstanbul</p>
                        </div>
                    </figcaption>
                </figure>

                <div class="login-fade-up login-delay-9 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-6 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-teal-400/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        Şifreli oturum
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-teal-400/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        Veriler hesabınıza bağlı
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-teal-400/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        Akıllı bildirimler
                    </span>
                </div>
            </div>
        </div>

        <!-- Sağ: form -->
        <div
            class="flex shrink-0 flex-col justify-center bg-slate-50 px-4 py-6 sm:px-8 lg:min-h-0 lg:min-w-0 lg:flex-1 lg:shrink lg:overflow-y-auto lg:overscroll-y-contain lg:px-12 lg:py-10 xl:px-16"
        >
            <div class="mx-auto w-full max-w-md lg:max-w-lg">
                <div class="login-mobile-head mb-8 lg:hidden">
                    <p class="text-center text-2xl font-bold tracking-tight text-slate-900">Hesabınıza giriş</p>
                    <p class="mt-1 text-center text-sm text-slate-500">PetAI ile devam etmek için oturum açın</p>
                </div>

                <div class="mb-6 hidden items-center gap-4 lg:flex">
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-slate-200 to-slate-200"></div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Oturum</span>
                    <div class="h-px flex-1 bg-gradient-to-l from-transparent via-slate-200 to-slate-200"></div>
                </div>

                <form
                    class="login-form-in login-form-delay rounded-2xl border border-teal-200/50 bg-gradient-to-br from-white/95 via-teal-50/30 to-cyan-50/40 p-7 shadow-xl shadow-teal-900/10 ring-1 ring-teal-100/60 sm:p-8"
                    @submit.prevent="submit"
                >
                    <div class="mb-7 hidden lg:block">
                        <h2 class="text-xl font-bold tracking-tight text-slate-900">Giriş yap</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
                            Kayıtlı e-posta ve şifre ile panele erişin; AI analiz, akıllı bildirimler ve danışman dahil tüm özellikler hesabınızda. Demo ile hemen deneyebilirsiniz.
                        </p>
                    </div>

                    <div v-if="errorMsg" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ errorMsg }}
                    </div>

                    <label class="mb-5 block">
                        <span class="mb-2 block text-sm font-medium text-slate-700">E-posta adresi</span>
                        <input
                            v-model="email"
                            type="email"
                            required
                            autocomplete="username"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-slate-900 placeholder-slate-400 outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                            placeholder="ornek@email.com"
                        />
                    </label>
                    <label class="mb-2 block">
                        <span class="mb-2 block text-sm font-medium text-slate-700">Şifre</span>
                        <input
                            v-model="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-slate-900 outline-none transition focus:border-teal-500 focus:bg-teal-50/80 focus:ring-4 focus:ring-teal-500/15"
                        />
                    </label>
                    <p class="mb-7 text-right text-xs text-slate-400">Şifrenizi unuttuysanız yöneticinize başvurun.</p>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="welcome-btn-shine relative z-0 flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-teal-600/25 transition hover:from-teal-700 hover:to-cyan-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span class="relative z-10 inline-flex items-center gap-2">
                            <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" aria-hidden="true"></span>
                            {{ loading ? 'Giriş yapılıyor…' : 'Güvenli giriş yap' }}
                        </span>
                    </button>

                    <div class="mt-6 rounded-xl border border-teal-100 bg-gradient-to-br from-teal-50/80 to-cyan-50/50 px-4 py-4">
                        <p class="text-center text-xs font-semibold uppercase tracking-wide text-teal-800">Demo hesap</p>
                        <p class="mt-2 text-center text-xs text-slate-600">Hemen denemek için aşağıdaki bilgileri kullanabilirsiniz.</p>
                        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:justify-center sm:gap-3">
                            <code class="block rounded-lg bg-gradient-to-r from-teal-50 to-cyan-50 px-3 py-2 text-center text-xs font-mono text-teal-900 ring-1 ring-teal-200/70">demo@petai.local</code>
                            <code class="block rounded-lg bg-gradient-to-r from-teal-50 to-cyan-50 px-3 py-2 text-center text-xs font-mono text-teal-900 ring-1 ring-teal-200/70">Demo1234!</code>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap justify-center gap-2">
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-600">Çoklu pet</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-600">AI analiz</span>
                        <span class="rounded-full bg-violet-50 px-3 py-1 text-[11px] font-medium text-violet-800 ring-1 ring-violet-200/80">Akıllı bildirim</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-600">Takvim</span>
                    </div>

                    <p class="mt-6 text-center text-sm text-slate-600">
                        Hesabınız yok mu?
                        <router-link
                            :to="{ name: 'register', hash: '#kayit-formu' }"
                            class="font-semibold text-teal-700 underline decoration-teal-300 underline-offset-2 transition hover:text-teal-900"
                        >
                            Kayıt olun
                        </router-link>
                    </p>
                </form>

                <div class="mt-8 flex flex-col items-center gap-4 border-t border-slate-200/90 pt-8 text-center text-xs text-slate-500 sm:flex-row sm:justify-between sm:text-left">
                    <p class="max-w-xs leading-relaxed">
                        Giriş yaparak hizmet koşullarını ve veri işleme amaçlarını kabul etmiş olursunuz.
                    </p>
                    <a href="/" class="inline-flex shrink-0 items-center gap-2 font-medium text-slate-600 transition hover:text-teal-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        Ana sayfaya dön
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { apiFetch, setToken } from '../api';

const route = useRoute();
const router = useRouter();

const email = ref('demo@petai.local');
const password = ref('Demo1234!');
const loading = ref(false);
const errorMsg = ref('');

async function submit() {
    errorMsg.value = '';
    loading.value = true;
    try {
        const data = await apiFetch('/auth/login', {
            method: 'POST',
            json: { email: email.value, password: password.value },
        });
        if (data.token) {
            setToken(data.token);
        }
        const raw = route.query.redirect;
        let path = '/';
        if (typeof raw === 'string' && raw.length) {
            path = raw.startsWith('/app') ? raw.slice(4) || '/' : raw;
            if (!path.startsWith('/')) {
                path = `/${path}`;
            }
        }
        router.replace(path);
    } catch (e) {
        errorMsg.value = e.message || 'Giriş başarısız.';
    } finally {
        loading.value = false;
    }
}
</script>
