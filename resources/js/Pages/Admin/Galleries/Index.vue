<template>
    <Head>
        <title>Galeri - GLP INDTIM</title>
    </Head>

    <div ref="root" class="adm-page">
        <PageHead title="Galeri" :description="summary">
            <template #actions>
                <button type="button" class="adm-btn adm-btn--line" @click="openLinks">
                    <Icon :icon="iconLink" aria-hidden="true" />
                    Tambah posting Instagram
                </button>
                <button type="button" class="adm-btn adm-btn--primary" @click="openUpload">
                    <Icon :icon="iconUpload" aria-hidden="true" />
                    Unggah foto
                </button>
            </template>
        </PageHead>

        <section v-if="!galleries.length" class="adm-list" data-reveal>
            <EmptyState :icon="iconPhotos" title="Belum ada foto"
                text="Bagian Galeri di beranda dan halaman Galeri baru tampil setelah ada foto.">
                <button type="button" class="adm-btn adm-btn--primary" @click="openUpload">
                    <Icon :icon="iconUpload" aria-hidden="true" />
                    Unggah foto
                </button>
            </EmptyState>
        </section>

        <TransitionGroup v-else tag="ul" class="adm-grid" :css="false" data-reveal @enter="onTileEnter"
            @leave="onRowLeave">
            <li v-for="photo in galleries" :key="photo.id" class="adm-tile" :data-id="photo.id">
                <button type="button" class="adm-tile__open" @click="openEdit(photo)">
                    <img :src="storageUrl(photo.image)" :alt="photo.description || 'Foto galeri tanpa deskripsi'"
                        loading="lazy" @error="$event.target.style.visibility = 'hidden'" />
                </button>
                <p class="adm-tile__caption" :class="{ 'is-blank': !photo.description }">
                    {{ photo.description || 'Tanpa deskripsi' }}
                </p>
                <div class="adm-tile__actions">
                    <button type="button" class="adm-btn adm-btn--icon adm-btn--ghost adm-btn--sm" title="Edit"
                        @click="openEdit(photo)">
                        <Icon :icon="iconEdit" aria-hidden="true" />
                        <span class="adm-sr">Edit foto</span>
                    </button>
                    <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm" title="Hapus"
                        @click="askDelete(photo)">
                        <Icon :icon="iconTrash" aria-hidden="true" />
                        <span class="adm-sr">Hapus foto</span>
                    </button>
                </div>
            </li>
        </TransitionGroup>

        <!-- Instagram posts: only the link is kept, the public page shows the post as an embed. -->
        <header class="adm-subhead" data-reveal>
            <div>
                <h2 id="adm-instagram" class="adm-h2">Posting Instagram</h2>
                <p>Tampil sebagai embed di halaman Galeri, di bawah foto. Hanya posting dari akun publik yang bisa tampil.</p>
            </div>
        </header>

        <section class="adm-list" data-reveal aria-labelledby="adm-instagram">
            <EmptyState v-if="!instagramPosts.length" :icon="iconCamera" title="Belum ada posting Instagram"
                text="Tempel tautan posting, dan posting itu tampil di halaman Galeri langsung dari Instagram.">
                <button type="button" class="adm-btn adm-btn--line" @click="openLinks">
                    <Icon :icon="iconLink" aria-hidden="true" />
                    Tambah posting Instagram
                </button>
            </EmptyState>

            <TransitionGroup v-else tag="ul" :css="false" @leave="onPostLeave">
                <li v-for="post in instagramPosts" :key="post.id" class="adm-item" :data-id="post.id" data-reveal-row>
                    <Thumb variant="round" :icon="iconCamera" />

                    <div class="adm-item__main">
                        <a :href="post.url" class="adm-item__title" target="_blank" rel="noopener">{{ shortUrl(post) }}</a>
                        <p class="adm-item__meta">
                            {{ kindLabel(post) }} · ditambahkan {{ timeAgo(post.created_at) }}
                        </p>
                    </div>

                    <div class="adm-item__actions">
                        <a :href="post.url" class="adm-btn adm-btn--line adm-btn--sm" target="_blank" rel="noopener">
                            <Icon :icon="iconOpen" aria-hidden="true" />
                            Buka
                            <span class="adm-sr">{{ shortUrl(post) }} di Instagram, tab baru</span>
                        </a>
                        <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                            title="Hapus" @click="askDeletePost(post)">
                            <Icon :icon="iconTrash" aria-hidden="true" />
                            <span class="adm-sr">Hapus {{ shortUrl(post) }} dari galeri</span>
                        </button>
                    </div>
                </li>
            </TransitionGroup>
        </section>

        <!-- Add Instagram posts: one link per line. -->
        <Modal :open="linksOpen" title="Tambah posting Instagram" form :busy="linksForm.processing"
            @close="linksOpen = false" @submit="saveLinks">
            <div class="adm-fields">
                <Field v-slot="field" label="Tautan posting" required :error="linksForm.errors.links"
                    hint="Satu tautan per baris, maksimal 20. Salin dari menu Bagikan → Salin tautan di Instagram.">
                    <textarea v-model="linksForm.links" class="adm-textarea" rows="6" spellcheck="false"
                        placeholder="https://www.instagram.com/p/…" :id="field.id"
                        :aria-describedby="field.describedby" :aria-invalid="field.invalid" data-autofocus></textarea>
                </Field>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="linksForm.processing"
                    @click="linksOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary"
                    :disabled="linksForm.processing || !linksForm.links.trim()">
                    <span v-if="linksForm.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ linksForm.processing ? 'Menambahkan…' : 'Tambahkan' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="postConfirmOpen" title="Hapus posting dari galeri?"
            :fallback="`${doomedPost ? shortUrl(doomedPost) : 'Posting ini'} tidak lagi tampil di halaman Galeri. Posting aslinya di Instagram tidak terpengaruh.`"
            :with-file="false" :busy="deletingPost" @close="postConfirmOpen = false" @confirm="destroyPost" />

        <!-- Upload: several photos in one go, sent one after another. -->
        <Modal :open="uploadOpen" title="Unggah foto" size="lg" form :busy="uploading" @close="closeUpload"
            @submit="upload">
            <ImageDrop multiple hint="JPG atau PNG, maksimal 10 MB per foto. Boleh pilih beberapa sekaligus."
                @files="addFiles" />

            <ul v-if="queue.length" class="adm-queue">
                <li v-for="entry in queue" :key="entry.id" class="adm-queue__row">
                    <span class="adm-thumb"><img :src="entry.preview" alt="" /></span>
                    <div class="adm-queue__main">
                        <input v-model="entry.description" type="text" class="adm-input" maxlength="255"
                            placeholder="Deskripsi (opsional)" :aria-label="`Deskripsi untuk ${entry.file.name}`"
                            :disabled="uploading || entry.state === 'done'" />
                        <span :class="entry.state === 'error' ? 'adm-error' : 'adm-hint'">
                            {{ entry.state === 'error' ? entry.error : `${entry.file.name} · ${fileSize(entry.file.size)}` }}
                        </span>
                    </div>
                    <span class="adm-queue__state">
                        <span v-if="entry.state === 'sending'" class="adm-spin" role="img" aria-label="Sedang diunggah"></span>
                        <Icon v-else-if="entry.state === 'done'" :icon="iconDone" class="is-done" aria-label="Terunggah" />
                        <button v-else type="button" class="adm-btn adm-btn--icon adm-btn--ghost adm-btn--sm"
                            :disabled="uploading" @click="removeEntry(entry)">
                            <Icon :icon="iconRemove" aria-hidden="true" />
                            <span class="adm-sr">Keluarkan {{ entry.file.name }}</span>
                        </button>
                    </span>
                </li>
            </ul>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="uploading" @click="closeUpload">
                    Batal
                </button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="uploading || !pending.length">
                    <span v-if="uploading" class="adm-spin" aria-hidden="true"></span>
                    {{ uploadLabel }}
                </button>
            </template>
        </Modal>

        <!-- Edit one photo -->
        <Modal :open="editOpen" title="Edit foto" form :busy="form.processing" @close="editOpen = false"
            @submit="saveEdit">
            <div class="adm-fields">
                <Field v-slot="field" label="Foto" :error="form.errors.image">
                    <ImageDrop v-model="form.image" :current="storageUrl(editing?.image)" :id="field.id"
                        :describedby="field.describedby" :invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Deskripsi" :error="form.errors.description"
                    hint="Opsional. Tampil sebagai keterangan foto.">
                    <textarea v-model="form.description" class="adm-textarea" rows="3" maxlength="255" :id="field.id"
                        :aria-describedby="field.describedby" :aria-invalid="field.invalid"></textarea>
                </Field>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="form.processing"
                    @click="editOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="form.processing">
                    <span v-if="form.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ form.processing ? 'Menyimpan…' : 'Simpan perubahan' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="confirmOpen" title="Hapus foto?" :name="doomed?.description ?? ''"
            fallback="Foto ini akan dihapus permanen dari galeri." :with-file="false" :thumb="storageUrl(doomed?.image)"
            :busy="deleting" @close="confirmOpen = false" @confirm="destroy" />
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconUpload from '@iconify-icons/solar/upload-minimalistic-linear';
import iconPhotos from '@iconify-icons/solar/gallery-wide-linear';
import iconEdit from '@iconify-icons/solar/pen-2-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import iconDone from '@iconify-icons/solar/check-circle-bold';
import iconRemove from '@iconify-icons/solar/close-circle-linear';
import iconLink from '@iconify-icons/solar/link-linear';
import iconCamera from '@iconify-icons/solar/camera-linear';
import iconOpen from '@iconify-icons/solar/square-arrow-right-up-linear';
import PageHead from '../../../Components/Admin/PageHead.vue';
import Thumb from '../../../Components/Admin/Thumb.vue';
import EmptyState from '../../../Components/Admin/EmptyState.vue';
import Modal from '../../../Components/Admin/Modal.vue';
import Field from '../../../Components/Admin/Field.vue';
import ImageDrop from '../../../Components/Admin/ImageDrop.vue';
import ConfirmDelete from '../../../Components/Admin/ConfirmDelete.vue';
import { fileSize, storageUrl, timeAgo } from '../../../lib/adminFormat';
import { popIn, popOut, revealPage } from '../../../lib/adminMotion';
import { useDelete } from '../../../lib/adminList';
import { toast } from '../../../lib/toast';

