# Website changes — 2 December 2026

Record of changes made on the Hostinger sites during the website audit.
Every replaced file has a backup on the server (blocked from public view).

## 35framesphotography.in
- Whole site permanently redirects (301) to https://35framesphotography.com/
- Backup of old redirect settings: `.htaccess.bak-20261202`

## 35framesphotography.com
- 32 pages + blog template + `llms.txt`: public email changed to
  35framesphotography@gmail.com; full studio address; corrected map location;
  YouTube added to official profiles. Backups: `<file>.20261202.bak`
- 92 photos recompressed (109 MB → 26 MB, same filenames).
  Originals: `_originals-20261202/` (access denied to the public)
- 6 missing blog cover photos replaced with existing studio photos
  (files `assets/uploads/img_6b0*.jpg`)
- Phone layout: gallery shows photos on first screen; Call/WhatsApp bottom bar;
  blog titles below the menu. Block appended to `assets/css/styles.css`
  (backup `styles.css.20261202.bak`); stylesheet version bumped to `?v=20261202`
- Homepage preview page (deleted after launch): `/home-preview-20261202.html` — filled with real Google rating (4.6/63), 3 real reviews, ₹85,000 starting price, Somu text from About page
  — screenshots in `docs/homepage-preview/`

## 35framesphotography.com — galleries
- Gallery: invented captions ("Baraat Arrival" etc.) removed; homepage `?category=` links open
  the right category. Backup `gallery.html.20261202b.bak`
- Five separate gallery pages (new): `/gallery/weddings/`, `/gallery/engagement/`,
  `/gallery/maternity/`, `/gallery/kids-family/`, `/gallery/corporate/` — photos written into
  the page for Google, refreshed from the admin gallery on load
- `gallery.html`: "Choose a gallery" tiles added above the existing filtered grid
- Homepage "View Gallery" links now go to the matching `/gallery/...` page (backup `index.html.20261202b.bak`)
- `sitemap.xml`: 5 gallery URLs added (backup `sitemap.xml.20261202.bak`)

## 35framesphotography.com — SEO (Problem 3)
- New Google descriptions (≤155 chars, no "Best…") on 26 pages; matching schema descriptions
- Titles: "Wedding Photographer in Bangalore", "Tamil/Telugu/Kannada Wedding Photographer in Bangalore",
  "Candid Wedding Photography Bangalore" (candid page heading updated too)
- Main wedding page: new "Choose your wedding" section linking Tamil, Telugu, Kannada, candid,
  pre-wedding and the wedding gallery; 12-photo portfolio (wrong labels removed); new intro text
- "See more of our work" gallery button on 23 service and area pages
- Backups of all 26 pages: `<file>.20261202c.bak`
- 7 area pages: own set of 8 photos each (no repeats, honest labels), real Google rating
  (4.6 from 63 reviews) and 3 real Google reviews (first name + initial), gallery link

## 35framesphotography.com — new homepage (live)
- Homepage replaced with the approved preview design: trust strip (4.6★/63 reviews, 3 real reviews),
  "Every ritual" section, themed photo sets, Somu section, FAQ, booking section (from ₹85,000)
- Booking form saves to Admin → Enquiries and emails the studio (same system as before)
- Previous homepage backup: `index.html.20261202d.bak`
- Homepage title "South Indian Wedding Photographer in Bangalore | 35 Frames" and new description
  mentioning candid photos and wedding films (backup `index.html.20261202h.bak`)

## 35framesphotography.com — brand positioning (Problem 4)
- Menu on 39 pages: Weddings ▾ (+ Haldi, "Candid Wedding Photography"), Ceremonies ▾ (Seemantham,
  Naming, Housewarming), "Portraits" → "More ▾" (Maternity, Couple, Kids, Family, Birthday, Corporate),
  button "WhatsApp / Book" → "Check your date" (pre-filled WhatsApp message). Backups `*.20261202e.bak`
- Kids, family and birthday pages: line linking to 35frames.in as the kids & family specialist
- Gold brand colours site-wide (orange → gold in 5 stylesheets and inline styles); dark text on solid
  gold buttons/badges for readability; stylesheet version `?v=20261202g`.
  Backups: `assets/css/*.css.20261202g.bak`, pages `*.20261202g.bak`

