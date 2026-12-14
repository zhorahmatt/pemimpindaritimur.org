<template>
    <form ref="root" class="adm-page" novalidate @submit.prevent="submit">
        <PageHead :title="item ? `Edit ${resource.noun}` : `Tambah ${resource.noun}`"
            :back="{ href: resource.path, label: resource.title }">
            <template v-if="item" #actions>
                <a v-if="item.status === 'published'" :href="`${resource.publicPath}/${item.slug}`" target="_blank"
                    rel="noopener" class="adm-btn adm-btn--line">
                    <Icon :icon="iconExternal" aria-hidden="true" />
                    Lihat di situs
                </a>
                <button type="button" class="adm-btn adm-btn--danger-ghost" @click="confirmOpen = true">
                    <Icon :icon="iconTrash" aria-hidden="true" />
                    Hapus
                </button>
            </template>
        </PageHead>

        <div class="adm-form">
            <div class="adm-form__col" data-reveal>
                <section class="adm-card">
                    <div class="adm-card__body adm-fields">
                        <Field v-slot="field" label="Judul" required :error="form.errors.title" :hint="addressHint">
                            <input v-model="form.title" type="text" class="adm-input adm-input--title" maxlength="255"
                                :placeholder="`Judul ${resource.noun}`" :id="field.id"
                                :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                        </Field>

                        <Field label="Isi" required :error="form.errors.content">
                            <div class="adm-editor">
                                <Editor v-model="form.content" :api-key="editorKey" :init="editorInit" />
                            </div>
                        </Field>
                    </div>
                </section>
            </div>

            <aside class="adm-form__col" data-reveal>
                <section class="adm-card">
                    <div class="adm-card__head">
                        <h2 class="adm-h2">Publikasi</h2>
                    </div>
                    <div class="adm-card__body adm-fields">
                        <Field label="Status" :error="form.errors.status"
                            :hint="form.status === 'published' ? 'Terlihat oleh pengunjung situs.' : 'Disimpan, tidak tampil di situs.'">
                            <Segmented v-slot="{ option }" v-model="form.status" :options="STATUS_OPTIONS">
                                <span class="adm-dot" :class="{ 'adm-dot--live': option.value === 'published' }"
                                    aria-hidden="true"></span>
                                {{ option.label }}
                            </Segmented>
                        </Field>

                        <Field v-slot="field" :label="resource.facetLabel" required :error="form.errors[resource.facet]">
                            <select v-model="form[resource.facet]" class="adm-select" :id="field.id"
                                :aria-describedby="field.describedby" :aria-invalid="field.invalid">
                                <option value="" disabled>Pilih {{ resource.facetLabel.toLowerCase() }}</option>
                                <option v-for="option in resource.facetOptions" :key="option" :value="option">
                                    {{ option }}
                                </option>
                            </select>
                        </Field>
                    </div>
                    <div class="adm-card__body">
                        <Toggle v-model="form.is_featured" label="Jadikan unggulan"
                            description="Ditampilkan lebih dulu dari yang lain." />
                    </div>
                </section>

                <section class="adm-card">
                    <div class="adm-card__head">
                        <h2 class="adm-h2">Gambar sampul <span class="adm-req" aria-hidden="true">*</span></h2>
                    </div>
                    <div class="adm-card__body">
                        <Field v-slot="field" :error="form.errors.image">
                            <ImageDrop v-model="form.image" :current="storageUrl(item?.image)" :id="field.id"
                                :describedby="field.describedby" :invalid="field.invalid"
                                hint="JPG atau PNG, maksimal 10 MB. Rasio 4:3 paling pas." />
                        </Field>
                    </div>
                </section>
            </aside>
        </div>

        <SaveBar :label="item ? 'Simpan perubahan' : `Simpan ${resource.noun}`" :dirty="form.isDirty"
            :processing="form.processing" :idle-text="item ? 'Tidak ada perubahan' : 'Isian bertanda * wajib diisi'">
            <Link :href="resource.path" class="adm-btn adm-btn--ghost">Batal</Link>
        </SaveBar>

        <ConfirmDelete v-if="item" :open="confirmOpen" :title="`Hapus ${resource.noun}?`" :name="item.title"
            :thumb="storageUrl(item.image)" :busy="deleting" @close="confirmOpen = false" @confirm="destroy" />
    </form>
</template>

