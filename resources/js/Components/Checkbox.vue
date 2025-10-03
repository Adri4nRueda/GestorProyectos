<script setup>
import { computed } from 'vue';

const emit = defineEmits(['update:checked']);

const props = defineProps({
    checked: {
        type: [Array, Boolean],
        default: false,
    },
    value: {
        type: String,
        default: null,
    },
});

const proxyChecked = computed({
    get() {
        return props.checked;
    },

    set(val) {
        emit('update:checked', val);
    },
});
</script>


<template>
    <input
        v-model="proxyChecked"
        type="checkbox"
        :value="value"
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 auth-checkbox"
    >
</template>

<style>
/* Estilos específicos para checkboxes en páginas de autenticación */
.auth-checkbox {
    background-color: rgba(255, 255, 255, 0.1) !important;
    border: 2px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 0.375rem !important;
    width: 1rem !important;
    height: 1rem !important;
}

.auth-checkbox:checked {
    background-color: #FF2D20 !important;
    border-color: #FF2D20 !important;
    background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='m13.854 3.646-7-7a.5.5 0 0 0-.708 0l-3.5 3.5a.5.5 0 0 0 0 .708L6.5 4.707l6.646-6.647a.5.5 0 0 1 .708.708L7 5.293 2.854 1.146a.5.5 0 1 0-.708.708l4.5 4.5a.5.5 0 0 0 .708 0l7-7z'/%3e%3c/svg%3e") !important;
}

.auth-checkbox:focus {
    box-shadow: 0 0 0 2px rgba(255, 45, 32, 0.2) !important;
    outline: none !important;
}

.auth-checkbox:hover {
    background-color: rgba(255, 255, 255, 0.15) !important;
    border-color: rgba(255, 255, 255, 0.3) !important;
}
</style>
