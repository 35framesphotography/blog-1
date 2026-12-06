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

## Rebuilt later on 5 Dec
- **Images:** 86 photos over 300 KB recompressed (132 MB → 26.7 MB, max 2000 px, same filenames). Originals in
  `_originals-20261205/` (blocked). The Hostinger CDN was still serving the old copies after a cache purge; re-check later.
- **Backup folders hidden:** all `_backup_*` folders and `_originals-20261205/` have a deny-all `.htaccess` (403). Nothing deleted.
  `_backup_final_dec5/.htaccess` (an old copy of the root file) was replaced by the deny rule.
- **Menu (37 pages incl. the 5 gallery pages):** Weddings ▾ (Wedding, Tamil, Telugu, Kannada, Candid, Pre-Wedding, Haldi,
  Wedding Gallery), Ceremonies ▾ (Baby Shower & Seemantham, Naming, Housewarming, Birthday), More ▾ (Maternity, Couple, Kids,
  Family, Corporate, All Services, About), Gallery, Blog, Contact, and the button "Check your date" (pre-filled WhatsApp).
  Backups `<page>.20261205c.bak`. The existing mobile menu (mnav) builds from this list and works with it.
- **Wedding page:** new "Choose your wedding" section (Tamil, Telugu, Kannada, Candid, Pre-Wedding, Haldi + gallery link).
- Descriptions/titles from 2 Dec were already live; the mobile Call/WhatsApp buttons already exist in the newer mobile menu.

## Still to do
- Phase 1/3 service-page redesigns (separate layouts) — not rebuilt.

