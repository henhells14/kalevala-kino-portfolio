# Kalevala Kino

Kuvitteellisen elokuvateatterin verkkosivusto. Opiskelijoiden ryhmätyö Taitotalon web-kehityksen opinnoista, 2024–2025.

Tämä on portfoliota varten siivottu versio: ryhmäläisten kuvat ja nimet, API-avain sekä osa mediasta on poistettu tai korvattu paikkamerkeillä. Tehty paikalliseen käyttöön, **ei tuotantoon**.

## Ruutukuvat

![Aloitussivu: Kalevala Kinon logo ja videotausta](screenshots/landingpage.png)

| Kirjautuminen | Salikartta |
|---|---|
| ![Kirjautumissivu](screenshots/kirjaudu.png) | ![Näytökset ja istumapaikkojen valinta](screenshots/paikkavaraus.png) |

![Profiilisivu: profiilikuvan lataus ja tietojen muokkaus](screenshots/profiili.png)

![Tietoa meistä -sivu](screenshots/tietomeista.png)

## Ominaisuudet

- Rekisteröityminen ja kirjautuminen (PHP, MySQL, `password_hash` / `password_verify`)
- Sessiot ja kirjautumisen vaativat sivut
- Profiilin muokkaus, profiilikuvan lataus ja tilin poisto
- Elokuvahaku OMDb-rajapinnasta
- Salikartta istumapaikkojen valintaan (HTML canvas)

## Teknologiat

PHP, MySQL, HTML, CSS, JavaScript, MAMP

## Minun osuuteni

- **Graafinen ilme.** Loin sivuston visuaalisen ilmeen, joka syntyi Kalevalan tarinoista, mytologiasta ja Akseli Gallen-Kallelan taiteesta. Pääväri on johdettu Gallen-Kallelan maalauksen *Sammon ryöstö* meren turkoosista, ja sen rinnalla on neljä lisäväriä.
- **Logo.** Suunnittelin logon Geminin avulla ja muokkasin sitä eteenpäin. Se yhdistää suomalaisen mytologian ja elokuvamaailman: Väinämöinen soittaa kannelta, jonka kielet ovat samalla elokuvanauhoja, ja taustalla on revontulia ja Kalevalan inspiroimia geometrisia kuvioita.
- **Tietoa meistä -sivu.** Tämä oli oma sivuni ryhmätyössä.
- **Rekisteröityminen ja kirjautuminen.** Toteutin nämä parityönä toisen ryhmäläisen kanssa.

### Jatkokehitys portfoliota varten

Ryhmätyön jälkeen otin projektin uudelleen työn alle tekoälyavustajan (Claude Code) kanssa. Korjasimme rekisteröitymisen ja kirjautumisen virheiden käsittelyn ja siivosimme vanhoja sivuja. Kirjoitin ohjattuna profiilikuvan sisällön tarkistuksen (`finfo`) ja latauksen virheilmoitukset (flash message).

## Käynnistys (MAMP)

PHP-sivut eivät toimi tuplaklikkaamalla, vaan ne tarvitsevat palvelimen.

1. Kopioi kansio `kalevala-kino-portfolio` MAMPin kansioon `/Applications/MAMP/htdocs/`.
2. Avaa MAMP ja paina **Start**.
3. Avaa phpMyAdmin (`http://localhost:8888/phpMyAdmin/`) ja tuo `schema.sql` Import-välilehdeltä. Jos koneella on jo `kalevalakino_portfolio`-tietokanta, tarkista ensin, että sen `users`-taulussa on samat sarakkeet.
4. Rekisteröidy: `http://localhost:8888/kalevala-kino-portfolio/pages/06-rekisteroityminen/rekisteroityminen.php`
5. Kirjaudu: `http://localhost:8888/kalevala-kino-portfolio/pages/07-kirjautuminen/kirjautuminen.php`

Osoitteissa on MAMPin oletusportti 8888. Tietokannan tunnukset ovat MAMPin oletukset (`root` / `root`).

Elokuvahaku tarvitsee oman avaimen osoitteesta https://www.omdbapi.com/. Se laitetaan tiedostoon `resources/javascript/javascript-shared.js`. **Avainta ei saa commitoida.**

## Musiikki

Jeremiah Clarke: Trumpet Tune. Esittäjät Michel Rondeau (trumpetti) ja Aline Letendre (urut).
[IMSLP](https://imslp.org/wiki/Trumpet_Tune_(Clarke,_Jeremiah)),
lisenssi [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/).

## Rakenne

| Polku | Sisältö |
|---|---|
| `index.html` | Laskeutumissivu |
| `pages/01–05` | Etusivu, varaus, elokuvawiki, elokuvakerho, tietoa meistä |
| `pages/06-rekisteroityminen/rekisteroityminen.php` | Rekisteröitymislomake ja sen käsittely |
| `pages/07-kirjautuminen/` | Kirjautuminen (`kirjautuminen.php`), profiili, päivitys, kuvan lataus, tilin poisto, uloskirjautuminen |
| `includes/` | Yhteinen header ja footer |
| `resources/` | Yhteiset tyylit, JavaScript, kuvat ja videot |
| `uploads/` | Ladatut profiilikuvat, ei versionhallintaan |
| `schema.sql` | Nykyisen koodin käyttämä tietokantataulu |

## Tunnetut puutteet

- Paikkavarausta ei tallenneta tietokantaan.
- Lomakkeissa ei ole CSRF-suojausta.
- Session tunnistetta ei uusita kirjautumisen yhteydessä (`session_regenerate_id`).
- Rekisteröintilomake paljastaa, onko sähköposti rekisteröity ("Sähköposti on jo käytössä"), eli käyttäjiä voi kartoittaa (user enumeration). Kirjautumisessa tämä on estetty. Kunnollinen korjaus vaatisi sähköpostivahvistuksen.

