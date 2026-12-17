# Wijzigingen in versie 2.0 tot en met 2.7

## Versie 2.7.4 · 17 december 2026: sponsoren volgens "Sponsoring CV 2027"

- Het bestuur stuurde het bestand "Sponsoring CV 2027", met de afspraak: elk bedrijf dat op het eerste tabblad ("Sponsoren boekje 2027") groen is, mag op de site.
- Op dat tabblad zijn 64 bedrijfsnamen groen. Die stonden allemaal al op de site.
- Geelen (Schildersbedrijf Geelen V.O.F.) en SD Verhuur zijn daar roze, niet groen. Ze zijn van de sponsorpagina gehaald.
- De bedrijven met een witte cel (onder andere Wijngaard Kotter, Garage Lubbers en Huis Op Kavel) staan er niet op, en stonden er ook niet op.
- Uit het bestand zijn alleen de bedrijfsnamen gebruikt. Contactgegevens staan niet in het thema of in de documentatie.
- De sponsorpagina toont nu 64 bedrijven, alfabetisch.

Themaversie: 2.7.4.

---


## Versie 2.7.3 · 17 december 2026: sponsorlijst gelijk aan die van het bestuur

- Op verzoek van het bestuur zijn de negen sponsoren van de oude site weggehaald die niet in de "Sponsorlijst voor website" staan: Atlas Promo, Haring o/g Brugger, Huis op Kavel, IVI Bouw, Ostaris Gardens, Schep B.V., Stoker Schilderwerken, T. Morssink Schilderwerken en Toilet Service Twente B.V.
- De sponsorpagina toont nu precies de 66 bedrijven uit die lijst, alfabetisch.

Themaversie: 2.7.3.

---


## Versie 2.7.2 · 17 december 2026: sponsorlijst aangevuld

- Het bestuur deelde de spreadsheet met het tabblad "Sponsorlijst voor website" (66 bedrijven).
- 40 bedrijven stonden al op de site, soms onder een iets andere naam. Bijvoorbeeld: "Bijen" is ABTB Bijen, "Avia de Witte Beer" is Tankstation De Witte Beer en "Erve Groothuijs" is Bed & Breakfast Erve Grootenhuys.
- 26 bedrijven zijn toegevoegd: AJV Logistiek, Boomkamp Kaas, Boomkamp Veehandel, Boomkwekerij Legtenberg, De Monnik Dranken, DJ Sepp, Eureka, Jari Hellegers, JL Machinebouw, LanKo Timmerwerken, Leusink Aardappelen, Lubbers Kweekerij, MG Agri, Nobbenhuis Bestrating, Outdoor ChallengePark, P-tax, Plee-Mobiel, Raymond Oude Hesselink, Salon Marielle, SD Verhuur, Smokerij, Strikker Automobielen, Studio Todos, TDC Auto Parts, VZ Timmerwerken en Zwiep Installatie.
- De namen zijn overgenomen zoals ze in de lijst staan. Alleen de hoofdletters zijn gelijkgetrokken (bijvoorbeeld "Zwiep installatie" werd "Zwiep Installatie").
- Er zijn nu 75 sponsoren, alfabetisch. Er is niemand weggehaald.
- Negen sponsoren van de oude site staan niet in de nieuwe lijst. Die zijn blijven staan tot het bestuur laat weten of ze eraf moeten (zie document 04).

Themaversie: 2.7.2.

---


## Versie 2.7.1 · 17 december 2026: officiële clubkleur

- Het bestuur gaf de officiële kleurcode van de Dwarsliggers door: **#CC0605**. Het rood van de site was #D93A3A, een lichtere, wat zachtere tint.
- De hoofdkleur (`--rood`) is nu #CC0605. Op dezelfde manier zijn de tinten die ervan zijn afgeleid aangepast:
  - donkerrood voor knoppen bij aanwijzen: #A80504 (was #B8262C);
  - donkerrode vlakken: #860405 (was #8F1B21);
  - zachte roodtinten: #FAE6E6 en #FCF3F2 (waren #FBE5E3 en #FDF2F1);
  - de rode kleurverlopen over foto's, de focusrand van formuliervelden en het pijltje in keuzelijsten.
