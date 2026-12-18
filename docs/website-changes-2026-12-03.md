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

## Google titles and descriptions for near-page-1 pages (live)

Changed `<title>`, meta description, og:title/description and twitter:title/description only (6 lines per page). Backups: `<page>.20261203s.bak` (403 publicly). Served pages verified byte-identical to the uploaded files; cache cleared.

| Page | New title | New description |
|---|---|---|
| couple-photoshoot-in-bangalore.html | Couple Photoshoot in Bangalore from ₹9,999 \| 35 Frames | Couple photoshoots in Bangalore from ₹9,999 for anniversaries, pre- and post-wedding sessions. Relaxed, candid portraits. See packages and book. |
| housewarming-photography-bangalore.html | Housewarming & Griha Pravesh Photographer, Bangalore | Housewarming, Griha Pravesh and Gruhapravesham photography in Bangalore from ₹8,999: homam, rituals, family and your new home. See packages. |
| naming-ceremony-photography-bangalore.html | Naming Ceremony Photography Bangalore \| from ₹10,000 | Naming ceremony (Namakaranam) photography in Bangalore from ₹10,000: the rituals, the cradle and the whole family, candid and traditional. |
| baby-shower-photography-bangalore.html | Baby Shower & Godh Bharai Photography Bangalore | Baby shower, Seemantham, Godh Bharai and Valaikaappu photography in Bangalore from ₹10,000: rituals, family and candid moments. |
| haldi-photography-bangalore.html | Haldi Ceremony Photographers Bangalore \| from ₹9,999 | Haldi and Nalangu photography in Bangalore from ₹9,999: colour, laughter and family, photographed candidly. See packages and book. |
| bangalore/wedding-photographer-hsr-layout.html | Photo Studio & Wedding Photographer in HSR Layout | Our photo studio is in HSR Layout 5th Sector, Bangalore. Weddings, couple, baby and family shoots, candid and traditional. Call or WhatsApp. |
| bangalore/wedding-photographer-koramangala.html | Wedding Photographer & Photo Studio near Koramangala | Wedding and event photographer for Koramangala, Bangalore, close to our HSR Layout studio. Candid and traditional South Indian weddings. |

Blog post `/blog/best-photography-spots-in-bangalore/` is rendered by blog-post.php from the database (`seo_title`, `seo_description`), so it is changed in Admin → Posts → editor (SEO Title / SEO Description), not by file upload. Proposed: "9 Best Photography Spots in Bangalore (2026 Guide)".

Before/after baseline for review in ~4 weeks: Search Console Dec 2025–Nov 2026 in `docs/search-console-2026-11/`.

## Site rollback and rebuild (2026-12-03, 06:00–06:45 UTC)

- Between 02:00 and 06:11 UTC the whole of public_html on 35framesphotography.com was found replaced by a 13 Oct 2026 copy (premium.css, gallery category pages, Tamil/Kannada pages, server backups all gone). No Git deploy was involved. Another session (branch `ccr-de2ffa43-sf98jw`) had already found the rollback at 02:55 and rebuilt fixes on the server by 05:11.
- At this session's request the owner then ran two hPanel file-backup restores. Both restored the same 13 Oct copy, which also wiped that session's rebuild. Lesson: only one session should change the live server at a time, and restores need checking first.
- Before rebuilding, all 65 text files on the server were downloaded (scratchpad only).
- Rebuild uploaded (48 files, all verified byte-identical as served, cache cleared):
  - Base: the other session's `docs/site-snapshot-2026-12-03/` (About page with Somu, contact map fix, broken-photo fixes, titles, llms.txt, robots, .htaccess redirects, styles.css menu-logo fix, api/enquiries.php with email alerts).
  - On top: this session's copies of the pages live at 02:00 UTC with premium.css v5: homepage; wedding, Tamil, Telugu, Kannada; pre-wedding, candid, haldi; plus the 7 Google-title pages (couple, housewarming, naming, baby shower, haldi, HSR, Koramangala).
  - Links to the lost /gallery/<category>/ pages now point to /gallery.html; .htaccess 301s those addresses to /gallery.html.
  - The founder photo (assets/images/team/somu-founder-lead-photographer.jpg) was lost; the homepage About block shows wedding-13.JPG until a portrait is sent.
  - sitemap.xml: added Tamil and Kannada pages (48 URLs, all 200).
- Not recoverable from any copy: the 4 gallery category pages, the founder photo, and the other session's 03:30 rebuilt homepage/wedding page/phone-menu fix (it never saved them; the premium versions from 02:00 are live instead).
- Full copy of what is now live: `docs/site-snapshot-2026-12-03-rebuild/` (.htaccess saved as htaccess.txt).

