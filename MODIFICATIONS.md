# Modifications made for Slipstream Cache

Slipstream Cache is a modified version of [WP Rocket](https://github.com/wp-media/wp-rocket), version 3.24.5,
which is distributed under the GNU General Public License, version 2 or later. Slipstream Cache is distributed
under the same licence (see `LICENSE`). It is an independent project: it is not affiliated with, endorsed by or
supported by WP Media, the authors of WP Rocket. The copyright notices and `contributors.txt` of WP Rocket are kept.

This file records what was changed, as the licence asks. All the changes listed here were made on 2027-01-01.
Every modified file that can carry a comment also carries a notice with that date at its top.

The exact differences can be listed with `git diff 405ce1941` (the commit of WP Rocket 3.24.5).

## What changed, in short

- The plugin is named Slipstream Cache: header, menus, notices, logo, icons and links. The main file is `slipstream-cache.php`.
- The internal names of WP Rocket are kept (`WP_ROCKET_*` constants, `rocket_*` functions, `wpr_*` names, namespaces, option names and the `rocket` text domain), so that updates of WP Rocket can be merged and other plugins stay compatible.
- Removed: the licence check and the account, renewal and upgrade screens; the update mechanism of WP Rocket and the rollback; usage tracking (Mixpanel); the support chat and the HelpScout help widget; the advertising for Imagify, BackWPup and the WP Media plugin family; the tutorial videos.
- Switched off and hidden, because they run on the servers of WP Media: Remove Unused CSS, remote Critical CSS generation, Rocket Insights, RocketCDN, the warm-up of the performance hints and the remote update of the dynamic lists. Their code stays in the tree but is not registered; the addresses of the services are blank, and a guard refuses any request from the plugin to those hosts.
- Slipstream Cache does not load when WP Rocket is active on the same site.
- The two plugins use the same settings, cache, configuration files and database tables. That data is kept when Slipstream Cache is deleted while WP Rocket is installed, and when WP Rocket is deleted while Slipstream Cache is active. The README describes the one case in which it is still erased, and how to back up the settings.

## Added files

- `MODIFICATIONS.md`: this record.
- `assets/img/logo-slipstream-cache.svg`: temporary text logo.
- `assets/img/picto-slipstream-cache.svg`: temporary icon.
- `inc/Slipstream/NoTrackingTrait.php`: tracking trait that does nothing.
- `inc/Slipstream/NullService.php`: inert stand-in for a removed or switched-off service.
- `inc/Slipstream/ServiceProvider.php`: registers the stand-ins in the container.
- `inc/Slipstream/aliases.php`: declares the names of the removed classes as aliases of the stand-ins.
- `inc/Slipstream/branding.php`: shows the Slipstream Cache name in the texts, removes links without an address, and leaves the header of other plugins as it is.
- `inc/Slipstream/cdn.php`: keeps the Content Delivery page for an own CDN only.
- `inc/Slipstream/guard.php`: detects the original plugin (active or only installed), stands down and explains why.
- `inc/Slipstream/policy.php`: switches off and hides the server-dependent features, and blocks requests to the vendor hosts.
- `inc/Slipstream/shared-data.php`: keeps the data shared with the original plugin when that plugin is deleted.
- `tests/Unit/inc/Slipstream/sharedData.php`: tests of the filters that keep the shared data.

## Modified files

- `.gitattributes`: the LICENSE file is included in release archives.
- `CONTRIBUTING.md`: rewritten for Slipstream Cache.
- `README.md`: rewritten for Slipstream Cache.
- `SECURITY.md`: rewritten for Slipstream Cache.
- `assets/css/wpr-admin-bar.css`: the admin bar icon is the Slipstream Cache icon.
- `assets/img/icon-128x128.png`: replaced by the temporary Slipstream Cache icon.
- `assets/img/icon-256x256.png`: replaced by the temporary Slipstream Cache icon.
- `assets/js/wpr-admin.js`: rebuilt from src/js with the project build tasks.
- `assets/js/wpr-admin.min.js`: rebuilt from src/js with the project build tasks.
- `assets/js/wpr-admin.min.js.map`: rebuilt from src/js with the project build tasks.
- `composer.json`: project metadata; the plugin family and Imagify partner packages are removed; the aliases file is autoloaded.
- `inc/Addon/WebP/AdminSubscriber.php`: the WebP texts no longer recommend Imagify.
- `inc/Engine/Activation/Activation.php`: no licence activation call and no warm-up through the vendor service when the plugin is activated.
- `inc/Engine/Admin/Beacon/Beacon.php`: the HelpScout help widget and its data are removed; the class only answers help lookups with empty values.
- `inc/Engine/Admin/Beacon/ServiceProvider.php`: the support data service is no longer passed to the help class.
- `inc/Engine/Admin/Deactivation/DeactivationIntent.php`: the plugin file is read from WP_ROCKET_FILE, and the dialog script finds the deactivation link by its attribute.
- `inc/Engine/Admin/Deactivation/Subscriber.php`: the action-links hook follows the plugin file name.
- `inc/Engine/Admin/RocketInsights/Controller.php`: the link to the vendor survey was removed (this module is switched off).
- `inc/Engine/Admin/Settings/Page.php`: licence and account screens, the Imagify add-on, the tutorial videos and the support launcher are removed; the default title is renamed; the Rocket Insights context is accepted without a type.
- `inc/Engine/Admin/Settings/Render.php`: the rendering of the plugin family, the Imagify banner and the tutorials is removed.
- `inc/Engine/Admin/Settings/ServiceProvider.php`: the plugin family and support services are removed from the wiring.
- `inc/Engine/Admin/Settings/Settings.php`: no licence validation when the settings are saved; a filter can drop a settings field.
- `inc/Engine/Admin/Settings/Subscriber.php`: the plugin family, Imagify, tutorial, help link, support and customer data hooks are removed.
- `inc/Engine/CDN/Cache.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/CDN/CdnStateBridge.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/CDN/Context.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/CDN/Drivers/RocketCDNFree.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/CDN/Render/Controller.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/CDN/RocketCDN/APIClient.php`: the address of the vendor service was removed (this module is switched off).
- `inc/Engine/CDN/RocketCDN/AdminPageSubscriber.php`: the address of the vendor service was removed (this module is switched off).
- `inc/Engine/CDN/RocketCDN/views/cta-big.php`: the link to the vendor site was removed (this module is switched off).
- `inc/Engine/CDN/Subscriber.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/Engine/Capabilities/Manager.php`: the capability captions use the plugin name.
- `inc/Engine/Common/JobManager/APIHandler/AbstractAPIClient.php`: the address of the vendor service was removed, and no request is sent without an address (this module is switched off).
- `inc/Engine/CriticalPath/APIClient.php`: the address of the vendor service was removed (remote Critical CSS generation is switched off).
- `inc/Engine/CriticalPath/CriticalCSSSubscriber.php`: the link to the vendor help centre was removed (this module is switched off).
- `inc/Engine/Deactivation/Deactivation.php`: no licence deactivation call to the vendor when the plugin is deactivated.
- `inc/Engine/Optimization/DynamicLists/AbstractAPIClient.php`: the address of the vendor service was removed; the lists are never downloaded.
- `inc/Engine/Optimization/DynamicLists/DynamicLists.php`: the remote update of the lists, its REST route and its settings section are removed; the lists ship with the plugin.
- `inc/Engine/Optimization/DynamicLists/Subscriber.php`: the hooks of the remote list update are removed.
- `inc/Engine/Plugin/ServiceProvider.php`: the updater, plugin information and renewal notice services are removed.
- `inc/Engine/Saas/Admin/Notices.php`: the purchase link was removed (this module is switched off).
- `inc/Engine/WPRocketUninstall.php`: the clean-up of the support chat was removed together with the chat.
- `inc/Logger/Logger.php`: the comment written to wp-config.php in debug mode and the placeholder of removed cookie values use the new name.
- `inc/Plugin.php`: the licence, updater, tracking, support, advertising and server-dependent modules are no longer registered; inert stand-ins are registered instead.
- `inc/ThirdParty/Hostings/WPEngine.php`: the page footprint has no slogan and no link to the vendor.
- `inc/ThirdParty/Themes/Divi.php`: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
- `inc/admin/admin.php`: the support and FAQ links, the analytics opt-in handlers and the update row are removed; the Docs link points to the project page.
- `inc/admin/options.php`: the analytics opt-in handling is removed; error messages pass through the link clean-up.
- `inc/admin/ui/enqueue.php`: the vendor origin address, the tracking code and the plugin install modal are removed.
- `inc/admin/ui/notices.php`: the analytics opt-in notices are removed; notice texts go through the display filter.
- `inc/admin/upgrader.php`: no licence check when the plugin is upgraded.
- `inc/classes/Buffer/class-cache.php`: the page footprint has no slogan and no link to the vendor.
- `inc/classes/class-abstract-render.php`: links left without an address are removed from the rendered templates.
- `inc/classes/class-wp-rocket-requirements-check.php`: the rollback to a previous vendor release is removed.
- `inc/common/admin-bar.php`: the RocketCDN and support items are removed from the admin bar.
- `inc/deprecated/3.11.php`: rocket_rollback() is removed.
- `inc/deprecated/3.2.php`: rocket_imagify_notice() is removed.
- `inc/deprecated/3.3.php`: the deprecated update check functions are removed.
- `inc/deprecated/3.6.php`: the deprecated rocket_activation() and rocket_deactivation(), which called the vendor licence service, are removed.
- `inc/deprecated/deprecated.php`: the deprecated support ticket and HelpScout search handlers are removed.
- `inc/functions/admin.php`: the licence key notice, the licence type and the data collection preview are removed.
- `inc/functions/formatting.php`: the vendor addresses are replaced by the project page.
- `inc/functions/htaccess.php`: the X-Powered-By header carries the plugin name.
- `inc/functions/options.php`: the licence check no longer calls the vendor: the plugin works without a key.
- `inc/main.php`: the plugin name is Slipstream Cache; the internal slug is kept; removed files are no longer loaded.
- `package.json`: project metadata of the translation template.
- `phpcs.xml`: the main file is slipstream-cache.php.
- `phpstan.neon.dist`: the main file is slipstream-cache.php.
- `slipstream-cache.php`: renamed from wp-rocket.php; plugin header, constants and loading of the Slipstream layer (the file carries its own notice).
- `src/js/global/app.js`: the vendor service modules are no longer bundled (the file carries its own notice).
- `tests/Fixtures/inc/Engine/Admin/RocketInsights/Recommendations/Render/getDashboardRecommendationsAssistant.php`: the expected markup has no "Need Help?" button.
- `tests/Fixtures/inc/Engine/Admin/RocketInsights/Render/renderRocketInsightsUrlsTable.php`: the expected markup has no "Need Help?" button.
- `tests/Fixtures/inc/Engine/Admin/Settings/Render/renderSettingsSections.php`: the expected markup has no "Need Help?" button.
- `tests/Fixtures/inc/Engine/Admin/Settings/Render/renderToolsViews.php`: the data set of the removed remote list update view is dropped.
- `tests/Fixtures/inc/ThirdParty/Hostings/WPEngine/Int/addFootprint.php`: the expected footprint follows the new footprint text.
- `tests/Fixtures/inc/ThirdParty/Hostings/WPEngine/addFootprint.php`: the expected footprint follows the new footprint text.
- `tests/Unit/inc/Engine/Admin/Deactivation/DeactivationIntent/deactivateAndSnooze.php`: the test expects the Slipstream Cache plugin file.
- `tests/Unit/inc/Engine/Admin/Settings/Page/dismissAddonCard.php`: no tracking event is expected.
- `tests/Unit/inc/Engine/Admin/Settings/Render/renderSupportViews.php`: the test of the removed support launcher view is dropped.
- `tests/Unit/inc/Engine/Admin/Settings/Settings/sanitizeCallback.php`: the "Settings saved" notice no longer depends on a licence key.
- `uninstall.php`: the shared data is kept when the original plugin is installed, active or not; the support chat clean-up is removed; no error is left at the end of a request that loaded the plugin before uninstalling it.
- `views/settings/page-sections/tools.php`: the rollback section is removed.
- `views/settings/page.php`: the logo is replaced; the tutorial and plugin sections are removed.
- `views/settings/partials/need-help.php`: the help button no longer opens the vendor help centre.
- `views/settings/partials/rocket-insights/recommendations/states/success.php`: the link to the vendor documentation was removed.

## Removed files

447 files were removed. By area:

- `.github/` (workflows, templates and agent files of WP Media): 27 files
- `AGENTS.md, .claude/` (instructions of WP Media for AI coding agents): 19 files
- `assets/img/` (logos and pictures of WP Rocket, RocketCDN, Imagify and BackWPup): 14 files
- `inc/Dependencies/GroupOne/WapClient/`: 36 files
- `inc/Dependencies/WPMedia/PluginFamily/`: 9 files
- `inc/Engine/License/`: 24 files
- `inc/Engine/Plugin/`: 5 files
- `inc/Engine/Support/`: 5 files
- `inc/Engine/Tracking/`: 5 files
- `inc/deprecated/3.20.php`: 1 file
- `inc/vendors/classes/class-imagify-partner.php`: 1 file
- `licence-data.php`: 1 file
- `tests/` (tests and fixtures of the removed features): 288 files
- `views/plugins/update-renewal-expired-notice.php`: 1 file
- `views/settings/beacon.php`: 1 file
- `views/settings/dynamic-lists-update.php`: 1 file
- `views/settings/page-sections/account.php`: 1 file
- `views/settings/page-sections/license.php`: 1 file
- `views/settings/page-sections/plugins.php`: 1 file
- `views/settings/page-sections/tutorials.php`: 1 file
- `views/settings/partials/imagify-banner-benefits.php`: 1 file
- `views/settings/partials/imagify-banner-enabled.php`: 1 file
- `views/settings/partials/imagify-banner.php`: 1 file
- `views/settings/sections/optin.php`: 1 file
- `views/settings/support-launcher.php`: 1 file
