# Slipstream Cache

> **Slipstream Cache is based on [WP Rocket](https://github.com/wp-media/wp-rocket)** (version 3.24.5).
> It is an independent project. It is **not affiliated with, endorsed by or supported by WP Media**, the company behind WP Rocket.
> Please do not contact WP Media or the WP Rocket support about Slipstream Cache.

Slipstream Cache is a page caching and performance optimization plugin for WordPress. It keeps the features of WP Rocket that run on your own site and removes everything that depends on the vendor's account system and servers.

## What is different from WP Rocket

- **No licence key.** The plugin works as soon as it is activated. There is no account and no activation call.
- **No calls to the vendor's servers.** The licence check, the update check, the usage statistics (Mixpanel), the support chat and the help widget are removed. As an extra safety net, the plugin refuses to send any request of its own to the vendor's hosts.
- **No advertising.** The Imagify banners, the "Our plugins" page and the tutorial videos are removed.
- **The vendor's update mechanism is removed**, so a site running Slipstream Cache is never switched back to the original plugin by an update.
- **Features that run on the vendor's servers are switched off and hidden:** Remove Unused CSS, the automatic generation of critical CSS (and the "Optimize CSS delivery" block that depends on it), Rocket Insights, RocketCDN, the performance hints warm-up and the online refresh of the exclusion lists. The lists shipped with the plugin are used instead.

What stays: page cache, cache preloading, browser caching rules, GZIP, file minification, deferred and delayed JavaScript, lazy loading, font and media optimization, database clean-up, heartbeat control, your own CDN, the Cloudflare, Sucuri and Varnish add-ons, and the compatibility code for themes, plugins and hosting providers.

## Compatibility

Slipstream Cache keeps the internal names of WP Rocket: the `WP_ROCKET_*` constants, the `rocket_*` and `wpr_*` functions and hooks, the PHP namespaces, the option names and the `rocket` text domain. Code written for WP Rocket (themes, plugins, snippets) keeps working, and existing translations are reused.

For the same reason **Slipstream Cache and WP Rocket cannot run on the same site at the same time.** If WP Rocket is active, Slipstream Cache does not load and shows a notice in the admin area instead.

## Installation

Slipstream Cache is not distributed through WordPress.org. To build it from this repository:

```
git clone https://github.com/slipstreamcache/slipstream-cache.git
cd slipstream-cache
composer install --no-dev --no-scripts
```

Then copy the folder to `wp-content/plugins/slipstream-cache/` and activate the plugin. No constant and no key are needed.

## Updates

The plugin does not update itself. New versions are published in this repository.

## Building assets

Building the admin JS/CSS requires Node.js `^22.18.0 || >=24.11.0`.

- Install the dependencies with `npm ci`.
- Build with `npm run build:js && npm run build:css`.

## Tests

```
composer install
composer test-unit
```

## Bugs and security

Report bugs in the [issue tracker of this repository](https://github.com/slipstreamcache/slipstream-cache/issues). For a security problem, see [SECURITY.md](SECURITY.md). Do not report Slipstream Cache problems to WP Media.

## Licence and credits

Slipstream Cache is free software, distributed under the [GNU General Public License, version 2 or later](LICENSE), the licence of WP Rocket.

WP Rocket is Copyright 2013-2026 WP Rocket / WP Media and its [contributors](contributors.txt). Their copyright notices are kept in the source files. "WP Rocket", "RocketCDN" and "Imagify" are names of their respective owners and are used here only to describe where the code comes from.

The files changed for Slipstream Cache carry a notice with the date of the change, and [MODIFICATIONS.md](MODIFICATIONS.md) lists what was changed.
