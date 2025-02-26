import { getOneNumber, getMultipleNumbers, startup, shutdown } from './work-queue-example-6.zig';

startup();
try {
    const number = await getOneNumber();
    console.log(`One number: ${number}`);
    console.log(`Multiple numbers:`);
    for await (const number of getMultipleNumbers()) {
        console.log(number);
    }
} finally {
    await shutdown();
}