const PATH = '/admin/galleries';

const props = defineProps({
    // Every photo, newest first: { id, image, description }
    galleries: { type: Array, required: true },
    // Instagram posts shown as embeds, newest first: { id, kind, shortcode, url, created_at }
    instagramPosts: { type: Array, default: () => [] },
});

const root = ref(null);
const summary = computed(() => {
    const parts = [];
    if (props.galleries.length) parts.push(`${props.galleries.length} foto`);
    if (props.instagramPosts.length) parts.push(`${props.instagramPosts.length} posting Instagram`);
    return parts.length ? `${parts.join(' · ')} · tampil di halaman Galeri` : 'Foto kegiatan yayasan.';
});

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete((photo) => `${PATH}/${photo.id}`, 'Foto dihapus', popOut);

// New tiles pop in, but not the ones that are there when the page opens.
let mounted = false;
const onTileEnter = (el, done) => (mounted ? popIn(el, done) : done());

// Upload queue: [{ id, file, preview, description, state: 'waiting' | 'sending' | 'done' | 'error', error }]
const uploadOpen = ref(false);
const uploading = ref(false);
const queue = reactive([]);
let nextEntryId = 1;

const pending = computed(() => queue.filter((entry) => entry.state === 'waiting' || entry.state === 'error'));
const uploadLabel = computed(() => {
    if (uploading.value) {
        const sent = queue.filter((entry) => entry.state === 'done').length;
        return `Mengunggah ${Math.min(sent + 1, queue.length)} dari ${queue.length}…`;
    }
    return pending.value.length > 1 ? `Unggah ${pending.value.length} foto` : 'Unggah foto';
});

