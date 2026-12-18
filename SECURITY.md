# Security (2.x)

## Supported runtime

The **`1.x`** branch (tag **1.2.3**) is the last release line supporting **PHP >= 7.0** and **Guzzle 6** (`^6.3 || ^7.0`).

The **`2.x`** branch (starting with **2.0.0**) requires:

- **PHP** `>=8.5`
- **guzzlehttp/guzzle** `^7.19.1`

Upgrade to **overtrue/http 2.0.0** with PHP **>= 8.5** if you need a security-patched Guzzle 7-only stack.

## GHSA-jxpx-53gf-mvvw

[Guzzle advisory GHSA-jxpx-53gf-mvvw](https://github.com/guzzle/guzzle/security/advisories/GHSA-jxpx-53gf-mvvw) affects `guzzlehttp/guzzle` `>=7.0.0,<7.19.1`. **2.x** requires `^7.19.1`, which excludes the vulnerable range.