<template>
    <Head>
        <title>Edit Blog - GLP INDTIM</title>
    </Head>

    <ContentForm :key="blog.id" :resource="resources.blogs" :item="blog" />
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { Head } from '@inertiajs/vue3';
import ContentForm from '../../../Components/Admin/ContentForm.vue';
import { resources } from '../../../lib/adminResources';

defineProps({
    blog: { type: Object, required: true },
});
</script>
