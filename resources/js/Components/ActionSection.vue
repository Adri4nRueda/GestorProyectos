<script setup>
import SectionTitle from './SectionTitle.vue';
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

        <!-- Content Area -->
        <div class="space-y-3">
            <slot name="content" />
        </div>
    </div>
</template>
