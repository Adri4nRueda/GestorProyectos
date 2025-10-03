<script setup>
import { computed, useSlots } from 'vue';
import SectionTitle from './SectionTitle.vue';

defineEmits(['submitted']);

const hasActions = computed(() => !! useSlots().actions);
</script>

<template>
    <div class="p-4">
        <!-- Section Header -->
        <div class="mb-4 border-b border-white/10 pb-2">
            <SectionTitle>
                <template #title>
                    <slot name="title" />
                </template>
                <template #description>
                    <slot name="description" />
                </template>
            </SectionTitle>
        </div>

        <!-- Form Content -->
        <form @submit.prevent="$emit('submitted')" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <slot name="form" />
            </div>

            <div v-if="hasActions" class="flex items-center justify-end pt-3 border-t border-white/10">
                <slot name="actions" />
            </div>
        </form>
    </div>
</template>
