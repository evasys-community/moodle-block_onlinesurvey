moodle-block_onlinesurvey
=========================

Changes
-------

### Unreleased

* 2026-12-03 - Bugfix: Show the LTI survey list in the detailed view in a 450px high iFrame, as LTI 1.3 did before v4.5-r6, instead of heights depending on the number of surveys which cut off the current evasys survey list, and remove the empty space below the iFrame in the detailed view.
* 2026-12-03 - Bugfix: Encode the configured LTI 1.3 initiate login URL before it is written into the login form and ignore values which are not valid URLs.
* 2026-12-03 - Improvement: Flag the capability block/onlinesurvey:view_debugdetails with the configuration risk, as it shows details of the evasys connection.
* 2026-12-03 - Improvement: Validate the settings for the evasys SOAP server, the evasys online survey path and the LTI provider URL as URLs when they are saved.
* 2026-12-03 - Improvement: Use language strings for the remaining hardcoded error and warning messages of the SOAP connection.
* 2026-12-03 - Bugfix: Prevent the direct call of auth_compactmode.php and auth_detailedmode.php, which are only included by auth.php and showed PHP warnings with server paths when called directly.
* 2026-12-03 - Bugfix: Keep the LTI 1.3 launch data and the zoom flag in session keys of the plugin and only accept launch ids of launches started in the session, instead of reading and deleting any session key named in the login request.
* 2026-12-03 - Bugfix: Only remove outdated LTI state cookies whose name starts with the LTI prefix instead of every cookie which contains it, and read the POST data of the LTI login request with the Moodle API.
* 2026-12-03 - Bugfix: Check the capability to view the LTI debug details in the system context like the other debug checks, instead of the context given in the request.
* 2026-12-03 - Bugfix: Check the capability to view the block in the context of the block instance, so that overrides and prohibitions on block, course or category level apply. The survey list now receives the block instance instead of a context id from the request.
* 2026-12-03 - Bugfix: Remove the unused request parameters user and action from the survey list, which allowed any user to start an LTI 1.3 launch for another user.
* 2026-12-03 - Bugfix: Declare all user data which is sent to evasys in the privacy metadata, independent of the configured connection type.

### v4.5-r8

* 2026-11-17 - Bugfix: Verify the TLS certificate of the evasys server when fetching LTI content server-side.
* 2026-11-17 - Bugfix: Verify the TLS certificate of the evasys server for SOAP requests and abort on any connection error.
               Please note: The evasys server must present a valid TLS certificate which is trusted by the Moodle server.
* 2026-11-17 - Bugfix: Only accept the expected evasys cookies on server-side LTI requests and keep them in the Moodle session instead of mirroring them into the browser.
* 2026-11-17 - Improvement: Remove the unused launch.php, an outdated copy of the LTI launch script of Moodle core which did not require a login.
* 2026-11-18 - Bugfix: Escape the course names, transaction numbers and SOAP error messages received from evasys before displaying them, and remove an unused code path which displayed the evasys LTI page on the Moodle site.
* 2026-11-18 - Bugfix: Fix the automatic restore of the LTI tool type after it was deleted from the LTI tools page. The restore failed with a database error and left the tool type without its configuration, and the access token endpoint failed with a fatal error.
* 2026-11-18 - Bugfix: Fix several runtime errors and warnings: an empty SOAP response, the first save of the LTI settings, an empty LTI response in the compact view and an unknown LTI launch id no longer cause errors or warnings, and the cached LTI tool keyset is stored as plugin setting.
* 2026-11-18 - Improvement: Remove unused copies of LTI classes of Moodle core which were declared in the namespace of Moodle core.
* 2026-11-18 - Bugfix: Check the capability to view the block before the LTI login is completed, like Moodle core does for LTI activities.
* 2026-11-18 - Improvement: Use the LTI access token service and the public keyset of Moodle core instead of copies, so that future fixes of Moodle core apply automatically.
* 2026-11-18 - Improvement: Create the modals with Modal.create() instead of the core/modal_factory module which is deprecated since Moodle 4.3.
* 2026-11-18 - Improvement: Require Moodle 4.5, as this release line only supports Moodle 4.5.

