<template>
    <label class="adm-switch">
        <span class="adm-switch__text">
            <span class="adm-switch__label">{{ label }}</span>
            <span v-if="description" class="adm-hint">{{ description }}</span>
        </span>
        <input type="checkbox" role="switch" :checked="modelValue"
            @change="$emit('update:modelValue', $event.target.checked)" />
        <span class="adm-switch__track" aria-hidden="true"></span>
    </label>
</template>

<script setup>
defineProps({
    modelValue: { type: Boolean, default: false },
    label: { type: String, required: true },
    description: { type: String, default: '' },
});

defineEmits(['update:modelValue']);
</script>
