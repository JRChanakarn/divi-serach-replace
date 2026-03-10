# Custom Divi Search & Replace

Small WordPress plugin utilities for rendering Divi-style shortcodes into static HTML and saving the result back to `post_content` through WP-CLI.

It includes a lightweight renderer for common Divi modules, including `et_pb_cta`.

Thai version: [README.th.md](README.th.md)

## Files

- `divi-search-replace.php` - Registers the WP-CLI command `wp divi-render replace` to find posts/pages containing Divi shortcodes, render them, and save the rendered HTML back to the database.
- `divi-render-only.php` - Provides a lightweight renderer for common Divi-style shortcodes without requiring the Divi theme.

## Installation

1. Place both plugin files in the same plugin directory, for example `wp-content/plugins/custom-divi-search-replace/`.
2. Activate the plugin from the WordPress dashboard, or load it in your WP-CLI environment.

## Usage

Run the command below to render supported Divi shortcodes and write the resulting HTML back into `post_content`:

```bash
wp divi-render replace --post_type=page --status=publish
```

Available options:

- `--post_type` (default: `any`) Filter by post type.
- `--status` (default: `publish,draft,future,private,pending`) Comma-separated list of post statuses.
- `--dry-run` Show which posts would be updated without writing changes.

Test with `--dry-run` first and back up your database before running the command for real.

## Supported Shortcodes

`et_pb_section`, `et_pb_row`, `et_pb_row_inner`, `et_pb_column`, `et_pb_column_inner`, `et_pb_text`, `et_pb_image`, `et_pb_gallery`, `et_pb_button`, `et_pb_video`, `et_pb_blurb`, `et_pb_divider`, `et_pb_code`, `et_pb_heading`, `et_pb_cta`

## Notes

- The renderer aims to preserve the core Divi-like structure and basic styling without depending on the Divi theme.
- Unsupported Divi modules are skipped and will not be rendered.
