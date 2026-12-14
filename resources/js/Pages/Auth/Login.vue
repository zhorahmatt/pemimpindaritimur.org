<template>
    <Head>
        <title>Administrator - GLP INDTIM</title>
    </Head>

    <AuthLayout :profile="profile">
        <h1 class="pdt-auth__title" data-enter><span class="pdt-thin">Halo,</span> Admin</h1>
        <p class="pdt-auth__lede" data-enter>Masuk untuk mengelola halaman GLP INDTIM</p>

        <form class="pdt-form" data-enter @submit.prevent="submit">
            <div class="pdt-field" :class="{ 'is-invalid': errors.email }">
                <label for="login-email">Alamat Email</label>
                <div class="pdt-field__box">
                    <div class="pdt-field__control">
                        <input id="login-email" v-model="form.email" type="email" name="email"
                            autocomplete="username" autocapitalize="none" spellcheck="false"
                            :aria-invalid="errors.email ? 'true' : undefined"
                            :aria-describedby="errors.email ? 'login-email-error' : undefined" />
                    </div>
                </div>
                <p v-if="errors.email" id="login-email-error" class="pdt-field__error" role="alert">
                    {{ errors.email }}
                </p>
            </div>

            <div class="pdt-field" :class="{ 'is-invalid': errors.password }">
                <label for="login-password">Kata Sandi</label>
                <div class="pdt-field__box">
                    <div class="pdt-field__control">
                        <input id="login-password" v-model="form.password" :type="showPassword ? 'text' : 'password'"
                            name="password" autocomplete="current-password" autocapitalize="none" spellcheck="false"
                            :aria-invalid="errors.password ? 'true' : undefined"
                            :aria-describedby="errors.password ? 'login-password-error' : undefined" />
                        <button type="button" class="pdt-field__toggle" :aria-pressed="showPassword"
                            aria-label="Tampilkan kata sandi" @click="showPassword = !showPassword">
                            <Icon :icon="showPassword ? iconEyeClosed : iconEye" aria-hidden="true" />
                        </button>
                    </div>
                </div>
                <p v-if="errors.password" id="login-password-error" class="pdt-field__error" role="alert">
                    {{ errors.password }}
                </p>
            </div>

            <button type="submit" class="pdt-btn pdt-btn--primary" :disabled="processing">
                <template v-if="processing">Mohon tunggu...</template>
                <template v-else>
                    Masuk
                    <Icon :icon="iconArrow" aria-hidden="true" />
                </template>
            </button>
        </form>
    </AuthLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconArrow from '@iconify-icons/solar/arrow-right-linear';
import iconEye from '@iconify-icons/solar/eye-linear';
import iconEyeClosed from '@iconify-icons/solar/eye-closed-linear';
import AuthLayout from '../../Layouts/Auth.vue';

defineProps({
    errors: { type: Object, default: () => ({}) },
    profile: { type: Object, default: null },
});

const form = reactive({
    email: '',
    password: '',
});
const processing = ref(false);
const showPassword = ref(false);

const submit = () => {
    if (processing.value) return;
    processing.value = true;

    router.post('/login', {
        email: form.email,
        password: form.password,
    }, {
        // The admin area needs a full page load to start its own scripts.
        onSuccess: () => {
            window.location.reload();
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>
