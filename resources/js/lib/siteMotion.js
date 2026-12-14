import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { createEmbers } from './embers';

gsap.registerPlugin(ScrollTrigger, SplitText);

const INTRO_KEY = 'pdt-intro-seen';

/**
 * Motion for the public pages. One Lenis instance (the site's only smooth-scroll
 * engine) is driven by the GSAP ticker; everything else is GSAP + ScrollTrigger.
 * Every block looks for its own markup, so a page only gets the moments it contains.
 *
 * Brand moments:
 *  - intro: a red curtain with the emblem lifts to reveal the page (once per session)
 *  - hero: the tagline rises word by word, a red plate wipes in behind "TIMUR",
 *    a warm light rises from the east and embers drift up from the torch
 *  - page head (inner pages): the same eastern light rises behind the title
 *  - marquee: the foundation's hashtags, pushed along by scroll speed
 *  - manifesto: the "lilin harapan" glow grows while the words light up
 *  - media: photos are unveiled by a red curtain
 *  - footer: the outlined wordmark fills with red at the end of the page
 *
 * All of it sits inside a `prefers-reduced-motion: no-preference` media query, so
 * visitors who ask for reduced motion get the finished page with native scrolling.
 *
 * Returns a cleanup function (call it when the page unmounts).
 */
