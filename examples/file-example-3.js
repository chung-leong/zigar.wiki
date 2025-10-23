import { __zigar, print, shutdown, startup } from './file-example-3.zig';

__zigar.on('open', async (evt) => {
  // use content from a website
  console.log(`${evt.path}:`);
  const response = await fetch(`https://example.net/${evt.path}`);
  return response.body.getReader();
})

startup();
try {
  await print();
} finally {
  await shutdown();
}
