<script setup>
import { ref, onMounted, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

// Estados reactivos
const notifications = ref([]);
const unreadCount = ref(0);
const showDropdown = ref(false);
const isLoading = ref(false);

// Computada para verificar si hay notificaciones no leídas
const hasUnread = computed(() => unreadCount.value > 0);

// Función para cargar notificaciones no leídas
const loadUnreadNotifications = async () => {
    try {
        isLoading.value = true;
        const response = await axios.get('/api/notifications/unread');
        notifications.value = response.data.notifications;
        unreadCount.value = response.data.count;
    } catch (error) {
        console.error('Error cargando notificaciones:', error);
    } finally {
        isLoading.value = false;
    }
};

// Función para marcar notificación como leída
const markAsRead = async (notificationId) => {
    try {
        await axios.patch(`/api/notifications/${notificationId}/read`);
        await loadUnreadNotifications(); // Recargar lista
    } catch (error) {
        console.error('Error marcando notificación como leída:', error);
    }
};

// Función para marcar todas como leídas
const markAllAsRead = async () => {
    try {
        await axios.patch('/api/notifications/read-all');
        await loadUnreadNotifications(); // Recargar lista
    } catch (error) {
        console.error('Error marcando todas como leídas:', error);
    }
};

// Función para manejar click en notificación
const handleNotificationClick = async (notification) => {
    await markAsRead(notification.id);

    // Si tiene datos con URL, navegar ahí
    if (notification.data) {
        try {
            const data = JSON.parse(notification.data);
            if (data.action_url) {
                router.visit(data.action_url);
            }
        } catch (e) {
            console.error('Error parsing notification data:', e);
        }
    }

    showDropdown.value = false;
};

// Función para formatear tiempo relativo
const formatTimeAgo = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return 'Hace un momento';
    if (diffInSeconds < 3600) return `Hace ${Math.floor(diffInSeconds / 60)} min`;
    if (diffInSeconds < 86400) return `Hace ${Math.floor(diffInSeconds / 3600)} h`;
    return `Hace ${Math.floor(diffInSeconds / 86400)} días`;
};

// Función para obtener icono según tipo de notificación
const getNotificationIcon = (type) => {
    const icons = {
        'project_created': '🎉',
        'task_assigned': '📋',
        'task_completed': '✅',
        'project_updated': '🔄',
        'member_added': '👥',
        'default': '🔔'
    };
    return icons[type] || icons.default;
};

// Función para alternar dropdown
const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
    if (showDropdown.value && notifications.value.length === 0) {
        loadUnreadNotifications();
    }
};

// Cargar notificaciones al montar componente
onMounted(() => {
    loadUnreadNotifications();

    // Recargar cada 30 segundos
    const interval = setInterval(loadUnreadNotifications, 30000);

    // Limpiar interval al desmontar
    return () => clearInterval(interval);
});

// Cerrar dropdown al hacer click fuera
const handleClickOutside = (event) => {
    if (!event.target.closest('.notification-dropdown')) {
        showDropdown.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    return () => document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div class="relative notification-dropdown">
        <!-- Botón de campana -->
        <button
            @click="toggleDropdown"
            class="relative p-2 text-white/70 hover:text-white transition-colors duration-200 rounded-lg hover:bg-white/10"
            :class="{ 'text-yellow-400': hasUnread }"
        >
            <!-- Icono de campana -->
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>

            <!-- Badge de contador -->
            <span
                v-if="hasUnread"
                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold animate-pulse"
            >
                {{ unreadCount > 99 ? '99+' : unreadCount }}
            </span>
        </button>

        <!-- Dropdown de notificaciones -->
        <div
            v-if="showDropdown"
            class="absolute right-0 mt-2 w-96 bg-white/10 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 z-50 max-h-96 overflow-hidden"
        >
            <!-- Header del dropdown -->
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center justify-between">
                    <h3 class="text-white font-semibold text-lg">Notificaciones</h3>
                    <button
                        v-if="hasUnread"
                        @click="markAllAsRead"
                        class="text-blue-400 hover:text-blue-300 text-sm font-medium transition-colors"
                    >
                        Marcar todas como leídas
                    </button>
                </div>
            </div>

            <!-- Lista de notificaciones -->
            <div class="max-h-80 overflow-y-auto">
                <!-- Loading -->
                <div v-if="isLoading" class="p-4 text-center">
                    <div class="animate-spin h-6 w-6 border-2 border-white/20 border-t-white/80 rounded-full mx-auto"></div>
                    <p class="text-white/60 text-sm mt-2">Cargando notificaciones...</p>
                </div>

                <!-- Sin notificaciones -->
                <div v-else-if="notifications.length === 0" class="p-8 text-center">
                    <div class="text-6xl mb-4">🔔</div>
                    <p class="text-white/60 text-lg">No hay notificaciones nuevas</p>
                    <p class="text-white/40 text-sm mt-1">Te notificaremos cuando haya novedades</p>
                </div>

                <!-- Lista de notificaciones -->
                <div v-else>
                    <div
                        v-for="notification in notifications"
                        :key="notification.id"
                        @click="handleNotificationClick(notification)"
                        class="p-4 border-b border-white/10 hover:bg-white/5 cursor-pointer transition-colors group"
                    >
                        <div class="flex items-start gap-3">
                            <!-- Icono de notificación -->
                            <div class="text-2xl flex-shrink-0">
                                {{ getNotificationIcon(notification.type) }}
                            </div>

                            <!-- Contenido -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-white font-medium text-sm group-hover:text-blue-300 transition-colors">
                                    {{ notification.title }}
                                </h4>
                                <p class="text-white/70 text-sm mt-1 leading-relaxed">
                                    {{ notification.message }}
                                </p>
                                <p class="text-white/40 text-xs mt-2">
                                    {{ formatTimeAgo(notification.created_at) }}
                                </p>
                            </div>

                            <!-- Indicador de no leída -->
                            <div class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer del dropdown -->
            <div class="p-3 border-t border-white/10">
                <button
                    @click="router.visit('/notifications')"
                    class="w-full text-center text-blue-400 hover:text-blue-300 text-sm font-medium py-2 hover:bg-white/5 rounded-lg transition-colors"
                >
                    Ver todas las notificaciones
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Animación suave para el dropdown */
.notification-dropdown div[class*="absolute"] {
    animation: slideDown 0.2s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Scroll personalizado */
.max-h-80::-webkit-scrollbar {
    width: 4px;
}

.max-h-80::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}

.max-h-80::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 4px;
}

.max-h-80::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}
</style>
