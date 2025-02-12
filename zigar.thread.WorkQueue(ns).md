Define a `WorkQueue` for running functions in multiple worker threads.

**Arguments:**

* `ns`: `type`

**Constants:**

* [`Options`](zigar.thread.WorkQueue(ns).Options): `type`
* [`ThreadEndParams`](zigar.thread.WorkQueue(ns).ThreadEndParams): `type`
* [`ThreadStartError`](zigar.thread.WorkQueue(ns).ThreadStartError): `type`
* [`ThreadStartParams`](zigar.thread.WorkQueue(ns).ThreadStartParams): `type`

**Functions:**

* [`clear(self)`](zigar.thread.WorkQueue(ns).clear(self))
* [`deinit(self)`](zigar.thread.WorkQueue(ns).deinit(self))
* [`deinitAsync(self, promise)`](zigar.thread.WorkQueue(ns).deinitAsync(self,-promise))
* [`init(self, options)`](zigar.thread.WorkQueue(ns).init(self,-options))
* [`push(self, func, args, dest)`](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest))
* [`wait(self)`](zigar.thread.WorkQueue(ns).wait(self))
* [`waitAsync(self, promise)`](zigar.thread.WorkQueue(ns).waitAsync(self,-promise))
