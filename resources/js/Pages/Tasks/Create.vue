<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const page = usePage();

// Props pasadas desde el backend
const props = defineProps({
    projects: Array,
    project: Object,
    users: Array
});

// Debug para verificar que los datos llegan correctamente
console.log('Props recibidas en Create:', {
    projects: props.projects,
    project: props.project,
    users: props.users
});

// Formulario para crear tarea
const form = useForm({
    project_id: props.project?.id || '',
    title: '',
    description: '',
    status: 'pending',
    priority: 'medium',
    assigned_to: '',
    due_date: '',
    estimated_hours: ''
});

// Función para enviar el formulario
const createTask = () => {
    console.log('Datos del formulario:', form.data());
    console.log('Formulario válido:', isFormValid.value);
    console.log('Proyectos disponibles:', props.projects);

    if (!isFormValid.value) {
        console.log('Formulario no válido, no se enviará');
        return;
    }

    form.post(route('tasks.store'), {
        onSuccess: (response) => {
            console.log('Tarea creada exitosamente:', response);
        },
        onError: (errors) => {
            console.log('Errores de validación:', errors);
        },
        onFinish: () => {
            console.log('Proceso finalizado');
        }
    });
};

// Función para cancelar y volver
const cancel = () => {
    window.history.back();
};

// Verificar si el formulario es válido
const isFormValid = computed(() => {
    const valid = form.title &&
           form.description &&
           form.project_id &&
           !form.processing;

    console.log('Validación del formulario:', {
        title: form.title,
        description: form.description,
        project_id: form.project_id,
        processing: form.processing,
        valid: valid
    });

    return valid;
});

// Obtener el proyecto seleccionado
const selectedProject = computed(() => {
    return props.projects?.find(p => p.id == form.project_id) || null;
});

// Obtener fecha mínima (hoy)
const minDate = computed(() => {
    const today = new Date();
    return today.toISOString().split('T')[0];
});

// Obtener usuarios disponibles para asignar
const availableUsers = computed(() => {
    return props.users || [];
});
</script>

