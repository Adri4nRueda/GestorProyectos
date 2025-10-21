<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import CurrencyInput from '@/Components/CurrencyInput.vue';

// Formulario para crear proyecto
const form = useForm({
    name: '',
    description: '',
    status: 'planning',
    priority: 'medium',
    start_date: '',
    end_date: '',
    budget: ''
});

// Función para enviar el formulario
const createProject = () => {
    form.post('/projects', {
        onSuccess: () => {
            // Redirección automática después de crear
        }
    });
};

// Función para cancelar y volver
const cancel = () => {
    window.history.back();
};

// Validación de fechas
const dateValidation = computed(() => {
    if (!form.start_date || !form.end_date) return { valid: true, message: '' };

    const startDate = new Date(form.start_date);
    const endDate = new Date(form.end_date);
    const today = new Date();

    // Verificar que la fecha de inicio no sea anterior a hoy
    if (startDate < today.setHours(0, 0, 0, 0)) {
        return { valid: false, message: 'La fecha de inicio no puede ser anterior a hoy' };
    }

    // Verificar que la fecha de fin sea posterior a la de inicio
    if (endDate <= startDate) {
        return { valid: false, message: 'La fecha de fin debe ser posterior a la fecha de inicio' };
    }

    return { valid: true, message: '' };
});

