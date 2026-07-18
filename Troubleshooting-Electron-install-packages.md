JavaScript | ~~PHP~~

---
* [Windows install packages die halfway](Windows-install-packages-die-halfway)

## Windows install packages die halfway

There appears to be a bug in the Electron Forge 7.4.0 that causes 
[ASAR Integrity](https://www.electronjs.org/docs/latest/tutorial/asar-integrity) check to fail
on Windows. If you run into this issue, try downgrading to 7.3.0 or disable integrity 
validation:

```js
    new FusesPlugin({
      /* ... */
      [FuseV1Options.EnableEmbeddedAsarIntegrityValidation]: false,
    }),
```