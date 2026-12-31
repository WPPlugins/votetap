=== VoteTap ===
Contributors: djmladenjanjusevic
Donate link: https://paypal.me/mladenjanjusevic
Tags: like, dislike, voting, feedback, reactions
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add like and dislike buttons to posts, pages and comments. Choose from six styles and keep votes in your own WordPress database.

== Description ==

Some readers have an opinion but only a second to share it. VoteTap gives them two thumbs to choose from, right below your post. They can leave feedback without writing a comment.

Activate VoteTap and open a published post. The Signature buttons are already there. By default, anyone can vote, switch sides or tap the same thumb again to take back a vote. There is no external account to create or API key to enter.

**Choose a style for each part of your site**

* **Signature** pairs both thumbs in one compact button group.
* **With labels** lets you write your own text for each choice.
* **Minimal** keeps the focus on the discussion with small, simple icons.
* **Vote ratio** shows the percentage of positive votes between the two thumbs.
* **Keys** gives each thumb the look and feel of a raised key.
* **Helpfulness** asks a yes or no question and shows the percentage of voters who made the same choice.

For example, keep Signature below your articles, use Minimal on comments and ask "Was this helpful?" at the end of a support page. Each item has its own vote count.

**Try it before you save**

Open Settings > VoteTap. Test a vote in the live preview, switch to a phone layout or try a dark background. Preview votes stay in the preview. Adjust the size, animation and visibility of the counts, then save your changes.

Use Placement to turn voting on for pages or comments and choose a position and alignment for each content type. Use Voting to require sign-in or to control whether readers can change or remove their votes.

**Your site stores the votes**

VoteTap saves votes in your WordPress database. The plugin loads its fonts and scripts locally. All six styles are free.

== Installation ==

1. In WordPress, go to Plugins > Add Plugin and search for VoteTap. If you have the ZIP file, choose Upload Plugin instead.
2. Select Install Now, then activate VoteTap.
3. Open a published post on your site. Look below the content for the two thumbs.
4. Go to Settings > VoteTap to customize the buttons. Select Save changes and clear any page cache.

For a multisite network, activate separately on each site.

== Frequently Asked Questions ==

= Why do I see buttons on posts but not on pages or comments? =

Only posts are enabled on a new installation. Open Settings > VoteTap > Placement, select Pages or Comments, turn voting on and save. Comment voting applies to approved comments on individual posts and pages.

= Can I hide the counts until someone votes? =

Yes. In Appearance, set Votes to After voting. Choose Hide to keep numeric totals hidden. Helpfulness uses a question and an agreement percentage instead of two counts.

= Does VoteTap work with a page cache? =

VoteTap loads vote totals and the current selection separately from the page HTML. Clear your page and script caches after updating the plugin or changing settings. Allow same-site requests to WordPress admin-ajax.php.

= Why are the buttons missing? =

Open an individual published post or page with voting enabled. VoteTap skips archive lists, feeds and custom post types. Check that JavaScript is enabled and your theme or page builder runs the WordPress content or comment text filters. If the article requires a password, unlock it first.

= Can I translate VoteTap? =

