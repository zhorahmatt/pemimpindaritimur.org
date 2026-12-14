<template>
    <Head>
        <title>Galeri Kami - GLP INDTIM</title>
    </Head>

    <SiteListing :profile="profile" eyebrow="Galeri"
        lede="Potret kehidupan dan perjuangan yang terus kami jalani dan abadikan." noun="foto"
        :count="galleries.length">
        <template #title><span class="pdt-thin">Cerita</span> lewat <b>lensa</b></template>

        <ul class="pdt-wall">
            <li v-for="(photo, index) in galleries" :key="photo.id">
                <button type="button" class="pdt-media" @click="open(index)">
                    <img :src="`/storage/${photo.image}`" :alt="photo.description || `Foto galeri ${index + 1}`"
                        loading="lazy" decoding="async" @error="onImageError" />
                    <span v-if="photo.description" class="pdt-media__tag" aria-hidden="true">
                        <span class="pdt-clamp-2">{{ photo.description }}</span>
                    </span>
                    <span class="pdt-sr">Perbesar foto</span>
                </button>
            </li>
        </ul>

        <template #after>
            <FsLightbox :toggler="toggler" :slide="slide" :sources="sources" type="image" />
        </template>
    </SiteListing>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import FsLightbox from 'fslightbox-vue';
import SiteListing from '../../../Components/Site/Listing.vue';
import { onImageError } from '../../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    galleries: { type: Array, default: () => [] },
});

// Lightbox: flipping `toggler` opens it on `slide` (1-based).
const sources = computed(() => props.galleries.map((photo) => `/storage/${photo.image}`));
const toggler = ref(false);
const slide = ref(1);

function open(index) {
    slide.value = index + 1;
    toggler.value = !toggler.value;
}
</script>
