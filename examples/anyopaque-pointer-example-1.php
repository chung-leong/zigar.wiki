<?php

$m = zigar_use(__DIR__ . '/anyopaque-pointer-example-1.zig');

$buffer = new $m->PtrVoid(5);
print_r($buffer->__typed_array);
