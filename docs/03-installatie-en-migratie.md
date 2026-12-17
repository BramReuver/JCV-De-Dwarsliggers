# Installatie en migratie

Versie 2.7.1 · 17 december 2026

> Installeer **`jcv-dwarsliggers-thema.zip`** (themaversie 2.7.1). Je maakt hem met `./maak-themazip.sh`. De zip bevat alleen het thema (map `jcv-dwarsliggers-2027`). De map `fotoarchief/` hoort er niet in: de foto's staan al op de server.

Het uitgangspunt is: **de huidige website blijft online en ongewijzigd** totdat het bestuur de nieuwe versie heeft goedgekeurd. Er hoeft niets aan het domein, de DNS, de e-mail of het ledenportaal te veranderen.

## Benodigd

- Een eigen account in het WordPress-beheer met de rol **Beheerder**. De huidige websitebeheerder maakt dat aan via *Gebruikers > Nieuwe toevoegen*: e-mailadres invullen en de rol Beheerder kiezen. Je krijgt dan een mail met een link en kiest daar zelf een wachtwoord. Stuur nooit wachtwoorden door, ook niet per mail of app.
- Bij voorkeur een **stagingomgeving** (testkopie) bij de hosting. De meeste hosters hebben een knop "Staging aanmaken". Is die er niet, gebruik dan de gratis plugin *WP Staging*.
- Een **back-up** van de site. Die kan de huidige beheerder of de hoster maken. Heb je zelf toegang tot het hostingpaneel, dan kan het ook daar. Dit is alleen voor de back-up, niet voor de DNS.
- Technisch: WordPress 6.3 of nieuwer (live staat 7.1) en PHP 7.4 of nieuwer, met GD of Imagick. Dat is standaard.

## Draaiboek livegang 10 januari 2027

Het bestuur heeft de site goedgekeurd via de Playground-link. De livegang is gepland op 10 januari 2027, de dag dat ook het boekje van 2027 online komt.

**Vóór 10 januari, te regelen met de huidige websitebeheerder:**
- [ ] Een WordPress-account met de rol Beheerder (zie "Benodigd").
- [ ] Afspraak wie op 10 januari de back-up maakt.
- [ ] Weten bij welke provider de hosting en het domein staan, en wie daar eigenaar van is. Dat is voor later; op 10 januari hoeft daar niets te veranderen.
- [ ] Weten welke e-mailadressen op het domein in gebruik zijn, zodat die bij een latere overdracht niet worden vergeten.

**Op 10 januari:**
1. Maak een **volledige back-up** (bestanden én database) en bewaar die buiten de server.
2. Upload de themazip en activeer het thema (fase A, stap 3).
3. Draai de overnametool, stap 1 tot en met 3, en controleer de tabel (fase A, stap 4).
4. Loop de Customizer na (fase A, stap 5).
5. Zet het boekje van 2027 erbij via *Magazines > Nieuw toevoegen* (document 02, paragraaf 7).
6. Doe de controles van fase B, stap 3 tot en met 6.
7. Loop de testlijst van fase A, stap 7 na op de live-site.

Gaat er iets mis, dan staat onder "Terugdraaien" hoe je binnen een minuut terug bent bij de oude site.

**Domein en hosting overnemen: los hiervan en later.** Voor de nieuwe site hoeft niets aan de DNS te veranderen: hij draait in dezelfde WordPress op dezelfde server. Wil de vereniging het domein en de hosting zelf in beheer nemen, doe dat dan op een ander moment. Dat gaat met een verhuis- of autorisatiecode van de provider, of door de vereniging als eigenaar van het account in te stellen. Bij een verhuizing van de hosting of een DNS-wijziging kan de e-mail op het domein tijdelijk uitvallen. Zo'n stap staat daarom los van de livegang van het thema, en alleen met toestemming van het bestuur.

Een stagingomgeving (fase A) blijft de veiligste manier om eerst te testen. Is die er niet, dan is de back-up uit stap 1 je vangnet.

## Fase A – Testen op staging (de live-site blijft ongemoeid)

1. Maak een **volledige back-up** (bestanden én database) van de live-site en bewaar die buiten de server.
2. Maak een **stagingkopie** van de site.
3. Ga op staging naar **Weergave > Thema's > Nieuw thema > Thema uploaden** en kies `jcv-dwarsliggers-thema.zip`. Klik op *Nu installeren* en daarna op *Activeren*.
   - Staat er al een eerdere versie van dit thema op? Dan vraagt WordPress of je het thema wilt *vervangen door de geüploade versie*. Kies dat. Inhoud en instellingen blijven bewaard.
   - Het nieuwe thema heeft een eigen mapnaam (`jcv-dwarsliggers-2027`). Het oude thema (`dwarsliggers`) blijft dus gewoon staan.
