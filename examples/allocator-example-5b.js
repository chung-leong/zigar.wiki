import { call, Avenger } from './allocator-example-5.zig';

call(({ allocator }) => {
  const avenger = new Avenger({
    real_name: 'Tony Stark',
    superhero_name: 'Ironman',
    age: 53,
  }, { allocator });
  return avenger;
});
