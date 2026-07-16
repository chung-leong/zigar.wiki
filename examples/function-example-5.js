import { buy } from './function-example-5.zig';

try {
    buy("record");
} catch (err) {
    console.log(err.message);
}
