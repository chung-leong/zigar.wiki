<?php

$m = zigar_use(__DIR__ . '/pointer-example-3.zig');

$m->ptr->{'*'} = [ 'number1' => 123, 'number2' => 456 ];
$m->a->print();
