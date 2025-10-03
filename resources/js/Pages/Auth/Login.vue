<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticationCard from '@/Components/AuthenticationCard.vue';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Iniciar Sesión" />

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo />
        </template>

        <!-- Título del formulario -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-white mb-2">¡Bienvenido de nuevo!</h2>
            <p class="text-white/70">Inicia sesión en tu cuenta para continuar</p>
        </div>

        <div v-if="status" class="mb-6 p-4 rounded-lg bg-green-500/20 border border-green-400/30">
            <p class="font-medium text-sm text-green-300">{{ status }}</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="email" value="Correo Electrónico" class="text-white/90 font-medium mb-2" />
                <TextInput
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="mt-1 block w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-white/50 focus:bg-white/20 focus:border-[#FF2D20] focus:ring-2 focus:ring-[#FF2D20]/20 transition-all duration-200"
                    placeholder="tu@email.com"
                    required
                    autofocus
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Contraseña" class="text-white/90 font-medium mb-2" />
                <TextInput
                    id="password"
                    v-model="form.password"
                    type="password"
                    class="mt-1 block w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-white/50 focus:bg-white/20 focus:border-[#FF2D20] focus:ring-2 focus:ring-[#FF2D20]/20 transition-all duration-200"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <Checkbox v-model:checked="form.remember" name="remember" class="rounded border-white/20 bg-white/10 text-[#FF2D20] focus:ring-[#FF2D20] focus:ring-offset-0" />
                    <span class="ms-2 text-sm text-white/80">Recordarme</span>
                </label>

                <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm text-white/70 hover:text-white underline transition-colors duration-200">
                    ¿Olvidaste tu contraseña?
                </Link>
            </div>

            <div class="space-y-4">
                <PrimaryButton
                    class="w-full justify-center bg-gradient-to-r from-[#FF2D20] to-orange-500 hover:from-[#FF2D20] hover:to-red-500 border-0 py-3 rounded-lg font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-[1.02]"
                    :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                    :disabled="form.processing"
                >
                    <span v-if="!form.processing">🚀 Iniciar Sesión</span>
                    <span v-else class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Iniciando sesión...
                    </span>
                </PrimaryButton>

                <div class="text-center">
                    <p class="text-white/60 text-sm">
                        ¿Necesitas acceso al sistema?
                        <a href="mailto:admin@sistema.com" class="text-[#FF2D20] hover:text-orange-400 font-medium underline transition-colors duration-200">
                            Contacta al administrador
                        </a>
                    </p>
                </div>
            </div>
        </form>
    </AuthenticationCard>
</template>
