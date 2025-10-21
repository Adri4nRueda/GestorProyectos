<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

// Props
const props = defineProps({
    task: Object,
    comments: Array,
    attachments: Array
});

// Computadas para mostrar datos formateados
const statusInfo = computed(() => {
    const statuses = {
        pending: { label: '⏳ Pendiente', color: 'from-yellow-500 to-amber-600' },
        in_progress: { label: '🔄 En Progreso', color: 'from-blue-500 to-cyan-600' },
        review: { label: '👁️ En Revisión', color: 'from-orange-500 to-red-600' },
        completed: { label: '✅ Completada', color: 'from-green-500 to-emerald-600' }
    };
    return statuses[props.task.status] || statuses.pending;
});

const priorityInfo = computed(() => {
    const priorities = {
        low: { label: '🔵 Baja', color: 'from-blue-400 to-blue-600' },
        medium: { label: '🟡 Media', color: 'from-yellow-400 to-yellow-600' },
        high: { label: '🟠 Alta', color: 'from-orange-400 to-orange-600' },
        critical: { label: '🔴 Crítica', color: 'from-red-500 to-red-700' }
    };
    return priorities[props.task.priority] || priorities.medium;
});

const progressPercentage = computed(() => {
    if (props.task.status === 'completed') return 100;
    if (props.task.status === 'review') return 85;
    if (props.task.status === 'in_progress') return 50;
    return 10;
});

const timeTrackingInfo = computed(() => {
    if (!props.task.estimated_hours && !props.task.actual_hours) return null;

    const estimated = parseFloat(props.task.estimated_hours) || 0;
    const actual = parseFloat(props.task.actual_hours) || 0;
    const deviation = actual - estimated;

    return {
        estimated,
        actual,
        deviation,
        percentage: estimated > 0 ? Math.round((actual / estimated) * 100) : 0
    };
});

const canEdit = computed(() => {
    // Aquí podrías agregar lógica de permisos más compleja
    return true;
});

