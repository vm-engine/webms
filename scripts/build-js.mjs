// Assemble resources/dist JavaScript (no bundler needed: the vendored libraries
// are loaded as globals by the layouts).
import { readFileSync, writeFileSync } from 'node:fs';

const src = (file) => readFileSync(new URL(`../resources/js/${file}`, import.meta.url), 'utf8');
const dist = (file) => new URL(`../resources/dist/${file}`, import.meta.url);

// The admin uses ui-kit's datepicker; webms-datepicker.js is only for the public filter bars.
writeFileSync(dist('webms-admin.js'), `${src('webms-admin.js')}\n${src('webms-admin-cms.js')}`);
writeFileSync(dist('webms-frontend.js'), `${src('webms-datepicker.js')}\n${src('webms-frontend.js')}`);

console.log('resources/dist: webms-admin.js, webms-frontend.js');
