# Exhibi WordPress setup guide

This repository contains the **theme**, not a complete WordPress site backup. WordPress stores pages, products, menus, settings and uploaded media in the site's database and uploads directory, so activating a theme does not import those items.

## 1. Install the theme

1. Download this repository from GitHub using **Code → Download ZIP**.
2. Extract the ZIP on your computer.
3. Open the extracted `exhibi-wordpress-main` folder.
4. Compress the inner `exhibi` folder itself into a ZIP named `exhibi-theme.zip`. The ZIP must contain `style.css` directly inside the `exhibi/` folder, not an extra parent folder.
5. In WordPress, go to **Appearance → Themes → Add New Theme → Upload Theme**.
6. Upload `exhibi-theme.zip`, install and activate it.

Alternatively, upload the extracted `exhibi` folder to `wp-content/themes/` using your host's file manager or FTP.

## 2. Install WooCommerce

1. In WordPress, go to **Plugins → Add New Plugin**.
2. Search for **WooCommerce**, install and activate it.
3. Follow its setup flow for your store location, currency, payments, shipping and tax settings.
4. WooCommerce will create the Shop, Cart, Checkout and My Account pages. Check these under **WooCommerce → Settings → Advanced**.

Do not enable live payments until you have configured and tested the payment provider.

## 3. Create product categories

Go to **Products → Categories** and create these categories (use the exact slugs shown):

| Name | Slug |
|---|---|
| Restaurant & Hospitality | `restaurant-hospitality` |
| Coffee & Packaging | `coffee-packaging` |
| Print & Paper | `print-paper` |
| Retail & Lifestyle | `retail-lifestyle` |

The homepage category tiles link to these categories when they exist.

## 4. Add products

For each mockup, go to **Products → Add New**:

1. Add the product name and a concise description.
2. Set the regular price.
3. Select its product category.
4. Add a high-quality featured image and any gallery images.
5. If it is a downloadable PSD or other digital file, tick **Virtual** and **Downloadable**, then add the file under **Downloadable files**.
6. Set the download limit and expiry if appropriate, then publish.

Use your actual product files and licensing terms. Do not upload customer-ready PSD files until you are comfortable with the download and refund settings.

The homepage's Fresh from the studio section automatically displays the four newest published products.

## 5. Set navigation and branding

- Go to **Appearance → Menus** (or **Appearance → Editor → Navigation**, depending on your WordPress setup) and assign a menu to **Primary navigation**.
- Add links to Shop, Collections, About and Contact as needed.
- Go to **Appearance → Customize → Site Identity** to set the logo if the Customizer is available. Otherwise use **Appearance → Editor → Styles / Site Logo**, depending on your WordPress version.

## 6. Homepage settings

Set the homepage to display the latest page/homepage:

1. Create a page called **Home**.
2. Go to **Settings → Reading**.
3. Choose **A static page** and select **Home** as the Homepage.
4. The theme's `front-page.php` template supplies the homepage layout.

The hero heading and supporting copy have defaults. The theme currently exposes the hero title, intro and hero image as theme-mod settings; where the Customizer is available, set them under **Appearance → Customize**.

## What is not included yet

- Your original mockup photography and PSD downloads.
- Your real product names, descriptions, prices and categories.
- A complete database/site backup.
- Payment, tax, shipping, email, analytics or legal settings.
- A newsletter service integration.

Those items are site data or third-party service configuration, not theme files. They need to be added to the WordPress installation or imported from a prepared content package.
