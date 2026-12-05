# Website changes — 5 December 2026

## 35framesphotography.com — gallery pages rebuilt
- The 5 gallery pages from the 2 Dec log were returning 404 (lost in a later restore). Rebuilt and live:
  `/gallery/weddings/`, `/gallery/engagement/`, `/gallery/maternity/`, `/gallery/kids-family/`, `/gallery/corporate/`
  (30 / 37 / 11 / 60 / 22 photos, taken from the admin gallery list at build time and written into the HTML for Google).
- Same look as `gallery.html`; own title, description, canonical, Open Graph tags, CollectionPage + breadcrumb schema,
  one H1, intro text with links to the matching service page, WhatsApp "Check your date" button, links to the other galleries.
- No invented captions: photos carry the alt text "<service> in Bangalore by 35 Frames Photography — photo N".
- Footer on the new pages uses the Gmail contact address.
- `sitemap.xml`: the 5 URLs added. Backup `sitemap.xml.20261205.bak` (403 publicly).

## Found, not changed
- Live pages appear to be an older version than the 2–3 Dec logs: `gallery.html` and the Haldi page still show
  "22+ years", `gallery.html` footer still shows info@ email, © 2024 and the invented photo captions.
  A restore likely rolled those back; needs a decision before re-applying.
- `/_backup_*` folders on the server are publicly reachable (duplicate pages, not blocked).
- Sitemap `lastmod` dates are all 2026-07-03; `gallery.html`, `about.html`, `contact.html` lack og:image and schema.

## Re-applied after the restore (text-level changes from the 2–3 Dec logs)
- 32 pages: public email info@35framesphotography.com → 35framesphotography@gmail.com (visible text, mailto links and schema).
- Experience wording: "22+" / "over 22 years" / "over two decades" → "20+" / "over 20 years" (homepage, About, wedding, service, area pages).
- `gallery.html`: © 2024 → © 2026; invented photo captions removed (photos now show the category only, alt text
  "<service> in Bangalore by 35 Frames Photography — photo N").
- Backups on the server: `<page>.20261205b.bak` (403 publicly). Checked after upload: all 63 sitemap URLs return 200,
  no page still contains info@, "22+" or © 2024.

## NOT recovered (no copy on the server)
- New homepage design, Phase 1/3 page redesigns, gold colour theme, new menu ("Weddings ▾", "Check your date"),
  "Choose your wedding" section, area-page photo sets, mobile bottom bar, image recompression (109 MB → 26 MB),
  new descriptions on 26 pages. None of the `_backup_*` folders contain them. Screenshots of the designs are in `docs/`.
