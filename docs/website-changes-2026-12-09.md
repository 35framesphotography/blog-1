# Website changes — 9 December 2026

## Opening hours updated to 8:30 AM – 10 PM (owner decision)
- 35framesphotography.com (static HTML): 28 files updated (visible text and schema `opens`/`closes`). Backups `<file>.20261209a.bak` (403 publicly). Days unchanged (Daily).
- New `llms.txt` published on 35framesphotography.com.
- 35frames.in: 16 files uploaded plus `llms.txt`. Days unchanged (Mon–Sat).

## PROBLEM: 35frames.in is a PHP site
`.html` files there run as PHP (header/footer from `includes/`, hours from `SITE_HOURS` in `includes/config.php`, content from the database, journal posts rendered by `journal-post.html`). The 16 page files were replaced with their *rendered HTML*, so:
- the PHP source of those 16 pages is overwritten; the `.20261209a.bak` copies are also rendered HTML, not source;
- `/contact.html` used to handle its own form POST; as static HTML the contact form no longer saves enquiries;
- admin/database-driven content on those pages (gallery, journal list, service images) is frozen;
- the four `/journal/*.html` posts still show the old hours (they are rendered from the database/footer).

Affected: index, about, contact, gallery, journal, services/{kids,baby,cake-smash,birthday,baby-shower,naming-ceremony,family}-photography, journal/{4 posts}.
Fix: restore those files from a Hostinger backup taken before 2026-12-09, then change hours in `includes/config.php` (`SITE_HOURS`) and any hours in the schema helper in `includes/functions.php`.

## Festival hours (owner decision)
Festival days only: 10 AM – 7 PM; all other days 8:30 AM – 10 PM. No dates given yet.
- Added as a plain-text line to https://35framesphotography.com/llms.txt (backup `llms.txt.20261209b.bak`).
- Not added to schema: `specialOpeningHoursSpecification` needs exact dates (validFrom/validThrough).
- Added to 35framesphotography.com/contact.html: contact card ("Festival days: 10 AM – 7 PM") and the FAQ answer (backup `contact.html.20261209b.bak`). 35frames.in not changed: waiting on the backup restore above.

## Stopgap contact-form handler on 35frames.in (owner approved)
`/contact.html` (currently my static copy, not the original PHP) now starts with a small PHP block: on POST it validates (name, 10–15 digit phone, occasion, optional email, honeypot `company`, 10-minute duplicate check per phone), then calls the site's own `save_enquiry()` (saves to admin list + emails ENQUIRY_EMAILS), and redirects to `/contact.html?sent=1` with a thank-you note. Invalid input re-shows the form with a message.
- Backup of the previous file: `contact.html.20261209c.bak`.
- Tested: GET 200, invalid POST shows message, honeypot 303, one real test enquiry ("TEST - please ignore", phone 9000000000) sent — delete it in /admin/.
- Going away once the original PHP `contact.html` is restored from backup.

## 35frames.in: PHP wrappers rebuilt (owner approved; no backup restore available)
No copy of the original PHP exists in the repo, so each of the 12 frozen pages (index, about, contact, gallery, journal, services/{kids,baby,cake-smash,birthday,baby-shower,naming-ceremony,family}-photography) was rebuilt as a PHP wrapper that sets `$page_title`, `$page_description`, `$page_path`, `$page_image`, `$page_has_hero`, `$page_body_class`, `$page_head_extra`, `$page_schema`, then calls the real `includes/header.php` and `includes/footer.php` around the existing page body. Service pages take their share image from the database again (`site_image()`), as the original did.
- Every wrapper was tested on a temporary root-level file first; its rendered output was byte-identical to the live page before deploy, and the live pages were byte-identical again after (all 12). Test files deleted.
- Backups of the frozen versions: `<page>.20261209d.bak` (403 publicly). Earlier rendered-HTML backups: `.20261209a.bak`.
- Shared header/footer/menu now come from `includes/` again. The page BODY is still frozen (gallery photos, journal list, FAQ text, service text): edits made in the admin will not show there until the original page files are restored.
- Each wrapper starts with an output filter that keeps the new hours (Mon–Sat, 8:30 AM – 10 PM) while `SITE_HOURS` (includes/config.php) and the schema in includes/header.php hold the old values. Harmless once those are updated.
- `/contact.html` has the stopgap form handler built into the wrapper (same behaviour as before, now inside the site header/footer).
- Still pending: the four `/journal/*.html` posts show 10 AM – 7 PM until `SITE_HOURS` (includes/config.php) and `"opens"/"closes"` (includes/header.php) are edited.

