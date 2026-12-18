# Site health check: 35framesphotography.com (4 Dec 2026, about 21:00 UTC)

This was a read-only audit: nothing on the live site was changed. Another Claude chat changed the site at 20:28–20:41 UTC the same day, so these results describe the site after those edits.

| # | Check | Result | Main issues |
|---|---|---|---|
| 1 | Sitemap.xml | OK | All 46 URLs return 200 and the sitemap is listed in robots.txt. Many lastmod dates are from July. product-photography-in-bangalore.html (455 impressions) is not in the sitemap and now redirects to the corporate page. |
| 2 | Robots.txt | OK | Allows everything; leftover WordPress lines. Does not block /admin/ or the public /_backup_dec5/ folder. |
| 3 | SSL | OK | Let's Encrypt on .com (valid to 27 Jan 2027, www included), 35frames.in (15 Jan 2027) and .in (17 Feb 2027). http→https 301. |
| 4 | PHP/server errors | Mostly OK | gallery, home_images and posts APIs work. Upload is protected. .env, .git and .htaccess are blocked. /_backup_dec5/api/home_images.php is publicly reachable and returns 500. The 404 page is Hostinger's unbranded default. |
| 5 | Broken links | Issues | 5 missing images: Couple-6.JPG (candid page) and family-01..04.jpg (family page). The contact page has a Google Map embed and link pointing to Delhi (28.69, 77.29), next to the correct Bangalore map. 13 old URLs still in Google return 404: /contact/, /about-us/, the top-10 blog post (128 impressions) and others. |
| 6 | Mobile | OK layout | No sideways scrolling on any of the 46 pages at iPhone size. A JavaScript error (main.js lightbox null) appears on 45 pages. A broken `tel:` selector on 7 service pages may stop call-click tracking. Some small tap targets and small text. |
| 7 | Image compression | Issues | Still JPEG, enlarged by the Hostinger CDN. On mobile: home 2.8 MB of images, gallery 2.3 MB, HSR page 1.3 MB. The WebP preview (60–70% smaller) was deleted from the server by the other chat on 4 Dec. |
| 8 | Core Web Vitals (lab) | Good / needs work | Mobile Lighthouse: Perf 89–98, CLS ≤ 0.064, TBT 0. LCP is fine on home (1.9 s), gallery (1.8 s) and wedding (2.0 s), but slow on contact (3.3 s), HSR (3.1 s) and the blog post (3.6 s). No field data: the Google API was rate-limited. |
| 9 | GA4 | Present | G-Q0H5S1P984 and a generate_lead event are on all 46 pages; Clarity is on all pages. Whether data is arriving wasn't checked (no GA access). |
| 10 | Google Ads conversions | Missing | No AW- tag and no conversion send_to on any page. |
| 11 | Schema | Partly | Valid JSON: LocalBusiness on 24 pages, Article on 15 blog posts. None on gallery, contact, about, blog index, services, privacy or terms. No rating claims. |
| 12 | Search Console indexing | Partly checked | The Search Console connection needs sign-in again. All pages are indexable (no noindex; canonicals point to themselves). From the Nov export: 7 sitemap pages had zero impressions, and 13 old URLs return 404. |

Also: 27 titles are over 60 characters and 25 meta descriptions are over 160 characters, so Google will cut them short.
