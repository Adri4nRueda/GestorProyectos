<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import FormSection from '@/Components/FormSection.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import DialogModal from '@/Components/DialogModal.vue';

// Props desde el controlador
const props = defineProps({
    project: Object
});

// Estados reactivos
const showDeleteModal = ref(false);
const originalData = ref({});

// Formulario para editar proyecto (inicializado con datos del proyecto)
const form = useForm({
    name: props.project.name,
    description: props.project.description,
    status: props.project.status,
    priority: props.project.priority,
    start_date: props.project.start_date,
    end_date: props.project.end_date,
    budget: props.project.budget ? props.project.budget.toString() : ''
});

// Guardar datos originales para detectar cambios
onMounted(() => {
    originalData.value = {
        name: props.project.name,
        description: props.project.description,
        status: props.project.status,
        priority: props.project.priority,
        start_date: props.project.start_date,
        end_date: props.project.end_date,
        budget: props.project.budget ? props.project.budget.toString() : ''
    };
});

// Función para enviar el formulario
const updateProject = () => {
    form.put(`/projects/${props.project.id}`, {
        onSuccess: () => {
            // Redirección automática después de actualizar
        }
    });
};

// Función para eliminar proyecto
const deleteProject = () => {
    form.delete(`/projects/${props.project.id}`, {
        onSuccess: () => {
            // Redirección automática después de eliminar
        }
    });
};

// Función para cancelar y volver
const cancel = () => {
    if (hasChanges.value) {
        if (confirm('Tienes cambios sin guardar. ¿Estás seguro de que quieres salir?')) {
            window.history.back();
        }
    } else {
        window.history.back();
    }
};

// Detectar cambios en el formulario
const hasChanges = computed(() => {
    return Object.keys(originalData.value).some(key => {
        return form[key] !== originalData.value[key];
    });
});

// Validación de fechas
const dateValidation = computed(() => {
    if (!form.start_date || !form.end_date) return { valid: true, message: '' };

    const startDate = new Date(form.start_date);
    const endDate = new Date(form.end_date);

    // Verificar que la fecha de fin sea posterior a la de inicio
    if (endDate <= startDate) {
        return { valid: false, message: 'La fecha de fin debe ser posterior a la fecha de inicio' };
    }

    return { valid: true, message: '' };
});

// Validación del presupuesto
const budgetValidation = computed(() => {
    if (!form.budget) return { valid: true, message: '' };

    const budget = parseFloat(form.budget);
    if (isNaN(budget) || budget <= 0) {
        return { valid: false, message: 'El presupuesto debe ser un número positivo' };
    }

    return { valid: true, message: '' };
});

// Verificar si el formulario es válido
const isFormValid = computed(() => {
    return form.name &&
           form.description &&
           dateValidation.value.valid &&
           budgetValidation.value.valid &&
           !form.processing;
});

// Función para formatear el presupuesto mientras se escribe (formato colombiano)
const formatBudget = () => {
    if (form.budget) {
        // Remover caracteres no numéricos
        let value = form.budget.toString().replace(/[^\d]/g, '');

        // Formatear con separadores de miles
        if (value) {
            const formattedValue = parseInt(value).toLocaleString('es-CO');
            form.budget = formattedValue;
        }
    }
};// Función para obtener el color del estado
const getStatusColor = (status) => {
    const colors = {
        'planning': 'bg-yellow-500',
        'active': 'bg-green-500',
        'on_hold': 'bg-orange-500',
        'completed': 'bg-blue-500',
        'cancelled': 'bg-red-500'
    };
    return colors[status] || 'bg-gray-500';
};

// Función para obtener fecha mínima para fecha fin (día después de fecha inicio)
const minEndDate = computed(() => {
    if (!form.start_date) return '';

    const startDate = new Date(form.start_date);
    startDate.setDate(startDate.getDate() + 1);
    return startDate.toISOString().split('T')[0];
});

// Calcular si el proyecto está actualmente activo
const isProjectActive = computed(() => {
    return props.project.status === 'active';
});

// Calcular el tiempo desde creación
const projectAge = computed(() => {
    const createdDate = new Date(props.project.created_at);
    const today = new Date();
    const diffTime = Math.abs(today - createdDate);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 1) return '1 día';
    if (diffDays < 30) return `${diffDays} días`;
    if (diffDays < 365) return `${Math.floor(diffDays / 30)} meses`;
    return `${Math.floor(diffDays / 365)} años`;
});
</script>

