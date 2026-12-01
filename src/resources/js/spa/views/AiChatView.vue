<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <!-- Header -->
        <div class="flex-shrink-0 border-b border-teal-100/50 bg-gradient-to-r from-teal-50/70 via-cyan-50/40 to-slate-50/60 px-4 py-4 backdrop-blur-sm sm:px-6 sm:py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-50 to-indigo-100 text-2xl shadow-sm ring-1 ring-violet-100/80 sm:h-12 sm:w-12">🤖</div>
                    <div class="min-w-0">
                        <h1 class="text-lg font-bold tracking-tight text-slate-900 sm:text-xl md:text-2xl">PetAI Asistan</h1>
                        <p class="mt-0.5 text-sm text-slate-500">
                            <template v-if="pet">{{ pet.name }} hakkında her şeyi sor</template>
                            <template v-else>Evcil hayvan seçin</template>
                        </p>
                    </div>
                </div>
                <button
                    v-if="messages.length > 0"
                    type="button"
                    class="flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-teal-200/50 bg-gradient-to-br from-white/90 to-teal-50/35 px-3 py-2.5 text-xs font-medium text-slate-600 shadow-sm transition hover:border-teal-300 hover:bg-teal-50/60 sm:w-auto sm:justify-start sm:py-2"
                    @click="clearChat"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span class="sm:hidden">Temizle</span>
                    <span class="hidden sm:inline">Sohbeti temizle</span>
                </button>
            </div>
        </div>

        <!-- Chat body -->
        <div ref="chatBody" class="flex-1 overflow-y-auto px-4 py-6" @scroll="handleScroll">
            <!-- No pet -->
            <div v-if="!pet" class="flex h-full items-center justify-center">
                <div class="text-center">
                    <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">🐾</div>
                    <p class="text-slate-500">Önce bir evcil hayvan ekleyin veya seçin.</p>
                </div>
            </div>

            <!-- Empty state with suggestions -->
            <div v-else-if="messages.length === 0 && !loading" class="flex h-full flex-col items-center justify-center">
                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-violet-50 to-indigo-50 text-4xl shadow-sm">🤖</div>
                <h2 class="mb-2 text-xl font-bold text-slate-800">{{ pet.name }} hakkında sor!</h2>
                <p class="mb-8 max-w-md text-center text-sm text-slate-500">
                    Tüm kilo kayıtları, beslenme, aşı, sağlık geçmişi ve bakım takvimi verileri analiz edilerek kişiselleştirilmiş öneriler sunulur.
                </p>

                <div class="grid w-full max-w-2xl gap-3 sm:grid-cols-2">
                    <button
                        v-for="(s, i) in suggestions"
                        :key="i"
                        type="button"
                        class="group rounded-xl border border-violet-200/40 bg-gradient-to-br from-violet-50/60 to-indigo-50/30 p-4 text-left transition hover:border-violet-300 hover:from-violet-100/50 hover:to-indigo-50/50 hover:shadow-sm"
                        @click="sendMessage(s)"
                    >
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg bg-slate-100 text-sm group-hover:bg-violet-100">{{ suggestionIcons[i] || '💡' }}</span>
                            <span class="text-sm text-slate-700 group-hover:text-violet-700">{{ s }}</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Messages -->
            <div v-else class="mx-auto max-w-3xl space-y-5">
                <div v-for="(msg, i) in messages" :key="i" class="flex" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                    <!-- Assistant -->
                    <div v-if="msg.role === 'assistant'" class="flex max-w-[85%] gap-3">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-violet-100 to-indigo-100 text-sm">🤖</div>
                        <div class="rounded-2xl rounded-tl-md border app-card-tint px-4 py-3 shadow-sm">
                            <div class="prose prose-sm max-w-none break-words text-slate-700" v-html="renderMarkdown(msg.content)"></div>
                        </div>
                    </div>
                    <!-- User -->
                    <div v-else class="max-w-[75%]">
                        <div class="rounded-2xl rounded-tr-md bg-gradient-to-br from-violet-500 to-indigo-600 px-4 py-3 text-sm text-white shadow-sm">
                            {{ msg.content }}
                        </div>
                    </div>
                </div>

                <!-- Typing indicator -->
                <div v-if="loading" class="flex justify-start">
                    <div class="flex max-w-[85%] gap-3">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-violet-100 to-indigo-100 text-sm">🤖</div>
                        <div class="rounded-2xl rounded-tl-md border app-card-tint px-4 py-3 shadow-sm">
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <span class="inline-block h-2 w-2 animate-bounce rounded-full bg-violet-400" style="animation-delay: 0ms"></span>
                                <span class="inline-block h-2 w-2 animate-bounce rounded-full bg-violet-400" style="animation-delay: 150ms"></span>
                                <span class="inline-block h-2 w-2 animate-bounce rounded-full bg-violet-400" style="animation-delay: 300ms"></span>
                                <span class="ml-2 text-xs">Analiz ediliyor…</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input -->
        <div
            v-if="pet"
            class="flex-shrink-0 border-t border-teal-100/50 bg-gradient-to-t from-teal-50/50 to-cyan-50/30 px-4 pb-[max(1rem,env(safe-area-inset-bottom))] pt-4"
        >
            <form class="mx-auto flex max-w-3xl items-end gap-2 sm:gap-3" @submit.prevent="sendMessage(inputText)">
                <div class="relative min-w-0 flex-1">
                    <input
                        ref="chatInput"
                        v-model="inputText"
                        type="text"
                        class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 py-3 pl-4 pr-12 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-violet-300 focus:bg-teal-50/80 focus:ring-2 focus:ring-violet-100 transition"
                        :placeholder="loading ? 'Yanıt bekleniyor…' : `${pet.name} hakkında bir şey sor…`"
                        :disabled="loading"
                        maxlength="2000"
                    />
                    <span v-if="inputText.length > 100" class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-slate-300">
                        {{ inputText.length }}/2000
                    </span>
                </div>
                <button
                    type="submit"
                    :disabled="loading || !inputText.trim()"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-r from-violet-500 to-indigo-600 text-white shadow-sm transition hover:from-violet-600 hover:to-indigo-700 disabled:cursor-not-allowed disabled:opacity-40 sm:h-[46px] sm:w-[46px]"
                    aria-label="Gönder"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </form>
            <p class="mx-auto mt-2 max-w-3xl text-center text-[10px] text-slate-400">
                PetAI Asistan veteriner değildir. Ciddi sağlık sorunlarında mutlaka veterinerinize danışın.
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, nextTick } from 'vue';
import { apiFetch } from '../api';
import { store, getActivePet } from '../store';

