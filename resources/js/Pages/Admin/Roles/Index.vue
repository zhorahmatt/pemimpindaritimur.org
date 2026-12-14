<template>
    <Head>
        <title>Peran - GLP INDTIM</title>
    </Head>

    <div ref="root" class="adm-page">
        <PageHead title="Peran" description="Peran menentukan halaman admin yang bisa dibuka seorang pengguna."
            :back="{ href: '/admin/user', label: 'Pengguna' }">
            <template #actions>
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah peran
                </button>
            </template>
        </PageHead>

        <section class="adm-list" data-reveal aria-label="Daftar peran">
            <TransitionGroup tag="ul" :css="false" @leave="onRowLeave">
                <li v-for="role in roles" :key="role.id" class="adm-item" :data-id="role.id" data-reveal-row>
                    <Thumb variant="round" :icon="role.is_system ? iconSystem : iconRole" />

                    <div class="adm-item__main">
                        <span class="adm-item__title">{{ role.name }}</span>
                        <p v-if="role.description" class="adm-item__meta">{{ role.description }}</p>
                        <p class="adm-chips">
                            <span v-if="role.is_system" class="adm-chip">Semua halaman</span>
                            <span v-if="role.is_system" class="adm-chip">Pengguna dan peran</span>
                            <template v-else>
                                <span v-for="label in labelsOf(role)" :key="label" class="adm-chip">{{ label }}</span>
                            </template>
                        </p>
                    </div>

                    <Link :href="`/admin/user?role=${role.id}`" class="adm-item__side">
                        {{ role.users_count }} pengguna
                    </Link>

                    <span v-if="role.is_system" class="adm-locked">
                        <Icon :icon="iconLock" aria-hidden="true" />
                        Peran bawaan
                    </span>
                    <div v-else class="adm-item__actions">
                        <button type="button" class="adm-btn adm-btn--line adm-btn--sm" @click="openEdit(role)">
                            <Icon :icon="iconEdit" aria-hidden="true" />
                            Edit
                            <span class="adm-sr">peran {{ role.name }}</span>
                        </button>
                        <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                            title="Hapus" @click="askDelete(role)">
                            <Icon :icon="iconTrash" aria-hidden="true" />
                            <span class="adm-sr">Hapus peran {{ role.name }}</span>
                        </button>
                    </div>
                </li>
            </TransitionGroup>
        </section>

        <Modal :open="formOpen" :title="editing ? 'Edit peran' : 'Tambah peran'" size="lg" form
            :busy="form.processing" @close="formOpen = false" @submit="submit">
            <div class="adm-fields">
                <div class="adm-fields adm-fields--2">
                    <Field v-slot="field" label="Nama peran" required :error="form.errors.name">
                        <input v-model="form.name" type="text" class="adm-input" maxlength="60" autocomplete="off"
                            placeholder="mis. Penulis blog" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                    <Field v-slot="field" label="Keterangan" :error="form.errors.description">
                        <input v-model="form.description" type="text" class="adm-input" maxlength="255"
                            autocomplete="off" placeholder="Opsional" :id="field.id"
                            :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                    </Field>
                </div>

                <Field label="Halaman yang bisa dibuka" required :error="form.errors.permissions"
                    :hint="`${form.permissions.length} dari ${allKeys.length} halaman dipilih. Dashboard dan Akun saya selalu bisa dibuka.`">
                    <div>
                        <fieldset v-for="group in groups" :key="group.label" class="adm-checks">
                            <legend class="adm-sr">{{ group.label }}</legend>
                            <div class="adm-checks__head">
                                <span aria-hidden="true">{{ group.label }}</span>
                                <button type="button" class="adm-checks__all" @click="toggleGroup(group)">
                                    {{ hasAll(group) ? 'Kosongkan' : 'Pilih semua' }}
                                    <span class="adm-sr">di {{ group.label }}</span>
                                </button>
                            </div>
                            <label v-for="item in group.pages" :key="item.key" class="adm-check">
                                <input v-model="form.permissions" type="checkbox" :value="item.key" />
                                <span class="adm-check__text">
                                    <strong>{{ item.label }}</strong>
                                    <span>{{ item.description }}</span>
                                </span>
                            </label>
                        </fieldset>
                    </div>
                </Field>

                <p class="adm-note">
                    <Icon :icon="iconSystem" aria-hidden="true" />
                    <span>Mengatur pengguna dan peran hanya bisa dilakukan oleh peran Administrator.</span>
                </p>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="form.processing"
                    @click="formOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="form.processing">
                    <span v-if="form.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ form.processing ? 'Menyimpan…' : editing ? 'Simpan perubahan' : 'Tambah peran' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="confirmOpen" title="Hapus peran?" :name="doomed ? `Peran ${doomed.name}` : ''"
            :with-file="false" :busy="deleting" @close="confirmOpen = false" @confirm="destroy" />
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
// Roles (Administrator only): a name plus the list of admin pages the role may open.
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconAdd from '@iconify-icons/solar/add-circle-linear';
import iconRole from '@iconify-icons/solar/shield-user-linear';
import iconSystem from '@iconify-icons/solar/shield-keyhole-linear';
import iconLock from '@iconify-icons/solar/lock-keyhole-minimalistic-linear';
import iconEdit from '@iconify-icons/solar/pen-2-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import PageHead from '../../../Components/Admin/PageHead.vue';
import Thumb from '../../../Components/Admin/Thumb.vue';
import Modal from '../../../Components/Admin/Modal.vue';
import Field from '../../../Components/Admin/Field.vue';
import ConfirmDelete from '../../../Components/Admin/ConfirmDelete.vue';
import { revealPage } from '../../../lib/adminMotion';
import { useDelete } from '../../../lib/adminList';
import { toast } from '../../../lib/toast';

