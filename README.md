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

## One-click demo import

After activating the theme, go to **Appearance → Santana Demo Import** and click **Import Demo**. It:

- creates the **Home** and **Journal** pages and sets them as the front page / posts page,
- switches permalinks to "Post name" if they are still "Plain",
- adds the bundled logo as the site logo (if none is set),
- adds 3 journal posts with categories and featured images (from `assets/images`),
- optionally sets the site title.

It never deletes anything and is safe to run again (existing pages/posts are reused). Demo content lives in `inc/demo-content.php`; the importer is `inc/demo-import.php`.

## Animations (GSAP)

The front end uses [GSAP](https://gsap.com) 3.15.1 with ScrollTrigger and SplitText, bundled in `assets/js/vendor/` (GSAP standard no-charge license). All motion lives in `assets/js/santana-motion.js`:

- hero: headline lines rise in, photo settles and drifts on scroll, scroll cue pulses,
- header fades in and gains a shadow once the page scrolls,
- section headings reveal line by line; kickers, ledes and copy fade up,
- cards (listings, buy/sell, neighborhoods, stories, journal, values) stagger in with their photos easing back,
- feature photos open with a clip reveal; the coastal banner has a parallax background,
- stats count up from zero.

Content is never hidden without JavaScript, and visitors with "reduce motion" turned on get no animations.
