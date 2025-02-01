import { call } from './abort-signal-example-3.zig';

call(({ signal }) => console.log(signal.aborted));