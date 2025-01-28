import { call } from './allocator-example-3.zig';

call(({ allocator }) => {
  const dv = new DataView(new ArrayBuffer(5));
  let i = 0;
  for (const c of 'Hello') {
    dv.setUint8(i++, c.charCodeAt(0));
  }
  return allocator.dupe(dv);
});