## Gold theme + new homepage sections (5 Dec, later)
- **Gold colour theme:** orange → gold in `styles.css`, `base.css`, `blog.css`, `location.css`, `bangalore-location.css` and inline
  colours/theme-color on 36 pages (primary #C9A45C). Dark text on solid-gold buttons. Stylesheet links now `?v=20261205g`.
  Backups: `assets/css/<file>.css.20261205c.bak`, pages `<page>.20261205d.bak`.
- **Homepage:** new sections between the hero and Portfolio: trust strip (4.6★ from 63 Google reviews, 20+ years, 1,500+ weddings,
  from ₹85,000), "Every ritual, in its moment" (6 wedding photos with plain descriptions, links to Tamil/Telugu/Kannada/gallery),
  3 real Google reviews (first name + initial, text unchanged, pulled from Google Business Profile), Somu section (text from About page),
  "Check your date" WhatsApp/call band. The existing Portfolio, Gallery, About, FAQ and contact form remain.
- Browser check: desktop and phone, no script errors; 37 pages return 200 and none keep inline orange.
- Note: the Google profile also has a few 1-star reviews (4.6 average from 63); only the average is shown with 3 positive quotes.

## Area pages + blog-post.html (5 Dec, later)
- 7 area pages: each has its own 8-photo wedding portfolio (rotating window of wedding-1…30, neutral alt text, mislabelled
  captions such as "Nalangu"/"Reception" removed) and its own 3 real Google reviews (verbatim, first name + initial) from a pool of 10.
  Heading changed from "What <Area> Couples Say" to "What Our Clients Say on Google" (the reviews are not area-specific).
- Tamil/Telugu/Kannada pages: reviewer names shortened to first name + initial.
- `blog-post.html` (blank-canonical template that was publicly reachable): `noindex, follow` added. Posts at `/blog/<slug>/` unaffected.
- Backups `<page>.20261205e.bak`.

## Service pages (5 Dec, later)
- Haldi, Baby Shower and Candid pages had a "Client Love" heading with no reviews; Naming, Housewarming and Birthday had one.
  Each now shows 3 real Google reviews (verbatim, first name + initial), picked to fit the page where a matching review exists
  (housewarming → Mohana N., Raksha S., Mamatha; naming → Nagarjun S., Devtha K.; birthday → Chetana K.; candid → Aparna R.).
  Heading is now "What Our Clients Say on Google" (not claiming they are haldi/baby-shower clients).
- Phone (≤768 px) bottom bar with Call + WhatsApp on every page, replacing the floating round/pill buttons on phones; the
  back-to-top button moves above it. Desktop unchanged. CSS only, in `styles.css` (now `?v=20261205h`).
  Backups: `<page>.20261205f.bak`, `assets/css/styles.css.20261205f.bak` (this one holds the original orange stylesheet).
- Not done: a separate rebuild of each service page's layout (full-photo hero, ritual lists, "Recent sessions"). The existing
  pages keep their content and now match the site's gold theme and menu.

## Service-page hero rebuild (2 Dec design)
Applies to 16 pages: haldi, baby-shower, naming, housewarming, birthday, candid, telugu, tamil, kannada, and the 7 `bangalore/wedding-photographer-*` area pages.
- Hero is now one full-bleed photo (single column, mosaic hidden), with a stronger text overlay.
- Primary button: **Check your date** (WhatsApp link). Secondary: **See packages** (`#pricing`).
- Stats strip: 2004 Established · 1,500+ Weddings · 4.6★ (63 Google reviews).
- CSS appended to `assets/css/bangalore-location.css`; pages cache-busted `?v=20261205i` where a version param existed.
- Backups on server: `<page>.20261205g.bak`, `assets/css/bangalore-location.css.20261205g.bak`.
- Not changed: maternity, couple, kids, family, corporate, pre-wedding, wedding pages (different "location-hero" layout).

## Remaining service pages: hero buttons and stats
Maternity, Couple, Kids, Family, Corporate, Pre-Wedding and Wedding (the "location-hero" layout):
- Primary button now **Check your date** (WhatsApp link); secondary **See packages** (`#pricing`).
- The "20+ Years Experience" stat became **4.6★ / 63 Google reviews**; other stats unchanged.
- These pages keep the dark gradient hero (no full-bleed photo added). Server backups: `<page>.20261205h.bak`.

## Search Console follow-up (export of 2026-12-03)
- Old `.php`, trailing-slash and portfolio URLs already 301 to current pages; no server change made. `/pricing/` and `/our-team/` still 404 (3 clicks combined) — left as is.
- Couple, Baby Shower, Haldi, Housewarming pages: sharper `<title>` for the target searches, "Rated 4.6★ on Google" added to the meta description, and FAQPage JSON-LD built from the FAQ text already on each page (no new claims). Server backups: `<page>.20261205i.bak`.
- Re-export Search Console in 4–6 weeks to measure the effect of the hero, review, menu and title changes.

## Wedding and Candid pages (biggest impression gaps)
- New titles: "Wedding Photographers in Bangalore | Since 2004 | 35 Frames" and "Candid Wedding Photographers in Bangalore | 35 Frames"; meta descriptions end with "Rated 4.6★ on Google."
- FAQPage JSON-LD added from the existing on-page FAQs.
- New "Wedding Photographers Across Bangalore" link block pointing to the 7 area pages (internal linking).
- No reviews added to these pages: the verified Google reviews on file are not about weddings.
- Server backups: `<page>.20261205j.bak`.

## Candid page price
- Candid FAQ (visible text and FAQPage markup): wedding candid packages now "start from ₹45,000" (was ₹78,700), as confirmed by the owner. Tamil, Telugu and Kannada pages still say ₹78,700 and the Wedding page ₹85,000 — left unchanged. Server backup: `candid-photography-bangalore.html.20261205k.bak`.

## Photo heroes on the remaining service pages
Maternity, Couple, Kids, Family, Corporate, Pre-Wedding and Wedding now use a full-bleed site photo behind the hero (dark overlay for text legibility): Maternity-1, Couple-11, kid-11, family-2, corporate-1, Engagement-10, wedding-11. CSS appended to `assets/css/location.css` (`.location-hero.has-photo`), cache-busted `?v=20261205j`. Server backups: `<page>.html.20261205l.bak`, `assets/css/location.css.20261205l.bak`.

## FAQ markup on the remaining service pages
FAQPage JSON-LD (built from the existing visible FAQs, no new claims) added to Maternity, Kids, Family, Corporate and Pre-Wedding. Server backups: `<page>.html.20261205m.bak`.

## Old URL redirects
`/pricing/` now 301s to `/wedding-photography-bangalore.html#pricing` and `/our-team/` to `/about.html` (they were 404 but still appeared in Search Console). Done with a small `.htaccess` inside each new folder (`pricing/.htaccess`, `our-team/.htaccess`); the root `.htaccess` was not touched. To undo, delete those two folders.

## Language wedding pages price
Tamil, Telugu and Kannada pages: "starts from ₹78,700" changed to "₹45,000" (3 places each: visible FAQ and search markup), per the owner's instruction. Wedding page still says ₹85,000 for its Essential package. Server backups: `<page>-wedding-photography-bangalore.html.20261205n.bak`.

## Language wedding pages: final prices (supersedes the ₹45,000 entry above)
Per the owner ("Keep it 85 to 136"): Tamil, Telugu and Kannada pages now show Single Day ₹85,000 and Multi-Day ₹1,36,000 (price card, booking dropdown, FAQ; Grand package ₹3,02,500 unchanged). Earlier values were ₹78,700 / ₹1,51,300. Server backups: `.20261205n.bak` (₹78,700 version) and `.20261205o.bak` (the interim ₹45,000 version).

## Wedding page Premium price
Wedding page Premium Coverage changed from ₹1,65,000 to ₹1,36,000 (price card and booking dropdown), to match the Tamil/Telugu/Kannada multi-day price. Server backup: `wedding-photography-bangalore.html.20261205p.bak`. Not changed (still ₹1,65,000): the 7 `bangalore/wedding-photographer-*` area pages. Blog drafts in `docs/blog-drafts/` updated to ₹1,36,000.

## Wedding package prices (supersedes the Premium entry above)
Per the owner: Essential ₹85,000, Premium ₹1,65,000, Ultimate ₹2,75,000. Applied to the Wedding page (Premium reverted from ₹1,36,000; Ultimate was ₹3,02,500) and the 7 `bangalore/wedding-photographer-*` area pages (Ultimate was ₹3,02,500). The Tamil/Telugu/Kannada pages keep ₹85,000 / ₹1,36,000 / ₹3,02,500. Blog drafts updated. Server backups: `.20261205q.bak`.

## Language wedding pages aligned (supersedes the 85/136 entry above)
Per the owner ("85000 - 165000, Premium 275000"): Tamil, Telugu and Kannada pages now show Single Day ₹85,000, Multi-Day ₹1,65,000 and Grand/Premium ₹2,75,000, matching the Wedding and area pages. Server backups: `<page>-wedding-photography-bangalore.html.20261205r.bak` (the ₹85,000 / ₹1,36,000 / ₹3,02,500 version).

## Single-day wording on language wedding pages
Per the owner ("1 day weddings starting 75 to 85"): the FAQ on the Tamil, Telugu and Kannada pages now reads "starts from ₹75,000 to ₹85,000 for single-day coverage". The Single Day price card and booking dropdown still show ₹85,000. Server backups: `.20261205s.bak`.

## Single-day range updated to ₹65,000–₹85,000
Per the owner ("1 day wedding shoot 65000 - 85000"): the FAQ on the Tamil, Telugu and Kannada pages now reads "starts from ₹65,000 to ₹85,000 for single-day coverage" (was ₹75,000 to ₹85,000). Price cards remain ₹85,000. Wedding and area pages unchanged. Server backups: `.20261205t.bak`.

## Single-day price is a starting price
Per the owner ("it means starting"): the FAQ on the Tamil, Telugu and Kannada pages now reads "starts from ₹65,000 for single-day coverage" (not a range). Price cards/dropdown still show the ₹85,000 Single Day package. Server backups: `.20261205u.bak`.

## ₹65,000 single-day starting price applied
Per the owner ("Pls updated"): Tamil/Telugu/Kannada pages show Single Day Coverage at ₹65,000 (price card, booking dropdown, FAQ "starts from"). Wedding page FAQ (text and search markup) now says packages start at ₹65,000; the HSR Layout and Whitefield FAQs say "starts from ₹65,000". The Essential package cards/dropdowns on the Wedding and area pages still show ₹85,000. Server backups: `.20261205v.bak`.

## Starting price set back to ₹85,000
Per the owner ("Change it as 85000"): the ₹65,000 starting-price wording was reverted. Tamil/Telugu/Kannada pages show Single Day Coverage ₹85,000 (card, dropdown, FAQ "starts from ₹85,000 for single-day coverage"); the Wedding page FAQ says packages start at ₹85,000; HSR Layout and Whitefield FAQs say "starts from ₹85,000". Multi-day ₹1,65,000 and Premium/Grand ₹2,75,000 unchanged. Blog draft reverted. Server backups: `.20261205w.bak` (the ₹65,000 version).

## Wedding page FAQ price range
Per the owner: the cost FAQ on the Wedding page (visible text and search markup) now says prices "typically range from ₹85,000 to ₹1,65,000" (was ₹60,600 to ₹3,63,100). The Ultimate package (₹2,75,000) is above this range. Server backup: `wedding-photography-bangalore.html.20261205x.bak`.

## Final gap check
- Services page: Wedding and Telugu Wedding cards now "Starting ₹85,000" (were ₹71,500).
- About, Contact and Gallery: added social-share tags (og:title/description/url/image, Twitter card) and AboutPage / ContactPage / CollectionPage JSON-LD. No new claims.
- Server backups: `.20261205y.bak`.
- Still open: Candid page wedding package (₹1,51,300) and FAQ start price (₹45,000) not aligned with the main wedding prices; `/favicon.ico` at site root is 404 (icons load from `assets/images/`); two blog drafts awaiting publishing; Search Console re-export in mid-January.

## Homepage H1 (2026-12-06)
H1 changed from "Timeless Elegance. Unforgettable Stories." to "South Indian Wedding Photographers in Bangalore" (still the only H1). The old line is kept as the small gold line above it. Title, description and layout unchanged. Server backup: `index.html.20261206a.bak`.
