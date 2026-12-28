=== SoftIcon Mega Menu ===
Contributors: softiconai
Tags: mega menu, menu, navigation, block, block theme
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.1
Stable tag: 1.4.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add mega menus to the Navigation block in block themes. Design each dropdown panel in the Site Editor with any blocks.

== Description ==

**SoftIcon Mega Menu** adds a **Mega Menu** item to the Navigation block of block themes like Twenty Twenty-Five. Each item opens a large panel that you design in the Site Editor with the blocks you already know: columns of links, images, buttons, even a product grid.

Classic mega menu plugins work with the old Appearance → Menus screen, which block themes do not use. This plugin is made for the Navigation block.

https://www.youtube.com/watch?v=wESHej61hmw

= How it works =

1. Open your header in **Appearance → Editor**, select the Navigation block, click its **+**, then **Add block**, and choose **Mega Menu**.
2. In the block settings, under **Panel**, pick a design and click **Create panel**.
3. Click **Edit this panel in the Site Editor** and change its text, links and images, or design it with any blocks.
4. Back in the header, type the item's text and save.

You can also add a design to any panel from the Site Editor: Inserter → Patterns → **Mega Menu**.

Already have a menu? Select a link in it, click the first icon in the toolbar and choose **Transform to → Mega Menu**. The link keeps its text and address.

Panels are template parts in their own **Mega Menu** area, so you can reuse one panel in several menus.

= Video guides =

How to create a mega menu, step by step (2:16):

https://www.youtube.com/watch?v=XEJpAu02Gew

The Help panel in the block settings links to this guide, and so does the Panel section until you choose a panel. The quick tour (0:32) is at the top of this page.

= Features =

* Mega Menu item for the Navigation block
* Panels designed in the Site Editor with any blocks
* 5 ready-made panel designs: links in columns, shop with a featured photo, services with a call to action, latest posts, promo
* Create, choose and edit panels right from the block settings, with a short how-to in the Help panel
* Turn any menu link into a mega menu (and back) with Transform, keeping its text and link
* Open on hover or on click
* Open delay for hover, so a mouse that only passes over the menu does not open the panel
* Opening animation: none, fade, fade up or slide down (no animation for visitors who ask for less motion)
* Panel width: content, wide, full screen or a custom width
* Panel position: centered on the screen, or lined up with the menu item
* Panel always stays inside the screen: a panel taller than the screen scrolls inside, without scrolling the page
* Current page highlight: the item gets the same current-menu-item and current-menu-ancestor classes and aria-current as core menu links, also when the page is linked inside its panel
* Space above the panel, padding, rounded corners, shadow, background and text colors
* Optional link on the menu item text, with a small arrow that opens the panel
* Icon and badge: an icon before or after the menu item text, picked from 39 built-in icons that take the text's size and color, and a short badge like "New" or "Sale" with its own colors
* Phones: the panel opens inside the Navigation block's phone menu, or the item just goes to its link
* Keyboard friendly: Enter or Space opens a panel, Escape closes it, Tab out closes it
* Preview the panel in the editor
* Works without JavaScript too: the panel opens on hover and keyboard focus
* Small script with no dependencies, about 2 KB

= Source code =

