=== Cartdock - Sticky Add to Cart for WooCommerce ===
Contributors: motylanogha
Tags: sticky add to cart, sticky bar, add to cart, woocommerce sticky bar, product page
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.1.20
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Keep Add to cart within reach on long product pages, on mobile and desktop, with a slim bar that slides in as shoppers scroll.

== Description ==

Cartdock adds a slim sticky add-to-cart bar to the bottom of your WooCommerce
single product pages. It stays hidden until the shopper scrolls past the main
add-to-cart button, then slides into view showing the product title, price and a
buy button, so the add-to-cart control is still reachable on long pages.

On variable products the bar follows the native variations form. As the shopper
picks options, the price and the buy button update to match the selected variation, and the button
disables itself when the chosen variation is out of stock. Cartdock does not load its own copy of jQuery; it listens to
the variation events WooCommerce already fires.

The bar is positioned with CSS `position: fixed` and starts hidden, so it sits
outside the document flow and does not push other content around or cause
layout shift when it appears.

To read the code, report a bug or suggest a change, the repository is at
[github.com/wppoland/cartdock](https://github.com/wppoland/cartdock).

= Documentation and links =

* **Documentation**: [plogins.com/cartdock/docs/](https://plogins.com/cartdock/docs/)
* **Plugin page**: [plogins.com/cartdock/](https://plogins.com/cartdock/)
* **Source code**: [github.com/wppoland/cartdock](https://github.com/wppoland/cartdock)
* **Bug reports and feature requests**: [github.com/wppoland/cartdock/issues](https://github.com/wppoland/cartdock/issues)
* **Cartdock Pro**: [plogins.com/cartdock-pro/](https://plogins.com/cartdock-pro/)


= Features =

* Sticky add-to-cart bar on single product pages, revealed once the shopper scrolls past the main button.
* Scroll threshold you set in pixels (0 to 5000), so you decide how far down the bar kicks in.
* Shows a small product thumbnail, the title, the price and a buy button. The thumbnail is hidden on screens 360px wide and narrower.
* The bar's Add to cart sends the quantity chosen in the product form, kept within that field's minimum, maximum and step.
* On variable products the price tracks the variation the shopper has selected, and the button disables itself if that variation is out of stock.
* Marked up as an ARIA region with a visible focus state and screen-reader label.
* Honours prefers-reduced-motion and has a dark-mode style.
* The bar is fixed to the viewport and starts hidden, so it does not cause layout shift.
* Ships with a POT file for translation, and deleting the plugin removes the options it stores (the settings stay while Cartdock Pro is installed).
* Declares HPOS and cart/checkout blocks compatibility.

= Works with other Plogins plugins =

* [Swift - Buy Now Button for WooCommerce](https://plogins.com/plogins-swift/) - with Swift active, tick "Show the Swift Buy Now button in the sticky bar" under Ecosystem integrations and the sticky bar shows Swift's Buy Now button next to Add to cart on simple products.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Cartdock Pro ==

Cartdock Pro is a separate paid plugin that extends Cartdock.

Included in Cartdock:

* Sticky add-to-cart bar
* Scroll threshold in pixels
* Title, price and button
* Variation-aware
* Dark mode and reduced-motion

Cartdock Pro adds:

* Custom bar button colour and label
* Placement rules
* Campaign scheduling
* Conversion analytics

The free edition is not a trial and its features stay available without a time limit.

* **Cartdock Pro** - [plogins.com/cartdock-pro/](https://plogins.com/cartdock-pro/)
* **Compare editions and pricing** - [plogins.com/cartdock-pro/pricing/](https://plogins.com/cartdock-pro/pricing/)
* **PRO documentation** - [plogins.com/cartdock-pro/docs/](https://plogins.com/cartdock-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/cartdock`, or install via Plugins > Add New.
2. Activate it. WooCommerce must be active.
3. Go to **WooCommerce > Cartdock** to enable the bar and set the scroll threshold.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. Cartdock only runs when WooCommerce is active.

= Does it work with variable products? =

Yes. The bar mirrors WooCommerce's native variations form: pick options on the
page and the bar's price and buy button update to match; the button disables itself
if the selected variation is out of stock.

= Will it slow my product pages down or shift the layout? =

No. The stylesheet and script load only on single product pages, the script is
deferred, and the bar is fixed to the viewport and hidden until it is needed.
Because it starts outside the document flow, showing it does not shift the page.

= Can I change when the bar appears? =

Yes. Set the scroll threshold in pixels under **WooCommerce > Cartdock** (0-5000).

= Does it work on simple products? =

Yes. On simple products the bar shows the title, price and add-to-cart button. On variable products it tracks the selected variation.


= Does it work with Swift? =

Yes. With Swift active, tick "Show the Swift Buy Now button in the sticky bar" under WooCommerce > Cartdock, Ecosystem integrations. Simple products then get Swift's Buy Now button in the bar next to Add to cart; variable products do not show it. Add to cart in the bar still only adds to the cart.

= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. The sticky add-to-cart bar on a product page.
2. The Cartdock settings screen under WooCommerce.
3. The same bar on a phone, pinned to the bottom of the screen.
4. The bar on a 390px phone, with the product thumbnail, title, price and Add to cart.
5. With 3 in the product's quantity field, the bar's Add to cart adds three.

== External Services ==

Cartdock does not connect to any external services. It sends no data off your site
and loads nothing from a third-party CDN; its stylesheet and script (`assets/css/anchor.css`
and `assets/js/anchor.js`) are served from your own install, and the front-end script reads
only a small `anchorConfig` object (the scroll threshold) that WordPress prints inline.

All of Cartdock's data stays in your database: it stores two autoloaded-off options,
`anchor_settings` (the enable toggle and scroll threshold) and `anchor_db_version`,
and keeps no per-product data. Deleting the plugin removes both options, except that `anchor_settings` stays while Cartdock Pro is on disk, because Pro keeps its own settings there; whichever plugin is deleted last removes it.
Cartdock sends no email and makes no HTTP requests of its own.

== Translations ==

Cartdock is fully translatable and ships the `cartdock.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Cartdock stores two options and an admin notice dismissal in your WordPress database; it sets no cookies and sends no data off-site.

Full details: [plogins.com/cartdock/privacy/](https://plogins.com/cartdock/privacy/)

== Changelog ==

= 1.1.20 =
* Fixed: the readme said deleting the plugin always removes both options; the bar settings stay while Cartdock Pro is installed.


= 1.1.19 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.18 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.1.17 =
* The PRO notice on the settings screen describes each PRO feature the way the PRO plugin ships it.

= 1.1.16 =
* Plugins list shows a shortcut to the settings screen.

= 1.1.15 =
* Uninstall no longer loads a WordPress core file itself; WordPress has already loaded it when it runs the uninstall.

= 1.1.14 =
* Changed: the bar's light or dark look follows the theme's color scheme instead of the visitor's operating system, so it stays light on light themes and goes dark on dark themes; older browsers keep the previous behaviour.

= 1.1.13 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one. Settings an installed add-on shares are still kept on every site.

= 1.1.12 =
* Fixed: deleting the plugin keeps the bar settings while an add-on that stores its own settings there is still installed; whichever is deleted last removes them.

= 1.1.11 =
* The Swift line under Ecosystem integrations links to the plugin search on the Add Plugins screen when Swift is not installed.

= 1.1.10 =
* Added: with Swift - Buy Now Button for WooCommerce active, the sticky bar shows the Buy Now button next to Add to cart on simple products. It can be switched off under Settings, Ecosystem integrations.

= 1.1.9 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.8 =
* The Upgrade to PRO links open the pricing page in the admin's language where plogins.com has one, and tell plogins.com which plugin the visit came from (utm_source, utm_medium and utm_campaign in the link). Nothing is sent from your site.
* Readme: the PRO section lists what the free plugin includes and what the paid edition adds as two lists, which WordPress.org can display (it does not display tables).

= 1.1.7 =
* Readme only: a PRO section with links to the paid edition.

= 1.1.6 =
* New: the bar's Add to cart sends the quantity chosen in the product form, kept within that field's minimum, maximum and step. It always added one before.
* New: a small product thumbnail sits before the title in the bar. It is hidden on very narrow screens.

= 1.1.5 =
* Fixed: on a variable product the bar's Add to cart now sends the shopper's chosen attributes. A variation set to "Any" value of an attribute was refused with "<attribute> is a required field".
* Fixed: before a variation is chosen the bar shows only Choose options. The disabled Add to cart showed beside it, and on themes such as Storefront Choose options also stayed visible after a variation was picked.
* Fixed: a negative scroll threshold is saved as 0 instead of being turned into a positive number.

= 1.1.4 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.3 =
* The bar template is included directly instead of through an output buffer and extract(); nothing visible changes.

= 1.1.2 =
* Renamed to Cartdock, a plain English name in place of the Esperanto one. The text domain and the plugin folder follow the name; the stored settings, the anchor_settings option and every hook are unchanged.

= 1.1.1 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.1.0 =
* Renamed to Ankro. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Ankro is Esperanto for anchor. The text domain follows the name; the stored settings, the anchor_settings option and every hook are unchanged.

= 1.0.12 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.11 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.10 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.9 =
* Renamed to Plogins Anchor - Sticky Add to Cart for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.8 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.7 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.6 =
* The scroll threshold now works the way the settings screen describes it: a higher number keeps the bar hidden longer, a lower number brings it in sooner. Until now raising it made the bar appear earlier, not later.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.3 =
* Renamed to Plogins Anchor for WooCommerce for a more distinctive plugin name.

= 0.1.2 =
* Add `anchor/bar_rendered` action and `anchor:bar-visible` front-end event for PRO analytics.

= 0.1.1 =
* `anchor/bar_visible` filter so PRO and custom code can hide the bar per product without loading assets.

= 0.1.0 =
* Initial release: a sticky add-to-cart bar on single product pages, revealed on scroll, with a configurable scroll threshold and variation-aware price/availability sync.
