# Security Policy

## Supported Versions

| Version | Supported |
| --- | --- |
| `1.0.x` | Yes |

## Security Practices

Hey Azora follows WordPress.org Theme & Plugin security guidelines:
- Direct file access blocked on every PHP file (`defined( 'ABSPATH' ) || exit;`).
- All dynamic HTML, URL, attribute, and SVG output escaped late (`esc_html`, `esc_attr`, `esc_url`, `wp_kses` with strict SVG allowlists).
- Settings sanitized via allowlists, `sanitize_hex_color()`, `sanitize_text_field()`, `esc_url_raw()`, and `absint()`.
- Admin actions verified with `current_user_can()` and `wp_verify_nonce()`.
- Zero external CDN scripts, zero telemetry, and 100% locally bundled fonts and visuals.

## Reporting a Vulnerability

Please report security issues privately or via GitHub Security Advisories on [arramuse-lab/hey.azora](https://github.com/arramuse-lab/hey.azora/security). Include steps to reproduce and affected WordPress / PHP versions.
