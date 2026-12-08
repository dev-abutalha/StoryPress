# StoryPress theme: project rules

## Always bump the theme version after a change

The theme version lives in ONE place: the `Version:` line in `style.css`.
`functions.php` reads it into `STORYPRESS_VERSION`, so do not hard-code it anywhere else.

After every change to the theme (PHP, CSS, JS, templates), bump `Version:` in `style.css` in the same commit:

- Patch (`0.6.0` → `0.6.1`): bug fixes and small style or text tweaks.
- Minor (`0.6.1` → `0.7.0`): new features, templates or options.
- Major (`0.x` → `1.0.0`): breaking changes.

Bumping it makes browsers fetch the new files:
- Every theme CSS/JS URL carries `?ver=<version>.<file-mtime>`, so a new version gives new URLs.
- `storypress_reset_cache_on_version_change()` (`inc/setup.php`) sends `Clear-Site-Data: "cache"` once to each browser that last saw an older version.

## Enqueuing assets

Always pass `storypress_asset_version( 'path/inside/theme' )` as the version for theme files, never `STORYPRESS_VERSION` or a fixed string:

```php
wp_enqueue_style( 'storypress-foo', STORYPRESS_URI . '/assets/css/foo.css', array(), storypress_asset_version( 'assets/css/foo.css' ) );
```

Third-party vendor files (for example Swiper) keep their own library version.
