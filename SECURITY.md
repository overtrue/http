# Security (2.x)

## Supported runtime

Releases on the `1.x` branch ending at **1.2.3** remain the last line with **Guzzle 6** and **PHP >= 7.0**. The **`2.x`** line (starting with **2.0.0** on branch `1.x`) requires:

- **PHP** `>=7.2.5`
- **guzzlehttp/guzzle** `^7.19.1`

If you still depend on Guzzle 6 or PHP 7.0/7.1, upgrade to **overtrue/http 2.0.0** with PHP **>= 7.2.5** and a patched Guzzle 7 release.

## GHSA-jxpx-53gf-mvvw

[Guzzle advisory GHSA-jxpx-53gf-mvvw](https://github.com/guzzle/guzzle/security/advisories/GHSA-jxpx-53gf-mvvw) affects `guzzlehttp/guzzle` `>=7.0.0,<7.19.1`. **2.x** requires `^7.19.1`, which excludes the vulnerable range.