# Nailpixa — Logo usage guide

**Idea:** a berry nail wearing a pixel heart. The nail says *nails*, the pixels say *Pixa*, the heart says *love*.

## Colours — Berry Blush
| Name | HEX | RGB | Use |
|---|---|---|---|
| Berry | `#C8356B` | 200, 53, 107 | Logo nail, "pixa", buttons, highlights |
| Blush | `#F9D3DF` | 249, 211, 223 | Heart, soft backgrounds, pin overlays |
| Plum | `#3B1430` | 59, 20, 48 | "nail" in wordmark, headlines, body text |
| White | `#FFFFFF` | 255, 255, 255 | Page background |

Plum on white and white on Berry both pass WCAG AA contrast for text. Blush is a background colour only. Never use it for text on white.

## Logo versions (in this folder)
| File | Use it for |
|---|---|
| `nailpixa-horizontal.svg` | Main logo: website header, blog, pin watermark |
| `nailpixa-stacked.svg` | Square-ish spaces: posters, pin end cards |
| `nailpixa-symbol.svg` | Icon alone, when the name is already nearby |
| `nailpixa-profile.svg` / `png/nailpixa-profile.png` | **Pinterest / Instagram / TikTok profile picture** (circle-safe) |
| `nailpixa-profile-berry.svg` | Alternative profile picture on berry |
| `*-reversed.svg` | On Berry or dark backgrounds |
| `nailpixa-symbol-onecolour.svg` | One-colour printing, stamps, embroidery, stickers |
| `nailpixa-symbol-small.svg` | Below 32 px (bigger, simpler heart) |
| `icons/` | favicon.ico, favicon.svg, app icons, `site.webmanifest`, `head-snippet.html` |
| `png/` | Ready-to-upload PNGs |
| `presentation.html`, `slides/` | Brand presentation with mockups |

## Clear space
Keep empty space around the logo at least the **width of the heart** on every side. Do not place text, photo edges or other logos inside that space.

## Minimum sizes
- Symbol: 32 px. Between 16–31 px use `nailpixa-symbol-small.svg` (favicon already does this).
- Horizontal logo: 120 px wide on screen, 30 mm in print.

## Approved backgrounds
White · Blush · Berry (reversed version) · Plum (reversed version) · calm photos with a plain area.

## Do not
- Change the colours, add gradients, shadows, glitter or outlines
- Stretch, squash or rotate the logo
- Rewrite "nailpixa" in another font (the lettering is custom drawn)
- Put the colour logo on busy nail photos without a Blush or white panel
- Swap the heart for another icon, or round the pixel corners

## Typography for pins and the blog
The wordmark is custom, not a font. For headlines and text, use **Poppins** (SemiBold for titles, Regular for body), free on Google Fonts. **Playfair Display Italic** can work as a fancy accent word.

## Notes
- Trademark: run a professional trademark search before registering "Nailpixa".
- Masters are clean SVG paths (no fonts needed). Rebuild everything with `python build.py` from the parent folder.