## Phase 1 redesign — LIVE (wedding, Tamil, Telugu, Kannada, candid)
- New design live on 5 pages; same address, title, description, H1, FAQs and schema as before.
  Booking forms connected (Admin → Enquiries + email). Backups `<page>.20261202i.bak`.
- ₹85,000 package aligned on Tamil/Telugu/Kannada pages to match the main wedding page
  (includes traditional videography + 50-page album). Previews of these 5 deleted.
- Pre-wedding page live in the new design with prices ₹26,700 (outdoor) · ₹65,000 (cinematic) ·
  premium on request; FAQ answer and its schema updated to match. Backup `.20261202i.bak`.

## Phase 3a/3b — LIVE (10 pages)
- Haldi, Baby shower, Naming, Housewarming, Birthday, Maternity, Couple, Kids, Family, Corporate in the
  new design. Same address/title/description/H1/FAQs/packages; forms connected. Backups `.20261202k.bak`.
  Previews deleted. Open: Birthday/Naming/Baby shower start at ₹10,000 here vs ₹7,999/₹8,999/₹9,999
  on Google profile and 35frames.in.

## Phase 2 redesign — LIVE (About, Contact)
- New design; same address and title; new specific Google descriptions. Contact form: name,
  WhatsApp, date, 13 enquiry types, optional note (budget dropdown removed). Forms connected.
- Backups `about.html.20261202j.bak`, `contact.html.20261202j.bak`. Previews deleted.

## Phase 1 redesign — hidden previews (history)
- `/p1-preview-wedding-photography-bangalore.html` and the Tamil, Telugu, Kannada, candid and
  pre-wedding equivalents (`/p1-preview-<page>.html`), noindex. Same headings, FAQs and packages
  as the live pages; new homepage design. Screenshots in `docs/phase1-preview/`.
- Price decision: website prices stay (Basic ₹85,000 · Premium ₹1,65,000 · Luxury on request);
  Google profile to be updated to match.

## 35frames.in
- Phone Call/WhatsApp bar, shorter intro bands, viewfinder corners hidden on phones
  (`includes/header.php`, `assets/css/theme.css`; backups `*.20261202.bak`)
- Gallery headline: "Recent shoots from real families"

## Email
- info@35framesphotography.com forwards to 35framesphotography@gmail.com (copy kept)

## Still to do (owner)
- Google Business Profile: check address / phone / website / email
- Search Console: Change of address .in → .com
- Read the 10 older messages in the info@ mailbox
- Confirm the ritual photos on the homepage; send real couple stories when available

## Phase 3c: previews (not live yet)
- 9 pages redesigned: the 7 Bangalore area pages, /bangalore/ (all areas) and /services/ (all services). URL, title, description, canonical, H1, FAQ and schema are unchanged.
- Previews (noindex) are at /p3c-preview-*.html. They load on phone and desktop with no errors, broken images or sideways scroll.
- Live fix: styles.css now shows venue/location lists in 2 columns on phones instead of 4 squeezed ones (backup styles.css.20261202l.bak). This affects the wedding, pre-wedding, maternity, couple, kids, family and corporate pages.
- **Phase 3c LIVE (2026-12-02):** the 9 pages are published. Backups of the old pages are saved as `<page>.20261202m.bak` (blocked from public access). Previews deleted and cache cleared. Each live page matches its built file, has no noindex and keeps its canonical, with no errors on phone or desktop.

