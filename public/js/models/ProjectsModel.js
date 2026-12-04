import Observable from '../core/Observable.js';

export default class ProjectsModel extends Observable {
    #nextIndex = 0;

    constructor(total, batchSize = 2) {
        super();
        this.total = total;
        this.batchSize = batchSize;
    }

    get hasMore() {
        return this.#nextIndex < this.total;
    }

    get nextIndex() {
        return this.#nextIndex;
    }

    revealBatch() {
        const start = this.#nextIndex;
        this.#nextIndex = Math.min(this.#nextIndex + this.batchSize, this.total);
        const result = { start, end: this.#nextIndex, done: !this.hasMore };
        this.notify(result);
        return result;
    }
}
