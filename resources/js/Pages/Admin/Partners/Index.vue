<template>
    <Head>
        <title>Logo Partner - GLP INDTIM</title>
    </Head>

    <div ref="root" class="adm-page">
        <PageHead title="Logo Partner" :description="summary">
            <template #actions>
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah partner
                </button>
            </template>
        </PageHead>

        <div v-if="partners.total > 0 || filters.q" class="adm-toolbar" data-reveal>
            <SearchBox v-model="search" placeholder="Cari nama partner…" />
        </div>

        <section class="adm-list" :class="{ 'is-busy': loading }" data-reveal aria-label="Daftar partner"
            :aria-busy="loading">
            <EmptyState v-if="!partners.data.length && filters.q" :icon="iconSearch" title="Tidak ada hasil"
                :text="`Tidak ada partner dengan nama “${filters.q}”.`">
                <button type="button" class="adm-btn adm-btn--line" @click="search = ''">Tampilkan semua</button>
            </EmptyState>

            <EmptyState v-else-if="!partners.data.length" :icon="iconPartner" title="Belum ada partner"
                text="Deretan logo mitra di beranda baru tampil setelah ada minimal satu partner.">
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah partner
                </button>
            </EmptyState>

            <template v-else>
                <TransitionGroup tag="ul" :css="false" @leave="onRowLeave">
                    <li v-for="item in partners.data" :key="item.id" class="adm-item" :data-id="item.id" data-reveal-row>
                        <Thumb :src="storageUrl(item.logo)" variant="logo" :icon="iconPartner" />

                        <div class="adm-item__main">
                            <span class="adm-item__title">{{ item.name }}</span>
                            <p class="adm-item__meta">
                                <a :href="item.link" target="_blank" rel="noopener">{{ item.link }}</a>
                            </p>
                        </div>

                        <div class="adm-item__actions">
                            <button type="button" class="adm-btn adm-btn--line adm-btn--sm" @click="openEdit(item)">
                                <Icon :icon="iconEdit" aria-hidden="true" />
                                Edit
                                <span class="adm-sr">partner {{ item.name }}</span>
                            </button>
                            <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                                title="Hapus" @click="askDelete(item)">
                                <Icon :icon="iconTrash" aria-hidden="true" />
                                <span class="adm-sr">Hapus partner {{ item.name }}</span>
                            </button>
                        </div>
                    </li>
                </TransitionGroup>
                <Pager :paginator="partners" />
            </template>
        </section>

        <Modal :open="formOpen" :title="editing ? 'Edit partner' : 'Tambah partner'" form :busy="form.processing"
            @close="formOpen = false" @submit="submit">
            <div class="adm-fields">
                <Field v-slot="field" label="Logo" required :error="form.errors.logo">
                    <ImageDrop v-model="form.logo" :current="storageUrl(editing?.logo)" ratio="5 / 2" fit="contain"
                        :id="field.id" :describedby="field.describedby" :invalid="field.invalid"
                        hint="JPG atau PNG, maksimal 10 MB. Latar putih atau transparan paling rapi." />
                </Field>

                <Field v-slot="field" label="Nama" required :error="form.errors.name">
                    <input v-model="form.name" type="text" class="adm-input" maxlength="255" autocomplete="off"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>

                <Field v-slot="field" label="Tautan" required :error="form.errors.link"
                    hint="Situs web atau media sosial partner.">
                    <div class="adm-affix">
                        <span class="adm-affix__lead"><Icon :icon="iconLink" aria-hidden="true" /></span>
                        <input v-model="form.link" type="url" inputmode="url" class="adm-input" maxlength="255"
                            autocomplete="off" placeholder="https://" :id="field.id"
                            :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                    </div>
                </Field>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="form.processing"
                    @click="formOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="form.processing">
                    <span v-if="form.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ form.processing ? 'Menyimpan…' : editing ? 'Simpan perubahan' : 'Simpan partner' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="confirmOpen" title="Hapus partner?" :name="doomed?.name" :thumb="storageUrl(doomed?.logo)"
            thumb-variant="logo" :busy="deleting" @close="confirmOpen = false" @confirm="destroy" />
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconAdd from '@iconify-icons/solar/add-circle-linear';
import iconSearch from '@iconify-icons/solar/magnifer-linear';
import iconPartner from '@iconify-icons/solar/medal-ribbon-star-linear';
import iconLink from '@iconify-icons/solar/link-linear';
import iconEdit from '@iconify-icons/solar/pen-2-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import PageHead from '../../../Components/Admin/PageHead.vue';
import SearchBox from '../../../Components/Admin/SearchBox.vue';
import EmptyState from '../../../Components/Admin/EmptyState.vue';
import Thumb from '../../../Components/Admin/Thumb.vue';
import Pager from '../../../Components/Admin/Pager.vue';
import Modal from '../../../Components/Admin/Modal.vue';
import Field from '../../../Components/Admin/Field.vue';
import ImageDrop from '../../../Components/Admin/ImageDrop.vue';
import ConfirmDelete from '../../../Components/Admin/ConfirmDelete.vue';
import { storageUrl } from '../../../lib/adminFormat';
import { revealPage } from '../../../lib/adminMotion';
import { useDelete, useLiveSearch } from '../../../lib/adminList';
import { toast } from '../../../lib/toast';

const PATH = '/admin/partners';

const props = defineProps({
    // Laravel paginator
    partners: { type: Object, required: true },
    // { q }
    filters: { type: Object, required: true },
});

const root = ref(null);
const summary = computed(() => (props.partners.total ? `${props.partners.total} partner · tampil di beranda` : 'Logo mitra yang mendukung yayasan.'));

const { search, loading } = useLiveSearch((term) => (term ? `${PATH}?q=${encodeURIComponent(term)}` : PATH), () => props.filters.q);

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete((item) => `${PATH}/${item.id}`, 'Partner dihapus');

// Add / edit dialog
const formOpen = ref(false);
const editing = ref(null);
const form = useForm({ name: '', logo: null, link: '' });

const fill = (item) => {
    form.defaults({ name: item?.name ?? '', logo: null, link: item?.link ?? '' });
    form.reset();
    form.clearErrors();
};

const openCreate = () => {
    editing.value = null;
    fill(null);
    formOpen.value = true;
};

const openEdit = (item) => {
    editing.value = item;
    fill(item);
    formOpen.value = true;
};

for (const field of ['name', 'logo', 'link']) {
    watch(
        () => form[field],
        () => {
            if (form.errors[field]) form.clearErrors(field);
        },
    );
}

const validate = () => {
    const errors = {};
    if (!editing.value && !form.logo) errors.logo = 'Logo wajib diunggah.';
    if (!form.name.trim()) errors.name = 'Nama wajib diisi.';
    if (!form.link.trim()) errors.link = 'Tautan wajib diisi.';

    form.clearErrors();
    if (!Object.keys(errors).length) return true;
    form.setError(errors);
    return false;
};

const submit = () => {
    if (form.processing || !validate()) return;
    const target = editing.value;

    form
        .transform((data) => {
            const payload = { ...data };
            if (!payload.logo) delete payload.logo;
            if (target) payload._method = 'PUT';
            return payload;
        })
        .post(target ? `${PATH}/${target.id}` : PATH, {
            forceFormData: true,
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                formOpen.value = false;
                toast(target ? 'Partner diperbarui' : 'Partner ditambahkan');
            },
        });
};

let finishReveal = () => {};
onMounted(() => {
    finishReveal = revealPage(root.value);
});
onBeforeUnmount(() => finishReveal());
</script>
