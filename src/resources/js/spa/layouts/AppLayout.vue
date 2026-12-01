<template>
    <div class="app-shell-gradient flex min-h-screen min-w-0 overflow-x-hidden text-slate-800">
        <!-- Sidebar -->
        <aside
            class="app-sidebar-surface fixed inset-y-0 left-0 z-30 flex h-screen max-h-screen w-60 flex-col overflow-hidden rounded-r-2xl border-r border-teal-200/55 backdrop-blur-xl transition-transform duration-300 ease-out"
            :class="{ '-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }"
        >
            <div class="flex min-h-0 flex-1 flex-col px-3 pb-2 pt-3">
                <!-- Marka -->
                <div class="mb-2 flex shrink-0 items-center gap-2.5">
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 text-lg shadow-md shadow-teal-500/20 ring-1 ring-white/35"
                    >
                        🐾
                    </span>
                    <div class="min-w-0">
                        <p class="text-[15px] font-bold leading-tight tracking-tight text-slate-900">PetAI</p>
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-teal-600/75">Panel</p>
                    </div>
                </div>

                <!-- Aktif pet -->
                <div class="mb-2 shrink-0">
                    <label class="mb-1 block px-0.5 text-[9px] font-bold uppercase tracking-wider text-teal-700/55">Aktif pet</label>
                    <select
                        :value="store.activePetId"
                        class="w-full cursor-pointer rounded-lg border border-teal-200/60 bg-white/90 px-2.5 py-1.5 text-xs font-medium text-slate-800 shadow-sm outline-none ring-1 ring-teal-100/40 transition focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                        @change="switchPet($event.target.value)"
                    >
                        <option v-if="store.pets.length === 0" :value="null">Pet yok</option>
                        <option v-for="p in store.pets" :key="p.id" :value="p.id">{{ p.name }}</option>
                    </select>
                </div>

                <!-- Menü: tek sütun, kaydırma yok -->
                <nav class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain px-0.5 pt-0.5 [-webkit-overflow-scrolling:touch]">
                    <p class="mb-1 px-1.5 text-[9px] font-bold uppercase tracking-wider text-teal-700/55">Genel</p>
                    <SideLink to="/" icon="📊" label="Özet" />
                    <SideLink to="/pets" icon="🐾" label="Evcil hayvanlarım" />
                    <SideLink to="/profile" icon="👤" label="Profil" skip-mobile-close />

                    <p class="mb-1 mt-1.5 px-1.5 text-[9px] font-bold uppercase tracking-wider text-teal-700/55">Günlük</p>
                    <SideLink to="/feeding" icon="🍖" label="Beslenme" />
                    <SideLink v-if="showWeight" to="/weight" icon="⚖️" :label="weightLabel" />
                    <SideLink v-if="showActivity" to="/activity" icon="🏃" :label="activityLabel" />

                    <p class="mb-1 mt-1.5 px-1.5 text-[9px] font-bold uppercase tracking-wider text-teal-700/55">Sağlık</p>
                    <SideLink v-if="showVaccinations" to="/vaccinations" icon="💉" label="Aşılar" />
                    <SideLink to="/health" icon="🏥" label="Sağlık kayıtları" />
                    <SideLink to="/care-schedule" icon="📅" label="Bakım takvimi" />
                    <SideLink to="/reminders" icon="🔔" label="Hatırlatıcılar" />

                    <p class="mb-1 mt-1.5 px-1.5 text-[9px] font-bold uppercase tracking-wider text-teal-700/55">Yapay zeka</p>
                    <SideLink to="/ai-chat" icon="🤖" label="AI Danışman" />
                </nav>
            </div>

            <!-- Alt: hesap -->
            <div
                class="shrink-0 space-y-2 border-t border-teal-100/60 bg-gradient-to-t from-teal-50/65 via-white/90 to-white p-2.5 shadow-[0_-12px_28px_-18px_rgba(15,118,110,0.15)]"
            >
                <router-link
                    to="/profile"
                    class="group flex items-center gap-2 rounded-xl border border-teal-100/90 bg-white/95 px-2.5 py-2 shadow-sm ring-1 ring-teal-100/50 transition hover:border-teal-200 hover:shadow-md"
                >
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-teal-500 to-cyan-600 text-[10px] font-bold uppercase tracking-tight text-white shadow-sm ring-1 ring-white/25"
                    >
                        {{ userInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-slate-900">{{ store.user?.name || 'Hesap' }}</p>
                        <p class="truncate text-[10px] leading-tight text-slate-500">{{ store.user?.email }}</p>
                    </div>
                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </router-link>

                <button
                    type="button"
                    class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200/90 bg-white/90 px-2 py-2 text-xs font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200/70 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                    @click="logout"
                >
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Çıkış
                </button>
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-20 bg-slate-900/25 backdrop-blur-[2px] lg:hidden" @click="sidebarOpen = false" />

        <!-- Main -->
        <div class="flex min-h-screen min-w-0 flex-1 flex-col lg:ml-60">
            <header
                class="app-header-bar sticky top-0 z-10 flex items-center justify-between border-b py-3 pl-[max(1rem,env(safe-area-inset-left))] pr-[max(1rem,env(safe-area-inset-right))] pt-[max(0.75rem,env(safe-area-inset-top))] shadow-sm backdrop-blur-md sm:pl-5 sm:pr-5"
            >
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="rounded-xl p-2 text-slate-500 transition hover:bg-teal-50 hover:text-teal-800 lg:hidden"
                        aria-label="Menüyü aç"
                        @click="sidebarOpen = !sidebarOpen"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <span class="truncate font-semibold text-slate-900">{{ getActivePet()?.name || 'PetAI' }}</span>
                </div>

                <!-- Bildirim zili -->
                <div class="relative">
                    <button
                        type="button"
                        class="relative rounded-xl p-2 text-slate-500 transition hover:bg-teal-50 hover:text-teal-800"
                        aria-label="Bildirimler"
                        @click="toggleNotifications"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span
                            v-if="unreadCount > 0"
                            class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white"
                        >
                            {{ unreadCount > 99 ? '99+' : unreadCount }}
                        </span>
                    </button>

                    <!-- Bildirim dropdown -->
                    <transition name="dropdown">
                        <div
                            v-if="showNotifications"
                            class="app-notify-panel absolute right-0 top-12 z-50 w-[min(100vw-2rem,24rem)] rounded-2xl border shadow-2xl shadow-teal-900/10 ring-1 ring-teal-100/50 sm:w-96"
                        >
                            <div class="flex items-center justify-between border-b border-slate-100/90 bg-gradient-to-r from-teal-50/40 to-cyan-50/30 px-4 py-3">
                                <h3 class="text-sm font-semibold text-slate-900">Bildirimler</h3>
                                <button
                                    v-if="unreadCount > 0"
                                    type="button"
                                    class="text-xs text-teal-600 hover:text-teal-700 font-medium"
                                    @click="markAllRead"
                                >
                                    Tümünü okundu yap
                                </button>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <div v-if="notifications.length === 0" class="p-6 text-center text-sm text-slate-400">
                                    Bildirim yok
                                </div>
                                <div
                                    v-for="n in notifications.slice(0, 8)"
                                    :key="n.id"
                                    :class="[
                                        'flex gap-3 border-b border-slate-50 px-4 py-3 cursor-pointer transition-colors hover:bg-slate-50',
                                        !n.read_at ? 'bg-teal-50/40' : '',
                                    ]"
                                    @click="readAndNavigate(n)"
                                >
                                    <div class="mt-0.5 text-lg">{{ notifIcon(n) }}</div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-800 truncate">{{ n.data.title }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ n.data.body }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1">{{ timeAgo(n.created_at) }}</p>
                                    </div>
                                    <div v-if="!n.read_at" class="mt-2 h-2 w-2 flex-shrink-0 rounded-full bg-teal-500"></div>
                                </div>
                            </div>
                            <router-link
                                to="/notifications"
                                class="block border-t border-slate-100 px-4 py-3 text-center text-xs font-medium text-teal-600 hover:bg-slate-50 hover:text-teal-700 transition-colors"
                                @click="showNotifications = false"
                            >
                                Tüm bildirimleri gör →
                            </router-link>
                        </div>
                    </transition>
                </div>
            </header>
            <main
                class="flex min-h-0 flex-1 flex-col p-4 pb-[max(1.25rem,env(safe-area-inset-bottom))] pt-4 sm:p-5 lg:px-8 lg:pb-10 lg:pt-8"
            >
                <div class="mx-auto flex min-h-0 w-full max-w-6xl flex-1 flex-col">
                    <router-view :key="store.activePetId" />
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, provide, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { apiFetch, setToken } from '../api';
import { store, loadUser, loadPets, setActivePet, getActivePet, restoreActivePet } from '../store';
import { activityNavLabel, hasSpeciesFeature, weightNavLabel } from '../speciesFeatures';
import SideLink from '../components/SideLink.vue';

const router = useRouter();
const sidebarOpen = ref(true);

provide('closeMobileSidebar', () => {
    if (typeof window !== 'undefined' && window.innerWidth < 1024) {
        sidebarOpen.value = false;
    }
});
const showNotifications = ref(false);
const notifications = ref([]);
const unreadCount = ref(0);
let pollInterval = null;

function switchPet(id) { setActivePet(parseInt(id, 10)); }

const pet = computed(() => getActivePet());

const showWeight = computed(() => {
    if (!store.pets.length) return true;
    return hasSpeciesFeature(pet.value?.species, 'weight');
});
const showActivity = computed(() => {
    if (!store.pets.length) return true;
    return hasSpeciesFeature(pet.value?.species, 'activity');
});
const showVaccinations = computed(() => {
    if (!store.pets.length) return true;
    return hasSpeciesFeature(pet.value?.species, 'vaccinations');
});
const weightLabel = computed(() => weightNavLabel(pet.value?.species));
const activityLabel = computed(() => activityNavLabel(pet.value?.species));

const userInitials = computed(() => {
    const n = (store.user?.name || '?').trim();
    const parts = n.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }
    return n.slice(0, 2).toUpperCase() || '?';
});

