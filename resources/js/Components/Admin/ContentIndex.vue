<template>
    <div ref="root" class="adm-page">
        <PageHead :title="resource.title" :description="summary">
            <template #actions>
                <Link :href="`${resource.path}/create`" class="adm-btn adm-btn--primary">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah {{ resource.noun }}
                </Link>
            </template>
        </PageHead>

        <div class="adm-toolbar" data-reveal>
            <nav class="adm-tabs" aria-label="Saring menurut status">
                <Link v-for="tab in TABS" :key="tab.value" :href="urlFor({ status: tab.value })" class="adm-tab"
                    :aria-current="tab.value === filters.status ? 'true' : undefined" preserve-state preserve-scroll
                    replace>
                    {{ tab.label }}
                    <span class="adm-tab__count">{{ counts[tab.value] }}</span>
                </Link>
            </nav>
            <SearchBox v-model="search" :placeholder="`Cari judul ${resource.noun}…`" />
        </div>

        <section class="adm-list" :class="{ 'is-busy': loading }" data-reveal :aria-label="`Daftar ${resource.noun}`"
            :aria-busy="loading">
            <EmptyState v-if="!items.data.length && isFiltered" :icon="iconSearch" title="Tidak ada hasil"
                :text="filters.q ? `Tidak ada ${resource.noun} dengan judul “${filters.q}”.` : `Belum ada ${resource.noun} dengan status ini.`">
                <Link :href="resource.path" class="adm-btn adm-btn--line" preserve-state>Tampilkan semua</Link>
            </EmptyState>

            <EmptyState v-else-if="!items.data.length" :icon="iconDocument" :title="`Belum ada ${resource.noun}`"
                :text="`${capitalize(resource.noun)} yang Anda tambahkan akan muncul di sini dan di situs.`">
                <Link :href="`${resource.path}/create`" class="adm-btn adm-btn--primary">
                    <Icon :icon="iconAdd" aria-hidden="true" />
                    Tambah {{ resource.noun }}
                </Link>
            </EmptyState>

            <template v-else>
                <TransitionGroup tag="ul" :css="false" @leave="onRowLeave">
                    <li v-for="item in items.data" :key="item.id" class="adm-item" :data-id="item.id" data-reveal-row>
                        <Link :href="editUrl(item)" tabindex="-1" aria-hidden="true">
                            <Thumb :src="storageUrl(item.image)" />
                        </Link>

                        <div class="adm-item__main">
                            <Link :href="editUrl(item)" class="adm-item__title">{{ item.title }}</Link>
                            <p class="adm-item__meta">
                                <span v-if="item.is_featured" class="adm-flag">
                                    <Icon :icon="iconStar" aria-hidden="true" />
                                    Unggulan
                                </span>
                                <span v-if="item.is_featured" class="adm-sep" aria-hidden="true"></span>
                                <span>{{ item[resource.facet] }}</span>
                                <span class="adm-sep" aria-hidden="true"></span>
                                <span>Diperbarui {{ timeAgo(item.updated_at) }}</span>
                            </p>
                        </div>

                        <span class="adm-status" :class="{ 'adm-status--live': item.status === 'published' }">
                            <span class="adm-dot" :class="{ 'adm-dot--live': item.status === 'published' }"
                                aria-hidden="true"></span>
                            {{ statusLabel(item.status) }}
                        </span>

                        <div class="adm-item__actions">
                            <a v-if="item.status === 'published'" :href="`${resource.publicPath}/${item.slug}`"
                                target="_blank" rel="noopener" class="adm-btn adm-btn--icon adm-btn--ghost adm-btn--sm"
                                title="Lihat di situs">
                                <Icon :icon="iconExternal" aria-hidden="true" />
                                <span class="adm-sr">Lihat {{ item.title }} di situs</span>
                            </a>
                            <Link :href="editUrl(item)" class="adm-btn adm-btn--line adm-btn--sm">
                                <Icon :icon="iconEdit" aria-hidden="true" />
                                Edit
                            </Link>
                            <button type="button" class="adm-btn adm-btn--icon adm-btn--danger-ghost adm-btn--sm"
                                title="Hapus" @click="askDelete(item)">
                                <Icon :icon="iconTrash" aria-hidden="true" />
                                <span class="adm-sr">Hapus {{ item.title }}</span>
                            </button>
                        </div>
                    </li>
                </TransitionGroup>
                <Pager :paginator="items" />
            </template>
        </section>

        <ConfirmDelete :open="confirmOpen" :title="`Hapus ${resource.noun}?`" :name="doomed?.title"
            :thumb="storageUrl(doomed?.image)" :busy="deleting" @close="confirmOpen = false" @confirm="destroy" />
    </div>
</template>

<script setup>
// List page shared by Kegiatan, Program and Blog: status tabs, live search, rows with
// edit / view / delete, pagination. What differs per type comes from lib/adminResources.js.
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconAdd from '@iconify-icons/solar/add-circle-linear';
import iconSearch from '@iconify-icons/solar/magnifer-linear';
import iconDocument from '@iconify-icons/solar/document-text-linear';
import iconStar from '@iconify-icons/solar/star-bold';
import iconExternal from '@iconify-icons/solar/arrow-right-up-linear';
import iconEdit from '@iconify-icons/solar/pen-2-linear';
import iconTrash from '@iconify-icons/solar/trash-bin-minimalistic-linear';
import PageHead from './PageHead.vue';
import SearchBox from './SearchBox.vue';
import EmptyState from './EmptyState.vue';
import Thumb from './Thumb.vue';
import Pager from './Pager.vue';
import ConfirmDelete from './ConfirmDelete.vue';
import { capitalize, statusLabel } from '../../lib/adminResources';
import { storageUrl, timeAgo } from '../../lib/adminFormat';
import { revealPage } from '../../lib/adminMotion';
import { useDelete, useLiveSearch } from '../../lib/adminList';

const TABS = [
    { value: 'all', label: 'Semua' },
    { value: 'published', label: 'Terbit' },
    { value: 'archived', label: 'Arsip' },
];

const props = defineProps({
    // One entry of lib/adminResources.js
    resource: { type: Object, required: true },
    // Laravel paginator of the rows
    items: { type: Object, required: true },
    // { all, published, archived }
    counts: { type: Object, required: true },
    // { q, status } as applied by the server
    filters: { type: Object, required: true },
});

const root = ref(null);

const isFiltered = computed(() => Boolean(props.filters.q) || props.filters.status !== 'all');
const summary = computed(() => {
    const { all, published } = props.counts;
    if (!all) return 'Belum ada isi.';
    return `${all} ${props.resource.noun} · ${published} terbit di situs`;
});

const editUrl = (item) => `${props.resource.path}/${item.id}/edit`;

// URL of this list with the current filters, overridden by `changes`. Defaults are left out.
const urlFor = (changes = {}) => {
    const next = { q: props.filters.q ?? '', status: props.filters.status, ...changes };
    const query = new URLSearchParams();
    if (next.q) query.set('q', next.q);
    if (next.status && next.status !== 'all') query.set('status', next.status);
    const text = query.toString();
    return text ? `${props.resource.path}?${text}` : props.resource.path;
};

const { search, loading } = useLiveSearch((term) => urlFor({ q: term }), () => props.filters.q);

const { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave } = useDelete(
    (item) => `${props.resource.path}/${item.id}`,
    `${capitalize(props.resource.noun)} dihapus`,
);

let finishReveal = () => {};
onMounted(() => {
    finishReveal = revealPage(root.value);
});
onBeforeUnmount(() => finishReveal());
</script>
