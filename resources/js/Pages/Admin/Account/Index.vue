<template>
    <Head>
        <title>Akun saya - GLP INDTIM</title>
    </Head>

    <form ref="root" class="adm-page adm-page--narrow" novalidate @submit.prevent="submit">
        <PageHead title="Akun saya" description="Akun yang Anda pakai untuk masuk ke panel ini." />

        <section class="adm-set" data-reveal aria-labelledby="set-akun">
            <div class="adm-set__intro">
                <h2 id="set-akun" class="adm-h2">Informasi akun</h2>
                <p>Nama tampil di panel admin; email dipakai untuk masuk.</p>
            </div>
            <div class="adm-fields">
                <Field v-slot="field" label="Nama" required :error="form.errors.name">
                    <input v-model="form.name" type="text" class="adm-input" maxlength="255" autocomplete="name"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Alamat email" required :error="form.errors.email">
                    <input v-model="form.email" type="email" class="adm-input" maxlength="255" autocomplete="username"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>
                <div class="adm-field">
                    <span class="adm-label">Peran</span>
                    <p class="adm-note">
                        <Icon :icon="iconRole" aria-hidden="true" />
                        <span>
                            <b>{{ role?.name ?? 'Belum ada peran' }}</b>
                            <template v-if="role?.description"> — {{ role.description }}</template>
                            <br />Peran menentukan halaman yang bisa Anda buka dan hanya bisa diubah oleh Administrator.
                        </span>
                    </p>
                </div>
            </div>
        </section>

        <section class="adm-set" data-reveal aria-labelledby="set-sandi">
            <div class="adm-set__intro">
                <h2 id="set-sandi" class="adm-h2">Kata sandi</h2>
                <p>Kosongkan ketiganya jika tidak ingin mengganti kata sandi. Minimal 8 karakter.</p>
            </div>
            <div class="adm-fields">
                <Field v-slot="field" label="Kata sandi saat ini" :error="form.errors.current_password">
                    <PasswordInput v-model="form.current_password" autocomplete="current-password" :id="field.id"
                        :describedby="field.describedby" :invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Kata sandi baru" :error="form.errors.password">
                    <PasswordInput v-model="form.password" autocomplete="new-password" :id="field.id"
                        :describedby="field.describedby" :invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Ulangi kata sandi baru" :error="form.errors.password_confirmation">
                    <PasswordInput v-model="form.password_confirmation" autocomplete="new-password" :id="field.id"
                        :describedby="field.describedby" :invalid="field.invalid" />
                </Field>
            </div>
        </section>

        <SaveBar :dirty="form.isDirty" :processing="form.processing" :saved="form.recentlySuccessful && !form.isDirty">
            <button v-if="form.isDirty" type="button" class="adm-btn adm-btn--ghost" :disabled="form.processing"
                @click="discard">Batalkan</button>
        </SaveBar>
    </form>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconRole from '@iconify-icons/solar/shield-user-linear';
import PageHead from '../../../Components/Admin/PageHead.vue';
import Field from '../../../Components/Admin/Field.vue';
import PasswordInput from '../../../Components/Admin/PasswordInput.vue';
import SaveBar from '../../../Components/Admin/SaveBar.vue';
import { revealPage } from '../../../lib/adminMotion';
import { toast } from '../../../lib/toast';

const FIELDS = ['name', 'email', 'current_password', 'password', 'password_confirmation'];

const props = defineProps({
    // { id, name, email }
    user: { type: Object, required: true },
    // { name, description } or null when no role has been given yet
    role: { type: Object, default: null },
});

const form = useForm({
    name: props.user.name ?? '',
    email: props.user.email ?? '',
    current_password: '',
    password: '',
    password_confirmation: '',
});

for (const field of FIELDS) {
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

const validate = () => {
    const errors = {};
    if (!form.name.trim()) errors.name = 'Nama wajib diisi.';
    if (!form.email.trim()) errors.email = 'Alamat email wajib diisi.';

    const changingPassword = form.current_password || form.password || form.password_confirmation;
    if (changingPassword) {
        if (!form.current_password) errors.current_password = 'Isi kata sandi saat ini untuk menggantinya.';
        if (!form.password) errors.password = 'Kata sandi baru wajib diisi.';
        else if (form.password.length < 8) errors.password = 'Kata sandi minimal 8 karakter.';
        else if (form.password !== form.password_confirmation) errors.password_confirmation = 'Tidak sama dengan kata sandi baru.';
    }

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

    form.put('/admin/account', {
        preserveScroll: true,
        onSuccess: () => {
            form.current_password = '';
            form.password = '';
            form.password_confirmation = '';
            form.defaults();
            toast('Akun diperbarui');
        },
        onError: () => {
            toast.error('Periksa kembali isian yang ditandai.');
            showFirstError();
        },
    });
};

const discard = () => {
    form.reset();
    form.clearErrors();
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
