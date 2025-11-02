import { print, shutdown, startup } from './reader-example-2.zig';

startup() 
try {
  const response = await fetch('https://raw.githubusercontent.com/chung-leong/zigar/refs/heads/main/zigar-compiler/test/integration/stream-handling/data/test.txt');
  const reader = response.body.getReader();
  await print(reader);
} finally {
  await shutdown();
}
