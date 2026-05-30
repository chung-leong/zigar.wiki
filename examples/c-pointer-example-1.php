<?php

$m = zigar_use(__DIR__ . '/c-pointer-example-1.zig');

$m->print(x: 123, y: 456);
$m->print([ 
  [ 'x' => 200, 'y' => 300 ],
  [ 'x' => 400, 'y' => 500 ], 
]);
$m->print(null);
