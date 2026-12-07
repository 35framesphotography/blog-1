# Website changes — 7 December 2026

## Business-information consistency check (founding year, location, services)
Crawled all 69 sitemap pages on 35framesphotography.com and all 16 on 35frames.in, plus llms.txt.
- "2010": not found anywhere. "2004" / "Founded in 2004" / "2004 Established" is used consistently.
- Experience wording: "20+ years" / "more than 20 years" everywhere, except the item below.
- Schema `areaServed` is "Bangalore", country IN, on every page that has it.

## Fixed
- 35frames.in `/services/baby-photography.html`: heading "22 years behind the camera" → "Over 20 years behind the camera".
  Backup `services/baby-photography.html.20261207a.bak` (403 publicly).

## Resolved (owner decision)
- Owner confirmed destination weddings are offered, so the travel wording stays as is.
- "We travel across Karnataka and India for destination weddings" (main wedding page; similar line and FAQ on the
  Indiranagar page). Keep if true, otherwise reword to "Bangalore-based, travel on request".
- "Relatives in Tamil Nadu and abroad" (Tamil page), "across Karnataka and abroad" (Kannada page), "NRI family worldwide"
  (Electronic City page): about sharing photos, not service area; probably fine.
