<template>
    <div class="adm-affix">
        <input :value="modelValue" :type="shown ? 'text' : 'password'" class="adm-input" :id="id"
            :autocomplete="autocomplete" :aria-describedby="describedby" :aria-invalid="invalid"
            @input="$emit('update:modelValue', $event.target.value)" />
        <button type="button" class="adm-affix__btn" :aria-pressed="shown" @click="shown = !shown">
            <Icon :icon="shown ? iconHide : iconShow" aria-hidden="true" />
            <span class="adm-sr">Tampilkan kata sandi</span>
        </button>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Icon } from '@iconify/vue';
import iconShow from '@iconify-icons/solar/eye-linear';
import iconHide from '@iconify-icons/solar/eye-closed-linear';

defineProps({
    modelValue: { type: String, default: '' },
    id: { type: String, default: undefined },
    describedby: { type: String, default: undefined },
    invalid: { type: String, default: undefined },
    autocomplete: { type: String, default: 'off' },
});

defineEmits(['update:modelValue']);

const shown = ref(false);

// Lets a form show a password it has just generated.
defineExpose({ reveal: () => (shown.value = true) });
</script>
