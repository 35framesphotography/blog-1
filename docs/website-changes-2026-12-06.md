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

## Reviews and Google profile link (2026-12-06, after the owner shared the Google profile)
- Genuine Google reviews (same verbatim text as the other pages, generic ones only) added to the 7 pages that had none: Wedding, Maternity, Couple, Kids, Family, Corporate, Pre-Wedding. Section "What Our Clients Say on Google" sits above each FAQ, with "Read all reviews on Google" linking to the Maps profile.
- Homepage: same "Read all reviews on Google" link under the 4.6 / 63 reviews note, and the Google Maps profile added to the existing `sameAs` list (next to Instagram) in the LocalBusiness markup.
- The other service and area pages already linked to the Maps profile.
- Server backups: `<page>.20261206c.bak`.

### Not done (needs a PHP edit on the server; left for the owner's go-ahead)
In `api/enquiries.php` replace
`$type = in_array(($body['type'] ?? 'form'), ['form','call','whatsapp'], true) ? $body['type'] : 'form';`
with
`$rawType = $body['type'] ?? 'form'; $type = in_array($rawType, ['form','call','whatsapp'], true) ? $rawType : 'form';`
so requests without a `type` field are validated like form posts. I did not edit the live file because the only way to change it from here is to re-upload all 593 lines. Admin cookie `HttpOnly`/`SameSite` flags are also still open.

## Wedding page portfolio
Portfolio preview on the Wedding page grew from 4 to 8 photos (wedding-5, 2, 7, 11, 1, 6, 8, 13) in two rows (two columns on phones). The guessed venue labels ("Nandi Hills", "Reception", "Muhurtham") were removed, alt text is descriptive, each photo and the button now link to the full wedding gallery (`/gallery/weddings/`). Server backup: `wedding-photography-bangalore.html.20261206d.bak`.

## Enquiry form validation fix: attempted, NOT applied
Tried a small guard (`api/_guard.php` loaded through `api/.user.ini` `auto_prepend_file`) so enquiries without a `type` field are validated. This host ignored the setting (relative and absolute path, waited 10+ minutes), so no behaviour changed. Cleanup: `api/.user.ini` now holds only a comment; `api/_guard.php` is unused and `api/.htaccess` blocks it (and `.user.ini`) from the web; they can be deleted in the Hostinger file manager. All other API endpoints were checked and still respond normally.
The fix still needs the one-line edit in `api/enquiries.php` described above.

## Enquiry form validation fix: APPLIED (supersedes "attempted, NOT applied" above)
Per the owner ("You can fix it"), `api/enquiries.php` now reads `$rawType = $body['type'] ?? 'form'` and validates against `$rawType`, so requests without a `type` field are validated like form posts.
- Done by re-uploading the full file with only that line changed. The pre-change file is on the server as `api/enquiries.php.20261206.bak` (reconstructed byte-for-byte: 23,660 bytes, 593 lines, the same as the live file had; blocked from the web).
- Checked live (none of these stored a record): empty body returns 422; form with bad name/phone returns 422; honeypot returns success; admin list without login returns 401; other API endpoints return 200.
- Not tested live: a real enquiry or call/WhatsApp click (would create a record and notifications). Those paths are unchanged apart from that one line.
- To roll back: copy `api/enquiries.php.20261206.bak` over `api/enquiries.php` in the file manager.

## Enquiry email delivery check
Sent one labelled test enquiry through the live form after the validation fix (`enq_6b14b5079e3424.20942154`, "TEST Claude mail check (ignore)"). The notification email arrived in the studio Gmail within about 2 minutes (from `no-reply@35framesphotography.com`, subject "New website enquiry — ..."). DNS for mail is in place (Hostinger MX, SPF, DKIM, DMARC `p=none`). Earlier test emails were also found in the mailbox. Delete the test row in `/admin/` (plus the blank one `enq_6b14aa79ecb786.93363491`). WhatsApp alerts remain off (no CallMeBot key).