const PATH = '/admin/roles';

const props = defineProps({
    // [{ id, name, description, permissions: [key], is_system, users_count }]
    roles: { type: Array, required: true },
    // Pages a role can be given: [{ label, pages: [{ key, label, description }] }]
    groups: { type: Array, required: true },
});

const root = ref(null);

const allPages = computed(() => props.groups.flatMap((group) => group.pages));
const allKeys = computed(() => allPages.value.map((item) => item.key));
const labelsOf = (role) => allPages.value.filter((item) => role.permissions.includes(item.key)).map((item) => item.label);

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete((role) => `${PATH}/${role.id}`, 'Peran dihapus');

// Add / edit dialog
const formOpen = ref(false);
const editing = ref(null);
const form = useForm({ name: '', description: '', permissions: [] });

const fill = (role) => {
    form.defaults({ name: role?.name ?? '', description: role?.description ?? '', permissions: [...(role?.permissions ?? [])] });
    form.reset();
    form.clearErrors();
};

const openCreate = () => {
    editing.value = null;
    fill(null);
    formOpen.value = true;
};

const openEdit = (role) => {
    editing.value = role;
    fill(role);
    formOpen.value = true;
};

const hasAll = (group) => group.pages.every((item) => form.permissions.includes(item.key));
const toggleGroup = (group) => {
    const keys = group.pages.map((item) => item.key);
    const rest = form.permissions.filter((key) => !keys.includes(key));
    form.permissions = hasAll(group) ? rest : [...rest, ...keys];
};

for (const field of ['name', 'description', 'permissions']) {
    watch(
        () => form[field],
        () => {
            if (form.errors[field]) form.clearErrors(field);
        },
    );
}

const validate = () => {
    const errors = {};
    if (!form.name.trim()) errors.name = 'Nama peran wajib diisi.';
    if (!form.permissions.length) errors.permissions = 'Pilih minimal satu halaman.';

    form.clearErrors();
    if (!Object.keys(errors).length) return true;
    form.setError(errors);
    return false;
};

const submit = () => {
    if (form.processing || !validate()) return;
    const target = editing.value;
    const options = {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            formOpen.value = false;
            toast(target ? 'Peran diperbarui' : 'Peran ditambahkan');
        },
    };

    if (target) form.put(`${PATH}/${target.id}`, options);
    else form.post(PATH, options);
};

let finishReveal = () => {};
onMounted(() => {
    finishReveal = revealPage(root.value);
});
onBeforeUnmount(() => finishReveal());
</script>
