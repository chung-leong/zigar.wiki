import { save, shutdown, startup } from './writer-example-1.zig';

startup() 
try {
  const stream = new WritableStream({
    write(buf) {
      console.log(buf);
    }
  });
  const writer = stream.getWriter();
  await save(writer);
} finally {
  await shutdown();
}
