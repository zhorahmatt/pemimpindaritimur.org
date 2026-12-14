<template>
    <Head>
        <title>Edit Kegiatan - GLP INDTIM</title>
    </Head>

    <ContentForm :key="activity.id" :resource="resources.activities" :item="activity" />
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
    activity: { type: Object, required: true },
});
</script>
