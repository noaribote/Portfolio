const flightDuration = 1.4;
const burstDuration = 1.65;

function firework(x, y, delay, colors) {
    const count = 84;
    const sparks = Array.from({ length: count }, (_, i) => {
        const angle = (i + Math.random()) * 2 * Math.PI / count;
        const speed = i % 3 === 0 ? 0.18 + Math.random() * 0.45 : 0.65 + Math.random() * 0.35;
        return {
            dx: Math.cos(angle) * speed,
            dy: Math.sin(angle) * speed,
            color: i % 4 === 0 ? '#ffae24' : colors[i % 2],
            life: 0.65 + Math.random() * 0.35,
            size: 1 + Math.random(),
        };
    });
    return { x, y, delay, colors, sparks };
}

export function createCanvasScene() {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    if (!ctx) throw new Error('Canvas 2D indisponible');

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const compact = window.innerWidth < 700;
    const fireworks = [
        firework(compact ? 0.23 : 0.16, 0.26, 0.3, ['#e42b5f', '#ff6935']),
        firework(compact ? 0.77 : 0.82, 0.28, 0.85, ['#1667e3', '#00b5c5']),
        firework(compact ? 0.5 : 0.39, 0.18, 1.4, ['#ee6812', '#ffb511']),
    ];
    if (!compact) fireworks.push(firework(0.61, 0.23, 1.95, ['#8347dc', '#ef4395']));
    const end = fireworks.at(-1).delay + flightDuration + burstDuration;

    let width, height, radius;
    function resize(w, h) {
        width = w;
        height = h;
        radius = Math.min(w * (compact ? 0.23 : 0.15), h * 0.2, 210);
        const ratio = Math.min(window.devicePixelRatio, 2);
        canvas.width = Math.round(w * ratio);
        canvas.height = Math.round(h * ratio);
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.lineCap = 'round';
    }

    function dot(x, y, size, color, opacity) {
        ctx.globalAlpha = opacity;
        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.arc(x, y, size, 0, 2 * Math.PI);
        ctx.fill();
    }

    function streak(x1, y1, x2, y2, size, color, opacity) {
        ctx.globalAlpha = opacity;
        ctx.strokeStyle = color;
        ctx.lineWidth = size;
        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.stroke();
    }

    function launch({ x, y, colors }, t) {
        const trail = 0.2;
        if (t > 1 + trail) return;
        const left = p => reducedMotion ? 0 : width * (0.5 - x) * 0.48 * (1 - p);
        const top = p => (height * (1 - y) + 16) * (1 - p) * (reducedMotion ? 1 : 1 - 0.65 * p);
        const last = Math.floor(Math.min(t, 1) * 100);
        for (let i = last; i >= 0 && i / 100 > t - trail; i--) {
            const p = i / 100;
            const age = (t - p) / trail;
            const next = Math.min(t, p + 0.01, 1);
            streak(left(p), top(p), left(next), top(next), 6 * (1 - age), colors[0], 1 - age);
            if (!reducedMotion) {
                const drift = Math.sin(i * 1.7) * age * 13;
                dot(left(p) + drift, top(p) + age * age * 20, 1.6, '#ffa91f', 1 - age);
            }
        }
        if (t <= 1) {
            dot(left(t), top(t), 15, colors[1], 0.28);
            dot(left(t), top(t), 7, colors[0], 1);
            dot(left(t), top(t), 3, '#fff8cd', 1);
        }
    }

    function burst(sparks, t) {
        const spread = radius * (1 - Math.exp(-(reducedMotion ? 2.5 : 4) * t));
        const fall = reducedMotion ? 0 : radius * 0.48 * t * t;
        const tail = spread * Math.exp(-2.6 * t);
        for (const { dx, dy, size, color, life } of sparks) {
            if (t >= life) continue;
            const x = dx * spread;
            const y = dy * spread + fall;
            const alpha = 1 - (t / life) ** 2;
            const tx = dx * tail;
            const ty = dy * tail + fall * 0.28;
            streak(x - tx, y - ty, x, y, size * 0.8, color, alpha * 0.42);
            streak(x - tx * 0.45, y - ty * 0.45, x, y, size, color, alpha);
            dot(x, y, size * 2.4, color, alpha * 0.18);
            dot(x, y, size, color, alpha);
        }
        if (!reducedMotion && t < 0.16) dot(0, 0, 16, '#fff3b0', 1 - t / 0.16);
    }

    function update(elapsed) {
        ctx.clearRect(0, 0, width, height);
        if (elapsed >= end) return false;
        for (const rocket of fireworks) {
            const age = elapsed - rocket.delay;
            if (age < 0 || age >= flightDuration + burstDuration) continue;
            ctx.save();
            ctx.translate(width * rocket.x, height * rocket.y);
            launch(rocket, age / flightDuration);
            if (age >= flightDuration) burst(rocket.sparks, (age - flightDuration) / burstDuration);
            ctx.restore();
        }
        return true;
    }

    return { element: canvas, resize, update };
}
