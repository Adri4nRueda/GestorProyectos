<script setup>
defineProps({
    message: String,
});
</script>

<template>
    <div v-show="message">
        <p class="text-sm text-red-600 auth-error">
            {{ message }}
        </p>
    </div>
</template>

<style>
/* Estilos específicos para mensajes de error en páginas de autenticación */
.auth-error {
    color: #ff6b7a !important;
    background-color: rgba(255, 107, 122, 0.1) !important;
    padding: 0.5rem !important;
    border-radius: 0.375rem !important;
    border-left: 3px solid #ff6b7a !important;
    margin-top: 0.5rem !important;
    font-weight: 500 !important;
}
</style>
