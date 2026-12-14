<template>
    <Head>
        <title>Tambah Blog - GLP INDTIM</title>
    </Head>

    <ContentForm :resource="resources.blogs" />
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
</script>
