<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

// Props recibidas del controlador
const props = defineProps({
    tasks: Array,
    projects: Array,
    users: Array,
    filters: Object
});

// Estados reactivos para filtros
const filters = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    priority: props.filters?.priority || '',
    project_id: props.filters?.project_id || '',
    assigned_to: props.filters?.assigned_to || ''
});

// Función para obtener información del estado
const getStatusInfo = (status) => {
    const statuses = {
        pending: { label: '⏳ Pendiente', color: 'from-yellow-500 to-amber-600', bg: 'bg-yellow-500' },
        in_progress: { label: '🔄 En Progreso', color: 'from-blue-500 to-cyan-600', bg: 'bg-blue-500' },
        review: { label: '👁️ En Revisión', color: 'from-orange-500 to-red-600', bg: 'bg-orange-500' },
        completed: { label: '✅ Completada', color: 'from-green-500 to-emerald-600', bg: 'bg-green-500' }
    };
    return statuses[status] || statuses.pending;
};

// Función para obtener información de prioridad
const getPriorityInfo = (priority) => {
    const priorities = {
        low: { label: '🔵 Baja', color: 'from-blue-400 to-blue-600' },
        medium: { label: '🟡 Media', color: 'from-yellow-400 to-yellow-600' },
        high: { label: '🟠 Alta', color: 'from-orange-400 to-orange-600' },
        critical: { label: '🔴 Crítica', color: 'from-red-500 to-red-700' }
    };
    return priorities[priority] || priorities.medium;
};

// Función para formatear fecha
const formatDate = (date) => {
    if (!date) return 'Sin fecha';
    return new Date(date).toLocaleDateString('es-ES', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};

// Verificar si está vencida
const isOverdue = (dueDate, status) => {
    if (!dueDate || status === 'completed') return false;
    return new Date(dueDate) < new Date();
};

// Estadísticas computadas
const stats = computed(() => {
    const total = props.tasks.length;
    const pending = props.tasks.filter(t => t.status === 'pending').length;
    const inProgress = props.tasks.filter(t => t.status === 'in_progress').length;
    const review = props.tasks.filter(t => t.status === 'review').length;
    const completed = props.tasks.filter(t => t.status === 'completed').length;
    const overdue = props.tasks.filter(t => isOverdue(t.due_date, t.status)).length;

    return { total, pending, inProgress, review, completed, overdue };
});

// Función para aplicar filtros
const applyFilters = () => {
    router.get(route('tasks.index'), filters.value, {
        preserveState: true,
        replace: true
    });
};

// Función para limpiar filtros
const clearFilters = () => {
    filters.value = {
        search: '',
        status: '',
        priority: '',
        project_id: '',
        assigned_to: ''
    };
    applyFilters();
};

// Watch para aplicar filtros automáticamente
let timeout = null;
watch(() => filters.value.search, (newValue) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        applyFilters();
    }, 300);
});

watch([
    () => filters.value.status,
    () => filters.value.priority,
    () => filters.value.project_id,
    () => filters.value.assigned_to
], () => {
    applyFilters();
}, { deep: true });

// Función para truncar texto
const truncateText = (text, maxLength = 100) => {
    if (!text) return '';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};
</script>