## Old dark design back live (2026-12-03, ~07:00 UTC)

Owner asked for the original dark design (as on 30 November) and approved the preview.
- 14 files changed: homepage = original 13 Oct homepage ("Timeless Elegance. Unforgettable Stories.") with the newer title/description and corrected map coordinates; wedding, Telugu, pre-wedding, candid, haldi, couple, housewarming, naming, baby shower, HSR, Koramangala pages = old design from the other session's snapshot (with its fixes) plus the 7 approved Google titles; sitemap (46 URLs, Tamil/Kannada removed); .htaccess (Tamil/Kannada pages 301 → wedding page).
- Kept: About page with Somu, contact map fix, enquiry email alerts, redirects, llms.txt, styles.css menu-logo fix.
- premium.css stays on the server but no page loads it. The premium version is saved in `docs/site-snapshot-2026-12-03-rebuild/`.
- Verified: every page served byte-identical to the upload, 46 sitemap URLs return 200, redirects work, cache cleared.
- Left as in the original: homepage shows info@35framesphotography.com in the contact block, and the footer credit "Design & Develop By Digital Marketing Company in Jaipur".
- Copy of what is live: `docs/site-snapshot-2026-12-03-old-design/`.
- Email shown on the homepage and 10 page footers changed from the info@ address to the studio Gmail address (owner request).

## Photo resizing preview (not live)

- WebP copies of 289 homepage and gallery photos were uploaded to `assets/webp/<original path>.webp` (long edge up to 1600 px, quality 80). No live page uses them yet.
- Preview pages (noindex): `/preview-photos-home.html` and `/preview-photos-gallery.html`.
- Incident: the first batch was placed next to the originals. `api/gallery.php` lists every file in each category folder, so the live gallery briefly showed 12 duplicate photos. They were deleted within about 30 minutes and the cache was cleared. Copies now live only under `assets/webp/`, which the gallery doesn't scan.
- Full-scroll photo download (desktop): home 11.0 MB → 3.5 MB; gallery 16.3 MB → 6.0 MB.
- Mobile Lighthouse, 2 runs each: home 93/97 → 96/99 (LCP 2.9/2.3 s → 2.5/1.8 s); gallery about the same (89/90 → 90/88, LCP 3.5 s).
- Quality comparison: `docs/photo-quality-compare.jpg`.

## Experience wording (made by another session, merged from PR #2) made consistent ("since 2004" / "over 20 years")
- The sites mixed "over two decades", "over 22 years" and "22+ years". All now say "over 20 years"
  in sentences and "20+" in the number tiles, which stays true each year and matches "since 2004".
