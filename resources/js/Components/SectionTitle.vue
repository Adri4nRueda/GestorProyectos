<template>
    <div class="flex justify-between items-start">
        <div class="flex-1">
            <h3 class="text-lg font-bold text-white flex items-center gap-2 mb-2">
                <div class="h-2 w-2 rounded-full bg-gradient-to-r from-slate-400 to-purple-400 animate-pulse"></div>
                <slot name="title" />
            </h3>

            <p class="text-sm text-white/60 leading-relaxed max-w-xl">
                <slot name="description" />
            </p>
        </div>

        <div class="ml-4">
            <slot name="aside" />
        </div>
    </div>
</template>