<template>
    <AppLayout :title="`Editar: ${project.name}`">
        <Head :title="`Editar: ${project.name}`" />

        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Encabezado -->
                <div class="glass-card p-6 border border-white/20 rounded-xl mb-8">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-2">
                                <h1 class="text-3xl font-bold text-white">Editar Proyecto</h1>
                                <span :class="getStatusColor(project.status)" class="px-3 py-1 rounded-full text-white text-sm font-medium">
                                    {{ project.status === 'planning' ? 'Planificación' :
                                       project.status === 'active' ? 'Activo' :
                                       project.status === 'on_hold' ? 'En Pausa' :
                                       project.status === 'completed' ? 'Completado' : 'Cancelado' }}
                                </span>
                            </div>

                            <p class="text-white/60">
                                Creado {{ projectAge }} •
                                <span v-if="hasChanges" class="text-yellow-400">Cambios sin guardar</span>
                                <span v-else class="text-green-400">Sin cambios</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <Link :href="`/projects/${project.id}`">
                                <SecondaryButton>
                                    Ver Proyecto
                                </SecondaryButton>
                            </Link>

                            <SecondaryButton @click="cancel">
                                Cancelar
                            </SecondaryButton>

                            <PrimaryButton
                                @click="updateProject"
                                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid || !hasChanges }"
                                :disabled="!isFormValid || !hasChanges"
                            >
                                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Formulario principal -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Columna principal - Información básica -->
                    <div class="lg:col-span-2 space-y-6">

                        <!-- Información del proyecto -->
                        <FormSection>
                            <template #title>
                                Información del Proyecto
                            </template>

                            <template #description>
                                Actualiza la información básica de tu proyecto.
                            </template>

                            <template #form>
                                <div class="space-y-6">
                                    <!-- Nombre del proyecto -->
                                    <div>
                                        <InputLabel for="name" value="Nombre del Proyecto *" />
                                        <TextInput
                                            id="name"
                                            v-model="form.name"
                                            type="text"
                                            class="mt-1 block w-full"
                                            placeholder="Ej: Rediseño de la web corporativa"
                                            maxlength="255"
                                        />
                                        <InputError :message="form.errors.name" class="mt-2" />

                                        <!-- Contador de caracteres -->
                                        <div class="text-right text-xs text-white/40 mt-1">
                                            {{ form.name.length }}/255 caracteres
                                        </div>
                                    </div>

                                    <!-- Descripción -->
                                    <div>
                                        <InputLabel for="description" value="Descripción *" />
                                        <textarea
                                            id="description"
                                            v-model="form.description"
                                            rows="4"
                                            class="mt-1 block w-full px-3 py-2 glass-input rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            placeholder="Describe los objetivos, alcance y detalles importantes del proyecto..."
                                            maxlength="1000"
                                        ></textarea>
                                        <InputError :message="form.errors.description" class="mt-2" />

                                        <!-- Contador de caracteres -->
                                        <div class="text-right text-xs text-white/40 mt-1">
                                            {{ form.description.length }}/1000 caracteres
                                        </div>
                                    </div>

                                    <!-- Estado y Prioridad -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <InputLabel for="status" value="Estado del Proyecto" />
                                            <select
                                                id="status"
                                                v-model="form.status"
                                                class="mt-1 block w-full px-3 py-2 glass-input rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            >
                                                <option value="planning">🎯 Planificación</option>
                                                <option value="active">🚀 Activo</option>
                                                <option value="on_hold">⏸️ En Pausa</option>
                                                <option value="completed">✅ Completado</option>
                                                <option value="cancelled">❌ Cancelado</option>
                                            </select>
                                            <InputError :message="form.errors.status" class="mt-2" />

                                            <!-- Advertencia para cambios de estado críticos -->
                                            <div v-if="form.status === 'cancelled' && project.status !== 'cancelled'" class="mt-2 p-2 bg-red-500/20 border border-red-500/30 rounded text-red-300 text-xs">
                                                ⚠️ Cancelar el proyecto ocultará las tareas activas
                                            </div>

                                            <div v-if="form.status === 'completed' && project.status !== 'completed'" class="mt-2 p-2 bg-green-500/20 border border-green-500/30 rounded text-green-300 text-xs">
                                                ✅ Marcar como completado finalizará todas las tareas pendientes
                                            </div>
                                        </div>

                                        <div>
                                            <InputLabel for="priority" value="Prioridad" />
                                            <select
                                                id="priority"
                                                v-model="form.priority"
                                                class="mt-1 block w-full px-3 py-2 glass-input rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                                            >
                                                <option value="low">🔵 Baja</option>
                                                <option value="medium">🟡 Media</option>
                                                <option value="high">🟠 Alta</option>
                                                <option value="critical">🔴 Crítica</option>
                                            </select>
                                            <InputError :message="form.errors.priority" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </FormSection>

                        <!-- Cronograma -->
                        <FormSection>
                            <template #title>
                                Cronograma
                            </template>

                            <template #description>
                                Ajusta las fechas de inicio y finalización del proyecto.
                            </template>

                            <template #form>
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Fecha de inicio -->
                                        <div>
                                            <InputLabel for="start_date" value="Fecha de Inicio" />
                                            <TextInput
                                                id="start_date"
                                                v-model="form.start_date"
                                                type="date"
                                                class="mt-1 block w-full"
                                            />
                                            <InputError :message="form.errors.start_date" class="mt-2" />
                                        </div>

                                        <!-- Fecha de fin -->
                                        <div>
                                            <InputLabel for="end_date" value="Fecha de Finalización" />
                                            <TextInput
                                                id="end_date"
                                                v-model="form.end_date"
                                                type="date"
                                                class="mt-1 block w-full"
                                                :min="minEndDate"
                                            />
                                            <InputError :message="form.errors.end_date" class="mt-2" />
                                        </div>
                                    </div>

                                    <!-- Validación de fechas -->
                                    <div v-if="!dateValidation.valid" class="p-3 bg-red-500/20 border border-red-500/30 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                            </svg>
                                            <span class="text-red-300 text-sm">{{ dateValidation.message }}</span>
                                        </div>
                                    </div>

                                    <!-- Duración calculada -->
                                    <div v-if="form.start_date && form.end_date && dateValidation.valid" class="p-3 bg-green-500/20 border border-green-500/30 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="text-green-300 text-sm">
                                                Duración: {{ Math.ceil((new Date(form.end_date) - new Date(form.start_date)) / (1000 * 60 * 60 * 24)) }} días
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </FormSection>
                    </div>

                    <!-- Columna lateral - Información adicional -->
                    <div class="space-y-6">

                        <!-- Presupuesto -->
                        <div class="glass-card p-6 border border-white/20 rounded-xl">
                            <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                Presupuesto
                            </h3>

                            <div>
                                <InputLabel for="budget" value="Presupuesto Estimado (COP)" class="text-sm font-semibold text-white/90" />
                                <div class="relative mt-2">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-white/60 text-sm">$</span>
                                    <TextInput
                                        id="budget"
                                        v-model="form.budget"
                                        type="text"
                                        class="pl-7 w-full h-12 text-base"
                                        placeholder="1.000.000"
                                        @input="formatBudget"
                                    />
                                </div>
                                <InputError :message="form.errors.budget" class="mt-2" />

                                <!-- Validación del presupuesto -->
                                <div v-if="!budgetValidation.valid" class="mt-2 p-2 bg-red-500/20 border border-red-500/30 rounded text-red-300 text-xs">
                                    {{ budgetValidation.message }}
                                </div>

                                <!-- Comparación con presupuesto original -->
                                <div v-if="form.budget && budgetValidation.valid && project.budget" class="mt-2 space-y-1">
                                    <div class="text-xs text-white/60">
                                        Original: {{ new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(project.budget) }}
                                    </div>
                                    <div class="text-xs text-white/60">
                                        Nuevo: {{ new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(parseFloat(form.budget.toString().replace(/[.,]/g, ''))) }}
                                    </div>
                                    <div v-if="parseFloat(form.budget) !== project.budget" class="text-xs font-medium"
                                         :class="parseFloat(form.budget) > project.budget ? 'text-red-400' : 'text-green-400'">
                                        {{ parseFloat(form.budget) > project.budget ? '↗️ Incremento:' : '↘️ Reducción:' }}
                                        {{ new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(Math.abs(parseFloat(form.budget.toString().replace(/[.,]/g, '')) - project.budget)) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resumen de cambios -->
                        <div class="glass-card p-6 border border-white/20 rounded-xl">
                            <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Cambios Detectados
                            </h3>

                            <div v-if="!hasChanges" class="text-center py-4">
                                <div class="text-green-400 text-sm">✅ Sin cambios pendientes</div>
                            </div>

                            <div v-else class="space-y-3 text-sm">
                                <div v-if="form.name !== originalData.name" class="p-2 bg-yellow-500/10 rounded border-l-2 border-yellow-500">
                                    <div class="text-yellow-400 font-medium">Nombre</div>
                                    <div class="text-white/60 text-xs">{{ originalData.name }}</div>
                                    <div class="text-white text-xs">→ {{ form.name }}</div>
                                </div>

                                <div v-if="form.status !== originalData.status" class="p-2 bg-blue-500/10 rounded border-l-2 border-blue-500">
                                    <div class="text-blue-400 font-medium">Estado</div>
                                    <div class="text-white/60 text-xs">{{ originalData.status }}</div>
                                    <div class="text-white text-xs">→ {{ form.status }}</div>
                                </div>

                                <div v-if="form.priority !== originalData.priority" class="p-2 bg-purple-500/10 rounded border-l-2 border-purple-500">
                                    <div class="text-purple-400 font-medium">Prioridad</div>
                                    <div class="text-white/60 text-xs">{{ originalData.priority }}</div>
                                    <div class="text-white text-xs">→ {{ form.priority }}</div>
                                </div>

                                <div v-if="form.budget !== originalData.budget" class="p-2 bg-green-500/10 rounded border-l-2 border-green-500">
                                    <div class="text-green-400 font-medium">Presupuesto</div>
                                    <div class="text-white/60 text-xs">{{ originalData.budget ? new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(originalData.budget) : 'Sin definir' }}</div>
                                    <div class="text-white text-xs">→ {{ form.budget ? new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(parseFloat(form.budget.toString().replace(/[.,]/g, ''))) : 'Sin definir' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Información del proyecto -->
                        <div class="glass-card p-6 border border-white/20 rounded-xl">
                            <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Información
                            </h3>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-white/60">ID:</span>
                                    <span class="text-white font-mono">#{{ project.id }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-white/60">Propietario:</span>
                                    <span class="text-white">{{ project.owner_name }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-white/60">Creado:</span>
                                    <span class="text-white">{{ projectAge }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-white/60">Estado:</span>
                                    <span :class="getStatusColor(project.status)" class="px-2 py-1 rounded text-white text-xs">
                                        {{ project.status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Zona peligrosa -->
                        <div class="glass-card p-6 border border-red-500/30 rounded-xl bg-red-500/5">
                            <h3 class="text-lg font-semibold text-red-400 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                Zona Peligrosa
                            </h3>

                            <p class="text-white/60 text-sm mb-4">
                                Esta acción eliminará permanentemente el proyecto y todas sus tareas asociadas.
                            </p>

                            <DangerButton @click="showDeleteModal = true" class="w-full">
                                Eliminar Proyecto
                            </DangerButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de confirmación para eliminar -->
        <DialogModal :show="showDeleteModal" @close="showDeleteModal = false">
            <template #title>
                Eliminar Proyecto
            </template>

            <template #content>
                <div class="space-y-4">
                    <p class="text-white/80">
                        ¿Estás seguro de que quieres eliminar el proyecto <strong class="text-white">"{{ project.name }}"</strong>?
                    </p>

                    <div class="p-4 bg-red-500/20 border border-red-500/30 rounded-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <div>
                                <h4 class="text-red-300 font-medium">Esta acción es irreversible</h4>
                                <ul class="text-red-200 text-sm mt-2 space-y-1">
                                    <li>• Se eliminarán todas las tareas del proyecto</li>
                                    <li>• Se perderán todos los comentarios y archivos</li>
                                    <li>• Los miembros del equipo perderán acceso</li>
                                    <li>• No se podrá recuperar la información</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <p class="text-white/60 text-sm">
                        Escribe <code class="bg-white/10 px-1 rounded">{{ project.name }}</code> para confirmar:
                    </p>

                    <TextInput
                        v-model="confirmDeleteText"
                        class="w-full"
                        placeholder="Nombre del proyecto"
                    />
                </div>
            </template>

            <template #footer>
                <SecondaryButton @click="showDeleteModal = false">
                    Cancelar
                </SecondaryButton>

                <DangerButton
                    class="ml-3"
                    @click="deleteProject"
                    :class="{ 'opacity-25': form.processing || confirmDeleteText !== project.name }"
                    :disabled="form.processing || confirmDeleteText !== project.name"
                >
                    {{ form.processing ? 'Eliminando...' : 'Eliminar Proyecto' }}
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>

<script>
// Datos reactivos adicionales para el modal
export default {
    data() {
        return {
            confirmDeleteText: ''
        }
    }
}
</script>