const formatDate = (date) => {
    if (!date) return 'No definida';
    return new Date(date).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatDateShort = (date) => {
    if (!date) return 'No definida';
    return new Date(date).toLocaleDateString('es-ES');
};

const isOverdue = computed(() => {
    if (!props.task.due_date || props.task.status === 'completed') return false;
    return new Date(props.task.due_date) < new Date();
});
</script>

<template>
    <AppLayout title="Ver Tarea">
        <Head :title="task.title" />

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Encabezado de la tarea -->
                <div class="glass rounded-2xl p-8 mb-8 border border-white/10 shadow-2xl">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                        <div class="flex-1">
                            <!-- Título y proyecto -->
                            <div class="mb-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-white/60 text-sm font-medium">TAREA #{{ task.id }}</span>
                                    <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${statusInfo.color} text-white shadow-lg`">
                                        {{ statusInfo.label }}
                                    </div>
                                    <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${priorityInfo.color} text-white shadow-lg`">
                                        {{ priorityInfo.label }}
                                    </div>
                                </div>
                                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-3">{{ task.title }}</h1>
                                <p class="text-white/70 text-lg">
                                    Proyecto:
                                    <Link :href="route('projects.show', task.project_id)"
                                          class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                                        {{ task.project_name }}
                                    </Link>
                                </p>
                            </div>

                            <!-- Barra de progreso -->
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-white/70 text-sm font-medium">Progreso</span>
                                    <span class="text-white font-medium">{{ progressPercentage }}%</span>
                                </div>
                                <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        :class="`h-full bg-gradient-to-r ${statusInfo.color} transition-all duration-700 ease-out`"
                                        :style="`width: ${progressPercentage}%`"
                                    ></div>
                                </div>
                            </div>

                            <!-- Información rápida -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div class="bg-white/5 rounded-lg p-4">
                                    <div class="text-white/60 text-xs uppercase tracking-wide">Asignado a</div>
                                    <div class="text-white font-medium mt-1">
                                        {{ task.assigned_user_name || 'Sin asignar' }}
                                    </div>
                                </div>

                                <div class="bg-white/5 rounded-lg p-4">
                                    <div class="text-white/60 text-xs uppercase tracking-wide">Fecha límite</div>
                                    <div :class="isOverdue ? 'text-red-400' : 'text-white'" class="font-medium mt-1">
                                        {{ formatDateShort(task.due_date) }}
                                        <span v-if="isOverdue" class="text-xs block">¡Vencida!</span>
                                    </div>
                                </div>

                                <div v-if="task.estimated_hours" class="bg-white/5 rounded-lg p-4">
                                    <div class="text-white/60 text-xs uppercase tracking-wide">Est. Horas</div>
                                    <div class="text-cyan-400 font-medium mt-1">{{ task.estimated_hours }}h</div>
                                </div>

                                <div v-if="task.actual_hours" class="bg-white/5 rounded-lg p-4">
                                    <div class="text-white/60 text-xs uppercase tracking-wide">Horas Reales</div>
                                    <div class="text-purple-400 font-medium mt-1">{{ task.actual_hours }}h</div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <SecondaryButton
                                as="link"
                                :href="route('tasks.index')"
                                class="px-8 py-4 text-lg"
                            >
                                ← Volver a Tareas
                            </SecondaryButton>

                            <PrimaryButton
                                v-if="canEdit"
                                as="link"
                                :href="route('tasks.edit', task.id)"
                                class="px-8 py-4 text-lg"
                            >
                                Editar Tarea
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Contenido principal -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Columna principal -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Descripción -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center shadow-lg">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                    </svg>
                                </div>
                                Descripción
                            </h2>

                            <div class="prose prose-invert prose-lg max-w-none">
                                <p class="text-white/80 leading-relaxed whitespace-pre-line">{{ task.description }}</p>
                            </div>
                        </div>

                        <!-- Seguimiento de tiempo -->
                        <div v-if="timeTrackingInfo" class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-lg">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                Seguimiento de Tiempo
                            </h2>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div class="bg-gradient-to-br from-cyan-500/20 to-blue-600/20 rounded-xl p-6 border border-cyan-500/30">
                                    <div class="text-cyan-400 text-sm font-medium mb-2">Horas Estimadas</div>
                                    <div class="text-3xl font-bold text-white">{{ timeTrackingInfo.estimated }}h</div>
                                </div>

                                <div class="bg-gradient-to-br from-purple-500/20 to-pink-600/20 rounded-xl p-6 border border-purple-500/30">
                                    <div class="text-purple-400 text-sm font-medium mb-2">Horas Reales</div>
                                    <div class="text-3xl font-bold text-white">{{ timeTrackingInfo.actual }}h</div>
                                </div>

                                <div :class="`bg-gradient-to-br ${timeTrackingInfo.deviation <= 0 ? 'from-green-500/20 to-emerald-600/20 border-green-500/30' : 'from-red-500/20 to-orange-600/20 border-red-500/30'} rounded-xl p-6 border`">
                                    <div :class="`${timeTrackingInfo.deviation <= 0 ? 'text-green-400' : 'text-red-400'} text-sm font-medium mb-2`">
                                        Desviación
                                    </div>
                                    <div class="text-3xl font-bold text-white">
                                        {{ timeTrackingInfo.deviation > 0 ? '+' : '' }}{{ timeTrackingInfo.deviation }}h
                                    </div>
                                    <div :class="`${timeTrackingInfo.deviation <= 0 ? 'text-green-400' : 'text-red-400'} text-sm mt-1`">
                                        {{ timeTrackingInfo.percentage }}% del estimado
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comentarios -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center shadow-lg">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                </div>
                                Comentarios
                                <span v-if="comments && comments.length" class="text-white/60 text-lg">({{ comments.length }})</span>
                            </h2>

                            <div v-if="comments && comments.length" class="space-y-6">
                                <div v-for="comment in comments" :key="comment.id" class="bg-white/5 rounded-xl p-6 border border-white/10">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                                {{ comment.user_name ? comment.user_name.charAt(0).toUpperCase() : 'U' }}
                                            </div>
                                            <div>
                                                <div class="text-white font-medium">{{ comment.user_name || 'Usuario' }}</div>
                                                <div class="text-white/60 text-sm">{{ formatDate(comment.created_at) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-white/80 leading-relaxed whitespace-pre-line">{{ comment.content }}</div>
                                </div>
                            </div>

                            <div v-else class="text-center py-12">
                                <div class="h-16 w-16 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-4">
                                    <svg class="h-8 w-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                </div>
                                <p class="text-white/60 text-lg">No hay comentarios aún</p>
                                <p class="text-white/40 mt-2">Los comentarios aparecerán aquí cuando se agreguen.</p>
                            </div>
                        </div>

                        <!-- Archivos adjuntos -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                </div>
                                Archivos Adjuntos
                                <span v-if="attachments && attachments.length" class="text-white/60 text-lg">({{ attachments.length }})</span>
                            </h2>

                            <div v-if="attachments && attachments.length" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div v-for="attachment in attachments" :key="attachment.id"
                                     class="bg-white/5 rounded-xl p-4 border border-white/10 hover:bg-white/10 transition-colors cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-white font-medium truncate">{{ attachment.original_name }}</div>
                                            <div class="text-white/60 text-sm">
                                                {{ (attachment.file_size / 1024 / 1024).toFixed(2) }} MB
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="text-center py-12">
                                <div class="h-16 w-16 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-4">
                                    <svg class="h-8 w-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                </div>
                                <p class="text-white/60 text-lg">No hay archivos adjuntos</p>
                                <p class="text-white/40 mt-2">Los archivos adjuntos aparecerán aquí cuando se suban.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Columna lateral - Información adicional -->
                    <div class="space-y-8">
                        <!-- Detalles de la tarea -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                Detalles
                            </h3>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-white/10">
                                    <span class="text-white/70">Estado:</span>
                                    <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${statusInfo.color} text-white`">
                                        {{ statusInfo.label }}
                                    </div>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-white/10">
                                    <span class="text-white/70">Prioridad:</span>
                                    <div :class="`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r ${priorityInfo.color} text-white`">
                                        {{ priorityInfo.label }}
                                    </div>
                                </div>

                                <div class="flex justify-between items-start py-2 border-b border-white/10">
                                    <span class="text-white/70">Asignado a:</span>
                                    <div class="text-right">
                                        <div class="text-white font-medium">{{ task.assigned_user_name || 'Sin asignar' }}</div>
                                        <div v-if="task.assigned_user_email" class="text-white/60 text-sm">{{ task.assigned_user_email }}</div>
                                    </div>
                                </div>

                                <div v-if="task.due_date" class="flex justify-between items-center py-2 border-b border-white/10">
                                    <span class="text-white/70">Fecha límite:</span>
                                    <span :class="isOverdue ? 'text-red-400' : 'text-white'" class="font-medium">
                                        {{ formatDateShort(task.due_date) }}
                                        <span v-if="isOverdue" class="text-xs block text-right">¡Vencida!</span>
                                    </span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-white/10">
                                    <span class="text-white/70">Creada:</span>
                                    <span class="text-white/90">{{ formatDateShort(task.created_at) }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-white/10">
                                    <span class="text-white/70">Actualizada:</span>
                                    <span class="text-white/90">{{ formatDateShort(task.updated_at) }}</span>
                                </div>

                                <div v-if="task.completed_at" class="flex justify-between items-center py-2">
                                    <span class="text-white/70">Completada:</span>
                                    <span class="text-green-400 font-medium">{{ formatDateShort(task.completed_at) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actividad reciente -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                Actividad
                            </h3>

                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-green-500 mt-3 flex-shrink-0"></div>
                                    <div>
                                        <div class="text-white/90 text-sm">Tarea creada</div>
                                        <div class="text-white/60 text-xs">{{ formatDate(task.created_at) }}</div>
                                    </div>
                                </div>

                                <div v-if="task.updated_at !== task.created_at" class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-blue-500 mt-3 flex-shrink-0"></div>
                                    <div>
                                        <div class="text-white/90 text-sm">Última actualización</div>
                                        <div class="text-white/60 text-xs">{{ formatDate(task.updated_at) }}</div>
                                    </div>
                                </div>

                                <div v-if="task.completed_at" class="flex items-start gap-3">
                                    <div class="h-2 w-2 rounded-full bg-green-500 mt-3 flex-shrink-0"></div>
                                    <div>
                                        <div class="text-white/90 text-sm">Tarea completada</div>
                                        <div class="text-white/60 text-xs">{{ formatDate(task.completed_at) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Acciones rápidas -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                Acciones
                            </h3>

                            <div class="space-y-3">
                                <Link
                                    v-if="canEdit"
                                    :href="route('tasks.edit', task.id)"
                                    class="flex items-center gap-3 w-full px-4 py-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors group"
                                >
                                    <div class="h-8 w-8 rounded bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </div>
                                    <div class="text-white font-medium">Editar Tarea</div>
                                </Link>

                                <Link
                                    :href="route('projects.show', task.project_id)"
                                    class="flex items-center gap-3 w-full px-4 py-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors group"
                                >
                                    <div class="h-8 w-8 rounded bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <div class="text-white font-medium">Ver Proyecto</div>
                                </Link>

                                <Link
                                    :href="route('tasks.index')"
                                    class="flex items-center gap-3 w-full px-4 py-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors group"
                                >
                                    <div class="h-8 w-8 rounded bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                        </svg>
                                    </div>
                                    <div class="text-white font-medium">Todas las Tareas</div>
                                </Link>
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

.prose-invert {
    color: rgba(255, 255, 255, 0.8);
}

.prose-invert p {
    margin-bottom: 1rem;
    line-height: 1.7;
}
</style>
