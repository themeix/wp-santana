# WP Santana

Block theme for **Santana & Company Real Estate**, built from the "Santana Company Real Estate Homepage" design.

## Structure

- `theme.json` — palette (Santana red, ink, panel…), Cormorant Garamond + Jost (bundled in `assets/fonts`), layout widths, button styles.
- `assets/css/santana.css` — component styles (header band, listing cards, founder card, footer, dark mode).
- `parts/` — `header.html` (brand band + sticky nav), `footer.html`.
- `templates/` — `front-page`, `index` (journal), `single`, `page`, `page-no-title`, `archive`, `search`, `404`.
- `patterns/` — one pattern per homepage section (Hero, Philosophy, Listings, Coastal, Values, Leadership, Buy/Sell, Neighborhoods, Stats, Stories, Journal, Journal (latest posts), Contact). Find them under the **Santana** category in the inserter.

## Photos

`assets/images/*.jpg` are neutral placeholders. Replace each with the real photo **using the same file name** (hero-pool.jpg, listing-estate.jpg, …), or swap images in the Site Editor.

## Contact form

`[santana_contact_form]` posts to `admin-post.php` (nonce + honeypot) and sends via `wp_mail()` to the site admin email.
Change the recipient:

```php
add_filter( 'wp_santana_contact_recipient', fn() => 'RuthSantanaRealEstate@gmail.com' );
```