const pet = computed(() => getActivePet());
const messages = ref([]);
const inputText = ref('');
const loading = ref(false);
const suggestions = ref([]);
const chatBody = ref(null);
const chatInput = ref(null);

const suggestionIcons = ['🍖', '⚖️', '💉', '🌤️', '🏥', '🐾'];

function renderMarkdown(text) {
    if (!text) return '';
    let html = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

    html = html.replace(/^### (.+)$/gm, '<h3 class="font-bold text-slate-800 mt-3 mb-1 text-sm">$1</h3>');
    html = html.replace(/^## (.+)$/gm, '<h2 class="font-bold text-slate-800 mt-4 mb-1">$1</h2>');
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong class="font-semibold text-slate-800">$1</strong>');
    html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
    html = html.replace(/^- (.+)$/gm, '<li class="ml-4 list-disc text-slate-600">$1</li>');
    html = html.replace(/^• (.+)$/gm, '<li class="ml-4 list-disc text-slate-600">$1</li>');
    html = html.replace(/^\d+\. (.+)$/gm, '<li class="ml-4 list-decimal text-slate-600">$1</li>');
    html = html.replace(/`(.+?)`/g, '<code class="rounded bg-violet-50 px-1.5 py-0.5 text-xs text-violet-700">$1</code>');
    html = html.replace(/\n{2,}/g, '</p><p class="mt-2">');
    html = html.replace(/\n/g, '<br/>');

    return `<p>${html}</p>`;
}

async function loadSuggestions() {
    if (!pet.value) return;
    try {
        const res = await apiFetch(`/pets/${pet.value.id}/ai-suggestions`);
        suggestions.value = res.suggestions || [];
    } catch {
        suggestions.value = [
            `${pet.value.name} için ideal beslenme planı ne olmalı?`,
            `${pet.value.name}'in sağlık durumu nasıl?`,
            'Bakım takvimimde eksik olan şeyler neler?',
            'Kilo değerlendirmesi yap.',
        ];
    }
}

async function sendMessage(text) {
    if (!text?.trim() || loading.value || !pet.value) return;
    const userMsg = text.trim();
    inputText.value = '';

    messages.value.push({ role: 'user', content: userMsg });
    loading.value = true;
    scrollToBottom();

    const history = messages.value
        .slice(0, -1)
        .slice(-20)
        .map(m => ({ role: m.role, content: m.content }));

    try {
        const res = await apiFetch(`/pets/${pet.value.id}/ai-chat`, {
            method: 'POST',
            json: { message: userMsg, history },
        });
        messages.value.push({ role: 'assistant', content: res.reply });
    } catch (e) {
        messages.value.push({
            role: 'assistant',
            content: `Bir hata oluştu: ${e.message || 'Bilinmeyen hata'}. Lütfen tekrar deneyin.`,
        });
    } finally {
        loading.value = false;
        scrollToBottom();
        nextTick(() => chatInput.value?.focus());
    }
}

function clearChat() {
    messages.value = [];
    inputText.value = '';
}

function scrollToBottom() {
    nextTick(() => {
        if (chatBody.value) {
            chatBody.value.scrollTop = chatBody.value.scrollHeight;
        }
    });
}

function handleScroll() { /* reserved for future scroll-to-bottom button */ }

onMounted(loadSuggestions);
watch(() => store.activePetId, () => {
    messages.value = [];
    inputText.value = '';
    loadSuggestions();
});
watch(pet, (v) => { if (v) loadSuggestions(); });
</script>
