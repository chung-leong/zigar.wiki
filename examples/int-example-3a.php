<?php

$m = zigar_use(__DIR__ . '/int-example-3.zig', [ 'optimize' => 'Debug' ]);

try {
   $m->print8(128);
} catch (Exception $e) {
   echo $e->getMessage(), "\n";
}