<script setup>
// Create / edit form shared by Kegiatan, Program and Blog. Pass `item` to edit.
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import Editor from '@tinymce/tinymce-vue';
import iconExternal from '@iconify-icons/solar/arrow-right-up-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import PageHead from './PageHead.vue';
import Field from './Field.vue';
import Segmented from './Segmented.vue';
import Toggle from './Toggle.vue';
import ImageDrop from './ImageDrop.vue';
import SaveBar from './SaveBar.vue';
import ConfirmDelete from './ConfirmDelete.vue';
import { STATUS_OPTIONS, capitalize } from '../../lib/adminResources';
import { isBlankHtml, slugify, storageUrl } from '../../lib/adminFormat';
import { revealPage } from '../../lib/adminMotion';
import { toast } from '../../lib/toast';

const props = defineProps({
    // One entry of lib/adminResources.js
    resource: { type: Object, required: true },
    // The record being edited; leave out to create one.
    item: { type: Object, default: null },
});

const page = usePage();
const editorKey = computed(() => page.props.TinyMCEApiKey);
const facet = props.resource.facet;
const noun = capitalize(props.resource.noun);

const form = useForm({
    title: props.item?.title ?? '',
    slug: props.item?.slug ?? '',
    [facet]: props.item?.[facet] ?? '',
    image: null,
    content: props.item?.content ?? '',
    status: props.item?.status ?? 'published',
    is_featured: Boolean(props.item?.is_featured),
});

const editorInit = {
    menubar: false,
    plugins: 'advlist lists link emoticons autoresize',
    toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link emoticons',
    style_formats: [
        { title: 'Paragraf', block: 'p' },
        { title: 'Judul Besar', block: 'h2' },
        { title: 'Judul Sedang', block: 'h3' },
        { title: 'Judul Kecil', block: 'h4' },
    ],
    min_height: 360,
    max_height: 640,
    content_style: `
        @import url('https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700&display=swap');
        body { font-family: 'Archivo', sans-serif; font-size: 16px; line-height: 1.65; color: #120e0d; }
    `,
};

// The public address follows the title, as it always has.
watch(
    () => form.title,
    (title) => {
        form.slug = slugify(title);
    },
);

const addressHint = computed(() => `Alamat: ${window.location.host}${props.resource.publicPath}/${form.slug || '…'}`);

// An error goes away as soon as its field is touched again.
for (const field of ['title', 'content', facet, 'status', 'image']) {
    watch(
        () => form[field],
        () => {
            if (form.errors[field]) form.clearErrors(field);
        },
    );
}

const root = ref(null);

const showFirstError = async () => {
    await nextTick();
    root.value?.querySelector('.adm-field.is-invalid')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

// Checked here first so the messages are instant and in Indonesian; the server checks again.
const validate = () => {
    const errors = {};
    if (!form.title.trim()) errors.title = 'Judul wajib diisi.';
    if (isBlankHtml(form.content)) errors.content = 'Isi tidak boleh kosong.';
    if (!form[facet]) errors[facet] = `${props.resource.facetLabel} wajib dipilih.`;
    if (!form.status) errors.status = 'Status wajib dipilih.';
    if (!props.item && !form.image) errors.image = 'Gambar sampul wajib diunggah.';

    form.clearErrors();
    if (!Object.keys(errors).length) return true;
    form.setError(errors);
    return false;
};

const submit = () => {
    if (form.processing) return;
    if (!validate()) {
        toast.error('Ada isian yang belum lengkap.');
        showFirstError();
        return;
    }

    form
        .transform((data) => {
            const payload = { ...data, is_featured: data.is_featured ? '1' : '0' };
            if (!payload.image) delete payload.image;
            // Files cannot travel in a real PUT; Laravel reads the method from this field.
            if (props.item) payload._method = 'PUT';
            return payload;
        })
        .post(props.item ? `${props.resource.path}/${props.item.id}` : props.resource.path, {
            forceFormData: true,
            onSuccess: () => toast(props.item ? `${noun} diperbarui` : `${noun} ditambahkan`),
            onError: () => {
                toast.error('Periksa kembali isian yang ditandai.');
                showFirstError();
            },
        });
};

// Delete (edit only)
const confirmOpen = ref(false);
const deleting = ref(false);

const destroy = () => {
    deleting.value = true;
    router.delete(`${props.resource.path}/${props.item.id}`, {
        onSuccess: () => toast(`${noun} dihapus`),
        onError: () => toast.error('Gagal menghapus. Coba lagi.'),
        onFinish: () => (deleting.value = false),
    });
};

// Ctrl/Cmd + S saves.
const onKeydown = (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 's') {
        event.preventDefault();
        submit();
    }
};

let finishReveal = () => {};
onMounted(() => {
    window.addEventListener('keydown', onKeydown);
    finishReveal = revealPage(root.value);
});
onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    finishReveal();
});
</script>
