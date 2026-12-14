<template>
    <Head>
        <title>Detail Program - GLP INDTIM</title>
        <meta name="description" :content="metaDescription">

        <!-- Open Graph Meta Tags -->
        <meta property="og:type" content="article">
        <meta property="og:title" :content="program.title">
        <meta property="og:description" :content="metaDescription">
        <meta property="og:image" :content="imageUrl">
        <meta property="og:image:width" content="800">
        <meta property="og:image:height" content="800">
        <meta property="og:url" :content="currentUrl">
        <meta property="og:site_name" content="GLP INDTIM">
        <meta property="article:author" content="GLP INDTIM">
        <meta property="article:published_time" :content="program.created_at">

        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" :content="program.title">
        <meta name="twitter:description" :content="metaDescription">
        <meta name="twitter:image" :content="imageUrl">

        <!-- Additional Meta Tags -->
        <meta name="author" content="GLP INDTIM">
        <link rel="canonical" :href="currentUrl">
    </Head>

    <SiteArticle :profile="profile" :list="list" noun="program" :title="program.title" :image="program.image"
        :content="program.content" :phase="program.phase" />
</template>

<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import SiteArticle from '../../../Components/Site/Article.vue';
import { excerpt } from '../../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    program: { type: Object, required: true },
});

const list = { href: '/programs', label: 'Program', all: 'Semua program amal' };

const currentUrl = window.location.href;
const imageUrl = computed(() => `${window.location.origin}/storage/${props.program.image}`);
const metaDescription = computed(() => {
    const text = excerpt(props.program.content, 151);
    return text.length > 150 ? `${text.slice(0, 150)}...` : text;
});
</script>
