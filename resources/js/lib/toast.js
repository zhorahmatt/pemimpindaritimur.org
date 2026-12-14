// Toast messages of the admin area. The list is rendered once by Components/Admin/Toaster.vue,
// which lives in the admin layout, so a toast survives the move from a form to its list page.
import { reactive } from 'vue';

export const toasts = reactive([]);

const DEFAULT_DURATION_MS = 4000;
let nextId = 1;

export function dismissToast(id) {
    const index = toasts.findIndex((entry) => entry.id === id);
    if (index !== -1) toasts.splice(index, 1);
}

/**
 * @param {string} message
 * @param {{ type?: 'success' | 'error', duration?: number }} [options]
 */
export function toast(message, { type = 'success', duration = DEFAULT_DURATION_MS } = {}) {
    const id = nextId++;
    toasts.push({ id, message, type, duration });
    return id;
}

toast.error = (message, options = {}) => toast(message, { ...options, type: 'error', duration: options.duration ?? 6000 });
