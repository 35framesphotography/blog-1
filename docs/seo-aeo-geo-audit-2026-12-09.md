# Technical SEO / AEO / GEO audit — 9 December 2026

Live crawl of 35framesphotography.com (49 sitemap URLs) and 35frames.in (16). Read-only; nothing on the sites was changed.

## Already good
- http→https, www→non-www and extensionless URLs all 301 correctly. Old removed URLs (e.g. `/blog/wedding-photography-cost-bangalore.html`, `/contact/`) redirect; unknown URLs return a real 404.
- Every page: 200, one H1, self-canonical, viewport tag; only 3 .com pages lack Open Graph (gallery, contact, about).
- JSON-LD on every page, valid: LocalBusiness (address, geo, hours, sameAs on home), FAQPage on 18 pages, Article (author, dates, publisher) on blog posts, BreadcrumbList on 27.
- `robots.txt` allows all and lists the sitemap. Images and assets are cached for a year (immutable).
- 35frames.in already has a good `llms.txt`.

## Fix, in priority order
1. **No `llms.txt` on 35framesphotography.com** (404). Draft in `docs/llms.txt.35framesphotography.com.draft`. Needs hours confirmed (see 6).
2. **HTML is served `no-cache, no-store`** on .com. This slows repeat visits and hurts Core Web Vitals. Use a short revalidating cache (e.g. `max-age=0, must-revalidate` with the existing ETag) or a few minutes for HTML.
3. **Homepage images are 0.9–1.7 MB each** (e.g. `assets/images/05.jpg` 1.2 MB, `assets/uploads/img_*.jpg` up to 1.66 MB). Resize to the displayed size, export WebP/AVIF at 150–300 KB, and add `width`/`height` (missing on blog posts and the wedding page; blog images also lack `loading="lazy"`). Biggest likely LCP win.
4. **No HSTS header.** Add `Strict-Transport-Security: max-age=31536000` once https is confirmed on all subdomains.
5. **Blog posts had Article schema but no FAQPage schema** (correction: every post already had a visible FAQ section, so no new Q&A was needed). Fixed 9 Dec: FAQPage schema is now generated from each post's visible FAQ — see `website-changes-2026-12-09.md`.
6. **Business facts differ between sites:** .com schema says open daily 09:00–21:00; 35frames.in says Mon–Sat 10:00–19:00 by appointment. Owner confirmed 8:30 AM to 10 PM (days of week still to confirm). Update schema `openingHoursSpecification` on both sites, both llms.txt files, the contact page and Google Business Profile to match.
7. **Titles / descriptions:** 10 titles outside 25–60 characters and 3 descriptions outside 70–160 (list in appendix). Most are on 35frames.in.
8. **Missing OG/Twitter tags** on gallery, contact and about (.com). `twitter:card` is worth checking site-wide.
9. **Schema gaps:** no `aggregateRating`/`Review` (add only if real, visible reviews exist); no `WebSite` + `Organization` entity with a stable `@id` linking the two domains (helps GEO entity understanding); `Service` schema is on only 7 pages.
10. **Thin pages** (<400 words): `/blog.html`, `/bangalore/` on .com; `/journal.html`, `/gallery.html`, `/contact.html` and two journal posts on 35frames.in. Add a short intro and links to related guides.

## AEO / GEO writing guidance (for new content)
- Start each section with a 40–60 word direct answer, then detail ("How much does wedding photography cost in Bengaluru? …").
- Put real prices, hours, location and years in plain text, not only in images or schema.
- Show author name, "last updated" date and a short bio on every blog post (dates exist in schema, not visibly).
- Keep one entity story: same name, address, phone and founding year (2004) on both domains, Google Business Profile and directories.
- Don't block AI crawlers in `robots.txt` (currently not blocked).

## Search Console angle
Wedding queries rank ~50–60 (3,422 impressions, 4 clicks on the wedding page). Pages near page 1 (couple shoot 17.5, spots blog 15.9, housewarming 15.4, naming ceremony 10.4, "photo studio near me" 6.6) are the cheapest wins: strengthen title/H1, add FAQ and internal links to them first.

## Appendix: titles/descriptions to review
Titles: .com `baby-shower-photography-bangalore.html`, `blog/what-is-couple-photography-posing-outfit-photoshoot-tips/`; .in `/`, `about`, `gallery`, `services/naming-ceremony-photography`, four journal posts.
Descriptions: .in `/`, `services/kids-photography`, `journal/photography-poses-for-kids-outside`.
