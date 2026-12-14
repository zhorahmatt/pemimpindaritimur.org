<template>
    <div v-if="paginator.total > 0" class="adm-list__foot">
        <span>Menampilkan {{ paginator.from }}–{{ paginator.to }} dari {{ paginator.total }}</span>

        <nav v-if="paginator.last_page > 1" class="adm-pager" aria-label="Halaman">
            <component :is="previous.url ? Link : 'span'" v-bind="linkProps(previous)" class="adm-pager__link"
                :class="{ 'is-off': !previous.url }">
                <Icon :icon="iconPrevious" aria-hidden="true" />
                <span class="adm-sr">Halaman sebelumnya</span>
            </component>

            <template v-for="(link, index) in pages" :key="index">
                <component :is="link.url ? Link : 'span'" v-bind="linkProps(link)" class="adm-pager__link"
                    :aria-current="link.active ? 'page' : undefined">{{ plain(link.label) }}</component>
            </template>

            <component :is="next.url ? Link : 'span'" v-bind="linkProps(next)" class="adm-pager__link"
                :class="{ 'is-off': !next.url }">
                <Icon :icon="iconNext" aria-hidden="true" />
                <span class="adm-sr">Halaman berikutnya</span>
            </component>
        </nav>
    </div>
</template>

<script setup>
// Footer of a paginated list. `paginator` is a Laravel LengthAwarePaginator as Inertia sends it.
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconPrevious from '@iconify-icons/solar/alt-arrow-left-linear';
import iconNext from '@iconify-icons/solar/alt-arrow-right-linear';

const props = defineProps({
    paginator: { type: Object, required: true },
});

// Laravel puts "previous" first and "next" last; the page numbers sit between them.
const previous = computed(() => props.paginator.links[0]);
const next = computed(() => props.paginator.links[props.paginator.links.length - 1]);
const pages = computed(() => props.paginator.links.slice(1, -1));

const linkProps = (link) => (link.url ? { href: link.url, preserveState: true } : {});

// Labels can carry HTML entities ("&hellip;").
const plain = (label) => String(label).replace('&hellip;', '…').replace(/&[a-z]+;/g, '');
</script>
