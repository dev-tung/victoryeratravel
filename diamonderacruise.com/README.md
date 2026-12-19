# Diamond Era Cruise — standalone WordPress site

This directory contains a complete WordPress source tree and the Diamond Era Cruise theme at `wp-content/themes/diamonderacruise.com`. It includes WordPress core, the custom theme, bundled default themes, and WordPress's bundled Akismet and Hello Dolly plugins. No production credentials or database exported from production are included; the local preview database snapshot is stored separately at `../backup - diamonderacruise/`.

The production hostname is `diamonderalegendcruise.com`. Point its document root to this directory and use `https://diamonderalegendcruise.com` as the WordPress home and site URL.

For a new installation, complete the WordPress installer, then activate **Diamond Era Cruise** under Appearance → Themes. Use a static front page or the latest-posts front page to display the custom home page.

## Production database

`../backup - diamonderacruise/database-full.sql` is a full SQL snapshot of the currently running local Diamond preview database: all 12 tables, their definitions, and their data. It currently contains one WordPress user, three standard posts/pages, and 137 options. The cruise pages and design are rendered from the theme templates in this source tree, not stored as WordPress posts.

The dump's `home`, `siteurl`, content links, and user URL are set to `https://diamonderalegendcruise.com`. It also includes the local WordPress user record, so treat it as sensitive and import it only into a new empty production database. Reset the imported administrator password and verify the site before opening it publicly. Do not import it over an existing production database.

If an installed site still generates URLs on `victoryeratravel.com`, check the production `wp-config.php` for `WP_HOME` and `WP_SITEURL` constants; they override the database values. Set both to `https://diamonderalegendcruise.com`, or update `home` and `siteurl` in that site's `wp_options` if the constants are not defined. Confirm that the domain's document root points to this standalone WordPress directory.

To start from an empty WordPress installation instead, provision a database and user, copy `wp-config-sample.php` to `wp-config.php`, set the database credentials and unique authentication keys and salts, then visit `/wp-admin/install.php`.

On activation, the theme registers and flushes its URL rewrite rules, and records the rewrite version in `wp_options`. If custom URLs do not resolve afterward, visit Settings → Permalinks and save.

The optional `dec_ship_visibility` setting defaults to Diamond Era Cruise and can be changed under Appearance → Hiển thị tàu. Do not replace production `wp_options` with local preview values; configure this setting in the production admin if needed.

The theme provides the cruise, itinerary, cancellation policy, contact and booking pages itself, including the legacy `/itinerary.html` and `/contact-us/cruise` URLs. Sites without pretty permalinks use query-string links instead.

Booking enquiries are sent to `booking@diamonderacruise.com` using WordPress `wp_mail`. It does not collect payment or confirm availability.

Mail settings are read from constants in `wp-config.php` (not in git; the same on local Docker and production). Add them above the "stop editing" line, then submit a test enquiry:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'booking@diamonderacruise.com');
define('SMTP_PASS', 'app-password');
// Optional: send enquiries somewhere else while testing; remove to use booking@diamonderacruise.com.
define('DEC_BOOKING_EMAIL', 'someone@example.com');
```

Without `SMTP_HOST`, WordPress falls back to the server's PHP `mail()`. Rejected submissions are logged to the PHP error log as `dec_booking invalid fields: ...`.

Under **Appearance → Hiển thị tàu**, an administrator can display both vessels, only Diamond Era Cruise (the default), or only Diamond Era Legend Cruise. The setting applies across navigation, the home page, detail pages and the booking form; a hidden Diamond Era Cruise's detail pages return 404 and booking requests for hidden vessels are rejected.

Diamond Era Legend Cruise has its own website, `https://diamonderalegendcruise.com` (source in `../diamonderalegendcruise.com`). The "Diamond Era Legend" navigation and footer links, the Legend fleet card and its "Enquire" link lead there, and the old `/legend-cruise/` URL redirects there with a 301. To point these links elsewhere (for example the local Docker site), define `DEC_LEGEND_URL` in `wp-config.php`; the root `docker-compose.yml` sets it to `http://localhost:18100`. The Legend image `assets/legend.jpg` is a 3D rendering supplied by the owner.

Selected original images and the original video were downloaded from the Diamond Era Cruise website. The approximately 297 MB video is kept outside Git at `../backup - diamonderacruise/cruise-video.mp4`. Upload it manually to `wp-content/themes/diamonderacruise.com/assets/cruise-video.mp4` on production; this is the path used by the theme. Until uploaded, the hero uses its poster instead of video. When present, the theme attempts muted, inline playback on desktop and mobile unless reduced motion or data saving is enabled; browser autoplay policies can still require user interaction. The diamond logo mark is extracted from the owner's supplied image; the brand name is rendered as text.

This is a redesigned theme with the main pages and selected media, not a complete migration of the old site's database, plugins, media library, payment system or every page. The site's text and design are in the theme templates; update those files to change them. Confirm tour details, prices and cancellation terms before publishing. The original source includes conflicting passenger capacity figures, so the theme does not publish a capacity claim.
