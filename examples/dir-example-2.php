<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-2.zig');

$dir = new VirtualDir([
    'harry-truman.txt' => new VirtualFile('The 33rd president of the United States'),
    'doris-day.txt' => new VirtualFile('A shining star of the movie musicals of the 1950s'),
    'red-china.txt' => new VirtualFile('Communist victory in China’s 1945-49 civil war led to the establishment of the People’s Republic of China'),
    'johnnie-ray.txt' => new VirtualFile('The Elvis of the early 1950s'),
    'south-pacific.txt' => new VirtualFile('Rodgers and Hammerstein musical'),
    'walter-winchell.txt' => new VirtualFile('A journalist and radio host whose mix of news and gossip attracted the attention of Americans from the 1930s through the 1950s'),
    'joe-dimaggio.txt' => new VirtualFile('Baseball star with the New York Yankees'),
    'wiki' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('we-didnt-start-the-fire', $dir);
$strm = opendir('vfs://we-didnt-start-the-fire');
$m->print($strm, 'harry-truman.txt');
$m->print($strm, 'joe-dimaggio.txt');
closedir($strm);
