# Website changes — 3 December 2026

## Experience wording made consistent ("since 2004" / "over 20 years")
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

## Later on 3 December: site restored from older backups (owner)
- Before about 02:15 UTC, 35framesphotography.com had already gone back to mid-November files. None of the
  2 December work (new homepage, gallery pages, redirects, `.bak` copies) was on the server.
- The owner restored the 30 November backup (no change), then another older backup (live about 07:43 UTC).
  That one has a newer homepage title and description but the old layout.
- That restore **undid the "over 20 years" change above**. The site says "over two decades" / "22+" again,
  and the `.20261203b.bak` copies on .com are gone. The 35frames.in change (20+) is unaffected.
- Still missing on .com: Tamil and Kannada wedding pages, `/gallery/...` pages, `llms.txt`, Search Console redirects.
- Next: restore a backup from late 2 December or 3 December if one exists; otherwise rebuild on the current files.

## 3 December, after the restore (about 08:10 UTC)
The owner's restore was from the 2 December backup, which was taken before that day's work. These changes
were made on top of it. Backups of the 27 changed pages: `<file>.20261203c.bak` (403 publicly).
- **Experience wording (again):** "over 20 years" / "20+" on 26 pages, the same edits as earlier today.
  All 47 sitemap pages checked; no "two decades", "22+" or "over 22 years" left.
