# Panda Leads (MVP skeleton)

- PSR-4 autoloader (`src/bootstrap.php`), logika v `includes/`.
- Aktivace vytvoří tabulku `wp_panda_leads`.
- Shortcode `[panda_lead_form]` pro vložení veřejného formuláře.
- Základní admin stránka s přehledem posledních tipů.
- REST endpoint `POST /wp-json/panda-leads/v1/submit`.

## Instalace
1. Nahraj složku `panda-leads` do `wp-content/plugins/`.
2. Aktivuj plugin v administraci WordPressu.
3. Vytvoř stránku a vlož shortcode: `[panda_lead_form]`.

## Poznámky
- MVP ochrana: nonce ve formuláři, základní sanitizace.
- TODO: role & capabilities, anti-spam (honeypot/rate-limit), partnerská zóna, e-mail notifikace.
