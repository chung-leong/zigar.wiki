import { Actor, print, deage } from './memory-example-1.zig';

const actor = new Actor({
    name: 'Arnold Schwarzenegger',
    age: 77,
});

print(actor);
deage(actor, 40);
print(actor);
