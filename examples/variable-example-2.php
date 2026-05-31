<?php

$m = zigar_use(__DIR__ . '/variable-example-2.zig');

$m->printCurrentUser();
try {
    $m->current_user = new $m->User(name: 'batman72', role: 'vigilante');
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
