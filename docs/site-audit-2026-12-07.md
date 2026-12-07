# Site health check: 35framesphotography.com (7 Dec 2026)

This was a read-only re-check of 63 sitemap pages after the other chats' 5–6 Dec changes.

## Fixed since 4 Dec
- No JavaScript errors on any page (45 pages had one on 4 Dec).
- All 92 URLs from the Search Console export now return 200, 301 or 410; none return 404 (13 did on 4 Dec).
- The Delhi map is gone from the contact page. Schema is now on 59 of 63 pages (FAQ, CollectionPage, ContactPage and AboutPage added).
- Meta descriptions are all 160 characters or less (25 were over on 4 Dec); only 6 titles are over 60 characters (27 were).
- Backup folders are blocked or removed. robots.txt blocks /admin/ and /api/. Security headers are present.
- Enquiry API: an empty post is rejected (422); the list without login is refused (401). The login cookie is Secure, HttpOnly and SameSite=Lax.
- Mobile: no sideways scroll on any of the 63 pages.

## Still open
1. One missing photo: `assets/images/wedding/wedding-24.JPG` (404), used on the Electronic City and Sarjapur Road area pages.
2. The public email is info@35framesphotography.com on 45 pages. On 3 Dec the owner asked for Gmail; another chat changed it to Gmail on 5 Dec, and it has since gone back to info@.
3. No Google Ads conversion tracking (no AW- tag on any page).
4. The enquiry forms have no hidden honeypot field, although the server code checks for `website` / `company_url`.
5. Slow LCP on mobile: /gallery/weddings/ 4.6 s, gallery.html 3.5 s, HSR area page 3.0 s, homepage 2.8 s. Other pages are 1.8–2.5 s.
6. Accessibility 90–95: low colour contrast (gold theme), heading order, and form fields without labels on service pages.
7. No HSTS header. `blog-post.html` returns 200 (it is noindex).
8. Search Console's connection in Windsor needs a fresh sign-in, so live indexing data wasn't checked.
