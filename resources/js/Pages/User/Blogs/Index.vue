<template>
    <Head>
        <title>Blog - GLP INDTIM</title>
    </Head>

    <SiteListing :profile="profile" eyebrow="Cerita dari Timur · #CeritaDariTimur"
        lede="Kisah, refleksi, dan inspirasi dari perjalanan kami menebar kebaikan." noun="cerita"
        :paginator="blogs" path="/blogs" :search="search" joined>
        <template #title><span class="pdt-thin">Catatan</span> <b>kebaikan</b></template>

        <ul class="pdt-stories" data-reveal-group>
            <li v-for="blog in blogs.data" :key="blog.id">
                <Link :href="`/blogs/${blog.slug}`" class="pdt-story">
                    <span class="pdt-story__meta">
                        <strong>{{ blog.category }}</strong>
                        <time :datetime="blog.created_at">{{ formatDate(blog.created_at) }}</time>
                    </span>
                    <div>
                        <h2>{{ blog.title }}</h2>
                        <p class="pdt-clamp-2">{{ excerpt(blog.content) }}</p>
                    </div>
                    <div class="pdt-media">
                        <img :src="`/storage/${blog.image}`" alt="" loading="lazy" decoding="async"
                            @error="onImageError" />
                    </div>
                </Link>
            </li>
        </ul>
    </SiteListing>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import SiteListing from '../../../Components/Site/Listing.vue';
import { excerpt, formatDate, onImageError } from '../../../lib/content';

defineProps({
    profile: { type: Object, required: true },
    blogs: { type: Object, required: true },
    search: { type: String, default: '' },
});
</script>