<template>
    <AppLayout title="Crear Tarea">
        <Head title="Crear Tarea" />

        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Encabezado -->
                <div class="glass rounded-2xl p-8 mb-8 border border-white/10 shadow-2xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold text-white">Crear Nueva Tarea</h1>
                            <p class="text-white/70 mt-3 text-lg">
                                Creando nueva tarea
                                <span v-if="selectedProject" class="text-blue-400 font-medium">
                                    para el proyecto "{{ selectedProject.name }}"
                                </span>
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <SecondaryButton @click="cancel" class="px-8 py-4 text-lg">
                                Cancelar
                            </SecondaryButton>

                            <!-- Botón de prueba temporal -->
                            <button
                                @click="() => console.log('BOTÓN CLICKEADO - TEST')"
                                class="px-4 py-2 bg-red-500 text-white rounded mb-2"
                                type="button"
                            >
                                Test Click
                            </button>

                            <PrimaryButton
                                @click.prevent="createTask"
                                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                                :disabled="!isFormValid"
                                class="px-8 py-4 text-lg"
                                type="button"
                            >
                                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ form.processing ? 'Creando...' : 'Crear Tarea' }}
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Formulario principal -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Columna principal - Información básica -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Información de la tarea -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    Información de la Tarea
                                </h2>
                                <p class="text-white/60 mt-2 text-lg">Define los detalles de la nueva tarea.</p>
                            </div>

                            <div class="space-y-8">
                                <!-- Título de la tarea -->
                                <div>
                                    <InputLabel for="title" value="Título de la Tarea *" class="text-lg font-semibold text-white/90 mb-3" />
                                    <TextInput
                                        id="title"
                                        v-model="form.title"
                                        type="text"
                                        class="block w-full h-16 text-lg px-6 glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                        placeholder="Ej: Implementar sistema de autenticación"
                                        maxlength="255"
                                    />
                                    <InputError :message="form.errors.title" class="mt-3" />

                                    <!-- Contador de caracteres -->
                                    <div class="text-right text-sm text-white/50 mt-2">
                                        {{ form.title.length }}/255 caracteres
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div>
                                    <InputLabel for="description" value="Descripción *" class="text-lg font-semibold text-white/90 mb-3" />
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        rows="6"
                                        class="block w-full px-6 py-4 glass rounded-xl text-white text-lg placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none border border-white/20 transition-all"
                                        placeholder="Describe los requisitos, entregables y criterios de aceptación de la tarea..."
                                        maxlength="1000"
                                    ></textarea>
                                    <InputError :message="form.errors.description" class="mt-3" />

                                    <!-- Contador de caracteres -->
                                    <div class="text-right text-sm text-white/50 mt-2">
                                        {{ form.description.length }}/1000 caracteres
                                    </div>
                                </div>

                                <!-- Selector de Proyecto -->
                                <div>
                                    <InputLabel for="project_id" value="Proyecto *" class="text-lg font-semibold text-white/90 mb-3" />
                                    <select
                                        id="project_id"
                                        v-model="form.project_id"
                                        class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all"
                                        required
                                    >
                                        <option value="">Selecciona un proyecto...</option>
                                        <option v-for="project in projects" :key="project.id" :value="project.id">
                                            {{ project.name }}
                                        </option>
                                    </select>
                                    <InputError :message="form.errors.project_id" class="mt-3" />
                                </div>

                                <!-- Estado y Prioridad -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div>
                                        <InputLabel for="status" value="Estado Inicial" class="text-lg font-semibold text-white/90 mb-3" />
                                        <select
                                            id="status"
                                            v-model="form.status"
                                            class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all"
                                        >
                                            <option value="pending">⏳ Pendiente</option>
                                            <option value="in_progress">🔄 En Progreso</option>
                                            <option value="review">👁️ En Revisión</option>
                                            <option value="completed">✅ Completada</option>
                                        </select>
                                        <InputError :message="form.errors.status" class="mt-3" />
                                    </div>

                                    <div>
                                        <InputLabel for="priority" value="Prioridad" class="text-lg font-semibold text-white/90 mb-3" />
                                        <select
                                            id="priority"
                                            v-model="form.priority"
                                            class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all"
                                        >
                                            <option value="low">🔵 Baja</option>
                                            <option value="medium">🟡 Media</option>
                                            <option value="high">🟠 Alta</option>
                                            <option value="critical">🔴 Crítica</option>
                                        </select>
                                        <InputError :message="form.errors.priority" class="mt-3" />
                                    </div>
                                </div>

                                <!-- Asignación y Fecha límite -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div>
                                        <InputLabel for="assigned_to" value="Asignar a" class="text-lg font-semibold text-white/90 mb-3" />
                                        <select
                                            id="assigned_to"
                                            v-model="form.assigned_to"
                                            class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 border border-white/20 transition-all"
                                        >
                                            <option value="">👤 Sin asignar</option>
                                            <option v-for="user in availableUsers" :key="user.id" :value="user.id">
                                                {{ user.name }}
                                            </option>
                                        </select>
                                        <InputError :message="form.errors.assigned_to" class="mt-3" />
                                    </div>

                                    <div>
                                        <InputLabel for="due_date" value="Fecha Límite" class="text-lg font-semibold text-white/90 mb-3" />
                                        <TextInput
                                            id="due_date"
                                            v-model="form.due_date"
                                            type="date"
                                            class="block w-full h-16 px-6 text-lg glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                            :min="minDate"
                                        />
                                        <InputError :message="form.errors.due_date" class="mt-3" />
                                    </div>
                                </div>

                                <!-- Horas estimadas -->
                                <div>
                                    <InputLabel for="estimated_hours" value="Horas Estimadas" class="text-lg font-semibold text-white/90 mb-3" />
                                    <TextInput
                                        id="estimated_hours"
                                        v-model="form.estimated_hours"
                                        type="number"
                                        min="1"
                                        max="1000"
                                        class="block w-full h-16 text-lg px-6 glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                        placeholder="Ej: 8"
                                    />
                                    <InputError :message="form.errors.estimated_hours" class="mt-3" />
                                    <p class="text-white/50 text-sm mt-2">Tiempo estimado para completar la tarea</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna lateral - Información adicional -->
                    <div class="space-y-8">
                        <!-- Resumen de la tarea -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                Resumen
                            </h3>

                            <div class="space-y-4">
                                <div v-if="selectedProject" class="flex justify-between items-center">
                                    <span class="text-white/70">Proyecto:</span>
                                    <span class="text-blue-400 font-medium">{{ selectedProject.name }}</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Estado:</span>
                                    <span class="text-white font-medium">
                                        {{ form.status === 'pending' ? '⏳ Pendiente' :
                                           form.status === 'in_progress' ? '🔄 En Progreso' :
                                           form.status === 'review' ? '👁️ En Revisión' : '✅ Completada' }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Prioridad:</span>
                                    <span class="text-white font-medium">
                                        {{ form.priority === 'low' ? '🔵 Baja' :
                                           form.priority === 'medium' ? '🟡 Media' :
                                           form.priority === 'high' ? '🟠 Alta' : '🔴 Crítica' }}
                                    </span>
                                </div>

                                <div v-if="form.assigned_to" class="flex justify-between items-center">
                                    <span class="text-white/70">Asignado a:</span>
                                    <span class="text-white font-medium">
                                        {{ users?.find(u => u.id == form.assigned_to)?.name || 'Usuario' }}
                                    </span>
                                </div>

                                <div v-if="form.due_date" class="flex justify-between items-center">
                                    <span class="text-white/70">Fecha límite:</span>
                                    <span class="text-white font-medium">{{ new Date(form.due_date).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div v-if="form.estimated_hours" class="flex justify-between items-center">
                                    <span class="text-white/70">Horas estimadas:</span>
                                    <span class="text-cyan-400 font-medium">{{ form.estimated_hours }}h</span>
                                </div>

                                <!-- Debug del formulario -->
                                <div class="border-t border-white/10 pt-4 mt-4">
                                    <div class="text-xs text-white/50 space-y-1">
                                        <div>Proyectos: {{ projects?.length || 0 }}</div>
                                        <div>Usuarios: {{ users?.length || 0 }}</div>
                                        <div>Válido: {{ isFormValid ? 'Sí' : 'No' }}</div>
                                        <div>Proyecto ID: {{ form.project_id || 'No seleccionado' }}</div>
                                        <div>Procesando: {{ form.processing ? 'Sí' : 'No' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tips -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                    </svg>
                                </div>
                                Consejos
                            </h3>

                            <div class="space-y-3 text-white/70">
                                <p class="flex items-start gap-2">
                                    <span class="text-blue-400 mt-1">•</span>
                                    Usa títulos descriptivos y específicos
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-green-400 mt-1">•</span>
                                    Define criterios de aceptación claros
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-purple-400 mt-1">•</span>
                                    Asigna fechas límite realistas
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-orange-400 mt-1">•</span>
                                    Estima las horas considerando la complejidad
                                </p>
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

/* Mejorar los inputs de fecha en webkit */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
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

input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
    appearance: textfield;
}
</style>
