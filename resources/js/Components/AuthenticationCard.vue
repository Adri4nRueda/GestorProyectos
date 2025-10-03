<style scoped>
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-slide-in-up {
    animation: slideInUp 0.8s ease-out;
}

.glass {
    background: rgba(255, 255, 255, 0.08) !important;
    backdrop-filter: blur(20px) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37) !important;
}
</style>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #581c87 50%, #0f172a 100%) !important;">
        <!-- Animated Background -->
        <div class="absolute inset-0">
            <!-- Primary gradient mesh -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#FF2D20]/15 via-purple-500/10 to-blue-500/15"></div>

            <!-- Floating orbs -->
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-[#FF2D20]/30 to-orange-500/30 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/30 to-purple-500/30 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-green-500/20 to-cyan-500/20 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="animate-slide-in-up">
                <slot name="logo" />
            </div>

            <div class="w-full sm:max-w-md mt-6 p-8 glass shadow-2xl overflow-hidden rounded-3xl animate-slide-in-up" style="animation-delay: 0.2s; background: rgba(255, 255, 255, 0.1) !important; backdrop-filter: blur(20px) !important;">
                <slot />
            </div>
        </div>
    </div>
</template>
