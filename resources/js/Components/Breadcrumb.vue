<!-- Componente de Breadcrumb Navegacional -->
<template>
    <nav class="flex items-center gap-2 text-sm" v-if="breadcrumbs.length > 0">
        <!-- Icono de inicio (solo si hay breadcrumbs) -->
        <Link href="/dashboard" class="flex items-center gap-2 text-white/60 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="hidden sm:inline">Inicio</span>
        </Link>

        <!-- Separador y rutas dinámicas -->
        <template v-for="(item, index) in breadcrumbs" :key="index">
            <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>

            <Link
                v-if="item.url && index < breadcrumbs.length - 1"
                :href="item.url"
                class="text-white/60 hover:text-white transition-colors flex items-center gap-1"
            >
                <component :is="item.icon" v-if="item.icon" class="w-4 h-4" />
                {{ item.name }}
            </Link>

            <span
                v-else
                class="text-white font-medium flex items-center gap-1"
                :class="index === breadcrumbs.length - 1 ? 'text-white' : 'text-white/80'"
            >
                <component :is="item.icon" v-if="item.icon" class="w-4 h-4" />
                {{ item.name }}
            </span>
        </template>
    </nav>
</template>

<script setup>
import { computed, h } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

// Generar breadcrumbs basados en la ruta actual
const breadcrumbs = computed(() => {
    const url = page.url;
    const routeName = page.props.ziggy?.route;

    // Definir iconos como componentes funcionales
    const ProjectIcon = () => h('svg', {
        class: 'w-4 h-4',
        fill: 'none',
        stroke: 'currentColor',
        viewBox: '0 0 24 24'
    }, [
        h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'
        })
    ]);

    const TaskIcon = () => h('svg', {
        class: 'w-4 h-4',
        fill: 'none',
        stroke: 'currentColor',
        viewBox: '0 0 24 24'
    }, [
        h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
        })
    ]);

    const CreateIcon = () => h('svg', {
        class: 'w-4 h-4',
        fill: 'none',
        stroke: 'currentColor',
        viewBox: '0 0 24 24'
    }, [
        h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M12 6v6m0 0v6m0-6h6m-6 0H6'
        })
    ]);

    const EditIcon = () => h('svg', {
        class: 'w-4 h-4',
        fill: 'none',
        stroke: 'currentColor',
        viewBox: '0 0 24 24'
    }, [
        h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d: 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'
        })
    ]);

    // Mapear rutas a breadcrumbs
    if (url === '/dashboard') {
        return [];
    }

    if (url === '/projects') {
        return [
            { name: 'Proyectos', icon: ProjectIcon, url: null }
        ];
    }

    if (url === '/projects/create') {
        return [
            { name: 'Proyectos', icon: ProjectIcon, url: '/projects' },
            { name: 'Nuevo Proyecto', icon: CreateIcon, url: null }
        ];
    }

    if (url.match(/^\/projects\/\d+$/)) {
        const projectId = url.match(/\/projects\/(\d+)$/)[1];
        return [
            { name: 'Proyectos', icon: ProjectIcon, url: '/projects' },
            { name: 'Detalle del Proyecto', icon: null, url: null }
        ];
    }

    if (url.match(/^\/projects\/\d+\/edit$/)) {
        const projectId = url.match(/\/projects\/(\d+)\/edit$/)[1];
        return [
            { name: 'Proyectos', icon: ProjectIcon, url: '/projects' },
            { name: 'Proyecto', icon: null, url: `/projects/${projectId}` },
            { name: 'Editar', icon: EditIcon, url: null }
        ];
    }

    if (url === '/tasks') {
        return [
            { name: 'Tareas', icon: TaskIcon, url: null }
        ];
    }

    // Rutas con parámetros de filtro
    if (url.includes('/projects?')) {
        const urlParams = new URLSearchParams(url.split('?')[1]);
        const status = urlParams.get('status');

        let filterName = 'Proyectos';
        if (status === 'active') filterName = 'Proyectos Activos';
        if (status === 'completed') filterName = 'Proyectos Completados';

        return [
            { name: filterName, icon: ProjectIcon, url: null }
        ];
    }

    if (url.includes('/tasks?')) {
        const urlParams = new URLSearchParams(url.split('?')[1]);
        const assignedTo = urlParams.get('assigned_to');

        let filterName = 'Tareas';
        if (assignedTo === 'me') filterName = 'Mis Tareas';

        return [
            { name: filterName, icon: TaskIcon, url: null }
        ];
    }

    // Default fallback
    return [
        { name: 'Página Actual', icon: null, url: null }
    ];
});
</script>

<style scoped>
/* Animación suave para las transiciones */
.transition-colors {
    transition-property: color;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
</style>
