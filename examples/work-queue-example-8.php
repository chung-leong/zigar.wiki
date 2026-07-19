<?php

$m = zigar_use(__DIR__ . '/work-queue-example-8.zig');

try {
    foreach ($m->sequence(7) as $number) {
        // stderr is unbuffered so text appear immediately
        fwrite(STDERR, "$number\n");
    }
} finally {
    $m->shutdown();
}
