<?php

$m = zigar_use(__DIR__ . '/comptime-field-example-1.zig');

$header = new $m->Header(id: 123, flags: 0, offset: 0);
print_r($header);
