<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="PetAI — Beslenme ve sağlık takibi, yapay zeka ile veri analizi ve akıllı bildirimler. Evcil hayvan bakımını tek yerden yönetin.">
    <title>PetAI — Evcil hayvan bakım asistanı</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-slate-50 font-sans antialiased text-slate-900 selection:bg-teal-100 selection:text-teal-900">
    <div class="relative isolate overflow-hidden">
        <div class="welcome-bg-flow pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
            <div class="welcome-orb absolute -left-40 top-16 h-72 w-72 bg-teal-400/25"></div>
            <div class="welcome-orb welcome-orb--b absolute -right-24 top-32 h-[22rem] w-[22rem] bg-cyan-400/20"></div>
            <div class="welcome-orb welcome-orb--c absolute bottom-[-6rem] left-[20%] h-56 w-56 bg-violet-400/15"></div>
        </div>
        <div class="welcome-top-line-anim pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-teal-300/80 to-transparent"></div>

        <div class="mx-auto max-w-6xl px-4 pb-20 pt-6 sm:px-6 lg:px-8 lg:pb-28 lg:pt-10">
            <header class="welcome-fade-up flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] opacity-100 hover:opacity-90">
                    <span class="welcome-logo-bob flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-600 text-xl shadow-lg shadow-teal-500/25 ring-1 ring-white/20" aria-hidden="true">🐾</span>
                    <div>
                        <p class="text-lg font-bold tracking-tight text-slate-900">PetAI</p>
                        <p class="text-xs font-medium text-slate-500">Evcil hayvan bakım platformu</p>
                    </div>
                </a>
                <nav class="flex w-full flex-wrap items-center justify-center gap-2 sm:w-auto sm:justify-end sm:gap-3" aria-label="Ana navigasyon">
                    <a href="#ozellikler" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:bg-slate-100 hover:text-slate-900 md:inline-flex">Özellikler</a>
                    <a href="#nasil" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:bg-slate-100 hover:text-slate-900 md:inline-flex">Nasıl çalışır</a>
                    <a href="#sss" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:bg-slate-100 hover:text-slate-900 md:inline-flex">SSS</a>
                    <a
                        href="{{ route('spa', ['any' => 'login']) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:border-slate-300 hover:bg-slate-50"
                    >
                        Giriş yap
                    </a>
                    <a
                        href="{{ route('spa', ['any' => 'register']) }}#kayit-formu"
                        class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-500/25 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:from-teal-700 hover:to-cyan-700"
                    >
                        Kayıt ol
                    </a>
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-transparent px-3 py-2.5 text-sm font-medium text-teal-700 underline-offset-4 hover:underline"
                        >
                            Panel
                        </a>
                    @endauth
                </nav>
            </header>

            <main>
                {{-- Hero --}}
                <div class="mt-12 grid items-center gap-12 lg:mt-16 lg:grid-cols-2 lg:gap-16">
                    <div>
                        <p class="welcome-hero-badge-glow welcome-fade-up welcome-delay-1 mb-4 inline-flex items-center gap-2 rounded-full border border-teal-200/80 bg-teal-50/90 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-teal-800 backdrop-blur-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-400 opacity-40"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-teal-500"></span>
                            </span>
                            AI analiz · akıllı bildirimler · beslenme · sağlık
                        </p>
                        <h1 class="welcome-fade-up welcome-delay-2 welcome-title-gradient text-balance text-4xl font-bold tracking-tight sm:text-5xl sm:leading-[1.08]">
                            Dostlarınızın bakımını tek panelde toplayın
                        </h1>
                        <p class="welcome-fade-up welcome-delay-3 mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                            Çoklu pet profili ve türe özel ekranların yanında yapay zeka kayıtlarınızı analiz eder, özet ve öneriler sunar; <strong class="font-semibold text-slate-800">akıllı bildirimler</strong> ile gecikmeleri ve öncelikli işleri size doğru zamanda hatırlatır. Günlük rutini kaçırmayın — verileriniz düzenli ve erişilebilir kalsın.
                        </p>
                        <div class="welcome-fade-up welcome-delay-4 mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a
                                href="{{ url('/app') }}"
                                class="welcome-btn-shine welcome-btn-pulse group relative z-0 inline-flex items-center justify-center gap-2 overflow-hidden rounded-2xl bg-gradient-to-r from-teal-600 to-cyan-600 px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-teal-500/30 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:from-teal-700 hover:to-cyan-700"
                            >
                                <span class="relative z-10 inline-flex items-center gap-2">
                                    Ücretsiz dene
                                    <svg class="h-5 w-5 opacity-90 transition-transform duration-300 ease-[cubic-bezier(0.34,1.3,0.64,1)] group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                </span>
                            </a>
                            <a
                                href="{{ route('spa', ['any' => 'login']) }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-8 py-3.5 text-base font-semibold text-slate-800 shadow-sm transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:border-slate-300 hover:bg-slate-50"
                            >
                                Zaten hesabım var
                            </a>
                        </div>
                        <dl class="welcome-fade-up welcome-delay-5 mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                            <div class="welcome-stat-card rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-3 text-center shadow-sm backdrop-blur-sm">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Tür</dt>
                                <dd class="mt-1 text-xl font-bold tabular-nums text-slate-900">6+</dd>
                                <dd class="text-[11px] text-slate-500">köpek, kedi, kuş…</dd>
                            </div>
                            <div class="welcome-stat-card rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-3 text-center shadow-sm backdrop-blur-sm">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Modül</dt>
                                <dd class="mt-1 text-xl font-bold tabular-nums text-slate-900">12+</dd>
                                <dd class="text-[11px] text-slate-500">takip alanı</dd>
                            </div>
                            <div class="welcome-stat-card rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-3 text-center shadow-sm backdrop-blur-sm">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Özet</dt>
                                <dd class="mt-1 text-lg font-bold text-slate-900">Anlık</dd>
                                <dd class="text-[11px] text-slate-500">dashboard</dd>
                            </div>
                            <div class="welcome-stat-card rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-3 text-center shadow-sm backdrop-blur-sm">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">AI</dt>
                                <dd class="mt-1 text-lg font-bold text-slate-900">7/24</dd>
                                <dd class="text-[11px] text-slate-500">danışman</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="welcome-panel-in welcome-panel-delay relative mx-auto w-full max-w-[420px] lg:mx-0 lg:max-w-none">
                        <div class="absolute -right-4 -top-4 h-32 w-32 rounded-full bg-teal-400/20 blur-3xl"></div>
                        <div class="absolute -bottom-6 -left-6 h-28 w-28 rounded-full bg-cyan-400/15 blur-3xl"></div>
                        <div class="welcome-mock-float relative rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 ring-1 ring-slate-100 transition duration-[600ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:shadow-2xl hover:shadow-slate-900/10">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Bugün</p>
                                    <p class="text-lg font-bold text-slate-900">Özet paneli</p>
                                </div>
                                <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-800 ring-1 ring-teal-100">Canlı</span>
                            </div>
                            <ul class="mt-5 space-y-3 text-sm">
                                <li class="flex items-center gap-3 rounded-xl bg-slate-50 px-3 py-2.5 ring-1 ring-slate-100">
                                    <span class="text-lg" aria-hidden="true">🍖</span>
                                    <span class="min-w-0 flex-1 font-medium text-slate-800">Beslenme kaydı</span>
                                    <span class="shrink-0 text-xs font-medium text-teal-700">tamam</span>
                                </li>
                                <li class="flex items-center gap-3 rounded-xl bg-slate-50 px-3 py-2.5 ring-1 ring-slate-100">
                                    <span class="text-lg" aria-hidden="true">📅</span>
                                    <span class="min-w-0 flex-1 font-medium text-slate-800">Yakın bakım</span>
                                    <span class="shrink-0 text-xs font-medium text-amber-700">2 gün</span>
                                </li>
                                <li class="flex items-center gap-3 rounded-xl bg-slate-50 px-3 py-2.5 ring-1 ring-slate-100">
                                    <span class="text-lg" aria-hidden="true">📊</span>
                                    <span class="min-w-0 flex-1 font-medium text-slate-800">Kilo eğrisi</span>
                                    <span class="shrink-0 text-xs text-slate-500">grafik</span>
                                </li>
                                <li class="flex items-center gap-3 rounded-xl border border-violet-100 bg-violet-50/80 px-3 py-2.5 ring-1 ring-violet-100/80">
                                    <span class="text-lg" aria-hidden="true">🔔</span>
                                    <span class="min-w-0 flex-1 font-medium text-slate-800">Akıllı bildirim</span>
                                    <span class="shrink-0 text-xs font-medium text-violet-800">AI öncelik</span>
                                </li>
                            </ul>
                            <div class="mt-5 rounded-2xl border border-dashed border-teal-200 bg-gradient-to-br from-teal-50/80 to-cyan-50/50 px-4 py-3 text-center text-xs leading-relaxed text-teal-900">
                                <span class="font-semibold">AI</span> — sohbet, veri analizi ve akıllı uyarı özetleri
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Güven / değer --}}
                <div data-welcome-reveal data-welcome-variant="blur" class="mt-12 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 border-y border-slate-200/80 bg-white/50 py-6 text-sm text-slate-600 backdrop-blur-sm sm:justify-between sm:px-4">
                    <span class="inline-flex items-center gap-2">
                        <svg class="welcome-trust-pulse h-5 w-5 shrink-0 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        Hesabınıza bağlı veriler
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="welcome-trust-pulse h-5 w-5 shrink-0 text-teal-600" style="animation-delay: 0.4s" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        Güvenli oturum
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="welcome-trust-pulse h-5 w-5 shrink-0 text-teal-600" style="animation-delay: 0.8s" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        Hızlı, modern arayüz
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="welcome-trust-pulse h-5 w-5 shrink-0 text-teal-600" style="animation-delay: 1.2s" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        AI analiz ve akıllı uyarılar
                    </span>
                </div>

                {{-- Özellikler --}}
                <section id="ozellikler" class="scroll-mt-24 pt-20">
                    <div data-welcome-reveal data-welcome-variant="zoom" class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Neler sunuyoruz?</h2>
                        <p class="mt-3 text-lg text-slate-600">Günlük bakımdan sağlık takibine kadar modüller tek çatı altında; yapay zeka verilerinizi işleyerek özetler üretir, bildirimleri önceliklendirir.</p>
                    </div>
                    <ul class="mx-auto mt-12 grid max-w-5xl gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list" data-welcome-reveal-group>
                        <li data-welcome-reveal data-welcome-variant="slide-left" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-lg ring-1 ring-teal-100" aria-hidden="true">📊</div>
                            <h3 class="text-base font-semibold text-slate-900">Özet ve istatistikler</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Günlük özet, kilo grafiği ve yaklaşan hatırlatıcılarla her şey bir bakışta.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-right" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg ring-1 ring-amber-100" aria-hidden="true">🍖</div>
                            <h3 class="text-base font-semibold text-slate-900">Beslenme takibi</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Öğün kayıtları ve düzenli beslenme alışkanlığı için net takip.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-left" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-lg ring-1 ring-cyan-100" aria-hidden="true">🏥</div>
                            <h3 class="text-base font-semibold text-slate-900">Sağlık kayıtları</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Müşahede ve notlar; türe göre özelleşmiş alanlar.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-right" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-lg ring-1 ring-rose-100" aria-hidden="true">💉</div>
                            <h3 class="text-base font-semibold text-slate-900">Aşılar ve bakım</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Aşı takvimi ve parazit gibi periyodik işler için hatırlatıcılar.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-left" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-lg ring-1 ring-indigo-100" aria-hidden="true">📅</div>
                            <h3 class="text-base font-semibold text-slate-900">Bakım takvimi</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Gecikmiş ve yaklaşan işleri renkli uyarılarla görün.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-right" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-lg ring-1 ring-emerald-100" aria-hidden="true">🤖</div>
                            <h3 class="text-base font-semibold text-slate-900">AI danışman ve analiz</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Sorularınıza yanıt verir; beslenme ve sağlık kayıtlarından eğilim ve özet çıkarır, bakım kararlarını destekler.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="zoom" class="welcome-feature-card rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm ring-1 ring-slate-100/80 hover:border-teal-200/80">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-lg ring-1 ring-violet-100" aria-hidden="true">🔔</div>
                            <h3 class="text-base font-semibold text-slate-900">Akıllı bildirimler</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Hatırlatıcı ve bakım verilerinizle uyumlu, önceliği yapay zeka ile sıralanan bildirimler — önemli uyarıları kaçırmayın.</p>
                        </li>
                    </ul>
                </section>

                {{-- Nasıl çalışır --}}
                <section id="nasil" class="scroll-mt-24 pt-24">
                    <div data-welcome-reveal data-welcome-variant="blur" class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Nasıl çalışır?</h2>
                        <p class="mt-3 text-lg text-slate-600">Üç adımda düzene geçin.</p>
                    </div>
                    <ol class="mx-auto mt-12 grid max-w-5xl gap-8 md:grid-cols-3" data-welcome-reveal-group>
                        <li data-welcome-reveal data-welcome-variant="zoom" class="relative rounded-2xl border border-slate-200/80 bg-gradient-to-b from-white to-slate-50/80 p-6 pt-10 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:shadow-md">
                            <span class="absolute -top-3 left-6 flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-teal-500 to-cyan-600 text-sm font-bold text-white shadow-md">1</span>
                            <h3 class="text-lg font-semibold text-slate-900">Hesap açın</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Giriş yapın veya demo ile hemen deneyin; evcil hayvan profili oluşturun.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-right" class="relative rounded-2xl border border-slate-200/80 bg-gradient-to-b from-white to-slate-50/80 p-6 pt-10 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:shadow-md">
                            <span class="absolute -top-3 left-6 flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-teal-500 to-cyan-600 text-sm font-bold text-white shadow-md">2</span>
                            <h3 class="text-lg font-semibold text-slate-900">Türü seçin</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Köpek, kedi, kuş veya balık; ekranlar otomatik olarak uyarlanır.</p>
                        </li>
                        <li data-welcome-reveal data-welcome-variant="slide-left" class="relative rounded-2xl border border-slate-200/80 bg-gradient-to-b from-white to-slate-50/80 p-6 pt-10 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:shadow-md">
                            <span class="absolute -top-3 left-6 flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-teal-500 to-cyan-600 text-sm font-bold text-white shadow-md">3</span>
                            <h3 class="text-lg font-semibold text-slate-900">Takip edin</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Kayıt ve hatırlatıcılarla rutini sürdürün; AI analiz ve akıllı bildirimlerle öncelikleri görün, danışmana soru sorun.</p>
                        </li>
                    </ol>
                </section>

                {{-- SSS --}}
                <section id="sss" class="scroll-mt-24 pt-24">
                    <div data-welcome-reveal data-welcome-variant="zoom" class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Sık sorulan sorular</h2>
                        <p class="mt-3 text-lg text-slate-600">Kısa yanıtlar; daha fazlası için uygulamaya göz atın.</p>
                    </div>
                    <div class="mx-auto mt-10 max-w-2xl space-y-3" data-welcome-reveal-group>
                        <details data-welcome-reveal data-welcome-variant="blur" class="group rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] open:ring-teal-100 open:shadow-md">
                            <summary class="cursor-pointer list-none text-left text-sm font-semibold text-slate-900 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] after:float-right after:text-slate-400 after:content-['+'] group-open:after:content-['−']">Birden fazla evcil hayvan ekleyebilir miyim?</summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">Evet. Profiller arasında geçiş yapabilir; her biri için ayrı özet ve kayıtlar tutulur.</p>
                        </details>
                        <details data-welcome-reveal data-welcome-variant="slide-left" class="group rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] open:ring-teal-100 open:shadow-md">
                            <summary class="cursor-pointer list-none text-left text-sm font-semibold text-slate-900 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] after:float-right after:text-slate-400 after:content-['+'] group-open:after:content-['−']">Balık veya diğer türler için özel alan var mı?</summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">Türe göre bazı bölümler (ör. kilo, aktivite) otomatik olarak uyarlanır veya gizlenir.</p>
                        </details>
                        <details data-welcome-reveal data-welcome-variant="slide-right" class="group rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] open:ring-teal-100 open:shadow-md">
                            <summary class="cursor-pointer list-none text-left text-sm font-semibold text-slate-900 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] after:float-right after:text-slate-400 after:content-['+'] group-open:after:content-['−']">Demo hesap ile ne yapabilirim?</summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">Giriş sayfasındaki demo bilgileriyle tüm modülleri deneyebilir; örnek verilerle akışı keşfedebilirsiniz.</p>
                        </details>
                        <details data-welcome-reveal data-welcome-variant="zoom" class="group rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm ring-1 ring-slate-100 transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] open:ring-teal-100 open:shadow-md">
                            <summary class="cursor-pointer list-none text-left text-sm font-semibold text-slate-900 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] after:float-right after:text-slate-400 after:content-['+'] group-open:after:content-['−']">Akıllı bildirimler ve AI analiz nasıl çalışır?</summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">Sistem kayıtlarınızı ve takviminizi kullanır; yapay zeka özet ve öncelik önerileri sunar, bildirimleri buna göre sıralar. Ayrıca AI danışman ile doğrudan sohbet edebilirsiniz.</p>
                        </details>
                    </div>
                </section>

                {{-- Alt CTA --}}
                <section data-welcome-reveal data-welcome-variant="zoom" class="welcome-cta-glow mt-24 overflow-hidden rounded-3xl px-6 py-14 text-center shadow-xl sm:px-10">
                    <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Hazır mısınız?</h2>
                    <p class="mx-auto mt-3 max-w-lg text-slate-300">Analiz, akıllı bildirimler ve danışman tek yerde — birkaç dakikada başlayın.</p>
                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('spa', ['any' => 'register']) }}#kayit-formu" class="inline-flex items-center justify-center rounded-2xl bg-white px-8 py-3.5 text-base font-semibold text-slate-900 shadow-lg transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:bg-slate-100">
                            Kayıt ol
                        </a>
                        <a href="{{ route('spa', ['any' => 'login']) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/20 bg-white/10 px-8 py-3.5 text-base font-semibold text-white backdrop-blur-sm transition duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:bg-white/15">
                            Giriş yap
                        </a>
                    </div>
                </section>
            </main>

            <footer data-welcome-reveal data-welcome-variant="slide-right" class="mt-16 border-t border-slate-200/80 pt-10">
                <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 text-sm shadow-md" aria-hidden="true">🐾</span>
                        <div>
                            <p class="font-semibold text-slate-900">PetAI</p>
                            <p class="text-xs text-slate-500">Evcil hayvan bakım asistanı</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-6 text-sm">
                        <a href="#ozellikler" class="text-slate-600 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:text-teal-700">Özellikler</a>
                        <a href="#nasil" class="text-slate-600 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:text-teal-700">Nasıl çalışır</a>
                        <a href="{{ route('spa', ['any' => 'register']) }}#kayit-formu" class="text-slate-600 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:text-teal-700">Kayıt ol</a>
                        <a href="{{ route('spa', ['any' => 'login']) }}" class="text-slate-600 transition-colors duration-[450ms] ease-[cubic-bezier(0.16,1,0.32,1)] hover:text-teal-700">Giriş</a>
                    </div>
                </div>
                <p class="mt-8 text-center text-sm text-slate-500">
                    © {{ date('Y') }} PetAI · {{ config('app.name', 'PetAI') }}
                </p>
            </footer>
        </div>
    </div>
</body>
</html>
