import { range } from './iterator-example-3.zig';

for (const value of range(3, 8)) {
    console.log(value.string);
}
