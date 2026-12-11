import ProjectReadmeModel from '../models/ProjectReadmeModel.js';
import ProjectReadmeView from '../views/ProjectReadmeView.js';

const dialog = document.querySelector('.project-readme-modal');

if (dialog) {
    const model = new ProjectReadmeModel();
    const view = new ProjectReadmeView(dialog);
    let requestId = 0;

    view.readmeButtons.forEach((button) => {
        button.addEventListener('click', async () => {
            const id = ++requestId;
            view.showProject(button);
            try {
                const { markdown, baseUrl } = await model.load(button.dataset.readmeUrl);
                if (id === requestId) view.showMarkdown(markdown, baseUrl);
            } catch (error) {
                if (id === requestId) view.showError(error);
            }
        });
    });

    view.onClose(() => dialog.close());
}
