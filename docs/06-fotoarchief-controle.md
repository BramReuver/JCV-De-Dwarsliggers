# Controle fotoarchief

Versie 2.2 · 3 december 2026

## Samenvatting

| | Aantal |
|---|---|
| Albums op de huidige website | **32** (2011–2024) |
| Foto's op de huidige website (geteld op de albumpagina's, 3 december 2026) | **2.484** |
| Foto's opgehaald en lokaal opgeslagen | **2.484** |
| Foto's in de preview, te openen op volledig scherm | **2.484** |
| Albums die compleet zijn (aantal overal gelijk) | **32 van 32** |

**Het fotoarchief is compleet.** Alle 2.484 foto's uit alle 32 albums zijn opgehaald, gecontroleerd (geen enkel kapot bestand) en staan in de preview. Per album is het aantal overal gelijk: op de oude site, in de lijst, op schijf en in de preview. Op de echte site toont het thema dezelfde foto's rechtstreeks uit NextGEN.

## Aanvulling 17 december 2026: het volledige fotoarchief ontvangen

Het bestuur heeft het hele fotoarchief aangeleverd, in vier zips (`jcv-fotoarchief-deel1-2011-2015` tot en met `deel4-2026`).

- Uitgepakt in de map `fotoarchief/` naast het thema: 33 mappen, één per album, met `fotoarchief.json`, `fotoarchief.csv` en `LEESMIJ.md`.
- Gecontroleerd tegen `fotoarchief.json` en tegen ons eigen `fotoarchief-manifest.json`: **33 albums, 2.802 foto's, niets ontbreekt en er zijn geen extra bestanden**. Ook de volgorde per album is gelijk.
- De map staat **niet in git** (ongeveer 1,2 GB) en zit niet in de themazip. Zo vraagt de LEESMIJ van het archief het ook. Hij dient om lokaal te testen en als back-up.
- De lokale testsite toont nu alle albums compleet, ook Gala foto's 2026 met alle 318 foto's.
- Op de echte website verandert er niets: het thema leest de foto's daar rechtstreeks uit NextGEN.
- In het archief zijn de bestandsnamen in kleine letters. In NextGEN hebben 399 namen hoofdletters (bijvoorbeeld `Qlickfotografie_150208_059.jpg`). Voor de lokale test zijn de bestanden onder de NextGEN-naam gezet, net als op de server.
- De camerafoto's van Optocht Langeveen 2024 en Gala foto's 2026 zijn in het archief verkleind tot 2.400 pixels. De originelen blijven op de server.

## Aanvulling 9 december 2026: Gala foto's 2026

Op de oude site is een nieuw album bijgekomen:

| Album | Datum | Map | NextGEN-galerij | Foto's op de oude site |
|---|---|---|---|---|
| Gala foto's 2026 | 20 november 2026 | `gala-fotos-2026` | 35 | **318** |

- Daarmee staan er op de oude site **33 albums** met **2.802 foto's**.
- Het album staat in `fotoarchief-manifest.json` (318 bestandsnamen, in de volgorde van NextGEN) en in de controletabel van de overnametool (versie 2.6.1).
- De oude link `/fotoalbum/?album=all&gallery=35` stuurt door naar `/fotoalbum/gala-fotos-2026/`.
- Het thema toont de foto's op de echte site rechtstreeks uit NextGEN. Ze hoeven dus niet gekopieerd te worden. Na de installatie maakt *Gereedschap > Dwarsliggers-overname > Stap 2* het album aan.
- De 318 foto's zijn niet allemaal gedownload, alleen 9 als steekproef voor de lokale test en de Playground-link. De tabellen hieronder zijn de stand van 3 december 2026.



1. **Toegang.** Het bestuur heeft het domein `jcvdedwarsliggers.nl` toegevoegd aan de toegestane websites van de werkomgeving (instellingen van Claude). Er is niets veranderd aan de website, de hosting of de firewall, en er is nergens ingelogd.
2. **Albums uitlezen.** De 32 openbare albumpagina's (`/fotoalbum/?album=all&gallery=3` t/m `34`) zijn opgehaald, met 8 seconden pauze ertussen. Elke pagina toont alle foto's van dat album. Daaruit volgt per album de lijst met bestandsnamen, in de volgorde van NextGEN. Die lijst staat in `fotoarchief-manifest.json`.
3. **Foto's downloaden.** De originele bestanden zijn opgehaald uit `/wp-content/gallery/<map>/<bestand>.jpg`. Dat ging over één verbinding en met maximaal 2 foto's per seconde, ongeveer zo zwaar als een bezoeker die een album opent. Mislukte verzoeken zijn later opnieuw geprobeerd. De server heeft geen enkele keer geblokkeerd (geen 403 of 429).
4. **Controleren.** Per album is gecontroleerd of het aantal foto's overal gelijk is: op de oude site, in de lijst, op schijf en in de preview (tabel hieronder).
5. **Webversies.** Van elke foto zijn een overzichtsfoto (480 px) en een grote foto (maximaal 1600 px) gemaakt, allebei als WebP.

