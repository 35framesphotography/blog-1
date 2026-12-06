# Site health check (2026-12-06)

| Item | Result |
|---|---|
| WhatsApp link | Present on all checked pages (`wa.me/919900491382`: header "Check your date", floating button, page CTAs). |
| XML sitemap | OK: 200, 63 URLs, all with lastmod, every URL returns 200 with no redirects. |
| robots.txt | OK: `Allow: /`, blocks /admin/, /api/, /_migrations/, /cgi-bin/, lists the sitemap. |
| Mobile performance | Emulated iPhone, slow 4G, 4x CPU slowdown: FCP/LCP about 1.0–1.8 s on homepage, Wedding, Haldi and Gallery; CLS 0.006–0.097 (all "good"). Page load event 2–10 s because of photo galleries below the fold. |
| Contact form | Server code validates name/phone/email, has a honeypot, 5/hour/IP limit, stores first then emails; WhatsApp alert is on but the Studio number has no CallMeBot key, so no WhatsApp alert is sent. One bug found (below). |
| Server security | Headers present (nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy, upgrade-insecure-requests); HTTPS and www redirects work; .env, .git, config, backups, SQL, router, API folder all 403/404; no directory listing; admin is login-only and noindex. No HSTS header. |

## Fixed in this check
- The 16 hero pages loaded three hidden hero photos on every visit (left over from the 5 Dec hero redesign). They are now lazy-loaded: Haldi page transfer 2.27 MB to 1.32 MB. Server backups: `<page>.20261206b.bak`.

## Found, not changed
1. `api/enquiries.php`: `$type = in_array(($body['type'] ?? 'form'), [...]) ? $body['type'] : 'form';` returns null when a request has no `type` field, which skips all validation. A bot can post blank rows (no email is sent for them). Fix: read `$rawType = $body['type'] ?? 'form'` first and use `$rawType`. The test request used to find this stored one blank row (`enq_6b14aa79ecb786.93363491`); delete it in /admin/.
2. WhatsApp enquiry alerts are enabled but have no key: each recipient must complete the CallMeBot setup or switch provider.
3. No HSTS header (optional hardening, set in .htaccess).
