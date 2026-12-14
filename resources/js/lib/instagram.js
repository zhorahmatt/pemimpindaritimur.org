// Instagram's embed script, loaded once and only when a page actually shows an embed.
const SCRIPT_URL = 'https://www.instagram.com/embed.js';

let loading = null;

/**
 * Resolves once `window.instgrm` is ready. Rejects when the script cannot load
 * (offline, or blocked by a privacy extension); a later call tries again.
 */
function loadScript() {
    if (window.instgrm?.Embeds) return Promise.resolve();

    loading ??= new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = SCRIPT_URL;
        script.async = true;
        const fail = () => {
            script.remove();
            loading = null;
            reject(new Error('Instagram embed script failed to load'));
        };
        script.onload = () => (window.instgrm?.Embeds ? resolve() : fail());
        script.onerror = fail;
        document.head.append(script);
    });

    return loading;
}

/** Turns every `blockquote.instagram-media` on the page that is not rendered yet into a post. */
export async function renderInstagramEmbeds() {
    await loadScript();
    window.instgrm.Embeds.process();
}