### v4.5-r7

* 2026-11-13 - Security: Prevent potential leak of SOAP and LTI credentials through unauthorized access to the block configuration.
               Please note: After updating the plugin to this plugin version, it is strongly recommended to renew the used SOAP and LTI credentials. Please see the evasys customer mailing regarding this security incident for details.
* 2026-11-13 - Development: Rename master branch to main, please update your clones.

### v4.5-r6

* 2026-09-07 - Security: Prevent potential cross-site scripting through unescaped HTML attributes, solved by #81, credits to @berthob98.
* 2026-09-07 - Bug fixes: Improve the reliability of LTI configuration backup and restore, including duplicate detection, key handling, error handling and primary-key assignment, solved by #82 #83 #85 #86 #87, credits to @berthob98.
* 2026-09-07 - Compatibility: Improve database compatibility, including with MySQL, solved by #84, credits to @berthob98.
* 2026-09-07 - Reliability: Skip the database health check when the plugin is not configured or LTI is not used, solved by #88, credits to @berthob98.

### v4.0-r2

* 2024-02-09 - Add in tested compatability for Moodle up to 4.3.

### v4.0-r1

* 2022-07-26 - Prepare compatibility for Moodle 4.0.

### v3.11-r3

* 2022-08-08 - Bugfix: The block content didn't load if the evasys server responded quicker than the Moodle page loads - Credits to @JayBraker
* 2022-08-08 - Improvement: Handle the LTI iFrame height for users who are a student and a teacher at the same time - Credits to @Amrita1991 
* 2022-07-26 - Updated Moodle Plugin CI to latest upstream recommendations

### v3.11-r2

* 2022-04-26 - Improvement: Actually make use of rtrim when fetching the LTI content from the server - Credits to @JayBraker

### v3.11-r1

* 2021-11-27 - Prepare compatibility for Moodle 3.11.

### v3.10-r1

* 2021-11-26 - Prepare compatibility for Moodle 3.10.

### v3.9-r1

* 2021-11-25 - Prepare compatibility for Moodle 3.9.

### v3.8-r5

* 2021-11-24 - Update PDF documentation to match the re-branding of the evasys brand. 
* 2021-10-26 - Update maintainers in the README file.
* 2021-10-24 - Re-branding of the evasys brand.

### v3.8-r4

* 2020-09-22 - Bugfix: Remove a PHP debug warning in LTI Compact view mode which was triggered due to an uninitialized parameter.

### v3.8-r3

* 2020-08-19 - Improvement: Adapt Behat tests to latest changes in the plugin and the evasys Demo system.
* 2020-08-19 - Improvement: Make Moodle codechecker a little bit happier.
* 2020-08-19 - Release: Remove DE language pack from the codebase as this language is now managed in AMOS.

### v3.8-r2

* 2020-08-18 - Release: Update version in documentation PDF files.
* 2020-08-17 - Improvement: Make Moodle codechecker a little bit happier.
* 2020-08-17 - Improvement: Replace deprecated LTI library function call with the recommended LTI function call.
* 2020-08-17 - Improvement: Add upstream README.md file to the FontAwesome library which is shipped with this plugin.
* 2020-08-17 - Improvement: Include local library in settings.php only if it's really needed.
* 2020-08-17 - Improvement: Add capability check to the block's iframe content.

### v3.8-r1

