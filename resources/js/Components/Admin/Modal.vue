<template>
    <!-- Rendered in the layer the admin layout provides, above the sidebar. -->
    <Teleport defer to="#adm-overlays">
        <Transition :css="false" @enter="onEnter" @leave="onLeave">
            <div v-if="open" ref="root" class="adm-dialog" @keydown="onKeydown">
                <div class="adm-dialog__scrim" @click="requestClose"></div>
                <component :is="form ? 'form' : 'div'" ref="panel" class="adm-dialog__panel"
                    :class="size ? `adm-dialog__panel--${size}` : null" role="dialog" aria-modal="true"
                    :aria-labelledby="titleId" tabindex="-1" :novalidate="form ? true : undefined"
                    @submit.prevent="$emit('submit')">
                    <div class="adm-dialog__head">
                        <h2 :id="titleId">{{ title }}</h2>
                        <button type="button" class="adm-btn adm-btn--icon adm-btn--ghost adm-btn--sm" :disabled="busy"
                            @click="requestClose">
                            <Icon :icon="iconClose" aria-hidden="true" />
                            <span class="adm-sr">Tutup</span>
                        </button>
                    </div>
                    <div class="adm-dialog__body">
                        <slot />
                    </div>
                    <div v-if="$slots.footer" class="adm-dialog__foot">
                        <slot name="footer" />
                    </div>
                </component>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
// Modal dialog: traps focus, closes on Escape or a click outside (unless `busy`),
// and gives focus back to whatever opened it.
import { nextTick, onBeforeUnmount, ref, useId, watch } from 'vue';
import { Icon } from '@iconify/vue';
import iconClose from '@iconify-icons/solar/close-circle-linear';
import { dialogIn, dialogOut } from '../../lib/adminMotion';

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

const props = defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, required: true },
    // '', 'sm' or 'lg'
    size: { type: String, default: '' },
    // Render the panel as a <form> and emit `submit`.
    form: { type: Boolean, default: false },
    // While true the dialog cannot be dismissed (a request is running).
    busy: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'submit']);

const titleId = useId();
const root = ref(null);
const panel = ref(null);
let opener = null;

const requestClose = () => {
    if (!props.busy) emit('close');
};

const focusables = () => Array.from(panel.value?.querySelectorAll(FOCUSABLE) ?? []).filter((el) => el.offsetParent !== null);

const onKeydown = (event) => {
    if (event.key === 'Escape') {
        event.stopPropagation();
        requestClose();
        return;
    }
    if (event.key !== 'Tab') return;

    const items = focusables();
    if (!items.length) return;
    const first = items[0];
    const last = items[items.length - 1];
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
};

const lockScroll = (locked) => {
    document.documentElement.style.overflow = locked ? 'hidden' : '';
};

watch(
    () => props.open,
    async (open) => {
        if (open) {
            opener = document.activeElement;
            lockScroll(true);
            await nextTick();
            const target = panel.value?.querySelector('[data-autofocus]') ?? panel.value?.querySelector('input:not([type="file"]), textarea, select') ?? panel.value;
            target?.focus({ preventScroll: true });
        } else {
            lockScroll(false);
            opener?.focus?.({ preventScroll: true });
            opener = null;
        }
    },
);

onBeforeUnmount(() => lockScroll(false));

const onEnter = (el, done) => dialogIn(el, done);
const onLeave = (el, done) => dialogOut(el, done);
</script>
