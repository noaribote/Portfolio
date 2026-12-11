import { marked } from 'https://cdn.jsdelivr.net/npm/marked/lib/marked.esm.js';

export default class ProjectReadmeView {
    constructor(dialog) {
        this.dialog = dialog;
        this.title = dialog.querySelector('[data-readme-title]');
        this.meta = dialog.querySelector('[data-readme-meta]');
        this.content = dialog.querySelector('[data-readme-content]');
        this.source = dialog.querySelector('[data-readme-source]');
        this.closeButton = dialog.querySelector('.project-readme-close');
    }

    get readmeButtons() {
        return [...document.querySelectorAll('.seemore[data-readme-url]')];
    }

    onClose(callback) {
        this.closeButton?.addEventListener('click', callback);
        this.dialog.addEventListener('click', (event) => {
            if (event.target === this.dialog) callback();
        });
    }

    showProject(button) {
        this.title.textContent = button.dataset.projectName || 'Projet';
        this.meta.textContent = `${button.dataset.projectType || ''} · ${button.dataset.projectYear || ''}`;
        this.source.href = button.dataset.readmeUrl;
        this.showMessage('Chargement du README…');
        this.dialog.showModal();
    }

    showMarkdown(markdown, baseUrl) {
        const template = document.createElement('template');
        template.innerHTML = marked.parse(markdown, { gfm: true, breaks: false });
        template.content.querySelectorAll('script, iframe, object, embed, form, style').forEach((node) => node.remove());
        template.content.querySelectorAll('*').forEach((element) => {
            [...element.attributes].forEach((attribute) => {
                const name = attribute.name.toLowerCase();
                if (name.startsWith('on') || name === 'srcdoc') element.removeAttribute(attribute.name);
            });
            for (const attributeName of ['href', 'src']) {
                const value = element.getAttribute(attributeName);
                if (!value) continue;
                try {
                    const url = new URL(value, baseUrl);
                    if (!['https:', 'http:', 'mailto:'].includes(url.protocol)) element.removeAttribute(attributeName);
                    else element.setAttribute(attributeName, url.href);
                } catch {
                    element.removeAttribute(attributeName);
                }
            }
            if (element.matches('a[href]')) {
                element.target = '_blank';
                element.rel = 'noopener noreferrer';
            }
            if (element.matches('img')) element.loading = 'lazy';
        });
        this.content.replaceChildren(template.content);
    }

    showError(error) {
        this.showMessage(`${error.message || 'Impossible de charger le README.'} Vous pouvez l’ouvrir directement sur GitHub.`);
    }

    showMessage(message) {
        const paragraph = document.createElement('p');
        paragraph.textContent = message;
        this.content.replaceChildren(paragraph);
    }
}
