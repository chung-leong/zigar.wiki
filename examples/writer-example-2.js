import { save, shutdown, startup } from './writer-example-2.zig';

startup() 
try {
  const stream = new WritableStream({
    async write(buf) {
      console.log(buf);
    }
  });
  const writer = stream.getWriter();
  await save(writer);
} finally {
  await shutdown();
}
