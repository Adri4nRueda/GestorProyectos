<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 backdrop-blur-sm border border-red-500/40 rounded-lg font-semibold text-sm text-white shadow-lg hover:from-red-500 hover:to-red-600 hover:border-red-400/60 hover:shadow-red-500/30 hover:shadow-xl active:from-red-700 active:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:ring-offset-2 focus:ring-offset-transparent transition-all duration-200 hover:scale-105">
        <slot />
    </button>
</template>