- 35framesphotography.com, 26 pages: homepage ("With over 20 years of experience", tile 20+), About
  (2 sentences), main wedding page (tile, "Over 20 years of hands-on…", badge "Over 20 Years of
  Experience"), maternity (tile + badge), all other service pages, the 7 area pages, /bangalore/ and
  /services/ (tile 20+). Backups: `<file>.20261203b.bak` (403 publicly).
- 35frames.in homepage: tile 22+ → 20+. Backup `index.html.20261203b.bak` (403 publicly).
- "Since 2004" lines left as they are. Cache cleared on both sites; all 63 sitemap pages re-checked:
  no old wording left.

## Noticed, not changed
- /tamil-wedding-photography-bangalore.html and /kannada-wedding-photography-bangalore.html return 404:
  the files are not on the server, are not in the sitemap, and the main wedding page no longer links them,
  although the 2 Dec log records them as live.

## 5 Dec: enquiry email restored + form protection (LIVE, approved by the owner)
- Found that the other chat's 4 Dec rebuild (about 20:28 UTC) had put back an old `api/enquiries.php` with no email part. Form enquiries from then until the fix were saved in Admin but not emailed.
- New `api/enquiries.php` (copy in `docs/live-code-2026-12-05/api/`) does five things:
  - Restores the email to the studio Gmail.
  - Supports a hidden honeypot field `website`. No form has the field yet.
  - Requires a name plus a phone number or an email for form enquiries.
  - Allows at most 5 form enquiries and 30 call/WhatsApp clicks per visitor per hour.
  - Sends the email before the database insert, so a database error can't lose an enquiry.
- CORS in `api/enquiries.php` and `api/auth.php` is limited to 35framesphotography.com and www (it was `*`).
- `api/auth.php`: the session cookie is now Secure, HttpOnly and SameSite=Lax. Not copied to the repo because it holds the admin login.
- Backups on the server: `api/enquiries.php.20261205.bak` and `api/auth.php.20261205.bak` (both return 403 publicly).
- Live checks: an enquiry without a name is rejected (422); the enquiry list without login is refused; other websites get no CORS access; the cookie flags are set. A test enquiry "TEST - Claude check" was sent.

## 6 Dec: admin login protection re-applied (LIVE, approved by the owner)
- The chat "35 Frames Photography SEO ranking" replaced `api/auth.php` and `api/enquiries.php` on 5–6 Dec. Its enquiry code keeps the email and spam protection, so it was left as it is.
- `api/auth.php`, applied to the current live file:
  - The session cookie is Secure, HttpOnly and SameSite=Lax.
  - The session id is renewed at each successful login.
  - CORS is limited to 35framesphotography.com and www (it was `*`).
- Backup: `api/auth.php.20261206z.bak` (403 publicly). Checked live: cookie flags present; a wrong login is refused; other websites get no CORS access; /admin/ loads.

## 7 Dec 2026: studio Gmail restored and missing photo fixed (this chat)

- **Email.** The 6 Dec script `fix-consistency-dec6.php.`, left on the server by another chat, had replaced the studio Gmail with info@35framesphotography.com in 39 HTML files (92 occurrences). I switched all 101 info@ occurrences in those 39 live files back to the studio Gmail. That covers visible text, mailto links and JSON-LD `email`. `api/` was not touched (mail sender unchanged).
- **Photo.** `assets/images/wedding/wedding-24.JPG` doesn't exist on the server, so I replaced it with `wedding-29.JPG` on `bangalore/wedding-photographer-electronic-city.html` and `bangalore/wedding-photographer-sarjapur-road.html`. There are now no broken images on either page.
- **Honeypot.** No change needed: `assets/js/main.js` already adds `input[name=website].hp-field` to every form and `blog-data.js` sends it. I checked this live on 5 forms.
- **Backups:** `<file>.20261207.bak` next to each of the 39 files, all returning 403. I confirmed live files were unchanged before upload, checked every upload byte-for-byte, and cleared the cache.
- **Script removed (user approved):** `fix-consistency-dec6.php.` was deleted from the server. It was unchanged from the copy I reviewed, and it now returns 404. Its `_fix_dec6_done.txt` log and `_backup_dec6/` folder were left in place.

## 7 Dec 2026: About page title and description (this chat, user approved)

- `about.html`: replaced the title, meta description, og:title/og:description and AboutPage JSON-LD name/description.
  - New title: "About 35 Frames | South Indian Wedding Photographers Since 2004".
  - New description: "Meet 35 Frames, a studio in HSR Layout, Bengaluru, photographing Tamil, Telugu and Kannada weddings and family ceremonies since 2004. 1,500+ weddings covered."
  - Visible page content is unchanged.
- Backup: `about.html.20261207b.bak` (403). Checked the upload byte-for-byte, cleared the cache and confirmed the change live.

## 7 Dec 2026: wedding page SEO text and double-slash redirect (this chat, user approved)

- `wedding-photography-bangalore.html`: changed the title, meta description, og:title, og:description and the hero intro paragraph.
  - Title: "Wedding Photography Bangalore | Candid & Traditional | 35 Frames".
  - Description: "Candid and traditional wedding photography in Bangalore since 2004. Tamil, Telugu & Kannada weddings, 1,500+ covered. Rated 4.6★ on Google."
  - Intro now names the HSR Layout studio, the three communities and the venue types.
  - Headline, photos and prices are unchanged.
- `.htaccess`: added a 301 rule after the HTTPS block that collapses `//` in the requested path. The query string is kept.
  - Example: `/blog/why-hire-a-professional-photographer//` now 301s to the single-slash URL.
  - Tested afterwards: home, service, area, gallery, blog, CSS, admin and the old redirects all respond as before.
- The GBP `?utm_source=...` homepage URL was left alone. It already carries a canonical to `/`.
- Backups: `wedding-photography-bangalore.html.20261207.bak` and `htaccess.20261207.bak`, both returning 403. To roll back `.htaccess`, re-upload `htaccess.20261207.bak` as `.htaccess`.

## 2026-12-07 — Blog list visible to Google; 6 posts added to sitemap

- `blog.html`: the "Loading posts..." placeholder inside `#blogGrid` is replaced by a static
  list of all 32 published posts (newest first), each with a real `<a href="/blog/<slug>/">`
  link. The existing script still replaces it with the live list (9 per page, filters,
  Load More), so visitors see no change. If the live list fails to load, the static list
  now stays instead of the "not loading" message.
- `sitemap.xml`: added 6 published posts that were missing (63 → 69 addresses):
  temple-wedding-photography-bangalore, wedding-day-couple-portraits-guide,
  wedding-morning-muhurtham-timeline, wedding-album-photo-selection-guide,
  wedding-reception-stage-photos-guide, engagement-ceremony-photography-guide.
- Backups on the server (return 403): `blog.html.20261207.bak`, `sitemap.xml.20261207.bak`.
- Checked live: 32 crawlable post links in the HTML; in a browser 9 cards, 11 filter
  buttons and Load More, as before.
- Limit: posts published later in Admin appear for visitors but are not in the static
  list or sitemap until both are regenerated (`build_blog.py` approach: rebuild from
  `/api/posts.php?action=list&status=published`).

## 2026-12-07 — Wedding-cost post links to the studio's own packages (review item 7)

- Post `how-much-does-wedding-photography-cost` (database, `blog_posts.content`): the one-line
  link before the FAQs was replaced by a section "Our Wedding Photography Packages in
  Bangalore" giving Essential ₹85,000 / Premium ₹1,65,000 / Ultimate ₹2,75,000 with their main
  inclusions, linking to `wedding-photography-bangalore.html#pricing` and `contact.html`.
- Applied with a one-time token-protected script in `api/` that checked the text was unchanged
  since the preview, updated only this post's content, and deleted itself (now 404).
- Before/after text saved in `docs/blog-post-backups/`.
- If package prices change on the wedding page, update this post too.

## 2026-12-07 — Wedding-cost post SEO; ISO dates in blog schema

- Post `how-much-does-wedding-photography-cost` (database): new SEO title "How Much Does Wedding
  Photography Cost in Bangalore?", H1 with "in Bangalore", new meta description (158 chars),
  new excerpt (old one was an FAQ answer), first FAQ question corrected to "How much does
  wedding photography cost in Bangalore?" with prices from the post and the wedding page.
  Applied with a one-time self-deleting script (checked text unchanged first). Before/after
  in `docs/blog-post-backups/`.
- `blog-post.php`: Article schema `datePublished`/`dateModified` now ISO 8601 with `+00:00`
  (DB stores UTC) for all posts. Backup `blog-post.php.20261207.bak` (403).
- `blog.html`: static list rebuilt so this post's card shows the new excerpt.
  Backup `blog.html.20261207b.bak` (403).

## 2026-12-07 — Blog-wide fixes from the blog audit

- 25 posts (database `seo_title`/`seo_description`/`excerpt`): see
  `docs/blog-post-backups/2026-12-07-bulk/seo-fields-{before,after}.json`.
- 5 posts expanded (outdoor timing, housewarming, Telugu rituals, family outfits, wedding shot
  list): new sections plus one FAQ each; before/after text in the same folder.
- All applied with one-time, token-protected, self-deleting scripts that checked each old
  value first (25/25 and 5/5 updated, none skipped).
- `blog.html` static list rebuilt for the new summaries. Backup `blog.html.20261207c.bak` (403).

## 2026-12-07 — Maternity page (blog audit item D)

- `maternity-photoshoot-in-bangalore.html`: title "Maternity Photoshoot in Bangalore | HSR Layout |
  35 Frames"; new meta/og description (HSR Layout, since 2004, from ₹10,900, 4.6★/63 reviews);
  og:title without "Best"; services intro rewritten; "Best Maternity Photographers in Bangalore"
  → "Why Families Choose 35 Frames for Maternity Photos"; "Trusted by Moms-to-Be" box →
  "Photographing Bangalore Families Since 2004"; FAQ `**bold**` markdown fixed (HTML `<strong>`,
  stars removed from FAQ schema); new "Maternity Photoshoot Guides" section linking the 6
  maternity posts. Backup `maternity-photoshoot-in-bangalore.html.20261207.bak` (403).
- Left for the owner to confirm: "couple & family included in all packages" vs the Indoor
  Studio package; "50+ gowns provided" vs the outfits blog post; named hotels/resorts.

## 2026-12-07 — Maternity details confirmed by the owner

- Owner confirmed: partner/family photos are included in all packages; studio gowns are
  provided; the named resorts/hotels are real shoot venues (kept).
- Maternity page: "✓ Partner & Family Shots" added to the ₹10,900 Indoor Studio package.
  Backup `maternity-photoshoot-in-bangalore.html.20261207b.bak` (403).
- Post `maternity-photoshoot-outfits-clothing-change-plan`: wording that told clients not to
  assume clothing is provided now says the studio provides designer maternity gowns, props and
  accessories (makeup depends on the package); FAQ, meta description and excerpt updated.
  Before/after in `docs/blog-post-backups/2026-12-07-bulk/`.
- `blog.html` static list rebuilt. Backup `blog.html.20261207d.bak` (403).
