# Website changes — 7 December 2026

## Business-information consistency check (founding year, location, services)
Crawled all 69 sitemap pages on 35framesphotography.com and all 16 on 35frames.in, plus llms.txt.
- "2010": not found anywhere. "2004" / "Founded in 2004" / "2004 Established" is used consistently.
- Experience wording: "20+ years" / "more than 20 years" everywhere, except the item below.
- Schema `areaServed` is "Bangalore", country IN, on every page that has it.

## Fixed
- 35frames.in `/services/baby-photography.html`: heading "22 years behind the camera" → "Over 20 years behind the camera".
  Backup `services/baby-photography.html.20261207a.bak` (403 publicly).

## Resolved (owner decision)
- Owner confirmed destination weddings are offered, so the travel wording stays as is.
- "We travel across Karnataka and India for destination weddings" (main wedding page; similar line and FAQ on the
  Indiranagar page). Keep if true, otherwise reword to "Bangalore-based, travel on request".
- "Relatives in Tamil Nadu and abroad" (Tamil page), "across Karnataka and abroad" (Kannada page), "NRI family worldwide"
  (Electronic City page): about sharing photos, not service area; probably fine.

## Public email made consistent: info@35framesphotography.com on both sites
Owner chose the domain address (it forwards to the Gmail inbox). This reverses the 2 Dec / 5 Dec choice of the Gmail address on .com.
- 35frames.in: already used info@ on all 16 pages; no change.
- 35framesphotography.com: 35framesphotography@gmail.com → info@35framesphotography.com (visible text, mailto links, schema) on 37 files:
  homepage, About, Contact, Privacy, Terms, blog.html, blog-post.html, gallery.html, the 5 /gallery/ pages, the main wedding page, Tamil/Telugu/Kannada,
  candid, pre-engagement, maternity, couple, kids, family, birthday, baby shower, naming, housewarming, haldi, corporate, /bangalore/ and its 7 area pages.
  Backups `<file>.20261207em.bak` (403 publicly).
- `blog-post.php` footer (serves all blog posts): same change. Backup `blog-post.php.20261207em.bak`.
- Not changed: `api/` and `admin/` files (they handle enquiry delivery, not public text).
- Checked: all 85 sitemap pages now show only info@35framesphotography.com (206 occurrences); no Gmail address left in public pages.

## Wedding package wording aligned to the cards on the main wedding page
Source of truth: the package cards on `/wedding-photography-bangalore.html` (Essential ₹85,000: 1 photographer, 8 h, 300+ photos, 50-page album, 30 days;
Premium ₹1,65,000: 2 photographers, 12 h, 600+ photos, 5-min film, 60-page album, 15 days; Ultimate ₹2,75,000: 3 photographers + videographer, 2 days, 1000+ photos, 10-min film, drone, same-day editing).
Prices were NOT changed. The ₹3,02,500 quoted in an audit appears nowhere on either site.
- Price range in the FAQ and its schema: "₹85,000 to ₹1,65,000" → "₹85,000 to ₹2,75,000" (main wedding page).
- Same-day editing/highlights: was "premium packages", now "the Ultimate package" (main wedding page FAQ + schema + Quick Delivery text; Tamil, Telugu, Kannada, HSR Layout, Whitefield, Koramangala pages).
- Pre-wedding shoot FAQ: "free in our premium packages" → "free in our Premium package (photography only; travel and location charges extra)" (main wedding page + schema).
- Tamil/Telugu/Kannada: "2-day coverage, 2 photographers, film + album" → "2 photographers, 12 hours of coverage, wedding film + album".
- Indiranagar: "cinematic videography" → "a wedding film".
- Backups `<file>.20261207pk.bak` (403 publicly). 8 files changed.

## Still open (needs owner)
- Real top-package price (₹2,75,000 on the site vs ₹3,02,500 in the audit; 2 Dec decision was "on request").
- Ultimate card has no album page count or delivery time; Essential "Videography Included" has no length/type.
- Tamil/Telugu/Kannada dropdown labels still say "Multi-Day …" for the ₹1,65,000 package (12 hours on the card): confirm whether Premium covers 2 days.
- Area pages' "free/complimentary pre-wedding shoot" has no travel-charges caveat.
- Blog post "How much does wedding photography cost" (stored in the database, edit in Admin) still says Ultimate is "two days with three photographers".

