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

## 2026-12-03 ~02:55 UTC: 35framesphotography.com found rolled back
- A check of the live site and the server files showed that the 2 December work on 35framesphotography.com is gone. The server holds an older copy of the site (sitemap.xml last changed 2026-10-13).
- Missing on the server: every `.bak` backup, `/gallery/*` pages, `llms.txt`, the new homepage (title is back to "35 Frames Photography | Luxury Photography Services"), the new logo, and the "GSC old addresses" redirect block in `.htaccess`. Old Search Console addresses (/contact/, /about-us/, /portfolio-category/*, the cost-blog .html) return 404 again.
- `sitemap.xml` lists /blog/product-photography-for-small-businesses/, which returns 404.
- No Git deployment is linked to the site, so a Git deploy did not cause this. Likely a backup restore or file upload from hPanel.
- 35framesphotography.in still redirects (301) to the .com site.
- Nothing was changed on the server during this check.

## 2026-12-03: fixes on the rolled-back .com site
The backup restore had not happened yet, so these fixes were made on the current (older) site. Backups of every changed file: `<file>.20261203b.bak` (403 publicly). If a backup is restored later, it replaces these files, so check them again afterwards.
- `.htaccess`: redirects for the old addresses still listed in Search Console. /contact/ and /contacts → /contact.html; /about-us/ → /about.html; /services/wedding/ and /portfolio-tag/wedding/ → wedding page; /portfolio-category/* and /type/gallery/ → /gallery.html; the old top-10 blog → /blog/how-to-choose-best-photographer-in-bangalore/; the old pregnancy blog → maternity page; /blog/wedding-photography-cost-bangalore.html → /blog/how-much-does-wedding-photography-cost/; /blog/product-photography-for-small-businesses/ → /product-photography-in-bangalore.html (that page exists on this version); /layouts/footer-simple/ → 410 Gone.
- `sitemap.xml`: removed /blog/product-photography-for-small-businesses/ (it was a 404). 46 URLs, all return 200.
- contact.html: the map and the "Get directions" button pointed to Delhi (28.69, 77.29). Both now point to the HSR Layout studio (12.9169, 77.6339), the same as the other pages.
- Broken photos fixed: family page (4 photos → `family/family-1..4.JPG`), candid page (Couple-6.JPG does not exist → Couple-12.JPG), /services/ (product-1.jpg → corporate-3.JPG).
- Product page: its 4 photos linked to files with no extension. They now show `corporate/corporate-1, 2, 5, 9.JPG`, with the alt text "Commercial photography by 35 Frames, Bangalore". There are no product photos on the server, so the old labels (cosmetic, jewellery…) are no longer used.
- Checked afterwards: all 46 sitemap URLs return 200, all images on the changed pages load, and 91 of the 92 Search Console addresses end on a working page (/layouts/footer-simple/ is 410 on purpose).

Still wrong on this version (fixed in the 2 Dec work, needs the backup or a redo):
- Titles over 65 characters on 22 pages and descriptions over 160 characters on 25 pages.
- Large photos again (for example `35F00173 (1).JPG` is 22 MB, an engagement photo is 10.5 MB).
- Old homepage, old logo, no gallery pages, no Tamil/Kannada/pre-wedding pages, no llms.txt.

## 2026-12-03: no backup available, rebuilding on the current site
The owner has no backup from after the 2 December work, so the lost changes are being redone on the current site. Backups of each replaced file are on the server (403 publicly).
- **New logo** on 35framesphotography.com again, from docs/logo-2026/: 35-Frames-Photography.png, favicon.ico, apple-touch-icon.png, plus favicon-16/32/48 PNGs made from the circle mark. Old files: `.20261203c.bak`. CDN cache cleared. The menu and main footer already turn the logo white. 14 pages (area pages, Haldi, Baby shower, Naming, Housewarming, Birthday, Candid, Telugu) use `bl-footer-logo`, which had no filter, so the black logo was invisible on the dark footer. An inline `style="filter:brightness(0) invert(1)"` was added to that image on those 14 pages (backups `.20261203c.bak`). Checked on desktop and phone.
- **Titles and descriptions** on 25 pages (homepage, wedding, Telugu, candid, pre-wedding, haldi, ceremonies, kids, family, couple, maternity, corporate, product, /bangalore/, /services/ and the 7 area pages): titles ≤60 characters and descriptions ≤155, no "Best…", phone number kept. Same text in og/twitter tags. Homepage title: "South Indian Wedding Photographer in Bangalore | 35 Frames". Backups `.20261203d.bak`. Checked live: all match, JSON-LD valid, canonicals kept, no noindex.
- **llms.txt** added (studio address, phone, Gmail address, map, Instagram, Facebook, 35frames.in, links to every service and area page). All links return 200. YouTube is not listed because its address is not on this version of the site.
- **Photos not recompressed:** the Hostinger CDN already resizes them (1600 px) and serves WebP (the 22 MB photo reaches browsers as about 300 KB). The CDN does not give out the full originals, so they could not be backed up before replacing; left as they are.
- **Snapshot:** a copy of the public pages, CSS, JS, sitemap, robots.txt, llms.txt and .htaccess is in `docs/site-snapshot-2026-12-03/`, to restore from if the server is rolled back again.

Still not redone (only screenshots of them exist): new homepage design, Phase 1–3 page redesigns, gallery pages, Tamil/Kannada pages, menu changes, gold colours, phone Call/WhatsApp bar.

## 2026-12-03: About page, menu logo, homepage preview
- **About page had a made-up team:** "Founded in 2004 by photographer Rajesh Kumar", plus "Priya Sharma" and "Amit Patel", shown with photos of client couples. Replaced with Somu as founder and lead photographer since 2004, "a small team from our studio in HSR Layout", and a real Google review that names him (Sowmya S.). No portrait until the owner sends one. Backup `about.html.20261203e.bak`. Checked on desktop and phone.
- **Menu logo:** on About, Contact, Gallery and the wedding page the long menu squeezed the logo to 23 px wide at 1280 px, and to nothing between 993 and 1100 px. Added to the end of styles.css: the logo no longer shrinks, and on 993–1300 px screens the menu is a little tighter so it fits (backup `styles.css.20261203f.bak`). Checked at 993–1366 px and on phone.
- **Google profile (read through Windsor):** 4.6★ from 63 reviews; pin 12.9169, 77.6339 (the homepage schema had 12.9116, 77.6412); hours 9 AM–9 PM every day (some pages say Mon–Sat 10–7); profile opening year 2010 (the site says since 2004). Two 1-star reviews from July 2025 describe a no-show after advance payment.
- **Watermark:** photos in assets/images/family/ carry a "dB" watermark, which may be another studio's. They are used on the family, naming, housewarming and baby shower pages. Owner to confirm.
- **Homepage preview (noindex):** /p5-preview-home.html, rebuilt from the approved 2 Dec design. Hero, 2004 / 1,500+ / 4.6★ (63 reviews) strip, 3 real Google reviews, "Every ritual" (Muhurtham wedding-13, Kashi Yatra wedding-12, Nalangu wedding-6, Blessings wedding-8, Getting ready wedding-14, Flower shower wedding-1), "What else we photograph", Somu section, 5 FAQs (+ FAQPage schema), "from ₹85,000" booking section and form, phone Call/WhatsApp bar, new menu. LocalBusiness schema uses the Google pin and hours. The form saves to Admin → Enquiries through /api/enquiries.php (tested with the request intercepted, so no test enquiry was created). No errors, broken images or sideways scroll on desktop, iPhone SE and iPhone 13. Copies in docs/homepage-rebuild-2026-12-03/. Not live yet.
- **New homepage LIVE (2026-12-03):** the owner approved the preview. index.html replaced (noindex removed); old homepage saved as `index.html.20261203g.bak` (403 publicly). Preview file deleted (404), cache cleared. Checked live on desktop and iPhone 13: one H1, no noindex, canonical https://35framesphotography.com/, LocalBusiness + FAQPage schema valid, no errors, no broken images, no sideways scroll, form posts correctly (tested with the request intercepted).
- Owner confirmed the "dB" watermarked photos in assets/images/family/ are 35 Frames' own.
- Note: on this restored version `api/enquiries.php` only saves enquiries to the admin panel; it does not email the studio (the 2 Dec version did). Check Admin → Enquiries until email is added back.
- **Enquiry email alerts restored (2026-12-03):** `api/enquiries.php` now emails 35framesphotography@gmail.com for every website form enquiry, from "35 Frames Website <noreply@35framesphotography.com>" (domain SPF/DKIM/DMARC already set up for Hostinger mail). The email lists name, phone, email, service, date, venue, budget, page and message, adds a WhatsApp link for the phone number, and sets Reply-To to the customer's email when it is valid. Call/WhatsApp button clicks are still only logged in Admin, not emailed. Line breaks are stripped from header fields so they cannot inject headers, and a failed email does not stop the enquiry being saved. Old file saved as `api/enquiries.php.20261203h.bak`. Tested with one real enquiry named "TEST - email alert check (please delete)": saved (ref enq_6b10f9e845a744.55854081) and the email reached the Gmail Inbox (not spam) within seconds. **Delete that test enquiry from Admin → Enquiries.** Copy of the code: docs/site-snapshot-2026-12-03/api/enquiries.php.
