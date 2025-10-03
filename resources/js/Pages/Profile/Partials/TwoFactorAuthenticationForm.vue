<script setup>
import { ref, computed, watch } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import ActionSection from '@/Components/ActionSection.vue';
import ConfirmsPassword from '@/Components/ConfirmsPassword.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    requiresConfirmation: Boolean,
});

const page = usePage();
const enabling = ref(false);
const confirming = ref(false);
const disabling = ref(false);
const qrCode = ref(null);
const setupKey = ref(null);
const recoveryCodes = ref([]);

const confirmationForm = useForm({
    code: '',
});

const twoFactorEnabled = computed(
    () => ! enabling.value && page.props.auth.user?.two_factor_enabled,
);

watch(twoFactorEnabled, () => {
    if (! twoFactorEnabled.value) {
        confirmationForm.reset();
        confirmationForm.clearErrors();
    }
});

const enableTwoFactorAuthentication = () => {
    enabling.value = true;

    router.post(route('two-factor.enable'), {}, {
        preserveScroll: true,
        onSuccess: () => Promise.all([
            showQrCode(),
            showSetupKey(),
            showRecoveryCodes(),
        ]),
        onFinish: () => {
            enabling.value = false;
            confirming.value = props.requiresConfirmation;
        },
    });
};

const showQrCode = () => {
    return axios.get(route('two-factor.qr-code')).then(response => {
        qrCode.value = response.data.svg;
    });
};

const showSetupKey = () => {
    return axios.get(route('two-factor.secret-key')).then(response => {
        setupKey.value = response.data.secretKey;
    });
}

const showRecoveryCodes = () => {
    return axios.get(route('two-factor.recovery-codes')).then(response => {
        recoveryCodes.value = response.data;
    });
};

const confirmTwoFactorAuthentication = () => {
    confirmationForm.post(route('two-factor.confirm'), {
        errorBag: "confirmTwoFactorAuthentication",
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            confirming.value = false;
            qrCode.value = null;
            setupKey.value = null;
        },
    });
};

const regenerateRecoveryCodes = () => {
    axios
        .post(route('two-factor.recovery-codes'))
        .then(() => showRecoveryCodes());
};

const disableTwoFactorAuthentication = () => {
    disabling.value = true;

    router.delete(route('two-factor.disable'), {
        preserveScroll: true,
        onSuccess: () => {
            disabling.value = false;
            confirming.value = false;
        },
    });
};
</script>

<template>
    <ActionSection>
        <template #title>
            Autenticación de Dos Factores
        </template>

        <template #description>
            Añade seguridad adicional a tu cuenta usando autenticación de dos factores.
        </template>

        <template #content>
            <div class="flex items-center justify-between p-4 rounded-lg bg-white/5 border border-white/10 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center border border-green-500/30">
                        <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 v-if="twoFactorEnabled && ! confirming" class="text-sm font-semibold text-white">
                            2FA Habilitado
                        </h3>
                        <h3 v-else-if="twoFactorEnabled && confirming" class="text-sm font-semibold text-white">
                            Finalizar Configuración
                        </h3>
                        <h3 v-else class="text-sm font-semibold text-white">
                            2FA Deshabilitado
                        </h3>
                        <p class="text-xs text-white/60">
                            <span v-if="twoFactorEnabled">Autenticación de dos factores activa</span>
                            <span v-else>Mejora la seguridad de tu cuenta</span>
                        </p>
                    </div>
                </div>
                <div v-if="twoFactorEnabled" class="flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/20 border border-green-500/30">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-green-300 text-xs font-medium">Activo</span>
                </div>
            </div>

            <div v-if="twoFactorEnabled" class="space-y-3">
                <div v-if="qrCode" class="p-3 rounded-lg bg-white/5 border border-white/10 max-w-lg mx-auto">
                    <div class="text-xs text-white/60 mb-3">
                        <p v-if="confirming">
                            Escanea el código QR con Google Authenticator o ingresa la clave manualmente.
                        </p>
                        <p v-else>
                            2FA configurado. Guarda estos códigos de recuperación.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 items-center">
                        <div class="p-2 bg-white rounded-lg" v-html="qrCode" />

                        <div v-if="setupKey" class="w-full">
                            <div class="text-xs text-white/50 mb-1">Clave Manual:</div>
                            <div class="p-2 bg-white/10 rounded border border-white/20 font-mono text-xs text-white break-all">
                                {{ setupKey }}
                            </div>
                        </div>
                    </div>

                    <div v-if="confirming" class="mt-3">
                        <InputLabel for="code" value="Código de Verificación" />
                        <TextInput
                            id="code"
                            v-model="confirmationForm.code"
                            type="text"
                            name="code"
                            class="block mt-1 w-full max-w-xs mx-auto"
                            placeholder="123456"
                            inputmode="numeric"
                            autofocus
                            autocomplete="one-time-code"
                            @keyup.enter="confirmTwoFactorAuthentication"
                        />
                        <InputError :message="confirmationForm.errors.code" class="mt-2" />
                    </div>
                </div>

                <div v-if="recoveryCodes.length > 0 && ! confirming" class="p-3 rounded-lg bg-yellow-500/10 border border-yellow-500/20 max-w-md mx-auto">
                    <div class="text-xs text-yellow-300 mb-2 font-medium text-center">
                        Códigos de Recuperación - Guárdalos en lugar seguro
                    </div>
                    <div class="grid grid-cols-2 gap-1 font-mono text-xs">
                        <div v-for="code in recoveryCodes" :key="code" class="p-1 bg-black/20 rounded text-white/80 text-center">
                            {{ code }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 mt-3">
                <div v-if="! twoFactorEnabled">
                    <ConfirmsPassword @confirmed="enableTwoFactorAuthentication">
                        <PrimaryButton type="button" :class="{ 'opacity-25': enabling }" :disabled="enabling">
                            Habilitar 2FA
                        </PrimaryButton>
                    </ConfirmsPassword>
                </div>

                <div v-else class="flex flex-wrap gap-2">
                    <ConfirmsPassword @confirmed="confirmTwoFactorAuthentication">
                        <PrimaryButton
                            v-if="confirming"
                            type="button"
                            :class="{ 'opacity-25': enabling || confirmationForm.processing }"
                            :disabled="enabling || confirmationForm.processing"
                        >
                            Confirmar
                        </PrimaryButton>
                    </ConfirmsPassword>

                    <ConfirmsPassword @confirmed="regenerateRecoveryCodes">
                        <SecondaryButton v-if="recoveryCodes.length > 0 && ! confirming">
                            Regenerar Códigos
                        </SecondaryButton>
                    </ConfirmsPassword>

                    <ConfirmsPassword @confirmed="showRecoveryCodes">
                        <SecondaryButton v-if="recoveryCodes.length === 0 && ! confirming">
                            Mostrar Códigos
                        </SecondaryButton>
                    </ConfirmsPassword>

                    <ConfirmsPassword @confirmed="disableTwoFactorAuthentication">
                        <SecondaryButton
                            v-if="confirming"
                            :class="{ 'opacity-25': disabling }"
                            :disabled="disabling"
                        >
                            Cancelar
                        </SecondaryButton>
                    </ConfirmsPassword>

                    <ConfirmsPassword @confirmed="disableTwoFactorAuthentication">
                        <DangerButton
                            v-if="! confirming"
                            :class="{ 'opacity-25': disabling }"
                            :disabled="disabling"
                        >
                            Deshabilitar
                        </DangerButton>
                    </ConfirmsPassword>
                </div>
            </div>
        </template>
    </ActionSection>
</template>
