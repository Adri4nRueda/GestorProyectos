<script setup>
import { computed, onMounted, onUnmounted, ref, Teleport } from 'vue';

const props = defineProps({
    align: {
        type: String,
        default: 'right',
    },
    width: {
        type: String,
        default: '48',
    },
    contentClasses: {
        type: Array,
        default: () => ['py-1'],
    },
});

let open = ref(false);

const toggleDropdown = () => {
    open.value = !open.value;
};

const closeDropdown = () => {
    open.value = false;
};

const closeOnEscape = (e) => {
    if (open.value && e.key === 'Escape') {
        closeDropdown();
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

const widthClass = computed(() => {
    return {
        '48': 'w-48',
        '60': 'w-60',
        '80': 'w-80',
    }[props.width.toString()] || 'w-48';
});

const alignmentClasses = computed(() => {
    if (props.align === 'left') {
        return 'ltr:origin-top-left rtl:origin-top-right start-0';
    }

    if (props.align === 'right') {
        return 'ltr:origin-top-right rtl:origin-top-left end-0';
    }

    return 'origin-top';
});
</script>

<style scoped>
@keyframes dropdown-enter {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@keyframes dropdown-leave {
    from {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
    to {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
}

.animate-dropdown-enter {
    animation: dropdown-enter 0.2s ease-out;
}

.dropdown-glass {
    background: linear-gradient(135deg,
        rgba(15, 23, 42, 0.95) 0%,
        rgba(30, 41, 59, 0.98) 30%,
        rgba(88, 28, 135, 0.95) 70%,
        rgba(15, 23, 42, 0.95) 100%
    );
    backdrop-filter: blur(20px);
    box-shadow:
        0 25px 50px -12px rgba(0, 0, 0, 0.6),
        0 0 0 1px rgba(255, 255, 255, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.1),
        0 10px 20px rgba(88, 28, 135, 0.2);
}

.dropdown-glass::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: inherit;
    padding: 1px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent, rgba(255, 255, 255, 0.1));
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask-composite: exclude;
    pointer-events: none;
}
</style>

<template>
    <div class="relative">
        <div @click.stop="toggleDropdown" class="cursor-pointer select-none">
            <slot name="trigger" />
        </div>

        <!-- Full Screen Dropdown Overlay -->
        <div v-show="open" class="fixed inset-0 z-40" @click.stop="closeDropdown" />

        <!-- Dropdown Menu -->
        <div
            v-show="open"
            class="absolute z-50 mt-2 rounded-2xl shadow-2xl animate-dropdown-enter"
            :class="[widthClass, alignmentClasses]"
        >
            <div class="dropdown-glass rounded-2xl ring-1 ring-white/20 border border-white/10 shadow-2xl overflow-hidden backdrop-blur-xl">
                <!-- Dropdown Header -->
                <div class="px-4 py-3 border-b border-white/10 bg-gradient-to-r from-slate-800/50 to-purple-900/30">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-slate-600 via-purple-700 to-slate-800 flex items-center justify-center shadow-lg border border-white/20">
                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-semibold text-sm">Administrador</p>
                            <p class="text-white/60 text-xs">admin@sistema.com</p>
                        </div>
                    </div>
                </div>

                <!-- Dropdown Content -->
                <div class="py-2">
                    <slot name="content" />
                </div>
            </div>
        </div>
    </div>
</template>
