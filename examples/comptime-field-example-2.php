<?php

$m = zigar_use(__DIR__ . '/comptime-field-example-2.zig');

$section = new $m->DataSection(offset: 16, len: 256);
print_r($section);
