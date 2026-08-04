[JavaScript](Special-properties) | PHP

---
Each Zig object has a set of special properties: 

* [__base64](Special-property-‣-__base64-ᴾᴴᴾ)
* [__bytes](Special-property-‣-__bytes-ᴾᴴᴾ)
* [__clamped_array](Special-property-‣-__clamped_array-ᴾᴴᴾ)
* [__int](Special-property-‣-__int-ᴾᴴᴾ)
* [__plain](Special-property-‣-__plain-ᴾᴴᴾ)
* [__string](Special-property-‣-__string-ᴾᴴᴾ)
* [__typed_array](Special-property-‣-__typed_array-ᴾᴴᴾ)
* [__value (aka "$")](Special-property-‣-__value-ᴾᴴᴾ)

[Pointers](Type-‣-Pointer-ᴾᴴᴾ) have these properties: 

* [__length](Special-property-‣-__length-(pointer)-ᴾᴴᴾ)
* [__target (aka "*")](Special-property-‣-__target-ᴾᴴᴾ)

[Tagged unions](Type-‣-Union-ᴾᴴᴾ) have this property:

* [__tag](Special-property-‣-__tag-ᴾᴴᴾ)

[Array](Type-‣-Array-ᴾᴴᴾ) and [vector](Type-‣-Vector-ᴾᴴᴾ) classes have these properties:

* [__child](Special-property-‣-__child-ᴾᴴᴾ)
* [__length](Special-property-‣-__length-(pointer)-ᴾᴴᴾ)

[Error union](Type-‣-Error-union-ᴾᴴᴾ) classes have these properties:

* [__error_set](Special-property-‣-__error_set-ᴾᴴᴾ)
* [__payload](Special-property-‣-__payload-ᴾᴴᴾ)

The root class has the special export:

* [__zigar](Special-exports-__zigar-ᴾᴴᴾ)
