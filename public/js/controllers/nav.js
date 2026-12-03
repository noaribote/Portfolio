window.addEventListener("DOMContentLoaded", () => {
    const bindScroll = (selector, target) => {
        const button = document.querySelector(selector);
        const section = document.getElementById(target);
        if (button && section) button.addEventListener("click", () => section.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        }));
    };

    bindScroll("#nav-contact", "end");
    bindScroll("#nav-skills", "skills");
    bindScroll("#nav-paths", "paths");
    document.querySelectorAll(".nav-project").forEach(button => {
        button.addEventListener("click", () => document.getElementById("projects")?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    });
    const mentionsButton = document.querySelector("#mentionsBTN button");
    if (mentionsButton) mentionsButton.addEventListener('click', () => { window.location.href = '/index?display=mentions'; });
    const sourceButton = document.querySelector("#sourceBTN button");
    if (sourceButton) sourceButton.addEventListener('click', () => { window.open('https://github.com/noaribote/Portfolio', '_blank', 'noopener'); });
    document.getElementById("nav-about")?.addEventListener("click", () => { window.scrollTo({ top: 100, behavior: 'smooth' }); });

    document.getElementById("responsiveNAV")?.addEventListener('click', () => {
        document.getElementById("ResponsiveDisplays")?.classList.add("responsivenavbar");
        document.getElementById("onlyCloseResponsive")?.classList.add("is-visible");
        document.getElementById("responsiveNAV")?.classList.add("is-hidden");
    });

    document.querySelectorAll(".responsiveOpac").forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById("ResponsiveDisplays")?.classList.remove("responsivenavbar");
            document.getElementById("onlyCloseResponsive")?.classList.remove("is-visible");
            document.getElementById("responsiveNAV")?.classList.remove("is-hidden");
        });
    });
});
