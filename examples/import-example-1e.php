<?php

$m = zigar_import(__DIR__ . '/import-example-1.zig', function($name, $type) {
    switch ($type) {
        case 'class': return "PFJ$name";
        case 'function': return "pfj_$name";
        case 'constant': return "PFJ_" . strtoupper($name);
    }
});
$point = new PFJPoint(x: 123, y: 456);
print_r($point);
pfj_hello();
echo PFJ_PI, "\n";
