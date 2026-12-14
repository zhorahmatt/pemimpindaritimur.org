<template>
    <Head>
        <title>Pengguna - GLP INDTIM</title>
    </Head>

    <div ref="root" class="adm-page">
        <PageHead title="Pengguna" :description="summary">
            <template #actions>
                <Link href="/admin/roles" class="adm-btn adm-btn--line">
                    <Icon :icon="iconRole" aria-hidden="true" />
                    Kelola peran
                </Link>
                <button type="button" class="adm-btn adm-btn--primary" @click="openCreate">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah pengguna
                </button>
            </template>
        </PageHead>

        <div class="adm-toolbar" data-reveal>
            <nav class="adm-tabs" aria-label="Saring menurut peran">
                <Link v-for="tab in tabs" :key="tab.id ?? 'semua'" :href="urlFor({ role: tab.id })" class="adm-tab"
                    :aria-current="tab.id === filters.role ? 'true' : undefined" preserve-state preserve-scroll replace>
                    {{ tab.label }}
                    <span class="adm-tab__count">{{ tab.count }}</span>
                </Link>
            </nav>
            <SearchBox v-model="search" placeholder="Cari nama atau email…" />
        </div>

        <section class="adm-list" :class="{ 'is-busy': loading }" data-reveal aria-label="Daftar pengguna"
            :aria-busy="loading">
            <EmptyState v-if="!users.data.length" :icon="iconSearch" title="Tidak ada hasil"
                :text="filters.q ? `Tidak ada pengguna yang cocok dengan “${filters.q}”.` : 'Belum ada pengguna dengan peran ini.'">
                <Link href="/admin/user" class="adm-btn adm-btn--line" preserve-state>Tampilkan semua</Link>
            </EmptyState>

            <template v-else>
                <TransitionGroup tag="ul" :css="false" @leave="onRowLeave">
                    <li v-for="item in users.data" :key="item.id" class="adm-item" :data-id="item.id" data-reveal-row>
                        <span class="adm-avatar" aria-hidden="true">{{ initialsOf(item.name) }}</span>

                        <div class="adm-item__main">
                            <span class="adm-item__title">
                                {{ item.name }}
                                <span v-if="item.is_self" class="adm-you">Anda</span>
                            </span>
                            <p class="adm-item__meta">
                                <span>{{ item.email }}</span>
                                <span class="adm-sep" aria-hidden="true"></span>
                                <span>Ditambahkan {{ timeAgo(item.created_at) }}</span>
                            </p>
                        </div>

                        <span v-if="item.role" class="adm-status" :class="{ 'adm-status--key': item.role.is_system }">
                            {{ item.role.name }}
                        </span>
                        <span v-else class="adm-status adm-status--none">Belum ada peran</span>

                        <div class="adm-item__actions">
                            <button type="button" class="adm-btn adm-btn--line adm-btn--sm" @click="openEdit(item)">
                                <Icon :icon="iconEdit" aria-hidden="true" />
                                Edit
                                <span class="adm-sr">pengguna {{ item.name }}</span>
                            </button>
                            <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                                :disabled="item.is_self"
                                :title="item.is_self ? 'Anda tidak bisa menghapus akun sendiri' : 'Hapus'"
                                @click="askDelete(item)">
                                <Icon :icon="iconTrash" aria-hidden="true" />
                                <span class="adm-sr">Hapus pengguna {{ item.name }}</span>
                            </button>
                        </div>
                    </li>
                </TransitionGroup>
                <Pager :paginator="users" />
            </template>
        </section>

        <Modal :open="formOpen" :title="editing ? 'Edit pengguna' : 'Tambah pengguna'" form :busy="form.processing"
            @close="formOpen = false" @submit="submit">
            <div class="adm-fields">
                <Field v-slot="field" label="Nama" required :error="form.errors.name">
                    <input v-model="form.name" type="text" class="adm-input" maxlength="255" autocomplete="off"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>

                <Field v-slot="field" label="Alamat email" required :error="form.errors.email"
                    hint="Dipakai pengguna ini untuk masuk.">
                    <input v-model="form.email" type="email" class="adm-input" maxlength="255" autocomplete="off"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>

                <Field v-slot="field" label="Peran" required :error="form.errors.role_id" :hint="roleHint">
                    <select v-model="form.role_id" class="adm-select" :disabled="editing?.is_self" :id="field.id"
                        :aria-describedby="field.describedby" :aria-invalid="field.invalid">
                        <option value="" disabled>Pilih peran</option>
                        <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                    </select>
                </Field>

                <Field v-slot="field" :label="editing ? 'Kata sandi baru' : 'Kata sandi'" :required="!editing"
                    :error="form.errors.password" :hint="passwordHint">
                    <div class="adm-field__row">
                        <PasswordInput ref="passwordInput" v-model="form.password" autocomplete="new-password"
                            :id="field.id" :describedby="field.describedby" :invalid="field.invalid" />
                        <button type="button" class="adm-btn adm-btn--line" @click="generatePassword">
                            <Icon :icon="iconGenerate" aria-hidden="true" />
                            Buat acak
                        </button>
                    </div>
                </Field>
            </div>

            <template #footer>
                <button type="button" class="adm-btn adm-btn--line" :disabled="form.processing"
                    @click="formOpen = false">Batal</button>
                <button type="submit" class="adm-btn adm-btn--primary" :disabled="form.processing">
                    <span v-if="form.processing" class="adm-spin" aria-hidden="true"></span>
                    {{ form.processing ? 'Menyimpan…' : editing ? 'Simpan perubahan' : 'Tambah pengguna' }}
                </button>
            </template>
        </Modal>

        <ConfirmDelete :open="confirmOpen" title="Hapus pengguna?" :name="doomed?.name" :with-file="false"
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
// User management (Administrator only): who may sign in to the admin area and with which role.
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconAdd from '@iconify-icons/solar/user-plus-linear';
import iconRole from '@iconify-icons/solar/shield-user-linear';
import iconSearch from '@iconify-icons/solar/magnifer-linear';
import iconEdit from '@iconify-icons/solar/pen-2-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import iconGenerate from '@iconify-icons/solar/refresh-linear';
import PageHead from '../../../Components/Admin/PageHead.vue';
import SearchBox from '../../../Components/Admin/SearchBox.vue';
import EmptyState from '../../../Components/Admin/EmptyState.vue';
import Pager from '../../../Components/Admin/Pager.vue';
import Modal from '../../../Components/Admin/Modal.vue';
import Field from '../../../Components/Admin/Field.vue';
import PasswordInput from '../../../Components/Admin/PasswordInput.vue';
import ConfirmDelete from '../../../Components/Admin/ConfirmDelete.vue';
import { initialsOf, timeAgo } from '../../../lib/adminFormat';
import { revealPage } from '../../../lib/adminMotion';
import { useDelete, useLiveSearch } from '../../../lib/adminList';
import { toast } from '../../../lib/toast';

