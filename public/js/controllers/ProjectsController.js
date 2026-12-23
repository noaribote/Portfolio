import ProjectsModel from '../models/ProjectsModel.js';
import ProjectsView from '../views/ProjectsView.js';

const view = new ProjectsView();
const model = new ProjectsModel(view.projects.length);
if (view.descriptions.size) {
    model.descriptions(view.descriptions.keys()).then((values) => view.renderDescriptions(values));
}

let scrollFrame = 0;

const checkViewport = () => {
    if (model.hasMore && view.lastVisibleBottom(model.nextIndex) <= window.innerHeight + 300) {
        model.revealBatch();
    }
};
const scheduleCheck = () => {
    if (scrollFrame) return;
    scrollFrame = requestAnimationFrame(() => {
        scrollFrame = 0;
        checkViewport();
    });
};

model.subscribe((batch) => {
    view.reveal(batch);
    if (batch.done) {
        window.removeEventListener('scroll', scheduleCheck);
        window.removeEventListener('resize', scheduleCheck);
    }
});
view.onStart(() => {
    view.markStarted();
    window.addEventListener('scroll', scheduleCheck, { passive: true });
    window.addEventListener('resize', scheduleCheck);
    model.revealBatch();
    scheduleCheck();
});
