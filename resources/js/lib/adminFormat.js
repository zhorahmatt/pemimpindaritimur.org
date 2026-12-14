// Formatting helpers shared by the admin pages.

const relative = new Intl.RelativeTimeFormat('id', { numeric: 'auto' });

const STEPS = [
    ['year', 31536000],
    ['month', 2592000],
    ['day', 86400],
    ['hour', 3600],
    ['minute', 60],
];

/** "2 hari yang lalu" for an ISO date string. */
export function timeAgo(iso) {
    if (!iso) return '';
    const seconds = (new Date(iso).getTime() - Date.now()) / 1000;
    for (const [unit, size] of STEPS) {
        if (Math.abs(seconds) >= size) return relative.format(Math.round(seconds / size), unit);
    }
    return 'baru saja';
}

/** "1,4 MB" for a size in bytes. */
export function fileSize(bytes) {
    if (!Number.isFinite(bytes)) return '';
    if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    return `${(bytes / (1024 * 1024)).toLocaleString('id-ID', { maximumFractionDigits: 1 })} MB`;
}

/** Path of an uploaded file as stored in the database -> URL. */
export const storageUrl = (path) => (path ? `/storage/${path}` : null);

/** Same rule the site has always used to derive a slug from a title. */
export function slugify(title) {
    return String(title ?? '')
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/--+/g, '-');
}

/** True when rich-text HTML holds no visible text or image. */
export function isBlankHtml(html) {
    if (!html) return true;
    if (/<img|<iframe|<video/i.test(html)) return false;
    return html.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim() === '';
}

/** Up to two initials of a person's name, for an avatar without a photo. */
export const initialsOf = (name) =>
    (name || '')
        .split(' ')
        .filter(Boolean)
        .map((part) => part[0].toUpperCase())
        .join('')
        .slice(0, 2);
