<?php

$m = zigar_use(__DIR__ . '/variadic-function-example-2.zig');

$m->print(4,
    new $m->I64(0x7777_7777_7777_7777),
    new $m->I64(0x7777_7777_7777_0000),
    new $m->I64(0x7777_7777_0000_0000),
    new $m->I64(0x7777_0000_0000_0000),
);