* 2020-07-26 - Improvement: Update Travis CI configuration to use moodle-plugin-ci from Moodle HQ.
* 2020-07-26 - Release: Add final documentation PDF files.
* 2020-06-04 - Release: Add updated documentation PDF files.
* 2020-05-22 - Cleanup: Remove admin setting to add an additional class to the block if surveys exist. This was done as disabling the setting does not really give any benefits anymore due to the fact that the same code was used by other features of this plugin as well.
* 2020-05-22 - Feature: Add admin setting to offer the enlarged list view even if there aren't any open surveys.
* 2020-05-21 - Improvement: Add note when expert settings are processed.
* 2020-05-21 - Improvement: Improve the height of the iFrame when there aren't any surveys and when there are surveys.
* 2020-05-12 - Feature: Add admin setting to show a spinner icon while the list of open surveys is being loaded from evasys.
* 2020-01-17 - Improvement: Update Travis CI configuration from upstream.
* 2020-01-16 - Release: Update README.md section about supported themes and added Classic which is part of Moodle core since Moodle 3.7.
* 2020-01-16 - Bugfix: Due to MDL-65936, it is not possible anymore to include FontAwesome with pure CSS (i.e. without SCSS) from Moodle 3.8 on. Thus, we have to ship our own packaged version of FontAwesome for the show_surveys.php iFrame unfortunately.
* 2020-01-15 - Release: Raise Moodle Core versions which are tested by Travis for the upcoming release.
* 2020-01-14 - Improvement: Add Behat tests for automated testing. However, these need a working evasys backend which has to be setup separately.
* 2020-01-09 - Improvement: Raise the SOAP API Version from 51 to 61 to improve the SOAP survey result display for users who do not have and never had any surveys in evasys.
* 2020-01-09 - Release: Raise required Moodle core version to 3.5 as this is the oldest currently supported core version.
* 2019-10-05 - Cleanup: Move the contents of lib.php to locallib.php to slightly improve the performance of the plugin.
* 2019-10-01 - Improvement: Improve the look and feel of the block in compact mode (LTI + SOAP) and in detailed mode (SOAP).
* 2019-09-27 - Feature: Add theme name as body class to iframe.
* 2019-09-26 - Feature: Add admin setting to add an additional class to the block if surveys exist.
* 2019-09-23 - Feature: Add admin setting to configure the pop-up title and content including support of multilang text.
* 2019-03-17 - Cleanup: Remove deprecated function config_save().
* 2019-03-16 - Cleanup: Remove legacy CSS file, move constants to lib.php.
* 2019-03-16 - Improvement: Travis CI: Output warnings for codechecker but do not fail the build.
* 2019-03-16 - Cleanup: Add missing require_login check in show_surveys.php.
* 2019-03-16 - Cleanup: Fix invalid use of curl.
* 2019-03-16 - Bugfix: In SOAP mode, the list of surveys CSS rules for fonts in iframe were not applied.
* 2019-03-09 - Improvement: Improve and amend README.md.
* 2019-03-05 - Improvement: Ship german documentation file with the plugin.
* 2019-02-21 - Improvement: Add Travis CI support.
* 2019-02-20 - Cleanup: Allow all page formats that make sense.
* 2019-02-20 - Cleanup: Remove unneeded db/upgrade.php.
* 2019-02-20 - Improvement: Add missing Privacy API support.
* 2019-02-20 - Cleanup: Restructure settings page and language pack.
* 2019-02-18 - Cleanup: Remove unused support for LTI consumer key and LTI course context.
* 2019-02-18 - Cleanup: Fix plugin file tree and fix coding style. 
* 2019-02-18 - Bugfix: Correct handling of connection timeouts to evasys.

### v2.1

* 2018-09-10 - Feature: Add admin setting for adding additional CSS which will be added to the iframe.
* 2018-09-10 - Improvement: When connecting to evasys via SOAP, reload the survey list everytime the block is shown instead of only when the user logs in.
* 2018-09-10 - Feature: Add admin setting for hiding the block if no surveys are available.
* 2018-09-10 - Feature: Add admin setting for showing the survey list in a compact mode.

### Changes up to v2.0

Earlier changes to this plugin were not documented individually.
