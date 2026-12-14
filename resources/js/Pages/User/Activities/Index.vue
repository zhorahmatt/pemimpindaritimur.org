<template>
    <Head>
        <title>Kegiatan Internal - GLP INDTIM</title>
    </Head>

    <SiteListing :profile="profile" eyebrow="Kegiatan Internal"
        lede="Tempat jiwa-jiwa bertumbuh, berbagi ilmu dan semangat dalam harmoni kebersamaan." noun="kegiatan"
        :paginator="activities" path="/activities" :search="search">
        <template #title><span class="pdt-thin">Bersama</span> menyatukan <b>langkah</b></template>

        <ul class="pdt-grid" data-reveal-group>
            <li v-for="activity in activities.data" :key="activity.id">
                <Link :href="`/activities/${activity.slug}`" class="pdt-card">
                    <div class="pdt-media">
                        <img :src="`/storage/${activity.image}`" alt="" loading="lazy" decoding="async"
                            @error="onImageError" />
                        <span class="pdt-media__tag" aria-hidden="true">
                            Lihat
                            <Icon :icon="iconArrow" />
                        </span>
                    </div>
                    <div class="pdt-card__body">
                        <span class="pdt-badge" :class="phaseClass(activity.phase)">{{ activity.phase }}</span>
                        <h2 class="pdt-clamp-2">{{ activity.title }}</h2>
                        <p class="pdt-clamp-3">{{ excerpt(activity.content) }}</p>
                    </div>
                </Link>
            </li>
        </ul>
    </SiteListing>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconArrow from '@iconify-icons/solar/arrow-right-linear';
import SiteListing from '../../../Components/Site/Listing.vue';
import { excerpt, onImageError, phaseClass } from '../../../lib/content';

defineProps({
    profile: { type: Object, required: true },
    activities: { type: Object, required: true },
    search: { type: String, default: '' },
});
</script>
