import { calcFactorial, start, stop } from './promise-example-4.zig';
import { availableParallelism } from 'os';

try {
  start();
  const f = await calcFactorial(500);
  console.log(f);
} finally {
  stop();
}
