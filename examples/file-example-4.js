import { decompress, shutdown } from './file-example-4.zig';

const url = 'https://github.com/chung-leong/zigar/raw/refs/heads/main/zigar-compiler/test/integration/stream-handling/data/test.txt.gz';

try {
  const { body } = await fetch(url);
  const transform = new TransformStream(undefined, { highWaterMark: 1024 * 16 });
  decompress(body, transform.writable).then(() => transform.writable.close());
  const decoder = new TextDecoder();
  for await (const data of transform.readable) {
    console.log(decoder.decode(data));
  }
} finally {
  await shutdown();
}
