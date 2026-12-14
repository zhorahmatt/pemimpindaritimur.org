<template>
    <Head>
        <title>Profil Yayasan - GLP INDTIM</title>
    </Head>

    <form ref="root" class="adm-page adm-page--narrow" novalidate @submit.prevent="submit">
        <PageHead title="Profil Yayasan"
            description="Data ini tampil di kepala, kaki, dan halaman donasi situs publik." />

        <section class="adm-set" data-reveal aria-labelledby="set-identitas">
            <div class="adm-set__intro">
                <h2 id="set-identitas" class="adm-h2">Identitas</h2>
                <p>Nama, logo, dan angka yang memperkenalkan yayasan.</p>
            </div>
            <div class="adm-fields">
                <Field v-slot="field" label="Logo" :error="form.errors.logo">
                    <ImageDrop v-model="form.logo" :current="storageUrl(profile.logo)" ratio="3 / 1" fit="contain"
                        :id="field.id" :describedby="field.describedby" :invalid="field.invalid"
                        hint="JPG atau PNG, maksimal 10 MB." />
                </Field>
                <Field v-slot="field" label="Nama yayasan" required :error="form.errors.name">
                    <input v-model="form.name" type="text" class="adm-input" maxlength="255" autocomplete="organization"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Tagline" required :error="form.errors.tagline">
                    <input v-model="form.tagline" type="text" class="adm-input" maxlength="255" autocomplete="off"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                </Field>
                <div class="adm-fields adm-fields--2">
                    <Field v-slot="field" label="Tahun berdiri" required :error="form.errors.year">
                        <input v-model="form.year" type="text" inputmode="numeric" class="adm-input" maxlength="4"
                            autocomplete="off" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                    <Field v-slot="field" label="Jumlah anggota" required :error="form.errors.members">
                        <input v-model="form.members" type="text" inputmode="numeric" class="adm-input" maxlength="9"
                            autocomplete="off" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                </div>
                <Field v-slot="field" label="Alamat lengkap" required :error="form.errors.address">
                    <textarea v-model="form.address" class="adm-textarea" rows="3" autocomplete="street-address"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid"></textarea>
                </Field>
            </div>
        </section>

        <section class="adm-set" data-reveal aria-labelledby="set-rekening">
            <div class="adm-set__intro">
                <h2 id="set-rekening" class="adm-h2">Rekening donasi</h2>
                <p>Ditampilkan kepada pengunjung yang ingin berdonasi. Periksa ulang setiap angka.</p>
            </div>
            <div class="adm-fields">
                <Field v-slot="field" label="Bank" required :error="form.errors.bank_name">
                    <select v-model="form.bank_name" class="adm-select" :id="field.id"
                        :aria-describedby="field.describedby" :aria-invalid="field.invalid">
                        <option value="" disabled>Pilih bank</option>
                        <option v-for="bank in BANKS" :key="bank" :value="bank">{{ bank }}</option>
                    </select>
                </Field>
                <div class="adm-fields adm-fields--2">
                    <Field v-slot="field" label="Nomor rekening" required :error="form.errors.bank_number">
                        <input v-model="form.bank_number" type="text" inputmode="numeric" class="adm-input"
                            maxlength="32" autocomplete="off" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                    <Field v-slot="field" label="Nama pemilik" required :error="form.errors.bank_account">
                        <input v-model="form.bank_account" type="text" class="adm-input" maxlength="255"
                            autocomplete="off" :id="field.id" :aria-describedby="field.describedby"
                            :aria-invalid="field.invalid" />
                    </Field>
                </div>
            </div>
        </section>

        <section class="adm-set" data-reveal aria-labelledby="set-kontak">
            <div class="adm-set__intro">
                <h2 id="set-kontak" class="adm-h2">Kontak dan media sosial</h2>
                <p>Isi tanda “-” untuk saluran yang tidak dipakai; saluran itu tidak akan tampil di situs.</p>
            </div>
            <div class="adm-fields">
                <Field v-slot="field" label="Instagram" required :error="form.errors.instagram">
                    <div class="adm-affix">
                        <span class="adm-affix__lead">instagram.com/</span>
                        <input v-model="form.instagram" type="text" class="adm-input" maxlength="255" autocomplete="off"
                            :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                    </div>
                </Field>
                <Field v-slot="field" label="Facebook" required :error="form.errors.facebook">
                    <div class="adm-affix">
                        <span class="adm-affix__lead">facebook.com/</span>
                        <input v-model="form.facebook" type="text" class="adm-input" maxlength="255" autocomplete="off"
                            :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
                    </div>
                </Field>
                <Field v-slot="field" label="WhatsApp" required :error="form.errors.whatsapp"
                    hint="Awali dengan 62, tanpa spasi atau tanda +. Contoh: 6281234567890">
                    <input v-model="form.whatsapp" type="text" inputmode="numeric" class="adm-input" maxlength="20"
                        autocomplete="off" :id="field.id" :aria-describedby="field.describedby"
                        :aria-invalid="field.invalid" />
                </Field>
                <Field v-slot="field" label="Email" required :error="form.errors.email">
                    <input v-model="form.email" type="email" class="adm-input" maxlength="255" autocomplete="off"
                        :id="field.id" :aria-describedby="field.describedby" :aria-invalid="field.invalid" />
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
import PageHead from '../../../Components/Admin/PageHead.vue';
import Field from '../../../Components/Admin/Field.vue';
import ImageDrop from '../../../Components/Admin/ImageDrop.vue';
import SaveBar from '../../../Components/Admin/SaveBar.vue';
import { storageUrl } from '../../../lib/adminFormat';
import { revealPage } from '../../../lib/adminMotion';
import { toast } from '../../../lib/toast';

const BANKS = ['BCA', 'BRI', 'BNI', 'Mandiri', 'BTN', 'BSI'];

// Every text field is required by the server; the label is used in the message.
const REQUIRED = {
    name: 'Nama yayasan',
    tagline: 'Tagline',
    year: 'Tahun berdiri',
    members: 'Jumlah anggota',
    address: 'Alamat lengkap',
    bank_name: 'Bank',
    bank_number: 'Nomor rekening',
    bank_account: 'Nama pemilik',
    instagram: 'Instagram',
    facebook: 'Facebook',
    whatsapp: 'WhatsApp',
    email: 'Email',
};

const props = defineProps({
    profile: { type: Object, required: true },
});

const text = (value) => (value === null || value === undefined ? '' : String(value));

const form = useForm({
    logo: null,
    ...Object.fromEntries(Object.keys(REQUIRED).map((key) => [key, text(props.profile[key])])),
});

for (const field of ['logo', ...Object.keys(REQUIRED)]) {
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
    for (const [key, label] of Object.entries(REQUIRED)) {
        if (!form[key].trim()) errors[key] = `${label} wajib diisi.`;
    }
    if (!errors.year && !/^\d{4}$/.test(form.year.trim())) errors.year = 'Tulis tahun dengan 4 angka.';
    if (!errors.members && !/^\d+$/.test(form.members.trim())) errors.members = 'Tulis angka saja.';
    if (!errors.whatsapp && form.whatsapp.trim() !== '-' && !/^\d{8,15}$/.test(form.whatsapp.trim())) errors.whatsapp = 'Tulis angka saja, diawali 62.';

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
            const payload = { ...data, _method: 'PUT' };
            if (!payload.logo) delete payload.logo;
            return payload;
        })
        .post(`/admin/profile/${props.profile.id}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                // What was just saved is the new baseline for "unsaved changes".
                form.logo = null;
                form.defaults();
                toast('Profil yayasan diperbarui');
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
