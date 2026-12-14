<template>
    <Head>
        <title>Tidak ada akses - GLP INDTIM</title>
    </Head>

    <div class="adm-page adm-page--narrow">
        <section class="adm-list">
            <EmptyState :icon="iconLock" title="Anda tidak punya akses ke halaman ini"
                :text="role ? `Peran Anda (${role}) tidak mencakup halaman ini. Hubungi Administrator jika Anda memerlukannya.` : 'Akun Anda belum diberi peran. Hubungi Administrator untuk mendapatkan akses.'">
                <Link href="/admin/dashboard" class="adm-btn adm-btn--primary">Ke dashboard</Link>
                <Link href="/admin/account" class="adm-btn adm-btn--line">Akun saya</Link>
            </EmptyState>
        </section>
    </div>
</template>

<script>
import LayoutAdmin from '../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
// Shown (with status 403) by the "access" middleware when the user's role may not open a page.
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import iconLock from '@iconify-icons/solar/lock-keyhole-minimalistic-linear';
import EmptyState from '../../Components/Admin/EmptyState.vue';

const page = usePage();
const role = computed(() => page.props.auth?.role);
</script>
