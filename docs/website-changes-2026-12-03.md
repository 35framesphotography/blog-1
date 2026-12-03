# Website changes — 2026-12-03

## Premium design refinement — homepage LIVE
- Approved by the owner. index.html now loads Cormorant Garamond and `assets/css/premium.css?v=3` just before `</head>`. The 2-line diff adds nothing else, so title, description, canonical, robots (index), schema, GA and Clarity are unchanged.
- Backup: `index.html.20261203p.bak`, a byte-exact copy of the page that was live (403 publicly). To revert, remove the 2 lines or restore the backup.
- The admin hero-image picker (api/home_images.php → syncHeroToIndex) only rewrites the hero `<img>` and preload addresses, so the new link survives image changes.
- Cache cleared. `preview-premium.html` deleted (now 404).
- Checked live on desktop and iPhone 13: ivory sections, serif headings, readable "Check your date" button, no sideways scroll, no script errors, all images load, booking form present.
- Next: carry the same look to the other page templates (wedding/ceremony pages, gallery, About, Contact, blog, area pages), each previewed first.

## Premium refinement — wedding pages (PREVIEW, not live)
- Added styles for the service-page components (`w2-*`: hero, breadcrumb, intro, ritual list, choice cards, venue cards, photo grid, steps, packages, FAQ, related links) to premium.css. They don't affect the homepage, which has no `w2-*` elements.
- Uploaded as a separate file, `assets/css/premium-v4-preview.css`, so the live homepage's `premium.css` is untouched until approval.
- Hidden previews (noindex, no GA/Clarity): `preview-wedding-photography-bangalore.html`, `preview-tamil-…`, `preview-telugu-…`, `preview-kannada-…`.
- Fixed in preview: the white "Check availability" outline buttons were invisible on the ivory Basic/Luxury cards, the breadcrumb was faint over bright photos, and the stats-only strip had extra space below.
- Checked desktop and iPhone 13 on all 4 pages: no errors, no sideways scroll, all images load. Screenshots: `docs/premium-refinement/*-wedding-*.jpg`.
- On approval: copy premium-v4-preview.css over premium.css (the homepage gets the same file with the extra rules), add the 2 lines to the 4 live pages, back them up as `.20261203q.bak`, then delete the previews and the preview CSS and clear the cache.
