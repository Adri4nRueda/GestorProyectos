<!-- Componente de Input para Moneda Colombiana -->
<template>
    <div class="relative">
        <label v-if="label" :for="id" class="input-label-enhanced">
            {{ label }}
            <span v-if="required" class="text-red-400 ml-1">*</span>
        </label>

        <div class="relative mt-2">
            <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white/60 text-base font-medium">
                $
            </span>
            <input
                :id="id"
                :value="displayValue"
                @input="handleInput"
                @blur="handleBlur"
                @focus="handleFocus"
                type="text"
                :placeholder="placeholder"
                :disabled="disabled"
                :class="[
                    'w-full h-12 pl-8 pr-4 glass-input rounded-lg text-white text-base font-medium',
                    'focus:outline-none transition-all duration-300',
                    disabled ? 'opacity-50 cursor-not-allowed' : '',
                    errorMessage ? 'border-red-400 focus:border-red-400 focus:ring-red-400/20' : ''
                ]"
            />
        </div>

        <!-- Mensaje de error -->
        <div v-if="errorMessage" class="mt-2 text-red-400 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            {{ errorMessage }}
        </div>

        <!-- Información de ayuda -->
        <div v-if="helpText" class="mt-2 text-white/60 text-sm">
            {{ helpText }}
        </div>

        <!-- Vista previa del formato -->
        <div v-if="showPreview && numericValue > 0" class="mt-2 text-white/70 text-sm">
            <span class="inline-flex items-center gap-1">
                <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ formattedCurrency }}
            </span>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';

// Props
const props = defineProps({
    id: String,
    label: String,
    modelValue: [String, Number],
    placeholder: {
        type: String,
        default: '1.000.000'
    },
    required: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    },
    errorMessage: String,
    helpText: String,
    showPreview: {
        type: Boolean,
        default: true
    },
    maxValue: {
        type: Number,
        default: 999999999999 // 999 mil millones
    }
});

// Emits
const emit = defineEmits(['update:modelValue']);

// Estado interno
const isFocused = ref(false);

// Valor numérico limpio
const numericValue = computed(() => {
    if (!props.modelValue) return 0;
    const cleanValue = props.modelValue.toString().replace(/[^\d]/g, '');
    return parseInt(cleanValue) || 0;
});

// Valor formateado para mostrar
const displayValue = computed(() => {
    if (!props.modelValue) return '';

    if (isFocused.value) {
        // Durante el foco, mostrar solo números
        return numericValue.value.toString();
    } else {
        // Fuera del foco, mostrar formateado
        return numericValue.value.toLocaleString('es-CO');
    }
});

// Formato de moneda completo
const formattedCurrency = computed(() => {
    if (numericValue.value === 0) return '';

    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(numericValue.value);
});

// Manejar input
const handleInput = (event) => {
    let value = event.target.value;

    // Remover caracteres no numéricos
    value = value.replace(/[^\d]/g, '');

    // Aplicar límite máximo
    const numberValue = parseInt(value) || 0;
    if (numberValue > props.maxValue) {
        value = props.maxValue.toString();
    }

    emit('update:modelValue', value);
};

// Manejar focus
const handleFocus = () => {
    isFocused.value = true;
};

// Manejar blur
const handleBlur = () => {
    isFocused.value = false;
};

// Watch para cambios externos
watch(() => props.modelValue, (newValue) => {
    if (newValue && typeof newValue === 'string' && newValue.includes('.')) {
        // Si viene con separadores, limpiar
        const cleanValue = newValue.replace(/[^\d]/g, '');
        emit('update:modelValue', cleanValue);
    }
});
</script>

<style scoped>
/* Estilos específicos para el componente */
.input-label-enhanced {
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    font-size: 14px;
    letter-spacing: 0.025em;
}
</style>
