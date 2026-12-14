<template>
    <Head>
        <title>Detail Kegiatan - GLP INDTIM</title>
        <meta name="description" :content="metaDescription">

        <!-- Open Graph Meta Tags -->
        <meta property="og:type" content="article">
        <meta property="og:title" :content="activity.title">
        <meta property="og:description" :content="metaDescription">
        <meta property="og:image" :content="imageUrl">
        <meta property="og:image:width" content="800">
        <meta property="og:image:height" content="800">
        <meta property="og:url" :content="currentUrl">
        <meta property="og:site_name" content="GLP INDTIM">
        <meta property="article:author" content="GLP INDTIM">
        <meta property="article:published_time" :content="activity.created_at">

        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" :content="activity.title">
        <meta name="twitter:description" :content="metaDescription">
        <meta name="twitter:image" :content="imageUrl">

        <!-- Additional Meta Tags -->
        <meta name="author" content="GLP INDTIM">
        <link rel="canonical" :href="currentUrl">
    </Head>

    <SiteArticle :profile="profile" :list="list" noun="kegiatan" :title="activity.title" :image="activity.image"
        :content="activity.content" :phase="activity.phase" />
</template>

<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import SiteArticle from '../../../Components/Site/Article.vue';
import { excerpt } from '../../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    activity: { type: Object, required: true },
});

const list = { href: '/activities', label: 'Kegiatan', all: 'Semua kegiatan' };

const currentUrl = window.location.href;
const imageUrl = computed(() => `${window.location.origin}/storage/${props.activity.image}`);
const metaDescription = computed(() => {
    const text = excerpt(props.activity.content, 151);
    return text.length > 150 ? `${text.slice(0, 150)}...` : text;
});
</script>
