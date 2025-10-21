import { __zigar, scan } from './redirect-example-1.zig';
const { redirect } = __zigar;

redirect('stdin', '1234, 4567, 3.1416');
console.log(scan().valueOf());
