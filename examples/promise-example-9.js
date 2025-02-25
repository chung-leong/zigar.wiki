import { get1, get2 } from './promise-example-9.zig';

console.log(await get1());
try {
    await get2();
} catch (err) {
    console.log(err.message);
}
