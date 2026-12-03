# Website changes — 2026-12-03

## Premium design refinement — homepage LIVE
- Approved by the owner. index.html now loads Cormorant Garamond and `assets/css/premium.css?v=3` just before `</head>`. The 2-line diff adds nothing else, so title, description, canonical, robots (index), schema, GA and Clarity are unchanged.
- Backup: `index.html.20261203p.bak`, a byte-exact copy of the page that was live (403 publicly). To revert, remove the 2 lines or restore the backup.
- The admin hero-image picker (api/home_images.php → syncHeroToIndex) only rewrites the hero `<img>` and preload addresses, so the new link survives image changes.
- Cache cleared. `preview-premium.html` deleted (now 404).
- Checked live on desktop and iPhone 13: ivory sections, serif headings, readable "Check your date" button, no sideways scroll, no script errors, all images load, booking form present.
- Next: carry the same look to the other page templates (wedding/ceremony pages, gallery, About, Contact, blog, area pages), each previewed first.

## Premium refinement — wedding pages (approved and LIVE, see below; preview notes kept)
- Added styles for the service-page components (`w2-*`: hero, breadcrumb, intro, ritual list, choice cards, venue cards, photo grid, steps, packages, FAQ, related links) to premium.css. They don't affect the homepage, which has no `w2-*` elements.
- Uploaded as a separate file, `assets/css/premium-v4-preview.css`, so the live homepage's `premium.css` is untouched until approval.
- Hidden previews (noindex, no GA/Clarity): `preview-wedding-photography-bangalore.html`, `preview-tamil-…`, `preview-telugu-…`, `preview-kannada-…`.
- Fixed in preview: the white "Check availability" outline buttons were invisible on the ivory Basic/Luxury cards, the breadcrumb was faint over bright photos, and the stats-only strip had extra space below.
- Checked desktop and iPhone 13 on all 4 pages: no errors, no sideways scroll, all images load. Screenshots: `docs/premium-refinement/*-wedding-*.jpg`.
- On approval: copy premium-v4-preview.css over premium.css (the homepage gets the same file with the extra rules), add the 2 lines to the 4 live pages, back them up as `.20261203q.bak`, then delete the previews and the preview CSS and clear the cache.

- **LIVE (2026-12-03):** approved by the owner. `assets/css/premium.css` now contains the w2 rules (old copy: `premium.css.20261203q.bak`). The homepage still links `?v=3`, which serves the same file with no visual change. wedding-, tamil-wedding-, telugu-wedding- and kannada-wedding-photography-bangalore.html each got the same 2 lines (`premium.css?v=4`). Backups: `<page>.20261203q.bak` (403 publicly). Each live page matches its built file byte for byte.
- Previews and premium-v4-preview.css deleted (404). Cache cleared.
- Checked homepage and the 4 pages on desktop and iPhone 13: 200 status, robots index, canonicals unchanged, GA present, booking form present, ivory sections, Cormorant headings, package outline buttons dark (visible), no sideways scroll, no script errors.

## Premium refinement — pre-wedding, candid, haldi (PREVIEW, not live)
- The owner chose to keep the new design and continue the rollout.
- premium.css gained styles for the About/Contact blocks (`w2-team`, `w2-story`, `w2-ways`, `w2-map`, `w2-head-dark`). These pages don't use them yet, but About and Contact will. Also added a phone fix: tighter padding on the 2-column venue/location cards.
- Uploaded as `assets/css/premium-v5-preview.css`, so the live premium.css is untouched.
- Hidden previews (noindex, no GA/Clarity): `preview-pre-engagement-photoshoot-in-bangalore.html`, `preview-candid-photography-bangalore.html`, `preview-haldi-photography-bangalore.html`.
- Checked desktop and iPhone 13: no errors, no sideways scroll, all images load. Screenshots: `docs/premium-refinement/{prewedding,candid,haldi}-*.jpg`.
- On approval: back up the live premium.css and the 3 pages as `.20261203r.bak`, copy v5 over premium.css, add the 2 lines (`premium.css?v=5`) to the 3 pages, then delete the previews and the preview CSS and clear the cache.
- **LIVE (2026-12-03):** approved by the owner. The pre-wedding, candid and haldi pages each got the 2 lines (`premium.css?v=5`). premium.css was updated to v5 (old copy: `premium.css.20261203r.bak`). Page backups: `<page>.20261203r.bak` (403 publicly). Each live page matches its built file byte for byte. Previews and premium-v5-preview.css deleted (404). Cache cleared.
- Checked all 8 premium pages (home, 4 wedding, pre-wedding, candid, haldi) on desktop and iPhone 13: 200 status, ivory sections, Cormorant headings, no sideways scroll, robots index, GA present, form present, no script errors.