- Bordeaux (footer, Gouden Dwarsbalk), groen en goud blijven zoals ze waren. Er is verder niets aan de vormgeving veranderd.
- Witte tekst op het nieuwe rood is beter leesbaar: het contrast gaat van 4,5 naar 5,8 (de norm voor gewone tekst is 4,5).

Themaversie: 2.7.1.

---


## Versie 2.7.0 · 17 december 2026: kopje Boekje, volledig fotoarchief en een extra sponsorlogo

Aanleiding: het bestuur heeft de site goedgekeurd, met drie wensen voor de livegang op 10 januari 2027.

**Kopje Boekje**
- In het hoofdmenu staat een nieuw kopje **Boekje**, tussen Foto's en Gouden Dwarsbalk. Het gaat naar het overzicht van de boekjes (`/magazine/`), met het nieuwste boekje bovenaan.
- Het onderdeel Magazine stond eerst alleen in het uitklapmenu onder Over ons. Daar is het weggehaald, zodat het niet twee keer in het menu staat.
- Op de oude site stond bovenaan elke pagina een groene balk "Download het Dwarliggers magazine!". Die linkte naar `/695`, en dat gaf een 404. De PDF zelf staat wel op de server: "Dwarsliggers presents Tropisch carnaval" (januari 2026).
- Het boekje van 2026 staat nu met het directe adres van die PDF in het overzicht, met het jaar 2026 erbij.
- De oude link `/695` stuurt nu door (301) naar het overzicht van de boekjes.
- Het boekje van 2027 zet het bestuur er op 10 januari zelf bij, via *Magazines > Nieuw toevoegen*. Zie document 02, paragraaf 7.
- Met acht kopjes past het menu op een breedte van 1141 tot 1320 pixels net niet op één regel. Daar staan de kopjes nu iets dichter bij elkaar, en een kopje breekt nooit meer over twee regels. Op bredere schermen en op mobiel verandert er niets.

**Volledig fotoarchief**
- Het bestuur leverde het hele archief aan: 33 albums en 2.802 foto's.
- Het staat nu in `fotoarchief/`, naast het thema. Alles is gecontroleerd tegen het manifest: er ontbreekt niets.
- De map staat niet in git en niet in de themazip (ongeveer 1,2 GB). Op de echte site leest het thema de foto's rechtstreeks uit NextGEN, zoals altijd.
- De lokale testsite toont nu alle albums compleet. Zie document 06.

**Sponsorlogo's**
- Het logo van Rösler Benelux is erbij gekomen: het witte logo uit de kop van rosler.com, op een zwarte tegel, met de website erbij.
- Rabobank: hun website weigert automatische verzoeken, dus daar staat nog de naam.
- Bij de andere 43 sponsoren kon ik niet met zekerheid vaststellen welke website van het juiste bedrijf is. Daar staat dus nog de naam. Een verkeerd logo is erger dan een naam. Het advies blijft: vraag de sponsoren om hun eigen logo.

Themaversie: 2.7.0.

---


## Versie 2.6.1 · 9 december 2026: album Gala foto's 2026

- Op de oude site staat een nieuw album: **Gala foto's 2026** (20 november 2026, 318 foto's, NextGEN-galerij 35).
- Het album staat nu in de gegevens van de overnametool. Daardoor krijgt het de juiste titel (op de oude site staat de titel met een losse backslash opgeslagen: "Gala foto\\'s 2026"), de datum van de oude site, de categorie Gala en het aantal foto's voor de controletabel.
- De oude link `/fotoalbum/?album=all&gallery=35` stuurt door naar `/fotoalbum/gala-fotos-2026/`. Dat werkte al voor elke galerij.
- Het album komt als nieuwste bovenaan in het fotoarchief en bij "Laatste albums" op de homepage.
- Het fotoarchief-manifest en document 06 zijn aangevuld: nu 33 albums en 2.802 foto's.
- In de beheerhandleiding (document 02, paragraaf 3b) staat nu hoe een nieuw NextGEN-album in het fotoarchief komt: *Gereedschap > Dwarsliggers-overname > Stap 2*.
- De Playground-link toont nu ook een paar foto's uit dit album.

