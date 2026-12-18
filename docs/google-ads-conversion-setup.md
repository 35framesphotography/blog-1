# Google Ads conversion tracking — setup notes (7 Dec 2026)

Checked: all 69 sitemap pages load GA4 (`G-Q0H5S1P984`) and an inline listener that sends
`gtag("event","generate_lead",{method})` with method `call` (tel: links), `whatsapp`
(wa.me links) or `form` (any form submit). Tested on contact.html: all three events reach
`dataLayer`. (This container cannot reach Google, so delivery to GA4 was not observed here;
check GA4 Realtime.)

No Google Ads (`AW-`) tag is needed to start: import the GA4 event instead.

1. GA4 → Admin → Events (or Key events): mark `generate_lead` as a key event.
2. GA4 → Admin → Product links → Google Ads links: link the Google Ads account.
3. Google Ads → Goals → Conversions → New conversion action → Import → Google Analytics 4
   properties → Web → select `generate_lead`.
4. Optional: in GA4 create separate key events per method (custom events matching
   `generate_lead` with `method` = call / whatsapp / form) to bid on each separately.

Limitation: the form event fires on submit, before the server confirms the enquiry was sent.

## Done (7 Dec 2026): Google Ads tag added

Google Ads tag **AW-16847090225** (account 505-235-8125) is live on every page.
`gtag("config","AW-16847090225");` now follows `gtag("config","G-Q0H5S1P984");`.

- 40 server files changed: 39 static pages plus the `blog-post.php` template, which serves all 32 blog posts.
  `blog-post.html` was changed too. Copies in the `_backup_*` folders were left alone.
- Backups: `<file>.20261207f.bak` next to each file; all return 403.
- Each upload was re-downloaded and compared byte for byte. The cache was cleared.
- Live check: all 69 sitemap URLs contain `AW-16847090225`.

Rollback: restore the `.20261207f.bak` copy of a file over it, or delete the AW line.

Still to do in Google Ads: create or import conversions. The easiest way is to import the GA4
`generate_lead` key event; it needs no conversion labels on the site.
