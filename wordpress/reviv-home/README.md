# Reviv Home

New Arabic (`/ar/`) and English (`/`) homepage for revivsoft.com. It replaces only what is inside the theme's `<main>`. The menus, footer, SEO titles and descriptions, and page content in the database are not changed. The header button text becomes "احجز استشارة مجانية" / "Book a free consultation" on these two pages.

- Install: Plugins > Add New > Upload Plugin > `reviv-home.zip` > Activate.
- Go back to the previous homepage: deactivate the plugin.
- Text: `lang/ar.php` and `lang/en.php`. Layout: `template.php`. Style: `home.css`, all scoped to `.rvh`.
- If the theme's markup changes and `<main>` is not found, the theme's own homepage is shown.

Build the zip from `wordpress/`: `zip -r reviv-home.zip reviv-home`.
