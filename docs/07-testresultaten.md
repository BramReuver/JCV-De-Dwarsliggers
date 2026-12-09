# Testresultaten versie 2.2

Versie 2.2 · 3 december 2026

## Testomgeving

- Lokale WordPress (6.7) met het thema `jcv-dwarsliggers-2027` versie 2.2.0. De structuur is dezelfde als die van de live-site: dezelfde NextGEN-tabellen, de 32 albums met hun bestandsnamen en aantallen, en de overgenomen inhoud (bestuur, 25 Dwarsbalk-winnaars, 49 sponsoren, 24 vrienden, magazine).
- **Alle 2.484 echte foto's** van de huidige site, in alle 32 albums, met dezelfde bestandsnamen en dezelfde volgorde als in NextGEN (zie document 06).
- Getest in Google Chrome (headless, via Playwright) op drie schermbreedtes:
  - **desktop** 1440 × 900
  - **tablet** 820 × 1180
  - **mobiel** 390 × 844
- Ook getest: de statische preview, zoals die gedeeld wordt.

## Resultaten

### Pagina's en links
| Test | Resultaat |
|---|---|
| Alle 13 hoofdpagina's en 32 albumpagina's geven status 200 | ✅ |
| Een niet-bestaande pagina geeft 404 met de eigen 404-pagina | ✅ |
| Statische preview: 67 pagina's (inclusief de 20 activiteiten) en 168 interne links, geen enkele kapotte link | ✅ |
| Statische preview: geen JavaScript-fouten, ook niet in de 32 albums | ✅ |
| Statische preview: geen kapotte afbeeldingen (op elke pagina gecontroleerd) | ✅ |
| Geen PHP-meldingen (Warning, Notice, Fatal) in de pagina's | ✅ |
| Geen JavaScript-fouten op welke pagina dan ook | ✅ |
| Oude albumlink `?album=all&gallery=29` → 301 naar `/fotoalbum/optocht-albergen-2017/` | ✅ |
| Oud overzicht `?album=all` → 301 naar `/fotoalbum/` | ✅ |
| `/wp-sitemap.xml` geeft 200 | ✅ |
| Open Graph-afbeelding en JSON-LD aanwezig; titel correct | ✅ |

