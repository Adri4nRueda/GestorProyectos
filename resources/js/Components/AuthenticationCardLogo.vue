<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <Link :href="'/'" class="flex items-center space-x-4 mb-8 group">
        <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-[#FF2D20] to-orange-500 flex items-center justify-center shadow-xl group-hover:shadow-2xl transition-all duration-300 group-hover:scale-105">
            <svg class="h-8 w-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0C5.374 0 0 5.373 0 12s5.374 12 12 12 12-5.373 12-12S18.626 0 12 0zm5.568 13.8h-3.388c.185.837.32 1.859.32 2.4 0 .384-.03.8-.088 1.2h-8.824c-.058-.4-.088-.816-.088-1.2 0-.541.135-1.563.32-2.4H2.432c-.364-.8-.432-1.776-.432-2.4s.068-1.6.432-2.4h3.388c-.185-.837-.32-1.859-.32-2.4 0-.384.03-.8.088-1.2h8.824c.058.4.088.816.088 1.2 0 .541-.135 1.563-.32 2.4h3.388c.364.8.432 1.776.432 2.4s-.068 1.6-.432 2.4z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Sistema Proyectos</h1>
            <p class="text-white/60 text-sm">Plataforma de gestión empresarial</p>
        </div>
    </Link>
</template>
