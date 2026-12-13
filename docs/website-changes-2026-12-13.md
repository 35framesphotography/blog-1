# HSTS on 35framesphotography.com (13 Dec 2026)

Added `Header always set Strict-Transport-Security "max-age=31536000"` to the security-headers block of the root `.htaccess`. This tells browsers to use HTTPS only for one year, matching the header 35frames.in already sends. `includeSubDomains` and `preload` were deliberately left out because they are hard to undo and the subdomains have not been checked.

- Backup on the server: `htaccess.20261213a.bak` (not publicly downloadable).
- Verified live: the header is sent, home, gallery, blog, a blog post, sitemap and admin still return 200, and HTTP still redirects to HTTPS.
- Rollback: delete the two added lines, or copy the backup over `.htaccess`. Browsers that already saw the header keep the HTTPS-only rule until it expires.
