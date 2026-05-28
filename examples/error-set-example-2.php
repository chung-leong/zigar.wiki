<?php

$m = zigar_use(__DIR__ . '/error-set-example-2.zig');

foreach ($m->AnyError as $name => $error) {
    echo "$error\n";
}
