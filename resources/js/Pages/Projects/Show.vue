<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import TextInput from '@/Components/TextInput.vue';

// Props desde el controlador (datos SQL)
const props = defineProps({
    project: Object,
    tasks: Array,
    members: Array,
    stats: Object
});

// Estados reactivos
const showTaskModal = ref(false);
const showDeleteModal = ref(false);
const taskToEdit = ref(null);

// Formulario para crear/editar tarea
const taskForm = useForm({
    title: '',
    description: '',
    status: 'pending',
    priority: 'medium',
    assigned_to: null,
    due_date: '',
    estimated_hours: null
});

// Función para obtener el color del estado
const getStatusColor = (status) => {
    const colors = {
        'planning': 'bg-yellow-500',
        'active': 'bg-green-500',
        'on_hold': 'bg-orange-500',
        'completed': 'bg-blue-500',
        'cancelled': 'bg-red-500',
        'pending': 'bg-gray-500',
        'in_progress': 'bg-purple-500',
        'review': 'bg-indigo-500'
    };
    return colors[status] || 'bg-gray-500';
};

// Función para obtener el color de la prioridad
const getPriorityIcon = (priority) => {
    const icons = {
        'low': '🔵',
        'medium': '🟡',
        'high': '🟠',
        'critical': '🔴'
    };
    return icons[priority] || '⚪';
};

// Función para formatear la fecha (formato colombiano)
const formatDate = (date) => {
    if (!date) return 'Sin fecha';
    return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        weekday: 'long'
    });
};

// Función para formatear fecha corta (formato colombiano)
const formatShortDate = (date) => {
    if (!date) return '--';
    return new Date(date).toLocaleDateString('es-CO', {
        month: 'short',
        day: 'numeric'
    });
};

// Función para verificar si está vencida
const isOverdue = (dueDate, status) => {
    if (!dueDate || status === 'completed') return false;
    return new Date(dueDate) < new Date();
};

// Función para abrir modal de nueva tarea
const openTaskModal = (task = null) => {
    if (task) {
        taskToEdit.value = task;
        taskForm.title = task.title;
        taskForm.description = task.description;
        taskForm.status = task.status;
        taskForm.priority = task.priority;
        taskForm.assigned_to = task.assigned_to;
        taskForm.due_date = task.due_date;
        taskForm.estimated_hours = task.estimated_hours;
    } else {
        taskToEdit.value = null;
        taskForm.reset();
    }
    showTaskModal.value = true;
};

// Función para guardar tarea
const saveTask = () => {
    const url = taskToEdit.value
        ? `/tasks/${taskToEdit.value.id}`
        : `/projects/${props.project.id}/tasks`;

    const method = taskToEdit.value ? 'put' : 'post';

    taskForm[method](url, {
        preserveScroll: true,
        onSuccess: () => {
            showTaskModal.value = false;
            taskForm.reset();
        }
    });
};

// Función para eliminar tarea
const deleteTask = (taskId) => {
    if (confirm('¿Estás seguro de que quieres eliminar esta tarea?')) {
        taskForm.delete(`/tasks/${taskId}`, {
            preserveScroll: true
        });
    }
};

// Progreso calculado
const projectProgress = computed(() => {
    if (!props.stats || !props.stats.total_tasks) return 0;
    return Math.round((props.stats.completed_tasks / props.stats.total_tasks) * 100);
});

// Tareas agrupadas por estado
const tasksByStatus = computed(() => {
    const grouped = {
        pending: [],
        in_progress: [],
        review: [],
        completed: []
    };

    props.tasks.forEach(task => {
        if (grouped[task.status]) {
            grouped[task.status].push(task);
        }
    });

    return grouped;
});
</script>

