<template>
    <aside class="adm-side adm-shell" aria-label="Menu admin">
        <Link href="/admin/dashboard" class="adm-brand" aria-label="Pemimpin dari Timur — Dashboard admin">
            <img src="/assets/media/logos/glp-indtim-logo.png" alt="" height="38" />
            <span class="adm-brand__text">
                <strong>Pemimpin dari Timur</strong>
                <small>Panel Admin</small>
            </span>
        </Link>

        <nav class="adm-nav" aria-label="Navigasi admin">
            <template v-for="group in visibleGroups" :key="group.label || 'utama'">
                <p v-if="group.label" class="adm-nav__label">{{ group.label }}</p>
                <ul>
                    <li v-for="item in group.items" :key="item.href">
                        <Link :href="item.href" class="adm-nav__link"
                            :aria-current="isCurrent(item.href) ? 'page' : undefined">
                            <Icon :icon="item.icon" aria-hidden="true" />
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </template>
        </nav>

        <div class="adm-side__foot">
            <a href="/" target="_blank" rel="noopener" class="adm-site">
                Lihat situs
                <Icon :icon="iconExternal" aria-hidden="true" />
            </a>

            <div v-if="user" class="adm-user">
                <span class="adm-avatar" aria-hidden="true">{{ initialsOf(user.name) }}</span>
                <span class="adm-user__text">
                    <strong>{{ user.name }}</strong>
                    <span>{{ user.email }}</span>
                </span>
                <Link href="/logout" method="post" as="button" class="adm-logout" title="Keluar">
                    <Icon :icon="iconLogout" aria-hidden="true" />
                    <span class="adm-sr">Keluar</span>
                </Link>
            </div>
        </div>
    </aside>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconDashboard from '@iconify-icons/solar/widget-5-linear';
import iconGallery from '@iconify-icons/solar/gallery-wide-linear';
import iconActivity from '@iconify-icons/solar/users-group-rounded-linear';
import iconProgram from '@iconify-icons/solar/hand-heart-linear';
import iconBlog from '@iconify-icons/solar/document-text-linear';
import iconTestimonial from '@iconify-icons/solar/chat-round-line-linear';
import iconPartner from '@iconify-icons/solar/medal-ribbon-star-linear';
import iconProfile from '@iconify-icons/solar/buildings-2-linear';
import iconAccount from '@iconify-icons/solar/user-circle-linear';
import iconUsers from '@iconify-icons/solar/users-group-two-rounded-linear';
import iconRoles from '@iconify-icons/solar/shield-user-linear';
import iconExternal from '@iconify-icons/solar/arrow-right-up-linear';
import iconLogout from '@iconify-icons/solar/logout-2-linear';
import { initialsOf } from '../lib/adminFormat';

// The whole menu lives here: add an item to a group to add a page to the sidebar.
// `page` is the item's key in App\Support\AdminAccess; an item without one is open to everyone.
const groups = [
    {
        label: '',
        items: [{ label: 'Dashboard', href: '/admin/dashboard', icon: iconDashboard }],
    },
    {
        label: 'Publikasi',
        items: [
            { label: 'Galeri', href: '/admin/galleries', icon: iconGallery, page: 'galleries' },
            { label: 'Kegiatan Internal', href: '/admin/activities', icon: iconActivity, page: 'activities' },
            { label: 'Program Amal', href: '/admin/programs', icon: iconProgram, page: 'programs' },
            { label: 'Blog', href: '/admin/blogs', icon: iconBlog, page: 'blogs' },
            { label: 'Testimoni', href: '/admin/testimonials', icon: iconTestimonial, page: 'testimonials' },
        ],
    },
    {
        label: 'Lainnya',
        items: [
            { label: 'Logo Partner', href: '/admin/partners', icon: iconPartner, page: 'partners' },
            { label: 'Profil Yayasan', href: '/admin/profile', icon: iconProfile, page: 'profile' },
        ],
    },
    {
        label: 'Pengaturan',
        items: [
            { label: 'Pengguna', href: '/admin/user', icon: iconUsers, page: 'users' },
            { label: 'Peran', href: '/admin/roles', icon: iconRoles, page: 'users' },
            { label: 'Akun saya', href: '/admin/account', icon: iconAccount },
        ],
    },
];

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isCurrent = (href) => page.url.startsWith(href);

// Only the pages this user's role may open; a group left empty is not shown at all.
const visibleGroups = computed(() => {
    const can = page.props.auth?.can ?? {};
    return groups
        .map((group) => ({ ...group, items: group.items.filter((item) => !item.page || can[item.page]) }))
        .filter((group) => group.items.length);
});
</script>
