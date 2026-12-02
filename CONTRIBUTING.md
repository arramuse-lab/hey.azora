# Contributing to Hey Azora

Thank you for helping improve **Hey Azora**!

## Repository Branches

| Branch | Purpose |
| --- | --- |
| `main` | Pure presentational WordPress.org-compliant classic WordPress theme (`hey-azora`) |
| `companion-plugin` | Standalone Technical SEO, Schema.org `@graph`, `/llms.txt`, and CWV Companion Plugin (`hey-azora-companion`) |
| `gh-pages` | Live interactive GitHub Pages showcase (`https://arramuse-lab.github.io/hey.azora/`) |
| `downloads` | Verified release packages (`hey-azora.zip`, `hey-azora-companion.zip`, `SHA256SUMS.txt`) |

## Guidelines

1. **Theme vs. Plugin Separation**: Keep `main` 100% presentational. Place SEO meta tags, Schema.org JSON-LD, `/llms.txt`, and head hook cleanup strictly inside `companion-plugin`.
2. **Prefix Discipline**: Prefix all theme PHP symbols and template variables with `hey_azora_`, constants with `HEY_AZORA_`, and CSS classes with `.hey-azora-`.
3. **WordPress.org Compliance**: Verify changes pass `php -l` and official `WordPress/theme-check` with `0` REQUIRED, `0` WARNING, and `0` RECOMMENDED notices.
4. **Accessibility & Performance**: Maintain WCAG AA contrast (`>= 4.5:1`), zero external CDN requests, and zero horizontal overflow down to `375px`.
