<template>
    <Head>
        <title>Edit Program - GLP INDTIM</title>
    </Head>

    <ContentForm :key="program.id" :resource="resources.programs" :item="program" />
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
    program: { type: Object, required: true },
});
</script>
