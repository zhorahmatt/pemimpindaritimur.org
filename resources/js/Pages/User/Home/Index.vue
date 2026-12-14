<template>
    <Head>
        <title>{{ profile.name }} — GLP INDTIM</title>
        <meta name="description" head-key="description"
            content="Yayasan Pemimpin dari Timur: wadah kolaborasi dan kontribusi nyata para lulusan program kepemimpinan untuk membangun Indonesia dari wilayah timur." />
    </Head>

    <SiteLayout :profile="profile" :sections="sections" intro>
        <!-- Hero -->
        <section id="beranda" class="pdt-hero">
            <!-- Photo: the foundation's own documentation (public/assets/media/illustrations). -->
            <div class="pdt-hero__bg">
                <img src="/assets/media/illustrations/landing-hero-1800.jpg"
                    srcset="/assets/media/illustrations/landing-hero-960.jpg 960w, /assets/media/illustrations/landing-hero-1800.jpg 1800w"
                    sizes="100vw" width="1800" height="1112"
                    alt="Anggota GLP Indonesia Timur berdiri melingkar sambil saling merangkul pada sebuah pertemuan malam hari"
                    fetchpriority="high" decoding="async" />
            </div>
            <div class="pdt-hero__shade"></div>
            <div class="pdt-hero__dawn"></div>
            <canvas class="pdt-embers" data-embers="east" aria-hidden="true"></canvas>

            <div class="pdt-wrap pdt-hero__inner">
                <p class="pdt-eyebrow pdt-eyebrow--light" data-hero-fade>
                    <Icon :icon="iconStar" aria-hidden="true" />
                    {{ profile.name }} · Sejak {{ profile.year }}
                </p>

                <h1 class="pdt-hero__title" aria-label="Dari Timur untuk Indonesia">
                    <span class="pdt-hero__line" aria-hidden="true">
                        <span class="pdt-hero__word pdt-hero__word--light"><span>Dari</span></span>
                        <span class="pdt-hero__word pdt-hero__word--plate"><span>Timur</span></span>
                    </span>
                    <span class="pdt-hero__line" aria-hidden="true">
                        <span class="pdt-hero__word pdt-hero__word--light"><span>untuk</span></span>
                        <span class="pdt-hero__word"><span>Indonesia</span></span>
                    </span>
                </h1>

                <div class="pdt-hero__row">
                    <p class="pdt-lede" data-hero-fade>
                        Wadah kolaborasi dan kontribusi nyata para lulusan program kepemimpinan untuk
                        membangun Indonesia dari wilayah timur.
                    </p>
                    <div class="pdt-actions" data-hero-fade>
                        <a href="#tentang" class="pdt-btn pdt-btn--primary pdt-btn--ondark">
                            Kenali Yayasan
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </a>
                        <Link href="/programs" class="pdt-link">
                            Lihat program amal
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </Link>
                    </div>
                </div>

                <dl class="pdt-stats" data-hero-fade>
                    <div class="pdt-stat">
                        <dt>Berdiri sejak</dt>
                        <dd>{{ profile.year }}</dd>
                    </div>
                    <div class="pdt-stat">
                        <dt>Anggota</dt>
                        <dd :data-count="profile.members">{{ formatNumber(profile.members) }}</dd>
                    </div>
                    <div class="pdt-stat">
                        <dt>Kegiatan internal</dt>
                        <dd :data-count="total_activities">{{ formatNumber(total_activities) }}</dd>
                    </div>
                    <div class="pdt-stat">
                        <dt>Program amal</dt>
                        <dd :data-count="total_programs">{{ formatNumber(total_programs) }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Hashtag marquee (decorative: the same hashtags are readable in the footer) -->
        <div class="pdt-marquee" aria-hidden="true">
            <div class="pdt-marquee__track">
                <div v-for="copy in 4" :key="copy" class="pdt-marquee__group">
                    <template v-for="tag in hashtags" :key="tag">
                        <span>{{ tag }}</span>
                        <Icon :icon="iconStar" />
                    </template>
                </div>
            </div>
        </div>

        <!-- About -->
        <section id="tentang" class="pdt-section">
            <div class="pdt-wrap">
                <div class="pdt-about">
                    <div>
                        <p class="pdt-eyebrow">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Tentang Kami
                        </p>
                        <h2 class="pdt-big" data-reveal-words>
                            <span class="pdt-thin">Wadah</span> kolaborasi <span class="pdt-thin">dan</span> <b>kontribusi nyata</b> <span class="pdt-thin">para pemimpin dari
                                timur.</span>
                        </h2>
                    </div>
                    <div class="pdt-about__body" data-reveal>
                        <p>
                            {{ profile.name }} didirikan oleh para lulusan program kepemimpinan yang memiliki
                            visi besar untuk membangun Indonesia dari wilayah timur.
                        </p>
                        <p>
                            Yayasan ini lahir dari keyakinan bahwa perubahan positif dimulai dari pemimpin yang
                            hadir, peduli, dan bertindak. Potensi Indonesia Timur sangat besar dan perlu terus
                            didorong melalui pendekatan yang berkelanjutan dan berdampak, lewat tiga pilar utama.
                        </p>
                    </div>
                </div>

                <ul class="pdt-pillars" data-reveal-group>
                    <li v-for="(pillar, index) in pillars" :key="pillar.title" class="pdt-pillar">
                        <div class="pdt-pillar__top">
                            <span class="pdt-pillar__num">{{ pad(index + 1) }}</span>
                            <span class="pdt-pillar__icon">
                                <Icon :icon="pillar.icon" aria-hidden="true" />
                            </span>
                        </div>
                        <h3>{{ pillar.title }}</h3>
                        <p>{{ pillar.text }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Manifesto -->
        <section class="pdt-manifesto" aria-labelledby="pdt-manifesto-title">
            <div class="pdt-manifesto__glow"></div>
            <canvas class="pdt-embers" data-embers="bottom" aria-hidden="true"></canvas>
            <div class="pdt-wrap">
                <p id="pdt-manifesto-title" class="pdt-eyebrow pdt-eyebrow--light">
                    <Icon :icon="iconStar" aria-hidden="true" />
                    Lebih dari organisasi
                </p>
                <p class="pdt-manifesto__text" data-scrub-words>
                    {{ profile.name }} hadir bukan hanya sebagai organisasi, tetapi sebagai gerakan untuk
                    menyalakan <mark>lilin harapan</mark> dan mewujudkan masa depan yang lebih baik dari timur
                    Indonesia—untuk seluruh Indonesia.
                </p>
                <ul class="pdt-commit" data-reveal-group>
                    <li v-for="commitment in commitments" :key="commitment">
                        <Icon :icon="iconStar" aria-hidden="true" />
                        {{ commitment }}
                    </li>
                </ul>
            </div>
        </section>

        <!-- Activities -->
        <section v-if="activities.length" id="kegiatan" class="pdt-section">
            <div class="pdt-wrap">
                <header class="pdt-section__head">
                    <div>
                        <p class="pdt-eyebrow">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Kegiatan Internal
                        </p>
                        <h2 class="pdt-h2" data-reveal-words><span class="pdt-thin">Bersama</span> menyatukan <b>langkah.</b></h2>
                    </div>
                    <div class="pdt-section__side" data-reveal>
                        <p>
                            Tempat jiwa-jiwa bertumbuh, berbagi ilmu dan semangat dalam harmoni kebersamaan.
                        </p>
                        <Link href="/activities" class="pdt-link">
                            Lihat semua kegiatan
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </Link>
                    </div>
                </header>

                <Link :href="`/activities/${featuredActivity.slug}`" class="pdt-feature">
                    <div class="pdt-media">
                        <img :src="`/storage/${featuredActivity.image}`" alt="" loading="lazy" decoding="async"
                            @error="onImageError" />
                        <span class="pdt-media__tag" aria-hidden="true">
                            Lihat
                            <Icon :icon="iconArrow" />
                        </span>
                    </div>
                    <div class="pdt-feature__body" data-reveal>
                        <span class="pdt-badge" :class="phaseClass(featuredActivity.phase)">
                            {{ featuredActivity.phase }}
                        </span>
                        <h3>{{ featuredActivity.title }}</h3>
                        <p class="pdt-clamp-4">{{ excerpt(featuredActivity.content) }}</p>
                        <span class="pdt-link">
                            Baca selengkapnya
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </span>
                    </div>
                </Link>

                <ul v-if="moreActivities.length" class="pdt-grid" data-reveal-group>
                    <li v-for="activity in moreActivities" :key="activity.id">
                        <Link :href="`/activities/${activity.slug}`" class="pdt-card">
                            <div class="pdt-media">
                                <img :src="`/storage/${activity.image}`" alt="" loading="lazy" decoding="async"
                                    @error="onImageError" />
                                <span class="pdt-media__tag" aria-hidden="true">
                                    Lihat
                                    <Icon :icon="iconArrow" />
                                </span>
                            </div>
                            <div class="pdt-card__body">
                                <span class="pdt-badge" :class="phaseClass(activity.phase)">
                                    {{ activity.phase }}
                                </span>
                                <h3 class="pdt-clamp-2">{{ activity.title }}</h3>
                                <p class="pdt-clamp-2">{{ excerpt(activity.content) }}</p>
                            </div>
                        </Link>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Partners (only rendered when the foundation has registered partners) -->
        <section v-if="partners.length" class="pdt-section pdt-section--flush-top" aria-label="Mitra">
            <div class="pdt-wrap">
                <div class="pdt-partners" data-reveal>
                    <p>Dipercaya oleh mereka yang menyebar cahaya harapan.</p>
                    <ul>
                        <li v-for="partner in partners" :key="partner.id">
                            <a :href="partner.link" target="_blank" rel="noopener">
                                <img :src="`/storage/${partner.logo}`" :alt="partner.name" loading="lazy"
                                    height="46" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Programs -->
        <section v-if="programs.length" id="program" class="pdt-section pdt-section--soft">
            <div class="pdt-wrap">
                <header class="pdt-section__head">
                    <div>
                        <p class="pdt-eyebrow">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Program Amal
                        </p>
                        <h2 class="pdt-h2" data-reveal-words><span class="pdt-thin">Bersama</span> menebar <b>manfaat.</b></h2>
                    </div>
                    <div class="pdt-section__side" data-reveal>
                        <p>Program dan kegiatan yang tumbuh dari hati, demi aksi nyata penuh arti.</p>
                        <div class="pdt-rail-controls">
                            <button type="button" class="pdt-rail-btn" :disabled="!rail.canPrev"
                                aria-controls="pdt-program-rail" @click="scrollRail(-1)">
                                <Icon :icon="iconArrowLeft" aria-hidden="true" />
                                <span class="pdt-sr">Program sebelumnya</span>
                            </button>
                            <button type="button" class="pdt-rail-btn" :disabled="!rail.canNext"
                                aria-controls="pdt-program-rail" @click="scrollRail(1)">
                                <Icon :icon="iconArrow" aria-hidden="true" />
                                <span class="pdt-sr">Program berikutnya</span>
                            </button>
                        </div>
                    </div>
                </header>
            </div>

            <ul id="pdt-program-rail" ref="railEl" class="pdt-rail" tabindex="0" aria-label="Daftar program amal"
                data-reveal-group @scroll.passive="updateRail">
                <li v-for="(program, index) in programs" :key="program.id">
                    <Link :href="`/programs/${program.slug}`" class="pdt-card">
                        <div class="pdt-media">
                            <img :src="`/storage/${program.image}`" alt="" loading="lazy" decoding="async"
                                @error="onImageError" />
                            <span class="pdt-media__tag" aria-hidden="true">
                                Lihat
                                <Icon :icon="iconArrow" />
                            </span>
                        </div>
                        <div class="pdt-card__body">
                            <span class="pdt-card__meta">
                                <span class="pdt-badge" :class="phaseClass(program.phase)">
                                    {{ program.phase }}
                                </span>
                                <span class="pdt-card__index" aria-hidden="true">
                                    {{ pad(index + 1) }} / {{ pad(programs.length) }}
                                </span>
                            </span>
                            <h3 class="pdt-clamp-2">{{ program.title }}</h3>
                            <p class="pdt-clamp-3">{{ excerpt(program.content) }}</p>
                        </div>
                    </Link>
                </li>
            </ul>

            <div class="pdt-wrap" style="margin-top: clamp(32px, 4vw, 52px)">
                <Link href="/programs" class="pdt-link" data-reveal>
                    Lihat semua program amal
                    <Icon :icon="iconArrow" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <!-- Quote -->
        <section class="pdt-section">
            <div class="pdt-wrap pdt-quote">
                <p class="pdt-eyebrow">
                    <Icon :icon="iconStar" aria-hidden="true" />
                    #PemimpinDariTimur
                </p>
                <blockquote data-reveal-words>
                    <b>Pemimpin sejati</b> adalah <b class="is-red">cahaya</b> yang tak hanya menuntun, tapi juga
                    <b>tangan yang merangkul</b>, mengangkat jiwa-jiwa bersama dalam <b class="is-red">satu
                        langkah.</b>
                </blockquote>
            </div>
        </section>

        <!-- Stories -->
        <section v-if="blogs.length" id="cerita" class="pdt-section pdt-section--flush-top">
            <div class="pdt-wrap">
                <header class="pdt-section__head">
                    <div>
                        <p class="pdt-eyebrow">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Cerita dari Timur
                        </p>
                        <h2 class="pdt-h2" data-reveal-words><span class="pdt-thin">Catatan</span> <b>kebaikan.</b></h2>
                    </div>
                    <div class="pdt-section__side" data-reveal>
                        <p>Kisah, refleksi, dan inspirasi dari perjalanan kami menebar kebaikan.</p>
                        <Link href="/blogs" class="pdt-link">
                            Lihat semua cerita
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </Link>
                    </div>
                </header>

                <ul class="pdt-stories" data-reveal-group>
                    <li v-for="blog in blogs" :key="blog.id">
                        <Link :href="`/blogs/${blog.slug}`" class="pdt-story">
                            <span class="pdt-story__meta">
                                <strong>{{ blog.category }}</strong>
                                <time :datetime="blog.created_at">{{ formatDate(blog.created_at) }}</time>
                            </span>
                            <div>
                                <h3>{{ blog.title }}</h3>
                                <p class="pdt-clamp-2">{{ excerpt(blog.content) }}</p>
                            </div>
                            <div class="pdt-media">
                                <img :src="`/storage/${blog.image}`" alt="" loading="lazy" decoding="async"
                                    @error="onImageError" />
                            </div>
                        </Link>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Testimonials (only rendered when testimonials exist; photos come from the admin panel) -->
        <section v-if="testimonials.length" id="testimoni" class="pdt-section pdt-section--soft">
            <div class="pdt-wrap">
                <header class="pdt-section__head">
                    <div>
                        <p class="pdt-eyebrow">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Testimoni
                        </p>
                        <h2 class="pdt-h2" data-reveal-words><span class="pdt-thin">Jejak kebaikan,</span> suara <b>dari hati.</b></h2>
                    </div>
                    <div class="pdt-section__side" data-reveal>
                        <p>Dari tangan yang memberi hingga yang menerima.</p>
                    </div>
                </header>

                <ul class="pdt-voices">
                    <li v-for="testimonial in testimonials" :key="testimonial.id" class="pdt-voice">
                        <blockquote>{{ testimonial.testimonial }}</blockquote>
                        <footer>
                            <img :src="`/storage/${testimonial.photo}`" :alt="`Foto ${testimonial.name}`"
                                width="48" height="48" loading="lazy" />
                            <div>
                                <cite>{{ testimonial.name }}</cite>
                                <small>{{ testimonial.title }}</small>
                            </div>
                        </footer>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Gallery: latest photos from the admin panel; the full archive lives on /galleries -->
        <section v-if="galleries.length" id="galeri" class="pdt-section pdt-section--night">
            <div class="pdt-wrap">
                <header class="pdt-section__head">
                    <div>
                        <p class="pdt-eyebrow pdt-eyebrow--light">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Galeri
                        </p>
                        <h2 class="pdt-h2" data-reveal-words>
                            <span class="pdt-thin">Jejak</span> langkah <b>bersama.</b>
                        </h2>
                    </div>
                    <div class="pdt-section__side" data-reveal>
                        <p>Potret kebersamaan dari setiap kegiatan dan program yang kami jalankan.</p>
                        <Link href="/galleries" class="pdt-link">
                            Lihat semua galeri
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </Link>
                    </div>
                </header>

                <ul class="pdt-gallery" :class="{ 'pdt-gallery--mosaic': galleries.length >= 5 }">
                    <li v-for="photo in galleries" :key="photo.id">
                        <figure class="pdt-media">
                            <img :src="`/storage/${photo.image}`" :alt="photo.description || 'Foto galeri'"
                                loading="lazy" decoding="async" @error="onImageError" />
                            <figcaption v-if="photo.description" class="pdt-media__tag" aria-hidden="true">
                                <span class="pdt-clamp-2">{{ photo.description }}</span>
                            </figcaption>
                        </figure>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Donate -->
        <section id="donasi" class="pdt-section"
            :class="{ 'pdt-section--flush-top': blogs.length && !testimonials.length && !galleries.length }">
            <div class="pdt-wrap">
                <div class="pdt-give" data-reveal>
                    <div class="pdt-give__glow"></div>
                    <div>
                        <p class="pdt-eyebrow pdt-eyebrow--light">
                            <Icon :icon="iconStar" aria-hidden="true" />
                            Dukung gerakan ini
                        </p>
                        <h2 class="pdt-h2"><span class="pdt-thin">Jadi bagian</span> dari <b>kebaikan.</b></h2>
                        <p class="pdt-give__text">
                            Setiap dukungan yang Anda berikan menjadi bagian dari perjalanan bersama membangun
                            Indonesia dari timur.
                        </p>
                        <Link href="/programs" class="pdt-btn pdt-btn--light">
                            Lihat program amal
                            <Icon :icon="iconArrow" aria-hidden="true" />
                        </Link>
                    </div>

                    <div v-if="profile.bank_number" class="pdt-account">
                        <p class="pdt-account__label">
                            Rekening donasi
                            <Icon :icon="iconWallet" aria-hidden="true" />
                        </p>
                        <p class="pdt-account__bank">
                            <strong>{{ profile.bank_name }}</strong>
                            <template v-if="bankFullName"> · {{ bankFullName }}</template>
                        </p>
                        <p class="pdt-account__number">{{ profile.bank_number }}</p>
                        <p class="pdt-account__owner">a.n. {{ profile.bank_account }}</p>
                        <button type="button" class="pdt-btn pdt-btn--dark pdt-copy" @click="copyAccount">
                            <Icon :icon="copyState === 'copied' ? iconCheck : iconCopy" aria-hidden="true" />
                            {{ copyState === 'copied' ? 'Tersalin' : 'Salin nomor rekening' }}
                        </button>
                        <p class="pdt-account__status" role="status" aria-live="polite">{{ copyMessage }}</p>
                    </div>
                </div>
            </div>
        </section>
    </SiteLayout>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
// Interface icons: Solar (CC BY 4.0) via Iconify, bundled per icon — no runtime API calls.
import { Icon } from '@iconify/vue';
import iconArrow from '@iconify-icons/solar/arrow-right-linear';
import iconArrowLeft from '@iconify-icons/solar/arrow-left-linear';
import iconCopy from '@iconify-icons/solar/copy-linear';
import iconCheck from '@iconify-icons/solar/check-circle-linear';
import iconWallet from '@iconify-icons/solar/wallet-money-linear';
import iconStar from '@iconify-icons/solar/star-bold';
import iconSocial from '@iconify-icons/solar/hand-heart-linear';
import iconFaith from '@iconify-icons/solar/moon-stars-linear';
import iconCommunity from '@iconify-icons/solar/users-group-two-rounded-linear';
import SiteLayout from '../../../Layouts/Site.vue';
import { excerpt, formatDate, formatNumber, onImageError, pad, phaseClass } from '../../../lib/content';

const props = defineProps({
    profile: { type: Object, required: true },
    total_activities: { type: Number, default: 0 },
    activities: { type: Array, default: () => [] },
    total_programs: { type: Number, default: 0 },
    programs: { type: Array, default: () => [] },
    blogs: { type: Array, default: () => [] },
    galleries: { type: Array, default: () => [] },
    partners: { type: Array, default: () => [] },
    testimonials: { type: Array, default: () => [] },
});

const pillars = [
    {
        title: 'Kegiatan Sosial',
        text: 'Aksi berbagi dan kepedulian yang menjangkau masyarakat secara langsung.',
        icon: iconSocial,
    },
    {
        title: 'Keagamaan',
        text: 'Dukungan bagi kegiatan ibadah dan pembangunan sarana keagamaan.',
        icon: iconFaith,
    },
    {
        title: 'Pemberdayaan Masyarakat',
        text: 'Penguatan kapasitas lokal agar masyarakat tumbuh mandiri dan berdaya.',
        icon: iconCommunity,
    },
];

const commitments = [
    'Menciptakan ruang-ruang perubahan',
    'Memperkuat kapasitas lokal',
    'Menumbuhkan semangat kepemimpinan yang melayani',
];

// The foundation's own hashtags; the first one comes from the profile tagline.
const hashtags = computed(() => [
    ...new Set([props.profile.tagline || '#DariTimurUntukIndonesia', '#PemimpinDariTimur', '#DariTimurBeriDampak']),
]);

// Sections that actually render; the header turns these menu items into in-page links.
const sections = computed(() =>
    [
        'tentang',
        props.activities.length && 'kegiatan',
        props.programs.length && 'program',
        props.blogs.length && 'cerita',
        props.galleries.length && 'galeri',
        'donasi',
    ].filter(Boolean),
);

const featuredActivity = computed(() => props.activities[0]);
const moreActivities = computed(() => props.activities.slice(1, 4));

const bankNames = {
    BCA: 'Bank Central Asia',
    BRI: 'Bank Rakyat Indonesia',
    BNI: 'Bank Negara Indonesia',
    BTN: 'Bank Tabungan Negara',
    BSI: 'Bank Syariah Indonesia',
};
const bankFullName = computed(() => bankNames[props.profile.bank_name] || '');

// --- Programs rail ---
const railEl = ref(null);
const rail = reactive({ canPrev: false, canNext: false });

function updateRail() {
    const el = railEl.value;
    if (!el) return;
    rail.canPrev = el.scrollLeft > 4;
    rail.canNext = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
}

function scrollRail(direction) {
    const el = railEl.value;
    if (!el) return;
    const card = el.querySelector('li');
    const step = card ? card.getBoundingClientRect().width + parseFloat(getComputedStyle(el).columnGap || 0) : el.clientWidth;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.scrollBy({ left: direction * step, behavior: reduce ? 'auto' : 'smooth' });
}

// --- Copy bank account number ---
const copyState = ref('idle');
const copyMessage = ref('');
let copyTimer;

async function copyAccount() {
    const number = String(props.profile.bank_number || '');
    try {
        await navigator.clipboard.writeText(number);
        copyState.value = 'copied';
        copyMessage.value = 'Nomor rekening berhasil disalin. Terima kasih atas dukungan Anda.';
    } catch {
        copyState.value = 'error';
        copyMessage.value = 'Gagal menyalin otomatis. Silakan salin nomor rekening secara manual.';
    }
    clearTimeout(copyTimer);
    copyTimer = setTimeout(() => {
        copyState.value = 'idle';
        copyMessage.value = '';
    }, 4000);
}

// --- Lifecycle (motion is started by the layout) ---
onMounted(() => {
    updateRail();
    window.addEventListener('resize', updateRail);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateRail);
    clearTimeout(copyTimer);
});
</script>
