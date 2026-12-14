<template>
    <Head>
        <!-- Archivo (SIL OFL), variable width + weight: the wide light/heavy pairing mirrors the emblem's lettering. -->
        <link rel="stylesheet" head-key="site-fonts"
            href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" />
    </Head>

    <div ref="root" class="pdt">
        <!-- Intro curtain: shown once per session by siteMotion.js, hidden by default. -->
        <div v-if="intro" class="pdt-intro" aria-hidden="true">
            <img :src="`/storage/${profile.logo}`" alt="" />
        </div>

        <SiteHeader :profile="profile" :sections="sections" overlay />

        <main id="konten">
            <slot />
        </main>

        <SiteFooter :profile="profile" />
    </div>
</template>

<script setup>
// Shell of every public page: fonts, header, footer and the shared motion system.
// Each page starts with a dark hero or page head, so the header always opens as an overlay.
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import SiteHeader from '../Components/Site/Header.vue';
import SiteFooter from '../Components/Site/Footer.vue';
import { initSiteMotion } from '../lib/siteMotion';
import '../../css/site.css';

defineProps({
    profile: { type: Object, required: true },
    // Ids of the sections this page renders; the header scrolls to these instead of leaving the page.
    sections: { type: Array, default: () => [] },
    // Homepage only: the red curtain shown on the first visit of a session.
    intro: { type: Boolean, default: false },
});

const root = ref(null);
let disposeMotion;
let alive = true;

onMounted(async () => {
    // The page's own mounted hooks run first; wait one tick so its markup is final.
    await nextTick();
    if (alive) disposeMotion = initSiteMotion(root.value);
});

onBeforeUnmount(() => {
    alive = false;
    disposeMotion?.();
});
</script>