## Festival-days line on 35frames.in contact page
Added "Festival days: 10 AM – 7 PM" under the hours on https://35frames.in/contact.html (same wording as the .com contact page). Only that one line changed (verified by diff); form handler still works. Backup `contact.html.20261209e.bak`. Not added to the shared footer (that comes from `SITE_HOURS` in includes/config.php) or to schema (needs exact dates).

## 35frames.in journal posts: hours fixed without editing includes/
The four `/journal/*.html` posts are rendered by `journal-post.html`. The original was copied on the server to `journal-post-core.html` (byte-exact, 2,647 bytes; also the backup), and `journal-post.html` is now a small wrapper that applies the same hours filter (Mon–Sat 8:30 AM – 10 PM, schema 08:30–22:00) and then includes the core file unchanged.
- Tested on a temporary file first: output differed from before only in the three hours lines; unknown posts still return 404. Temp file deleted.
- Owner's edits to includes/config.php and includes/header.php were not on the server when checked (header.php still `10:00`/`19:00`, config.php unchanged size). If they are applied later, the filter becomes a harmless no-op.
- Rollback: copy `journal-post-core.html` over `journal-post.html`.

## Blog: FAQPage schema added to posts (35framesphotography.com)
Blog posts are served by `blog-post.php` from the database (`/blog/<slug>/`). Every post already had a visible FAQ (h2 "Frequently Asked Questions" or "FAQs", h3 question + answer), but only Article schema, no FAQPage.
- `blog-post.php` was copied on the server to `blog-post-core.php` (byte-exact, 22,503 bytes; also the backup). `blog-post.php` is now a small wrapper that runs the original unchanged and adds one `<script type="application/ld+json">` FAQPage block before `</head>`, built only from the post's visible Q&A text (nothing invented; skipped if no FAQ section, already has FAQPage, or the response is not 200).
- Tested locally on 17 saved posts (74 Q&As matched the page text exactly, page otherwise unchanged, idempotent), then on a temporary live file, then deployed. Temp file deleted.
- Live check: 35 of 38 published posts now have FAQPage schema matching their visible FAQ. New posts get it automatically if they use the same FAQ heading.
- Not covered (no FAQ on the page): `namakaranam-naming-ceremony-photography-guide`, `seemantham-valaikaappu-photography-guide`, `upanayanam-thread-ceremony-photography-guide`. They need a FAQ written in the admin first.
- Observation, not changed: the Article schema's `dateModified` changes on page load (already the case before this change).
- Rollback: copy `blog-post-core.php` over `blog-post.php`.

## Draft FAQs for the 3 posts without one
Drafted in `docs/blog-faq-drafts-2026-12-09.md` (4 Q&As each, copy-paste HTML). Nothing was published; answers use only facts already in each post. Owner to review and paste into the admin; the FAQPage schema then appears automatically.

## Homepage image weight (35framesphotography.com)

- Finding: Hostinger's CDN was re-encoding images and serving files several times larger than the stored originals (e.g. a 301 KB file served as 1.2 MB). The 21 homepage photos totalled 24.4 MB.
- Fix 1: added `assets/.htaccess` setting `Cache-Control: public, max-age=31536000, immutable, no-transform` on jpg/png/webp/gif, then cleared the server and CDN caches. Homepage images fell to 13.4 MB.
- Fix 2: one stored upload, `assets/uploads/img_6acf9f82565c98.18173332.jpg`, was 10.3 MB (3901x5851). Recompressed in place to 1600x2400, JPEG q82 progressive (454 KB). Original kept at `assets/uploads/img_6acf9f82565c98.18173332.jpg.20261209img.bak`. HTML unchanged (it already declares 1600x2400).
- Test file `assets/images/family/family-10.JPG` was restored byte-exact (backup `.20261209img.bak` remains).
- Not touched: `assets/uploads/img_6acf9fbc1a3bd6.14329700.jpg` (7.7 MB, not on the homepage; candidate for the same treatment if used elsewhere).
- Rollback: copy the `.bak` files back over the originals; delete `assets/.htaccess` to restore CDN transforms.

## Follow-ups: 35frames.in family images and .com HTML caching