Yes. VoteTap uses English by default. You can contribute translations on [translate.wordpress.org](https://translate.wordpress.org/).

= What information is stored? =

Votes stay in the current site's votetap_votes table, using the site's table prefix. Each row holds the item type, item ID, voter reference and current vote. Signed-in votes use the WordPress user ID.

When a guest first tries to vote, VoteTap sets a first-party HttpOnly cookie named votetap_guest_ followed by the site ID. It lasts one year. The vote stores a hash of the random identifier. Clearing the cookie does not erase the stored vote. VoteTap does not store IP addresses or send votes to other services. Review your site's privacy notice when allowing guest voting.

= Does this prevent multiple votes? =

Each account or guest identifier has one current vote per item. A visitor can use a different browser or clear cookies to obtain a new guest identifier. Guest votes and account votes are separate. Use signed-in voting when stronger identification matters.

= Does VoteTap work with a Load more comments button? =

Yes. With comment voting enabled, VoteTap detects newly inserted comment markup on the current post or page. It supports the VoteTap placeholder from the WordPress comment text filter and standard WordPress comment IDs with a comment-content or wp-block-comment-content container. Custom comment systems with different markup or comments inside an iframe may need integration.

= Is a donation required? =

No. All six styles and every setting are free. The optional support links in the WordPress admin open PayPal in a new tab. VoteTap does not contact PayPal on page load or when someone votes.

= What happens when I remove the plugin? =

Deactivating VoteTap always keeps votes and settings. From version 1.0.4, deleting the plugin through WordPress also keeps them in the same site's database by default, including the voter references described above. Reinstall and activate VoteTap on that site to use them again.

For permanent removal, go to Settings > VoteTap > Data management, enable "Delete all data on uninstall" and save changes before deactivating and deleting the plugin. Saving the setting alone does not erase data. On multisite, each site has its own choice.

VoteTap must be active for the WordPress personal data export and erasure tools to handle signed-in votes and for permanent content deletion to remove associated votes. If you kept the data, reinstall and activate VoteTap to use these tools or change the removal setting.

== Credits ==

VoteTap is distributed under GPL-2.0-or-later. The bundled [Figtree](https://github.com/erikdkennedy/figtree) and [Outfit](https://github.com/Outfitio/Outfit-Fonts) fonts use the SIL Open Font License 1.1. See assets/fonts for the license texts.

== Screenshots ==

1. Signature buttons below a travel story. A check mark shows the reader's vote.
2. Compare all six styles in Appearance and try a vote in the live preview.
3. Give comments their own button style and position in Placement.
4. Readers can vote on each comment separately with the Minimal style.
5. Choose who can vote and whether readers can change or remove a vote.
6. Preview the Helpfulness question on a phone with a dark background.

== Changelog ==

= 1.0.6 =
* Require a valid nonce in the POST body before saving settings, creating a guest cookie or recording a vote.
* Use WordPress language packs for translations. Existing votes, settings and custom labels are preserved.

= 1.0.5 =
* Show voting buttons when a theme loads more comments without refreshing the page, including the first comment in an empty discussion.
* Keep duplicate views of a comment in sync and load new vote totals in batches.

= 1.0.4 =
* Keep votes and settings by default when deleting VoteTap. Add a per-site option to permanently remove them on uninstall.
* Place the optional coffee link below the settings tabs and update privacy guidance.
* Fix the percentage format in the Helpfulness message after voting.

= 1.0.3 =
* Cache public vote counts for up to 30 seconds on sites with a persistent object cache. Changes invalidate these counts. Personal selections and privacy exports are read directly.
* Use the WordPress table creation helper and a shared cleanup path for withdrawn votes, deleted content and privacy erasure.

= 1.0.2 =
* Use the WordPress.org update channel and automatic translation loading on WordPress 6.8 and later.
* Update request handling and batch vote queries without changing existing vote data.
* Improve the contrast of the user selector in the voting preview.

= 1.0.1 =
* Give the selected vote indicator room to display in themes that clip widget content.
* Add optional PayPal support links in VoteTap settings and the Plugins list.

= 1.0.0 =
* Initial release with six styles, an interactive settings preview, per-content placement and localized voting.

== Upgrade Notice ==

= 1.0.6 =
Update VoteTap to improve request validation. Your existing votes and settings are preserved.

= 1.0.5 =
Update in place to enable voting on dynamically loaded comments. Clear page and script caches after updating.

= 1.0.4 =
Replace the previous version without deleting it first. Votes and settings now survive uninstall by default. Review Data management to change this.

= 1.0.3 =
Install over the existing version to keep votes and settings. No data migration is needed.

= 1.0.2 =
Install over the test version to keep your settings and votes. Clear any full-page cache after upgrading.
