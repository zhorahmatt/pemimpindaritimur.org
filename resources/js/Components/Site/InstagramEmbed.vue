<template>
    <div class="pdt-insta" :class="`is-${state}`">
        <!-- Filled by Instagram's script; Vue never renders anything inside it. -->
        <div ref="slot" class="pdt-insta__post"></div>

        <a v-if="state !== 'ready'" :href="url" class="pdt-insta__card" target="_blank" rel="noopener">
            <Icon :icon="iconCamera" aria-hidden="true" />
            <span class="pdt-insta__label">{{ state === 'blocked' ? 'Posting Instagram' : 'Memuat posting…' }}</span>
            <span class="pdt-link">
                Lihat di Instagram
                <Icon :icon="iconArrow" aria-hidden="true" />
            </span>
            <span class="pdt-sr">(tab baru)</span>
        </a>
    </div>
</template>

<script setup>
// One Instagram post, shown by Instagram's own embed. The embed starts loading shortly before
// it scrolls into view. Until it is there, and when the script is blocked, a card links to the post.
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Icon } from '@iconify/vue';
import iconCamera from '@iconify-icons/solar/camera-linear';
import iconArrow from '@iconify-icons/solar/arrow-right-up-linear';
import { renderInstagramEmbeds } from '../../lib/instagram';

const props = defineProps({
    // Canonical post URL: https://www.instagram.com/p/<shortcode>/
    url: { type: String, required: true },
});

// 'waiting' (not near the viewport yet) → 'loading' → 'ready' | 'blocked'
const state = ref('waiting');
const slot = ref(null);

const LOAD_TIMEOUT_MS = 20000;
const MIN_POST_HEIGHT = 120;
const INSTAGRAM_ORIGIN = /^https:\/\/(www\.)?instagram\.com$/;

let nearView = null;
let rendered = null;
let giveUp = null;
// The height the post last reported for itself, in pixels.
let measured = 0;

// Instagram's script sizes a new frame from the blockquote it replaces. Ours is empty, so the
// frame would collapse to nothing until the post happens to report its height a second time.
// Keep the reported height and put it back once the script has handled the same message.
function onMessage(event) {
    if (!INSTAGRAM_ORIGIN.test(event.origin)) return;
    const frame = slot.value?.querySelector('iframe');
    if (!frame || event.source !== frame.contentWindow) return;

    let message;
    try {
        message = JSON.parse(event.data);
    } catch {
        return;
    }

    const height = message?.type === 'MEASURE' ? Number(message.details?.height) : 0;
    if (height > 0) measured = height;
    if (!measured) return;

    // A timer, so this runs after the script's own listener whichever was added first.
    window.setTimeout(() => {
        if (frame.isConnected && Number(frame.getAttribute('height')) !== measured) {
            frame.setAttribute('height', String(measured));
        }
    }, 0);
}

async function start() {
    state.value = 'loading';

    const quote = document.createElement('blockquote');
    quote.className = 'instagram-media';
    quote.dataset.instgrmPermalink = props.url;
    quote.dataset.instgrmVersion = '14';
    slot.value.append(quote);
    window.addEventListener('message', onMessage);

    // Instagram swaps the blockquote for a frame; the card leaves once the post takes up real room.
    rendered = new ResizeObserver(([entry]) => {
        if (entry.contentRect.height < MIN_POST_HEIGHT) return;
        rendered.disconnect();
        state.value = 'ready';
    });
    rendered.observe(slot.value);

    try {
        await renderInstagramEmbeds();
    } catch {
        rendered.disconnect();
        window.removeEventListener('message', onMessage);
        quote.remove();
        state.value = 'blocked';
        return;
    }

    // The script ran but the post never arrived (its frame is blocked, or the post is gone).
    giveUp = window.setTimeout(() => {
        if (state.value === 'loading') state.value = 'blocked';
    }, LOAD_TIMEOUT_MS);
}

onMounted(() => {
    nearView = new IntersectionObserver(
        (entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            nearView.disconnect();
            start();
        },
        { rootMargin: '600px 0px' },
    );
    nearView.observe(slot.value);
});

onBeforeUnmount(() => {
    nearView?.disconnect();
    rendered?.disconnect();
    window.removeEventListener('message', onMessage);
    window.clearTimeout(giveUp);
});
</script>