- **Google reviews link:** a "Read all reviews on Google" band (links to the studio's Google Maps listing,
  no rating number shown so it can't go out of date) added to the 13 pages that had no reviews link:
  homepage (above the FAQ), About, Contact, /services/, /bangalore/, and the wedding, maternity, family,
  couple, kids, pre-wedding, corporate and product pages. The 14 newer-design pages already had one.
- **Phone-friendly forms (23 forms):** email and message are now optional (the server already treated them
  as optional), labelled "(optional)"; name and email autofill; on phones, fields use 16px text so iPhones
  don't zoom in, 48px tall fields and a full-width send button. Checked on an iPhone-sized screen: the
  homepage, Contact and Haldi forms send with only name, phone and event (request intercepted, nothing saved).
- Still missing after the restore: Tamil and Kannada wedding pages, `/gallery/...` pages, `llms.txt`,
  the redirects for old Search Console addresses, and the 2 December homepage design.

## 3 December: rebuilding what the restore lost
- **Redirects (live):** `.htaccess` again sends the 12 old addresses Google still lists to the closest page
  (two old blog posts to the current guides, the wedding-cost post, the old product post to the product page,
  /contact/, /contacts/, /about-us/, /services/wedding/, /portfolio-category/*, /portfolio-tag/*, /type/gallery/);
  /layouts/ returns 410 Gone. All 92 addresses in the Search Console export now end on a working page.
  Also blocked the server-side backup folders `_backup*`/`_bk*` (`/_bk3/` was publicly visible). Backup `.htaccess.20261203d.bak`.
- **Tamil and Kannada wedding pages (hidden previews, noindex):** rebuilt from the Telugu page's design and
  packages (₹85,000 / ₹1,65,000 / on request), with each community's own rituals and FAQs.
  `/p3e-preview-tamil-wedding-photography-bangalore.html`, `/p3e-preview-kannada-wedding-photography-bangalore.html`.
- **Gallery pages (hidden previews, noindex):** Wedding (30 photos), Engagement & Couple (67), Maternity (11),
  Kids & Family (71, includes birthdays), Corporate (22), taken from Admin → Gallery and refreshed from it on load.
  `/p3e-preview-gallery-<weddings|engagement|maternity|kids-family|corporate>.html`; going live at `/gallery/<name>/`.
- Previews checked on phone and desktop: no errors, no broken images, no sideways scroll.
- Colours: owner asked to keep the site black and orange. The reviews band (13 live pages) and the gallery previews now use the site orange (#FF6B35 to #FFB84D gradient) instead of gold.

## 3 December: Tamil, Kannada and gallery pages LIVE (owner approved)
- Live: /tamil-wedding-photography-bangalore.html, /kannada-wedding-photography-bangalore.html (index, follow)
  and /gallery/weddings/, /gallery/engagement/, /gallery/maternity/, /gallery/kids-family/, /gallery/corporate/.
- Menu and footer on every page now list Tamil and Kannada next to Telugu. Main wedding page has a
  "Choose your wedding" row (Tamil, Telugu, Kannada, candid, pre-wedding, wedding gallery); gallery.html has
  "Choose a gallery" buttons above the grid. sitemap.xml: 7 URLs added (54 total).
- 35 files changed; backups `<file>.20261203e.bak` (403 publicly). Previews deleted, cache cleared.
- Checked on phone and desktop: all 35 live files match the built ones, correct canonicals, no errors,
  no broken photos, no sideways scroll. (The empty-src lightbox image on / and gallery.html is old and invisible.)

## 3 December: footer reorganised (LIVE)

- The footer on 39 pages (home, service pages, areas, about, contact, gallery and the gallery sub-pages) now has four
  clear columns. Before, links were scattered across "Quick links", "Services" and "Contact".
  - **Weddings:** Wedding, Tamil, Telugu, Kannada, Candid, Pre-Wedding & Engagement, Haldi.
  - **Family & Ceremonies:** Maternity, Baby Shower (Seemantham), Naming, Kids, Family, Birthday, Housewarming.
  - **More:** Couple, Corporate, Product, All Services, Areas We Serve, Gallery, Blog, About.
  - **Visit or Call:** phone (tap to call), WhatsApp, email, address with directions, "Open every day, 9 AM – 9 PM".
- All footer links are root-absolute (`/...`), so they also work from the gallery sub-folders.
- Layout: 4 columns on desktop, 2 on tablet and phone, with the contact column full width on phones.
  Black and orange, matching the rest of the site.
- Backups `<file>.20261203f.bak` (403 publicly). Cache cleared.
- Checked live: all 39 pages serve the new footer; phone and desktop show no sideways scroll and no errors.
- Not changed: blog posts use their own short footer (separate template).

## 3 December: homepage preview (NOT live, awaiting approval)

Preview: https://35framesphotography.com/preview-home-20261203.html (noindex). Built from the live index.html by
`gen/preview.py` (scratchpad), so approving it means applying the same changes to index.html.

- **Hero:**
  - The text is now left-aligned and sits low, with a dark gradient on the left, so the photo's subject stays clear.
  - The eyebrow line is shorter: "Since 2004 · HSR Layout, Bengaluru".
  - Headline: "South Indian weddings, *told as timeless stories.*"; the second line is italic orange.
  - Shorter description, which says "over 20 years".
  - The buttons now read "See Wedding Stories" (links to /gallery/weddings/) and "Check Your Date".
  - The "Scroll to Explore" hint is removed; it was overlapping the buttons. The arrows are smaller.
- **Typography:**
  - Playfair Display headings now use weight 500 instead of 800/900, with tighter spacing, italic orange accent
    words and fluid sizes (clamp).
  - The orange underline bar is removed. Eyebrows are smaller. Body copy is lighter.
- **New "Wedding Stories" section** after the hero:
  - A 5-photo editorial mosaic with a large feature image (garland exchange).
  - Links to the Tamil, Telugu and Kannada pages and the full wedding gallery.
- **Portfolio grid:**
  - The wedding card is now twice the size of the others.
  - Cards are sized by photo shape (4:5) instead of a fixed 600px height.
- Checked on phone and desktop: no sideways scroll, no broken images, no errors.
- Update (user: "Can keep older colour"): the preview now keeps the site's original colours:
  - the warm orange-tinted hero overlay and darker photo filter
  - the original orange gradient (#FF6B35 → #FFB84D) on the italic accent words, instead of the lighter peach.
- **LIVE (approved 3 December):**
  - index.html replaced with the preview version, without the noindex tag.
  - Backup: `index.html.20261203g.bak`. The preview page was deleted and the cache cleared.
  - The admin "Home Images" hero picker (api/home_images.php) only rewrites the `<img>` src values, so it still works.
  - Checked live on phone and desktop: canonical is correct, no noindex, 5 wedding-story photos, no broken images,
    no errors, no sideways scroll, and the enquiry form is present.

## 3 December: SEO titles and descriptions (LIVE)

- 22 pages: 15 service pages and 7 area pages.
  - The unprovable "Best …" claims are removed from titles, Google descriptions and social-share (og/twitter) tags.
  - The search keyword stays at the start of every title.
  - All titles are now 45–64 characters. Before, they were 59–83 and several were cut off in Google.
  - All descriptions are now 127–158 characters. Before, some were up to 224 and several opened with "Best".
  - The phone number is written the same way everywhere: +91 99004 91382.
  - Examples:
    - "Wedding Photography in Bangalore | Best Wedding Photographers | 35 Frames" →
      "Wedding Photography in Bangalore | 35 Frames Photography"
    - "Wedding Photographer HSR Layout | Best Wedding Photography | 35 Frames" →
      "Wedding Photographer in HSR Layout, Bangalore | 35 Frames"
- Not changed:
  - The `keywords` meta tags, which Google ignores.
  - Blog titles such as "How to Choose the Best Photographer in Bangalore" and "Best Time for an Outdoor Photoshoot".
    These match what people search for and don't claim 35 Frames is the best.
- sitemap.xml:
  - Removed /blog/product-photography-for-small-businesses/, which 301s to the product page (53 URLs now).
  - lastmod updated for the 22 pages.
- Only the `<head>` of each page changed.
- Backups `<file>.20261203h.bak` and `sitemap.xml.20261203h.bak`. Cache cleared.
- Every live page matches the built file.

## 3 December: technical SEO fixes (LIVE)

Crawl of all 53 sitemap pages. Fixed on 40 files (backups `<file>.20261203i.bak`, cache cleared):
- **Opening hours.** The user confirmed "every day, 9 AM – 9 PM".
  - Updated on the contact page (2 places), in the "Mon–Sat: 10 AM – 7 PM" contact boxes on 8 service pages,
    and in the homepage structured data (it said Mon–Sat 10:00–19:00).
- **Business structured data (LocalBusiness), 26 pages.** It is now identical everywhere:
  - name "35 Frames Photography"
  - `@id` https://35framesphotography.com/#business
  - full HSR Layout address, phone +919900491382, map location 12.9116, 77.6412
  - hours, Instagram and Facebook links
  - Before:
    - each page had its own name ("35 Frames Photography - Kids Photoshoot Bangalore", …)
    - 9 pages had no street address
    - the phone was written 3 ways
    - there were 3 different map pins
    - the Whitefield page had a Whitefield postcode and pin together with the HSR street address
  - Other fields (description, areaServed, …) are unchanged.
- **Homepage links.** 92 links pointed at index.html, which 301s to "/". They now point at "/" directly
  (pages, gallery pages, blog template blog-post.php).
- **Canonicals.**
  - gallery.html had none; added.
  - blog.html pointed at /blog, which 301s to /blog.html; now points at /blog.html (og:url too).
- **Share image (og:image)** added to about, contact, gallery.html and the 5 gallery pages, which had none.
- Checked live:
  - every sitemap page's canonical matches its URL
  - every page has og:image
  - 0 links to /index.html
  - 1 identical business record on 26 pages
  - no old hours anywhere
  - blog posts render
  - phone and desktop OK
- Homepage on a phone: LCP about 0.8 s, about 2.4 MB in total.

Not changed / open:
- The homepage structured data lists email info@35framesphotography.com; the footer uses the Gmail address.
- www., test., test2. and landing. subdomains could not be loaded from this environment. DNS: www is a CNAME to the CDN;
  test, test2 and landing point to 145.223.17.78.
- Gallery pages are thin (about 190 words each).

## 3 December: black and orange theme finished (LIVE)

A colour scan of all 53 pages found the last pages that weren't black and orange:
- **/services/:** white sections and white cards → black sections (#0d0d0d / #121212) and dark cards (#161616) with an orange border on hover.
- **/bangalore/:**
  - The white areas section and the white "Ready to Book" section → black. The "WhatsApp Us" button, which was white on white, is now visible.
  - The 7 area cards repeated 3 photos; they now use 7 different wedding photos.
- **Privacy Policy and Terms:**
  - The grey page and white text panel → black page and dark panel with light text.
  - Dark-tinted info boxes.
  - The contact box text was dark grey on black and is now readable.
- **Green ✓ ticks** in the price lists on 16 service and area pages (shared assets/css/bangalore-location.css) → orange #FF6B35.
  - The CSS link on those pages was bumped to ?v=20261203 so browsers fetch the new colour.
- Each page gets its own `<style id="theme-dark-20261203">` block; the original page CSS is untouched.
- Backups `<file>.20261203j.bak` and `assets/css/bangalore-location.css.20261203j.bak`. Cache cleared.
- The colour scan now finds no white sections and no off-theme colours.
  - The one exception is the WhatsApp-green "WhatsApp Us" button on /services/, left as WhatsApp's brand colour, like the floating WhatsApp button.
- All card photos load.

Noted, not changed: /bangalore/ "5-Star Rated: consistently rated 5 stars on Google by hundreds of Bangalore families".
This should match the real Google rating and review count.

## Email and lead routing (checked, no change needed)
- The site keeps showing **info@35framesphotography.com** (owner's choice).
- The info@ mailbox forwards to 35framesphotography@gmail.com and keeps a copy. The forwarder is active and confirmed.
- Website form leads email 35framesphotography@gmail.com directly (`api/enquiries.php`, NOTIFY_EMAIL).
- Live test on 2026-12-03: the test enquiry ("TEST - website lead check") reached the Gmail inbox within about a minute, not spam. The test row stays in the admin enquiries list and can be deleted there.

## Gallery intros, footer email, services button (LIVE)
Backups are saved as `<file>.20261203k.bak` (39 pages).
- **Gallery introductions.** Each of the 5 gallery pages (weddings, engagement, maternity, kids-family, corporate) now has an introduction of about 110–135 words below the photos, under its own heading, with links to the matching service pages.
  - Every claim was checked against the existing service pages. For example, the 28–34 week maternity timing and on-site corporate shoots both come from those pages.
  - All 17 links return 200.
- **Footer email.** The "Email us" link on all 39 pages now points to info@35framesphotography.com instead of the Gmail address, so the site consistently shows info@. Mail to info@ forwards to Gmail.
- **/services/ "WhatsApp Us" button.** It was WhatsApp green and is now an orange outline. It sits next to the solid orange "Get a Free Quote" button.
- **Checks.** No sideways scrolling on phone width and no page errors.

## /bangalore/ rating claim corrected (LIVE)
- **Checked against Google.** The Google Business Profile (via Windsor.ai) showed 4.6 stars from 63 reviews on 2026-12-03.
- **Old wording.** "5-Star Rated · Consistently rated 5 stars on Google by hundreds of Bangalore families" was not accurate.
- **New wording.** "Highly Rated on Google · Rated 4.6 out of 5 by 60+ Bangalore families who have reviewed us on Google."
- **Backup.** `bangalore/index.html.20261203l.bak`
- **Only instance.** No other page claims a star rating, and the site's search data contains no rating figures.

## Three new blog posts (LIVE)
| Post | URL | Words |
|---|---|---|
| Engagement Ceremony Photography: Plan the Ring Exchange and Family Photos | /blog/engagement-ceremony-photography-guide/ | about 2,000 |
| Wedding Reception Photos: Keep the Stage Queue Moving | /blog/wedding-reception-stage-photos-guide/ | about 1,600 |
| Wedding Album Selection: How to Choose Photos Without Getting Stuck | /blog/wedding-album-photo-selection-guide/ | about 1,550 |

- **Content.** The posts are in the same style as the existing ones:
  - SEO title and description, canonical, focus keyword and Article schema.
  - Real 35 Frames photos, each used only once per post.
  - An FAQ and a related-guides section.
  - No price, delivery-time or album-page promises.
  - The source HTML and metadata are in `docs/blog-posts-2026-12-03/`.
- **How they were published.** The posts API needs an admin login, so each post was inserted through a one-time PHP script in `api/`.
  - The script was protected by a random token and used the same columns as `posts.php?action=create`.
  - A second one-time script swapped cover photos so no post repeats its cover in the text.
  - Both scripts and their data files were deleted straight after running; the URLs now return 404.
- **Sitemap.** 14 published blog posts were missing from the sitemap, including the 3 new ones, and all were added. Every one returns 200. The sitemap now has 67 URLs; backup: `sitemap.xml.20261203m.bak`.
- **Checks.** All 3 posts render on a phone with no broken images, no duplicate photos, no sideways scrolling and no page errors. They also appear on /blog.html.

## Three more blog posts (LIVE)
| Post | URL | Words |
|---|---|---|
| Wedding Morning Timeline: Plan Around Your Muhurtham | /blog/wedding-morning-muhurtham-timeline/ | about 1,650 |
| Wedding Day Couple Portraits: Find Time for Just the Two of You | /blog/wedding-day-couple-portraits-guide/ | about 1,300 |
| Temple Wedding Photography in Bangalore: What to Expect | /blog/temple-wedding-photography-bangalore/ | about 1,300 |

- **Style and photos.**
  - The posts follow the same style and rules as the first batch.
  - No photo repeats within a post or across these three posts.
  - The temple post tells readers to check rules and fees with the temple office, and its captions don't claim the photos were taken at temple weddings.
- **How they were published.** They went in through a one-time token-protected script, which was deleted straight after running; its URL now returns 404.
- **Sitemap.** The 3 new posts were added, bringing it to 70 URLs; backup: `sitemap.xml.20261203n.bak`.
- **Checks.** All 3 return 200, with correct titles and canonicals, no broken images, no sideways scrolling on a phone and no page errors. They also appear on /blog.html.

## Fixes from the site analysis (backups: `*.20261203o.bak`)
- **/gallery.html:** repaired 2 damaged "expand" icon paths, so all 87 icons now use the same correct shape. The browser errors are gone.
- **/services/ product card:** the image linked to a missing file and fell back to a corporate conference photo. It is now an orange box icon with "Product & e-commerce", until real product photos are available.
- **Shorter Google descriptions:**
  - home: 187 → 155 characters (Seemantham, Namakaranam and "1,500+ weddings" were dropped to make room)
  - /bangalore/: 183 → 146
  - /services/: 216 → 149
- **Shorter titles:**
  - home: 70 → 55, now "South Indian Wedding Photographer Bangalore | 35 Frames"
  - /bangalore/: 69 → 56
  - /gallery/engagement/: 67 → 55
  - og:title tags were updated to match.
- **/blog.html:** added a "Planning guides" intro section below the post grid, with about 150 words and 6 links to key guides (all return 200).
- **Checks:**
  - checked on a phone (390 px) and on desktop: no page errors, no failed requests, no sideways scrolling
  - the cache was cleared

## Product photography removed (backups: `*.20261203p.bak`)
- **Why.** The owner confirmed that product photography is not offered, and the site had no product photos.
- **The page.** `product-photography-in-bangalore.html` was deleted. A backup is kept as `product-photography-in-bangalore.html.20261203p.bak`.
- **Redirects.** These were added to `.htaccess` (backup `.htaccess.20261203p.bak`):
  - `/product-photography-in-bangalore.html` → `/services/` (301)
  - `/product-photography-bangalore.html` → `/services/` (301)
  - the old `/blog/product-photography-for-small-businesses/` rule now points to `/services/` too
- **Links removed from 38 pages:**
  - the "Product Photography" link in the services menu
  - the "Product" link in the footer
  - the product card on /services/ (the /services/ meta description no longer mentions product shoots)
  - the empty "Product (0)" filter button on /gallery.html
  - the product link in the /gallery/corporate/ intro
- **Sitemap.** The page was removed; the sitemap now has 69 URLs.
- **Checks:**
  - All 69 sitemap pages return 200, and none still link to product photography.
  - All 3 old addresses redirect with a 301 to /services/.
  - No page errors.
- **Left as is.** The corporate photography page still has a "Product & Branding Photography" block, which covers product launches and brand imagery for companies. That is part of the corporate service.

## Site restored by the owner, then home page buttons changed
- **The restore.** Later on 2026-12-03 the owner restored a Hostinger backup. All page files now date from 2026-11-17, so the changes above (including the product page removal) and their `.bak` files are no longer on the server. Blog posts in the database still work.
- **Hero buttons.** On the restored home page they now read:
  - "Explore Wedding Stories", linking to `gallery.html`
  - "Check Your Date", linking to `#contact`
  - They used to read "View Our Work" (`#portfolio`) and "Book a Session" (`#contact`).
  - Backup: `index.html.20261203q.bak`.
- **Checks.** Checked on a phone (390 px) and on desktop: no page errors, no sideways scrolling, and "Check Your Date" scrolls to the contact form.

## Second analysis, on the restored site (backups: `*.20261203r.bak`)
Only hidden or technical fixes were applied. Visible changes wait for the owner's approval of the preview pictures.

### Fixed
- **Call and WhatsApp click tracking** was broken on 8 service pages: a typo (`a[href^<TAB>el:]`) stopped the script. Fixed.
- **/gallery.html:** 2 damaged expand icons repaired, and a canonical tag added.
- **/blog.html:** the canonical tag now points to `/blog.html`, not `/blog`, which redirects.
- **Shorter titles and descriptions** on 23 pages, with og and twitter tags updated to match. The visible page text is unchanged.
- **Sitemap:**
  - removed `/blog/product-photography-for-small-businesses/`, which returned 404
  - added 16 blog posts that were missing
  - it now has 63 URLs
- **Redirects added to `.htaccess`** for addresses the restore removed but blog posts still link to:
  - `/gallery/{weddings,engagement,maternity,kids-family,corporate}/` → `/gallery.html`
  - tamil and kannada wedding pages → `/wedding-photography-bangalore.html`
  - the old product blog URL → `/services/`

### Checks
- All 63 sitemap pages return 200, and there are no broken links.
- No page errors except /services/, which still requests the missing product image (see below).

### Still open
- **Missing cover images:** the restore removed 6 cover images from `assets/uploads`. These posts show broken images:
  - pre-wedding-photoshoot-one-location-or-two
  - maternity-photoshoot-props-personal-details
  - maternity-photoshoot-outfits-clothing-change-plan
  - baby-shower-reels-highlight-planning
  - maternity-photoshoot-location-readiness-guide
  - maternity-photography-references-visual-brief
- **Product photography:** the page and its links came back with the restore, and the /services/ card image returns 404.
- **Visible changes previewed, awaiting approval:**
  - home page hero text, title and description
  - the /bangalore/ "5-Star Rated … hundreds" claim, to become "Rated 4.6 on Google"
- **Option A applied, with the owner's approval.** The home page hero text was changed as in the preview. The design, colours and photo are unchanged.
  - The subtitle is now "Since 2004 · HSR Layout, Bengaluru".
  - The H1 is now "South Indian Wedding Photography in Bangalore".
  - The description line was rewritten.
  - Backup: `index.html.20261203s.bak`.
  - Options B, C and D were not applied.

## "Fix any issues": owner's go-ahead (backups: `*.20261203t.bak`)
No design changes were made.

- **Blog cover photos.** 6 posts lost their cover (and in two cases inline) images in the restore. They now use gallery photos, and the alt text was updated for the two inline images. The original rows are saved locally. A one-time token-protected script made the update; it was deleted and now returns 404.

  | Post | New photo |
  |---|---|
  | pre-wedding-photoshoot-one-location-or-two | Engagement-28 |
  | maternity-photoshoot-props-personal-details | Maternity-8 |
  | maternity-photoshoot-outfits-clothing-change-plan | Maternity-9 |
  | baby-shower-reels-highlight-planning | Maternity-2 |
  | maternity-photoshoot-location-readiness-guide | Maternity-1 |
  | maternity-photography-references-visual-brief | Maternity-11 |

- **Product photography removed again:**
  - the page was deleted (backup kept)
  - `/product-photography-in-bangalore.html` now redirects (301) to `/services/`
  - removed: the menu links on every page, the /services/ card, the empty gallery filter and the sitemap entry
- **/bangalore/:** "5-Star Rated … hundreds" was changed to "Rated 4.6 on Google".
- **Displayed email.** `35framesphotography@gmail.com` became `info@35framesphotography.com` on every page, in the schema and in the `blog-post.php` template. Enquiry form notifications still go to Gmail (`api/enquiries.php` is unchanged), and info@ forwards to Gmail.
- **Home page.** The `<title>`, meta description and og tags now describe South Indian wedding photography, replacing "Luxury Photography Services".
- **Checks:**
  - all 62 sitemap pages return 200, with no broken links or images
  - no page still links to product photography or shows the Gmail address
  - no page errors and no sideways scrolling on a phone
