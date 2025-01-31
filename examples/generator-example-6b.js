import { call } from './generator-example-6.zig';

call(function({ callback }) {
    for (let i = 0; i < 5; i++) {
        if (!callback(`string ${i}`)) {
            break;
        }
    }
    callback(null);
});
