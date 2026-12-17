# JCV De Dwarsliggers – websitethema

WordPress-maatwerkthema `jcv-dwarsliggers-2027` voor de website van carnavalsvereniging JCV De Dwarsliggers uit Deurningen (https://jcvdedwarsliggers.nl/).

Het thema toont de feestkalender, de hoogheden, het fotoarchief (uit de bestaande NextGEN Gallery), de Gouden Dwarsbalk, de sponsoren en de Vrienden, en linkt naar het ledenportaal van ClubCollect.

## Bekijken in de browser

Open [het thema in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/BramReuver/JCV-De-Dwarsliggers/main/lokaal/playground.json): een tijdelijke WordPress in je browser met het thema van GitHub en testinhoud. Er wordt niets geïnstalleerd en er verandert niets aan de echte website. Zie [lokaal/LEESMIJ.md](lokaal/LEESMIJ.md) om het op je eigen computer te draaien.

## Mappenstructuur

```
thema/            Het WordPress-thema. Alleen deze map gaat naar de website.
  assets/         CSS, JavaScript, lettertypen en afbeeldingen
  inc/            PHP-onderdelen (Customizer, inhoudstypen, foto's, formulieren, overnametool ...)
  template-parts/ Herbruikbare kaarten
docs/             Documentatie (01 leesmij t/m 08 concept en huisstijl)
referentie/       Screenshots per versie en het fotoarchief-manifest
hulpmiddelen/     Scripts waarmee de statische preview is gemaakt
lokaal/           Testomgeving (WordPress Playground) met testinhoud en tien archieffoto's
fotoarchief/      Het volledige fotoarchief (33 albums, 2.802 foto's). Alleen lokaal, staat niet in git
maak-themazip.sh  Maakt de themazip voor WordPress
CLAUDE.md         Afspraken, werking van het thema en harde regels
```

## Themazip maken

```bash
./maak-themazip.sh
```

Dit maakt `jcv-dwarsliggers-thema.zip` in de hoofdmap. Upload die in WordPress via *Weergave > Thema's > Nieuwe toevoegen > Thema uploaden > Huidige vervangen*. Test altijd eerst lokaal en maak een back-up voordat je iets live zet.

## Meer lezen

- [CLAUDE.md](CLAUDE.md): de afspraken met de vereniging, hoe het thema in elkaar zit en de harde regels.
- [docs/](docs/): beheerhandleiding (02), installatie (03), wijzigingen per versie (05), concept en huisstijl (08) en meer.