Themaversie: 2.6.1.

---


## Versie 2.6 · 9 december 2026: een algemeen Dwarsliggers-beeld bovenaan

Aanleiding: feedback dat bovenaan de homepage niet één foto van één moment moet staan, maar iets algemeens van de Dwarsliggers.

**Openingsbeeld op de homepage**
- Standaard staat bovenaan nu het *algemene Dwarsliggers-beeld*: het logo in een rood vak, met een collage van zes foto's uit verschillende jaren van het eigen fotoarchief (2013 tot 2024: optochten, recepties, opkomst, gala, gevelversiering).
- De foto's komen uit een vaste selectie van tien foto's in NextGEN. Elke dag staan ze in een andere volgorde, dus er staat steeds een andere foto groot.
- Elke foto heeft een klein onderschrift met de naam van het album (en het jaar, als dat niet in de naam staat) en linkt naar dat album. Titel en jaar komen uit het album zelf.
- Er staat geen slogan of andere tekst bij. De dwarsband, de witte balk en "Wij liggen liever dwars" blijven weg.
- Alleen echte foto's van de vereniging uit het eigen archief. Geen stockfoto's, geen AI-beelden en niets van andere verenigingen. De foto's staan niet in het thema; het thema leest ze van de server, net als "Weet je nog?".
- Ontbreken er foto's in de selectie, dan vult het thema aan met liggende foto's uit andere albums. Zijn er minder dan drie archieffoto's (bijvoorbeeld zonder NextGEN), dan staat de openingsfoto zoals in versie 2.5.
- Op de tablet staan het logo en vier foto's, op mobiel het logo, één grote foto en twee kleine. Met "minder beweging" aan blijven de foto's stil.

**Kiezen in de Customizer**
- Het onderdeel *Homepage: grote openingsfoto* heet nu *Homepage: openingsbeeld*.
- Nieuw: *Wat staat er bovenaan de homepage?* met de keuze *Algemeen Dwarsliggers-beeld* (standaard) of *Eigen foto*. Met *Eigen foto* staat de openingsfoto met het kleine onderschrift er weer zoals in versie 2.5. Zie document 02.

**Ongewijzigd**
- Vanaf de bekendmaking op 9 januari 2027 neemt de foto van de nieuwe hoogheden de plek bovenaan over, bij allebei de keuzes.
- De rode balk met de eerstvolgende activiteit en de knoppen Feestkalender, Foto's en Ledenportaal.
- De rest van de homepage, de andere pagina's, het fotoarchief, de formulieren en het ledenportaal.

**Gekozen uit drie varianten:** A (logo en liggende boom op rood, zonder foto's), B (collage uit het archief) en C (foto's als schuine latten). Het bestuur koos B.

Themaversie: 2.6.0.

---


## Versie 2.5 · 4 december 2026: de foto centraal, gericht op leden

**Hero op de homepage**
- Weg zijn:
  - het witte balkje "JCV De Dwarsliggers · Deurningen · sinds 1998";
  - de grote namen van de hoogheden in de hero.
- De titel, de introductietekst en de schuine balk waren al weg sinds versie 2.1.
- De rode overlay is vervangen door een lichte, donkere verloop onderaan. De foto zelf is nu goed te zien.
- Er staat alleen een klein onderschrift bij de foto: *Optocht Langeveen 2024*.
- Nieuw: *Nieuwe hoogheden groot bovenaan*. Het bestuur kiest een foto, een kop en de namen met titels, en een datum (standaard 9 januari 2027).
  - Vanaf die datum toont de homepage vanzelf de foto van de hoogheden.
  - Daarom kan het de dag ervoor al worden klaargezet.
  - Zonder foto blijft de gewone openingsfoto staan.
- De knoppen naar de feestkalender en het fotoarchief staan nu in een rode balk direct onder de foto. Daar staan ook de eerstvolgende activiteit en een knop naar het ledenportaal.