- 35frames.in: `assets/images/family/family-photography-bangalore-{20,12,07}-lg.jpg` were 2560 px wide, 0.8-1.1 MB each. Resized in place to max 2000 px long side, JPEG q82 progressive (about 245-305 KB each). Originals kept as `<file>.20261209img.bak`.
- 35framesphotography.com root `.htaccess`: HTML `Cache-Control` changed from `no-cache, no-store, must-revalidate` (plus `Pragma: no-cache`, `Expires: 0`) to `no-cache, must-revalidate`. Browsers now revalidate with ETag/Last-Modified (cheap 304s) and back/forward navigation can reuse the page, but content stays fresh. Only the `.html` FilesMatch block changed; backup `htaccess.20261209cache.bak`. Verified: contact.html and homepage return the new header; blog post URLs still 200.
- Rollback: copy the `.bak` files back over the originals.

## FAQ sections added directly to the three remaining posts

- The admin saves of the FAQ drafts did not change the post bodies (only `updated_at` moved), so with the owner's go-ahead the FAQ HTML from `blog-faq-drafts-2026-12-09.md` was appended to the `content` column of `namakaranam-naming-ceremony-photography-guide`, `seemantham-valaikaappu-photography-guide` and `upanayanam-thread-ceremony-photography-guide` using a one-off, token-protected script in `api/`. The script skipped any post that already had a "Frequently Asked Questions" heading. It and its data file were deleted straight after (the URL now returns 404). Original bodies were saved locally before the change.
- Bug found and fixed in the `blog-post.php` FAQPage wrapper: when the FAQ was the last section of a post, the sidebar heading "Book a Session" was read as a question. The reader now stops at `</article>`. Rollback for the wrapper: `blog-post-core.php` is the untouched original.
- Verified: all 38 posts now emit FAQPage JSON-LD, none with stray sidebar entries.

## 35frames.in: database-driven parts of the pages are live PHP again

The original page sources could not be restored from a backup, so the frozen pages were rebuilt: the parts that came from the database are now generated by PHP again. Every change was tested on a temporary copy first, and its output was compared byte for byte with the live page before deploy (all identical; test files deleted). Previous versions: `<page>.20261209f.bak` (services, gallery, journal) and `<page>.20261209g.bak` (about, index, service banners).

Now dynamic:
- **Service pages** (kids, baby, cake smash, birthday, baby shower, naming ceremony, family): the "Recent sessions" gallery (`render_service_gallery`), the related-services row (`render_related_services`) and the banner photo (`site_image('service-banner-...')`, set from Admin > Site Images).
- **gallery.html**: the whole grid, built from the `gallery_images` table (ordered by category, sort order, id) followed by the static photos, as the original did. The first two photos load eagerly.
- **journal.html**: the post cards, from `journal_posts` (published, newest first).
- **about.html**: both photos, from the `about-photo-1` / `about-photo-2` site-image slots.
- **index.html**: 15 site-image slots that can be told apart by their current image (hero main/slides 2-3, kids-3 and family-1 packages, intro photo 1, film strip frame 8, story 1, the six service "series" slides, booking photo).
- `journal/*.html` posts and `journal-post.html` were already dynamic.

Still frozen (unchanged text, so admin edits will not show until rebuilt):
- The homepage text and the site-image slots that share an image with another slot, or that do not appear in the current homepage markup.
- The gallery filter buttons (fixed list of 7 categories), and the About, Contact and service page copy.
- Opening hours still come from the output filter at the top of each page, because `SITE_HOURS` in `includes/config.php` is still the old value.
- The contact form handler stays as built earlier.

Rollback: copy the matching `.bak` file back over the page.

## 35frames.in: opening hours now come from the includes

`SITE_HOURS` in `includes/config.php` is now `Mon – Sat, 8:30 AM – 10 PM`, and the schema in `includes/header.php` now says `"opens": "08:30"`, `"closes": "22:00"`. Only those lines changed (backups: `includes/config.php.20261209h.bak`, `includes/header.php.20261209h.bak`). Eight pages were fetched before and after; all were byte-identical, because the per-page output filter that had been supplying the new hours is now a harmless no-op. The filter can be removed from the 12 pages and `journal-post.html` later; it does nothing now.

## 35frames.in: per-page hours filter removed

With `SITE_HOURS` and the header schema now holding the new hours, the output filter at the top of the 12 pages and `journal-post.html` was removed. Backups: `<page>.20261209i.bak`. All 16 URLs checked (home, about, contact, gallery, journal, the four journal posts, the seven service pages) were byte-identical before and after; contact still shows Mon – Sat, 8:30 AM – 10 PM and the festival line.

## 35frames.in homepage: remaining image slots checked

The Cake Smash tile in the homepage "series" row is now driven by the `home-series-cake-smash-photography` Site Images slot (output byte-identical; backup `index.html.20261209j.bak`). That was the last slot-driven image still frozen.