De WordPress-mediabibliotheek bevat geen albumfoto's. Alle albumfoto's staan in NextGEN Gallery, in de map `/wp-content/gallery/`. De mediabibliotheek heeft alleen losse afbeeldingen voor pagina's en berichten.

## Per album

Kolommen:
- **Oude site:** het aantal foto's uit de telling van december 2026.
- **Lijst:** het aantal foto's op de albumpagina.
- **Opgehaald:** het aantal originele bestanden dat lokaal staat.
- **Preview:** het aantal foto's dat in de preview te openen is.

| Album | Jaar | Map | Oude site | Lijst | Opgehaald | Preview | |
|---|---|---|---|---|---|---|---|
| Gala foto’s 2024 | 2024 | `gala-fotos-2024` | 342 | 342 | 342 | 342 | ✅ |
| Optocht Langeveen 2024 | 2024 | `optocht-langeveen-2024` | 304 | 304 | 304 | 304 | ✅ |
| Gala achterwand 2022 | 2022 | `gala-2022` | 146 | 146 | 146 | 146 | ✅ |
| Gala sfeerfoto’s 2022 | 2022 | `gala-2022_1` | 182 | 182 | 182 | 182 | ✅ |
| Gala | 2017 | `gala` | 69 | 69 | 69 | 69 | ✅ |
| Opkomst 2017 | 2017 | `opkomst-2017` | 61 | 61 | 61 | 61 | ✅ |
| Optocht Albergen 2017 | 2017 | `optocht-albergen-2017` | 58 | 58 | 58 | 58 | ✅ |
| Schietvereniging 2017 | 2017 | `schietvereniging-2017` | 26 | 26 | 26 | 26 | ✅ |
| Gevelversiering | 2016 | `gevelversiering` | 32 | 32 | 32 | 32 | ✅ |
| Night Before | 2016 | `night-before` | 75 | 75 | 75 | 75 | ✅ |
| Opkomst 2016 | 2016 | `opkomst-2016` | 104 | 104 | 104 | 104 | ✅ |
| Optocht Deurningen | 2016 | `optocht-deurningen` | 34 | 34 | 34 | 34 | ✅ |
| Receptie & Albergen | 2016 | `receptie-albergen` | 64 | 64 | 64 | 64 | ✅ |
| Albergen 2015 | 2015 | `albergen-2015` | 75 | 75 | 75 | 75 | ✅ |
| Deurningen 2015 | 2015 | `deurningen-2015` | 20 | 20 | 20 | 20 | ✅ |
| Hades 2015 | 2015 | `hades-2015` | 56 | 56 | 56 | 56 | ✅ |
| Night Before 2015 | 2015 | `night-before-2015` | 31 | 31 | 31 | 31 | ✅ |
| Opkomst 2015 | 2015 | `opkomst-2015` | 80 | 80 | 80 | 80 | ✅ |
| Receptie 2015 | 2015 | `receptie-2015` | 23 | 23 | 23 | 23 | ✅ |
| Schietvereniging 2015 | 2015 | `archief` | 24 | 24 | 24 | 24 | ✅ |
| Deurningen 2014 | 2014 | `deurningen-2014` | 54 | 54 | 54 | 54 | ✅ |
| Opkomst 2014 | 2014 | `opkomst-2014` | 43 | 43 | 43 | 43 | ✅ |
| Schietvereniging 2014 | 2014 | `schietvereniging-2014` | 26 | 26 | 26 | 26 | ✅ |
| 12e vd 12e | 2013 | `12e-vd-12e` | 14 | 14 | 14 | 14 | ✅ |
| Deurningen 2013 | 2013 | `deurningen-2013` | 47 | 47 | 47 | 47 | ✅ |
| Gala 2013 | 2013 | `gala-2013` | 103 | 103 | 103 | 103 | ✅ |
| Night Before 2013 | 2013 | `night-before-2013` | 62 | 62 | 62 | 62 | ✅ |
| Receptie/Albergen 2013 | 2013 | `receptiealbergen-2013` | 41 | 41 | 41 | 41 | ✅ |
| Schietvereniging 2013 | 2013 | `schietvereniging-2013` | 20 | 20 | 20 | 20 | ✅ |
| Sluitingsavond 2013 | 2013 | `sluitingsavond-2013` | 29 | 29 | 29 | 29 | ✅ |
| Gala 2012 | 2012 | `gala-2012` | 141 | 141 | 141 | 141 | ✅ |
| Gala 2011 | 2011 | `gala-2011` | 98 | 98 | 98 | 98 | ✅ |
| **Totaal (32 albums)** | | | **2.484** | **2.484** | **2.484** | **2.484** | |

