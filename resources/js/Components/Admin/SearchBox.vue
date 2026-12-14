<template>
    <div class="adm-search" role="search">
        <Icon :icon="iconSearch" aria-hidden="true" />
        <input type="search" class="adm-input" :value="modelValue" :placeholder="placeholder" :aria-label="placeholder"
            autocomplete="off" @input="$emit('update:modelValue', $event.target.value)" />
        <button v-if="modelValue" type="button" class="adm-search__clear" @click="$emit('update:modelValue', '')">
            <Icon :icon="iconClear" aria-hidden="true" />
            <span class="adm-sr">Hapus pencarian</span>
        </button>
    </div>
</template>

<script setup>
import { Icon } from '@iconify/vue';
import iconSearch from '@iconify-icons/solar/magnifer-linear';
import iconClear from '@iconify-icons/solar/close-circle-linear';

defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'Cari…' },
});

defineEmits(['update:modelValue']);
</script>
