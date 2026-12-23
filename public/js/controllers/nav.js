const toggle = document.getElementById('responsiveNAV');
const menu = document.getElementById('ResponsiveDisplays');

if (toggle && menu) {
    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Menu');
        menu.classList.toggle('responsivenavbar', open);
    };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', (event) => {
        if (!toggle.contains(event.target)) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(max-width: 930px)').addEventListener('change', () => setOpen(false));
}
