import { startup } from './work-queue-example-4.zig';

try {
    await startup(4);
} catch (err) {
    console.log(err);
}
