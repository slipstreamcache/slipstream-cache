## Contributing to Slipstream Cache

Slipstream Cache is an independent project based on [WP Rocket](https://github.com/wp-media/wp-rocket). It is not affiliated with WP Media. Bug reports and patches for Slipstream Cache belong in this repository, not in the WP Rocket repository.

### Reporting a bug

* Do not report security problems in a public issue. See [SECURITY.md](SECURITY.md).
* Reproduce the problem with no other plugin active and with a default theme when possible.
* Open an issue in the [issue tracker](https://github.com/slipstreamcache/slipstream-cache/issues) with the steps to reproduce, the plugin version and the WordPress and PHP versions.

### Making changes

* Keep the internal names of WP Rocket (`WP_ROCKET_*`, `rocket_*`, `wpr_*`, namespaces, option names, the `rocket` text domain). They are needed for compatibility and to merge the updates of the original project.
* Keep changes to the original files small. Code that is specific to Slipstream Cache lives in `inc/Slipstream/`.
* Do not add requests to third-party servers.
* Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/).
* Every changed file must keep its copyright notices and carry a notice with the date of the change (GPL v2, section 2a). Add the change to `MODIFICATIONS.md`.

### Licence

By contributing you agree that your contribution is distributed under the GNU General Public License, version 2 or later.