const clearQueue = () => {
    queue.forEach((entry) => URL.revokeObjectURL(entry.preview));
    queue.splice(0);
};

const openUpload = () => {
    clearQueue();
    uploadOpen.value = true;
};

const closeUpload = () => {
    uploadOpen.value = false;
};

const addFiles = (files) => {
    files.forEach((file) => {
        queue.push({ id: nextEntryId++, file, preview: URL.createObjectURL(file), description: '', state: 'waiting', error: '' });
    });
};

const removeEntry = (entry) => {
    URL.revokeObjectURL(entry.preview);
    queue.splice(queue.indexOf(entry), 1);
};

// One request per photo: the server stores a single image per call.
const send = (entry) =>
    new Promise((resolve) => {
        const data = new FormData();
        data.append('image', entry.file);
        if (entry.description.trim()) data.append('description', entry.description.trim());

        entry.state = 'sending';
        router.post(PATH, data, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                entry.state = 'done';
                resolve(true);
            },
            onError: (errors) => {
                entry.state = 'error';
                entry.error = errors.image ?? errors.description ?? 'Gagal diunggah.';
                resolve(false);
            },
        });
    });

const upload = async () => {
    if (uploading.value || !pending.value.length) return;
    uploading.value = true;

    let sent = 0;
    for (const entry of [...pending.value]) {
        if (await send(entry)) sent += 1;
    }
    uploading.value = false;

    const failed = queue.filter((entry) => entry.state === 'error').length;
    if (sent) toast(sent > 1 ? `${sent} foto diunggah` : 'Foto diunggah');
    if (failed) {
        toast.error(`${failed} foto gagal diunggah.`);
    } else {
        closeUpload();
    }
};

