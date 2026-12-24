const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('.skillsContent details, details.project-details').forEach(details => {
    const summary = details.querySelector('summary');
    let animation;

    summary.addEventListener('click', event => {
        if (animation) {
            event.preventDefault();
            animation.reverse();
            return;
        }
        if (!details.animate) return;

        event.preventDefault();
        const opening = !details.open;
        details.open = true;
        const expanded = details.getBoundingClientRect().height;
        const collapsed = summary.getBoundingClientRect().height + parseFloat(getComputedStyle(details).borderBottomWidth);

        animation = details.animate(
            [
                { height: `${collapsed}px` },
                { height: `${expanded}px` }
            ],
            {
                duration: reducedMotion.matches ? 160 : 360,
                easing: 'ease-in-out',
                direction: opening ? 'normal' : 'reverse'
            }
        );
        animation.onfinish = () => {
            details.open = opening === (animation.playbackRate > 0);
            animation = null;
        };
    });
});