Findings on the rest of the homepage:
- The live homepage uses only about 16 of the 66 slots in `includes/site_images.php` (hero main and slides 2-3, the six service series tiles, booking photo, intro photo 1, story 1, kids-3 and family-1 packages, film strip frame 8). The other slots (for example hero accent, cinema strip, portfolio prints, story 3, closer) hold uploaded images in the database but do not appear anywhere in the homepage markup, so changing them in Site Images has no visible effect on this page. That points to the slot list being ahead of, or different from, the homepage design.
- Seven images in the homepage markup (family-07, naming-24, family-12, naming-19, kids-cs01, the hero-01 social image and the intro grid) match no slot; they are fixed in the page itself.
- Making those admin-editable would need new slots and design decisions, so it was not done.

## Housewarming page: search terms and FAQ schema (35framesphotography.com)

Search Console (28 days to 7 Dec 2026) showed about 33 impressions and 1 click, all for house warming / Griha Pravesh queries, so `housewarming-photography-bangalore.html` was updated:
- `<title>` is now "House Warming & Griha Pravesh Photography in Bangalore | 35 Frames" (was "Housewarming Photography in Bangalore | 35 Frames"). The page never used the two-word spelling most queries use.
- Meta description now says "House warming and Griha Pravesh photography" (was "Housewarming and Gruhapravesham"), and `og:title` was updated to match. Phone number unchanged.
- Added FAQPage JSON-LD built word for word from the 5 visible FAQ items (no text invented). The page's visible content, headings and design are unchanged.
- Backup: `housewarming-photography-bangalore.html.20261209k.bak` (fix: copy it back over the page). Checked live: page 200, both schema blocks parse, FAQPage has 5 questions.

Other static pages with visible FAQs still have no FAQPage schema; not changed.

## Housewarming page: keywords added to the text

One sentence was added to the second paragraph of "Bangalore's Trusted Housewarming Photographers" on `housewarming-photography-bangalore.html`: "If you are looking for a photographer for housewarming or a Griha Pravesh photoshoot, we plan the day around your muhurtham and the order of your puja." It covers the search terms "photographer for housewarming", "housewarming photoshoot" and "griha pravesh photoshoot" (from Search Console) and repeats only what the FAQ already says about muhurtham timings. Nothing else on the page changed; the title, meta and FAQPage schema from the earlier update are intact. Backup: `housewarming-photography-bangalore.html.20261209l.bak`.

## SEO / GEO / AIO schema update (35framesphotography.com)

All edits are inside `<head>` only; page body bytes are unchanged (verified live). Server-side backups were taken as `<file>.20261209m.bak` before each upload.

- **FAQPage JSON-LD** added to 15 pages that had visible FAQs but no FAQPage schema: kids-photoshoot, haldi, baby-shower, naming-ceremony, birthday, telugu-wedding, family-photoshoot, contact, and the 7 `/bangalore/wedding-photographer-*` pages. Questions and answers are taken verbatim from the visible FAQ markup (question counts match the visible items); nothing was invented.
- **Service JSON-LD** added to 20 main service pages (wedding, maternity, pre-wedding, engagement, corporate, kids, haldi, baby-shower, naming-ceremony, housewarming, birthday, candid, telugu, tamil, kannada, seemantham, upanayanam, family). Uses each page's own title, description and canonical URL, `areaServed` Bangalore and the existing business as provider; no new claims. Location pages were left with LocalBusiness + FAQPage.
- **Open Graph tags** (title, description, type, url, image) added to `about.html`, `gallery.html`, `contact.html`, which had none. Image is the same default logo used on the other pages.
- Not done: review / aggregateRating schema (needs real rating data from the owner).

## Regional wedding pages: accuracy fixes (Telugu, Kannada)

Backups: `<file>.20261209n.bak` on the server. Visible text and the FAQPage JSON-LD were changed together so they still match.

- **Telugu:** sneak-peek timing aligned to 48–72 hours (it said 48 hours; Tamil and Kannada say 48–72). FAQ no longer says "Premium packages include same-day highlight edits"; the package list shows same-day editing only in the Luxury package, so it now says "Our Luxury package includes same-day editing". Kashi Yatra / Oonjal are now marked "(where followed)" since they apply only to some Telugu families.
- **Kannada:** FAQ on community customs now notes that the Kashi Yatre is followed mainly in Brahmin families and not in every community.
- Tamil page needed no accuracy changes. A fuller rewrite of the shared template sections needs real details from the owner and is pending.

