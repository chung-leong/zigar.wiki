import { getText } from './promise-example-1.zig';

const callback = (err, text) => {
    if (!err) {
        console.log(text.string);
    }
};
getText({ callback });
