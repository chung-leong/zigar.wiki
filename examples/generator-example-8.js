import { call } from './generator-example-8.zig';

call(async function*() {
    const avengers = [
        {
            real_name: 'Tony Stack',
            superhero_name: 'Ironman',
            age: 53,
        },
        {
            real_name: 'Natasha Romanoff',
            superhero_name: 'Black Widow',
            age: 37,
        }
    ];
    for (const avenger of avengers) {
        yield avenger;
    }
    throw new Error('Dog ate soul stone');
});
