<template>
    <div class="adm-savebar" data-reveal>
        <p class="adm-savebar__state" aria-live="polite">
            <template v-if="saved">
                <Icon :icon="iconSaved" aria-hidden="true" />
                <span>Tersimpan</span>
            </template>
            <template v-else-if="dirty">
                <span class="adm-dot" aria-hidden="true"></span>
                <span>Perubahan belum disimpan</span>
            </template>
            <span v-else>{{ idleText }}</span>
        </p>
        <div class="adm-savebar__actions">
            <slot />
            <button type="submit" class="adm-btn adm-btn--primary" :disabled="processing">
                <span v-if="processing" class="adm-spin" aria-hidden="true"></span>
                {{ processing ? 'Menyimpan…' : label }}
            </button>
        </div>
    </div>
</template>

<script setup>
// Stays at the bottom of a form page: says whether there are unsaved changes and holds
// the submit button, so saving never needs a scroll. Place it inside the <form>.
import { Icon } from '@iconify/vue';
import iconSaved from '@iconify-icons/solar/check-circle-bold';

defineProps({
    label: { type: String, default: 'Simpan perubahan' },
    dirty: { type: Boolean, default: false },
    processing: { type: Boolean, default: false },
    saved: { type: Boolean, default: false },
    idleText: { type: String, default: 'Tidak ada perubahan' },
});
</script>
