<template>
    <Head>
        <title>Testimoni - GLP INDTIM</title>
    </Head>

    <div ref="root" class="adm-page">
        <PageHead title="Testimoni" :description="summary">
            <template #actions>
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah testimoni
                </button>
            </template>
        </PageHead>

        <div v-if="testimonials.total > 0 || filters.q" class="adm-toolbar" data-reveal>
            <SearchBox v-model="search" placeholder="Cari nama atau isi testimoni…" />
        </div>

        <section class="adm-list" :class="{ 'is-busy': loading }" data-reveal aria-label="Daftar testimoni"
            :aria-busy="loading">
            <EmptyState v-if="!testimonials.data.length && filters.q" :icon="iconSearch" title="Tidak ada hasil"
                :text="`Tidak ada testimoni yang cocok dengan “${filters.q}”.`">
                <button type="button" class="adm-btn adm-btn--line" @click="search = ''">Tampilkan semua</button>
            </EmptyState>

            <EmptyState v-else-if="!testimonials.data.length" :icon="iconQuote" title="Belum ada testimoni"
                text="Bagian Testimoni di beranda baru tampil setelah ada minimal satu testimoni.">
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah testimoni
                </button>
            </EmptyState>

            <template v-else>
                <TransitionGroup tag="ul" :css="false" @leave="onRowLeave">
                    <li v-for="item in testimonials.data" :key="item.id" class="adm-item" :data-id="item.id"
                        data-reveal-row>
                        <Thumb :src="storageUrl(item.photo)" variant="round" :icon="iconPerson" />

                        <div class="adm-item__main">
                            <span class="adm-item__title">{{ item.name }}</span>
                            <p class="adm-item__meta">{{ item.title }}</p>
                            <p class="adm-item__quote">{{ item.testimonial }}</p>
                        </div>

                        <div class="adm-item__actions">
                            <button type="button" class="adm-btn adm-btn--line adm-btn--sm" @click="openEdit(item)">
                                <Icon :icon="iconEdit" aria-hidden="true" />
                                Edit
                                <span class="adm-sr">testimoni {{ item.name }}</span>
                            </button>
                            <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                                title="Hapus" @click="askDelete(item)">
                                <Icon :icon="iconTrash" aria-hidden="true" />
                                <span class="adm-sr">Hapus testimoni {{ item.name }}</span>
                            </button>
                        </div>
                    </li>
                </TransitionGroup>
                <Pager :paginator="testimonials" />
            </template>
        </section>

        <Modal :open="formOpen" :title="editing ? 'Edit testimoni' : 'Tambah testimoni'" form :busy="form.processing"
            @close="formOpen = false" @submit="submit">
            <div class="adm-fields">
                <Field v-slot="field" label="Foto" required :error="form.errors.photo">
                    <ImageDrop v-model="form.photo" :current="storageUrl(editing?.photo)" ratio="5 / 2" fit="contain"
                        :id="field.id" :describedby="field.describedby" :invalid="field.invalid"
                        hint="JPG atau PNG, maksimal 10 MB. Foto persegi (1:1) paling pas." />
                </Field>

                <div class="adm-fields adm-fields--2">
                    <Field v-slot="field" label="Nama" required :error="form.errors.name">
                        <input v-model="form.name" type="text" class="adm-input" maxlength="255" autocomplete="off"
                            :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                    </Field>
                    <Field v-slot="field" label="Gelar / peran" required :error="form.errors.title">
                        <input v-model="form.title" type="text" class="adm-input" maxlength="255" autocomplete="off"
                            placeholder="mis. Alumni GLP" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                </div>

                <Field v-slot="field" label="Testimoni" required :error="form.errors.testimonial"
                    :hint="`${form.testimonial.length} karakter`">
                    <textarea v-model="form.testimonial" class="adm-textarea" rows="5" :id="field.id"
                        :aria-describedby="field.describedby" :aria-invalid="field.invalid"></textarea>
                </Field>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="form.processing"
                    @click="formOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="form.processing">
                    <span v-if="form.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ form.processing ? 'Menyimpan…' : editing ? 'Simpan perubahan' : 'Simpan testimoni' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="confirmOpen" title="Hapus testimoni?" :name="doomed ? `Testimoni ${doomed.name}` : ''"
            :thumb="storageUrl(doomed?.photo)" thumb-variant="round" :busy="deleting" @close="confirmOpen = false"
            @confirm="destroy" />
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
import iconQuote from '@iconify-icons/solar/chat-round-line-linear';
import iconPerson from '@iconify-icons/solar/user-circle-linear';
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

const PATH = '/admin/testimonials';

const props = defineProps({
    // Laravel paginator
    testimonials: { type: Object, required: true },
    // { q }
    filters: { type: Object, required: true },
});

const root = ref(null);
const summary = computed(() => (props.testimonials.total ? `${props.testimonials.total} testimoni · tampil di beranda` : 'Cerita singkat dari anggota dan alumni.'));

const { search, loading } = useLiveSearch((term) => (term ? `${PATH}?q=${encodeURIComponent(term)}` : PATH), () => props.filters.q);

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete((item) => `${PATH}/${item.id}`, 'Testimoni dihapus');

// Add / edit dialog
const formOpen = ref(false);
const editing = ref(null);
const form = useForm({ name: '', title: '', photo: null, testimonial: '' });

const fill = (item) => {
    form.defaults({ name: item?.name ?? '', title: item?.title ?? '', photo: null, testimonial: item?.testimonial ?? '' });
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

for (const field of ['name', 'title', 'photo', 'testimonial']) {
    watch(
        () => form[field],
        () => {
            if (form.errors[field]) form.clearErrors(field);
        },
    );
}

const validate = () => {
    const errors = {};
    if (!editing.value && !form.photo) errors.photo = 'Foto wajib diunggah.';
    if (!form.name.trim()) errors.name = 'Nama wajib diisi.';
    if (!form.title.trim()) errors.title = 'Gelar atau peran wajib diisi.';
    if (!form.testimonial.trim()) errors.testimonial = 'Testimoni wajib diisi.';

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
            if (!payload.photo) delete payload.photo;
            if (target) payload._method = 'PUT';
            return payload;
        })
        .post(target ? `${PATH}/${target.id}` : PATH, {
            forceFormData: true,
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                formOpen.value = false;
                toast(target ? 'Testimoni diperbarui' : 'Testimoni ditambahkan');
            },
        });
};

let finishReveal = () => {};
onMounted(() => {
    finishReveal = revealPage(root.value);
});
onBeforeUnmount(() => finishReveal());
</script>