4. Ga naar **Gereedschap > Dwarsliggers-overname**:
   1. *Stap 1 – Bestaande inhoud overnemen.* Dit maakt bestuur, Dwarsbalk-winnaars, sponsoren, vrienden en het boekje van 2026 aan, plus de nieuwe pagina's Over ons, Nieuws en Privacyverklaring. De huidige instellingen voor homepage en berichtenpagina worden eerst bewaard (zie "Terugdraaien").
   2. *Stap 2 – Fotoalbums overnemen.* Dit maakt de 33 albums aan vanuit NextGEN (tot en met Gala foto's 2026). De foto's zelf worden niet verplaatst.
   3. *Stap 3 – Webversies aanmaken.* Laat het venster openstaan tot "klaar". De tool maakt per foto drie versies (480, 960 en 1600 px), steeds twee foto's per keer. Sommige originelen zijn 6000 px en ruim 10 MB (onder andere Optocht Langeveen 2024 en Gala foto's 2026). Reken op ongeveer 1 tot 2 uur voor alle 2.802 foto's. Stopt het halverwege (bijvoorbeeld omdat de laptop in slaap valt), klik dan opnieuw op Start: foto's die al klaar zijn, worden overgeslagen.
   4. Controleer de tabel **Controle: foto's per album**. Elke rij moet "✔ compleet" tonen. Bij "ontbreken" staat een foto wel in de database, maar niet op de server. Die was dus op de oude site ook al stuk. De kolom *Op oude site (telling dec. 2026)* is ter vergelijking (zie document 06).
5. Ga naar **Weergave > Customizer > Dwarsliggers**:
   - *Formulieren*: vul in naar welk adres inzendingen moeten gaan. Kijk in *Contact > Formulieren* (Contact Form 7) bij het Vrienden-formulier naar welk adres het nu mailt.
   - Wil het bestuur het oude Vrienden-formulier blijven gebruiken? Vul dan de shortcode in, bv. `[contact-form-7 id="123"]`.
   - *Homepage: openingsbeeld*: standaard staat bovenaan de collage met foto's uit het eigen fotoarchief. Kies alleen "Eigen foto" als het bestuur één vaste foto wil. Na de bekendmaking van de nieuwe hoogheden (9 januari): vul *Homepage: nieuwe hoogheden groot bovenaan* in.
   - *Aftellen*: zet het aan en vul de bevestigde datum in.
   - *Huisstijl: dwarsband en liggende boom*: pas de teksten aan of zet het boompje uit, afhankelijk van het besluit over document 08.
   - *Site-identiteit*: het officiële logo zit al in het thema. Wil je een ander logo of favicon, kies het dan hier.
6. Vul aan wat in `04-ontbrekend-en-toegang.md` staat: foto's van Dwarsbalk-winnaars, het boekje van 2027 (vanaf 10 januari), sponsorlogo's en de introtekst van de Vrienden-pagina. Kies ook een andere cover voor het album Hades 2015 (zie document 06).
7. **Test** op staging:
   - [ ] Alle menu-items en knoppen, op telefoon en computer.
   - [ ] Een paar oude albumlinks, bv. `/fotoalbum/?album=all&gallery=34`. Die moeten doorsturen naar het juiste album.
   - [ ] Elk formulier één keer invullen en controleren of de e-mail aankomt. Komt hij niet aan, installeer dan *WP Mail SMTP* en koppel het verenigingsmailadres.
   - [ ] De knop Ledenportaal opent ClubCollect en inloggen werkt zoals altijd.
   - [ ] Een album met veel foto's openen: snel laden, bladeren in de lightbox.
   - [ ] Een link delen in WhatsApp: je ziet een preview met foto.
   - [ ] Een album openen dat helemaal compleet is: er staat **geen** rood blok "Album nog niet compleet".
   - [ ] Een korte controle op een echte iPhone en Android-telefoon.
8. Laat het bestuur de staging-site bekijken en **goedkeuren**.

## Fase B – Livegang (na goedkeuring)

1. Maak opnieuw een **volledige back-up** van de live-site.
2. Herhaal op de live-site stap 3 tot en met 6 van fase A. Alternatief: laat de hoster de staging naar live zetten, maar alleen als er sinds de kopie niets op live is veranderd.
3. Ga naar **Instellingen > Permalinks** en klik op *Wijzigingen opslaan*. Dit vernieuwt de adressen.
4. Leeg de cache als er een cacheplugin of servercache actief is.
5. Controleer direct na livegang: de homepage, /fotoalbum/, een oud albumadres, /bestuur/, het ledenportaal en één formulier.
6. Bij Yoast SEO: ga naar *Yoast > Instellingen > Site-structuur* en controleer of Evenementen, Fotoalbums en Magazines zijn opgenomen in de sitemap.

Geen DNS-wijziging nodig: de nieuwe site draait op dezelfde installatie onder **https://jcvdedwarsliggers.nl/**. MX-records, e-mailadressen, subdomeinen en de koppeling met ClubCollect blijven ongewijzigd.

## Terugdraaien (rollback)

