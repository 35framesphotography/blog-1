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
