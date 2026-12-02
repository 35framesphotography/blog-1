# Website changes — 2 December 2026

Record of changes made on the Hostinger sites during the website audit.
Every replaced file has a backup on the server (blocked from public view).

## 35framesphotography.in
- Whole site permanently redirects (301) to https://35framesphotography.com/
- Backup of old redirect settings: `.htaccess.bak-20261202`

## 35framesphotography.com
- 32 pages + blog template + `llms.txt`: public email changed to
  35framesphotography@gmail.com; full studio address; corrected map location;
  YouTube added to official profiles. Backups: `<file>.20261202.bak`
- 92 photos recompressed (109 MB → 26 MB, same filenames).
  Originals: `_originals-20261202/` (access denied to the public)
- 6 missing blog cover photos replaced with existing studio photos
  (files `assets/uploads/img_6b0*.jpg`)
- Phone layout: gallery shows photos on first screen; Call/WhatsApp bottom bar;
  blog titles below the menu. Block appended to `assets/css/styles.css`
  (backup `styles.css.20261202.bak`); stylesheet version bumped to `?v=20261202`
- Homepage preview (not public, noindex): `/home-preview-20261202.html`
  — screenshots in `docs/homepage-preview/`

## 35frames.in
- Phone Call/WhatsApp bar, shorter intro bands, viewfinder corners hidden on phones
  (`includes/header.php`, `assets/css/theme.css`; backups `*.20261202.bak`)
- Gallery headline: "Recent shoots from real families"

## Email
- info@35framesphotography.com forwards to 35framesphotography@gmail.com (copy kept)

## Still to do (owner)
- Google Business Profile: check address / phone / website / email
- Search Console: Change of address .in → .com
- Read the 10 older messages in the info@ mailbox
- Send content for the homepage preview (reviews, featured weddings, Somu's text, price)
