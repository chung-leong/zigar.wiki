<?php

$m = zigar_use(__DIR__ . '/variadic-function-example-1.zig');

$m->printf("i32: %d\n", new $m->I32(1234));
$m->printf("i64: %lx\n", new $m->I64(0x7777_7777_7777_7777));
$m->printf("f64: %.5f\n", new $m->F64(M_PI));
$m->printf("string: %s\n", new $m->CStr('Hello world'));
