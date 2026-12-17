# JCV De Dwarsliggers – websitethema (overdracht voor Claude Code)

Dit is het WordPress-maatwerkthema voor JCV De Dwarsliggers uit Deurningen (carnavalsvereniging, sinds 1998), voor https://jcvdedwarsliggers.nl/.
Het thema is gebouwd met Claude (versies 2.0 t/m 2.7) en staat nu op versie **2.7.2**. Werk vanaf hier verder. Begin niet opnieuw.

Communiceer in het **Nederlands**. Gebruik in lijsten streepjes (-) en geen ronde opsommingstekens.

## Mappen

- `thema/` is het WordPress-thema `jcv-dwarsliggers-2027`. Alleen dit gaat naar de website.
- `docs/` bevat de documentatie: 01 leesmij, 02 beheerhandleiding, 03 installatie, 04 open punten, 05 wijzigingen per versie, 06 fotoarchief, 07 testresultaten, 08 concept en huisstijl. Lees 05 en 08 voordat je iets aan de vormgeving verandert.
- `referentie/` bevat screenshots (v2.5, de homepage van v2.6) en het fotoarchief-manifest (welke albums en foto's er zijn).
- `hulpmiddelen/preview-export/` bevat de scripts waarmee de statische preview is gemaakt. De paden daarin wijzen naar de oude werkomgeving (`/home/claude/...`), dus pas ze aan als je ze wilt gebruiken. Voor gewoon thema-onderhoud heb je ze niet nodig.
- `fotoarchief/` bevat het volledige fotoarchief (33 albums, 2.802 foto's, met `fotoarchief.json`). Het staat **niet in git** en hoort niet in de themazip. Gebruik het alleen om lokaal te testen.
- `maak-themazip.sh` maakt `jcv-dwarsliggers-thema.zip`. Die upload je in WordPress via Weergave > Thema's > Nieuwe toevoegen > Thema uploaden > Huidige vervangen.

## Hoe het thema in elkaar zit

- `functions.php` laadt alles uit `inc/`:
  - `helpers.php`: standaardwaarden (`dw_opt()`) en iconen;
  - `setup.php`: scripts, stijlen en menu's;
  - `content-types.php`: CPT's evenement, album, bestuurslid, dwarsbalk, sponsor, vriend, magazine en inzending, plus de taxonomieën evenement_type en album_categorie;
  - `meta-fields.php`: invoervelden;
  - `customizer.php`: het paneel "Dwarsliggers", velden via de closure `$add`, en `dw_hero_hoogheden()`;
  - `photos.php`: de koppeling met de bestaande NextGEN Gallery-tabellen, WebP op aanvraag en `dw_archief_fotos()`;
  - `forms.php`: contact, vrienden, sponsoring en de aangifte voor de Gouden Dwarsbalk;
  - `seo.php`;
  - `redirects.php`: oude URL's blijven werken;
  - `admin.php`;
  - `importer.php`: eenmalige overname, te vinden onder Gereedschap > Dwarsliggers-overname;
  - `seed-data.php`: jaarplanning 2026-2027, Dwarsbalk-winnaars en sponsoren.
- De stijl staat in `assets/css/main.css`. Latere versies zijn onderaan toegevoegd, met een opmerking per versie.
- Versienummer: verhoog bij elke uitgave zowel `Version:` in `style.css` als `DW_VERSION` in `functions.php`. Noteer de wijzigingen in `docs/05-wijzigingen-versie-2.md`.
- Het thema leest de foto's uit de bestaande NextGEN Gallery-installatie op de live site. Zonder die tabellen werkt het ook, maar dan zonder fotoalbums.

## Inhoudelijke afspraken (van de vereniging)

- De site is vooral voor **leden en oud-leden**. Belangrijk zijn: hoogheden, activiteiten, feestkalender, fotoarchief, nieuws, historie, Gouden Dwarsbalk, ledenportaal en herinneringen. Houd commerciële teksten en oproepen beperkt. Noem "leden en oud-leden" niet letterlijk op de site; het is alleen een richtlijn.
- Gebruik natuurlijke, korte en informele teksten. Gebruik geen slogans, geen geforceerde woordgrappen en geen AI-achtige zinnen. De site hoeft niet steeds te vertellen dat wij de Dwarsliggers zijn. Het eigenwijze karakter komt uit de foto's en de sfeer.
- Behoud de **rode huisstijl**. De officiële clubkleur is **#CC0605** (`--rood` in `main.css`). Grafische elementen alleen als ze echt mooi zijn. "Meer verenigingswebsite, minder marketingcampagne."
- **Gouden Dwarsbalk:** geen eerbetoon en geen Oscar. Hij gaat naar wie de club het afgelopen jaar het meest dwars heeft gezeten, met humor en een knipoog.
- **Hoogheden:** de bekendmaking is op 9 januari 2027. Het bestuur zet de grote foto en de namen klaar in de Customizer.
- De jaarplanning staat als evenementen in WordPress. De homepage en het archief werken automatisch op datum. Verzin geen tijden of locaties.

## Harde regels

- Gebruik nooit verzonnen verenigingsinformatie, verzonnen historische verbanden of fictieve foto's. Geen AI- of stockfoto's en geen foto's van andere verenigingen.
- Kopieer geen teksten, foto's, logo's of code van andere verenigingen.
- Verander niets aan het domein, de DNS, de e-mail of de hosting zonder expliciete toestemming. Houd de live site intact tot een nieuwe versie is goedgekeurd.
- Bouw geen eigen ledenportaal. Het ClubCollect-portaal blijft zoals het is en de site linkt er alleen naar.
- Neem geen besloten ledengegevens op in de code of in de documentatie.
- Vraag nooit om wachtwoorden in de chat. Omzeil geen beveiliging, firewall of limieten van de hosting.
- Test wijzigingen eerst lokaal of op een testomgeving en pas daarna live. Maak altijd eerst een back-up.

## Werkwijze

1. Lokaal testen kan met bijvoorbeeld Local (localwp.com) of `npx @wordpress/env start` (vraagt Docker). Koppel `thema/` als themamap.
2. Pas de code aan in `thema/`, test op desktop en mobiel en commit met een duidelijke Nederlandse omschrijving.
3. Bij een nieuwe uitgave: verhoog het versienummer, werk `docs/05` bij en draai `./maak-themazip.sh`.
4. Gewone inhoud (activiteiten, hoogheden, foto's, nieuws, sponsoren) gaat via WordPress zelf en niet via code. Zie `docs/02-beheerhandleiding.md`.
