# Website changes — 2026-12-03

## Premium design refinement — homepage LIVE
- Approved by the owner. index.html now loads Cormorant Garamond and `assets/css/premium.css?v=3` just before `</head>`. The 2-line diff adds nothing else, so title, description, canonical, robots (index), schema, GA and Clarity are unchanged.
- Backup: `index.html.20261203p.bak`, a byte-exact copy of the page that was live (403 publicly). To revert, remove the 2 lines or restore the backup.
- The admin hero-image picker (api/home_images.php → syncHeroToIndex) only rewrites the hero `<img>` and preload addresses, so the new link survives image changes.
- Cache cleared. `preview-premium.html` deleted (now 404).
- Checked live on desktop and iPhone 13: ivory sections, serif headings, readable "Check your date" button, no sideways scroll, no script errors, all images load, booking form present.
- Next: carry the same look to the other page templates (wedding/ceremony pages, gallery, About, Contact, blog, area pages), each previewed first.
