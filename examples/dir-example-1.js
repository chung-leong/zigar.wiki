import { scan } from './dir-example-1.zig';

const map = new Map([
    [ 'harry-truman.txt', { type: 'file' } ],
    [ 'doris-day.txt', { type: 'file' } ],
    [ 'red-china.txt', { type: 'file' } ],
    [ 'johnnie-ray.txt', { type: 'file' } ],
    [ 'south-pacific.txt', { type: 'file' } ],
    [ 'walter-winchell.txt', { type: 'file' } ],
    [ 'joe-dimaggio.txt', { type: 'file' } ],
    [ 'wiki', { type: 'directory' } ],
]);
scan(map);
map.close();
