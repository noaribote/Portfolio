function updateChartContent() {
    const element = document.getElementById("setNewChartContent");
    if (!element) return;
    const spacing = window.matchMedia("(max-width: 332px)").matches ? " " : "\u00a0";
    const emphasis = document.createElement('em');
    emphasis.textContent = 'Parlons-en.';
    element.replaceChildren(`Un\u00a0projet\u00a0en${spacing}tête\u00a0?`, document.createElement('br'), emphasis);
}

document.addEventListener("DOMContentLoaded", updateChartContent);
window.addEventListener("resize", updateChartContent);
