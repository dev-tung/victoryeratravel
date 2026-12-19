# Diamond Era Legend Cruise — standalone WordPress site

This directory contains a complete WordPress source tree and the Diamond Era Legend Cruise theme at `wp-content/themes/diamonderalegendcruise.com`. It includes WordPress core, the custom theme, the Twenty Twenty-Five fallback theme, and WordPress's bundled Akismet and Hello Dolly plugins. No database or production credentials are included.

The production hostname is `diamonderalegendcruise.com`. Point its document root to this directory and use `https://diamonderalegendcruise.com` as the WordPress home and site URL.

For a new installation, provision a database and user, complete the WordPress installer, then activate **Diamond Era Legend Cruise** under Appearance → Themes and enable pretty permalinks under Settings → Permalinks (for example "Post name"). The theme's home page is the front page; leave "Your homepage displays" on "Your latest posts" or pick a static page.

On activation, the theme registers and flushes its URL rewrite rules (`/cruise/`, `/itinerary/`, `/policy/`, `/contact-us/`, `/book-now/`). `/legend-cruise/` redirects to `/cruise/`. If custom URLs do not resolve, visit Settings → Permalinks and save.

## Local Docker

`docker compose up -d legend_wordpress` from the repository root serves this site at http://localhost:18100 with an empty database. Complete the installer; the theme is set as the default (`WP_DEFAULT_THEME`), so it is active after installation. Links to the sister site point at the local Diamond Era Cruise container (http://localhost:18090).

## Relationship with diamonderacruise.com

Diamond Era Legend Cruise is the signature (higher-tier) cruise of the Diamond Era collection, and this site is styled to feel more premium than diamonderacruise.com: a dark obsidian, champagne gold and ivory palette drawn from the ship's 3D renderings, with the same gold-and-blue logo.

On diamonderacruise.com, the "Diamond Era Legend" navigation link, the footer link, the fleet card and the old `/legend-cruise/` URL all lead to this site (`DEC_LEGEND_URL` in that site's `wp-config.php` overrides the address). This site links back to diamonderacruise.com from the home page comparison and the footer; define `DEL_DIAMOND_URL` in `wp-config.php` to override that address.

## Booking enquiries

The booking form sends an enquiry email only. Online payment (9Pay) is not connected yet, so WooCommerce and the 9Pay plugin are not included. Enquiries are sent to `booking@diamonderacruise.com` using WordPress `wp_mail`.

Mail settings are read from constants in `wp-config.php` (not in git). Add them above the "stop editing" line, then submit a test enquiry:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'booking@diamonderacruise.com');
define('SMTP_PASS', 'app-password');
// Optional: send enquiries somewhere else; remove to use booking@diamonderacruise.com.
define('DEL_BOOKING_EMAIL', 'someone@example.com');
// Optional: log instead of sending any email.
define('DEL_DISABLE_EMAIL', true);
```

Without `SMTP_HOST`, WordPress falls back to the server's PHP `mail()`. Rejected submissions are logged to the PHP error log as `del_booking invalid fields: ...`.

## Content and images

The images in the theme are web-sized copies of the owner's 3D renderings in `images/`; the site labels them as renderings and notes that final finishes may vary. The original renderings (about 40 MB) remain in `images/` and are not used by the theme; move them out of the document root before deploying if they should not be publicly downloadable.

The itinerary is marked as indicative and follows the Diamond Era day route; the cancellation periods are the ones published for the Diamond Era collection, with a note to confirm them for Legend bookings. Confirm the route, timings, inclusions, prices and cancellation terms, then update the theme templates (`front-page.php`, `legend-page.php`) before promoting the site.
