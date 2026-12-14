<template>
    <nav v-if="paginator.last_page > 1" class="pdt-pager" aria-label="Navigasi halaman">
        <component :is="previous.url ? Link : 'span'" :href="previous.url || undefined" class="pdt-pager__btn"
            :aria-disabled="previous.url ? undefined : 'true'">
            <Icon :icon="iconPrev" aria-hidden="true" />
            <span class="pdt-sr">Halaman sebelumnya</span>
        </component>

        <ol>
            <li v-for="(link, index) in pages" :key="index">
                <Link v-if="link.url" :href="link.url" class="pdt-pager__num"
                    :aria-current="link.active ? 'page' : undefined">
                    <span class="pdt-sr">Halaman </span>{{ link.label }}
                </Link>
                <span v-else class="pdt-pager__gap" aria-hidden="true">…</span>
            </li>
        </ol>

        <!-- Small screens: the numbers give way to a compact position. -->
        <p class="pdt-pager__status">Halaman {{ paginator.current_page }} dari {{ paginator.last_page }}</p>

        <component :is="next.url ? Link : 'span'" :href="next.url || undefined" class="pdt-pager__btn"
            :aria-disabled="next.url ? undefined : 'true'">
            <Icon :icon="iconNext" aria-hidden="true" />
            <span class="pdt-sr">Halaman berikutnya</span>
        </component>
    </nav>
</template>

<script setup>
// Pagination for a Laravel paginator: its `links` start with "previous" and end with "next".
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconPrev from '@iconify-icons/solar/arrow-left-linear';
import iconNext from '@iconify-icons/solar/arrow-right-linear';

const props = defineProps({
    paginator: { type: Object, required: true },
});

const previous = computed(() => props.paginator.links[0]);
const next = computed(() => props.paginator.links[props.paginator.links.length - 1]);
const pages = computed(() => props.paginator.links.slice(1, -1));
</script>
