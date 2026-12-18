=== TopTips ===
Contributors: routetoweb
Donate link: https://buy.stripe.com/dR64h62hs0XT55S6oo
Tags: tips
Requires at least: 4.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Create your own category-controlled Top Tips to display alongside related posts.

== Description ==
Create your own 'Top Tips' to display next to relevant posts.
Display a randomly selected tip from the same category as the current post. You can also select specific tips or categories using shortcode attributes. Optionally add a link to a related page or post.


== Installation ==

=== From within WordPress ===
1. Visit Plugins -> Add New
1. Search for 'Top Tips'
1. Activate Top Tips from your Plugins page

=== Manually ===

1. Upload the directory `top-tips` to the `/wp-content/plugins/` directory.
1. Activate the plugin through the 'Plugins' menu in WordPress.
1. Set the colours and icon via Top Tips > Top Tips Settings.
1. Create some new top tips and assign them to one or more categories.
1. Add the shortcode [top-tips] to your posts or in a template file `<?php echo do_shortcode('[top-tips]'); ?>`.
1. By default, assign the post and Top Tip to at least one matching category. This is not required when selecting tips or categories explicitly in the shortcode.

Use `[top-tips id="123"]` for one tip, `[top-tips tipid="123,456"]` for a random choice from specific tips, or `[top-tips cats="1,2"]` for a random tip in the specified category IDs. `tipid` takes precedence over `id`, and specified tips take precedence over categories. Tips are not displayed on the homepage or non-singular pages.

== Frequently Asked Questions ==

= How to uninstall the plugin? =
Deactivate and delete the plugin. Tips and settings are preserved by default. To permanently delete them when the plugin is deleted, enable the option under Top Tips Settings first. On multisite, this choice is made separately on each site.

== Screenshots ==
1. All Top Tips.
2. Add New Top Tip.
3. Edit Category.
4. Top Tips Settings.
5. Example display.

== Changelog ==
= 1.0.0 =
* Fix related links and preserve links saved by earlier versions.
* Improve settings validation, shortcode selection and PHP compatibility.
* Add an opt-in setting for permanently deleting tips and settings on uninstall.

= 0.0.1 =
* submitted version 2024/01/10
= 0.0.2 =
* submitted version 2024/02/08
= 0.0.3 =
* submitted version 2024/03/10
= 0.0.4 =
* submitted version 2024/03/25
= 0.0.5 =
* submitted version 2024/04/07
* Initial Live version

== Upgrade Notice ==
= 1.0.0 =
Tips and settings are now preserved on uninstall unless deletion is enabled in Top Tips Settings.