**Hoogheden**
- King Sepp en Admiraal Stef staan nu in een eigen blok onder de feestkalender, met hun affiche en de datum van de bekendmaking.
- Zodra de nieuwe hoogheden groot bovenaan staan, verdwijnt dit blok vanzelf.

**Feestkalender**
- De 20 activiteiten van de jaarplanning stonden er al in; ze zijn opnieuw nagekeken tegen de afbeelding.
- De bekendmaking van de nieuwe hoogheden is toegevoegd op zaterdag 9 januari 2027.
- Op de jaarplanning staan geen tijden of locaties, dus die zijn ook niet ingevuld. Ze kunnen per activiteit worden toegevoegd.
- Al aanwezig en gecontroleerd:
  - de kalender staat op datum;
  - afgelopen activiteiten gaan vanzelf naar het archief (nu het Opbokbal en Gala JCV);
  - de eerstvolgende activiteiten verschijnen vanzelf op de homepage.
- De pagina zelf is verder ongewijzigd.

**Meer voor leden, minder introductie**
- Het rode blok heet nu *Weet je nog?*. Het toont elke dag twee andere foto's uit oudere albums, met een link naar het album.
- De knop "Over de vereniging" is weg.
- De vier snelkoppelingen zijn nu Feestkalender, Foto's, Gouden Dwarsbalk en Ledenportaal (in plaats van "Vriend worden"), met kortere teksten.
- De knop "Ook sponsor worden?" onder de sponsoren op de homepage is weg; die staat alleen nog op de sponsorpagina.
- Het blok over de Vrienden is kort en rustig: één zin en een link.

Overige pagina's, het fotoarchief, de formulieren en het ledenportaal zijn ongewijzigd. Themaversie: 2.5.0.

---


## Versie 2.4 · 3 december 2026: verfijning na feedback

**Footer**
- De zin "Helemaal onderaan? Wij liggen hier ook. Lekker dwars." is weg, net als het grote woord "Lekker dwars" onderaan.
- De slogan bij het logo is nu "Carnaval sinds 1998".
- De rode vormgeving, de navigatie en het liggende boompje blijven.

**Sponsoren**
- De titel "Samen dwarsliggen?" is nu "Sponsor worden?", met een kortere, gewone tekst eronder.
- Sponsortegels kunnen nu een officieel logo tonen:
  - logo's en namen staan in hetzelfde raster, even groot;
  - witte logo's komen op een zwarte tegel;
  - in het beheer is daar een vinkje voor.
- Vier logo's zijn overgenomen van de eigen website van het bedrijf: AgriTeam Makelaars, Autobedrijf Maathuis, Burink Constructie Adviesbureau en Drost Letselschade. Ook de websites van deze vier staan erbij.
- Bij de overige 45 sponsoren staat nog de naam. Bij Rabobank en Rösler staat het logo op hun eigen site alleen in het wit over een foto. Bij de andere 43 gaat het vaak om kleine, lokale bedrijven waarvan niet met zekerheid vast te stellen was welke website de juiste is. Advies: vraag de sponsoren om hun logo (zie document 04).

**Over ons**
- De teksten zijn herschreven in gewone, informele taal, zonder slogans en woordgrappen.
- Het blok heet nu *Ons carnavalsjaar*. Het vertelt wat er in een seizoen gebeurt, met alleen activiteiten die in de jaarplanning staan.
- De opmaak van de drie blokken was in versie 2 weggevallen. Die is hersteld.