<template>
    <AppLayout title="Gestión de Tareas">
        <Head title="Tareas" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Encabezado -->
                <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold text-white flex items-center gap-3">
                                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                Gestión de Tareas
                            </h1>
                            <p class="text-white/70 mt-3 text-lg">Administra y da seguimiento a todas tus tareas de proyecto</p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <SecondaryButton
                                as="link"
                                :href="route('projects.index')"
                                class="px-8 py-4 text-lg"
                            >
                                Ver Proyectos
                            </SecondaryButton>

                            <PrimaryButton
                                as="link"
                                :href="route('tasks.create')"
                                class="px-8 py-4 text-lg"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Nueva Tarea
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="grid grid-cols-2 md:grid-cols-6 gap-6 mb-8">
                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-white mb-1">{{ stats.total }}</div>
                        <div class="text-white/60 text-sm font-medium">Total</div>
                    </div>

                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-yellow-500 to-amber-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-yellow-400 mb-1">{{ stats.pending }}</div>
                        <div class="text-white/60 text-sm font-medium">Pendientes</div>
                    </div>

                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-blue-400 mb-1">{{ stats.inProgress }}</div>
                        <div class="text-white/60 text-sm font-medium">En Progreso</div>
                    </div>

                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-orange-400 mb-1">{{ stats.review }}</div>
                        <div class="text-white/60 text-sm font-medium">En Revisión</div>
                    </div>

                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-green-400 mb-1">{{ stats.completed }}</div>
                        <div class="text-white/60 text-sm font-medium">Completadas</div>
                    </div>

                    <div class="glass rounded-xl p-6 border border-white/10 text-center hover:bg-white/5 transition-colors">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-red-500 to-pink-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="text-3xl font-bold text-red-400 mb-1">{{ stats.overdue }}</div>
                        <div class="text-white/60 text-sm font-medium">Vencidas</div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl mb-8">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-white flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                            </div>
                            Filtros de Búsqueda
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-3">Buscar Tareas</label>
                            <TextInput
                                v-model="filters.search"
                                placeholder="Título, descripción o proyecto..."
                                class="w-full h-14 text-lg px-6 glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-3">Estado</label>
                            <select v-model="filters.status" class="w-full h-14 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all">
                                <option value="">Todos los estados</option>
                                <option value="pending">⏳ Pendiente</option>
                                <option value="in_progress">🔄 En Progreso</option>
                                <option value="review">👁️ En Revisión</option>
                                <option value="completed">✅ Completada</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-3">Prioridad</label>
                            <select v-model="filters.priority" class="w-full h-14 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all">
                                <option value="">Todas las prioridades</option>
                                <option value="low">🔵 Baja</option>
                                <option value="medium">🟡 Media</option>
                                <option value="high">🟠 Alta</option>
                                <option value="critical">🔴 Crítica</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-3">Proyecto</label>
                            <select v-model="filters.project_id" class="w-full h-14 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all">
                                <option value="">Todos los proyectos</option>
                                <option v-for="project in projects" :key="project.id" :value="project.id">
                                    {{ project.name }}
                                </option>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <SecondaryButton @click="clearFilters" class="w-full h-14 text-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Limpiar Filtros
                            </SecondaryButton>
                        </div>
                    </div>
                </div>

                <!-- Lista de Tareas -->
                <div class="glass rounded-2xl border border-white/10 shadow-2xl overflow-hidden">
                    <div class="p-8 border-b border-white/10">
                        <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                            </div>
                            Lista de Tareas
                            <span class="text-white/60 text-lg font-normal">({{ tasks.length }})</span>
                        </h2>
                    </div>

                    <div v-if="tasks.length === 0" class="p-16 text-center">
                        <div class="h-20 w-20 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-6">
                            <svg class="h-10 w-10 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-white/60 text-xl font-medium mb-3">No hay tareas disponibles</h3>
                        <p class="text-white/40 text-lg mb-6">Crea tu primera tarea para comenzar a gestionar tu proyecto</p>
                        <PrimaryButton
                            as="link"
                            :href="route('tasks.create')"
                            class="px-8 py-4 text-lg"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Crear Primera Tarea
                        </PrimaryButton>
                    </div>

                    <div v-else class="divide-y divide-white/10">
                        <div
                            v-for="task in tasks"
                            :key="task.id"
                            class="p-8 hover:bg-white/5 transition-colors group"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <!-- Encabezado de la tarea -->
                                    <div class="flex items-center gap-4 mb-4">
                                        <Link
                                            :href="route('tasks.show', task.id)"
                                            class="text-xl font-bold text-white hover:text-blue-400 transition-colors"
                                        >
                                            {{ task.title }}
                                        </Link>

                                        <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${getStatusInfo(task.status).color} text-white shadow-lg`">
                                            {{ getStatusInfo(task.status).label }}
                                        </div>

                                        <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${getPriorityInfo(task.priority).color} text-white shadow-lg`">
                                            {{ getPriorityInfo(task.priority).label }}
                                        </div>

                                        <div v-if="isOverdue(task.due_date, task.status)" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-red-500 to-pink-600 text-white shadow-lg animate-pulse">
                                            ⚠️ Vencida
                                        </div>
                                    </div>

                                    <!-- Descripción -->
                                    <p class="text-white/70 text-lg mb-4 leading-relaxed">{{ truncateText(task.description, 150) }}</p>

                                    <!-- Información adicional -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
                                        <div class="flex items-center gap-3 bg-white/5 rounded-lg p-3">
                                            <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-white/60 text-xs">Proyecto</div>
                                                <Link
                                                    :href="route('projects.show', task.project_id)"
                                                    class="text-white font-medium hover:text-blue-400 transition-colors truncate block"
                                                >
                                                    {{ task.project_name }}
                                                </Link>
                                            </div>
                                        </div>

                                        <div v-if="task.assigned_user_name" class="flex items-center gap-3 bg-white/5 rounded-lg p-3">
                                            <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-white/60 text-xs">Asignado a</div>
                                                <div class="text-white font-medium truncate">{{ task.assigned_user_name }}</div>
                                            </div>
                                        </div>

                                        <div v-if="task.due_date" class="flex items-center gap-3 bg-white/5 rounded-lg p-3">
                                            <div :class="`h-8 w-8 rounded-lg bg-gradient-to-br flex items-center justify-center flex-shrink-0 ${isOverdue(task.due_date, task.status) ? 'from-red-500 to-pink-600' : 'from-purple-500 to-indigo-600'}`">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-white/60 text-xs">Fecha límite</div>
                                                <div :class="isOverdue(task.due_date, task.status) ? 'text-red-400 font-medium' : 'text-white font-medium'">
                                                    {{ formatDate(task.due_date) }}
                                                </div>
                                            </div>
                                        </div>

                                        <div v-if="task.estimated_hours || task.actual_hours" class="flex items-center gap-3 bg-white/5 rounded-lg p-3">
                                            <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-white/60 text-xs">Horas</div>
                                                <div class="text-white font-medium">
                                                    <span v-if="task.estimated_hours" class="text-cyan-400">{{ task.estimated_hours }}h est.</span>
                                                    <span v-if="task.actual_hours" class="text-purple-400 ml-2">{{ task.actual_hours }}h real</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Acciones -->
                                <div class="ml-8 flex flex-col gap-3">
                                    <Link
                                        :href="route('tasks.show', task.id)"
                                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700 text-white font-medium text-sm rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Ver Detalles
                                    </Link>

                                    <Link
                                        :href="route('tasks.edit', task.id)"
                                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white font-medium text-sm rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Editar
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.glass {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Mejorar el estilo de los selects */
select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 1rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 3rem;
}

select option {
    background: rgba(0, 0, 0, 0.9);
    color: white;
}

/* Animación para elementos hover */
.group:hover .transform {
    transform: translateX(4px);
}

/* Efecto de cristal mejorado para inputs */
input:focus, select:focus, textarea:focus {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    outline: none;
}
</style>
