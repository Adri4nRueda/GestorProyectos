<script setup>
import { ref, onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

// Estados reactivos
const showAlert = ref(false);
const alertData = ref(null);

// Función para mostrar alerta
const showNotification = (notification) => {
    alertData.value = notification;
    showAlert.value = true;

    // Auto ocultar después de 5 segundos
    setTimeout(() => {
        hideNotification();
    }, 5000);

    // Mostrar notificación del navegador si está permitido
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(notification.title, {
            body: notification.message,
            icon: '/favicon.ico',
            badge: '/favicon.ico',
            tag: 'proyecto-notification'
        });
    }
};

// Función para ocultar alerta
const hideNotification = () => {
    showAlert.value = false;
    setTimeout(() => {
        alertData.value = null;
    }, 300);
};

// Función para solicitar permisos de notificación
const requestNotificationPermission = () => {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
};

// Observar cambios en las props de la página para detectar notificaciones
watch(() => page.props.flash, (newFlash) => {
    if (newFlash?.notification) {
        showNotification(newFlash.notification);
    }
}, { deep: true, immediate: true });

// Solicitar permisos al montar
onMounted(() => {
    requestNotificationPermission();
});
</script>

<template>
    <!-- Alerta de notificación -->
    <div
        v-if="showAlert && alertData"
        class="fixed top-4 right-4 z-50 max-w-sm w-full"
        style="animation: slideInRight 0.3s ease-out;"
    >
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 p-6 relative overflow-hidden">
            <!-- Efecto de brillo -->
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent transform -skew-x-12 translate-x-full animate-shimmer"></div>

            <!-- Botón cerrar -->
            <button
                @click="hideNotification"
                class="absolute top-3 right-3 text-white/60 hover:text-white transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Contenido -->
            <div class="pr-8">
                <!-- Icono y título -->
                <div class="flex items-center gap-3 mb-3">
                    <div class="text-2xl">
                        {{ alertData.type === 'project_created' ? '🎉' : '🔔' }}
                    </div>
                    <h3 class="text-white font-bold text-lg">{{ alertData.title }}</h3>
                </div>

                <!-- Mensaje -->
                <p class="text-white/80 text-sm leading-relaxed mb-4">
                    {{ alertData.message }}
                </p>

                <!-- Campana animada (solo si show_bell es true) -->
                <div v-if="alertData.show_bell" class="flex items-center gap-2 text-yellow-400">
                    <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="text-sm font-medium">¡Nueva notificación!</span>
                </div>

                <!-- Barra de progreso de auto-cierre -->
                <div class="mt-4 h-1 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-400 to-purple-500 rounded-full animate-progress"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Animación de entrada */
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Efecto shimmer */
@keyframes shimmer {
    0% {
        transform: translateX(-100%) skewX(-12deg);
    }
    100% {
        transform: translateX(200%) skewX(-12deg);
    }
}

.animate-shimmer {
    animation: shimmer 2s ease-in-out infinite;
}

/* Barra de progreso */
@keyframes progress {
    from {
        width: 100%;
    }
    to {
        width: 0%;
    }
}

.animate-progress {
    animation: progress 5s linear forwards;
}

/* Campana que se balancea */
@keyframes bellRing {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(5deg); }
    75% { transform: rotate(-5deg); }
}

.animate-bounce {
    animation: bellRing 1s ease-in-out infinite;
}
</style>
