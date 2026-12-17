# Nieuwe website JCV De Dwarsliggers: oplevering versie 2.0

Versie 2.5 · 4 december 2026 (homepage: de foto centraal, hoogheden en feestkalender voorop; zie document 05)

> **Welke versie installeren?** Installeer **versie 2.0**: `jcv-dwarsliggers-thema-v2.zip`.
> Versie 1.0 zit er alleen bij als back-up (`backup-versie-1/`).

## Wat zit er in dit pakket?

| Bestand / map | Wat is het? |
|---|---|
| `jcv-dwarsliggers-thema-v2.zip` | **Het WordPress-thema, versie 2.5.** Dit installeer je in de bestaande WordPress (zie document 03). |
| `broncode/jcv-dwarsliggers-2027/` | Dezelfde broncode, uitgepakt, om te lezen of aan te passen. |
| `preview/` | Statische kopie van de testomgeving: dezelfde bestanden als de gedeelde preview-link, met alle 2.484 foto's. Het makkelijkst bekijk je de preview via de gedeelde link. Wil je de map zelf openen? Dubbelklikken op `index.html` laat de pagina's zien, maar browsers blokkeren dan het uitknippen van de foto's. Start daarom in deze map een eenvoudige webserver (bijvoorbeeld `python3 -m http.server`) en open `http://localhost:8000`. |
| `screenshots/` | Alle pagina's op desktop, tablet en mobiel, plus het mobiele menu en de lightbox. |
| `01-LEESMIJ.md` | Dit document. |
| `02-beheerhandleiding.md` | Handleiding voor bestuursleden (staat ook in het beheer onder *Dashboard > Handleiding website*). |
| `03-installatie-en-migratie.md` | Installatie, migratie, oude en nieuwe adressen, terugdraaien. |
| `04-ontbrekend-en-toegang.md` | Wat nog ontbreekt, de fotoexport (met een bericht om door te sturen) en benodigde toegang. |
| `05-wijzigingen-versie-2.md` | Wat er in versie 2.0 is veranderd ten opzichte van 1.0. |
| `06-fotoarchief-controle.md` | Controle per album (aantallen), hoe de foto's zijn opgehaald, en hoe grote albums snel blijven. |
| `fotoarchief-manifest.json` | Lijst van alle 2.484 foto's per album, in de volgorde van NextGEN (back-up en controle). |
| `07-testresultaten.md` | Wat getest is en wat (nog) niet. |
| `08-creatief-concept-en-huisstijl.md` | Het concept "lekker dwars", kleuren, de nieuwe teksten en het boompje. Dit zijn **voorstellen**, ter goedkeuring. |
| `backup-versie-1/` | De complete oplevering van versie 1.0, ongewijzigd. |

## Versie 2.0 in het kort

Versie 2.0 bouwt voort op versie 1.0. Er is niet opnieuw begonnen. De techniek, het beheer, de overnametool en alle inhoud zijn gebleven. Wat er nieuw is:

- **Rood is de basis.** Clubrood in de kop (sinds versie 2.7.1 de officiële clubkleur #CC0605), de openingsfoto, de paginakoppen en de grote secties, met wit voor rust. Ongeveer 45% rood, 35% wit en licht, 15% donker en 5% groen.
- **Een sterkere Dwarsliggers-identiteit:** *professioneel in uitvoering, eigenwijs in karakter, lekker dwars in uitstraling.* Daarvoor zijn er de witte dwarsband met lopende tekst, schuine accenten en het **liggende boompje** uit het officiële logo.
- **Humor op vaste plekken:** de 404-pagina ("Deze pagina ligt dwars."), lege albums, een lege feestkalender en helemaal onderaan de pagina. De functionele delen (menu, formulieren, fotoarchief, beheer) zijn juist rustiger geworden.
- **Het officiële logo** (transparante PNG) is verwerkt, net als een favicon met het boompje.
- **Een eerlijk fotoarchief.** Elk album toont hoeveel foto's er op de oude site stonden. Onvolledige albums zijn duidelijk gemarkeerd.
- **Het volledige fotoarchief, ook in de preview:** alle 2.484 foto's in alle 32 albums, lokaal opgeslagen en per album gecontroleerd.

Het volledige overzicht staat in document 05.

## De belangrijkste keuze: een nieuw thema op de bestaande WordPress

Dit is ongewijzigd sinds versie 1.0:

- **Geen fotomigratie nodig.** Alle 2.484 foto's blijven op hun plek (`/wp-content/gallery/`). Het thema leest ze rechtstreeks uit de bestaande NextGEN-database.
- **Domein, e-mail, DNS en hosting blijven onaangeroerd.**
- **Het ledenportaal (ClubCollect) blijft precies zoals het is.** De website linkt er alleen naar. Er wordt niets aan de ledenadministratie veranderd en er worden geen ledengegevens opgeslagen.
- **Oude adressen blijven werken**, met 301-doorverwijzingen voor de oude albumlinks.
- **Geen extra kosten:** geen betaalde plugins en geen externe diensten.
- **Terugdraaien met één klik:** het oude thema weer activeren.
- **De huidige live-site is niet aangeraakt.** Alles is gebouwd en getest in een eigen testomgeving.

## Wat werkt al, en wat heeft nog iets nodig?

| Onderdeel | Status |
|---|---|
| Ontwerp, alle pagina's, navigatie, desktop, tablet en mobiel | ✅ Werkt (getest, zie document 07) |
| Fotoarchief, zoeken, filteren, fotoviewer | ✅ Werkt, met alle 2.484 foto's in alle 32 albums, ook in de preview. |
| Preview met alle foto's | ✅ Alle 2.484 foto's staan lokaal in de preview, per album gecontroleerd (document 06). |
| Bestuur, Dwarsbalk, 75 sponsoren (49 van de oude site en 26 uit de sponsorlijst van het bestuur), vrienden, magazine | ✅ Overgenomen. Graag het bestuur controleren. |
| Feestkalender en aftellen | ✅ De jaarplanning 2026–2027 (20 activiteiten) staat erin. Het aftellen gaat naar de Optocht Deurningen, 6 februari 2027. |
| Hoogheden op de homepage | ✅ King Sepp en Admiraal Stef (2026), met hun poster. Na de bekendmaking van de nieuwe hoogheden in de Customizer vervangen (document 02, hoofdstuk 8). |
| Formulieren | ✅ Werken en worden opgeslagen. ⚠️ Of de e-mail aankomt, moet op de live-site worden getest. |
| Ledenportaal | ✅ Alle knoppen verwijzen naar de bestaande ClubCollect-link. |
| Instagram | ⚠️ Er is niet ingelogd. Het bestuur kiest zelf maximaal 6 foto's. |
| Nieuwe teksten en het boompje | ⏳ **Voorstel**, wacht op goedkeuring van het bestuur (document 08). Alles is aan te passen of uit te zetten. |
| Livegang | ⏳ Na goedkeuring, via staging (document 03). |

## Terugkerende kosten

Ongewijzigd: **€ 0 extra per jaar.** Het thema is eigendom van de vereniging. Hosting, domein en ClubCollect blijven zoals ze zijn. De lettertypen en het logo zitten in het thema zelf.

## Volgende stappen

1. Het bestuur bekijkt de preview en document 08, en geeft akkoord of feedback op de nieuwe teksten en het boompje.
2. De websitebeheerder regelt een stagingkopie (of de fotoexport) volgens document 04.
3. Installatie en test op staging volgens document 03.
4. Livegang na goedkeuring.
