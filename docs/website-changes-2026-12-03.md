# Website changes — 3 December 2026

## Experience wording made consistent ("since 2004" / "over 20 years")
- The sites mixed "over two decades", "over 22 years" and "22+ years". All now say "over 20 years"
  in sentences and "20+" in the number tiles, which stays true each year and matches "since 2004".
- 35framesphotography.com, 26 pages: homepage ("With over 20 years of experience", tile 20+), About
  (2 sentences), main wedding page (tile, "Over 20 years of hands-on…", badge "Over 20 Years of
  Experience"), maternity (tile + badge), all other service pages, the 7 area pages, /bangalore/ and
  /services/ (tile 20+). Backups: `<file>.20261203b.bak` (403 publicly).
- 35frames.in homepage: tile 22+ → 20+. Backup `index.html.20261203b.bak` (403 publicly).
- "Since 2004" lines left as they are. Cache cleared on both sites; all 63 sitemap pages re-checked:
  no old wording left.

## Noticed, not changed
- /tamil-wedding-photography-bangalore.html and /kannada-wedding-photography-bangalore.html return 404:
  the files are not on the server, are not in the sitemap, and the main wedding page no longer links them,
  although the 2 Dec log records them as live.

## Later on 3 December: site restored from older backups (owner)
- Before about 02:15 UTC, 35framesphotography.com had already gone back to mid-November files. None of the
  2 December work (new homepage, gallery pages, redirects, `.bak` copies) was on the server.
- The owner restored the 30 November backup (no change), then another older backup (live about 07:43 UTC).
  That one has a newer homepage title and description but the old layout.
- That restore **undid the "over 20 years" change above**. The site says "over two decades" / "22+" again,
  and the `.20261203b.bak` copies on .com are gone. The 35frames.in change (20+) is unaffected.
- Still missing on .com: Tamil and Kannada wedding pages, `/gallery/...` pages, `llms.txt`, Search Console redirects.
- Next: restore a backup from late 2 December or 3 December if one exists; otherwise rebuild on the current files.
