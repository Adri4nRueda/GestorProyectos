<script setup>
defineProps({
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150 auth-button">
        <slot />
    </button>
</template>

<style>
/* Estilos específicos para botones en páginas de autenticación */
.auth-button {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.9), rgba(88, 28, 135, 0.9)) !important;
    border: 1px solid rgba(139, 92, 246, 0.3) !important;
    border-radius: 0.5rem !important;
    padding: 0.75rem 1.5rem !important;
    font-weight: 600 !important;
    color: white !important;
    box-shadow: 0 4px 15px -3px rgba(139, 92, 246, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1) !important;
    transition: all 0.3s ease !important;
    text-transform: none !important;
    font-size: 0.875rem !important;
    letter-spacing: normal !important;
    backdrop-filter: blur(10px) !important;
}

.auth-button:hover {
    background: linear-gradient(135deg, rgba(139, 92, 246, 1), rgba(88, 28, 135, 1)) !important;
    box-shadow: 0 15px 35px -5px rgba(139, 92, 246, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2) !important;
    transform: translateY(-2px) scale(1.02) !important;
    border-color: rgba(139, 92, 246, 0.5) !important;
}

.auth-button:focus {
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3) !important;
}

.auth-button:disabled {
    opacity: 0.5 !important;
    cursor: not-allowed !important;
    transform: none !important;
}
</style>
