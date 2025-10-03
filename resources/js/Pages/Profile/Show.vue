<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import LogoutOtherBrowserSessionsForm from '@/Pages/Profile/Partials/LogoutOtherBrowserSessionsForm.vue';
import SectionBorder from '@/Components/SectionBorder.vue';
import TwoFactorAuthenticationForm from '@/Pages/Profile/Partials/TwoFactorAuthenticationForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';

defineProps({
    confirmsTwoFactorAuthentication: Boolean,
    sessions: Array,
});
</script>

<style scoped>
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-slide-in-up {
    animation: slideInUp 0.8s ease-out;
}

.glass-profile {
    background: linear-gradient(135deg,
        rgba(15, 23, 42, 0.7) 0%,
        rgba(30, 41, 59, 0.8) 30%,
        rgba(88, 28, 135, 0.7) 70%,
        rgba(15, 23, 42, 0.7) 100%
    );
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow:
        0 25px 50px -12px rgba(0, 0, 0, 0.4),
        0 0 0 1px rgba(255, 255, 255, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.glass-profile::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: inherit;
    padding: 1px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent, rgba(255, 255, 255, 0.05));
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask-composite: exclude;
    pointer-events: none;
}
</style>

<template>
    <AppLayout title="Perfil">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-2xl text-white leading-tight flex items-center gap-3">
                        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-slate-600 via-purple-700 to-slate-800 flex items-center justify-center shadow-lg border border-white/20">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        Gestionar Perfil
                    </h2>
                    <p class="text-white/60 text-sm mt-1">Administra tu información personal y configuraciones de seguridad</p>
                </div>
                <div class="text-white/60 text-sm">
                    {{ $page.props.auth.user.name }}
                </div>
            </div>
        </template>

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden -z-10">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-slate-600/10 to-purple-600/10 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-r from-purple-500/10 to-slate-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-slate-700/5 to-purple-700/5 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="py-12 relative z-10">
            <div class="max-w-4xl mx-auto w-full px-6 lg:px-8">
                <!-- Profile Header Card -->
                <div class="text-center mb-8 animate-slide-in-up">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-slate-600 via-purple-700 to-slate-800 shadow-lg border border-white/20 mb-3">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-white mb-1">{{ $page.props.auth.user.name }}</h1>
                    <p class="text-white/70 text-sm">{{ $page.props.auth.user.email }}</p>
                    <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30">
                        <div class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></div>
                        <span class="text-green-300 text-xs font-medium">Activa</span>
                    </div>
                </div>

                <!-- Settings Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 max-w-3xl mx-auto">
                    <div v-if="$page.props.jetstream.canUpdateProfileInformation" class="glass-profile rounded-xl overflow-hidden shadow-lg animate-slide-in-up">
                        <UpdateProfileInformationForm :user="$page.props.auth.user" />
                    </div>

                    <div v-if="$page.props.jetstream.canUpdatePassword" class="glass-profile rounded-xl overflow-hidden shadow-lg animate-slide-in-up" style="animation-delay: 0.1s;">
                        <UpdatePasswordForm />
                    </div>
                </div>

                <!-- Security and Advanced Settings -->
                <div class="space-y-4 max-w-2xl mx-auto">
                    <div v-if="$page.props.jetstream.canManageTwoFactorAuthentication" class="glass-profile rounded-xl overflow-hidden shadow-lg animate-slide-in-up" style="animation-delay: 0.2s;">
                        <TwoFactorAuthenticationForm
                            :requires-confirmation="confirmsTwoFactorAuthentication"
                        />
                    </div>

                    <div class="glass-profile rounded-xl overflow-hidden shadow-lg animate-slide-in-up" style="animation-delay: 0.3s;">
                        <LogoutOtherBrowserSessionsForm :sessions="sessions" />
                    </div>

                    <div v-if="$page.props.jetstream.hasAccountDeletionFeatures" class="glass-profile rounded-xl overflow-hidden shadow-lg animate-slide-in-up" style="animation-delay: 0.4s;">
                        <DeleteUserForm />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