### Opmaak per schermbreedte
| Test | Desktop | Tablet | Mobiel |
|---|---|---|---|
| Geen horizontale scrollbalk (13 pagina's) | ✅ | ✅ | ✅ |
| Rode kop met logo en Ledenportaal | ✅ | ✅ | ✅ (slot-icoon) |
| Menu: op desktop staat het in de kop; het mobiele menu (rood, volledig scherm) opent en sluit, ook met Escape | ✅ | ✅ | ✅ |
| Liggend boompje in de openingsfoto | ✅ | ✅ | verborgen (bewust, te klein) |
| Fotostapel, kaarten en cijfertegels | ✅ | ✅ | ✅ (onder elkaar) |
| Sponsortegels op de pagina Sponsoren | 5 kolommen | 3 kolommen | 2 kolommen |

Screenshots van alle pagina's op alle drie de breedtes staan in de map `screenshots/`.

### Fotoarchief (versie 2.2)
| Test | Resultaat |
|---|---|
| Alle 2.484 gedownloade bestanden zijn echte, leesbare foto's (elk bestand gecontroleerd) | ✅ 0 kapot |
| WordPress: per album evenveel foto's als op de oude site (alle 32 albums) | ✅ 32 van 32 |
| Preview: elk album bevat alle foto's, de eerste overzichtsfoto laadt, en de **laatste** foto van elk album opent in de fotoviewer | ✅ 32 van 32, samen 2.484 foto's |
| Gepubliceerde preview: 480 bestanden en 213 MB (de grens is 512 bestanden en 256 MB); getest met precies dezelfde bestanden op een lokale server: de fotovellen worden in het album en in de fotoviewer goed uitgeknipt, op desktop en mobiel | ✅ |
| Grootste album (Gala foto's 2024, 342 foto's), mobiel: helemaal naar beneden scrollen laadt alle 342 foto's; de laatste 12 overzichtsfoto's verschijnen | ✅ |
| Lazy loading: bij openen worden alleen de eerste fotopakketten opgehaald, de rest pas bij het scrollen | ✅ (1 pakket bij openen, meer bij het scrollen) |
| Fotoviewer desktop: openen, 10× bladeren met de pijltoets, teller klopt ("14 / 342") | ✅ |
| Fotoviewer mobiel: 3× vegen bladert drie foto's verder ("7 / 342"), ook bij Optocht Langeveen 2024 ("7 / 304") | ✅ |
| WordPress-thema zelf: albumpagina met 342 foto's, eerste 40 direct, fotoviewer bladert van foto 1 naar 342 | ✅ |
| Stap 3 van de overnametool: webversies (480, 960 en 1600 px) van een origineel van 6000 × 4000 px | ✅ ongeveer 2 seconden voor alle drie |

### Functies
| Test | Resultaat |
|---|---|
| Fotoarchief: zoeken op "gala" | ✅ 7 albums |
| Fotoarchief: jaarfilter 2016 | ✅ 5 albums |
| Fotoarchief: categorie Opkomst | ✅ 4 albums |
| Fotoarchief: zoeken op "night" | ✅ Night Before, Night Before 2015 en Night Before 2013 |
| Fotoarchief: zoekterm zonder resultaat toont een lege staat | ✅ |
| Lightbox opent (foto 1/6), bladert met de pijltoetsen en sluit met Escape | ✅ |
| Onvolledig album toont "x foto's van de y" en het rode blok "Album nog niet compleet" | ✅ (getest in versie 2.0; nu zijn alle albums compleet) |
| Feestkalender: aankomend evenement verschijnt op de homepage, met de kaart "Eerstvolgende" in de openingsfoto | ✅ (met tijdelijke testevenementen, daarna verwijderd) |
| Feestkalender: afgelopen evenement komt in "Afgelopen evenementen" | ✅ |
| Lege feestkalender toont "Zelfs dwarsliggers plannen vooruit." | ✅ |
| Jaarplanning: 18 aankomende en 2 afgelopen activiteiten, in de juiste volgorde en met de juiste dag | ✅ |
| Overnametool: de jaarplanning twee keer importeren geeft geen dubbele activiteiten | ✅ |
| Hoogheden: met kop en namen ingevuld en het vinkje aan staan ze groot op de openingsfoto (desktop en mobiel); met het vinkje uit is de plek leeg | ✅ (King Sepp en Admiraal Stef met poster; overnametool zet ze één keer klaar en overschrijft niets) |
| Aftellen telt elke seconde af | ✅ |
| Contactformulier: leeg versturen toont 3 foutmeldingen | ✅ |
| Contactformulier: geldig versturen → bedankmelding en de inzending wordt opgeslagen | ✅ |
| Ongeldig e-mailadres wordt ook op de server geweigerd | ✅ |
| Spam via het verborgen veld wordt stil genegeerd | ✅ |
| Vrienden: een bedrag kiezen vult het formulier in, versturen → bedankt | ✅ |
| Statische preview: formulieren versturen niets en tonen "Preview: niet verstuurd" | ✅ |
| Footer: boompje "rolt om" als je helemaal onderaan bent | ✅ |
| Instelling "minder beweging": animaties staan stil en de lopende banden worden gewone, stilstaande rijen | ✅ (getest met de browserinstelling "reduced motion") |

### Beheer
| Test | Resultaat |
|---|---|
| 15 beheerschermen (dashboard, alle lijsten en nieuw-schermen, overnametool, handleiding, Customizer) laden zonder fouten | ✅ |
| Evenement opslaan via het beheer bewaart de datum correct | ✅ |
| Overnametool: tabel *Controle: foto's per album* toont het aantal in de database, op de oude site en op de server, met het totaal 2.484 / 37 | ✅ |
| Overnametool: stap 1 twee keer draaien geeft geen dubbele inhoud | ✅ (getest in v1, de code is niet veranderd) |
| Customizer: nieuwe velden voor dwarsband, liggende boom, derde titelregel en de kop van "Wie zijn wij?" | ✅ |

### Versie 2.3: Gouden Dwarsbalk en doelgroep

| Test | Resultaat |
|---|---|
| Geen "Oscar", "in positieve zin", "voordracht", "Voor leden en oud-leden" of "Oud-lid?" meer in de zichtbare tekst van alle 65 pagina's van de preview | ✅ (alleen nog als interne naam van het formulier, onzichtbaar) |
| Dwarsbalk-pagina en homeblok op desktop, tablet en mobiel: de stempel "Officieel dwars" valt nergens over tekst, en er ontstaat geen horizontaal scrollen | ✅ |
| Formulier "Iemand aangeven" in WordPress invullen en versturen: de bedanktekst verschijnt | ✅ |
| Over ons heeft weer een eigen introductie | ✅ |
| Overnametool: de oude introtekst (de Oscar-versie) wordt vervangen, een eigen tekst van het bestuur blijft staan | ✅ (gecontroleerd in de code en in de testomgeving) |
| Fotoarchief na de wijziging: alle 32 albums en 2.484 foto's, het grootste album tot onderaan, en de linkcontrole (1.250 interne links, 0 fout) | ✅ |

### Versie 2.4: verfijning na feedback

| Test | Resultaat |
|---|---|
| Geen "Helemaal onderaan", "Lekker dwars", "Samen dwarsliggen?", "Geen vraag is ons te dwars" of "Serieus bezig…" meer in de 65 pagina's van de preview | ✅ |
| Albumtitels en datums naast de huidige website gelegd (32 albums) | ✅ alles gelijk; 3 albums zonder datum tonen nu alleen het jaartal in plaats van "1 januari" |
| Tijdlijn Over ons op 390, 820 en 1440 px breed: niets valt buiten het scherm | ✅ |
| Sponsorpagina: 4 logo's en 45 namen in één raster, ook op mobiel; witte logo op een zwarte tegel | ✅ |
| Fotoarchief (32 albums, 2.484 foto's), grootste album tot onderaan, linkcontrole (1.250 interne links, 0 fout) en formulieren | ✅ |
| Feestkalender | ✅ ongewijzigd |

### Versie 2.5: homepage met de foto centraal

| Test | Resultaat |
|---|---|
| Hero zonder witte balkje en zonder grote tekst; de foto is goed zichtbaar op 1440, 820 en 390 px breed | ✅ |
| Hoogheden groot bovenaan: getest met een testfoto en de datum in het verleden. De foto, kop en namen verschijnen en het hoogheden-blok verdwijnt. Daarna is alles teruggezet. Met de datum 9 januari 2027 blijft de gewone foto staan. | ✅ (zie screenshots/01b-home-hoogheden-voorbeeld.png; de testnamen zijn niet echt) |
| Balk onder de foto: eerstvolgende activiteit uit de feestkalender (nu de Wildactie op 19 december) en de knoppen | ✅ |
| Feestkalender: 20 activiteiten van de jaarplanning plus de bekendmaking op 9 januari, op datum; Opbokbal en Gala JCV staan bij "Afgelopen" | ✅ |
| "Weet je nog?": twee foto's uit oudere albums, met een link naar het album | ✅ (in de statische preview staan de foto's van de dag van het bouwen; op de echte site wisselen ze per dag) |
| Fotoarchief (32 albums, 2.484 foto's), grootste album tot onderaan, linkcontrole (66 pagina's, 1.252 interne links, 0 fout), formulieren en geen JS-fouten | ✅ |

## Wat níet getest is (eerlijk overzicht)

Dit kon ik in deze omgeving niet testen. Het moet **op staging of de live-site** worden gecontroleerd (zie de checklist in document 03):

- **Of e-mail van de formulieren echt aankomt.** Dat hangt af van de mailinstellingen van de hosting. Inzendingen worden altijd ook in het beheer opgeslagen, dus er gaat niets verloren.
- **Stap 3 van de overnametool op de echte hosting:** voor alle 2.484 foto's samen. Getest is één groot origineel in de testomgeving; hoe snel de hosting is, moet blijken (reken op 1 tot 2 uur).
- **Samenwerking met de echte plugins:** Yoast SEO, NextGEN Gallery (de actuele versie op live), Contact Form 7 en eventuele cache- of beveiligingsplugins.
- **De snelheid op de echte hosting.**
- **Echte apparaten:** iPhone (Safari), Android (Chrome), Firefox en Edge. Getest is alleen Chrome met schermbreedtes van telefoon en tablet. De techniek is standaard (geen experimentele CSS), maar een korte controle op een echte telefoon wordt aangeraden.
- **De ClubCollect-link:** de knoppen verwijzen naar het bestaande adres. Inloggen in het portaal zelf heb ik niet getest; dat valt buiten de website.
- **Schermlezers:** de basis (skiplink, labels, focus, alt-teksten) zit erin, maar er is niet getest met VoiceOver of NVDA.
