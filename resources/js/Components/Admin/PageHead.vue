<template>
    <header class="adm-head" data-reveal>
        <div class="adm-head__text">
            <Link v-if="back" :href="back.href" class="adm-back">
                <Icon :icon="iconBack" aria-hidden="true" />
                {{ back.label }}
            </Link>
            <h1>{{ title }}</h1>
            <p v-if="description" class="adm-head__desc">{{ description }}</p>
        </div>
        <div v-if="$slots.actions" class="adm-head__actions">
            <slot name="actions" />
        </div>
    </header>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconBack from '@iconify-icons/solar/arrow-left-linear';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
    // { href, label } of the parent page, shown above the title.
    back: { type: Object, default: null },
});
</script>
