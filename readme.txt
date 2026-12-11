=== Doket - Collections Wishlist for WooCommerce ===
Contributors: wpwebelite
Tags: wishlist, collections, woocommerce, save for later, shopping list
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let your customers save products to multiple collections, add personal notes, organize favorites, and share collections with friends and family.

== Description ==

Doket – Collections Wishlist for WooCommerce gives your customers an easy way to save, organize, and manage the products they like, want, plan to purchase later, add personal notes, and share their collections with friends and family.

Unlike a traditional wishlist that keeps everything in one place, Doket allows customers to create multiple collections for different purposes, such as "Gift Ideas", "Home Essentials", "Birthday Wishlist", or "Shopping for Next Month".

An **Add to Collections** button appears on your shop and product pages, allowing customers to save products to an existing collection or create a new one. They can choose product variations, add personal notes explaining why they selected an item, and manage their collections from their account.

Each collection has its own page where customers can browse, edit, add products directly to their cart, and share their collections with others whenever they're ready to purchase.

Each collection has its own shareable page, making it easy to share product selections through a direct link, email, Facebook, X (Twitter), WhatsApp, or Pinterest.

Whether customers are planning future purchases, organizing shopping lists, collecting gift ideas, or sharing product recommendations, Doket makes product discovery and shopping more convenient.

= 🌟 Key Features =
* Create unlimited product collections and organize favorite products.
* Add simple and variable products to collections.
* Add personal notes to individual collection items.
* Customize collections with a cover image and description.
* Customize collection buttons, icons, layouts, sorting, and display settings.
* Edit and manage collections and their products.
* Add individual products or entire collections to the cart.
* Share collections through links, email, and social networks.
* Allow guest users to create collections without registering.
* Display customer collections on the WooCommerce My Account page.
* Browse public collections created by other customers.
* Highlight featured collections using a shortcode.
* Use shortcodes and the WooCommerce Collections block to display collections anywhere on your website.

= 🌟 What you control as the shop owner =

* Choose the page that displays collections, or use the page automatically created when the plugin is activated.
* Allow or restrict guest users from creating collections without registering.
* Customize the Add to Collections button text, style, and icon with a live preview.
* Hide the button or override its text, style, and icon for individual products.
* Set the number of collections displayed per page and the number of columns in the grid.
* Enable a **Load More** button instead of traditional pagination.
* Choose the sorting order for collections and the products inside them.
* Add a subtitle to collection pages using the `{total_price}` and `{total_items}` template tags.
* Enable the TinyMCE editor for collection descriptions.
* Choose which social sharing destinations are available.
* Mark collections as featured and display them anywhere using a shortcode.
* Customize the `view-collection`, `edit-collection`, and `collection-author` URL endpoints.

= ✨ Shortcodes =

Doket provides shortcodes to display collections and collection buttons anywhere on your website.

* `[woo_cll_collections]` - Displays the main collections page, including the view, edit, and manage. Add this shortcode to the page selected in the plugin settings.
* `[woo_cll_my_collections]` - Displays the current customer's collections.
* `[woo_cll_featured_collections]` - Displays collections marked as featured.
* `[woo_cll_add_to_collection]` - Displays an Add to Collections button anywhere on your website.

Doket also includes a **WooCommerce Collections** block for the WordPress block editor and a shortcode button in the classic editor, making it easier to add collections without manually entering shortcode text.

= 🌟 Built to fit WooCommerce =

* All plugin settings are available under **WooCommerce → Settings → Collections**.
* Collection sharing emails use the standard WooCommerce email system and can be managed under **WooCommerce → Settings → Emails**.
* Collection counts are displayed as additional columns on the Products and Users administration screens.
* Templates can be overridden in your theme using `your-theme/woocommerce/woocommerce-collections/`.
* Compatible with WooCommerce High-Performance Order Storage (HPOS).
* Translation ready and includes a WPML configuration file.

== ☎️ Contact Us ==
* **Free Plugin:** Need Technical Assistance? - [Click Here](https://wordpress.org/support/plugin/doket-collections-wishlist-for-woocommerce/)

== Installation ==

1. Make sure WooCommerce is installed and activated on your WordPress website.
2. Upload the Doket plugin folder to `/wp-content/plugins/`, or install it directly from **Plugins → Add New Plugin**.
3. Activate the plugin through the **Plugins** screen in WordPress.
4. Upon activation, Doket automatically creates a page containing the `[woo_cll_collections]` shortcode and selects it as the collections page.
5. If you want to use a different page, add the `[woo_cll_collections]` shortcode to that page and select it under **WooCommerce → Settings → Collections**.
6. Visit **WooCommerce → Settings → Collections** to configure the button, collection display options, sharing destinations, and other settings.

**Important:** If your collection pages return a 404 error after manually changing an endpoint slug, visit **Settings → Permalinks** and click **Save Changes** to refresh the WordPress rewrite rules.

== Frequently Asked Questions ==

= Does this need WooCommerce? =

Yes. WooCommerce must be installed and active; the plugin will not load without it and will tell you so.

= Can visitors who are not logged in create a collection? =

Yes. You can enable the **Enable Collection for Guest Users** option in the general settings.

Guest collections are associated with a browser cookie that lasts 30 days by default. If visitors clear their cookies or switch to another browser or device, they may lose access to their guest collections. We recommend encouraging customers to register for an account to keep their collections accessible.

= Where does the Add to Collections button appear? =

By default, the Add to Collections button appears below the Add to Cart button on single product pages and on products displayed in shop and category loops.

You can also move the button using standard WooCommerce hooks, place it anywhere using the `[woo_cll_add_to_collection]` shortcode, or hide it for individual products from the **Collections** tab in the product data panel.

= Do variable products work? =

Yes. Doket supports both simple and variable products. When customers add a variable product to a collection, their selected variation is saved along with the product. The same variation is added to the cart when they purchase it later.

= Can customers create multiple collections? =

Yes. Customers can create as many collections as they need and organize products into separate collections based on their preferences or shopping plans.

= Are collections public? =

Yes. Every collection created by a customer can be accessed by anyone who has its shareable link. This allows customers to share their collections with friends and family without requiring them to log in.

= Can customers share their collections? =

Yes. Customers can share individual collections using a direct link, email, Facebook, X (Twitter), WhatsApp, or Pinterest. You can control which sharing destinations are available from the plugin settings.

= Can customers add products from a collection directly to the cart? =

Yes. Customers can add products from their collections directly to the WooCommerce cart, making it easy to purchase saved items whenever they are ready.

= Can I change how the collection pages look? =

Yes. You can customize the appearance of collection pages using custom CSS from **Appearance → Customize → Additional CSS** or the WordPress Site Editor.

For more advanced changes, you can override the plugin templates in your theme. Copy the required template from the plugin's `includes/templates/` directory into:

`your-theme/woocommerce/woocommerce-collections/`

Keep the same directory structure and file name, then make your changes. Your customized template will remain intact when the plugin is updated.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
