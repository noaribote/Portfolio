import Observable from '../core/Observable.js';

export default class ProjectsModel extends Observable {
    #nextIndex = 0;

    constructor(total, batchSize = 2) {
        super();
        this.total = total;
        this.batchSize = batchSize;
    }

    async descriptions(repositories) {
        const pending = new Set(repositories);
        const descriptions = new Map();
        for (let page = 1; pending.size; page++) {
            let repos;
            try {
                const response = await fetch(`https://api.github.com/users/noaribote/repos?per_page=100&page=${page}`, {
                    headers: { Accept: 'application/vnd.github+json' },
                    cache: 'no-cache',
                });
                if (!response.ok) break;
                repos = await response.json();
            } catch {
                // Une page indisponible ne doit pas annuler les descriptions déjà reçues.
                break;
            }
            if (!Array.isArray(repos)) break;
            for (const repo of repos) {
                if (typeof repo?.name !== 'string') continue;
                const name = repo.name.toLowerCase();
                if (pending.delete(name) && typeof repo.description === 'string' && repo.description.trim()) {
                    descriptions.set(name, repo.description);
                }
            }
            if (repos.length < 100) break;
        }
        return descriptions;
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
