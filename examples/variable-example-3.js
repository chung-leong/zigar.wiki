import module, { allocator, printCurrentUser, User } from './variable-example-3.zig';

printCurrentUser();
module.current_user = new User({ name: 'batman72', role: 'vigilante' }, { allocator });
printCurrentUser();
