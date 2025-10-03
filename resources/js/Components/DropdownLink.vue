<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: String,
    as: String,
});
</script>

<style scoped>
.dropdown-item {
    display: block;
    width: 100%;
    padding: 12px 16px;
    text-align: left;
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: white;
    border-radius: 0.75rem;
    margin: 0 8px;
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    border: 1px solid transparent;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, rgba(148, 163, 184, 0.1), rgba(139, 92, 246, 0.1));
    border-color: rgba(139, 92, 246, 0.2);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.15);
}

.dropdown-item:focus {
    outline: none;
    background: linear-gradient(135deg, rgba(148, 163, 184, 0.15), rgba(139, 92, 246, 0.15));
    border-color: rgba(139, 92, 246, 0.3);
}

.dropdown-item:active {
    transform: translateY(0);
}
</style>

<template>
    <div>
        <button v-if="as == 'button'" type="submit" class="dropdown-item group" style="position: relative; z-index: 1000000 !important; pointer-events: auto !important;">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-slate-600/30 to-red-600/20 flex items-center justify-center border border-slate-500/30 group-hover:border-red-500/40 transition-colors">
                    <svg class="h-4 w-4 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <span class="flex-1">
                    <slot />
                </span>
            </div>
        </button>

        <a v-else-if="as =='a'" :href="href" class="dropdown-item group" style="position: relative; z-index: 1000000 !important; pointer-events: auto !important;">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-slate-600/30 to-slate-700/20 flex items-center justify-center border border-slate-500/30 group-hover:border-slate-400/40 transition-colors">
                    <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </div>
                <span class="flex-1">
                    <slot />
                </span>
            </div>
        </a>

        <Link v-else :href="href" class="dropdown-item group" style="position: relative; z-index: 1000000 !important; pointer-events: auto !important;">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-slate-600/30 to-purple-700/20 flex items-center justify-center border border-slate-500/30 group-hover:border-purple-400/40 transition-colors">
                    <svg class="h-4 w-4 text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="flex-1">
                    <slot />
                </span>
            </div>
        </Link>
    </div>
</template>
