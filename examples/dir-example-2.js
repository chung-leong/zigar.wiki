import { __zigar, print } from './dir-example-2.zig';

__zigar.on('open', ({ parent, path }) => parent?.get?.(path)?.content ?? false);

const map = new Map([
    [ 'harry-truman.txt', { type: 'file', content: 'The 33rd president of the United States' } ],
    [ 'doris-day.txt', { type: 'file', content: 'A shining star of the movie musicals of the 1950s' } ],
    [ 'red-china.txt', { type: 'file', content: 'Communist victory in China’s 1945-49 civil war led to the establishment of the People’s Republic of China' } ],
    [ 'johnnie-ray.txt', { type: 'file', content: 'The Elvis of the early 1950s' } ],
    [ 'south-pacific.txt', { type: 'file', content: 'Rodgers and Hammerstein musical' } ],
    [ 'walter-winchell.txt', { type: 'file', content: 'A journalist and radio host whose mix of news and gossip attracted the attention of Americans from the 1930s through the 1950s' } ],
    [ 'joe-dimaggio.txt', { type: 'file', content: 'Baseball star with the New York Yankees' } ],
    [ 'wiki', { type: 'directory' } ],
]);
print(map, 'harry-truman.txt');
print(map, 'joe-dimaggio.txt');
map.close();
