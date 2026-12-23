import PathFilterModel from '../models/PathFilterModel.js';
import PathFilterView from '../views/PathFilterView.js';

const model = new PathFilterModel();
const view = new PathFilterView();

view.onFilter((filter) => model.setFilter(filter));
model.subscribe((filter) => view.render(filter));
view.render(model.filter);
