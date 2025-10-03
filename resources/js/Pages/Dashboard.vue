<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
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

@keyframes pulse-glow {
    0%, 100% {
        box-shadow: 0 0 20px rgba(255, 45, 32, 0.2);
    }
    50% {
        box-shadow: 0 0 40px rgba(255, 45, 32, 0.4);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-slide-in-up {
    animation: slideInUp 0.8s ease-out;
}

.animate-pulse-glow {
    animation: pulse-glow 3s ease-in-out infinite;
}

.glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.glass-dark {
    background: rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<template>
    <AppLayout title="Panel de Control">
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-2xl text-white leading-tight flex items-center gap-3">
                        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                        </div>
                        Panel de Control
                    </h2>
                    <p class="text-white/60 text-sm mt-1">Bienvenido de vuelta, {{ user.name }}</p>
                </div>
                <div class="text-white/60 text-sm">
                    {{ new Date().toLocaleDateString('es-ES', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    }) }}
                </div>
            </div>
        </template>

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden -z-10">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-[#FF2D20]/10 to-orange-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-green-500/5 to-cyan-500/5 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="py-12 relative z-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                    <!-- Total Proyectos -->
                    <div class="glass rounded-3xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-slide-in-up">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/60 text-sm font-medium">Total Proyectos</p>
                                <p class="text-3xl font-bold text-white mt-1">24</p>
                                <p class="text-green-400 text-xs mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    +12% este mes
                                </p>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center animate-pulse-glow">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Tareas Completadas -->
                    <div class="glass rounded-3xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-slide-in-up" style="animation-delay: 0.1s;">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/60 text-sm font-medium">Tareas Completadas</p>
                                <p class="text-3xl font-bold text-white mt-1">156</p>
                                <p class="text-green-400 text-xs mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    +8% esta semana
                                </p>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Colaboradores Activos -->
                    <div class="glass rounded-3xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-slide-in-up" style="animation-delay: 0.2s;">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/60 text-sm font-medium">Colaboradores</p>
                                <p class="text-3xl font-bold text-white mt-1">8</p>
                                <p class="text-blue-400 text-xs mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                    </svg>
                                    6 online ahora
                                </p>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Eficiencia -->
                    <div class="glass rounded-3xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-slide-in-up" style="animation-delay: 0.3s;">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/60 text-sm font-medium">Eficiencia</p>
                                <p class="text-3xl font-bold text-white mt-1">94%</p>
                                <p class="text-orange-400 text-xs mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd" />
                                    </svg>
                                    Excelente rendimiento
                                </p>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Proyectos Recientes -->
                    <div class="lg:col-span-2">
                        <div class="glass rounded-3xl p-8 shadow-2xl animate-slide-in-up" style="animation-delay: 0.4s;">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                        </svg>
                                    </div>
                                    Proyectos Recientes
                                </h3>
                                <button class="text-[#FF2D20] hover:text-orange-400 text-sm font-medium transition-colors">
                                    Ver todos →
                                </button>
                            </div>

                            <div class="space-y-4">
                                <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                                                <span class="text-white font-bold text-sm">SP</span>
                                            </div>
                                            <div>
                                                <h4 class="text-white font-semibold">Sistema de Proyectos</h4>
                                                <p class="text-white/60 text-sm">Desarrollo de plataforma de gestión</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-500/30">
                                                En progreso
                                            </span>
                                            <p class="text-white/60 text-xs mt-1">85% completado</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 w-full bg-white/20 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-green-400 to-emerald-400 h-2 rounded-full transition-all duration-500 group-hover:from-green-300 group-hover:to-emerald-300" style="width: 85%"></div>
                                    </div>
                                </div>

                                <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center">
                                                <span class="text-white font-bold text-sm">AC</span>
                                            </div>
                                            <div>
                                                <h4 class="text-white font-semibold">App Corporativa</h4>
                                                <p class="text-white/60 text-sm">Aplicación móvil empresarial</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                                Planificación
                                            </span>
                                            <p class="text-white/60 text-xs mt-1">25% completado</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 w-full bg-white/20 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-blue-400 to-cyan-400 h-2 rounded-full transition-all duration-500 group-hover:from-blue-300 group-hover:to-cyan-300" style="width: 25%"></div>
                                    </div>
                                </div>

                                <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 cursor-pointer group">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center">
                                                <span class="text-white font-bold text-sm">WR</span>
                                            </div>
                                            <div>
                                                <h4 class="text-white font-semibold">Web Redesign</h4>
                                                <p class="text-white/60 text-sm">Rediseño completo del sitio web</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                                Completado
                                            </span>
                                            <p class="text-white/60 text-xs mt-1">100% completado</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 w-full bg-white/20 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-emerald-400 to-green-400 h-2 rounded-full" style="width: 100%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-8">
                        <!-- Actividad Reciente -->
                        <div class="glass rounded-3xl p-6 shadow-2xl animate-slide-in-up" style="animation-delay: 0.5s;">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-6 w-6 rounded-lg bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center">
                                    <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                </div>
                                Actividad Reciente
                            </h3>

                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-green-400 mt-2 flex-shrink-0"></div>
                                    <div class="flex-1">
                                        <p class="text-white text-sm">Nueva tarea completada en <span class="font-semibold">Sistema de Proyectos</span></p>
                                        <p class="text-white/60 text-xs">Hace 5 minutos</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-blue-400 mt-2 flex-shrink-0"></div>
                                    <div class="flex-1">
                                        <p class="text-white text-sm">Nuevo colaborador agregado al equipo</p>
                                        <p class="text-white/60 text-xs">Hace 1 hora</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-purple-400 mt-2 flex-shrink-0"></div>
                                    <div class="flex-1">
                                        <p class="text-white text-sm">Reunión programada para mañana</p>
                                        <p class="text-white/60 text-xs">Hace 3 horas</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-orange-400 mt-2 flex-shrink-0"></div>
                                    <div class="flex-1">
                                        <p class="text-white text-sm">Proyecto <span class="font-semibold">Web Redesign</span> marcado como completado</p>
                                        <p class="text-white/60 text-xs">Ayer</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Accesos Rápidos -->
                        <div class="glass rounded-3xl p-6 shadow-2xl animate-slide-in-up" style="animation-delay: 0.6s;">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-6 w-6 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center">
                                    <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                Accesos Rápidos
                            </h3>

                            <div class="grid grid-cols-2 gap-3">
                                <button class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-white text-xs font-medium">Nuevo Proyecto</p>
                                </button>

                                <button class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-white text-xs font-medium">Invitar Usuario</p>
                                </button>

                                <button class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8s0-6-6-6zm4 18H6V4h7v5h5v11z"/>
                                        </svg>
                                    </div>
                                    <p class="text-white text-xs font-medium">Ver Reportes</p>
                                </button>

                                <button class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                    <p class="text-white text-xs font-medium">Configuración</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
