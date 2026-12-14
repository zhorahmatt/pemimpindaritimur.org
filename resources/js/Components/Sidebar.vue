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
            <template v-for="group in groups" :key="group.label || 'utama'">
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
                <span class="adm-avatar" aria-hidden="true">{{ initials }}</span>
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
import iconExternal from '@iconify-icons/solar/arrow-right-up-linear';
import iconLogout from '@iconify-icons/solar/logout-2-linear';

// The whole menu lives here: add an item to a group to add a page to the sidebar.
const groups = [
    {
        label: '',
        items: [{ label: 'Dashboard', href: '/admin/dashboard', icon: iconDashboard }],
    },
    {
        label: 'Publikasi',
        items: [
            { label: 'Galeri', href: '/admin/galleries', icon: iconGallery },
            { label: 'Kegiatan Internal', href: '/admin/activities', icon: iconActivity },
            { label: 'Program Amal', href: '/admin/programs', icon: iconProgram },
            { label: 'Blog', href: '/admin/blogs', icon: iconBlog },
            { label: 'Testimoni', href: '/admin/testimonials', icon: iconTestimonial },
        ],
    },
    {
        label: 'Lainnya',
        items: [
            { label: 'Logo Partner', href: '/admin/partners', icon: iconPartner },
            { label: 'Profil Yayasan', href: '/admin/profile', icon: iconProfile },
            { label: 'Akun', href: '/admin/user', icon: iconAccount },
        ],
    },
];

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isCurrent = (href) => page.url.startsWith(href);

const initials = computed(() =>
    (user.value?.name || '')
        .split(' ')
        .filter(Boolean)
        .map((part) => part[0].toUpperCase())
        .join('')
        .slice(0, 2),
);
</script>
