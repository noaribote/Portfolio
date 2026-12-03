import ProjectsModel from '../models/ProjectsModel.js';
import ProjectsView from '../views/ProjectsView.js';

const view = new ProjectsView();
const model = new ProjectsModel(view.projects.length);
let started = false;
let scrollFrame = 0;

const revealNextBatch = () => model.revealBatch();
const checkViewport = () => {
    if (started && model.hasMore && view.nextProjectTop(model.nextIndex) <= window.innerHeight + 300) {
        revealNextBatch();
    }
};
const scheduleCheck = () => {
    if (scrollFrame) return;
    scrollFrame = requestAnimationFrame(() => {
        scrollFrame = 0;
        checkViewport();
    });
};

model.subscribe((batch) => view.reveal(batch));
view.onStart(() => {
    started = true;
    view.markStarted();
    revealNextBatch();
    window.addEventListener('scroll', scheduleCheck, { passive: true });
    window.addEventListener('resize', scheduleCheck);
    scheduleCheck();
});
