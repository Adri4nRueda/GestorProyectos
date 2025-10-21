<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';
import axios from 'axios';

const page = usePage();
const user = computed(() => page.props.auth.user);

// Estados reactivos para estadísticas
const stats = ref({
    total_projects: 0,
    active_projects: 0,
    total_tasks: 0,
    completed_tasks: 0,
    pending_tasks: 0
});

const isLoading = ref(true);

// Cargar estadísticas desde la API
const loadStats = async () => {
    try {
        const response = await axios.get('/api/dashboard/stats');
        stats.value = response.data || stats.value;
    } catch (error) {
        console.error('Error cargando estadísticas:', error);
    } finally {
        isLoading.value = false;
    }
};

// Calcular porcentajes
const completionRate = computed(() => {
    if (stats.value.total_tasks === 0) return 0;
    return Math.round((stats.value.completed_tasks / stats.value.total_tasks) * 100);
});

const activeProjectRate = computed(() => {
    if (stats.value.total_projects === 0) return 0;
    return Math.round((stats.value.active_projects / stats.value.total_projects) * 100);
});

// Cargar datos al montar el componente
onMounted(() => {
    loadStats();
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
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center shadow-lg">
                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-2xl text-white leading-tight">
                            Panel de Control
                        </h2>
                        <p class="text-white/60 text-sm mt-1">Bienvenido de vuelta, {{ user.name }}</p>
                    </div>
                </div>

                <div class="text-right">
                    <div class="text-white/80 text-sm font-medium">
                        {{ new Date().toLocaleDateString('es-ES', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        }) }}
                    </div>
                    <div class="text-white/40 text-xs mt-1">
                        Zona horaria: Colombia (UTC-5)
                    </div>
                </div>
            </div>
        </template>

        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden -z-10">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-[#FF2D20]/10 to-orange-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-green-500/5 to-cyan-500/5 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="py-8 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
                    <!-- Total Proyectos -->
                    <!-- Total Proyectos -->
                    <Link href="/projects" class="block group">
                        <div class="glass rounded-2xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1 animate-slide-in-up cursor-pointer border border-white/10 hover:border-white/20">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-white/70 text-sm font-medium mb-1">Total Proyectos</p>
                                    <p class="text-3xl font-bold text-white mb-2">
                                        {{ isLoading ? '...' : stats.total_projects }}
                                    </p>
                                    <p class="text-blue-400 text-xs flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ activeProjectRate }}% activos
                                    </p>
                                </div>
                                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>                    <!-- Tareas Completadas -->
                    <Link href="/tasks?filter=completed" class="block group">
                        <div class="glass rounded-2xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1 animate-slide-in-up cursor-pointer border border-white/10 hover:border-white/20" style="animation-delay: 0.1s;">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-white/70 text-sm font-medium mb-1">Tareas Completadas</p>
                                    <p class="text-3xl font-bold text-white mb-2">
                                        {{ isLoading ? '...' : stats.completed_tasks }}
                                    </p>
                                    <p class="text-green-400 text-xs flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ completionRate }}% completadas
                                    </p>
                                </div>
                                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>

                    <!-- Tareas Pendientes -->
                    <Link href="/tasks?assigned_to=me" class="block group">
                        <div class="glass rounded-2xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1 animate-slide-in-up cursor-pointer border border-white/10 hover:border-white/20" style="animation-delay: 0.2s;">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-white/70 text-sm font-medium mb-1">Tareas Pendientes</p>
                                    <p class="text-3xl font-bold text-white mb-2">
                                        {{ isLoading ? '...' : stats.pending_tasks }}
                                    </p>
                                    <p class="text-orange-400 text-xs flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                        Asignadas a ti
                                    </p>
                                </div>
                                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>

                    <!-- Proyectos Activos -->
                    <Link href="/projects?status=active" class="block group">
                        <div class="glass rounded-2xl p-6 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1 animate-slide-in-up cursor-pointer border border-white/10 hover:border-white/20" style="animation-delay: 0.3s;">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-white/70 text-sm font-medium mb-1">Proyectos Activos</p>
                                    <p class="text-3xl font-bold text-white mb-2">
                                        {{ isLoading ? '...' : stats.active_projects }}
                                    </p>
                                    <p class="text-green-400 text-xs flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd" />
                                        </svg>
                                        En desarrollo
                                    </p>
                                </div>
                                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                    <!-- Proyectos Recientes -->
                    <div class="lg:col-span-2">
                        <div class="glass rounded-2xl p-6 lg:p-8 shadow-2xl animate-slide-in-up border border-white/10" style="animation-delay: 0.4s;">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl lg:text-2xl font-bold text-white flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    Proyectos Recientes
                                </h3>
                                <Link href="/projects" class="text-[#FF2D20] hover:text-orange-400 text-sm font-medium transition-colors flex items-center gap-1">
                                    Ver todos
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </Link>
                            </div>                            <div class="space-y-4">
                                <div class="space-y-4" v-if="!isLoading">
                                    <div class="text-center py-8" v-if="stats.total_projects === 0">
                                        <div class="h-16 w-16 rounded-full bg-white/10 flex items-center justify-center mx-auto mb-4">
                                            <svg class="h-8 w-8 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                            </svg>
                                        </div>
                                        <h4 class="text-white/60 text-lg font-medium mb-2">No tienes proyectos aún</h4>
                                        <p class="text-white/40 text-sm mb-4">¡Crea tu primer proyecto para empezar!</p>
                                        <Link href="/projects/create" class="inline-flex items-center gap-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-green-400 hover:to-emerald-500 transition-all">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                            </svg>
                                            Crear Proyecto
                                        </Link>
                                    </div>

                                    <div v-else>
                                        <div class="text-center py-4">
                                            <p class="text-white/60 text-sm">Tienes {{ stats.total_projects }} proyectos</p>
                                            <Link href="/projects" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                                Ver todos los proyectos →
                                            </Link>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center py-8" v-else>
                                    <div class="animate-spin h-8 w-8 border-4 border-white/20 border-t-white/80 rounded-full mx-auto mb-4"></div>
                                    <p class="text-white/60 text-sm">Cargando proyectos...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-8">
                        <!-- Actividad Reciente -->
                        <div class="glass rounded-2xl p-6 shadow-2xl animate-slide-in-up border border-white/10" style="animation-delay: 0.5s;">
                            <h3 class="text-lg lg:text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-7 w-7 rounded-lg bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center shadow-lg">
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
                        <div class="glass rounded-2xl p-6 shadow-2xl animate-slide-in-up border border-white/10" style="animation-delay: 0.6s;">
                            <h3 class="text-lg lg:text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-7 w-7 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center shadow-lg">
                                    <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                Accesos Rápidos
                            </h3>

                            <div class="grid grid-cols-2 gap-3">
                                <Link href="/projects/create" class="block">
                                    <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center cursor-pointer border border-white/5 hover:border-white/20">
                                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform shadow-lg">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </div>
                                        <p class="text-white text-xs font-medium">Nuevo Proyecto</p>
                                    </div>
                                </Link>                                <Link href="/projects" class="block">
                                    <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center cursor-pointer">
                                        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                            </svg>
                                        </div>
                                        <p class="text-white text-xs font-medium">Ver Proyectos</p>
                                    </div>
                                </Link>

                                <Link href="/tasks" class="block">
                                    <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center cursor-pointer">
                                        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                            </svg>
                                        </div>
                                        <p class="text-white text-xs font-medium">Mis Tareas</p>
                                    </div>
                                </Link>

                                <Link href="/profile/show" class="block">
                                    <div class="glass-dark rounded-2xl p-4 hover:bg-white/10 transition-all duration-300 group text-center cursor-pointer">
                                        <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                            </svg>
                                        </div>
                                        <p class="text-white text-xs font-medium">Mi Perfil</p>
                                    </div>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
