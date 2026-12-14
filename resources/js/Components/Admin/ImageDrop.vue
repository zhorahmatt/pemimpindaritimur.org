<template>
    <div style="position: relative">
        <input :id="id" ref="input" type="file" class="adm-sr" tabindex="-1" :accept="accept" :multiple="multiple"
            @change="onPick" />

        <figure v-if="shown && !multiple" class="adm-shot" :class="{ 'adm-shot--contain': fit === 'contain' }"
            @dragover.prevent @drop.prevent="onDrop">
            <span class="adm-shot__frame" :style="{ aspectRatio: ratio }">
                <img :src="shown" alt="" @error="currentBroken = true" />
            </span>
            <figcaption class="adm-shot__bar">
                <span class="adm-shot__name">
                    <template v-if="modelValue"><b>{{ modelValue.name }}</b> · {{ fileSize(modelValue.size) }}</template>
                    <template v-else>Gambar saat ini</template>
                </span>
                <span class="adm-shot__actions">
                    <button v-if="modelValue && current" type="button" class="adm-btn adm-btn--ghost adm-btn--sm"
                        @click="clear">Batalkan</button>
                    <button type="button" class="adm-btn adm-btn--line adm-btn--sm" @click="open">Ganti</button>
                </span>
            </figcaption>
        </figure>

        <button v-else type="button" class="adm-drop" :class="{ 'is-over': over }" :aria-describedby="describedby"
            :aria-invalid="invalid" @click="open" @dragenter.prevent="over = true" @dragover.prevent="over = true"
            @dragleave.prevent="over = false" @drop.prevent="onDrop">
            <Icon :icon="iconUpload" aria-hidden="true" />
            <span class="adm-drop__title">Tarik {{ multiple ? 'foto' : 'gambar' }} ke sini atau <u>pilih file</u></span>
            <span>{{ hint }}</span>
        </button>

        <p v-if="problem" class="adm-error" role="alert" style="margin-top: 6px">
            <Icon :icon="iconError" aria-hidden="true" />
            {{ problem }}
        </p>
    </div>
</template>

<script setup>
// Picks one image (v-model holds the File, `current` is the URL of the image already saved),
// or several at once with `multiple` (then it only emits `files`).
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { Icon } from '@iconify/vue';
import iconUpload from '@iconify-icons/solar/gallery-add-linear';
import iconError from '@iconify-icons/solar/danger-circle-bold';
import { fileSize } from '../../lib/adminFormat';

const BYTES_PER_MB = 1024 * 1024;

const props = defineProps({
    modelValue: { type: [Object, null], default: null },
    current: { type: String, default: null },
    id: { type: String, default: undefined },
    describedby: { type: String, default: undefined },
    invalid: { type: String, default: undefined },
    accept: { type: String, default: 'image/jpeg,image/png' },
    maxMb: { type: Number, default: 10 },
    ratio: { type: String, default: '4 / 3' },
    fit: { type: String, default: 'cover' },
    hint: { type: String, default: 'JPG atau PNG, maksimal 10 MB' },
    multiple: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'files']);

const input = ref(null);
const over = ref(false);
const problem = ref('');
const currentBroken = ref(false);
const previewUrl = ref(null);

const releasePreview = () => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = null;
};

watch(
    () => props.modelValue,
    (file) => {
        releasePreview();
        if (file) previewUrl.value = URL.createObjectURL(file);
    },
    { immediate: true },
);

watch(
    () => props.current,
    () => {
        currentBroken.value = false;
    },
);

onBeforeUnmount(releasePreview);

const shown = computed(() => previewUrl.value || (props.current && !currentBroken.value ? props.current : null));

const open = () => input.value?.click();

const accepted = (file) => {
    if (!props.accept.split(',').includes(file.type)) return 'File harus berupa gambar JPG atau PNG.';
    if (file.size > props.maxMb * BYTES_PER_MB) return `Ukuran file maksimal ${props.maxMb} MB.`;
    return '';
};

const take = (fileList) => {
    const files = Array.from(fileList ?? []);
    if (!files.length) return;
    problem.value = '';

    if (props.multiple) {
        const good = files.filter((file) => !accepted(file));
        if (good.length < files.length) problem.value = `${files.length - good.length} file dilewati: harus JPG atau PNG, maksimal ${props.maxMb} MB.`;
        if (good.length) emit('files', good);
        return;
    }

    const reason = accepted(files[0]);
    if (reason) {
        problem.value = reason;
        return;
    }
    emit('update:modelValue', files[0]);
};

const onPick = (event) => {
    take(event.target.files);
    event.target.value = '';
};

const onDrop = (event) => {
    over.value = false;
    take(event.dataTransfer?.files);
};

const clear = () => {
    problem.value = '';
    emit('update:modelValue', null);
};
</script>