## Regional wedding pages: rewrite of shared sections (Tamil, Telugu, Kannada)

Backups: `<file>.20261209o.bak` on the server. Only text that was identical or generic across the three pages was rewritten, using each community's own rituals. Prices, package contents, delivery times and the FAQ questions are unchanged. Visible text and the FAQPage JSON-LD were updated together.

- **Pre-wedding blurb:** now tied to each community's first ceremony (Nichayathartham, Pellikuthuru, Nischaya Tamboola).
- **"Customise Package" step:** now describes how that community's weddings typically run.
- **Tamil and Kannada coverage paragraph:** rewritten around the rituals where timing matters (Kashi Yatra, Oonjal, thali; Dhare Herdu, Mangalya Dharane).
- **Tamil and Kannada delivery wording (step 4 and FAQ):** reworded so the two pages no longer share sentences.
- Result: shared whole sentences between pages dropped from 10 (Tamil/Kannada) to 6; Tamil/Telugu and Telugu/Kannada share 2 each.
- Not done: new FAQs, community-specific facts about venues or past weddings, and portfolio labels (they may be tied to gallery categories). These need owner-supplied details.

## 35frames.in: title and description length fixes

Backups: `about.html.20261209p.bak`, `journal-post-core.html.20261209p.bak`.

- `about.html`: title shortened to "About 35 Frames Photography | Kids & Family, HSR Layout" (was 72 characters).
- `journal-post-core.html`: if "<post title> | 35 Frames" is over 70 characters, the `<title>` uses the post title alone; a meta description over 160 characters is cut at a word boundary with an ellipsis. The article text, H1 and Article schema still use the full title and excerpt. This fixed the two long journal titles and the one long description with no change to post content.
- Not changed: the empty `alt=""` on the homepage's lightbox image. It is a script-filled placeholder, not a content image.

## Search Console follow-up: couple photoshoot and candid wedding pages

Based on Search Console queries: "couple photoshoot in Bangalore" (310 impressions, 6 clicks, avg position 17) and "candid wedding photography Bangalore" (272 impressions, 0 clicks, avg position 41). Backups: `<file>.20261209q.bak` on the server. No new claims were added; all facts come from the pages themselves.

- **`pre-wedding-photoshoot-in-bangalore.html`:** new FAQ "How much does a couple photoshoot cost in Bangalore?" (₹20,000 to ₹65,000, taken from the existing pricing FAQ), added to both the visible FAQ and the FAQPage JSON-LD (7 to 8 questions). The services intro now links to the couple photography guide blog post.
- **`candid-photography-bangalore.html`:** title, meta description, og:title, H1 and the LocalBusiness/Service schema names now say "Candid Wedding Photography" (title 51 characters, description 159). Hero checked on desktop and mobile.
- **`wedding-photography-bangalore.html`:** the in-text link to the candid page now reads "Candid wedding photography". Nav and footer links are unchanged.
- Not done: a dedicated wedding videography page (needs owner-supplied details such as sample film links).

## Phone Call / WhatsApp bottom bar

The 2 Dec phone bar was no longer in the live `styles.css` (file dated 15 Oct), so phones only had two small floating circles (46px, labels shown on hover only). Replaced on phones with a full-width bottom bar.

- **`assets/css/styles.css`:** block appended at the end, `@media (max-width: 768px)` only. `.floating-btns` becomes a fixed bar at the bottom: orange "Call Us" (left) and green "WhatsApp" (right), each at least 54px high with the label always visible, iPhone safe-area padding, bottom padding added to `body`, and `#backToTop` moved above the bar. No HTML change: the existing `tel:` / `wa.me` links, `generate_lead` Analytics event and enquiry click tracking are untouched. Desktop keeps the floating circles. Backup: `assets/css/styles.css.20261209.bak`.
- **Cache version bump:** `styles.css` is cached for 30 days, so the link now reads `styles.css?v=20261209` on all 50 sitemap pages. 32 static pages edited (the 27 that had no `?v=` got one; the 23 with `?v=20261117` were changed). Originals in `_backup_cssver_dec9/`.
- **Blog posts (18):** one line added to the `__faq_schema_filter` function in `blog-post.php` that adds `?v=20261209` to the `styles.css` link. `blog-post-core.php` untouched; FAQPage markup still present. Backup: `_backup_cssver_dec9/blog-post.php.bak`.
- **Checked:** homepage at 390px wide shows the bar; all 32 static pages and 18 blog posts return 200 with the new version. Not checked: `/services/` was patched but not in the live check; pages outside the sitemap not touched.
