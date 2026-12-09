# Lokale testomgeving

Een lokale WordPress met het thema actief en de testinhoud uit de overnametool (feestkalender, Dwarsbalk-winnaars, sponsoren, bestuur, Vrienden). De fotoalbums uit NextGEN Gallery ontbreken lokaal; dat is normaal.

## Windows, macOS of Linux: WordPress Playground (geen Docker nodig)

Nodig: Node.js 20 of nieuwer (https://nodejs.org). Open een terminal (op Windows: PowerShell) in de hoofdmap van dit project en start:

```bash
npx @wp-playground/cli@latest server --mount=./thema:/wordpress/wp-content/themes/jcv-dwarsliggers-2027 --blueprint=./lokaal/blueprint.json --port=9400
```

Open daarna http://127.0.0.1:9400. Je bent automatisch ingelogd als beheerder (admin / password). Wijzigingen in `thema/` zie je direct na het verversen van de pagina. Stoppen doe je met Ctrl+C; bij de volgende start begint de site weer leeg en wordt de testinhoud opnieuw geladen.

Playground downloadt WordPress bij de eerste start, dus je hebt internet nodig.

## Werkt het niet?

- Gebruik Local (https://localwp.com): maak een nieuwe site, kopieer of koppel `thema/` naar `wp-content/themes/jcv-dwarsliggers-2027`, activeer het thema en kies *Gereedschap > Dwarsliggers-overname > Bestaande inhoud overnemen*.
- Of met Docker: `npx @wordpress/env start` (zie CLAUDE.md).
