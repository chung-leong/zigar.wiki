import { print, deage } from './memory-example-1.zig';

const actor = {
    name: 'Arnold Schwarzenegger',
    age: 77,
};

print(actor);
deage(actor, 40);
print(actor);
