<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center px-4 py-2.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg font-semibold text-xs text-white shadow-md hover:bg-white/20 hover:border-white/30 focus:outline-none focus:ring-2 focus:ring-white/20 focus:ring-offset-2 focus:ring-offset-transparent disabled:opacity-50 transition ease-in-out duration-200 hover:scale-105">
        <slot />
    </button>
</template>
