import Observable from '../core/Observable.js';

const filters = new Set(['all', 'jobs', 'domain', 'other-job', 'exam']);

export default class PathFilterModel extends Observable {
    #filter = 'domain';

    get filter() {
        return this.#filter;
    }

    setFilter(filter) {
        if (!filters.has(filter)) return;
        this.#filter = filter;
        this.notify(this.#filter);
    }
}
