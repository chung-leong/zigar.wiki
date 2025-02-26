import { availableParallelism } from 'os';
import { scanDir, start, stop } from './generator-example-5.zig';

try {
    start(availableParallelism());
    for await (const file of scanDir(process.cwd())) {
        console.log(`${file.name.string} (${file.kind})`);
    }
} finally {
    await stop();
}
