<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

// Props
const props = defineProps({
    task: Object,
    users: Array
});

// Formulario para editar tarea
const form = useForm({
    title: props.task.title || '',
    description: props.task.description || '',
    status: props.task.status || 'pending',
    priority: props.task.priority || 'medium',
    assigned_to: props.task.assigned_to || '',
    due_date: props.task.due_date || '',
    estimated_hours: props.task.estimated_hours || '',
    actual_hours: props.task.actual_hours || ''
});

// Función para actualizar la tarea
const updateTask = () => {
    form.put(route('tasks.update', props.task.id), {
        onSuccess: () => {
            // Redirección automática después de actualizar
        }
    });
};

// Función para eliminar la tarea
const deleteTask = () => {
    if (confirm('¿Estás seguro de que deseas eliminar esta tarea? Esta acción no se puede deshacer.')) {
        form.delete(route('tasks.destroy', props.task.id));
    }
};

// Función para cancelar y volver
const cancel = () => {
    window.history.back();
};

// Verificar si el formulario es válido
const isFormValid = computed(() => {
    return form.title &&
           form.description &&
           !form.processing;
});

// Obtener fecha mínima (hoy)
const minDate = computed(() => {
    const today = new Date();
    return today.toISOString().split('T')[0];
});
</script>

<template>
    <AppLayout title="Editar Tarea">
        <Head :title="`Editar: ${task.title}`" />

        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Encabezado -->
                <div class="glass rounded-2xl p-8 mb-8 border border-white/10 shadow-2xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold text-white">Editar Tarea</h1>
                            <p class="text-white/70 mt-3 text-lg">
                                Modificando tarea del proyecto
                                <span class="text-blue-400 font-medium">
                                    "{{ task.project_name }}"
                                </span>
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <DangerButton @click="deleteTask" class="px-6 py-3">
                                Eliminar
                            </DangerButton>

                            <SecondaryButton @click="cancel" class="px-8 py-4 text-lg">
                                Cancelar
                            </SecondaryButton>

                            <PrimaryButton
                                @click="updateTask"
                                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                                :disabled="!isFormValid"
                                class="px-8 py-4 text-lg"
                            >
                                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ form.processing ? 'Actualizando...' : 'Actualizar Tarea' }}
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </div>
                                    Información de la Tarea
                                </h2>
                                <p class="text-white/60 mt-2 text-lg">Modifica los detalles de la tarea.</p>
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

                                <!-- Estado y Prioridad -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div>
                                        <InputLabel for="status" value="Estado" class="text-lg font-semibold text-white/90 mb-3" />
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
                                            <option v-for="user in users" :key="user.id" :value="user.id">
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

                                <!-- Horas estimadas y reales -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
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
                                    </div>

                                    <div>
                                        <InputLabel for="actual_hours" value="Horas Reales" class="text-lg font-semibold text-white/90 mb-3" />
                                        <TextInput
                                            id="actual_hours"
                                            v-model="form.actual_hours"
                                            type="number"
                                            min="0"
                                            max="1000"
                                            class="block w-full h-16 text-lg px-6 glass rounded-xl border border-white/20 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition-all"
                                            placeholder="Ej: 6"
                                        />
                                        <InputError :message="form.errors.actual_hours" class="mt-3" />
                                        <p class="text-white/50 text-sm mt-2">Tiempo real invertido en la tarea</p>
                                    </div>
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
                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Proyecto:</span>
                                    <span class="text-blue-400 font-medium">{{ task.project_name }}</span>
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
                                        {{ users.find(u => u.id == form.assigned_to)?.name || 'Usuario' }}
                                    </span>
                                </div>

                                <div v-if="form.due_date" class="flex justify-between items-center">
                                    <span class="text-white/70">Fecha límite:</span>
                                    <span class="text-white font-medium">{{ new Date(form.due_date).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div v-if="form.estimated_hours || form.actual_hours" class="space-y-2">
                                    <div v-if="form.estimated_hours" class="flex justify-between items-center">
                                        <span class="text-white/70">Horas estimadas:</span>
                                        <span class="text-cyan-400 font-medium">{{ form.estimated_hours }}h</span>
                                    </div>

                                    <div v-if="form.actual_hours" class="flex justify-between items-center">
                                        <span class="text-white/70">Horas reales:</span>
                                        <span class="text-purple-400 font-medium">{{ form.actual_hours }}h</span>
                                    </div>

                                    <div v-if="form.estimated_hours && form.actual_hours" class="pt-2 border-t border-white/10">
                                        <div class="flex justify-between items-center">
                                            <span class="text-white/70">Desviación:</span>
                                            <span :class="form.actual_hours <= form.estimated_hours ? 'text-green-400' : 'text-red-400'" class="font-medium">
                                                {{ form.actual_hours > form.estimated_hours ? '+' : '' }}{{ form.actual_hours - form.estimated_hours }}h
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                Información
                            </h3>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">ID:</span>
                                    <span class="text-white/90 font-mono">#{{ task.id }}</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Creada:</span>
                                    <span class="text-white/90">{{ new Date(task.created_at).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Actualizada:</span>
                                    <span class="text-white/90">{{ new Date(task.updated_at).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div v-if="task.completed_at" class="flex justify-between items-center">
                                    <span class="text-white/70">Completada:</span>
                                    <span class="text-green-400">{{ new Date(task.completed_at).toLocaleDateString('es-ES') }}</span>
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
