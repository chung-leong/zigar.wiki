<?php

$m = zigar_use(__DIR__ . '/struct-example-1.zig');

$user = new $m->User([
    'id' => 1234,
    'name' => "Bigus Dickus",
    'email' => "madeupname12@rome.gov.it",
]);
echo "{$user->id}\n";
echo "{$user->name}\n";
echo "{$user->email}\n";
echo "{$user->age}\n";
echo "{$user->popularity}\n";
