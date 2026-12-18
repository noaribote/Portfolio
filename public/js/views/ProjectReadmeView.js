import { marked } from 'https://cdn.jsdelivr.net/npm/marked/lib/marked.esm.js';

export default class ProjectReadmeView {
    constructor(dialog) {
        this.dialog = dialog;
        this.title = dialog.querySelector('[data-readme-title]');
        this.meta = dialog.querySelector('[data-readme-meta]');
        this.content = dialog.querySelector('[data-readme-content]');
        this.loader = dialog.querySelector('[data-readme-loader]');
        this.shell = dialog.querySelector('.project-readme-shell');
        this.source = dialog.querySelector('[data-readme-source]');
        this.closeButton = dialog.querySelector('.project-readme-close');
        this.closeToken = 0;
    }

    get readmeButtons() {
        return [...document.querySelectorAll('.seemore[data-readme-url]')];
    }

    onClose(callback) {
        this.dialog.addEventListener('close', () => {
            document.body.classList.remove('project-readme-open');
        });
        this.dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            this.close(callback);
        });
        this.closeButton?.addEventListener('click', (event) => {
            event.preventDefault();
            this.close(callback);
        });
        this.dialog.addEventListener('click', (event) => {
            if (event.target === this.dialog) this.close(callback);
        });
    }

    close(callback) {
        if (this.dialog.classList.contains('is-closing') || !this.dialog.open) return;
        const token = ++this.closeToken;
        this.dialog.classList.add('is-closing');
        this.dialog.addEventListener('animationend', () => {
            if (token !== this.closeToken || !this.dialog.classList.contains('is-closing')) return;
            callback();
            document.body.classList.remove('project-readme-open');
            this.dialog.classList.remove('is-closing');
        }, { once: true });
        this.dialog.addEventListener('animationcancel', () => {
            if (token !== this.closeToken || !this.dialog.classList.contains('is-closing')) return;
            if (this.dialog.open) callback();
            document.body.classList.remove('project-readme-open');
            this.dialog.classList.remove('is-closing');
        }, { once: true });
    }

    showProject(button) {
        this.closeToken += 1;
        this.dialog.classList.remove('is-closing');
        this.title.textContent = button.dataset.projectName || 'Projet';
        this.meta.textContent = `${button.dataset.projectType || ''} · ${button.dataset.projectYear || ''}`;
        this.source.href = button.dataset.readmeUrl;
        this.showMessage('Chargement du README…');
        this.loader.hidden = false;
        this.shell.hidden = true;
        if (!this.dialog.open) this.dialog.showModal();
        document.body.classList.add('project-readme-open');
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
            if (element.matches('img')) {
                element.loading = 'lazy';
                if (/^https?:\/\/img\.shields\.io\//i.test(element.src)) {
                    element.classList.add('readme-badge');
                }
            }
        });
        this.content.replaceChildren(template.content);
        this.loader.hidden = true;
        this.shell.hidden = false;
    }

    showError(error) {
        this.loader.hidden = true;
        this.shell.hidden = false;
        this.showMessage(`${error.message || 'Impossible de charger le README.'} Vous pouvez l’ouvrir directement sur GitHub.`);
    }

    showMessage(message) {
        const paragraph = document.createElement('p');
        paragraph.textContent = message;
        this.content.replaceChildren(paragraph);
    }
}