**Tijdlijn gecontroleerd**
- Alle albumtitels en datums zijn opnieuw vergeleken met de huidige website. Ze komen overeen, ook *Optocht Langeveen 2024* (3 februari 2024 op de oude site, en de foto's laten de Dwarsliggers zien).
- Wat niet klopte:
  - De zin "Met onze wagen trekken we door de optochten, van Deurningen tot Albergen en Langeveen" was een eigen samenvatting en geen bevestigde informatie. Die zin is weg.
  - Drie albums hebben op de oude site geen datum: *Gala sfeerfoto's 2022*, *Gala achterwand 2022* en *Deurningen 2014*. De overnametool had daar "1 januari" van gemaakt, en die datum stond ook op de albumpagina's. Nu tonen we bij deze albums alleen het jaartal.
- De tijdlijn toont per jaar de Dwarsbalk-winnaar en de albums, met de datum van de oude site erbij. Er staan geen verbanden meer in die niet vaststaan. Bij 1998 staat alleen "Oprichting van JCV De Dwarsliggers in Deurningen".

**Minder woordgrappen**
- Weg of gewoner gemaakt:
  - "Geen vraag is ons te dwars" (contactformulier);
  - "Dwarsliggen mag, meedenken ook" en "Serieus bezig met niet al te serieus zijn" (bestuur);
  - "De rest ligt nog even dwars" (album);
  - "Dwars sinds 1998" (homepage);
  - "Niet meer actief, wel nog dwars?" (homepage).
- De Gouden Dwarsbalk houdt zijn knipoog, omdat die bij de prijs hoort. Ook de 404-pagina houdt zijn knipoog.

**Ongewijzigd:** de feestkalender, het fotoarchief en alle andere functies. Themaversie: 2.4.0.

---


## Versie 2.3 · 3 december 2026: Gouden Dwarsbalk en doelgroep

**Gouden Dwarsbalk: geen eerbetoon, maar een knipoog**
- De Dwarsbalk wordt niet meer gepresenteerd als "de Oscar van Deurningen" of als beloning "in positieve zin". Hij gaat naar wie de Dwarsliggers het afgelopen jaar het meest heeft dwarsgelegen: lastig, irritant of bijzonder eigenwijs.
- De nieuwe introtekst gebruikt de echte verhalen van eerdere winnaars als voorbeeld: het parkeerincident (1999), de foto van de prins met de tekst van de oud-prins in de krant (2007) en het hele carnaval dwars op bed na een operatie (2005). Dat hij soms een bedankje was, staat er ook eerlijk in.
- Woordkeuze:
  - "Draag iemand voor" is nu "Iemand aangeven";
  - het formulier heet "Aangifte Gouden Dwarsbalk", met de vragen *Wie geef je aan?* en *Wat heeft hij of zij uitgespookt?*;
  - het label bij de winnaar is "Lag in 2026 het meest dwars";
  - de kop boven de lijst is "Wie er dwars lag sinds 1998".
- Vormgeving:
  - de glimmende glans over de gouden balk (die naar een trofee neigde) is weg;
  - er staat een schuine stempel "Officieel dwars" bij de winnaar, op de Dwarsbalk-pagina en op de homepage.
- De redenen per winnaar zijn ongewijzigd: dat zijn de teksten van de huidige website.
- Ook aangepast: de homepage-sectie, de snelkoppeling, het blok op Over ons en de zoekmachinetekst.
- Op de echte site vervangt de overnametool de oude introtekst automatisch. Een tekst die het bestuur zelf al heeft aangepast, laat de tool staan.

**Doelgroep niet meer letterlijk benoemd**
- Het rode blok op de homepage heet niet meer "Voor leden en oud-leden", maar "Dwars sinds 1998". De tekst eronder somt op wat er te vinden is: de feestkalender, de foto's, de Gouden Dwarsbalk en het ledenportaal.
- De snelkoppeling "Oud-lid?" heet nu "Vriend worden": *Niet meer actief, wel nog dwars?*
- De pagina Over ons gebruikte dezelfde tekst als introductie ("alles voor leden en oud-leden op één plek"). Die pagina heeft nu weer een eigen introductie over de vereniging.
- De opbouw blijft gericht op leden en oud-leden: de feestkalender, de foto's en het ledenportaal staan voorop.

Overige vormgeving en functies zijn ongewijzigd. Themaversie: 2.3.0.

---


## Versie 2.2 · 3 december 2026: het volledige fotoarchief

- **Alle 2.484 foto's uit alle 32 albums staan in de preview.** Dat zijn de echte bestanden van de huidige website, lokaal opgeslagen, dus de preview hangt niet meer af van de oude site. Er zijn geen tijdelijke tegels of losse voorbeeldfoto's meer. Per album is gecontroleerd of het aantal klopt met de oude site (document 06).
- **Zo is het opgehaald:** het bestuur heeft het domein jcvdedwarsliggers.nl toegestaan in de werkomgeving. Daarna zijn de openbare albumpagina's en foto's rustig opgehaald, met maximaal 2 foto's per seconde. De firewall heeft geen enkele keer geblokkeerd, en aan de website zelf is niets veranderd.
- **Snel, ook bij honderden foto's:**
  - De preview laadt de foto's in gebundelde fotovellen (overzichtsfoto's per 96, grote foto's per 9, maximaal 1200 px), pas als je erheen scrolt of een foto opent. Zo past de preview binnen de grens van 512 bestanden en 256 MB.
  - Op de echte site laadt het thema 40 foto's tegelijk, met lazy loading en kleine WebP-versies. Dat zat er al in en is onveranderd.
- **Thema:** een kleine aansluiting in `main.js` laat de preview foto's uit de pakketten halen. Op de echte site doet die aansluiting niets. De vormgeving en alle andere functies zijn onveranderd. Themaversie: 2.2.0.
- **Back-up:** de gedownloade originelen en de lijst per album (`fotoarchief-manifest.json`) zijn ook een volledige kopie van het fotoarchief. De lijst zit in het pakket; de foto's zelf staan niet in de zip, omdat het enkele gigabytes zijn.

---


## Versie 2.1 · 2 december 2026: na de eerste feedback

Aanleiding: de site is vooral voor **leden en oud-leden**, de grote titel voelde te veel als "AI" en de schuine band als "cringe".

- **Openingsfoto zonder titel.** "Wij liggen liever dwars." en de ondertitel zijn weg. Op de foto staan nu alleen de naam van de vereniging, de knoppen *Feestkalender* en *Foto's*, en de eerstvolgende activiteit.
- **De hoogheden op de openingsfoto.** Nu staan daar de hoogheden van 2026, **King Sepp en Admiraal Stef**: hun namen groot en hun poster staand ernaast. Na het aftreden en de bekendmaking van de nieuwe hoogheden vul je in de Customizer (*Homepage: hoogheden*) de nieuwe kop, namen en poster in. De overnametool zet King Sepp en Admiraal Stef op de echte site meteen klaar (alleen als daar nog niets is ingevuld).
- **De schuine band met lopende tekst is weg**, onder de openingsfoto en in de footer. Hij staat standaard uit; wie hem terug wil, vult in de Customizer teksten in.
- **Het liggende boompje met tekstballon** op de openingsfoto is weg. In de footer, bij lege albums en op de 404-pagina ligt het boompje nog wel (uit te zetten met één vinkje).
- **Homepage gericht op leden.** Het rode blok heet nu *Voor leden en oud-leden*, met de knop naar het ledenportaal en vier snelkoppelingen: Feestkalender, Foto's, Gouden Dwarsbalk en "Oud-lid?" (Vrienden). De drie wervende kaarten ("Onze eigen wagen" enzovoort) zijn weg.
- **Neutralere koppen:** "Jaarplanning 2026–2027", "Laatste albums" en "Onze sponsoren", in plaats van de woordgrapjes.
- **Jaarplanning 2026–2027 ingevoerd:** 20 activiteiten van het Opbokbal (13 november) tot de afsluitingsavond met ledenvergadering (12 februari), elk met een soort (Opkomst, Gala, Optocht, Feestavond of Verenigingsactiviteit). Ze staan in het thema, zodat de overnametool ze op de echte site in één keer toevoegt. Voorbije activiteiten (Opbokbal, Gala JCV) staan bij "Afgelopen evenementen". De eerstvolgende activiteit wordt nu altijd op datum gekozen; alleen als je een activiteit *Extra groot tonen* geeft, staat die groot.
- Thema-versie: 2.1.0. De bestandsnamen van de zips blijven `…-v2`.

---


Versie 2.0 · 2 december 2026

Versie 2.0 is een verbetering van versie 1.0. Het is geen nieuwe start. De techniek, het beheer, de overnametool en alle inhoud uit versie 1.0 zijn behouden. Wat verandert, is vooral **hoe de site eruitziet en aanvoelt**: roder, eigenwijzer en herkenbaarder als De Dwarsliggers.

## In het kort

| | Versie 1.0 | Versie 2.0 |
|---|---|---|
| Hoofdkleur | Nachtgroen met rode en groene accenten | **Clubrood #D93A3A dominant** (ongeveer 45% rood, 35% wit en licht, 15% donker, 5% groen) |
| Kop (menu) | Donker | **Rood**, met het officiële logo en een witte knop Ledenportaal |
| Openingsbeeld | Foto met donkere gloed | Foto met **rode gloed**, de titel "Wij liggen liever **dwars.**" met *dwars.* op een witte, scheve balk |
| Beeldtaal | Spoorbaan (rails met liggers) als lijn door de site | **De dwarsband**: een witte, schuine band met lopende tekst. Het spoor is als achtergrondlijn verdwenen en komt alleen nog terug in de cijfers ("spoorbaan"). |
| Mascotte | Geen | **Het liggende boompje** uit het logo, dat op een paar vaste plekken dwars ligt (nieuw, voorstel) |
| Footer | Donkergroen | **Bordeauxrood**, met de dwarsband en een grapje helemaal onderaan |
| Lege staten | Neutraal | Rood en met humor, maar wel eerlijk ("De feestkalender wordt gevuld", "Deze foto's liggen nog even dwars") |
| Fotoalbums | Toonde alleen wat op de server stond | Toont ook **hoeveel foto's er op de oude site stonden**, en markeert onvolledige albums duidelijk |
| Echte foto's in de preview | 5 | **22** (één per album; zie document 06) |

## Ontwerp en huisstijl

- **Kleuren.** Rood is nu de basis van de site: de kop, de openingsfoto, de verenigingssectie, de paginakoppen, het aftellen en de Vrienden-oproep. Wit en lichtgrijs zorgen voor rust tussen de rode delen. Groen komt alleen nog uit het logo en het boompje. Goud blijft alleen voor de Gouden Dwarsbalk, nu op een bordeauxrode achtergrond. Kleurreferentie: De Pearse Köp (zie document 08). Er is niets van die site overgenomen.
- **Rustig waar het functioneel is, gek waar het mag.** Menu, formulieren, het fotoarchief, de lightbox en de beheerpagina's zijn juist rustiger en strakker geworden. Het speelse zit in een paar vaste plekken: de openingsfoto, de dwarsband, de cijfers, het boompje, de lege staten, de 404-pagina en de footer.
- **Knoppen** zijn nu recht en worden bij aanwijzen schuin geduwd, met een harde schaduw. Datumblokken en cijfertegels liggen een paar graden scheef.
- **Paginakoppen** zijn rood met een schuine onderkant en een donkerrode "dwarsligger" rechtsboven. De pagina Gouden Dwarsbalk krijgt een eigen bordeaux-gouden kop.
- **Lettertypen** zijn ongewijzigd: Big Shoulders Display voor koppen en Open Sans voor tekst. Beide staan in het thema zelf.

## Homepage

De volgorde is opnieuw opgebouwd, met afwisselend rustige en uitbundige delen:

1. Openingsfoto met rode gloed, titel, ondertitel, twee knoppen, het eerstvolgende evenement (als er een is) en het liggende boompje.
2. De **dwarsband** met lopende tekst.
3. **Feestkalender**: rustig en wit. Zonder evenementen verschijnt een rood blok "Zelfs dwarsliggers plannen vooruit."
4. **Wie zijn wij?**: grote rode sectie met twee echte foto's als polaroids, drie kaarten ("Onze eigen wagen", "Het hele seizoen feest", "Onze eigen onderscheiding") en de cijfers als witte, scheve tegels.
5. **Aftellen naar carnaval** op donkerrood.
6. **Zo ziet dwarsliggen eruit**: fotomozaïek met echte albumcovers.
7. **Gouden Dwarsbalk** met de laatste winnaar op een gouden balk.
8. **Instagram**: compact als er geen foto's zijn gekozen.
9. **Sponsoren** onder de nieuwe kop "Zij liggen nooit dwars", met twee bewegende rijen.
10. **Word vriend** op rood, met het aantal vrienden.

## Nieuw: humor en verrassingen

Alle nieuwe teksten zijn **voorstellen** en staan in document 08, gemarkeerd als nieuw. Het zijn geen bestaande, officiële slogans van de vereniging.

- **404-pagina:** "Deze pagina ligt dwars." De 0 van 404 is het liggende boompje.
- **Leeg album:** "Deze foto's liggen nog even dwars", met het aantal foto's van de oude site.
- **Lege feestkalender:** "Zelfs dwarsliggers plannen vooruit."
- **Helemaal onderaan:** "Helemaal onderaan? Wij liggen hier ook. Lekker dwars." Het boompje rolt om zodra je er bent.
- **Openingsfoto:** het boompje ligt rechtsonder. Wijs je het aan, dan gaat het rechtop staan en zegt het "Ik lig hier prima, dank je."
- Zet je op je apparaat "minder beweging" aan, dan staan alle animaties stil.

## Fotoarchief

- Albumpagina's tonen bij een onvolledig album "x foto's van de y". Daaronder staat een rood blok dat uitlegt hoeveel foto's nog worden overgezet. Een onvolledig album ziet er dus nooit uit alsof het compleet is.
- Albums zonder cover tonen een rode tegel met het jaartal en de tekst "Albumcover volgt".
- De overnametool slaat per album het aantal foto's op de oude site op (telling van december 2026). De controletabel toont dit naast het aantal op de server.
- Webversies (WebP) worden na het aanmaken meteen rechtstreeks gebruikt. Daarvoor zat er tot 12 uur een omweg tussen.
- 22 van de 32 albums hebben in de preview een echte cover. Zie document 06 voor de stand per album en voor wat er nodig is voor de rest.

## Beheer (Customizer)

Nieuw onder **Weergave > Customizer > Dwarsliggers**:

- *Openingsfoto:* een derde titelregel (standaard "dwars.", op de witte balk).
- *Huisstijl: dwarsband en liggende boom:* de teksten op de dwarsband (gescheiden door `|`) en een vinkje om het boompje overal aan of uit te zetten.
- *Onderdelen:* de kop boven "Wie zijn wij?".

De beheerhandleiding (document 02, en in het beheer onder *Dashboard > Handleiding website*) is hierop bijgewerkt.

## Overige verbeteringen

- Een **favicon** met het boompje, voor in het tabblad en als app-icoon op de telefoon. Kiest het bestuur zelf een Site-pictogram, dan gebruikt WordPress dat.
- De Ledenportaal-knop in de footer is goed leesbaar (rode tekst op wit).
- Sponsortegels staan op mobiel in twee kolommen in plaats van één lange rij.
- In de preview verwijst de magazine-link naar de huidige website, in plaats van naar een pagina die niet bestaat.
- Eerlijke tellingen: het fotoaantal op de homepage komt uit de database en is gelijk aan de telling van de oude site (2.484). Het is dus geen schatting.

## Wat er níet is veranderd

Alles uit versie 1.0 werkt nog:

- de koppeling met NextGEN en de 301-doorverwijzingen van oude albumlinks;
- de overnametool;
- de 49 sponsoren, de 25 Dwarsbalk-winnaars, het bestuur en de 24 vrienden;
- de keuze om het oude Contact Form 7-formulier te blijven gebruiken;
- de ClubCollect-link, de SEO en de Yoast-samenwerking;
- de formulieren met spamfilter en AVG-opruiming;
- de beheerhandleiding.

Aan domein, DNS, e-mail, hosting, de ledenadministratie en de huidige live-site is niets veranderd.

## Welke versie installeren?

**Installeer versie 2.0**: `jcv-dwarsliggers-thema-v2.zip`.
Versie 1.0 (`jcv-dwarsliggers-website-v1-oplevering.zip`) zit er alleen bij als back-up en om te vergelijken. Beide versies hebben dezelfde themamap (`jcv-dwarsliggers-2027`). Ze kunnen dus niet naast elkaar actief zijn: de nieuwe vervangt de oude bij het uploaden.
