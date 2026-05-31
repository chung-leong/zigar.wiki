<?php

$m = zigar_use(__DIR__ . '/variable-example-3.zig');

$m->printCurrentUser();
$m->current_user = new $m->User(name: 'batman72', role: 'vigilante', allocator: $m->allocator);
$m->printCurrentUser();
