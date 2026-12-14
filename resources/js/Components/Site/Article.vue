<template>
    <SiteLayout :profile="profile">
        <article>
            <header class="pdt-pagehead pdt-pagehead--article">
                <div class="pdt-pagehead__dawn"></div>

                <div class="pdt-wrap">
                    <nav class="pdt-crumbs" aria-label="Jejak navigasi" data-enter>
                        <ol>
                            <li><Link href="/">Beranda</Link></li>
                            <li><Link :href="list.href">{{ list.label }}</Link></li>
                        </ol>
                    </nav>

                    <div class="pdt-article__head">
                        <div>
                            <p class="pdt-article__meta" data-enter>
                                <span v-if="phase" class="pdt-badge" :class="phaseClass(phase)">{{ phase }}</span>
                                <strong v-if="category">{{ category }}</strong>
                                <time v-if="date" :datetime="date">{{ formatDate(date) }}</time>
                            </p>
                            <h1 class="pdt-article__title" data-reveal-words>{{ title }}</h1>
                        </div>

                        <!-- Photos are cropped to the frame; the link opens the whole picture. -->
                        <a class="pdt-media" :href="imageUrl" target="_blank" rel="noopener">
                            <img :src="imageUrl" :alt="`Foto ${title}`" decoding="async" fetchpriority="high"
                                @error="onImageError" />
                            <span class="pdt-media__tag">
                                Lihat gambar penuh
                                <Icon :icon="iconOpen" aria-hidden="true" />
                            </span>
                        </a>
                    </div>
                </div>
            </header>

            <div class="pdt-article__body">
                <div class="pdt-wrap pdt-article__layout">
                    <div class="pdt-prose" v-html="content"></div>

                    <aside class="pdt-share" :aria-label="`Bagikan ${noun}`">
                        <h2>Bagikan {{ noun }} ini</h2>
                        <ul>
                            <li>
                                <a :href="whatsappUrl" target="_blank" rel="noopener" class="pdt-chip">
                                    WhatsApp
                                    <Icon :icon="iconOpen" aria-hidden="true" />
                                </a>
                            </li>
                            <li>
                                <a :href="facebookUrl" target="_blank" rel="noopener" class="pdt-chip">
                                    Facebook
                                    <Icon :icon="iconOpen" aria-hidden="true" />
                                </a>
                            </li>
                            <li>
                                <button type="button" class="pdt-chip" @click="copyLink">
                                    {{ copyState === 'copied' ? 'Tautan tersalin' : 'Salin tautan' }}
                                    <Icon :icon="copyState === 'copied' ? iconCheck : iconCopy" aria-hidden="true" />
                                </button>
                            </li>
                        </ul>
                        <p class="pdt-share__status" role="status" aria-live="polite">{{ copyMessage }}</p>

                        <Link :href="list.href" class="pdt-link">
                            <Icon :icon="iconBack" aria-hidden="true" />
                            {{ list.all }}
                        </Link>
                    </aside>
                </div>
            </div>
        </article>
    </SiteLayout>
</template>

<script setup>
// Detail page of a kegiatan, program or cerita: dark head with the title and photo,
// the rich-text body, and a share column that stays in view on wide screens.
import { computed, onBeforeUnmount, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconOpen from '@iconify-icons/solar/arrow-right-up-linear';
import iconBack from '@iconify-icons/solar/arrow-left-linear';
import iconCopy from '@iconify-icons/solar/copy-linear';
import iconCheck from '@iconify-icons/solar/check-circle-linear';
import SiteLayout from '../../Layouts/Site.vue';
import { formatDate, onImageError, phaseClass } from '../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    // The listing this item belongs to: { href, label, all }, e.g. "/blogs", "Cerita", "Semua cerita".
    list: { type: Object, required: true },
    // Lower-case singular noun for labels: "kegiatan", "program", "cerita".
    noun: { type: String, required: true },
    title: { type: String, required: true },
    image: { type: String, default: '' },
    // Rich text written in the admin panel's editor.
    content: { type: String, default: '' },
    phase: { type: String, default: '' },
    category: { type: String, default: '' },
    date: { type: String, default: '' },
});

const imageUrl = computed(() => `/storage/${props.image}`);

const currentUrl = window.location.href;
const whatsappUrl = computed(() => `https://wa.me/?text=${encodeURIComponent(`${props.title} ${currentUrl}`)}`);
const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`;

const copyState = ref('idle');
const copyMessage = ref('');
let copyTimer;

async function copyLink() {
    try {
        await navigator.clipboard.writeText(currentUrl);
        copyState.value = 'copied';
        copyMessage.value = 'Terima kasih telah membantu menyebarkan informasi ini.';
    } catch {
        copyState.value = 'error';
        copyMessage.value = 'Gagal menyalin otomatis. Silakan salin alamat halaman ini dari bilah alamat.';
    }
    clearTimeout(copyTimer);
    copyTimer = setTimeout(() => {
        copyState.value = 'idle';
        copyMessage.value = '';
    }, 4000);
}

onBeforeUnmount(() => clearTimeout(copyTimer));
</script>
