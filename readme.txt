=== Conditional Fields for Contact Form 7 ===
Contributors: Jules Colle
Donate link: https://shop.bdwm.be/contact-form-7-conditional-fields-pro/
Author: Jules Colle
Website: http://bdwm.be
Tags: contact form 7, forms, form, conditional fields, conditional logic
Requires at least: 5.9
Tested up to: 7.2
Stable tag: 2.8.10
Requires PHP: 7.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Adds conditional logic to Contact Form 7.

== Description ==

This plugin adds conditional logic to [Contact Form 7](https://wordpress.org/plugins/contact-form-7/).

If you edit your CF7 form, you will see an additional tag called "Conditional fields Group". Everything you put between the start and end tag will be hidden by default.
After you have added the field group(s), go to the "Conditional fields" tab to create one or more conditions that will make the group(s) appear.

Conditional Fields for Contact Form 7 is an independent plugin. This plugin is not affiliated with or endorsed by the developers of Contact Form 7.

= How to use it =

[Follow this tutorial](https://conditional-fields-cf7.bdwm.be/conditional-fields-for-contact-form-7-tutorial/)

== Main features ==

= Support for required fields =

Required fields inside hidden groups will never trigger validation errors.

= Hide/show info in emails based on what groups are visible =

Conditional groups can now be added to the emails as well.
Just wrap the content with `[group-name] ... [/group-name]` tags.
To show content only when a group is hidden, invert the tag with an exclamation mark: `[!group-name] ... [/!group-name]`.

= Groups can be nested =
Groups can be nested, both in the form and in the email

Example form:
`
[group group-1]
  [group group-inside-1]
    ...
  [/group]
[/group]`

Example email:
`
[group-1]
  [group-inside-1]
    ...
  [/group-inside-1]
[/group-1]`

= Advanced =

Advanced users can code up the conditions as plain text instead of using the select boxes, using the Text View.

== Need more power? ==

Just like WordPress, the power of Contact Form 7 lies in its [rich eco-system of extensions](https://conditional-fields-cf7.bdwm.be/list-of-all-contact-form-7-extensions/) that build on top of it. However, it can be difficult to find a set of complex extensions that work well together.

That's why I created Conditional Fields Pro. It adds some powerful features to Contact form 7 and guarantees that everything will run smoothly with Conditional Fields.

Pro features include:

* Repeatable fields (repeaters)
* Forms with multiple steps (multistep)
* Calculated fields
* Advanced conditions with JavaScript functions
* Multiple file upload

[Get the PRO version of Conditional Fields for Contact Form 7!](https://conditional-fields-cf7.bdwm.be/contact-form-7-conditional-fields-pro/)

== Installation ==

Please follow the [standard installation procedure for WordPress plugins](http://codex.wordpress.org/Managing_Plugins#Installing_Plugins).

Follow [this tutorial](https://conditional-fields-cf7.bdwm.be/conditional-fields-for-contact-form-7-tutorial/) if you are not sure how to use the plugin.

== Frequently Asked Questions ==

= Email message is not showing the correct values / Wrong values are submitted =

<strong>All field names should be unique</strong>

Even though your fields might never show up at the same time, it is still important to realize that WPCF7CF will not remove the fields, it merely hides them. So all fields will be submitted when the form is sent. Because of this no two fields can have the same name.

Incorrect form (2 input elements having the same name "a"):
`
[group group-1][select a "1" "2" "3"][/group]
[group group-2][select a "1" "2" "3"][/group]
`

Correct form (all groups and fields have unique names):
`
[group group-1][select a "1" "2" "3"][/group]
[group group-2][select b "1" "2" "3"][/group]
`

= All my groups show up all the time and never get hidden. =

<strong>Reason #1: JavaScript error</strong>
Check your browser console (F12) for any JavaScript errors. WPCF7CF loads its scripts at the bottom of the HTML page, so if some JavaScript error gets triggered before that, the code will not be executed in most browsers.
Before reaching out to the support forum try to determine which plugin or theme is causing the problem, by gradually disabling plugins and changing the theme.

<strong>Reason #2: wp_footer() isn't loaded</strong>
Check if your theme is calling the `wp_footer()` function. Typically this function will be called in your theme's footer.php file.
The conditional fields javascript code is loaded during wp_footer, so a call to this function is crucial. If there is no such call in your theme, go to your theme's footer.php file and add this code right before the closing `</body>` tag:
`&lt;?php wp_footer(); ?&gt;`

== Screenshots ==

1. Conditional fields in action
2. Defining rules to show/hide groups of input elements in the backend interface

== Upgrade Notice ==

= 2.0 =

Make sure to also update CF7 to the latest version! (Version 2.0 is only compatible with CF7 versions 5.4 and up. Version 1.9.16 is only compatible with CF7 version 5.3.*)

= 2.2 =

Make sure to also update CF7 to the latest version! (Version 2.2 is only compatible with CF7 versions 5.6 and up. Version 2.1.6 is only compatible with CF7 version 5.5.*)

= 2.2.10 =

Because of the changes in Contact Form 7 version 5.7 you might need to make some manual changes to your forms and/or to your wp-config.php file. Please check the changelog.

= 2.2.11 =

Reverted autop-fix because it was causing additional errors. Bottom line: Make sure you are on Conditional Fields version 2.2.11 and CF7 version 5.6.4

= 2.8.4 =

Contact Form 7 6.2.4 has a bug: an empty file field fails validation with "You are not allowed to upload files of this type." This needs to be fixed in Contact Form 7: https://github.com/rocklobster-in/contact-form-7/issues/1908

== Changelog ==

= 2.8.10 (2026-12-17) =
* Fix "wpcf7 is not defined" error and broken AJAX submit on sites that disable the Contact Form 7 scripts with `wpcf7_load_js` ([support topic](https://wordpress.org/support/topic/wpcf7-not-defined/)).
* Fix "One or more fields have an error" message without any highlighted field, caused by required fields in nested groups with `disable_on_hide` ([support topic](https://wordpress.org/support/topic/nested-conditions-and-sumbmission-error/)).
* Fix "Proceed to checkout" button becoming clickable again after a successful payment with the Contact Form 7 Stripe integration.
* PRO: Fix the Summary option "Exclude a line from output if all of its mail-tags are blank" not removing lines with only unticked checkboxes or radio buttons.

= 2.8.9 (2026-12-10) =
* Security: Fix a validation bypass where a tampered request could skip Contact Form 7 validation (required fields, file type and size limits, quiz) for fields that are not inside a hidden group. Invalid values and files left in hidden groups are no longer included in the email. Thanks to 0xanarki and kta1kri for the responsible disclosure.
* Escape all admin output and sanitize request data, following the WordPress Plugin Check guidelines.
* PRO: Fix a PHP warning for multistep forms that end with a [step] tag.

= 2.8.8 (2026-11-23) =
* Fully tested with Contact Form 7 version 6.2.6

= 2.8.7 (2026-11-14) =
* Security: Fix stored XSS in the admin conditions editor, where a saved condition value could break out of the text mode textarea. Thanks to Axel Flamcourt for the responsible disclosure.
* PRO: Fix the same issue in the summary template editor.

= 2.8.6 (2026-11-10) =
* Fully tested with Contact Form 7 version 6.2.5
* PRO: Fix a "deprecated" PHP notice from calculated fields on Contact Form 7 6.2.5.

= 2.8.5 (2026-10-29) =
* Fully tested with Contact Form 7 version 6.2.4.1
* Contact Form 7 6.2.4.1 fixes the empty file field bug from 6.2.4 ([contact-form-7#1908](https://github.com/rocklobster-in/contact-form-7/issues/1908)).

= 2.8.4 (2026-10-29) =
* Fully tested with Contact Form 7 version 6.2.4
* PRO: Fix multistep forms and [multifile] fields failing with a PHP error on Contact Form 7 6.2.4.
* Known issue in Contact Form 7 6.2.4: an empty file field fails validation with "You are not allowed to upload files of this type." This needs to be fixed in Contact Form 7 ([contact-form-7#1908](https://github.com/rocklobster-in/contact-form-7/issues/1908)).

= 2.8.3 (2026-10-21) =
* Fully tested with Contact Form 7 version 6.2.3

= 2.8.2 (2026-10-11) =
* Fully tested with Contact Form 7 version 6.2.2

= 2.8.1 (2026-10-08) =
* Fully tested with Contact Form 7 version 6.2.1
* Fix false "Please fill out this field." errors appearing on fields in a group that was hidden while another field was changed ([support topic](https://wordpress.org/support/topic/false-validation-error/)).

= 2.8 (2026-10-06) =
* Fully tested with Contact Form 7 version 6.2
* Fix the Conditional Fields settings page missing from the Contact menu with Contact Form 7 6.2.
* Fix required file fields being ignored when the form contains a hidden group. Contact Form 7 6.2 validates file fields together with the other fields, and their errors were dropped.
* PRO: Fix [file] fields not being validated (required, size, file type) when going to the next step of a multistep form with Contact Form 7 6.2.
* PRO: Fix an empty required [multifile] field not blocking the submission when the form also has a file field inside a hidden group.

= 2.7.13 (2026-08-17) =
* Fully tested with Contact Form 7 version 6.1.7

= 2.7.12 (2026-08-14) =
* Fix the "deactivate the free plugin" admin notice rendering a second opening link tag instead of closing the first one. Make  the "Group name" label in the group tag generator translatable. Thanks [alexclassroom](https://github.com/pwkip/contact-form-7-conditional-fields/pull/132)!
* Fix the `wpcf7_feedback_response` filter being registered with its priority and argument count swapped. Thanks [szepeviktor](https://github.com/pwkip/contact-form-7-conditional-fields/pull/122)!
* Declare `Requires at least` and `Requires PHP` in the plugin header so WordPress can check them on activation. Thanks [IanDelMar](https://github.com/pwkip/contact-form-7-conditional-fields/pull/119)!
* Raise the minimum WordPress version to 5.9.

= 2.7.11 (2026-08-14) =
* Fix a typo in description variable ([#138](https://github.com/pwkip/contact-form-7-conditional-fields/issues/138)).
* Fix various spelling errors in code comments and the readme.

= 2.7.10 (2026-07-07) =
* Add support for `[_format_my-date "d/m/Y"]` and `[_raw_my-field]` mail-tags in the Summary field ([#117](https://github.com/pwkip/contact-form-7-conditional-fields/issues/117)).
* Add a "Exclude a line from output if all of its mail-tags are blank" option to the Summary field, matching the same option for the email template ([#135](https://github.com/pwkip/contact-form-7-conditional-fields/issues/135)).
* Confirmed compatibility with Contact Form 7's `[reflection]` and `[output]` tags ([#124](https://github.com/pwkip/contact-form-7-conditional-fields/issues/124)).
* Compare `[date]` fields chronologically with the greater/less than operators, and offer a date-picker for the value in the condition editor ([#60](https://github.com/pwkip/contact-form-7-conditional-fields/issues/60)).
* Make the plugin's admin notices translatable ([#123](https://github.com/pwkip/contact-form-7-conditional-fields/issues/123)).
* PRO: The License key and Regular Expressions settings screen is now translatable, and German, French, Spanish, Italian and Dutch translations are bundled.

= 2.7.9 (2026-07-04) =
* Add inverted group tags in email and summary templates: `[!group-name] ... [/!group-name]` shows its content only when the group is hidden ([#96](https://github.com/pwkip/contact-form-7-conditional-fields/issues/96)).

= 2.7.8 (2026-06-18) =
* Fix submit button being re-enabled when it should stay disabled ([#136](https://github.com/pwkip/contact-form-7-conditional-fields/issues/136)).
* Fix PHP 8 warnings for REST API submissions ([forum topic](https://wordpress.org/support/topic/php-8-x-warnings-on-rest-api-submissions-missing-_post-keys-in-cf7cf-php/)).

= 2.7.7 (2026-06-14) =
* Fix validation errors when a group is hidden ([#137](https://github.com/pwkip/contact-form-7-conditional-fields/issues/137)). Thanks hirasso!

= 2.7.6 (2026-05-28) =
* PRO: Multistep buttons can now be changed per step.

= 2.7.5 (2026-05-20) =
* Tested up to WP 7.0

= 2.7.4 (2026-05-15) =
* Fully tested with Contact Form 7 version 6.1.6

= 2.7.3 (2026-05-03) =
* Security: Fix unauthenticated DoS via repeater `*_count` POST parameter. Thanks to Rahul Karne for the responsible disclosure via VulnCheck.

= 2.7.2 (2026-05-01) =
* PRO: Repeater - new `remove_button:per_entry` option to add a remove button to each entry. (Can also be set globally as the default in settings.)

= 2.7.1 (2026-04-21) =
* PRO: Fix bugs with tg-pane for calculated fields.

= 2.7 (2026-04-20) =
* PRO: Add calculated fields feature.

= 2.6.8 (2026-02-08) =
* Fully tested with Contact Form 7 version 6.1.5

= 2.6.7 (2025-11-30) =
* Fully tested with Contact Form 7 version 6.1.4
* Fully tested up to WP 6.9

= 2.6.6 (2025-11-01) =
* Fix some deprecated notices with PHP 8.4 (Thanks to Mike for reporting the issue with str_getcsv)

= 2.6.5 (2025-10-29) =
* Fully tested with Contact Form 7 version 6.1.3
* Reduce jQuery dependency

= 2.6.4 (2025-09-30) =
* Fully tested with Contact Form 7 version 6.1.2

= 2.6.3 (2025-08-05) =
* Fully tested with Contact Form 7 version 6.1.1

= 2.6.2 (2025-07-14) =
* Fix togglebutton problem in 2.6.1

= 2.6.1 (2025-07-13) =
* Fix problem with some versions of jQuery.

= 2.6 (2025-06-26) =
* Fully tested with Contact Form 7 version 6.1
* Add support for [SWV](https://contactform7.com/schema-woven-validation/)
* always wait until groups are updated before submitting the form
* Disable submit buttons while the form is submitting

= 2.5.14 (2025-06-14) =
* Bug fix: Allow multiple class names for group tags [#129](https://github.com/pwkip/contact-form-7-conditional-fields/issues/129)

= 2.5.13 (2025-06-13) =
* Improve backend mailbox validation.

= 2.5.12 (2025-06-07) =
* Bug fix: Make sure legacy forms (created before version 1.4) can be edited.
* Bug fix: Validation Issue with CF7 file upload within multistep form [#128](https://github.com/pwkip/contact-form-7-conditional-fields/issues/128) - Thanks to Sebastian Blasius from [huishu-agentur.de](https://huishu-agentur.de) for the fix!

= 2.5.11 (2025-04-10) =
* Fully tested with Contact Form 7 version 6.0.6
* Tested up to WP 6.8

= 2.5.10 (2025-03-11) =
* Fully tested with Contact Form 7 version 6.0.5

= 2.5.9 (2025-02-18) =
* Fully tested with Contact Form 7 version 6.0.4

= 2.5.8 (2025-02-11) =
* Enable regular expressions again in the free version.
* Temporarily add contact-form-7-conditional-fields.php file again and point it to the new file. This is to prevent users from getting a fatal error when updating from version 2.5.4. This file will be removed again in a future update.

= 2.5.7 (2025-01-14) =
* Fully tested with Contact Form 7 version 6.0.3

= 2.5.6 (2024-12-23) =
* Fully tested with Contact Form 7 version 6.0.2

= 2.5.5 (2024-12-20) =
* FREE: Rename plugin folder and main file from contact-form-7-conditional-fields/contact-form-7-conditional-fields to conditional-fields
* PRO: Rename plugin folder and main file from contact-form-7-conditional-fields-pro to conditional-fields-pro/conditional-fields.php

= 2.5.4 (2024-12-05) =
* Remove some code in the free plugin that was only needed for the PRO version.

= 2.5.3 (2024-12-04) =
* Fix form-tag generator button. Now you can insert [group] tags again with the new CF7 form-tag generator. Renamed the button to "Conditional group".

= 2.5.2 (2024-11-27) =
* Fully tested with Contact Form 7 version 6.0.1
* Tested up to WP 6.7

= 2.5.1 (2024-11-03) =
* Temporarily remove Conditional Fields buttons to prevent conflicts with CF7 6.0. This means you need to enter the [group] tags manually and can't insert them with the form-tag generator buttons anymore. We are looking into a fix.
* Fully tested with Contact Form 7 version 6.0

= 2.5 (2024-10-22) =
* Add Plugin Dependency for CF7 in plugin header
* fix deprecated warning dynamic property creation
* fix Using ${var} in strings is deprecated
* Fix XSS vulnerability in admin settings page. Thanks to [Patchstack](patchstack.com) for reporting this issue.
* PRO: Fix: [response] tag doesn't work properly in multistep [#127](https://github.com/pwkip/contact-form-7-conditional-fields/issues/127)
* PRO: Add support for checkbox free_text option in summary field [#126](https://github.com/pwkip/contact-form-7-conditional-fields/issues/126)
* PRO: Fix: [multifile] allows uploading of filetype that is not specified in allowed filetypes [#103](https://github.com/pwkip/contact-form-7-conditional-fields/issues/103)

= 2.4.15 (2024-07-27) =
* Fully tested with Contact Form 7 version 5.9.8

= 2.4.14 (2024-07-18) =
* Fix medium security problem (CVSS 4.3). Thanks to Wordfence for reporting this issue.
* Fully tested with Contact Form 7 version 5.9.7
* Tested up to WP 6.6

= 2.4.13 (2024-06-29) =
* Fully tested with Contact Form 7 version 5.9.6

= 2.4.12 (2024-05-25) =
* Fully tested with Contact Form 7 version 5.9.5

= 2.4.11 (2024-05-12) =
* PRO: multistep - Disable next button and prevent submitting while step is being validated.
* Fully tested with Contact Form 7 version 5.9.4

= 2.4.10 (2024-03-30) =
* Fix crappy release

= 2.4.9 (2024-03-30) =
* Fully tested with Contact Form 7 version 5.9.3

= 2.4.8 (2024-03-14) =
* Fully tested with Contact Form 7 version 5.9.2

= 2.4.7 (2024-02-13) =
* Fully tested with Contact Form 7 version 5.8.7

= 2.4.6 (2024-01-15) =
* Fully tested with Contact Form 7 version 5.8.6

= 2.4.5 (2023-12-19) =
* Fix bug with Multistep validation. Caused by cf7cf script not depending on cf7 script.
* Fully tested with Contact Form 7 version 5.8.5

= 2.4.4 (2023-12-10) =
* Fully tested with Contact Form 7 version 5.8.4

= 2.4.3 (2023-11-23) =
* Tested up to WP 6.4

= 2.4.2 (2023-11-22) =
* Prevent "CF7 needs to be installed" notice from being dismissable. (This notice is only shown to users with the update_plugins capability)
* Add nonce for dismissing other notices, so bad people who are stealing your session can't dismiss your precious CF7CF related notices on your behalf anymore. Hopefully now the people of Patchstack will be happy and stop marking this plugin as vulnerable.
* Tested up to WP 6.3
* Remove some unused constants

= 2.4.1 (2023-11-16) =
* Patch minor access-control vulnerability reported by [patchstack](https://patchstack.com/database/vulnerability/cf7-conditional-fields/wordpress-conditional-fields-for-contact-form-7-plugin-2-4-broken-access-control-vulnerability?_a_id=110)
* Fully tested with Contact Form 7 version 5.8.3

= 2.4 (2023-11-13) =
* Removed webpack build. (This might cause JS errors in outdated browsers.)
* Fix admin validator Error. Thanks to [joostdekeijzer](https://github.com/pwkip/contact-form-7-conditional-fields/pull/113)
* Fix some jQuery code. Thanks to [hirasso](https://github.com/pwkip/contact-form-7-conditional-fields/pull/111)

= 2.3.12 (2023-10-27) =
* Fully tested with Contact Form 7 version 5.8.2

= 2.3.11 (2023-10-03) =
* Fully tested with Contact Form 7 version 5.8.1

= 2.3.10 (2023-08-07) =
* Fully tested with Contact Form 7 version 5.8

= 2.3.9 (2023-05-31) =
* Fully tested with Contact Form 7 version 5.7.7

= 2.3.8 (2023-04-23) =
* Fully tested with Contact Form 7 version 5.7.6

= 2.3.7 (2023-04-13) =
* PRO: Fix obscure bug with disable_on_hide. Disabled fields didn't get recognized after calling reset() on the form element or after adding a repeater, causing conditions relying on disabled fields to malfunction.

= 2.3.6 (2023-04-11) =
* Fully tested with WP version 6.2

= 2.3.5 (2023-03-24) =
* Fully tested with Contact Form 7 version 5.7.5.1
* Note: Previously it was possible to add a contact-form shortcode with only the title and not the ID. But since the last update of CF7 this seems to throw an error. Use the official shortcode provided by CF7 to prevent this.

= 2.3.4 (2023-02-19) =
* Fully tested with Contact Form 7 version 5.7.4

= 2.3.3 (2023-01-26) =
* PRO: Fix [summary]. CF7 5.7.3 introduced a tag-check function which [summary] did not pass.
* Fully tested with Contact Form 7 version 5.7.3

= 2.3.2 (2022-12-28) =
* Fully tested with Contact Form 7 version 5.7.2

= 2.3.1 (2022-12-17) =
* PRO: fix problem with line breaks in multistep forms.

= 2.3 (2022-12-16) =
* Fully tested with Contact Form 7 version 5.7.1
* PRO: Changed containing element for repeater and step controls from DIV to P. Otherwise CF7 would create additional P elements. 

= 2.2.11 (2022-12-13) =
* DO NOT UPDATE TO CONTACT FORM VERSION 5.7!! At least wait for version 5.7.1 before updating
* Reverted autop-fix because it was causing additional errors.
* Reverted compatibility declaration to CF7 version 5.6.4

= 2.2.10 (2022-12-11) =
* Fully tested with Contact Form 7 version 5.7 (when WP_DEBUG is false). Note: due to some errors in Contact Form 7 version 5.7 you will need to make sure WP_DEBUG is set to false in your wp-config.php file.
* disable automatic insertion of paragraphs. Recent CF7 updates have changed the autop mechanism, causing too many problems with parsing the HTML code. If you still want to use autop (at your own risk) copy this code to your functions.php file: `add_filter( 'wpcf7_autop_or_not', '__return_true', 41, 0);`. Until further notice Conditional Fields and Conditional Fields for Contact Form 7 will not use the automatic paragraph feature of CF7. Always try to write clean and valid HTML code. [GH issue 85](https://github.com/pwkip/contact-form-7-conditional-fields/issues/85)

= 2.2.9 (2022-10-19) =
* Fully tested with Contact Form 7 version 5.6.4
* Add action hook: [wpcf7cf_step_completed](https://conditional-fields-cf7.bdwm.be/wpcf7cf_step_completed/)

= 2.2.8 (2022-10-14) =
* Fix acceptance field bug

= 2.2.7 (2022-10-14) =
* Remove unwanted whitespace between closing and opening group tags in mail messages.
* Fix problems with acceptance fields [More info](https://conditional-fields-cf7.bdwm.be/acceptance/)
* Redesign of [form tester](https://conditional-fields-cf7.bdwm.be/form-tester/)

= 2.2.6 (2022-09-08) =
* PRO: Fix issues with validation in nested repeaters [GH issue 92](https://github.com/pwkip/contact-form-7-conditional-fields/issues/92)
* Fix error with optional file field in hidden group [GH issue 92](https://github.com/pwkip/contact-form-7-conditional-fields/issues/92)

= 2.2.5 (2022-09-04) =
* PRO: Fix bug with togglebutton

= 2.2.4 (2022-09-01) =
* Fully tested with Contact Form 7 version 5.6.3
* JS code refactoring
* Allow adding class names to group. For example: [group g class:my-class][/group]

= 2.2.3 (2022-08-10) =
* Fully tested with Contact Form 7 version 5.6.2
* [Fix](https://wordpress.org/support/topic/only-textmode-with-smartgrid-plugin/#post-15895061) for smartgrid plugin
* Some code refactoring

= 2.2.2 (2022-08-07) =
* Performance improvements

= 2.2.1 (2022-07-21) =
* Fully tested with Contact Form 7 version 5.6.1

= 2.2 (2022-06-17) =
* Make compatible with Contact Form 7 version 5.6

= 2.1.6 (2022-06-07) =
* Fix bug: text view cleared after making a change to form code when there are more than 50 conditions.

= 2.1.5 (2022-05-22) =
* Fully tested with Contact Form 7 version 5.5.6.1

= 2.1.4 (2022-05-16) =
* It's no longer needed to save the form before adding conditions. Available groups are updated instantaneously after adding/changing them in the form editor.
* Fix problems when group is named "children" [GH issue 74](https://github.com/pwkip/contact-form-7-conditional-fields/issues/74)
* Fix problems with unsaved changes notice [GH issue 91](https://github.com/pwkip/contact-form-7-conditional-fields/issues/91)
* Tested up to WP 6.0

= 2.1.3 (2022-04-18) =
* check for user_cap 'wpcf7_edit_contact_forms' instead of 'wpcf7_edit_contact_form' in several places. Thanks, [@paybox](https://wordpress.org/support/topic/some-notices-appearing-fix-suggested/)!
* PRO multistep: make "Next step" and "Previous step" buttons translatable by third party plugins like wpml and loco translate.
* PRO multistep: show spinner while validating a step.
* PRO Fix additional disable_on_hide bug with multistep [GH issue 87-4](https://github.com/pwkip/contact-form-7-conditional-fields/issues/87)
* Replace all occurrences of text domain 'contact-form-7' with 'cf7-conditional-fields'

= 2.1.2 (2022-02-23) =
* Fully tested with Contact Form 7 version 5.5.6

= 2.1.1 (2022-02-14) =
* Fully tested with Contact Form 7 version 5.5.5
* Make scroll to success message less annoying. [GH Issue 90](https://github.com/pwkip/contact-form-7-conditional-fields/issues/90)
* Add extra check to make sure that scroll to success message only happens when the e-mail is sent. [GH Issue 90](https://github.com/pwkip/contact-form-7-conditional-fields/issues/90)
* PRO: fix disable_on_hide bugs. [GH sssue 87](https://github.com/pwkip/contact-form-7-conditional-fields/issues/87) 

= 2.1 (2022-01-27) =
* Tested up to wp 5.9
* Scroll success message into view after successful form submission. [GH Issue 90](https://github.com/pwkip/contact-form-7-conditional-fields/issues/90)
* Small changes [GH PR 86](https://github.com/pwkip/contact-form-7-conditional-fields/pull/86)
* Make 'change' event bubble up [GH PR 88](https://github.com/pwkip/contact-form-7-conditional-fields/pull/88)

= 2.0.9 (2022-01-20) =
* Fully tested with Contact Form 7 version 5.5.4

= 2.0.8 (2021-11-28) =
* Check how code changes in CF7 related to `wpcf7_contact_form_properties` impact the plugin, and update TODO comments accordingly.
* Fully tested with Contact Form 7 version 5.5.3
* Write additional tests for forms loaded via AJAX
* only show compatibility notices to users with the update_plugins capabilities

= 2.0.7 (2021-10-26) =
* Fully tested with Contact Form 7 version 5.5.2 (and also make the warning message disappear if all plugins are up to date)

= 2.0.6 (2021-10-26) =
* Fully tested with Contact Form 7 version 5.5.2

= 2.0.5 (2021-10-13) =
* Fully tested with Contact Form 7 version 5.5.1

= 2.0.4 (2021-07-19) =
* Fix issue with required file fields
* Fully tested with Contact Form 7 version 5.4.2

= 2.0.3 (2021-05-02) =
* Fully tested with Contact Form 7 version 5.4.1
* (dev note: fixed automated tests)

= 2.0.2 (2021-04-06) =
* Fix bug: third-party required fields not triggering validation. Thanks [@dedotombo](https://wordpress.org/support/topic/bugfix-skip_validation_for_hidden_fields-issue/)!

= 2.0.1 (2021-03-31) =
* Force height:auto on groups. (Fixes regression errors with groups inside repeaters)
* Allow more funky characters as conditional fields values (there was a problem with less than sign <)
* Fix bug with hidden required file and multifile fields causing validation errors
* Implemented extra tests so these errors cannot reoccur in future updates.

= 2.0 (2021-03-29) =
* WARNING! 2.0 requires at least Contact Form 7 version 5.4 to work!
* Make plugin compatible with CF7 5.4
* Modify wpcf7cf_generate_summary function, so it can be used without $_POST
* fix animation when showing group

= Versions 0.1 - 1.9.16 (2020-06-04 - 2021-03-09) =
* [Full changelog](https://conditional-fields-cf7.bdwm.be/changelog/)