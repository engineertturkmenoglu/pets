import { createRouter, createWebHistory } from 'vue-router';
import { getToken } from './api';
import { getActivePet } from './store';
import { hasSpeciesFeature } from './speciesFeatures';

const LoginView = () => import('./views/LoginView.vue');
const RegisterView = () => import('./views/RegisterView.vue');
const AppLayout = () => import('./layouts/AppLayout.vue');
const DashboardView = () => import('./views/DashboardView.vue');
const PetsView = () => import('./views/PetsView.vue');
const PetDetailView = () => import('./views/PetDetailView.vue');
const FeedingView = () => import('./views/FeedingView.vue');
const WeightView = () => import('./views/WeightView.vue');
const ActivityView = () => import('./views/ActivityView.vue');
const VaccinationsView = () => import('./views/VaccinationsView.vue');
const HealthView = () => import('./views/HealthView.vue');
const CareScheduleView = () => import('./views/CareScheduleView.vue');
const RemindersView = () => import('./views/RemindersView.vue');
const NotificationsView = () => import('./views/NotificationsView.vue');
const AiChatView = () => import('./views/AiChatView.vue');
const ProfileView = () => import('./views/ProfileView.vue');

const router = createRouter({
    history: createWebHistory('/app/'),
    routes: [
        { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
        { path: '/register', name: 'register', component: RegisterView, meta: { guestOnly: true } },
        {
            path: '/',
            component: AppLayout,
            meta: { requiresAuth: true },
            children: [
                { path: '', name: 'home', component: DashboardView },
                { path: 'pets', name: 'pets', component: PetsView },
                { path: 'pets/:id', name: 'pet-detail', component: PetDetailView, props: true },
                { path: 'feeding', name: 'feeding', component: FeedingView },
                { path: 'weight', name: 'weight', component: WeightView, meta: { requiresSpeciesFeature: 'weight' } },
                { path: 'activity', name: 'activity', component: ActivityView, meta: { requiresSpeciesFeature: 'activity' } },
                { path: 'vaccinations', name: 'vaccinations', component: VaccinationsView, meta: { requiresSpeciesFeature: 'vaccinations' } },
                { path: 'health', name: 'health', component: HealthView },
                { path: 'care-schedule', name: 'care-schedule', component: CareScheduleView },
                { path: 'reminders', name: 'reminders', component: RemindersView },
                { path: 'notifications', name: 'notifications', component: NotificationsView },
                { path: 'ai-chat', name: 'ai-chat', component: AiChatView },
                { path: 'profile', name: 'profile', component: ProfileView },
            ],
        },
    ],
});

router.beforeEach((to) => {
    const token = getToken();
    if (to.meta.guestOnly && token) return { name: 'home' };
    if (to.meta.requiresAuth && !token) return { name: 'login', query: { redirect: to.fullPath } };
    if (to.meta.requiresAuth && token && to.meta.requiresSpeciesFeature) {
        const pet = getActivePet();
        if (pet && !hasSpeciesFeature(pet.species, to.meta.requiresSpeciesFeature)) {
            return { name: 'home' };
        }
    }
    return true;
});

export default router;
