<template>
    <div class="adm-empty">
        <span class="adm-empty__icon"><Icon :icon="icon" aria-hidden="true" /></span>
        <h2>{{ title }}</h2>
        <p v-if="text">{{ text }}</p>
        <slot />
    </div>
</template>

<script setup>
import { Icon } from '@iconify/vue';

defineProps({
    icon: { type: Object, required: true },
    title: { type: String, required: true },
    text: { type: String, default: '' },
});
</script>