const PATH = '/admin/user';
const MIN_PASSWORD = 8;
const GENERATED_LENGTH = 14;
// No look-alike characters (0/O, 1/l/I), so the password survives being read out or retyped.
const PASSWORD_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';

const props = defineProps({
    // Laravel paginator of { id, name, email, role: { id, name, is_system } | null, created_at, is_self }
    users: { type: Object, required: true },
    // [{ id, name, description, is_system, users_count }]
    roles: { type: Array, required: true },
    // Number of users, whatever the filter
    total: { type: Number, required: true },
    // { q, role }
    filters: { type: Object, required: true },
});

const root = ref(null);
const summary = computed(() => `${props.total} pengguna bisa masuk ke panel admin`);

const tabs = computed(() => [
    { id: null, label: 'Semua', count: props.total },
    ...props.roles.map((role) => ({ id: role.id, label: role.name, count: role.users_count })),
]);

// URL of this list with the current filters, overridden by `changes`.
const urlFor = (changes = {}) => {
    const next = { q: props.filters.q ?? '', role: props.filters.role, ...changes };
    const query = new URLSearchParams();
    if (next.q) query.set('q', next.q);
    if (next.role) query.set('role', next.role);
    const text = query.toString();
    return text ? `${PATH}?${text}` : PATH;
};

const { search, loading } = useLiveSearch((term) => urlFor({ q: term }), () => props.filters.q);

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete((item) => `${PATH}/${item.id}`, 'Pengguna dihapus');

// Add / edit dialog
const formOpen = ref(false);
const editing = ref(null);
const passwordInput = ref(null);
const form = useForm({ name: '', email: '', role_id: '', password: '' });

const selectedRole = computed(() => props.roles.find((role) => role.id === form.role_id));
const roleHint = computed(() => {
    if (editing.value?.is_self) return 'Anda tidak bisa mengubah peran Anda sendiri.';
    return selectedRole.value?.description || 'Peran menentukan halaman yang bisa dibuka pengguna ini.';
});
const passwordHint = computed(() =>
    editing.value
        ? `Kosongkan jika tidak diganti. Minimal ${MIN_PASSWORD} karakter.`
        : `Minimal ${MIN_PASSWORD} karakter. Berikan kepada pengguna; mereka bisa menggantinya di menu Akun saya.`,
);

const fill = (item) => {
    form.defaults({ name: item?.name ?? '', email: item?.email ?? '', role_id: item?.role?.id ?? '', password: '' });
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

const generatePassword = () => {
    const picks = window.crypto.getRandomValues(new Uint32Array(GENERATED_LENGTH));
    form.password = Array.from(picks, (pick) => PASSWORD_ALPHABET[pick % PASSWORD_ALPHABET.length]).join('');
    passwordInput.value?.reveal();
};

for (const field of ['name', 'email', 'role_id', 'password']) {
    watch(
        () => form[field],
        () => {
            if (form.errors[field]) form.clearErrors(field);
        },
    );
}

const validate = () => {
    const errors = {};
    if (!form.name.trim()) errors.name = 'Nama wajib diisi.';
    if (!form.email.trim()) errors.email = 'Alamat email wajib diisi.';
    if (!form.role_id) errors.role_id = 'Peran wajib dipilih.';
    if (!editing.value && !form.password) errors.password = 'Kata sandi wajib diisi.';
    else if (form.password && form.password.length < MIN_PASSWORD) errors.password = `Kata sandi minimal ${MIN_PASSWORD} karakter.`;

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
            toast(target ? 'Pengguna diperbarui' : 'Pengguna ditambahkan');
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