function enforceSpeciesRoute() {
    const p = getActivePet();
    const need = router.currentRoute.value.meta?.requiresSpeciesFeature;
    if (p && need && !hasSpeciesFeature(p.species, need)) {
        router.replace({ name: 'home' });
    }
}

watch(() => [store.activePetId, store.pets.length], enforceSpeciesRoute);

async function logout() {
    try { await apiFetch('/auth/logout', { method: 'POST', json: {} }); } catch {}
    setToken(null);
    router.push({ name: 'login' });
}

async function loadNotifications() {
    try { const res = await apiFetch('/notifications'); notifications.value = res.data || []; unreadCount.value = res.unread_count || 0; } catch {}
}
async function loadUnreadCount() {
    try { const res = await apiFetch('/notifications/unread-count'); unreadCount.value = res.count || 0; } catch {}
}
function toggleNotifications() { showNotifications.value = !showNotifications.value; if (showNotifications.value) loadNotifications(); }
async function markAllRead() {
    try { await apiFetch('/notifications/mark-all-read', { method: 'POST', json: {} }); notifications.value = notifications.value.map(n => ({ ...n, read_at: new Date().toISOString() })); unreadCount.value = 0; } catch {}
}
async function readAndNavigate(n) {
    if (!n.read_at) { try { await apiFetch(`/notifications/${n.id}/read`, { method: 'PUT', json: {} }); n.read_at = new Date().toISOString(); unreadCount.value = Math.max(0, unreadCount.value - 1); } catch {} }
    showNotifications.value = false;
    if (n.data.pet_id) setActivePet(n.data.pet_id);
    router.push(n.data.category === 'care_reminder' ? '/care-schedule' : '/');
}
function notifIcon(n) {
    const ct = n.data.care_type;
    if (ct === 'deworming') return '💊'; if (ct === 'flea_tick') return '🦟'; if (ct === 'vet_checkup') return '🏥';
    if (ct === 'dental') return '🦷'; if (ct === 'weight_check') return '⚖️';
    if (ct === 'grooming' || ct === 'nail_trim' || ct === 'ear_cleaning') return '✂️';
    if (n.data.category === 'care_reminder') return '📋'; return '🔔';
}
function timeAgo(dateStr) {
    const diff = Math.floor((new Date() - new Date(dateStr)) / 1000);
    if (diff < 60) return 'Az önce'; if (diff < 3600) return `${Math.floor(diff / 60)} dk önce`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} saat önce`;
    if (diff < 604800) return `${Math.floor(diff / 86400)} gün önce`;
    return new Date(dateStr).toLocaleDateString('tr-TR');
}
function handleClickOutside(e) { if (showNotifications.value && !e.target.closest('.relative')) showNotifications.value = false; }

onMounted(async () => {
    restoreActivePet();
    await Promise.all([loadUser(), loadPets()]);
    enforceSpeciesRoute();
    if (window.innerWidth < 1024) sidebarOpen.value = false;
    await loadUnreadCount();
    pollInterval = setInterval(loadUnreadCount, 60000);
    document.addEventListener('click', handleClickOutside);
});
onUnmounted(() => { if (pollInterval) clearInterval(pollInterval); document.removeEventListener('click', handleClickOutside); });
</script>

<style scoped>
.dropdown-enter-active,
.dropdown-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}
.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}
</style>
