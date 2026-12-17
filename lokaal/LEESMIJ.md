# Lokale testomgeving

Een WordPress met het thema actief en de testinhoud uit de overnametool (feestkalender, Dwarsbalk-winnaars, sponsoren, bestuur, Vrienden). Van het fotoarchief zitten alleen de tien foto's van het openingsbeeld erbij (`playground-fotos/`, verkleind), zodat de collage bovenaan zichtbaar is. De rest van de fotoalbums staat op de live site en in de map `fotoarchief/` (het volledige archief, ongeveer 1,2 GB, niet in git). Die map kun je gebruiken om een lokale WordPress met alle foto's te vullen: zet elk album in `wp-content/gallery/<nextgen_map>/` (zie `fotoarchief/fotoarchief.json`).

## Direct in de browser (niets installeren)

Open deze link:

https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/BramReuver/JCV-De-Dwarsliggers/main/lokaal/playground.json

WordPress Playground draait dan een tijdelijke WordPress in je browser, met het thema zoals het nu op GitHub staat (branch `main`). Het laden duurt de eerste keer een halve tot een hele minuut. Je bent automatisch ingelogd, dus je kunt ook het beheer en de Customizer bekijken. Niets wordt opgeslagen: sluit je het tabblad, dan is alles weg. Aan de echte website verandert niets.

De link werkt pas met een wijziging als die op GitHub staat. De link kun je ook doorsturen, bijvoorbeeld naar het bestuur.

## Op je eigen computer: WordPress Playground (Windows, macOS of Linux, geen Docker nodig)

Nodig: Node.js 20 of nieuwer (https://nodejs.org). Open een terminal (op Windows: PowerShell) in de hoofdmap van dit project en start:

```bash
npx @wp-playground/cli@latest server --mount=./thema:/wordpress/wp-content/themes/jcv-dwarsliggers-2027 --mount=./lokaal/playground-fotos:/wordpress/wp-content/gallery --mount=./lokaal:/lokaal --blueprint=./lokaal/blueprint.json --port=9400
```

Open daarna http://127.0.0.1:9400. Je bent automatisch ingelogd als beheerder (admin / password). Wijzigingen in `thema/` zie je direct na het verversen van de pagina, ook als ze nog niet op GitHub staan. Stoppen doe je met Ctrl+C; bij de volgende start begint de site weer leeg en wordt de testinhoud opnieuw geladen.

Playground downloadt WordPress bij de eerste start, dus je hebt internet nodig.

## Werkt het niet?

- Gebruik Local (https://localwp.com): maak een nieuwe site, kopieer of koppel `thema/` naar `wp-content/themes/jcv-dwarsliggers-2027`, activeer het thema en kies *Gereedschap > Dwarsliggers-overname > Bestaande inhoud overnemen*.
- Of met Docker: `npx @wordpress/env start` (zie CLAUDE.md).
