<template>
    <Head>
        <link rel="stylesheet" head-key="site-fonts"
            href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" />
    </Head>

    <div class="adm" :class="{ 'is-nav-open': navOpen }">
        <a class="adm-skip" href="#adm-konten">Lewati ke konten utama</a>

        <Sidebar id="adm-sidebar" />
        <div class="adm-scrim" @click="navOpen = false"></div>

        <div class="adm-main">
            <!-- Shown below 992px, where the sidebar is a drawer. -->
            <header class="adm-bar adm-shell">
                <button type="button" class="adm-bar__btn" :aria-expanded="navOpen" aria-controls="adm-sidebar"
                    @click="navOpen = !navOpen">
                    <Icon :icon="navOpen ? iconClose : iconMenu" aria-hidden="true" />
                    <span class="adm-sr">{{ navOpen ? 'Tutup menu' : 'Buka menu' }}</span>
                </button>
                <img src="/assets/media/logos/glp-indtim-logo.png" alt="" height="32" />
                <strong>Pemimpin dari Timur</strong>
            </header>

            <main id="adm-konten" class="adm-content">
                <slot />
            </main>
        </div>

        <!-- Dialogs teleport here (Components/Admin/Modal.vue); toasts are drawn by the Toaster. -->
        <div id="adm-overlays" class="adm-layer"></div>
        <div class="adm-layer">
            <Toaster />
        </div>
    </div>
</template>

<script setup>
// Shell of the admin area: sidebar, mobile bar, the content column, and the layer that
// holds dialogs and toasts.
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconMenu from '@iconify-icons/solar/hamburger-menu-linear';
import iconClose from '@iconify-icons/solar/close-circle-linear';
import Sidebar from '../Components/Sidebar.vue';
import Toaster from '../Components/Admin/Toaster.vue';
import '../../css/admin.css';

const page = usePage();
const navOpen = ref(false);

// This layout stays mounted between admin pages, so close the drawer when the page changes.
watch(
    () => page.url,
    () => {
        navOpen.value = false;
    },
);

const onKeydown = (event) => {
    if (event.key === 'Escape') navOpen.value = false;
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>
