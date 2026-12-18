# Security (1.x maintenance)

## GHSA-jxpx-53gf-mvvw (Guzzle 7)

[Guzzle advisory GHSA-jxpx-53gf-mvvw](https://github.com/guzzle/guzzle/security/advisories/GHSA-jxpx-53gf-mvvw) affects `guzzlehttp/guzzle` `>=7.0.0,<7.19.1`. Releases on the `1.x` branch from 1.2.4 onward require `^7.19.1` for the Guzzle 7 line.

**Guzzle 6 is not affected by this advisory.** The `1.x` `composer.json` still allows `^6.3` for backward compatibility with existing PHP 7.0/7.1 deployments.

## PHP 7.0/7.1 and Guzzle 6

- Patched Guzzle 7 requires PHP **>= 7.2.5** (Guzzle’s own requirement).
- Guzzle 6 is end-of-life; modern Composer versions may **refuse to install** available 6.x releases because of **other** published advisories (for example GHSA-q559-8m2m-g699 and related entries).
- CI for `1.x` therefore validates the **Guzzle 7 / patched** path only. It does **not** disable Composer’s advisory blocking to force a Guzzle 6 install.

If you still run PHP 7.0 or 7.1 with Guzzle 6, treat that combination as **unsupported for new security fixes** and plan an upgrade to PHP >= 7.2.5 with Guzzle >= 7.19.1, or obtain an explicit maintainer decision to narrow the published `1.x` compatibility contract.