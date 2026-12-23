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
        this.items.filter((item) => item.id).forEach((item) => {
            this.root.querySelectorAll(`a[href="#${item.id}"]`).forEach((link) => {
                link.addEventListener('click', () => {
                    if (item.hidden) callback(item.dataset.pathCategory);
                });
            });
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
