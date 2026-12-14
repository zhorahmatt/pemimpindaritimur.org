// Small GSAP helpers for the admin pages. Every helper is a no-op (or jumps to the end
// state) when the visitor asked for reduced motion, so nothing is ever left half-shown.
import gsap from 'gsap';

export const prefersReducedMotion = () =>
    typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// GSAP runs on requestAnimationFrame, which a browser pauses in a background tab. This makes
// sure the end state (and the onComplete callback) is reached anyway, so content is never left
// invisible and a closed dialog or deleted row never lingers. Returns a function that cancels it.
function finishBy(animation, ms) {
    const timer = window.setTimeout(() => {
        if (animation.progress() < 1) animation.progress(1);
    }, ms);
    return () => window.clearTimeout(timer);
}

/**
 * Entrance of a page: blocks marked [data-reveal] rise in, then rows marked [data-reveal-row].
 * Returns a function that finishes the animation at once (call it on unmount).
 */
export function revealPage(root) {
    if (!root || prefersReducedMotion()) return () => {};

    const blocks = root.querySelectorAll('[data-reveal]');
    const rows = Array.from(root.querySelectorAll('[data-reveal-row]')).slice(0, 12);
    const timeline = gsap.timeline({ defaults: { ease: 'power3.out', clearProps: 'transform,opacity,visibility' } });

    if (blocks.length) timeline.from(blocks, { y: 14, autoAlpha: 0, duration: 0.5, stagger: 0.07 });
    if (rows.length) timeline.from(rows, { y: 8, autoAlpha: 0, duration: 0.35, stagger: 0.03 }, 0.12);

    const cancelFailsafe = finishBy(timeline, 1600);
    return () => {
        cancelFailsafe();
        timeline.progress(1).kill();
    };
}

/** A short sideways shake, for a field that failed validation. */
export function shake(el) {
    if (!el || prefersReducedMotion()) return;
    gsap.fromTo(el, { x: 0 }, { keyframes: { x: [-7, 6, -4, 3, 0] }, duration: 0.38, ease: 'power1.inOut', clearProps: 'x' });
}

/** Collapse a list row that was removed, then call done(). */
export function collapseOut(el, done) {
    if (prefersReducedMotion()) return done();
    gsap.set(el, { overflow: 'hidden' });
    const timeline = gsap.timeline({ onComplete: done })
        .to(el, { autoAlpha: 0, x: 24, duration: 0.22, ease: 'power2.in' })
        .to(el, { height: 0, paddingTop: 0, paddingBottom: 0, borderTopWidth: 0, duration: 0.26, ease: 'power2.inOut' });
    finishBy(timeline, 800);
}

/** A tile that was added to or removed from a grid. */
export function popIn(el, done) {
    if (prefersReducedMotion()) return done();
    finishBy(gsap.from(el, { scale: 0.92, autoAlpha: 0, duration: 0.4, ease: 'back.out(1.6)', clearProps: 'transform,opacity,visibility', onComplete: done }), 700);
}

export function popOut(el, done) {
    if (prefersReducedMotion()) return done();
    finishBy(gsap.to(el, { scale: 0.9, autoAlpha: 0, duration: 0.24, ease: 'power2.in', onComplete: done }), 550);
}

/**
 * Dialog: the scrim fades while the panel rises a little. Opacity only, never visibility:
 * the dialog takes keyboard focus the moment it opens, and a hidden element cannot be focused.
 */
export function dialogIn(root, done) {
    if (prefersReducedMotion()) return done();
    const timeline = gsap.timeline({ onComplete: done })
        .from(root.querySelector('.adm-dialog__scrim'), { opacity: 0, duration: 0.2, ease: 'power1.out', clearProps: 'opacity' })
        .from(root.querySelector('.adm-dialog__panel'), { y: 18, scale: 0.97, opacity: 0, duration: 0.32, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.02);
    finishBy(timeline, 650);
}

export function dialogOut(root, done) {
    if (prefersReducedMotion()) return done();
    const timeline = gsap.timeline({ onComplete: done })
        .to(root.querySelector('.adm-dialog__panel'), { y: 10, scale: 0.98, autoAlpha: 0, duration: 0.18, ease: 'power2.in' })
        .to(root.querySelector('.adm-dialog__scrim'), { autoAlpha: 0, duration: 0.18, ease: 'power1.in' }, 0.04);
    finishBy(timeline, 520);
}

/** Toasts slide up from the corner and leave to the side. */
export function toastIn(el, done) {
    if (prefersReducedMotion()) return done();
    finishBy(gsap.from(el, { y: 20, autoAlpha: 0, scale: 0.96, duration: 0.4, ease: 'back.out(1.4)', clearProps: 'transform,opacity,visibility', onComplete: done }), 700);
}

export function toastOut(el, done) {
    if (prefersReducedMotion()) return done();
    finishBy(gsap.to(el, { x: 24, autoAlpha: 0, duration: 0.22, ease: 'power2.in', onComplete: done }), 520);
}
