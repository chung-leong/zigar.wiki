<?php

$m = zigar_use(__DIR__ . '/vfs-example-1/module.zig');
$m->save("/php://memory", "Ralph Wiggum");
$m->save("/php://temp", "Sideshow Bob");

?>