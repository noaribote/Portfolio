export default class ProjectsView {
    constructor(root = document) {
        this.button = root.querySelector('.projects-show-more');
        this.projects = [...(root.querySelector('.contentGrid')?.querySelectorAll('.is-hidden-project') ?? [])];
        this.githubLink = root.getElementById('GoToGit');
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

    nextProjectTop(index) {
        return this.projects[index]?.getBoundingClientRect().top ?? Number.POSITIVE_INFINITY;
    }
}
