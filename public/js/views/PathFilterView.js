export default class PathFilterView {
    constructor(root = document) {
        this.root = root;
        this.buttons = [...root.querySelectorAll('[data-path-filter]')];
        this.items = [...root.querySelectorAll('.paths-item')];
    }

    onFilter(callback) {
        this.buttons.forEach((button) => {
            button.addEventListener('click', () => callback(button.dataset.pathFilter));
        });
    }

    render(filter) {
        this.items.forEach((item) => {
            const category = item.dataset.pathCategory;
            item.hidden = !(filter === 'all' || category === filter || (filter === 'jobs' && category !== 'exam'));
        });
        this.buttons.forEach((button) => {
            const active = button.dataset.pathFilter === filter;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }
}
