# Canonical domain audit — 4 December 2026

Result: the canonical setup was already correct. No server or site change was needed, and the primary domains were not changed.

## Canonical domains (unchanged)
- https://35framesphotography.com — wedding site (main)
- https://35frames.in — kids & family site (separate site, kept)
- 35framesphotography.in — whole site 301 → https://35framesphotography.com/ (since 2026-12-02)

## Checked
| Item | Result |
|---|---|
| www → non-www, 301 | Present in `.htaccess` of 35framesphotography.com and 35frames.in. `www` CNAMEs exist in DNS for both. 35framesphotography.in redirects every host to the .com homepage. |
| http → https | 301, one hop, straight to the non-www https address (checked live on both sites) |
| /index.html → / | 301 on both sites (checked live) |
| XML sitemaps | .com: 45 URLs, .in: 16 URLs. All are https non-www, and all return 200 with no redirects. robots.txt points at the matching sitemap. |
| Internal links | Crawled every sitemap page. No `www`, `http://` or 35framesphotography.in links. Links between the two sites are intentional. |
| Canonical tags | Every sitemap page has a self-referencing canonical on its own non-www https address. No noindex found on sitemap pages. |

## Not verifiable from this session
- `https://www.…` could not be requested live (the session's network blocks those hosts), so the www 301 was confirmed from the rewrite rules and DNS, not by a live request. Please run `curl -I https://www.35framesphotography.com/` and `curl -I https://www.35frames.in/` once.
- Search Console: the Windsor connection for both properties needs signing in again, so property setup and the Pages → "Duplicate" / "Alternate page with proper canonical" reports could not be read.
- Extra DNS names test., test2. and landing. (35framesphotography.com) point at the server but have no website configured. Not tested live; worth a look in Search Console for any indexed pages, and deleting the records if unused.

## Owner to-do in Search Console
1. Verify these properties: Domain property for 35framesphotography.com (covers www/http), plus 35frames.in and 35framesphotography.in.
2. Resubmit https://35framesphotography.com/sitemap.xml and https://35frames.in/sitemap.xml.
3. Run "Change of address" 35framesphotography.in → 35framesphotography.com (still open from 2 Dec).
4. Check Indexing → Pages for "Duplicate without user-selected canonical" or "Page with redirect" entries, and `site:www.35framesphotography.com` in Google.

# Brand positioning (Issue 3) — 4 December 2026
Positioning line: **Premium Wedding & Family Photography Studio in Bangalore**, added without weakening the wedding focus.

## Changed on 35framesphotography.com homepage (`index.html`)
- Kept as is: H1 "South Indian Weddings. Timeless Stories.", the title tag, the meta description and the hero text (the wedding pages still rank low, so the wedding keywords stay front and centre).
- About section: first sentence now says 35 Frames is a premium wedding and family photography studio in Bangalore, with South Indian weddings as the specialisation.
- New "Also from the studio" link line under the About text: candid, wedding films, engagement & pre-wedding, maternity, baby shower, kids, birthday, naming ceremony, corporate (all 9 links return 200). Gold underlined links.
- LocalBusiness schema: description widened to the studio positioning, plus `"slogan"`. JSON-LD still valid.
- Backup on server: `index.html.20261204p.bak` (403 publicly). Checked live on desktop and phone: no errors, no sideways scroll.
- Not changed: 35frames.in stays the kids & family specialist; no new kids/family push on the .com homepage hero.

## Noticed, not changed
- The homepage still says "over two decades" and "22+ Years Since 2004", although the 3 December log says it was changed to "over 20 years" / "20+". Other edits were made on the server today (`*.20261204a/b/c.bak` files exist), so that wording may have been restored by accident. Worth checking.

# Experience wording restored — 4 December 2026
The 3 December change ("over 20 years" / "20+") had been undone on 35framesphotography.com (cause unknown; other pages were edited on the server earlier today). Restored on 25 pages: homepage, About, the main wedding page, Telugu, candid, pre-wedding, couple, maternity, baby shower, haldi, housewarming, naming, birthday, kids, family, corporate, /bangalore/, /services/ and the 7 area pages.
- Tiles "22+" → "20+"; badges → "Over 20 Years of Experience"; "22+ years of hands-on…" → "Over 20 years of hands-on…"; "over two decades" and "over 22 years" → "over 20 years".
- Text only; no URLs, titles, descriptions, canonicals or schema touched. Each page was re-fetched and size-checked against the server before upload, and checked byte-for-byte afterwards.
- Backups on the server: `<page>.20261204q.bak` (403 publicly). The homepage keeps `index.html.20261204p.bak` (before the positioning change).
- Re-crawled all 45 sitemap pages: no "22+", "two decades" or "over 22" left.
- Not changed: 35frames.in heading "22 years behind the camera, in Bengaluru" (its pages are built from PHP includes, so it needs editing from the source files). Still true, but not in the "over 20 years" wording.

# Live www / subdomain check — 4 December 2026
Access to the www and test hostnames was added to the audit environment, then checked live over HTTPS:
- https://www.35framesphotography.com/ and /about.html → **301** to https://35framesphotography.com/ (same path). ✔
- https://www.35frames.in/ → **301** to https://35frames.in/. ✔
- https://www.35framesphotography.in/ → **301** to https://35framesphotography.com/. ✔
- test., test2. and landing. (35framesphotography.com): the HTTPS connection fails (TLS handshake error), so they serve no page and cannot create duplicate copies of the site. The DNS records can be left or deleted; no action needed.
- Plain `http://www…` could not be tested from the audit session (its proxy allows HTTPS only). The `.htaccess` rule sends it straight to https non-www in one hop, same as the non-www http check that passed.
- Still open (owner): Search Console — verify properties, resubmit sitemaps, Change of address for 35framesphotography.in, and review Indexing → Pages for duplicates.

# SEO keyword check — 4 December 2026
Compared the suggested primary keywords with the live titles: all already match except pre-wedding. Changed only the pre-wedding page title (and og:title) to "Pre-Wedding & Engagement Photographer in Bangalore | 35 Frames" so one page covers both "pre-wedding" and "engagement" searches (no separate engagement page, to avoid two pages competing). URL, canonical, H1, description and schema unchanged. Backup: `pre-engagement-photoshoot-in-bangalore.html.20261204r.bak`.
- No Tamil wedding page exists (removed earlier today; the address 301s to the main wedding page). A rebuilt Tamil page needs real Tamil-wedding details from the owner.
- Noticed: that page's description says outdoor from ₹16,000 / cinematic from ₹54,500, while the 2 Dec log recorded ₹26,700 / ₹65,000. Prices were changed on the server after that; worth confirming they are the intended ones.

# Baby shower title — 4 December 2026
Title and og:title changed from "Baby Shower & Seemantham Photography Bangalore" to "Baby Shower Photographer Bangalore & Seemantham | 35 Frames" so the primary keyword "Baby Shower Photographer Bangalore" appears as written. URL, canonical, H1, description and schema unchanged. Backup: `baby-shower-photography-bangalore.html.20261204s.bak`.

# Tamil wedding page added — 4 December 2026
New page: https://35framesphotography.com/tamil-wedding-photography-bangalore.html (title "Tamil Wedding Photographer in Bangalore | 35 Frames", self-canonical, FAQ + service schema, booking form connected like the Telugu page).
- Built from the Telugu page design. Text is Tamil-specific: Nalangu, Oonjal, Kashi Yatra, Maalai Maatral, Muhurtham, Saptapadi; Tamil Brahmin (Iyer/Iyengar), Mudaliar, Chettiar, Pillai, Nadar, Gounder families; nadaswaram and Tamil music for films. Prices as on the Telugu page (from ₹85,000; multi-day ₹1,65,000). No invented reviews or numbers.
- Photos are shared with the Telugu page and labelled generically ("Wedding Ritual", "South Indian Wedding Photography") because it can't be confirmed they show Tamil rituals. Swap in real Tamil wedding photos in Admin → page images (page key `svc-tamil-wedding`).
- `.htaccess`: removed the Tamil → main-wedding-page redirect (backup `.htaccess.20261204t.bak`). The Kannada redirect is unchanged.
- `sitemap.xml`: Tamil page added (backup `sitemap.xml.20261204u.bak`). All 46 sitemap URLs return 200.
- Menu and footer on 27 pages now link "Tamil Wedding" next to "Telugu Wedding" (backups `<page>.20261204u.bak`).
- "Tamil pages" (plural): only the main Tamil wedding page was added. A Tamil Brahmin / Iyer page or a Tamil blog guide would be next steps if wanted. The existing blog guide "Tamil Wedding Rituals: A Photography Guide to Every Key Moment" is not yet linked from the new page.
- After going live, the CDN still served the old Tamil → wedding-page 301 on the plain address for a few minutes; the site cache and CDN were cleared and the page now returns 200 on every request. A browser that visited the old redirect today may keep it until its own cache is cleared.

# Tamil Brahmin page and blog-guide link — 4 December 2026
- New page: https://35framesphotography.com/tamil-brahmin-wedding-photography-bangalore.html ("Tamil Brahmin Wedding Photographer in Bangalore | 35 Frames"; self-canonical; FAQ + service schema; booking form connected). Content is specific to Iyer and Iyengar weddings (Vratham, Kashi Yatra, Oonjal, Maalai Maatral, Kanyadaanam, Maangalya Dharanam, Saptapadi, Arundhati darshanam). Same prices as the other wedding pages; no invented reviews or counts. Page-image key: `svc-tamil-brahmin-wedding`. Added to `sitemap.xml` (47 URLs). Not added to the menu, to keep it short; reached from the Tamil page.
- The main Tamil page now links to the Tamil Brahmin page and to the existing blog guide "Tamil Wedding Rituals: A Photography Guide to Every Key Moment"; the Brahmin page links back to both. Backups: `tamil-wedding-photography-bangalore.html.20261204v.bak`, `sitemap.xml.20261204v.bak`.
- Same shared photos as the other wedding pages (generic labels). Overlap risk: the Tamil and Tamil Brahmin pages target close keywords; watch Search Console in a few weeks and merge if they compete.
