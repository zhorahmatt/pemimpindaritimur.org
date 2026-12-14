/**
 * Rising embers — sparks from the torch in the foundation's emblem.
 *
 * A small 2D canvas effect (no WebGL): a fixed pool of particles drifts upward
 * and fades. It only runs while its canvas is on screen and the tab is visible,
 * caps the device pixel ratio, and allocates nothing per frame.
 *
 * Returns a destroy function.
 */
const COLORS = ['255, 210, 31', '255, 138, 26', '255, 72, 30'];

export function createEmbers(canvas, { density = 1, origin = 'bottom' } = {}) {
    const ctx = canvas.getContext('2d');
    if (!ctx) return () => {};

    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    let width = 0;
    let height = 0;
    let particles = [];
    let frame = 0;
    let last = 0;
    let inView = false;

    const spawn = (p, fresh) => {
        // Sparks start along the lower edge, biased towards the right (the east).
        const bias = origin === 'east' ? 0.35 + Math.random() * 0.75 : Math.random();
        p.x = bias * width;
        p.y = fresh ? Math.random() * height : height + Math.random() * 40;
        p.size = 0.8 + Math.random() * 2.2;
        p.speed = 14 + Math.random() * 38;
        p.drift = (Math.random() - 0.5) * 16;
        p.phase = Math.random() * Math.PI * 2;
        p.life = fresh ? Math.random() : 0;
        p.ttl = 4 + Math.random() * 6;
        p.color = COLORS[(Math.random() * COLORS.length) | 0];
        return p;
    };

    const resize = () => {
        const rect = canvas.getBoundingClientRect();
        width = rect.width;
        height = rect.height;
        canvas.width = Math.max(1, Math.round(width * dpr));
        canvas.height = Math.max(1, Math.round(height * dpr));
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const count = Math.round(Math.min(70, Math.max(18, (width / 26) * density)));
        particles = Array.from({ length: count }, () => spawn({}, true));
    };

    const draw = (now) => {
        frame = requestAnimationFrame(draw);
        const dt = Math.min(0.05, (now - last) / 1000 || 0);
        last = now;

        ctx.clearRect(0, 0, width, height);
        ctx.globalCompositeOperation = 'lighter';

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            p.life += dt / p.ttl;
            if (p.life >= 1 || p.y < -10) spawn(p, false);

            p.y -= p.speed * dt;
            p.x += (p.drift + Math.sin(now / 900 + p.phase) * 10) * dt;

            // Fade in quickly, burn out slowly.
            const alpha = Math.min(1, p.life * 8) * (1 - p.life) * 0.9;
            ctx.fillStyle = `rgba(${p.color}, ${alpha})`;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, 6.2832);
            ctx.fill();
            ctx.fillStyle = `rgba(${p.color}, ${alpha * 0.18})`;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size * 3.2, 0, 6.2832);
            ctx.fill();
        }
    };

    const start = () => {
        if (frame || !inView || document.hidden) return;
        last = performance.now();
        frame = requestAnimationFrame(draw);
    };

    const stop = () => {
        cancelAnimationFrame(frame);
        frame = 0;
    };

    const onVisibility = () => (document.hidden ? stop() : start());

    const io = new IntersectionObserver(([entry]) => {
        inView = entry.isIntersecting;
        if (inView) start();
        else stop();
    });
    const ro = new ResizeObserver(resize);

    resize();
    io.observe(canvas);
    ro.observe(canvas);
    document.addEventListener('visibilitychange', onVisibility);

    return () => {
        stop();
        io.disconnect();
        ro.disconnect();
        document.removeEventListener('visibilitychange', onVisibility);
        ctx.clearRect(0, 0, width, height);
    };
}
