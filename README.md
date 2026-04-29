# Setup and Build Instructions

1. Clone or download this repo into your wp-content directory.

2. Run these commands from `wp-content`:

```bash
composer setup:local
npm install
npm run build
```

3. Ensure the Avantis Theme is enabled.


For local development (watch mode), run:

```bash
npm run start
```

## Feature Notes

### Testimonials Custom Post Type

- The testimonial post type slug is `avantis-testimonial` and is registered in `mu-plugins/avantis-plugin/src/PostTypes/Testimonial.php`.
- It supports custom fields and registers a `testimonial_role` post meta key (`show_in_rest: true`) for editor and block access.
- The editor template is intentionally constrained to a single paragraph block (`template_lock: content`) so testimonial quote content stays consistent.
- It supports the `category` taxonomy.

### `testimonial-role` Custom Block

- The block name is `avantis-theme/testimonial-role` and its metadata lives in `themes/avantis-theme/blocks/testimonial-role/block.json`.
- Server-side rendering is handled by `themes/avantis-theme/blocks/testimonial-role/render.php`.
- The block reads the current post context (`postId`) and outputs the `testimonial_role` meta value.
- If no role is set, it returns no markup to keep templates clean.

### Landing Page Patterns

- Theme patterns are auto-registered from `themes/avantis-theme/patterns/*.php` by `AvantisTheme\ThemeCore::register_theme_patterns()`.
- The `Landing Page Full` pattern (`avantis-theme/landing-page-full`) composes four smaller section patterns:
  - `landing-page-hero`
  - `landing-page-services`
  - `landing-page-content-section`
  - `landing-page-testimonials`
- The testimonials section pattern queries the `avantis-testimonial` post type and renders each item with featured image, title, `testimonial-role` block output, and quote content.
