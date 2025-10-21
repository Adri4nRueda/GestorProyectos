<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

// Props desde el controlador (datos SQL)
const props = defineProps({
    projects: Array
});

// Estado reactivo para filtros
const filters = ref({
    status: '',
    priority: '',
    search: ''
});

// Computed para proyectos filtrados
const filteredProjects = computed(() => {
    let result = props.projects || [];

    if (filters.value.status) {
        result = result.filter(project => project.status === filters.value.status);
    }

    if (filters.value.priority) {
        result = result.filter(project => project.priority === filters.value.priority);
    }

    if (filters.value.search) {
        const search = filters.value.search.toLowerCase();
        result = result.filter(project =>
            project.name.toLowerCase().includes(search) ||
            (project.description && project.description.toLowerCase().includes(search))
        );
    }

    return result;
});

// Función para obtener el color del estado
const getStatusColor = (status) => {
    const colors = {
        'planning': 'bg-yellow-100 text-yellow-800',
        'active': 'bg-green-100 text-green-800',
        'on_hold': 'bg-orange-100 text-orange-800',
        'completed': 'bg-blue-100 text-blue-800',
        'cancelled': 'bg-red-100 text-red-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

// Función para obtener el color de la prioridad
const getPriorityColor = (priority) => {
    const colors = {
        'low': 'bg-gray-100 text-gray-700',
        'medium': 'bg-blue-100 text-blue-700',
        'high': 'bg-orange-100 text-orange-700',
        'critical': 'bg-red-100 text-red-700'
    };
    return colors[priority] || 'bg-gray-100 text-gray-700';
};

// Función para formatear la fecha
const formatDate = (date) => {
    if (!date) return 'Sin fecha';
    return new Date(date).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

// Función para formatear el presupuesto
const formatBudget = (budget) => {
    if (!budget) return 'Sin presupuesto';
    return new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'EUR'
    }).format(budget);
};

// Limpiar filtros
const clearFilters = () => {
    filters.value = {
        status: '',
        priority: '',
        search: ''
    };
};
</script>

<template>
    <AppLayout title="Proyectos">
        <Head title="Proyectos" />

        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Encabezado -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Mis Proyectos</h1>
                        <p class="text-white/60 mt-1">Gestiona y supervisa todos tus proyectos</p>
                    </div>

                    <Link href="/projects/create">
                        <PrimaryButton class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Nuevo Proyecto
                        </PrimaryButton>
                    </Link>
                </div>

                <!-- Filtros -->
                <div class="glass-card p-6 mb-6 border border-white/20 rounded-xl">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Búsqueda -->
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Buscar</label>
                            <input
                                v-model="filters.search"
                                type="text"
                                placeholder="Nombre o descripción..."
                                class="w-full px-3 py-2 glass-input rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                        </div>

                        <!-- Estado -->
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Estado</label>
                            <select
                                v-model="filters.status"
                                class="w-full px-3 py-2 glass-input rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="">Todos los estados</option>
                                <option value="planning">Planificación</option>
                                <option value="active">Activo</option>
                                <option value="on_hold">En Pausa</option>
                                <option value="completed">Completado</option>
                                <option value="cancelled">Cancelado</option>
                            </select>
                        </div>

                        <!-- Prioridad -->
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Prioridad</label>
                            <select
                                v-model="filters.priority"
                                class="w-full px-3 py-2 glass-input rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="">Todas las prioridades</option>
                                <option value="low">Baja</option>
                                <option value="medium">Media</option>
                                <option value="high">Alta</option>
                                <option value="critical">Crítica</option>
                            </select>
                        </div>

                        <!-- Acciones -->
                        <div class="flex items-end">
                            <SecondaryButton @click="clearFilters" class="w-full">
                                Limpiar Filtros
                            </SecondaryButton>
                        </div>
                    </div>
                </div>

                <!-- Lista de Proyectos -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="project in filteredProjects"
                        :key="project.id"
                        class="glass-card p-6 border border-white/20 rounded-xl hover:shadow-lg transition-all duration-300 animate-float"
                    >
                        <!-- Encabezado del proyecto -->
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-semibold text-white truncate">
                                {{ project.name }}
                            </h3>

                            <div class="flex gap-2">
                                <span :class="getStatusColor(project.status)" class="px-2 py-1 rounded-full text-xs font-medium">
                                    {{ project.status === 'planning' ? 'Planificación' :
                                       project.status === 'active' ? 'Activo' :
                                       project.status === 'on_hold' ? 'En Pausa' :
                                       project.status === 'completed' ? 'Completado' : 'Cancelado' }}
                                </span>

                                <span :class="getPriorityColor(project.priority)" class="px-2 py-1 rounded-full text-xs font-medium">
                                    {{ project.priority === 'low' ? 'Baja' :
                                       project.priority === 'medium' ? 'Media' :
                                       project.priority === 'high' ? 'Alta' : 'Crítica' }}
                                </span>
                            </div>
                        </div>

                        <!-- Descripción -->
                        <p class="text-white/70 text-sm mb-4 line-clamp-2">
                            {{ project.description || 'Sin descripción' }}
                        </p>

                        <!-- Estadísticas -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="text-center p-2 bg-white/5 rounded-lg">
                                <div class="text-lg font-bold text-white">{{ project.total_tasks || 0 }}</div>
                                <div class="text-xs text-white/60">Tareas Totales</div>
                            </div>

                            <div class="text-center p-2 bg-white/5 rounded-lg">
                                <div class="text-lg font-bold text-green-400">{{ project.progress_percentage || 0 }}%</div>
                                <div class="text-xs text-white/60">Completado</div>
                            </div>
                        </div>

                        <!-- Progreso visual -->
                        <div class="mb-4">
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div
                                    class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full transition-all duration-300"
                                    :style="{ width: (project.progress_percentage || 0) + '%' }"
                                ></div>
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-white/60">Propietario:</span>
                                <span class="text-white">{{ project.owner_name }}</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-white/60">Presupuesto:</span>
                                <span class="text-white">{{ formatBudget(project.budget) }}</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-white/60">Fin previsto:</span>
                                <span class="text-white">{{ formatDate(project.end_date) }}</span>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="flex gap-2">
                            <Link
                                :href="`/projects/${project.id}`"
                                class="flex-1 text-center px-3 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200 text-sm font-medium"
                            >
                                Ver Proyecto
                            </Link>

                            <Link
                                v-if="project.owner_id == $page.props.auth.user.id"
                                :href="`/projects/${project.id}/edit`"
                                class="px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200 text-sm"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Estado vacío -->
                <div v-if="filteredProjects.length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-white/40 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>

                    <h3 class="text-lg font-medium text-white mb-2">
                        {{ props.projects.length === 0 ? 'No tienes proyectos aún' : 'No se encontraron proyectos' }}
                    </h3>

                    <p class="text-white/60 mb-6">
                        {{ props.projects.length === 0 ? 'Crea tu primer proyecto para empezar' : 'Intenta ajustar los filtros de búsqueda' }}
                    </p>

                    <Link v-if="props.projects.length === 0" href="/projects/create">
                        <PrimaryButton>
                            Crear Primer Proyecto
                        </PrimaryButton>
                    </Link>
                </div>

            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
