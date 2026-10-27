// Assemble resources/dist JavaScript (no bundler needed: the vendored libraries
// are loaded as globals by the layouts).
import { copyFileSync, readFileSync, writeFileSync } from 'node:fs';

const src = (file) => readFileSync(new URL(`../resources/js/${file}`, import.meta.url), 'utf8');
const dist = (file) => new URL(`../resources/dist/${file}`, import.meta.url);

// webms-datepicker.js is shared: <x-webms::ui.datepicker> renders on admin forms and public filter bars.
writeFileSync(dist('webms-admin.js'), `${src('webms-admin.js')}\n${src('webms-datepicker.js')}\n${src('webms-admin-cms.js')}`);
writeFileSync(dist('webms-frontend.js'), `${src('webms-datepicker.js')}\n${src('webms-frontend.js')}`);
copyFileSync(new URL('../resources/js/webms-rte.js', import.meta.url), dist('webms-rte.js'));

console.log('resources/dist: webms-admin.js, webms-rte.js, webms-frontend.js');
