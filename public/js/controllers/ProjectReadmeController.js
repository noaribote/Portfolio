import ProjectReadmeModel from '../models/ProjectReadmeModel.js';
import ProjectReadmeView from '../views/ProjectReadmeView.js';

const dialog = document.querySelector('.project-readme-modal');

if (dialog) {
    const model = new ProjectReadmeModel();
    const view = new ProjectReadmeView(dialog);
    let requestId = 0;

    view.readmeButtons.forEach((button) => {
        button.addEventListener('click', async (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const id = ++requestId;
            view.showProject(button);
            try {
                const [{ markdown, baseUrl }, { marked }] = await Promise.all([
                    model.load(button.dataset.readmeUrl),
                    import('https://cdn.jsdelivr.net/npm/marked/lib/marked.esm.js'),
                ]);
                if (id === requestId) view.showMarkdown(marked.parse(markdown, { gfm: true }), baseUrl);
            } catch {
                if (id === requestId) view.showError();
            }
        });
    });

    view.onClose(() => dialog.close());
}
