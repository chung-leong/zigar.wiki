<?php

$m = zigar_use(__DIR__ . '/enum-literal-example-2.zig');

$section = new $m->DataSection(offset: 16, len: 256);
print_r($section);