## Phase 3d: blog previews (not live yet)
- blog.html redesigned in the gold design. Title, description, canonical and H1 are unchanged. A fixed "Start with these guides" row (wedding cost plus the Tamil, Telugu and Kannada ritual guides) gives Google crawlable links. Article cards are now real links instead of click handlers, the view counts are gone, and topic chips filter the list (they scroll sideways on phones). A booking band sits at the bottom.
- blog-post.php redesigned. The PHP that loads posts and builds the schema is unchanged. New: a photo hero, a readable article column, and a "Planning your own?" box linking to the matching service page. There is also "More from the blog" (3 related posts, from a new read-only query), and a booking form with the event type chosen from the post's category. The 404 state is kept.
- Previews: /p3d-preview-blog.html and /p3d-preview-blog-post.php?slug=<slug>. Tested with 3 real posts and one missing slug (404) on phone and desktop: no errors, broken images or overflow. Note: opening a post in the preview adds 1 to its view count.
- Removed a stray `blog-post.php.new` from the server (it showed the template's PHP source publicly; there were no passwords in it). A local copy is kept.
- **Phase 3d LIVE (2026-12-02):** blog.html and blog-post.php are published. Backups are saved as `<file>.20261202n.bak` (blocked publicly, 403). Previews deleted and cache cleared. Checked the list and 3 live posts plus a 404, on phone and desktop: canonicals are correct, no noindex, no errors. With the request intercepted, the booking form on a post sends "Maternity (blog-post page form)".

## Phase 4: new logo (preview)
- The owner supplied the new logo (circle "35" mark with FRAMES / PHOTOGRAPHY, 4000×4000 JPG). It was cut out to a transparent 800×800 PNG; the site's CSS turns it white. Also made: a gold 1200px version, a favicon (16/32/48 .ico), an apple-touch icon (from the circle mark, on white) and a 1200×1200 share image on white.
- Uploaded alongside the current files, so nothing live changed: assets/images/35-frames-logo-2026.png and assets/images/fav2026/*. The homepage preview with the new logo is /p4-preview-logo.html (noindex).
- **Logo LIVE on 35framesphotography.com (2026-12-02):** assets/images/35-Frames-Photography.png, favicon-16x16.png, favicon-32x32.png, favicon.ico and apple-touch-icon.png were replaced, with the old files saved as `.20261202o.bak`. The preview was deleted and the cache cleared. Checked that the new logo shows in the menu and footer on the homepage, a blog post and an area page. A copy of the logo files is in docs/logo-2026/. 35frames.in is not changed yet.
- **Logo LIVE on 35frames.in (2026-12-02):** that site shows the logo in a small white circle next to the "35 Frames" wordmark, so it uses the circle mark only. Replaced assets/images/logo/logo.png (220×220) and icons/favicon.svg, favicon-16.png, favicon-32.png and apple-touch-icon.png. Backups are saved as `.20261202o.bak` (403 publicly) and the cache was cleared. Checked on phone and desktop. Copies are in docs/logo-2026/35frames.in/.

## 2026-12-03: old addresses from Search Console
- On the server, .htaccess already had a block "GSC old addresses still in Google (added 2026-12-02)", saved at 17:18 UTC on 2026-12-02. It was not added from this conversation, and it covered 11 of the 13 broken addresses.
- Added the 2 missing redirects: /blog/wedding-photography-cost-bangalore.html → /blog/how-much-does-wedding-photography-cost/, and /blog/product-photography-for-small-businesses/ → /corporate-photography-in-bangalore.html. Backup: .htaccess.20261203a.bak.
- Checked all 92 addresses in the export: 91 now end on a working page. /layouts/footer-simple/ returns 410 Gone on purpose (an old theme file, not a page).

## Premium design refinement — hybrid ivory (2026-12-03, NOT LIVE)
- Direction chosen: hybrid. The hero, menu, footer and booking block stay charcoal. Reviews, rituals, stories, about and FAQ become warm ivory editorial sections. Accent is champagne gold (#C9A25C, with #7E602E for text on ivory). Headings use Cormorant Garamond and body text stays Inter.
- Built as one extra stylesheet, `assets/css/premium.css`, loaded after styles.css. Removing its `<link>` reverts the design. Source is in `docs/premium-refinement/premium.css`.
- Preview page: `preview-premium.html` is a homepage copy with noindex and no GA/Clarity. **Uploaded** with `assets/css/premium.css` (both are new files; no live page was changed). premium.css has to be linked just before `</head>`, after the homepage's inline `<style id="pv-style">`, otherwise the inline rules win.
- Checked on desktop (1440px) and iPhone 13: no script errors, no sideways scrolling, and all images load. Screenshots: `docs/premium-refinement/preview-desktop.jpg` and `preview-phone.jpg`.
- Screenshot note: performance.css sets `img { content-visibility: auto }`, so full-page headless screenshots show off-screen photos blank. Visitors are not affected. Screenshots must override it.
- Next: owner approval, then add the link to index.html and adapt it for the other page templates.