export function initSiteMotion(root) {
    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const q = gsap.utils.selector(root);
        const disposers = [];

        // --- Smooth scroll ---
        const lenis = new Lenis({
            autoRaf: false,
            anchors: true,
            // The photo lightbox is a full-screen overlay; the page must not scroll under it.
            prevent: (node) => Boolean(node.closest?.('.fslightbox-container')),
        });
        const onTick = (time) => lenis.raf(time * 1000);
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add(onTick);
        gsap.ticker.lagSmoothing(0);
        disposers.push(() => {
            gsap.ticker.remove(onTick);
            gsap.ticker.lagSmoothing(500, 33);
            lenis.destroy();
        });

        // Searching and paging swap a list without remounting the page: re-measure, and drop
        // any scroll Lenis was still easing towards so it does not pull the page back down.
        let disposed = false;
        const onNavigate = () =>
            requestAnimationFrame(() => {
                if (disposed) return;
                lenis.scrollTo(window.scrollY, { immediate: true, force: true });
                lenis.resize();
                ScrollTrigger.refresh();
            });
        document.addEventListener('inertia:navigate', onNavigate);
        disposers.push(() => {
            disposed = true;
            document.removeEventListener('inertia:navigate', onNavigate);
        });

        // --- Intro curtain + hero entrance ---
        const intro = q('.pdt-intro')[0];
        let seen = true;
        try {
            seen = sessionStorage.getItem(INTRO_KEY) === '1';
            sessionStorage.setItem(INTRO_KEY, '1');
        } catch {
            // Storage can be blocked; skip the curtain rather than replaying it on every visit.
        }

        const hero = gsap.timeline({ defaults: { ease: 'power4.out' } });

        if (intro && !seen) {
            const emblem = intro.querySelector('img');
            lenis.stop();
            // Shown right away (not on the timeline's first tick) so the hero never flashes first.
            gsap.set(intro, { display: 'grid' });
            hero.from(emblem, { scale: 0.7, autoAlpha: 0, duration: 0.55, ease: 'back.out(1.6)' })
                .to(emblem, { yPercent: -18, autoAlpha: 0, duration: 0.4, ease: 'power2.in' }, '+=0.35')
                .to(intro, { yPercent: -100, duration: 0.85, ease: 'power4.inOut' }, '-=0.1')
                .set(intro, { display: 'none' })
                .add(() => lenis.start(), '<');
            hero.addLabel('enter', '-=0.55');
        } else {
            hero.addLabel('enter', 0.1);
        }

        const heroEl = q('.pdt-hero')[0];
        const dawn = q('.pdt-hero__dawn')[0];
        if (heroEl) {
            hero.from(q('.pdt-hero__word > span'), { yPercent: 115, duration: 1.05, stagger: 0.09 }, 'enter')
                .fromTo(
                    q('.pdt-hero__word--plate'),
                    { '--plate': 0 },
                    { '--plate': 1, duration: 0.8, ease: 'power4.inOut' },
                    'enter+=0.1',
                )
                .from(q('[data-hero-fade]'), { y: 22, autoAlpha: 0, duration: 0.9, stagger: 0.1, ease: 'power3.out' }, 'enter+=0.45')
                .from(q('.pdt-hero__bg img'), { scale: 1.14, duration: 2.2, ease: 'power2.out' }, 'enter-=0.2')
                .from(dawn, { yPercent: 40, autoAlpha: 0, duration: 2.4, ease: 'power2.out' }, 'enter');
        }

        // --- Inner pages: the light rises behind the page title ---
        const pageHead = q('.pdt-pagehead')[0];
        if (pageHead) {
            const glow = pageHead.querySelector('.pdt-pagehead__dawn');
            if (glow) hero.from(glow, { yPercent: 45, autoAlpha: 0, duration: 2.2, ease: 'power2.out' }, 'enter');
            const enter = q('[data-enter]');
            if (enter.length) {
                hero.from(enter, { y: 22, autoAlpha: 0, duration: 0.9, stagger: 0.09, ease: 'power3.out' }, 'enter+=0.25');
            }
        }

        // Scroll parallax owns yPercent on the photo; the pointer drift owns x/y on the light.
        if (heroEl) {
            gsap.to(q('.pdt-hero__bg img'), {
                yPercent: 8,
                ease: 'none',
                scrollTrigger: { trigger: heroEl, start: 'top top', end: 'bottom top', scrub: true },
            });

            if (dawn && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                const xTo = gsap.quickTo(dawn, 'x', { duration: 1.4, ease: 'power3.out' });
                const yTo = gsap.quickTo(dawn, 'y', { duration: 1.4, ease: 'power3.out' });
                const onMove = (event) => {
                    const rect = heroEl.getBoundingClientRect();
                    xTo(((event.clientX - rect.left) / rect.width - 0.5) * 90);
                    yTo(((event.clientY - rect.top) / rect.height - 0.5) * 60);
                };
                const reset = () => {
                    xTo(0);
                    yTo(0);
                };
                heroEl.addEventListener('pointermove', onMove);
                heroEl.addEventListener('pointerleave', reset);
                window.addEventListener('blur', reset);
                document.addEventListener('visibilitychange', reset);
                disposers.push(() => {
                    heroEl.removeEventListener('pointermove', onMove);
                    heroEl.removeEventListener('pointerleave', reset);
                    window.removeEventListener('blur', reset);
                    document.removeEventListener('visibilitychange', reset);
                });
            }
        }

        // --- Embers ---
        q('canvas[data-embers]').forEach((canvas) => {
            disposers.push(
                createEmbers(canvas, {
                    origin: canvas.dataset.embers || 'bottom',
                    density: Number(canvas.dataset.embersDensity) || 1,
                }),
            );
        });

        // --- Scroll progress in the header ---
        const progress = q('.pdt-progress')[0];
        if (progress) {
            gsap.to(progress, {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: { start: 0, end: 'max', scrub: 0.3 },
            });
        }

        // --- Hashtag marquee: constant drift, pushed by scroll velocity ---
        q('.pdt-marquee__track').forEach((track) => {
            const group = track.firstElementChild;
            if (!group) return;
            let x = 0;
            let boost = 0;
            const setX = gsap.quickSetter(track, 'x', 'px');
            const st = ScrollTrigger.create({
                trigger: track,
                start: 'top bottom',
                end: 'bottom top',
                onUpdate: (self) => {
                    boost = gsap.utils.clamp(-14, 14, self.getVelocity() / 140);
                },
            });
            const move = (time, deltaTime) => {
                if (!st.isActive) return;
                const span = group.offsetWidth;
                if (!span) return;
                boost *= 0.94;
                x -= (0.07 + Math.abs(boost) * 0.05) * deltaTime * (boost < -0.4 ? -1 : 1);
                x = gsap.utils.wrap(-span, 0, x);
                setX(x);
            };
            gsap.ticker.add(move);
            disposers.push(() => {
                gsap.ticker.remove(move);
                gsap.set(track, { clearProps: 'transform' });
            });
        });

        // --- Headings: word-by-word reveal ---
        q('[data-reveal-words]').forEach((el) => {
            SplitText.create(el, {
                type: 'lines,words',
                mask: 'lines',
                autoSplit: true,
                onSplit: (self) =>
                    gsap.from(self.words, {
                        yPercent: 112,
                        duration: 0.95,
                        ease: 'power4.out',
                        stagger: 0.04,
                        scrollTrigger: { trigger: el, start: 'top 86%', once: true },
                    }),
            });
        });

        // --- Manifesto: words light up while the glow grows ---
        q('[data-scrub-words]').forEach((el) => {
            const split = SplitText.create(el, { type: 'words' });
            gsap.fromTo(
                split.words,
                { opacity: 0.18 },
                {
                    opacity: 1,
                    ease: 'none',
                    stagger: 0.08,
                    scrollTrigger: { trigger: el, start: 'top 78%', end: 'bottom 46%', scrub: true },
                },
            );
        });

        q('.pdt-manifesto').forEach((section) => {
            const glow = section.querySelector('.pdt-manifesto__glow');
            if (!glow) return;
            gsap.fromTo(
                glow,
                { scale: 0.45, opacity: 0.15 },
                {
                    scale: 1.2,
                    opacity: 1,
                    ease: 'none',
                    scrollTrigger: { trigger: section, start: 'top 70%', end: 'bottom 70%', scrub: true },
                },
            );
        });

        // --- Photos: unveiled by a red curtain ---
        q('.pdt-media').forEach((media) => {
            const img = media.querySelector('img');
            const tl = gsap.timeline({ scrollTrigger: { trigger: media, start: 'top 88%', once: true } });
            tl.fromTo(media, { '--curtain': 1 }, { '--curtain': 0, duration: 1.0, ease: 'power4.inOut' });
            if (img) tl.from(img, { scale: 1.25, duration: 1.4, ease: 'power3.out', clearProps: 'transform' }, 0.1);
        });

        // --- Generic reveals ---
        q('[data-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 28,
                autoAlpha: 0,
                duration: 0.9,
                ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            });
        });

        q('[data-reveal-group]').forEach((group) => {
            gsap.from(group.children, {
                y: 36,
                autoAlpha: 0,
                duration: 0.9,
                ease: 'power3.out',
                stagger: 0.1,
                scrollTrigger: { trigger: group, start: 'top 86%', once: true },
            });
        });

        // --- Donation panel glow drifts with scroll ---
        q('.pdt-give').forEach((panel) => {
            const glow = panel.querySelector('.pdt-give__glow');
            if (!glow) return;
            gsap.fromTo(
                glow,
                { xPercent: -20, yPercent: 20 },
                {
                    xPercent: 45,
                    yPercent: -25,
                    ease: 'none',
                    scrollTrigger: { trigger: panel, start: 'top bottom', end: 'bottom top', scrub: true },
                },
            );
        });

        // --- Stat counters ---
        q('[data-count]').forEach((el) => {
            const target = Number(el.dataset.count);
            if (!Number.isFinite(target)) return;
            const format = new Intl.NumberFormat('id-ID');
            const state = { value: 0 };
            // Start from zero until the counter plays; restore the real value on cleanup.
            el.textContent = '0';
            disposers.push(() => {
                el.textContent = format.format(target);
            });
            hero.to(
                state,
                {
                    value: target,
                    duration: 1.8,
                    ease: 'power2.out',
                    snap: { value: 1 },
                    onUpdate: () => {
                        el.textContent = format.format(state.value);
                    },
                },
                'enter+=0.7',
            );
        });

        // --- Footer wordmark fills with red ---
        q('.pdt-wordmark').forEach((mark) => {
            gsap.fromTo(
                mark,
                { '--fill': '0%' },
                {
                    '--fill': '100%',
                    ease: 'none',
                    scrollTrigger: { trigger: mark, start: 'top 96%', end: 'bottom bottom', scrub: 0.4 },
                },
            );
        });

        // Late fonts and images move section offsets; re-measure once they land.
        const refresh = () => ScrollTrigger.refresh();
        document.fonts?.ready.then(refresh);
        window.addEventListener('load', refresh);
        // Photos without a fixed frame (the gallery wall) change the page height as they load.
        let imageTimer;
        const onImageLoad = (event) => {
            if (event.target.tagName !== 'IMG') return;
            clearTimeout(imageTimer);
            imageTimer = setTimeout(refresh, 250);
        };
        root.addEventListener('load', onImageLoad, true);
        disposers.push(() => {
            window.removeEventListener('load', refresh);
            root.removeEventListener('load', onImageLoad, true);
            clearTimeout(imageTimer);
        });

        return () => disposers.forEach((dispose) => dispose());
    });

    return () => mm.revert();
}
