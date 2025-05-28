import { decompress, shutdown, startup } from './reader-example-2.zig';

startup() 
try {
  const response = await fetch('https://github.com/chung-leong/zigar/raw/refs/heads/main/zigar-compiler/test/integration/stream-handling/data/test.txt.xz');
  const reader1 = response.body.getReader();
  const transform = new TransformStream(undefined, { highWaterMark: 1024 * 4 });
  const writer = transform.writable.getWriter();
  decompress(reader1, writer).then(() => writer.close());
  const reader2 = transform.readable.getReader();
  const decoder = new TextDecoder();
  while (true) {
    const { value, done } = await reader2.read();
    if (value) {
      const text = decoder.decode(value);
      console.log(text);
    }
    if (done) break;
  }
} finally {
  await shutdown();
}
