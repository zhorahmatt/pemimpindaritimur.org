<template>
    <TransitionGroup tag="div" class="adm-toasts" :css="false" aria-live="polite" @enter="onEnter" @leave="onLeave">
        <div v-for="entry in toasts" :key="entry.id" class="adm-toast" :class="`adm-toast--${entry.type}`"
            :data-toast-id="entry.id"
            :role="entry.type === 'error' ? 'alert' : 'status'" @mouseenter="pause(entry)" @mouseleave="resume(entry)">
            <Icon :icon="entry.type === 'error' ? iconError : iconSuccess" aria-hidden="true" />
            <span style="flex: 1">{{ entry.message }}</span>
            <button type="button" class="adm-toast__close" @click="dismissToast(entry.id)">
                <Icon :icon="iconClose" aria-hidden="true" />
                <span class="adm-sr">Tutup pesan</span>
            </button>
            <span class="adm-toast__timer" aria-hidden="true" :style="{ animationDuration: `${entry.duration}ms` }"></span>
        </div>
    </TransitionGroup>
</template>

<script setup>
// Shows the messages queued with toast() from lib/toast.js. Each one leaves by itself;
// hovering holds it (the CSS timer bar pauses with it).
import { onBeforeUnmount } from 'vue';
import { Icon } from '@iconify/vue';
import iconSuccess from '@iconify-icons/solar/check-circle-bold';
import iconError from '@iconify-icons/solar/danger-circle-bold';
import iconClose from '@iconify-icons/solar/close-circle-linear';
import { dismissToast, toasts } from '../../lib/toast';
import { toastIn, toastOut } from '../../lib/adminMotion';

// id -> { handle, startedAt, remaining }
const timers = new Map();

const schedule = (entry, remaining) => {
    const handle = window.setTimeout(() => dismissToast(entry.id), remaining);
    timers.set(entry.id, { handle, startedAt: Date.now(), remaining });
};

const pause = (entry) => {
    const timer = timers.get(entry.id);
    if (!timer) return;
    window.clearTimeout(timer.handle);
    timers.set(entry.id, { ...timer, handle: null, remaining: Math.max(0, timer.remaining - (Date.now() - timer.startedAt)) });
};

const resume = (entry) => {
    const timer = timers.get(entry.id);
    if (timer && timer.handle === null) schedule(entry, timer.remaining);
};

const onEnter = (el, done) => {
    const entry = toasts.find((item) => String(item.id) === el.dataset.toastId) ?? toasts[toasts.length - 1];
    if (entry && !timers.has(entry.id)) schedule(entry, entry.duration);
    toastIn(el, done);
};

const onLeave = (el, done) => toastOut(el, done);

onBeforeUnmount(() => {
    timers.forEach((timer) => window.clearTimeout(timer.handle));
    timers.clear();
});
</script>