## Pre-wedding prices updated (owner: ₹25,000–₹65,000)
`/pre-engagement-photoshoot-in-bangalore.html` (the live page still had the older ₹30,300 / ₹54,500 / ₹90,800 prices; the 2 Dec ₹26,700 / ₹65,000 version was lost in the restore):
- Basic Outdoor ₹30,300 → ₹25,000; Cinematic ₹54,500 → ₹65,000; Luxury Experience ₹90,800 → "On request" (cards and enquiry dropdown).
- FAQ and schema: range "₹26,700 to ₹96,900" → "₹25,000 to ₹65,000"; "packages start at ₹25,000 … luxury full-day shoots are quoted on request".
- Backup `pre-engagement-photoshoot-in-bangalore.html.20261207pp.bak`.
- Assumption: ₹25,000 = basic outdoor, ₹65,000 = cinematic, luxury on request (matches the 2 Dec decision). Confirm.

## Top wedding package set to "price on request" (decision delegated to Claude)
Reason: ₹2,75,000 (site) and ₹3,02,500 (audit) disagree, and the owner's 2 Dec decision was "Luxury on request"; this removes an unconfirmed price rather than guessing.
- Ultimate / Luxury card price and enquiry-dropdown label → "On request" / "Price on request" on 11 pages: main wedding page, Tamil, Telugu, Kannada, and the 7 area pages.
- Main wedding page FAQ + schema: range back to "₹85,000 to ₹1,65,000", plus "the Ultimate package is quoted on request".
- Backups `<file>.20261207tp.bak`. To restore a price later, edit those cards.
- Not changed: blog post "How much does wedding photography cost" (database; still quotes ₹2,75,000, edit in Admin).

## Top wedding package: ₹2,75,000 restored (owner decision)
- Old-site check: server backup `wedding-photography-bangalore.html.20261205b.bak` showed Ultimate at ₹3,02,500 and a range of ₹60,600–₹3,63,100; the live page before today showed ₹2,75,000.
- Owner chose ₹2,75,000. The 11 pages were restored to their state before the "price on request" change (backups `*.20261207tp.bak`), so the ₹2,75,000 cards,
  dropdown labels and the FAQ range "₹85,000 to ₹2,75,000" are live again. The earlier wording alignment (same-day editing, pre-wedding caveat, 12-hour Premium) is kept.
- The "price on request" entry above is therefore superseded.

## Top wedding package: old-site price ₹3,02,500 restored (final owner decision)
- Owner chose the old-site price. On the 11 wedding/area pages, "₹2,75,000" → "₹3,02,500" in cards, enquiry dropdowns and the main-page FAQ, which now reads "₹85,000 to ₹3,02,500".
- The old 5 Dec backup had an odd range "₹60,600 to ₹3,63,100" (below the ₹85,000 start); I used ₹85,000–₹3,02,500 instead so the FAQ matches the cards.
- The package details on the card are identical to the 5 Dec backup. Today's wording alignment (same-day editing, pre-wedding caveat, 12-hour Premium) stays.
- Backups `<file>.20261207ot.bak`. The earlier ₹2,75,000 entries above are superseded.
- Not changed: the blog post (database) still quotes ₹2,75,000; pre-wedding page keeps ₹25,000 / ₹65,000 / on request.

## FINAL: top wedding package stays ₹2,75,000 (owner decision)
- Owner confirmed ₹2,75,000. The 11 pages were switched back from ₹3,02,500 (cards, dropdowns, FAQ range "₹85,000 to ₹2,75,000"). Backups `<file>.20261207fp.bak`.
- This supersedes the "price on request" and "₹3,02,500" entries above. Today's wording alignment is unchanged.
- The blog post (database) already quotes ₹2,75,000, so it now matches.
