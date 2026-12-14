<template>
    <Head>
        <title>Galeri Kami - GLP INDTIM</title>
    </Head>

    <SiteListing :profile="profile" eyebrow="Galeri"
        lede="Potret kehidupan dan perjuangan yang terus kami jalani dan abadikan." :noun="noun"
        :count="galleries.length + instagramPosts.length">
        <template #title><span class="pdt-thin">Cerita</span> lewat <b>lensa</b></template>

        <ul v-if="galleries.length" class="pdt-wall">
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

        <section v-if="instagramPosts.length" class="pdt-instawall" :class="{ 'pdt-instawall--after': galleries.length }"
            aria-labelledby="galeri-instagram">
            <header class="pdt-instawall__head">
                <h2 id="galeri-instagram" class="pdt-instawall__title">
                    <span class="pdt-thin">Dari</span> <b>Instagram</b>
                </h2>
                <a v-if="instagramHandle" :href="`https://instagram.com/${instagramHandle}`" class="pdt-link"
                    target="_blank" rel="noopener">
                    @{{ instagramHandle }}
                    <Icon :icon="iconArrow" aria-hidden="true" />
                    <span class="pdt-sr">di Instagram (tab baru)</span>
                </a>
            </header>

            <ul class="pdt-instagrid">
                <li v-for="post in instagramPosts" :key="post.id">
                    <InstagramEmbed :url="post.url" />
                </li>
            </ul>
        </section>

        <template #after>
            <FsLightbox :toggler="toggler" :slide="slide" :sources="sources" type="image" />
        </template>
    </SiteListing>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconArrow from '@iconify-icons/solar/arrow-right-up-linear';
import FsLightbox from 'fslightbox-vue';
import SiteListing from '../../../Components/Site/Listing.vue';
import InstagramEmbed from '../../../Components/Site/InstagramEmbed.vue';
import { onImageError } from '../../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    galleries: { type: Array, default: () => [] },
    // Instagram posts shown as embeds, newest first: { id, kind, shortcode, url }
    instagramPosts: { type: Array, default: () => [] },
});

// What the result bar counts.
const noun = computed(() => {
    if (!props.instagramPosts.length) return 'foto';
    return props.galleries.length ? 'foto dan posting Instagram' : 'posting Instagram';
});

// The profile form stores "-" for channels the foundation does not use.
const instagramHandle = computed(() => {
    const handle = (props.profile.instagram ?? '').trim().replace(/^@/, '');
    return handle && handle !== '-' ? handle : '';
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
