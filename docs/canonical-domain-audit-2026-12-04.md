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
