<template>
    <header class="pdt-header" :class="{ 'is-solid': !overlay || scrolled, 'is-open': open }">
        <a class="pdt-skip" href="#konten">Lewati ke konten utama</a>

        <div class="pdt-wrap pdt-header__bar">
            <Link href="/" class="pdt-brand" :aria-label="`${profile.name} — Beranda`">
                <img :src="`/storage/${profile.logo}`" alt="" height="48" />
                <span class="pdt-brand__text">
                    <small v-if="brand.prefix">{{ brand.prefix }}</small>
                    <strong>{{ brand.name }}</strong>
                </span>
            </Link>

            <nav class="pdt-nav" aria-label="Navigasi utama">
                <ul>
                    <li v-for="item in links" :key="item.label">
                        <a v-if="item.anchor" :href="item.to"
                            :aria-current="active === item.id ? 'location' : undefined">
                            {{ item.label }}
                        </a>
                        <Link v-else :href="item.to" :aria-current="isCurrent(item.to) ? 'page' : undefined">
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </nav>

            <div class="pdt-header__actions">
                <a :href="anchorFor('donasi')" class="pdt-btn pdt-btn--primary pdt-btn--sm">
                    Dukung Kami
                    <Icon :icon="iconArrow" aria-hidden="true" />
                </a>
                <button type="button" class="pdt-menu-btn" :aria-expanded="open" aria-controls="pdt-mobile-nav"
                    @click="open = !open">
                    <Icon :icon="open ? iconClose : iconMenu" aria-hidden="true" />
                    <span class="pdt-sr">{{ open ? 'Tutup menu' : 'Buka menu' }}</span>
                </button>
            </div>
            <span class="pdt-progress" aria-hidden="true"></span>
        </div>

        <nav v-show="open" id="pdt-mobile-nav" class="pdt-mobile" aria-label="Navigasi seluler">
            <div class="pdt-wrap">
                <template v-for="item in links" :key="item.label">
                    <a v-if="item.anchor" :href="item.to" @click="open = false">
                        {{ item.label }}
                        <Icon :icon="iconArrow" aria-hidden="true" />
                    </a>
                    <Link v-else :href="item.to" @click="open = false">
                        {{ item.label }}
                        <Icon :icon="iconArrow" aria-hidden="true" />
                    </Link>
                </template>
                <a :href="anchorFor('donasi')" class="pdt-btn pdt-btn--primary" @click="open = false">
                    Dukung Kami
                </a>
            </div>
        </nav>
    </header>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconMenu from '@iconify-icons/solar/hamburger-menu-linear';
import iconClose from '@iconify-icons/solar/close-circle-linear';
import iconArrow from '@iconify-icons/solar/arrow-right-linear';

const props = defineProps({
    profile: { type: Object, required: true },
    // Transparent over a dark hero until the page scrolls; solid everywhere else.
    overlay: { type: Boolean, default: false },
    // Ids of the sections rendered on the current page. A menu item whose section is
    // listed here scrolls to it; otherwise it links to that section's own page.
    sections: { type: Array, default: () => [] },
});

const page = usePage();
const open = ref(false);
const scrolled = ref(false);
const active = ref('');

// `page` is the full listing page; items without one only exist as a homepage section.
const items = [
    { label: 'Tentang', id: 'tentang' },
    { label: 'Kegiatan', id: 'kegiatan', page: '/activities' },
    { label: 'Program', id: 'program', page: '/programs' },
    { label: 'Cerita', id: 'cerita', page: '/blogs' },
    { label: 'Galeri', id: 'galeri', page: '/galleries' },
];

// "Yayasan Pemimpin dari Timur" reads better as a small prefix over the name.
const brand = computed(() => {
    const name = props.profile.name || '';
    const match = name.match(/^(Yayasan)\s+(.+)$/i);
    return match ? { prefix: match[1], name: match[2] } : { prefix: '', name };
});

// Decided by what the page says it renders, not by the URL: Inertia's reported URL is not
// reliable after back/forward navigation.
const anchorFor = (id) => (props.sections.includes(id) ? `#${id}` : `/#${id}`);
const isCurrent = (href) => page.url.startsWith(href);

const links = computed(() =>
    items.map((item) => {
        if (props.sections.includes(item.id) || !item.page) {
            return { ...item, anchor: true, to: anchorFor(item.id) };
        }
        return { ...item, anchor: false, to: item.page };
    }),
);

// Scroll-spy: underline the menu item whose section crosses the middle of the viewport.
let spy;
const visible = new Set();
const watchSections = () => {
    const targets = links.value
        .filter((item) => item.anchor && item.to.startsWith('#'))
        .map((item) => document.getElementById(item.id))
        .filter(Boolean);
    if (!targets.length || !('IntersectionObserver' in window)) return;

    spy = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) visible.add(entry.target.id);
                else visible.delete(entry.target.id);
            });
            active.value = targets.map((el) => el.id).findLast((id) => visible.has(id)) ?? '';
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );
    targets.forEach((el) => spy.observe(el));
};

const onScroll = () => {
    scrolled.value = window.scrollY > 24;
};

const onKeydown = (event) => {
    if (event.key === 'Escape') open.value = false;
};

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('keydown', onKeydown);
    watchSections();
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('keydown', onKeydown);
    spy?.disconnect();
});
</script>