// Edit one photo
const editOpen = ref(false);
const editing = ref(null);
const form = useForm({ image: null, description: '' });

const openEdit = (photo) => {
    editing.value = photo;
    form.defaults({ image: null, description: photo.description ?? '' });
    form.reset();
    form.clearErrors();
    editOpen.value = true;
};

const saveEdit = () => {
    if (form.processing) return;
    form
        .transform((data) => {
            const payload = { description: data.description ?? '', _method: 'PUT' };
            if (data.image) payload.image = data.image;
            return payload;
        })
        .post(`${PATH}/${editing.value.id}`, {
            forceFormData: true,
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                editOpen.value = false;
                toast('Foto diperbarui');
            },
        });
};

// Instagram posts
const KIND_LABELS = { p: 'Posting', reel: 'Reel', tv: 'Video' };
const kindLabel = (post) => KIND_LABELS[post.kind] ?? 'Posting';
const shortUrl = (post) => `instagram.com/${post.kind}/${post.shortcode}`;

const {
    doomed: doomedPost,
    confirmOpen: postConfirmOpen,
    deleting: deletingPost,
    askDelete: askDeletePost,
    destroy: destroyPost,
    onRowLeave: onPostLeave,
} = useDelete((post) => `${PATH}/instagram/${post.id}`, 'Posting dihapus dari galeri');

const linksOpen = ref(false);
const linksForm = useForm({ links: '' });

const openLinks = () => {
    linksForm.reset();
    linksForm.clearErrors();
    linksOpen.value = true;
};

const saveLinks = () => {
    if (linksForm.processing || !linksForm.links.trim()) return;
    const before = props.instagramPosts.length;
    linksForm.post(`${PATH}/instagram`, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            linksOpen.value = false;
            const added = props.instagramPosts.length - before;
            toast(added > 1 ? `${added} posting ditambahkan` : 'Posting ditambahkan');
        },
    });
};

let finishReveal = () => {};
onMounted(() => {
    finishReveal = revealPage(root.value);
    mounted = true;
});
onBeforeUnmount(() => {
    finishReveal();
    clearQueue();
});
</script>
