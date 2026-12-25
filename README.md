# GG Arena — WordPress Classic Theme

A self-initiated portfolio project demonstrating custom WordPress theme development for a gaming and esports editorial website.

## Stack
- WordPress Classic Theme
- PHP 8+
- HTML5
- SCSS (source files in `assets/scss/`)
- Vanilla JavaScript
- Compiled CSS included in `assets/css/main.css`

## Installation
1. Copy the `gg-arena` folder into `wp-content/themes/`.
2. In WordPress Admin, go to **Appearance → Themes**.
3. Activate **GG Arena**.
4. Go to **Appearance → Menus**, create a menu and assign it to **Primary Menu**.
5. Add a few published Posts with featured images. The latest post is used as the homepage featured story.
6. Optionally create a static page and set it as the homepage in **Settings → Reading**. The `front-page.php` template will be used.

## Notes
- This is the theme foundation (Phase 1 starter), not the complete GG Arena website.
- Custom Post Types and custom fields belong in a separate `gg-arena-core` plugin, which will be added in the next development phase.
- ACF is not required for the theme to activate. ACF field groups and integrations will be introduced when the content model is implemented.
- No page builder is required.
- The theme does not include third-party game logos or copyrighted promotional artwork. Use properly licensed images for the demo.

## Development
SCSS source is organized under `assets/scss/`. The compiled stylesheet is `assets/css/main.css`. Compile `assets/scss/main.scss` to `assets/css/main.css` with Sass when styles change.
