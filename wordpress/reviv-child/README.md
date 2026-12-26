# Reviv 2027

Child theme of `reviv-theme` for revivsoft.com. It gives the site a light design, adds five pages in Arabic and English, and fixes the SEO issues found in the December 2026 audit. The parent theme and the hosting plugin stay as they are.

## Install

1. Take a full backup of the site in JetBackup, or use a staging copy.
2. Zip this folder as `reviv-child.zip` and upload it at Appearance > Themes > Add New. `reviv-theme` must stay installed.
3. Activate **Reviv 2027**. The new design is live from this moment, and no page content has changed.
4. Open Appearance > Reviv 2027 and run the steps in order: create the drafts, review and publish them, update the existing pages, then write `sitemap.xml`.
5. Purge LiteSpeed Cache and Cloudflare.

To undo: run "رجّع الصفحات الحالية" on the same screen, then activate the old theme. The new pages are ordinary pages, so set them back to draft from the Pages list. The old sitemap is next to the new one as `sitemap.xml.before-reviv`.

## What is where

| Path | What it does |
| --- | --- |
| `assets/skin.css` | The whole design. The brand hue is set in the first block. |
| `inc/transform.php` | Changes to finished pages: menu and footer links, structured data, social tags, logo, WhatsApp button. |
| `inc/installer.php` | The Appearance screen: drafts, publish, update, restore, sitemap. |
| `content/` | Page content and `manifest.json`, both generated. Do not edit by hand. |
| `tools/pages_ar.py`, `tools/pages_en.py` | The copy. Edit here, then run `python3 tools/build_content.py`. |
| `tools/preview.php` | Applies the theme to saved copies of the live pages. |
| `tools/og.js` | Generates the share images in `assets/og/`. |

Editing the copy here does not change pages already installed. After installation, edit pages in WordPress as usual.

## Not checked

- The theme was tested on WordPress 6.8 with a stand-in for `reviv-theme`, because the parent's PHP is not in this repository.
- Sign-in, the client portal after sign-in, and checkout need a manual test on staging.

Alexandria is under the SIL Open Font License (`assets/fonts/OFL.txt`).
