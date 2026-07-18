<?php

$m = zigar_use(__DIR__ . '/allocator-example-2.zig');

try {
    $m->text_ptr = $m->dupe('Hello world');
} catch (Exception $e) {
    // assignment to pointer will fail because pointers in Zig memory
    // cannot point to PHP memory
    echo "$e\n";
}
$m->print();
$m->text_ptr = $m->dupe('Hello world', allocator: $m->allocator);
$m->print();
