<template>
    <Head>
        <title>Kegiatan Internal - GLP INDTIM</title>
    </Head>

    <ContentIndex :resource="resources.activities" :items="activities" :counts="counts" :filters="filters" />
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';

export default {
    layout: LayoutAdmin,
};
</script>

<script setup>
import { Head } from '@inertiajs/vue3';
import ContentIndex from '../../../Components/Admin/ContentIndex.vue';
import { resources } from '../../../lib/adminResources';

defineProps({
    // Laravel paginator
    activities: { type: Object, required: true },
    // { all, published, archived }
    counts: { type: Object, required: true },
    // { q, status }
    filters: { type: Object, required: true },
});
</script>
