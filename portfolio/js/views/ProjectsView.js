export default class ProjectsView {
    constructor(root = document) {
        this.button = root.querySelector('.projects-show-more');
        this.projects = [...(root.querySelector('.contentGrid')?.querySelectorAll('.is-hidden-project') ?? [])];
        this.githubLink = root.getElementById('GoToGit');
        this.descriptions = new Map([...root.querySelectorAll('[data-repo-description]')].map(
            (element) => [element.dataset.repoDescription.toLowerCase(), element]
        ));
    }

    renderDescriptions(descriptions) {
        for (const [repo, description] of descriptions) {
            this.descriptions.get(repo).textContent = description;
        }
    }

    onStart(callback) {
        this.button?.addEventListener('click', callback);
    }

    reveal({ start, end, done }) {
        for (let index = start; index < end; index += 1) {
            this.projects[index]?.classList.remove('is-hidden-project');
            this.projects[index]?.classList.add('project-reveal');
        }
        if (this.button) this.button.hidden = done;
        this.githubLink?.classList.toggle('is-hidden-project', !done);
    }

    markStarted() {
        this.button?.setAttribute('aria-expanded', 'true');
        this.button?.classList.add('is-hidden-project');
    }

    lastVisibleBottom(index) {
        return this.projects[index - 1]?.getBoundingClientRect().bottom ?? Number.POSITIVE_INFINITY;
    }
}
