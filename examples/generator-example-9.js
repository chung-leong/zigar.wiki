import { call } from './generator-example-9.zig';

call(async function*() {
    const catchphrases = [
        'Eat my shorts!',
        'Don\'t have a cow, man!',
        '¡Ay, caramba!',
    ];
    for (const catchphrase of catchphrases) {
        yield catchphrase;
    }
});
