<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<style scoped>
@keyframes gradient-x {
    0%, 100% {
        background-size: 200% 200%;
        background-position: left center;
    }
    50% {
        background-size: 200% 200%;
        background-position: right center;
    }
}

@keyframes tilt {
    0%, 50%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(1deg);
    }
    75% {
        transform: rotate(-1deg);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes glow {
    0%, 100% {
        box-shadow: 0 0 20px rgba(255, 45, 32, 0.3);
    }
    50% {
        box-shadow: 0 0 40px rgba(255, 45, 32, 0.6);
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

.animate-gradient-x {
    animation: gradient-x 4s ease infinite;
}

.animate-tilt {
    animation: tilt 10s infinite linear;
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-glow {
    animation: glow 2s ease-in-out infinite;
}

.animate-slide-in-up {
    animation: slideInUp 0.8s ease-out;
}

.bg-300\% {
    background-size: 300% 300%;
}

.shadow-3xl {
    box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}

.shadow-4xl {
    box-shadow: 0 45px 80px -12px rgba(0, 0, 0, 0.3);
}

.glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.dark .glass {
    background: rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<template>
    <Head title="Welcome" />
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white relative overflow-hidden flex flex-col">
        <!-- Animated Background -->
        <div class="absolute inset-0">
            <!-- Primary gradient mesh -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#FF2D20]/10 via-purple-500/5 to-blue-500/10"></div>

            <!-- Floating orbs -->
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-[#FF2D20]/20 to-orange-500/20 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-green-500/10 to-cyan-500/10 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="relative z-10 flex-1 flex flex-col">
            <div class="relative w-full">
                <header class="flex items-center justify-between py-8 px-6 lg:px-8 max-w-7xl mx-auto">
                    <div class="flex items-center space-x-4">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C5.374 0 0 5.373 0 12s5.374 12 12 12 12-5.373 12-12S18.626 0 12 0zm5.568 13.8h-3.388c.185.837.32 1.859.32 2.4 0 .384-.03.8-.088 1.2h-8.824c-.058-.4-.088-.816-.088-1.2 0-.541.135-1.563.32-2.4H2.432c-.364-.8-.432-1.776-.432-2.4s.068-1.6.432-2.4h3.388c-.185-.837-.32-1.859-.32-2.4 0-.384.03-.8.088-1.2h8.824c.058.4.088.816.088 1.2 0 .541-.135 1.563-.32 2.4h3.388c.364.8.432 1.776.432 2.4s-.068 1.6-.432 2.4z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Sistema Proyectos</h1>
                        </div>
                    </div>

                    <nav class="flex items-center space-x-6">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="text-white/80 hover:text-white transition-colors duration-200 font-medium"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="text-white/80 hover:text-white transition-colors duration-200 font-medium"
                            >
                                Iniciar Sesión
                            </Link>

                            <a
                                href="#contacto"
                                class="glass px-6 py-2 rounded-full text-white font-semibold hover:bg-white/20 transition-all duration-200"
                            >
                                Contacto
                            </a>
                        </template>
                    </nav>
                </header>

                <main class="px-6 lg:px-8 max-w-7xl mx-auto">
                    <!-- Hero Section -->
                    <div class="text-center py-20 lg:py-32 animate-slide-in-up">
                        <div class="inline-flex items-center rounded-full px-6 py-3 text-sm font-medium glass mb-12 animate-glow">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 bg-[#FF2D20] rounded-full animate-pulse"></div>
                                <span class="font-bold text-[#FF2D20]">🚀</span>
                                <span class="text-white font-semibold">Powered by Laravel 12</span>
                                <div class="w-3 h-3 bg-orange-500 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
                            </div>
                        </div>

                        <div class="relative mb-12">
                            <h1 class="text-5xl lg:text-8xl font-black tracking-tight text-white leading-none mb-6">
                                <span class="block mb-4">Sistema de</span>
                                <span class="bg-gradient-to-r from-[#FF2D20] via-orange-500 to-red-500 bg-clip-text text-transparent animate-gradient-x">
                                    Gestión de Proyectos
                                </span>
                            </h1>

                            <!-- Floating decorative elements -->
                            <div class="absolute -top-12 -left-12 w-24 h-24 border-4 border-[#FF2D20]/30 rounded-3xl rotate-12 animate-float hidden lg:block"></div>
                            <div class="absolute -top-8 -right-16 w-20 h-20 bg-gradient-to-r from-blue-500/30 to-purple-500/30 rounded-full animate-float hidden lg:block" style="animation-delay: 1s;"></div>
                            <div class="absolute -bottom-12 left-1/4 w-16 h-16 border-4 border-green-500/30 rounded-full rotate-45 animate-float hidden lg:block" style="animation-delay: 2s;"></div>
                        </div>

                        <p class="text-xl lg:text-2xl leading-relaxed text-white/80 max-w-4xl mx-auto mb-12 font-light">
                            Plataforma de <span class="font-bold text-[#FF2D20]">nueva generación</span> para la administración integral de proyectos empresariales.<br>
                            <span class="text-white/60">Construida con las últimas tecnologías y mejores prácticas de desarrollo.</span>
                        </p>

                        <!-- Action buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-20">
                            <div class="group relative">
                                <div class="absolute -inset-1 bg-gradient-to-r from-[#FF2D20] to-orange-500 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
                                <button class="relative px-12 py-5 bg-gradient-to-r from-[#FF2D20] to-orange-500 rounded-2xl text-white font-bold text-lg shadow-4xl hover:shadow-4xl transition-all duration-300 hover:scale-105">
                                    🚀 Comenzar Ahora
                                </button>
                            </div>
                            <button class="group px-12 py-5 glass rounded-2xl text-white font-bold text-lg hover:bg-white/10 transition-all duration-300 hover:scale-105 flex items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h1m4 0h1m-6 4h1m4 0h1M3 16l3.586-3.586a2 2 0 012.828 0L12 15l3.586-3.586a2 2 0 012.828 0L21 14V3a1 1 0 00-1-1H4a1 1 0 00-1 1v18a1 1 0 001 1h9"></path>
                                </svg>
                                Ver Demo Interactiva
                            </button>
                        </div>

                    </div>

                    <!-- Stats Section -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-20 relative z-10">
                        <div class="group relative overflow-hidden rounded-3xl glass p-8 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-float">
                            <div class="absolute inset-0 bg-gradient-to-r from-green-500/10 to-emerald-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-1 bg-gradient-to-r from-green-500/30 to-emerald-500/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative rounded-2xl bg-gradient-to-r from-green-500/20 to-emerald-500/20 p-4">
                                            <svg class="h-8 w-8 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-white/70 mb-1">Performance</p>
                                        <p class="text-3xl font-bold text-white">Ultra Rápido</p>
                                        <p class="text-xs text-green-400 font-medium mt-1">+99.9% Uptime</p>
                                    </div>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-green-400 to-emerald-400 h-2 rounded-full animate-pulse" style="width: 98%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="group relative overflow-hidden rounded-3xl glass p-8 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-float" style="animation-delay: 0.5s;">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative rounded-2xl bg-gradient-to-r from-blue-500/20 to-cyan-500/20 p-4">
                                            <svg class="h-8 w-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-white/70 mb-1">Seguridad</p>
                                        <p class="text-3xl font-bold text-white">Enterprise</p>
                                        <p class="text-xs text-blue-400 font-medium mt-1">ISO 27001</p>
                                    </div>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-400 to-cyan-400 h-2 rounded-full" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="group relative overflow-hidden rounded-3xl glass p-8 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 animate-float" style="animation-delay: 1s;">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="relative">
                                        <div class="absolute -inset-1 bg-gradient-to-r from-purple-500/30 to-pink-500/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative rounded-2xl bg-gradient-to-r from-purple-500/20 to-pink-500/20 p-4">
                                            <svg class="h-8 w-8 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-white/70 mb-1">Escalabilidad</p>
                                        <p class="text-3xl font-bold text-white">∞</p>
                                        <p class="text-xs text-purple-400 font-medium mt-1">Auto-scaling</p>
                                    </div>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-purple-400 to-pink-400 h-2 rounded-full animate-pulse" style="width: 95%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid gap-8 lg:grid-cols-3 relative z-10">
                        <!-- Tecnologías Modernas -->
                        <div class="group relative overflow-hidden rounded-[2rem] glass p-8 shadow-2xl hover:shadow-3xl transition-all duration-700 hover:scale-[1.02] animate-slide-in-up">
                            <!-- Decorative elements -->
                            <div class="absolute top-0 right-0 -mt-6 -mr-6 h-32 w-32 rounded-full bg-gradient-to-br from-[#FF2D20]/20 to-orange-500/20 blur-3xl group-hover:blur-2xl transition-all duration-700"></div>
                            <div class="absolute bottom-0 left-0 -mb-6 -ml-6 h-24 w-24 rounded-full bg-gradient-to-br from-blue-500/15 to-purple-500/15 blur-2xl"></div>

                            <div class="relative z-10">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="relative">
                                        <div class="absolute -inset-2 bg-gradient-to-br from-[#FF2D20]/40 to-orange-500/40 rounded-3xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        <div class="relative flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-[#FF2D20] via-orange-500 to-red-500 shadow-xl">
                                            <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 0C5.374 0 0 5.373 0 12s5.374 12 12 12 12-5.373 12-12S18.626 0 12 0zm5.568 13.8h-3.388c.185.837.32 1.859.32 2.4 0 .384-.03.8-.088 1.2h-8.824c-.058-.4-.088-.816-.088-1.2 0-.541.135-1.563.32-2.4H2.432c-.364-.8-.432-1.776-.432-2.4s.068-1.6.432-2.4h3.388c-.185-.837-.32-1.859-.32-2.4 0-.384.03-.8.088-1.2h8.824c.058.4.088.816.088 1.2 0 .541-.135 1.563-.32 2.4h3.388c.364.8.432 1.776.432 2.4s-.068 1.6-.432 2.4z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-2xl font-bold text-white mb-1">Stack Tecnológico</h3>
                                        <p class="text-white/70 text-sm">Tecnologías de vanguardia</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="group/item flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                                        <div class="relative h-10 w-10 rounded-xl bg-gradient-to-br from-red-500/20 to-orange-500/20 flex items-center justify-center border border-red-400/30">
                                            <span class="text-[#FF2D20] font-bold text-sm">L12</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-white text-sm mb-1">Laravel 12</p>
                                            <p class="text-xs text-white/60">Framework PHP de última generación</p>
                                        </div>
                                        <div class="w-2 h-2 rounded-full bg-[#FF2D20] animate-pulse"></div>
                                    </div>

                                    <div class="group/item flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                                        <div class="relative h-10 w-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center border border-green-400/30">
                                            <span class="text-green-400 font-bold text-sm">V3</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-white text-sm mb-1">Vue.js 3 + Composition API</p>
                                            <p class="text-xs text-white/60">Frontend reactivo y moderno</p>
                                        </div>
                                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse delay-150"></div>
                                    </div>

                                    <div class="group/item flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                                        <div class="relative h-10 w-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-violet-500/20 flex items-center justify-center border border-purple-400/30">
                                            <span class="text-purple-400 font-bold text-sm">JS</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-white text-sm mb-1">Laravel Jetstream</p>
                                            <p class="text-xs text-white/60">Autenticación y gestión de equipos</p>
                                        </div>
                                        <div class="w-2 h-2 rounded-full bg-purple-400 animate-pulse delay-300"></div>
                                    </div>

                                    <div class="group/item flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                                        <div class="relative h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center border border-blue-400/30">
                                            <span class="text-blue-400 font-bold text-sm">TW</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-white text-sm mb-1">Tailwind CSS</p>
                                            <p class="text-xs text-white/60">Diseño utility-first responsive</p>
                                        </div>
                                        <div class="w-2 h-2 rounded-full bg-blue-400 animate-pulse delay-500"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Características del Sistema -->
                        <div class="space-y-6">
                            <!-- Características Principales -->
                            <div class="relative overflow-hidden rounded-3xl glass p-6 shadow-2xl animate-slide-in-up" style="animation-delay: 0.2s;">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-white">Funcionalidades</h3>
                                        <p class="text-white/70 text-sm">Herramientas profesionales</p>
                                    </div>
                                </div>

                                <div class="grid gap-3">
                                    <div class="flex items-center gap-3 text-white/80">
                                        <div class="h-2 w-2 rounded-full bg-green-400"></div>
                                        <span class="text-sm">Gestión avanzada de proyectos y tareas</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/80">
                                        <div class="h-2 w-2 rounded-full bg-blue-400"></div>
                                        <span class="text-sm">Colaboración en tiempo real con equipos</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/80">
                                        <div class="h-2 w-2 rounded-full bg-purple-400"></div>
                                        <span class="text-sm">Dashboard analítico con métricas avanzadas</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/80">
                                        <div class="h-2 w-2 rounded-full bg-orange-400"></div>
                                        <span class="text-sm">API RESTful para integraciones</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-white/80">
                                        <div class="h-2 w-2 rounded-full bg-pink-400"></div>
                                        <span class="text-sm">Sistema de notificaciones inteligente</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Call to Action -->
                            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#FF2D20] to-orange-500 p-6 text-white shadow-2xl animate-slide-in-up" style="animation-delay: 0.4s;">
                                <div class="absolute top-0 right-0 -mt-8 -mr-8 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>
                                <div class="relative">
                                    <h4 class="text-xl font-bold mb-3">¿Listo para comenzar?</h4>
                                    <p class="text-white/90 mb-4 text-sm leading-relaxed">
                                        Únete a la nueva era de gestión de proyectos. Sistema modular, escalable y diseñado para adaptarse a tus necesidades.
                                    </p>

                                    <div class="grid grid-cols-3 gap-3 text-center">
                                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20">
                                            <div class="text-2xl mb-1">🚀</div>
                                            <p class="font-semibold text-xs">Regístrate</p>
                                        </div>
                                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20">
                                            <div class="text-2xl mb-1">⚙️</div>
                                            <p class="font-semibold text-xs">Configura</p>
                                        </div>
                                        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20">
                                            <div class="text-2xl mb-1">✨</div>
                                            <p class="font-semibold text-xs">¡Gestiona!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documentación y Soporte -->
                        <div class="space-y-6">
                            <div class="relative overflow-hidden rounded-3xl glass p-6 shadow-2xl backdrop-blur-sm transition-all duration-300 hover:scale-105 animate-slide-in-up" style="animation-delay: 0.6s;">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-white">Documentación</h3>
                                        <p class="text-white/70 text-sm">Guías completas y ejemplos</p>
                                    </div>
                                </div>
                                <p class="text-white/80 text-sm leading-relaxed">
                                    Accede a documentación técnica detallada, tutoriales paso a paso y ejemplos de implementación para aprovechar al máximo todas las funcionalidades del sistema.
                                </p>
                            </div>

                            <div class="relative overflow-hidden rounded-3xl glass p-6 shadow-2xl backdrop-blur-sm transition-all duration-300 hover:scale-105 animate-slide-in-up" style="animation-delay: 0.8s;">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 110 19.5 9.75 9.75 0 010-19.5zm0 0v19.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">Soporte 24/7</h3>
                                    <p class="text-white/70 text-sm">Asistencia especializada</p>
                                </div>
                            </div>
                            <p class="text-white/80 text-sm leading-relaxed">
                                Nuestro equipo de expertos está disponible para brindarte asistencia técnica, resolver dudas y ayudarte a implementar soluciones personalizadas para tu organización.
                            </p>
                        </div>
                        </div>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70 max-w-7xl mx-auto">
                    Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
                </footer>
            </div>
        </div>
    </div>
</template>
