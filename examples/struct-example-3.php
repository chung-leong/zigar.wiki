<?php

$m = zigar_use(__DIR__ . '/struct-example-3.zig');

$response = $m->getResponse();
foreach ($response as $key => $value) {
    echo "$key = $value\n";
}