The JavaScript and CSS in the `build` folder are compiled from the human-readable source in the `src` folder, which is included in the plugin. To build it yourself, run `npm install` and then `npm run build` in the plugin folder. The build uses [@wordpress/scripts](https://www.npmjs.com/package/@wordpress/scripts).

= External services =

The plugin does not connect to any external service. The Help panel in the block settings has plain links to a video guide on YouTube and to WordPress.org, which open in a new tab only when you click them.

= Libraries =

The plugin does not bundle any third-party library. Its scripts use only the packages that come with WordPress (`@wordpress/blocks`, `@wordpress/block-editor`, `@wordpress/components` and others), loaded from WordPress itself. The settings panel helpers in `src/vendor/softicon-tools` are our own code, released under the same GPLv3 or later license as the plugin. All icons were drawn for this plugin, including the menu item icons in `includes/icons.json` (inline SVG, GPLv3 or later like the plugin, no icon font and nothing loaded from other sites).

= Images =

The two photos in the panel designs come from the Twenty Twenty-Five theme and are in the public domain (CC0):

* Botany flowers, https://www.rawpixel.com/image/8812207 (assets/images/botany-flowers.webp)
* Northern Buttercups, https://www.rawpixel.com/image/8802603 (assets/images/northern-buttercups.webp)

A panel made from a design links to these photos inside the plugin folder. Replace them with your own images.

== Installation ==

1. Upload the plugin and activate it, or install it from Plugins → Add New.
2. Use a block theme (Appearance → Editor).
3. Edit your header, select the Navigation block and add a **Mega Menu** item.

== Frequently Asked Questions ==

= Does it work with classic themes? =

No. Panels are template parts, which need a block theme. Classic themes can use a classic menu plugin.

= Where do I find my panels? =

The **Panel** list in the block settings shows them all and links to the chosen one. They are also in Appearance → Editor → Patterns → **Mega Menu**, where you can rename or delete them.

= Where did Appearance → Mega Menus go? =

Version 1.3.0 removed that page, so the plugin is a pure block that can be installed right from the editor. Everything it did is in the block settings: pick a design, create a panel, choose it and open it in the Site Editor. Your panels and menus are not changed.

= Where is Appearance → Menus? =

Block themes have no Menus screen; menus are made with the Navigation block in Appearance → Editor. Mega Menu items go inside that Navigation block.

= The panel opens too high, on top of my header =

The panel opens right under the menu item. If your header is taller, use **Space above** in the Style tab to move it down.

= What happens on phones? =

When the Navigation block turns into a phone menu, the panel opens under its item inside that menu. With a link on the item you can choose **Go to link** instead, then the item is a normal link on phones.

= I switched themes and my panels are gone =

Template parts belong to a theme. Switch back to see them, or copy the blocks into new panels in the new theme.

= Need help? =

Ask in the [support forum](https://wordpress.org/support/plugin/softicon-mega-menu/) or email softiconai@gmail.com. Feature ideas are welcome.

== Screenshots ==

1. A mega menu panel under the menu item
2. Panel settings in the block editor
3. Width, position and style settings
4. The panel inside the phone menu
5. Ready-made designs in the Site Editor: Patterns → Mega Menu, and Design in a panel's settings

== Changelog ==

= 1.4.0 =
* New: icon and badge (General → Icon and badge). Show an icon before or after the menu item text, chosen from 39 built-in icons (home, shop, cart, sale, gift, user, mail, phone and more), drawn as inline SVG that takes the text's size and color. Add a short badge like "New" or "Sale" (up to 12 characters) with its own text and background colors. Menu items without them look the same as before.
* New: a panel taller than the screen now fits between the menu and the bottom of the screen and scrolls inside, without scrolling the page behind it. Panels that fit are not changed.
* New: current page highlight. When the item's link is the page being viewed, it gets the current-menu-item class and aria-current="page", like core menu links; when a link inside its panel is that page, the item gets current-menu-ancestor and the link gets aria-current. Done on the server, so it works with page caching and without JavaScript.
* New: Animation setting (Behavior): none, fade, fade up or slide down. Fade up stays the default, so existing menus look the same.
* New: Open delay setting for hover (0 to 500 ms). The default 0 opens the panel at once, as before. Clicks, taps and keys never wait.
* Fixed: visitors whose device asks for less motion now really get no opening animation.
* Fixed: a Mega Menu block installed from the inserter's search now shows its real look in the editor right away, without reloading the page.

= 1.3.1 =
* Changed: the video guide is new for 1.3.0, with ready-made designs and without the old Mega Menus page.
* New: a "Watch the 2-minute guide" link in the Panel section until you choose a panel.

= 1.3.0 =
* Removed: the Appearance → Mega Menus page, so the plugin is a pure block that can be listed in the Block Directory and installed from the editor. Everything it did is in the block settings: pick a design, create a panel, choose it and open it in the Site Editor. Panels and menus you made are not changed.
* New: a short how-to in the block's Help panel.
* Changed: the block settings get the ready-made designs from the block patterns, so the plugin no longer adds inline data to the editor.

= 1.2.0 =
* New: 5 ready-made panel designs (links in columns, shop, services, latest posts, promo). Pick one when you create a panel on the Mega Menus page or in the block settings. They are also in the Site Editor under Patterns → Mega Menu.
* Changed: a new panel's links are no longer underlined and its column headings are small, bold and uppercase, so they stand out from the links.
* Fixed: the panel preview in the editor now shows widths, gaps, grids and link styles the way the site does. Before, a group with its own width was squeezed to the theme's content width.
* Changed: Mega Menu is now in the short block list of the Navigation block (+ → Add block), right after Page link and Custom Link. Before, it was only in Browse all.

= 1.1.1 =
* Changed: "Create panel" on the Appearance → Mega Menus page no longer redirects on the server. The page creates the panel and opens it in the Site Editor, or shows a link to it when JavaScript is off.
* Changed: the Mega Menus page script is now a file (includes/admin.js) instead of inline code.
* Readme: added the "block" tag.

= 1.1.0 =
* New: video guides on the Appearance → Mega Menus page, a step-by-step guide and a quick tour. A video loads from YouTube only when you click it.
* New: "Video guide" card in the Help panel of the block settings.
* Readme: Video guides and External services sections.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.4.0 =
Item icons and badges, opening animations, hover delay, current page highlight and scrolling tall panels. All optional: existing menus look and work as before.
