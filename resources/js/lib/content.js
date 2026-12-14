// Small helpers shared by the public pages.

const numberFormat = new Intl.NumberFormat('id-ID');
const dateFormat = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

export const formatNumber = (value) => numberFormat.format(Number(value) || 0);
export const formatDate = (value) => dateFormat.format(new Date(value));
export const pad = (value) => String(value).padStart(2, '0');

const phaseClasses = {
    'Akan Datang': 'pdt-badge--upcoming',
    Dibuka: 'pdt-badge--open',
    Ditutup: 'pdt-badge--closed',
    Terlaksana: 'pdt-badge--done',
};
export const phaseClass = (phase) => phaseClasses[phase] || '';

// Rich-text content becomes a plain one-paragraph teaser: tags and emoji out, whitespace collapsed.
const excerptCache = new Map();
export function excerpt(html, length = 320) {
    if (!html) return '';
    const key = `${length}:${html}`;
    if (excerptCache.has(key)) return excerptCache.get(key);
    const text = (new DOMParser().parseFromString(html, 'text/html').body.textContent || '')
        .replace(/[\p{Extended_Pictographic}\u{FE0F}\u{200D}]/gu, '')
        .replace(/\s+/g, ' ')
        .trim()
        .slice(0, length);
    excerptCache.set(key, text);
    return text;
}

// A photo that fails to load leaves its frame as a plain tinted panel instead of a broken icon.
export const onImageError = (event) => event.target.closest('.pdt-media')?.classList.add('is-missing');
