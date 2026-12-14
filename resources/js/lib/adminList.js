// Behaviour shared by the admin list pages: live search and delete-with-confirmation.
import { onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { collapseOut } from './adminMotion';
import { toast } from './toast';

const SEARCH_DELAY_MS = 350;

/**
 * Search box that asks the server once typing pauses.
 *
 * @param {(term: string) => string} urlFor  URL of the list for a search term
 * @param {() => string} applied             the term the server actually applied (a prop)
 */
export function useLiveSearch(urlFor, applied) {
    const search = ref(applied() ?? '');
    const loading = ref(false);
    let timer = null;

    watch(search, (term) => {
        window.clearTimeout(timer);
        if (term === (applied() ?? '')) return;
        timer = window.setTimeout(() => {
            router.get(urlFor(term.trim()), {}, {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => (loading.value = true),
                onFinish: () => (loading.value = false),
            });
        }, SEARCH_DELAY_MS);
    });

    // The server is the source of truth (a delete redirects to the unfiltered list).
    watch(applied, (term) => {
        search.value = term ?? '';
    });

    onBeforeUnmount(() => window.clearTimeout(timer));

    return { search, loading };
}

/**
 * Delete flow of a list: ask, send, toast, and animate only the row that was deleted.
 *
 * @param {(item: object) => string} urlFor  DELETE URL of an item
 * @param {string} doneMessage               toast shown after the delete
 * @param {(el: Element, done: Function) => void} [animate]  how the deleted row leaves
 */
export function useDelete(urlFor, doneMessage, animate = collapseOut) {
    const doomed = ref(null);
    const confirmOpen = ref(false);
    const deleting = ref(false);
    let leavingId = null;

    const askDelete = (item) => {
        doomed.value = item;
        confirmOpen.value = true;
    };

    const destroy = () => {
        const item = doomed.value;
        if (!item || deleting.value) return;
        deleting.value = true;
        leavingId = item.id;
        router.delete(urlFor(item), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                confirmOpen.value = false;
                toast(doneMessage);
            },
            // The server may refuse with a reason (a role still in use, the last administrator).
            onError: (errors) => {
                confirmOpen.value = false;
                toast.error(Object.values(errors)[0] ?? 'Gagal menghapus. Coba lagi.');
            },
            onFinish: () => (deleting.value = false),
        });
    };

    // <TransitionGroup @leave>: rows swapped out by paging or search just go.
    const onRowLeave = (el, done) => {
        if (leavingId !== null && el.dataset.id === String(leavingId)) {
            leavingId = null;
            animate(el, done);
        } else {
            done();
        }
    };

    return { doomed, confirmOpen, deleting, askDelete, destroy, onRowLeave };
}
