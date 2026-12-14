<template>
    <div ref="root" class="adm-field" :class="{ 'is-invalid': !!error }">
        <label v-if="label" class="adm-label" :for="id">
            {{ label }}
            <span v-if="required" class="adm-req" aria-hidden="true">*</span>
        </label>
        <!-- The control goes here; bind the slot props to it. -->
        <slot :id="id" :describedby="describedby" :invalid="error ? 'true' : undefined" />
        <p v-if="error" :id="`${id}-error`" class="adm-error" role="alert">
            <Icon :icon="iconError" aria-hidden="true" />
            {{ error }}
        </p>
        <p v-else-if="hint" :id="`${id}-hint`" class="adm-hint">{{ hint }}</p>
    </div>
</template>

<script setup>
import { computed, ref, useId, watch } from 'vue';
import { Icon } from '@iconify/vue';
import iconError from '@iconify-icons/solar/danger-circle-bold';
import { shake } from '../../lib/adminMotion';

const props = defineProps({
    label: { type: String, default: '' },
    hint: { type: String, default: '' },
    error: { type: String, default: '' },
    required: { type: Boolean, default: false },
});

const id = useId();
const root = ref(null);

const describedby = computed(() => {
    if (props.error) return `${id}-error`;
    return props.hint ? `${id}-hint` : undefined;
});

// A new error nudges the field so the eye finds it.
watch(
    () => props.error,
    (message) => {
        if (message) shake(root.value);
    },
);
</script>
