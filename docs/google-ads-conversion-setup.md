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

## Pending (7 Dec 2026): add the Google Ads tag

Owner supplied Google Ads tag ID **AW-16847090225** (account 505-235-8125) and approved adding it.
Not applied yet: the Hostinger connector was signed out.

Change: on every page, after `gtag("config","G-Q0H5S1P984");` add `gtag("config","AW-16847090225");`.
All 69 sitemap pages contain that GA4 line exactly once (checked 7 Dec). Also check non-sitemap
templates on the server (e.g. `blog-post.php`, `blog-post.html`, `services/`) for the same line.
Usual routine: back up each file (`.bak`, must return 403), upload, verify, clear cache.
