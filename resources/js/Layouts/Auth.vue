<template>
    <Head>
        <link rel="stylesheet" head-key="site-fonts"
            href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" />
    </Head>

    <div ref="root" class="pdt pdt-auth">
        <main class="pdt-auth__main">
            <div class="pdt-auth__col">
                <Link href="/" class="pdt-brand" :aria-label="`${name} — Beranda`" data-enter>
                    <img :src="logo" alt="" height="48" />
                    <span class="pdt-brand__text">
                        <small v-if="brand.prefix">{{ brand.prefix }}</small>
                        <strong>{{ brand.name }}</strong>
                    </span>
                </Link>

                <div class="pdt-auth__body">
                    <slot />
                </div>

                <a class="pdt-auth__social" :href="`https://www.instagram.com/${instagram}/`" target="_blank"
                    rel="noopener" data-enter>
                    <Icon :icon="iconCamera" aria-hidden="true" />
                    <span class="pdt-sr">Instagram</span>
                    {{ instagram }}
                </a>
            </div>
        </main>

        <!-- Brand panel: the homepage hero photo and tagline. Hidden on small screens. -->
        <aside class="pdt-auth__side">
            <div class="pdt-auth__photo">
                <img src="/assets/media/illustrations/landing-hero-1800.jpg"
                    srcset="/assets/media/illustrations/landing-hero-960.jpg 960w, /assets/media/illustrations/landing-hero-1800.jpg 1800w"
                    sizes="(max-width: 991.98px) 1px, 58vw" width="1800" height="1112"
                    alt="Anggota GLP Indonesia Timur berdiri melingkar sambil saling merangkul pada sebuah pertemuan malam hari"
                    decoding="async" />
            </div>
            <div class="pdt-hero__shade"></div>
            <div class="pdt-auth__dawn"></div>
            <canvas class="pdt-embers" data-embers="east" aria-hidden="true"></canvas>

            <p class="pdt-auth__tagline" data-enter>
                <span class="pdt-thin">Dari</span> <b>Timur</b><br />
                <span class="pdt-thin">untuk</span> Indonesia
            </p>
        </aside>
    </div>
</template>

<script setup>
// Shell of the sign-in page. It uses the public site's design system (site.css) so the
// way into the admin area looks like the site it manages.
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconCamera from '@iconify-icons/solar/gallery-wide-linear';
import gsap from 'gsap';
import { createEmbers } from '../lib/embers';
import '../../css/site.css';

const props = defineProps({
    // Foundation profile (name, logo, instagram). Built-in values are used when it is missing.
    profile: { type: Object, default: null },
});

const name = computed(() => props.profile?.name || 'Yayasan Pemimpin dari Timur');
const logo = computed(() =>
    props.profile?.logo ? `/storage/${props.profile.logo}` : '/assets/media/logos/glp-indtim-logo.png',
);
const instagram = computed(() => props.profile?.instagram || 'glpindtim');

// Same lockup as the site header: "Yayasan" as a small prefix over the name.
const brand = computed(() => {
    const match = name.value.match(/^(Yayasan)\s+(.+)$/i);
    return match ? { prefix: match[1], name: match[2] } : { prefix: '', name: name.value };
});

const root = ref(null);
let mm;

onMounted(() => {
    mm = gsap.matchMedia();
    // Default states are final, so reduced motion (or no JS) simply shows the page.
    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const q = gsap.utils.selector(root.value);
        const canvas = q('canvas[data-embers]')[0];
        const stopEmbers = canvas ? createEmbers(canvas, { origin: 'east', density: 0.7 }) : null;

        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from(q('.pdt-auth__photo img'), { scale: 1.12, duration: 2.2, ease: 'power2.out' }, 0)
            .from(q('.pdt-auth__dawn'), { yPercent: 40, autoAlpha: 0, duration: 2.2, ease: 'power2.out' }, 0)
            .from(q('[data-enter]'), { y: 22, autoAlpha: 0, duration: 0.9, stagger: 0.08, clearProps: 'all' }, 0.1);

        return () => stopEmbers?.();
    });
});

onBeforeUnmount(() => mm?.revert());
</script>

<style>
/*
 * Kept from the previous version of this layout: styles in this app are bundled globally,
 * and the admin layout (Layouts/Admin.vue) relies on these heights.
 */
#kt_app_root,
.flex-root,
.flex-column-fluid {
    height: 100%;
}
</style>
