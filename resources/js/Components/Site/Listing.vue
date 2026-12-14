<template>
    <SiteLayout :profile="profile">
        <section class="pdt-pagehead">
            <div class="pdt-pagehead__dawn"></div>
            <canvas class="pdt-embers" data-embers="east" data-embers-density="0.6" aria-hidden="true"></canvas>

            <div class="pdt-wrap pdt-pagehead__grid">
                <div>
                    <p class="pdt-eyebrow pdt-eyebrow--light" data-enter>
                        <Icon :icon="iconStar" aria-hidden="true" />
                        {{ eyebrow }}
                    </p>
                    <h1 class="pdt-pagehead__title" data-reveal-words>
                        <slot name="title" />
                    </h1>
                </div>

                <div class="pdt-pagehead__side" data-enter>
                    <p class="pdt-lede">{{ lede }}</p>

                    <form v-if="path" class="pdt-search" role="search" @submit.prevent="submit">
                        <label :for="fieldId" class="pdt-sr">Cari {{ noun }}</label>
                        <Icon :icon="iconSearch" aria-hidden="true" />
                        <input :id="fieldId" v-model.trim="term" type="search" :placeholder="`Cari judul ${noun}…`"
                            autocomplete="off" enterkeyhint="search" />
                        <button type="submit" class="pdt-btn pdt-btn--primary pdt-btn--sm">Cari</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="pdt-section pdt-section--list" :aria-label="`Daftar ${noun}`">
            <div class="pdt-wrap">
                <div class="pdt-listbar" :class="{ 'pdt-listbar--joined': joined && total }">
                    <p v-if="paginator && total">
                        Menampilkan <strong>{{ paginator.from }}–{{ paginator.to }}</strong> dari
                        <strong>{{ formatNumber(total) }}</strong> {{ noun }}
                    </p>
                    <p v-else>
                        <strong>{{ formatNumber(total) }}</strong> {{ noun }}
                    </p>
                    <p v-if="search">
                        Hasil pencarian “{{ search }}” ·
                        <Link :href="path" class="pdt-listbar__clear">Hapus pencarian</Link>
                    </p>
                </div>

                <div v-if="!total" class="pdt-empty">
                    <Icon :icon="iconStar" aria-hidden="true" />
                    <h2>{{ search ? `Tidak ada ${noun} yang cocok` : `Belum ada ${noun}` }}</h2>
                    <p v-if="search">
                        Tidak ada {{ noun }} dengan judul yang memuat “{{ search }}”. Coba kata kunci lain atau lihat
                        semuanya.
                    </p>
                    <p v-else>Konten akan tampil di sini begitu dipublikasikan.</p>
                    <Link :href="search ? path : '/'" class="pdt-link">
                        {{ search ? `Lihat semua ${noun}` : 'Kembali ke beranda' }}
                        <Icon :icon="iconArrow" aria-hidden="true" />
                    </Link>
                </div>

                <template v-else>
                    <slot />
                    <SitePager v-if="paginator" :paginator="paginator" />
                </template>
            </div>
        </section>

        <slot name="after" />
    </SiteLayout>
</template>

<script setup>
// Shared frame of the listing pages (kegiatan, program, cerita, galeri): dark page head with
// an optional title search, a result bar, the empty state and pagination.
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconStar from '@iconify-icons/solar/star-bold';
import iconSearch from '@iconify-icons/solar/magnifer-linear';
import iconArrow from '@iconify-icons/solar/arrow-right-linear';
import SiteLayout from '../../Layouts/Site.vue';
import SitePager from './Pager.vue';
import { formatNumber } from '../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    eyebrow: { type: String, required: true },
    lede: { type: String, required: true },
    // Lower-case plural noun used in labels: "kegiatan", "program amal", "cerita", "foto".
    noun: { type: String, required: true },
    // Laravel paginator; leave out for an unpaginated list and pass `count` instead.
    paginator: { type: Object, default: null },
    count: { type: Number, default: 0 },
    // Listing URL; enables the search form when set.
    path: { type: String, default: '' },
    // The active search term, as the server applied it.
    search: { type: String, default: '' },
    // The list draws its own top rule, so the result bar must not add a second one.
    joined: { type: Boolean, default: false },
});

const total = computed(() => (props.paginator ? props.paginator.total : props.count));
const fieldId = computed(() => `pdt-search-${props.path.replace(/\W+/g, '') || 'field'}`);

// Searching and paging keep this component mounted, so follow the server's value.
const term = ref(props.search);
watch(
    () => props.search,
    (value) => {
        term.value = value;
    },
);

const submit = () => router.get(props.path, term.value ? { q: term.value } : {});
</script>
