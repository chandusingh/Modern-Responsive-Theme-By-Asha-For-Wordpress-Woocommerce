<p align="center"><img src=".github/assets/banner.png" alt="Asha Shop, a free WooCommerce theme" width="100%"></p>

![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue) ![WordPress](https://img.shields.io/badge/WordPress-6.5%2B-21759b) ![WooCommerce](https://img.shields.io/badge/WooCommerce-8.5%2B-7f54b3) ![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4) ![Version](https://img.shields.io/badge/version-1.0.0-2ea44f)

**A fast and clean WooCommerce theme for small shops.** The home page is ready when you add products. You do not need a page builder.

[Install](#install) · [Features](#features) · [Settings](#settings) · [For developers](#for-developers) · [Good to know](#good-to-know)

![Home page](.github/assets/home.png)

## Features

**Shop**
- Cart drawer that opens without a page reload
- Live product search
- Wishlist, saved in the visitor's browser
- Filters for category, price, stock and offers, which also work without JavaScript
- Product page with photo gallery, Buy now button and a sticky bar on mobile
- Simple checkout with three clear steps

**Home page**
- Banner with your photo, or with four popular products
- Categories, popular products, one featured product, offers, about and blog
- Empty sections hide themselves

**Speed and safety**
- No JavaScript library and no page builder in the theme
- Fonts are inside the theme, so nothing loads from Google Fonts
- Contact form with bot checks and an hourly limit
- Small security rules, like hidden usernames and no file editor in the admin

| Product page | Cart drawer |
| --- | --- |
| ![Product page](.github/assets/product.png) | ![Cart drawer](.github/assets/cart-drawer.png) |
| **Shop and filters** | **Checkout** |
| ![Shop page](.github/assets/shop.png) | ![Checkout page](.github/assets/checkout.png) |

<p align="center"><img src=".github/assets/mobile-home.png" alt="Home page on a phone" width="260"> &nbsp; <img src=".github/assets/mobile-product.png" alt="Product page on a phone" width="260"></p>

## Install

1. Install and activate **WooCommerce**.
2. On this page, click **Code > Download ZIP**.
3. In WordPress, open **Appearance > Themes > Add New > Upload Theme** and choose the ZIP.
4. Click **Activate**.
5. Open **Appearance > Asha Shop** and click **Create missing pages**.
6. Read the draft pages, change the text for your shop, then publish them.

You need WordPress 6.5+, WooCommerce 8.5+ and PHP 7.4+.

## Settings

| What | Where |
| --- | --- |
| Banner, about text, delivery note, footer text | Appearance > Customize > Asha Shop |
| Phone, WhatsApp, email, address, social links | Appearance > Customize > Asha Shop |
| Logo | Appearance > Customize > Site Identity |
| Menu (empty = automatic menu) | Appearance > Menus |
| Featured product | Products > click the star |
| Category photo | Products > Categories |

Shortcodes: `[asha_shop_contact]` and `[asha_shop_wishlist]`.

## For developers

```text
assets/        CSS, JavaScript, fonts and images
inc/           Settings, WooCommerce changes, contact form, security
template-parts/
woocommerce/   Five WooCommerce templates
```

Change colours at the top of `assets/css/main.css`. Use a child theme for your own code:

| Filter | What it changes |
| --- | --- |
| `asha_shop_price_ranges` | Price groups in the shop filter |
| `asha_shop_steps` | "How it works" on the home page |
| `asha_shop_short_name` | Product and category names in cards and menus |
| `asha_shop_page_slugs` | Page addresses the theme links to |
| `asha_shop_credit` | Credit line in the footer |
| `asha_shop_hardening` | Return `false` to turn off the security rules |

```php
add_filter( 'asha_shop_price_ranges', fn() => array( array( 0, 20 ), array( 20, 50 ), array( 50, 0 ) ) );
```

## Good to know

- Cart and checkout always use the classic WooCommerce version, not the block version.
- Phone number is required at checkout, because couriers need it. The company field is removed.
- The security rules turn off XML-RPC login. Some old mobile apps need it.
- The ready pages are sample text, not legal advice.
- The theme text is in English. Most of it is not ready for translation yet. Help is welcome.

## Credits

Marcellus by Astigmatic and Figtree by The Figtree Project Authors, both under the [SIL Open Font License](assets/fonts/OFL.txt). All icons and drawings were made for this theme.

## Help and ideas

Found a problem or have an idea? Open an issue. To change the code, read [CONTRIBUTING.md](CONTRIBUTING.md). For security problems, read [SECURITY.md](SECURITY.md).

## Licence

[GPL-2.0-or-later](LICENSE). You can use, change and share this project for free, also for client work. Keep the licence and the copyright line.

Copyright (C) 2027 Asha WebTech IT Solution Private Limited.

## Designed and developed by

<table><tr><td>

**Asha WebTech IT Solution Private Limited**<br>
Chandrabhan Singh Dhakad, Full Stack Developer<br>
Bhopal, India

[Company website](https://ashawebtechitsolutions.com/) · [Personal website](https://chandrabhansingh.in/) · [info@chandrabhansingh.in](mailto:info@chandrabhansingh.in)

</td></tr></table>

Do you need a WordPress website, a custom plugin or an online shop? Write to us.
