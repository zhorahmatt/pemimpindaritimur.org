<template>
    <div class="adm-seg" role="radiogroup" :aria-labelledby="labelledby" :style="{ '--n': options.length, '--i': index }">
        <span v-if="index >= 0" class="adm-seg__thumb" aria-hidden="true"></span>
        <label v-for="option in options" :key="option.value" class="adm-seg__option"
            :class="{ 'is-on': option.value === modelValue }">
            <input type="radio" :name="name" :value="option.value" :checked="option.value === modelValue"
                @change="$emit('update:modelValue', option.value)" />
            <slot :option="option">{{ option.label }}</slot>
        </label>
    </div>
</template>

<script setup>
import { computed, useId } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    // [{ value, label }]
    options: { type: Array, required: true },
    labelledby: { type: String, default: undefined },
});

defineEmits(['update:modelValue']);

const name = useId();
const index = computed(() => props.options.findIndex((option) => option.value === props.modelValue));
</script>
