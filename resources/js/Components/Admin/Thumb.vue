<template>
    <span class="adm-thumb" :class="variant ? `adm-thumb--${variant}` : null">
        <img v-if="src && !failed" :src="src" alt="" loading="lazy" @error="failed = true" />
        <Icon v-else :icon="icon" aria-hidden="true" />
    </span>
</template>

<script setup>
// Small picture of a row. Falls back to an icon when there is no file or it fails to load.
import { ref, watch } from 'vue';
import { Icon } from '@iconify/vue';
import iconPicture from '@iconify-icons/solar/gallery-linear';

const props = defineProps({
    src: { type: String, default: null },
    // '' (4:3), 'round' or 'logo'
    variant: { type: String, default: '' },
    icon: { type: Object, default: () => iconPicture },
});

const failed = ref(false);

watch(
    () => props.src,
    () => {
        failed.value = false;
    },
);
</script>
