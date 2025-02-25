import { call, Avenger } from './allocator-example-5.zig';

call(({ allocator }) => {
    const fields = {
        real_name: 'Tony Stark',
        superhero_name: 'Ironman',
        age: 53,
    };
    return new Avenger(fields, { allocator });
});
