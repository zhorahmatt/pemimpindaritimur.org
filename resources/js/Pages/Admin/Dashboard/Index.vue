<template>
    <Head>
        <title>Dashboard - GLP INDTIM</title>
    </Head>

    <div class="adm-page">
        <header class="adm-hello">
            <p class="adm-hello__date">{{ today }}</p>
            <h1>Selamat datang, {{ firstName }}</h1>
        </header>

        <section v-if="cards.length" aria-labelledby="adm-ringkasan">
            <h2 id="adm-ringkasan" class="adm-sr">Ringkasan konten</h2>
            <ul class="adm-stats">
                <li v-for="card in cards" :key="card.href">
                    <Link :href="card.href" class="adm-stat">
                        <span class="adm-stat__top">
                            {{ card.label }}
                            <Icon :icon="card.icon" aria-hidden="true" />
                        </span>
                        <span class="adm-stat__value">{{ card.total }}</span>
                        <span class="adm-stat__note">{{ card.note }}</span>
                    </Link>
                </li>
            </ul>
        </section>

        <section v-if="!cards.length" class="adm-panel">
            <p class="adm-panel__empty">
                {{ role ? `Peran Anda (${role}) belum mencakup halaman konten.` : 'Akun Anda belum diberi peran.' }}
                Hubungi Administrator untuk mendapatkan akses.
            </p>
        </section>

        <div v-else class="adm-cols">
            <section class="adm-panel" aria-labelledby="adm-terbaru">
                <div class="adm-panel__head">
                    <h2 id="adm-terbaru" class="adm-h2">Terakhir diperbarui</h2>
                </div>
                <p v-if="!recent.length" class="adm-panel__empty">Belum ada konten.</p>
                <Link v-for="item in recent" :key="item.key" :href="item.href" class="adm-row">
                    <span class="adm-row__main">
                        <span class="adm-row__title">{{ item.title }}</span>
                        <span class="adm-row__meta">{{ item.type }} · {{ timeAgo(item.updated_at) }}</span>
                    </span>
                    <span class="adm-badge" :class="{ 'adm-badge--live': item.status === 'published' }">
                        {{ statusLabel(item.status) }}
                    </span>
                    <Icon :icon="iconChevron" aria-hidden="true" />
                </Link>
            </section>

            <div class="adm-stack">
                <section v-if="actions.length" class="adm-panel" aria-labelledby="adm-buat">
                    <div class="adm-panel__head">
                        <h2 id="adm-buat" class="adm-h2">Buat konten</h2>
                    </div>
                    <Link v-for="action in actions" :key="action.href" :href="action.href" class="adm-row">
                        <span class="adm-row__icon"><Icon :icon="action.icon" aria-hidden="true" /></span>
                        <span class="adm-row__main">
                            <span class="adm-row__title">{{ action.label }}</span>
                        </span>
                        <Icon :icon="iconChevron" aria-hidden="true" />
                    </Link>
                </section>

                <section v-if="todos.length" class="adm-panel" aria-labelledby="adm-lengkapi">
                    <div class="adm-panel__head">
                        <h2 id="adm-lengkapi" class="adm-h2">Perlu dilengkapi</h2>
                    </div>
                    <Link v-for="todo in todos" :key="todo.href" :href="todo.href" class="adm-row">
                        <span class="adm-row__main">
                            <span class="adm-row__title">{{ todo.title }}</span>
                            <span class="adm-row__meta">{{ todo.note }}</span>
                        </span>
                        <Icon :icon="iconChevron" aria-hidden="true" />
                    </Link>
                </section>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconGallery from '@iconify-icons/solar/gallery-wide-linear';
import iconActivity from '@iconify-icons/solar/users-group-rounded-linear';
import iconProgram from '@iconify-icons/solar/hand-heart-linear';
import iconBlog from '@iconify-icons/solar/document-text-linear';
import iconTestimonial from '@iconify-icons/solar/chat-round-line-linear';
import iconPartner from '@iconify-icons/solar/medal-ribbon-star-linear';
import iconChevron from '@iconify-icons/solar/alt-arrow-right-linear';
import { timeAgo } from '../../../lib/adminFormat';
import { statusLabel } from '../../../lib/adminResources';

const props = defineProps({
    // { activities: { total, published }, programs: {…}, blogs: {…}, galleries, testimonials, partners }
    stats: { type: Object, required: true },
    // Latest edited activities, programs and blog posts: { key, type, title, status, updated_at, href }
    recent: { type: Array, default: () => [] },
});

const page = usePage();
const firstName = computed(() => (page.props.auth?.user?.name || '').split(' ')[0] || 'Admin');

const today = new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
}).format(new Date());

const publishedNote = ({ total, published }) => {
    if (!total) return 'Belum ada';
    const archived = total - published;
    return archived ? `${published} terbit · ${archived} arsip` : 'Semua terbit';
};

// Everything below is narrowed to the pages this user's role may open (`page` is the
// key in App\Support\AdminAccess), so the dashboard never links to a page that refuses them.
const can = computed(() => page.props.auth?.can ?? {});
const role = computed(() => page.props.auth?.role);
const allowed = (items) => items.filter((item) => can.value[item.page]);

const cards = computed(() => allowed([
    { page: 'activities', label: 'Kegiatan', href: '/admin/activities', icon: iconActivity, total: props.stats.activities.total, note: publishedNote(props.stats.activities) },
    { page: 'programs', label: 'Program', href: '/admin/programs', icon: iconProgram, total: props.stats.programs.total, note: publishedNote(props.stats.programs) },
    { page: 'blogs', label: 'Blog', href: '/admin/blogs', icon: iconBlog, total: props.stats.blogs.total, note: publishedNote(props.stats.blogs) },
    { page: 'galleries', label: 'Galeri', href: '/admin/galleries', icon: iconGallery, total: props.stats.galleries, note: 'Foto' },
    { page: 'testimonials', label: 'Testimoni', href: '/admin/testimonials', icon: iconTestimonial, total: props.stats.testimonials, note: 'Cerita anggota' },
    { page: 'partners', label: 'Partner', href: '/admin/partners', icon: iconPartner, total: props.stats.partners, note: 'Logo mitra' },
]));

const actions = computed(() => allowed([
    { page: 'activities', label: 'Tambah kegiatan', href: '/admin/activities/create', icon: iconActivity },
    { page: 'programs', label: 'Tambah program', href: '/admin/programs/create', icon: iconProgram },
    { page: 'blogs', label: 'Tulis blog', href: '/admin/blogs/create', icon: iconBlog },
]));

// Homepage sections that stay hidden until they have content.
const todos = computed(() =>
    allowed([
        { page: 'galleries', empty: !props.stats.galleries, title: 'Galeri masih kosong', note: 'Bagian Galeri di beranda belum tampil', href: '/admin/galleries' },
        { page: 'testimonials', empty: !props.stats.testimonials, title: 'Belum ada testimoni', note: 'Bagian Testimoni di beranda belum tampil', href: '/admin/testimonials' },
        { page: 'partners', empty: !props.stats.partners, title: 'Belum ada logo partner', note: 'Bagian Partner di beranda belum tampil', href: '/admin/partners' },
    ]).filter((todo) => todo.empty),
);
</script>
