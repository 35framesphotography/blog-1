# Website changes — 4 December 2026

## Audit of 35framesphotography.com
- All 46 sitemap pages return 200; each has one H1, a canonical, no noindex, and alt text on all images.
- Most meta descriptions are 165–224 characters (Google cuts at about 155–160), so they get truncated. Not changed yet:
  about, baby-shower, birthday, candid, corporate, couple, family, haldi, housewarming, kids, maternity, naming,
  pre-engagement, product, services, telugu, wedding, /bangalore/ and its 7 area pages.
- /tamil-wedding-photography-bangalore.html and /kannada-wedding-photography-bangalore.html still return 404 (not linked anywhere).
- The live homepage does NOT match the 2 Dec log: it still has the old title ("35 Frames Photography | ..."), theme colour
  #FF6B35 and `styles.css?v=20261117`. The new homepage may have been reverted or overwritten. Needs the owner's decision.

## Changed (live)
- Homepage `index.html`: title shortened to "South Indian Wedding Photographer in Bangalore | 35 Frames" (58 chars), og:title to match,
  description cut from 199 to 159 characters. Nothing else touched. Backup `index.html.20261204a.bak` (403 publicly).

## Owner decision
- Keep the original orange (#FF6B35) colours. Do not re-apply the gold theme or the gold homepage from 2 Dec.

## Changed (live), second round
- Meta descriptions shortened to 148 characters or fewer on 25 pages: about, baby shower, birthday, candid, corporate, couple,
  family, haldi, housewarming, kids, maternity, naming, pre-wedding, product, services, Telugu, main wedding page, /bangalore/
  and the 7 area pages. Wording keeps "Bangalore", the service and the starting price or phone number. Only the one description
  line changed on each page; no colours or layout. Backups `<file>.20261204b.bak` (403 publicly).
- .htaccess: the two missing pages /tamil-wedding-photography-bangalore.html and /kannada-wedding-photography-bangalore.html now
  301-redirect to /wedding-photography-bangalore.html. Backup `.htaccess.20261204c.bak`. Checked: both redirect, home, blog, about and a blog post still return 200.
- Not changed: the blog post "why-hire-a-professional-photographer" (title 66 chars, description cut off in the database, not a file).

## Blog post description fixed (live, database)
- /blog/why-hire-a-professional-photographer/: `seo_description` was cut off mid-word ("...from lighting skills to s"). Now:
  "Is a professional photographer worth it? 9 honest reasons: lighting, equipment, editing, staying calm under pressure and enjoying your own moments." (147 chars).
  The title was fine (61 real characters). Done with a one-off, token-guarded PHP script that updated that one field on that one row and deleted itself
  (confirmed gone: returns 404). Old value, for rollback: "Wondering why hire a professional photographer when your phone camera works fine? Here are 9 honest reasons why it's worth the money — from lighting skills to s"
