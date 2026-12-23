document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('.movie-carousel');
    if (!carousel) return;

    const track = carousel.querySelector('.rightCenter');
    const viewport = carousel.querySelector('.movie-viewport');
    const movies = [...track.querySelectorAll('.movie-poster')];
    const previous = carousel.querySelector('.movie-nav-prev');
    const next = carousel.querySelector('.movie-nav-next');
    const dots = [...document.querySelectorAll('.movie-dot')];
    if (!movies.length) return;

    let current = 0;
    let last = 0;
    let step = 0;

    const showMovie = target => {
        current = Math.max(0, Math.min(target, last));
        track.style.transform = `translateX(${-current * step}px)`;
        previous.disabled = current === 0;
        next.disabled = current === last;
        dots.forEach((dot, index) => {
            const active = index === current;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-current', active ? 'true' : 'false');
            dot.hidden = index > last;
        });
    };

    const measure = () => {
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        step = movies[0].offsetWidth + gap;
        if (!step) return;
        const visible = Math.max(1, Math.floor((viewport.clientWidth + gap) / step));
        last = Math.max(0, movies.length - visible);
        showMovie(current);
    };
    measure();
    const observer = new ResizeObserver(measure);
    observer.observe(viewport);
    observer.observe(track);

    previous.addEventListener('click', () => showMovie(current - 1));
    next.addEventListener('click', () => showMovie(current + 1));
    dots.forEach((dot, index) => dot.addEventListener('click', () => showMovie(index)));

    let touchStartX = null;
    let touchStartY = null;
    viewport.addEventListener('touchstart', (event) => {
        if (window.matchMedia('(max-width: 600px)').matches && event.touches.length === 1) {
            touchStartX = event.touches[0].clientX;
            touchStartY = event.touches[0].clientY;
        }
    }, { passive: true });
    viewport.addEventListener('touchend', (event) => {
        if (touchStartX === null || !window.matchMedia('(max-width: 600px)').matches) return;
        const deltaX = event.changedTouches[0].clientX - touchStartX;
        const deltaY = event.changedTouches[0].clientY - touchStartY;
        if (Math.abs(deltaX) > 40 && Math.abs(deltaX) > Math.abs(deltaY)) {
            showMovie(current + (deltaX < 0 ? 1 : -1));
        }
        touchStartX = null;
        touchStartY = null;
    }, { passive: true });
    viewport.addEventListener('touchcancel', () => {
        touchStartX = null;
        touchStartY = null;
    }, { passive: true });
});
