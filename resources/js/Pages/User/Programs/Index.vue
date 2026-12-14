<template>
    <Head>
        <title>Program Amal - GLP INDTIM</title>
    </Head>

    <SiteListing :profile="profile" eyebrow="Program Amal · #DariTimurBeriDampak"
        lede="Program dan kegiatan yang tumbuh dari hati, demi aksi nyata penuh arti." noun="program amal"
        :paginator="programs" path="/programs" :search="search">
        <template #title><span class="pdt-thin">Bersama</span> menebar <b>manfaat</b></template>

        <ul class="pdt-grid" data-reveal-group>
            <li v-for="program in programs.data" :key="program.id">
                <Link :href="`/programs/${program.slug}`" class="pdt-card">
                    <div class="pdt-media">
                        <img :src="`/storage/${program.image}`" alt="" loading="lazy" decoding="async"
                            @error="onImageError" />
                        <span class="pdt-media__tag" aria-hidden="true">
                            Lihat
                            <Icon :icon="iconArrow" />
                        </span>
                    </div>
                    <div class="pdt-card__body">
                        <span class="pdt-badge" :class="phaseClass(program.phase)">{{ program.phase }}</span>
                        <h2 class="pdt-clamp-2">{{ program.title }}</h2>
                        <p class="pdt-clamp-3">{{ excerpt(program.content) }}</p>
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
    programs: { type: Object, required: true },
    search: { type: String, default: '' },
});
</script>
