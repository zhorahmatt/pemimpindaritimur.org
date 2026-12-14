// The three "article-like" content types share one list page and one form
// (Components/Admin/ContentIndex.vue and ContentForm.vue). This file holds what differs.
//
// facet: the extra classification column of the type (activities and programs have a
// phase, blog posts have a category).

const PHASES = ['Akan Datang', 'Dibuka', 'Ditutup', 'Terlaksana'];

export const resources = {
    activities: {
        path: '/admin/activities',
        publicPath: '/activities',
        title: 'Kegiatan Internal',
        noun: 'kegiatan',
        facet: 'phase',
        facetLabel: 'Tahapan',
        facetOptions: PHASES,
    },
    programs: {
        path: '/admin/programs',
        publicPath: '/programs',
        title: 'Program Amal',
        noun: 'program',
        facet: 'phase',
        facetLabel: 'Tahapan',
        facetOptions: PHASES,
    },
    blogs: {
        path: '/admin/blogs',
        publicPath: '/blogs',
        title: 'Blog',
        noun: 'blog',
        facet: 'category',
        facetLabel: 'Kategori',
        facetOptions: ['Berita', 'Edukasi', 'Informasi', 'Inspiratif'],
    },
};

export const STATUS_OPTIONS = [
    { value: 'published', label: 'Terbit' },
    { value: 'archived', label: 'Arsip' },
];

export const statusLabel = (status) => STATUS_OPTIONS.find((option) => option.value === status)?.label ?? status;

/** "Kegiatan" from "kegiatan". */
export const capitalize = (word) => word.charAt(0).toUpperCase() + word.slice(1);
