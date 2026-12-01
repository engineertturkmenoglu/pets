import { reactive } from 'vue';
import { apiFetch } from './api';

export const store = reactive({
    user: null,
    pets: [],
    activePetId: null,
    loading: false,
});

export function getActivePet() {
    return store.pets.find((p) => p.id === store.activePetId) || store.pets[0] || null;
}

export async function loadUser() {
    try {
        store.user = await apiFetch('/auth/me');
    } catch {
        store.user = null;
    }
}

export async function loadPets() {
    try {
        const res = await apiFetch('/pets');
        store.pets = res.data || [];
        if (store.pets.length && !store.pets.find((p) => p.id === store.activePetId)) {
            store.activePetId = store.pets[0].id;
        }
    } catch {
        store.pets = [];
    }
}

export function setActivePet(id) {
    store.activePetId = id;
    localStorage.setItem('petai_active_pet', id);
}

export function restoreActivePet() {
    const saved = localStorage.getItem('petai_active_pet');
    if (saved) {
        store.activePetId = parseInt(saved, 10);
    }
}