// Validación del presupuesto
const budgetValidation = computed(() => {
    if (!form.budget) return { valid: true, message: '' };

    const cleanBudget = form.budget.toString().replace(/[.,]/g, '');
    const budget = parseInt(cleanBudget);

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

// Obtener fecha mínima (hoy)
const minDate = computed(() => {
    const today = new Date();
    return today.toISOString().split('T')[0];
});

// Obtener fecha mínima para fecha fin (día después de fecha inicio)
const minEndDate = computed(() => {
    if (!form.start_date) return minDate.value;

    const startDate = new Date(form.start_date);
    startDate.setDate(startDate.getDate() + 1);
    return startDate.toISOString().split('T')[0];
});
</script>

<template>
    <AppLayout title="Crear Proyecto">
        <Head title="Crear Proyecto" />

        <div class="py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Encabezado -->
                <div class="glass rounded-2xl p-8 mb-8 border border-white/10 shadow-2xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-bold text-white">Crear Nuevo Proyecto</h1>
                            <p class="text-white/70 mt-3 text-lg">Define los detalles de tu nuevo proyecto</p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <SecondaryButton @click="cancel" class="px-8 py-4 text-lg">
                                Cancelar
                            </SecondaryButton>

                            <PrimaryButton
                                @click="createProject"
                                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                                :disabled="!isFormValid"
                                class="px-8 py-4 text-lg"
                            >
                                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ form.processing ? 'Creando...' : 'Crear Proyecto' }}
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- Formulario principal -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Columna principal - Información básica -->
                    <div class="xl:col-span-2 space-y-8">
                        <!-- Información del proyecto -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    Información del Proyecto
                                </h2>
                                <p class="text-white/60 mt-2 text-lg">Proporciona la información básica de tu proyecto.</p>
                            </div>

                            <div class="space-y-8">
                                <!-- Nombre del proyecto -->
                                <div>
                                    <InputLabel for="name" value="Nombre del Proyecto *" class="text-lg font-semibold text-white/90 mb-3" />
                                    <TextInput
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="block w-full h-16 text-lg px-6 glass rounded-xl border border-white/20 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition-all"
                                        placeholder="Ej: Sistema de Gestión Empresarial"
                                        maxlength="255"
                                    />
                                    <InputError :message="form.errors.name" class="mt-3" />
                                    
                                    <!-- Contador de caracteres -->
                                    <div class="text-right text-sm text-white/50 mt-2">
                                        {{ form.name.length }}/255 caracteres
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div>
                                    <InputLabel for="description" value="Descripción *" class="text-lg font-semibold text-white/90 mb-3" />
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        rows="6"
                                        class="block w-full px-6 py-4 glass rounded-xl text-white text-lg placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none border border-white/20 transition-all"
                                        placeholder="Describe los objetivos, alcance, metodología y entregables del proyecto..."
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
                                        <InputLabel for="status" value="Estado Inicial" class="text-lg font-semibold text-white/90 mb-3" />
                                        <select
                                            id="status"
                                            v-model="form.status"
                                            class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 border border-white/20 transition-all"
                                        >
                                            <option value="planning">🎯 Planificación</option>
                                            <option value="active">🚀 Activo</option>
                                            <option value="on_hold">⏸️ En Pausa</option>
                                        </select>
                                        <InputError :message="form.errors.status" class="mt-3" />
                                    </div>

                                    <div>
                                        <InputLabel for="priority" value="Prioridad" class="text-lg font-semibold text-white/90 mb-3" />
                                        <select
                                            id="priority"
                                            v-model="form.priority"
                                            class="block w-full h-16 px-6 glass rounded-xl text-white text-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 border border-white/20 transition-all"
                                        >
                                            <option value="low">🔵 Baja</option>
                                            <option value="medium">🟡 Media</option>
                                            <option value="high">🟠 Alta</option>
                                            <option value="critical">🔴 Crítica</option>
                                        </select>
                                        <InputError :message="form.errors.priority" class="mt-3" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cronograma -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    Cronograma
                                </h2>
                                <p class="text-white/60 mt-2 text-lg">Define las fechas de inicio y finalización del proyecto.</p>
                            </div>

                            <div class="space-y-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Fecha de inicio -->
                                    <div>
                                        <InputLabel for="start_date" value="Fecha de Inicio" class="text-lg font-semibold text-white/90 mb-3" />
                                        <TextInput
                                            id="start_date"
                                            v-model="form.start_date"
                                            type="date"
                                            class="block w-full h-16 px-6 text-lg glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                            :min="minDate"
                                        />
                                        <InputError :message="form.errors.start_date" class="mt-3" />
                                    </div>

                                    <!-- Fecha de fin -->
                                    <div>
                                        <InputLabel for="end_date" value="Fecha de Finalización" class="text-lg font-semibold text-white/90 mb-3" />
                                        <TextInput
                                            id="end_date"
                                            v-model="form.end_date"
                                            type="date"
                                            class="block w-full h-16 px-6 text-lg glass rounded-xl border border-white/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                            :min="minEndDate"
                                        />
                                        <InputError :message="form.errors.end_date" class="mt-3" />
                                    </div>
                                </div>

                                <!-- Validación de fechas -->
                                <div v-if="!dateValidation.valid" class="p-4 bg-red-500/20 border border-red-500/30 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                        <span class="text-red-300">{{ dateValidation.message }}</span>
                                    </div>
                                </div>

                                <!-- Duración calculada -->
                                <div v-if="form.start_date && form.end_date && dateValidation.valid" class="p-4 bg-green-500/20 border border-green-500/30 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="text-green-300 text-lg">
                                            Duración estimada: {{ Math.ceil((new Date(form.end_date) - new Date(form.start_date)) / (1000 * 60 * 60 * 24)) }} días
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna lateral - Información adicional -->
                    <div class="space-y-8">
                        <!-- Presupuesto -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                </div>
                                Presupuesto
                            </h3>

                            <CurrencyInput
                                id="budget"
                                v-model="form.budget"
                                label="Presupuesto Estimado"
                                placeholder="10.000.000"
                                :error-message="form.errors.budget || (!budgetValidation.valid ? budgetValidation.message : '')"
                                help-text="Ingresa el presupuesto estimado en pesos colombianos (COP)"
                                :max-value="999999999999"
                            />
                        </div>

                        <!-- Resumen del proyecto -->
                        <div class="glass rounded-2xl p-8 border border-white/10 shadow-2xl">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                Resumen
                            </h3>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-white/70">Estado:</span>
                                    <span class="text-white font-medium">
                                        {{ form.status === 'planning' ? '🎯 Planificación' :
                                           form.status === 'active' ? '🚀 Activo' : '⏸️ En Pausa' }}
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

                                <div v-if="form.start_date" class="flex justify-between items-center">
                                    <span class="text-white/70">Inicio:</span>
                                    <span class="text-white font-medium">{{ new Date(form.start_date).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div v-if="form.end_date" class="flex justify-between items-center">
                                    <span class="text-white/70">Fin:</span>
                                    <span class="text-white font-medium">{{ new Date(form.end_date).toLocaleDateString('es-ES') }}</span>
                                </div>

                                <div v-if="form.budget && budgetValidation.valid" class="flex justify-between items-center">
                                    <span class="text-white/70">Presupuesto:</span>
                                    <span class="text-green-400 font-bold">
                                        {{ new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(parseFloat(form.budget.toString().replace(/[.,]/g, ''))) }}
                                    </span>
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
                                    <span class="text-green-400 mt-1">•</span>
                                    Usa nombres descriptivos para facilitar la búsqueda
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-blue-400 mt-1">•</span>
                                    Define fechas realistas considerando la complejidad
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-purple-400 mt-1">•</span>
                                    El presupuesto te ayudará a hacer seguimiento de costos
                                </p>
                                <p class="flex items-start gap-2">
                                    <span class="text-orange-400 mt-1">•</span>
                                    Puedes cambiar el estado posteriormente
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
</style>