## Drie situaties

| | Preview (nu) | Testkopie bij de hosting (staging) | Definitieve website |
|---|---|---|---|
| Foto's | Alle 2.484, lokaal in de preview | Alle, rechtstreeks van de eigen server | Alle, rechtstreeks van de eigen server |
| Afhankelijk van de oude site? | Nee | Nee | Nee |
| Wat is nodig? | Niets meer | Thema installeren (document 03) | Thema installeren en de overnametool draaien (document 03) |

**Voor de echte website hoeft niets te worden overgezet.** Het thema leest de bestaande NextGEN-albums uit de eigen database en de map `/wp-content/gallery/`. De gedownloade kopie is alleen voor de preview, en als extra back-up.

## Hoe blijft een album met honderden foto's snel?

- **Op de echte site:**
  - Een albumpagina toont eerst 40 foto's. De rest volgt automatisch bij het scrollen, of met de knop "Meer foto's laden".
  - Alle foto's worden pas geladen als ze bijna in beeld komen (lazy loading).
  - In het WordPress-thema gebruikt het overzicht kleine WebP-versies van 480 en 960 px. Op volledig scherm komt een versie van maximaal 1600 px. Het origineel blijft bewaard.
  - Stap 3 van de overnametool maakt die versies alvast aan. Daarna laden ook de grootste albums meteen.
- **In de preview:**
  - In de online preview zijn de foto's per album gebundeld in fotovellen: overzichtsfoto's (400 px) per 96 en grote foto's (1200 px) per 9. De browser knipt de losse foto weer uit het vel. Dat is nodig omdat een preview maximaal 512 bestanden en 256 MB mag bevatten. Nu zijn het 480 bestanden en 213 MB, in plaats van ruim 7.000 losse bestanden. Op volledig scherm is een foto in de preview dus maximaal 1200 px. Op de echte website is dat 1600 px, met het origineel als bron.
  - Een pakket wordt pas opgehaald als je naar die foto's scrolt of er een opent. Daarna knipt de browser de foto eruit.
  - Je ziet dezelfde pagina als op de echte site.

## Bladeren en volledig scherm

- Elke foto opent groot in de fotoviewer. De teller laat zien welke foto je bekijkt (bijvoorbeeld 14 / 342).
- **Desktop:** bladeren met de pijlknoppen of de pijltoetsen, sluiten met Esc. Met de knop voor volledig scherm vult de foto het hele scherm.
- **Mobiel:** bladeren door naar links of rechts te vegen, sluiten met het kruisje.
- De volgende en de vorige foto worden alvast geladen, zodat bladeren vloeiend gaat.

## Bijzonderheden

- **Hades 2015.** Op de cover van dit album hangt op de achtergrond een muurschildering met de vlag van de Amerikaanse Confederatie. Advies: kies in NextGEN een andere voorbeeldafbeelding (preview image).
- **Schietvereniging 2015** staat op de server in de map `archief`. Het thema gebruikt het pad uit de database, dus dat werkt gewoon.
- **Datums.** Voor *Gala sfeerfoto's 2022*, *Gala achterwand 2022* en *Deurningen 2014* toont de oude site geen datum. Het thema gebruikt het jaartal uit de titel.
- **Verborgen foto's.** Foto's die in NextGEN op "verbergen" staan, toont de oude site niet, en ze zijn dus ook niet opgehaald. Op de echte site blijven ze verborgen.
