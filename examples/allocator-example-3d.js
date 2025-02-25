import { call } from './allocator-example-3.zig';

call(({ allocator }) => {
    const dv = allocator.alloc(5);
    for (const [ index, c ] of [ ...'Hello'].entries()) {
        dv.setUint8(index, c.charCodeAt(0));
    }
    return dv;
});
