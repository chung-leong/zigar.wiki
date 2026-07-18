<?php

$m = zigar_use(__DIR__ . '/generator-example-5.zig');

$m->startup(4);
try {
    foreach ($m->scanDir(getcwd()) as $file) {
        echo "$file->name ($file->kind)\n";
    }
} finally {
    $m->shutdown();
}