- **Binnen 1 minuut:** Weergave > Thema's > het oude thema **Dwarsliggers** activeren. Alle oude pagina's, albums en formulieren staan er nog en zijn niet aangepast.
- Zet daarna onder *Instellingen > Lezen* de homepage- en berichtenpagina terug. De oude waarden staan in de database-optie `dw_oude_instellingen`.
- De nieuwe inhoud (evenementen, albums, enz.) blijft onzichtbaar in de database staan en doet geen kwaad.
- Gaat er iets ernstigers mis: zet de back-up uit stap B1 terug.

## Oude en nieuwe adressen

| Oud | Nieuw | Toelichting |
|---|---|---|
| `/` | `/` | Homepage, vernieuwd |
| `/fotoalbum/` | `/fotoalbum/` | Nieuw fotoarchief, zelfde adres |
| `/fotoalbum/?album=all&gallery=N` | `/fotoalbum/{albumnaam}/` | 301-doorverwijzing per album (alle 33) |
| `/bestuur/` | `/bestuur/` | Zelfde adres, nieuw ontwerp |
| `/dwarsbalk/` | `/dwarsbalk/` | Zelfde adres, nieuw ontwerp, plus formulier om iemand aan te geven |
| `/sponsoren/` | `/sponsoren/` | Zelfde adres, plus "sponsor worden"-formulier |
| `/contact/` | `/contact/` | Zelfde adres, plus contactformulier |
| `/vrienden-van-dwarsliggers/` | `/vrienden-van-dwarsliggers/` | Zelfde adres, nieuw formulier |
| `/695` (magazine) | `/magazine/` | Gaf op de oude site een 404. Stuurt nu door (301) naar het overzicht van de boekjes |
| `app.clubcollect.com/ma/3323395c…` | ongewijzigd | Ledenportaal |
| – | `/over-ons/` | Nieuw |
| – | `/agenda/` | Nieuw: feestkalender (evenementen op `/agenda/{naam}/`) |
| – | `/magazine/` | Nieuw: overzicht van de boekjes, in het menu als "Boekje" |
| – | `/nieuws/` | Nieuw |
| – | `/privacyverklaring/` | Nieuw (concept) |
| – | `/wp-sitemap.xml` | Sitemap (of die van Yoast) |

## Technische opbouw (voor een toekomstige webbeheerder)

```
jcv-dwarsliggers-2027/
├── style.css, functions.php      Themakop en het laden van /inc
├── inc/
│   ├── helpers.php               Standaardwaarden, iconen, NL-datums, knoppen
│   ├── setup.php                 Menu's, afbeeldingsformaten, CSS/JS, standaardmenu
│   ├── content-types.php         Evenement, album, bestuurslid, dwarsbalk, sponsor, vriend, magazine, inzending
│   ├── meta-fields.php           Invoervelden (zonder ACF)
│   ├── customizer.php            Instellingen onder "Dwarsliggers"
│   ├── photos.php                NextGEN-koppeling, webversies (WebP), albumfoto's
│   ├── forms.php                 Formulieren, spamfilter, opslag, AVG-opruiming
│   ├── seo.php                   Meta, Open Graph, JSON-LD (wijkt voor Yoast)
│   ├── redirects.php             301 voor oude albumlinks en /695
│   ├── admin.php                 Dashboard, kolommen, handleiding
│   ├── importer.php              Overnametool
│   └── seed-data.php             Overgenomen inhoud van de oude site
├── *.php                         Sjablonen per pagina (page-bestuur.php enz.)
├── template-parts/               Kaarten voor evenement, album, nieuws
├── assets/css/main.css           Volledig ontwerp (designtokens bovenaan)
├── assets/js/main.js             Menu, filters, aftellen, galerij/lightbox, formulieren
├── assets/fonts/                 Big Shoulders Display + Open Sans (zelf gehost)
├── assets/img/                   Officieel logo, liggend boompje, favicon, openingsfoto
└── docs/beheerhandleiding.html   Handleiding (ook zichtbaar in het beheer)
```

- **Webversies van foto's** staan in `/wp-content/uploads/dw-fotos/{480|960|1600}/`. Ze worden bij het eerste bezoek of via stap 3 gemaakt. Ze mogen altijd worden weggegooid; dan worden ze opnieuw gemaakt.
- **Back-ups:** neem `/wp-content/gallery/` en `/wp-content/uploads/` mee. `dw-fotos` is optioneel, want die map kan opnieuw worden opgebouwd.
- **Beveiliging:**
  - geen wachtwoorden of sleutels in de code
  - formulieren zijn beschermd tegen spam, met een limiet per IP-adres
  - de afbeeldingsroute accepteert alleen bestaande afbeeldingen binnen `/wp-content/gallery/` en `/wp-content/uploads/`
- **Aanbevolen:**
  - houd WordPress en de plugins up-to-date
  - zet twee-stapsverificatie aan voor beheerders (bijvoorbeeld met de gratis plugin *Two Factor*)
  - geef bestuursleden de rol Redacteur, niet Beheerder
