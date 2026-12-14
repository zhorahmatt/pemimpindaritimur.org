<template>
    <Modal :open="open" :title="title" size="sm" :busy="busy" @close="$emit('close')">
        <p>
            <template v-if="name"><b>“{{ name }}”</b> akan dihapus permanen{{ withFile ? ' beserta gambarnya' : '' }}.</template>
            <template v-else>{{ fallback }}</template>
            Tindakan ini tidak bisa dibatalkan.
        </p>
        <div v-if="thumb" class="adm-doomed">
            <Thumb :src="thumb" :variant="thumbVariant" />
            <span v-if="name">{{ name }}</span>
        </div>

        <template #footer>
            <button type="button" class="adm-btn adm-btn--line" data-autofocus :disabled="busy" @click="$emit('close')">
                Batal
            </button>
            <button type="button" class="adm-btn adm-btn--danger" :disabled="busy" @click="$emit('confirm')">
                <span v-if="busy" class="adm-spin" aria-hidden="true"></span>
                <Icon v-else :icon="iconTrash" aria-hidden="true" />
                {{ busy ? 'Menghapus…' : 'Hapus' }}
            </button>
        </template>
    </Modal>
</template>

<script setup>
// Asks before a permanent delete, naming the thing that will go. Focus starts on "Batal".
import { Icon } from '@iconify/vue';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import Modal from './Modal.vue';
import Thumb from './Thumb.vue';

defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, required: true },
    name: { type: String, default: '' },
    // Sentence used when the item has no name (a gallery photo).
    fallback: { type: String, default: 'Data ini akan dihapus permanen.' },
    withFile: { type: Boolean, default: true },
    thumb: { type: String, default: null },
    thumbVariant: { type: String, default: '' },
    busy: { type: Boolean, default: false },
});

defineEmits(['close', 'confirm']);
</script>