<template>
    <AppLayout :title="project.name">
        <Head :title="project.name" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Encabezado del proyecto -->
                <div class="glass-card p-8 border border-white/20 rounded-xl mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-4">
                                <h1 class="text-4xl font-bold text-white">{{ project.name }}</h1>

                                <div class="flex gap-2">
                                    <span :class="getStatusColor(project.status)" class="px-3 py-1 rounded-full text-white text-sm font-medium">
                                        {{ project.status === 'planning' ? 'Planificación' :
                                           project.status === 'active' ? 'Activo' :
                                           project.status === 'on_hold' ? 'En Pausa' :
                                           project.status === 'completed' ? 'Completado' : 'Cancelado' }}
                                    </span>

                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-white/10 text-white">
                                        {{ getPriorityIcon(project.priority) }}
                                        {{ project.priority === 'low' ? 'Baja' :
                                           project.priority === 'medium' ? 'Media' :
                                           project.priority === 'high' ? 'Alta' : 'Crítica' }}
                                    </span>
                                </div>
                            </div>

                            <p class="text-white/80 text-lg mb-6">{{ project.description || 'Sin descripción' }}</p>

                            <!-- Progreso -->
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-white/60 text-sm">Progreso del Proyecto</span>
                                    <span class="text-white font-semibold">{{ projectProgress }}%</span>
                                </div>
                                <div class="w-full bg-white/10 rounded-full h-3">
                                    <div
                                        :class="getStatusColor(project.status)"
                                        class="h-3 rounded-full transition-all duration-500"
                                        :style="{ width: projectProgress + '%' }"
                                    ></div>
                                </div>
                            </div>

                            <!-- Información del proyecto -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                                <div>
                                    <div class="text-white/60 text-sm">Propietario</div>
                                    <div class="text-white font-medium">{{ project.owner_name }}</div>
                                </div>

                                <div>
                                    <div class="text-white/60 text-sm">Fecha Inicio</div>
                                    <div class="text-white font-medium">{{ formatShortDate(project.start_date) }}</div>
                                </div>

                                <div>
                                    <div class="text-white/60 text-sm">Fecha Fin</div>
                                    <div class="text-white font-medium">{{ formatShortDate(project.end_date) }}</div>
                                </div>

                                <div>
                                    <div class="text-white/60 text-sm">Presupuesto</div>
                                    <div class="text-white font-medium">
                                        {{ project.budget ? new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(project.budget) : 'Sin definir' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="flex flex-col gap-3 mt-6 lg:mt-0 lg:ml-8">
                            <PrimaryButton @click="openTaskModal()" class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Nueva Tarea
                            </PrimaryButton>

                            <Link v-if="project.owner_id == $page.props.auth.user.id" :href="`/projects/${project.id}/edit`">
                                <SecondaryButton class="w-full">
                                    Editar Proyecto
                                </SecondaryButton>
                            </Link>

                            <Link href="/projects">
                                <SecondaryButton class="w-full">
                                    Volver a Proyectos
                                </SecondaryButton>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas rápidas -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="glass-card p-4 border border-white/20 rounded-lg text-center">
                        <div class="text-2xl font-bold text-white">{{ stats?.total_tasks || 0 }}</div>
                        <div class="text-white/60 text-sm">Total Tareas</div>
                    </div>

                    <div class="glass-card p-4 border border-white/20 rounded-lg text-center">
                        <div class="text-2xl font-bold text-yellow-400">{{ stats?.pending_tasks || 0 }}</div>
                        <div class="text-white/60 text-sm">Pendientes</div>
                    </div>

                    <div class="glass-card p-4 border border-white/20 rounded-lg text-center">
                        <div class="text-2xl font-bold text-purple-400">{{ stats?.in_progress_tasks || 0 }}</div>
                        <div class="text-white/60 text-sm">En Progreso</div>
                    </div>

                    <div class="glass-card p-4 border border-white/20 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-400">{{ stats?.completed_tasks || 0 }}</div>
                        <div class="text-white/60 text-sm">Completadas</div>
                    </div>
                </div>

                <!-- Tablero Kanban de Tareas -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    <!-- Columna: Pendientes -->
                    <div class="glass-card p-4 border border-white/20 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-gray-500"></span>
                            Pendientes ({{ tasksByStatus.pending.length }})
                        </h3>

                        <div class="space-y-3">
                            <div
                                v-for="task in tasksByStatus.pending"
                                :key="task.id"
                                class="bg-white/5 p-3 rounded-lg border border-white/10 hover:bg-white/10 transition-colors cursor-pointer"
                                @click="openTaskModal(task)"
                            >
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-white text-sm">{{ task.title }}</h4>
                                    <span class="text-xs">{{ getPriorityIcon(task.priority) }}</span>
                                </div>

                                <p v-if="task.description" class="text-white/60 text-xs mb-2 line-clamp-2">
                                    {{ task.description }}
                                </p>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-white/50">{{ task.assigned_to_name || 'Sin asignar' }}</span>
                                    <span
                                        v-if="task.due_date"
                                        :class="isOverdue(task.due_date, task.status) ? 'text-red-400' : 'text-white/50'"
                                    >
                                        {{ formatShortDate(task.due_date) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna: En Progreso -->
                    <div class="glass-card p-4 border border-white/20 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                            En Progreso ({{ tasksByStatus.in_progress.length }})
                        </h3>

                        <div class="space-y-3">
                            <div
                                v-for="task in tasksByStatus.in_progress"
                                :key="task.id"
                                class="bg-white/5 p-3 rounded-lg border border-white/10 hover:bg-white/10 transition-colors cursor-pointer"
                                @click="openTaskModal(task)"
                            >
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-white text-sm">{{ task.title }}</h4>
                                    <span class="text-xs">{{ getPriorityIcon(task.priority) }}</span>
                                </div>

                                <p v-if="task.description" class="text-white/60 text-xs mb-2 line-clamp-2">
                                    {{ task.description }}
                                </p>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-white/50">{{ task.assigned_to_name || 'Sin asignar' }}</span>
                                    <span
                                        v-if="task.due_date"
                                        :class="isOverdue(task.due_date, task.status) ? 'text-red-400' : 'text-white/50'"
                                    >
                                        {{ formatShortDate(task.due_date) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna: En Revisión -->
                    <div class="glass-card p-4 border border-white/20 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                            En Revisión ({{ tasksByStatus.review.length }})
                        </h3>

                        <div class="space-y-3">
                            <div
                                v-for="task in tasksByStatus.review"
                                :key="task.id"
                                class="bg-white/5 p-3 rounded-lg border border-white/10 hover:bg-white/10 transition-colors cursor-pointer"
                                @click="openTaskModal(task)"
                            >
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-white text-sm">{{ task.title }}</h4>
                                    <span class="text-xs">{{ getPriorityIcon(task.priority) }}</span>
                                </div>

                                <p v-if="task.description" class="text-white/60 text-xs mb-2 line-clamp-2">
                                    {{ task.description }}
                                </p>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-white/50">{{ task.assigned_to_name || 'Sin asignar' }}</span>
                                    <span
                                        v-if="task.due_date"
                                        :class="isOverdue(task.due_date, task.status) ? 'text-red-400' : 'text-white/50'"
                                    >
                                        {{ formatShortDate(task.due_date) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna: Completadas -->
                    <div class="glass-card p-4 border border-white/20 rounded-lg">
                        <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                            Completadas ({{ tasksByStatus.completed.length }})
                        </h3>

                        <div class="space-y-3">
                            <div
                                v-for="task in tasksByStatus.completed"
                                :key="task.id"
                                class="bg-white/5 p-3 rounded-lg border border-white/10 hover:bg-white/10 transition-colors cursor-pointer opacity-75"
                                @click="openTaskModal(task)"
                            >
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-white text-sm line-through">{{ task.title }}</h4>
                                    <span class="text-xs">{{ getPriorityIcon(task.priority) }}</span>
                                </div>

                                <p v-if="task.description" class="text-white/60 text-xs mb-2 line-clamp-2">
                                    {{ task.description }}
                                </p>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-white/50">{{ task.assigned_to_name || 'Sin asignar' }}</span>
                                    <span class="text-green-400">✓ Completada</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal para Crear/Editar Tarea -->
        <DialogModal :show="showTaskModal" @close="showTaskModal = false">
            <template #title>
                {{ taskToEdit ? 'Editar Tarea' : 'Nueva Tarea' }}
            </template>

            <template #content>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-white/90 mb-2">Título</label>
                        <TextInput
                            v-model="taskForm.title"
                            class="w-full h-12 text-base px-4"
                            placeholder="Título de la tarea..."
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-white/90 mb-2">Descripción</label>
                        <textarea
                            v-model="taskForm.description"
                            rows="4"
                            class="w-full px-4 py-3 glass-input rounded-lg text-white text-base placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none"
                            placeholder="Descripción detallada de la tarea, objetivos y criterios de aceptación..."
                        ></textarea>
                    </div>                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-2">Estado</label>
                            <select
                                v-model="taskForm.status"
                                class="w-full h-12 px-4 glass-input rounded-lg text-white text-base focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="pending">Pendiente</option>
                                <option value="in_progress">En Progreso</option>
                                <option value="review">En Revisión</option>
                                <option value="completed">Completada</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-2">Prioridad</label>
                            <select
                                v-model="taskForm.priority"
                                class="w-full h-12 px-4 glass-input rounded-lg text-white text-base focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="low">Baja</option>
                                <option value="medium">Media</option>
                                <option value="high">Alta</option>
                                <option value="critical">Crítica</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-white/90 mb-2">Fecha Límite</label>
                            <TextInput
                                v-model="taskForm.due_date"
                                type="date"
                                class="w-full h-12 text-base px-4"
                            />
                        </div>                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Horas Estimadas</label>
                            <TextInput
                                v-model="taskForm.estimated_hours"
                                type="number"
                                min="1"
                                max="240"
                                step="0.5"
                                class="w-full h-12 text-base"
                                placeholder="Ej: 8"
                            />
                        </div>
                    </div>
                </div>
            </template>

            <template #footer>
                <SecondaryButton @click="showTaskModal = false">
                    Cancelar
                </SecondaryButton>

                <PrimaryButton
                    class="ml-3"
                    @click="saveTask"
                    :class="{ 'opacity-25': taskForm.processing }"
                    :disabled="taskForm.processing"
                >
                    {{ taskToEdit ? 'Actualizar' : 'Crear' }} Tarea
                </PrimaryButton>

                <DangerButton
                    v-if="taskToEdit"
                    class="ml-3"
                    @click="deleteTask(taskToEdit.id)"
                >
                    Eliminar
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
