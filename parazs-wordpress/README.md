# Parázs Kávépörkölő: WordPress-webáruház

Bemutató projekt, saját kezdeményezés. Nem élő bolt, a vállalkozás és minden adat kitalált.

Kipróbálható a böngészőben, az adminfelülettel együtt (WordPress Playground, az első betöltés 30–40 másodperc):
https://parazs-demo.vercel.app

## A probléma

Egy kis kávépörkölőnek két vevőköre van: a lakossági vásárló, aki frissen pörkölt kávét akar rendelni
a megfelelő őrléssel, és a kávézó, amely heti szállítást és betanítást keres. A legtöbb ilyen oldal vagy
csak bemutatkozik, vagy egy sablonbolt, amelyben a tulajdonos nem tudja maga frissíteni a partnereit.

## Mit csinál

- **Elementor-oldalak globális beállításokkal:** a színek és betűk az Elementor kit globális értékei,
  az oldalak valódi widgetekből állnak, így bárki szerkesztheti őket.
- **WooCommerce-bolt:** 8 kávé kiszerelés (250 g / 1 kg) és őrlés (szemes, eszpresszó, filter, kotyogós)
  szerinti változatokkal, plusz kóstolócsomag. Forint, 27% áfa az árban, Foxpost / GLS / ingyenes
  szállítás 15 000 Ft felett / személyes átvétel, átutalás és utánvét.
- **Referenciák ACF-fel:** egyedi tartalomtípus (`referencia`) mezőkkel (település, idézet, mióta partner,
  kiemelt), a tulajdonos a wp-adminban szerkeszti, az oldalak egy shortcode-dal listázzák.
- **Gyermektéma** (Hello Elementor): saját fejléc, lábléc, 404, sütitájékoztató, a WooCommerce-oldalak
  stílusa csak ott töltődik be, ahol kell.
- **Jogi oldalak mintaszöveggel:** ÁSZF, adatkezelési tájékoztató, elállás.
- **Sebesség:** saját tárhelyről szolgált, magyar karakterekre szűkített betűkészletek (250 KB helyett
  101 KB), előtöltött címsorbetű, gzip. Lighthouse mobil: 91 / 95 / 92 (főoldal / bolt / termék),
  akadálymentesség 100.

## Döntések

- **Kódból épített oldalak.** A `setup/` szkriptek WP-CLI-vel építik fel az oldalakat, a boltot és a jogi
  oldalakat, újrafuttathatók. Így a teljes oldal reprodukálható, nem csak egy adatbázis-mentés.
- **Nincs követő süti.** A WooCommerce rendelés-eredet követését (sourcebuster) kikapcsoltam, ezért az
  első látogató 0 sütit kap, és elég egy tájékoztató, nem kell hozzájárulás-kérő banner.
- **Űrlap: WPForms Lite.** A Contact Form 7 aktuális verziója PHP 8.3-at kér; a WPForms 7.2-től fut.
- **Bemutató Playgroundban.** Nincs külön tárhely: a `playground/` blueprint telepíti a rögzített
  verziójú bővítményeket, betölti a tartalmat, és átírja az URL-eket a látogató böngészőjében futó
  WordPressre.

## Felépítés

```
parazs-child/        gyermektéma (style.css, woo.css, functions.php, inc/referenciak.php, fonts/)
setup/               WP-CLI szkriptek: build-pages.php, setup-shop.php, setup-legal.php, subset.py
playground/          export.php (adatbázis → SQL), import-sql.php, fix-urls.php, build-blueprint.php
```

## Futtatás helyben

WordPress (hu_HU) + Hello Elementor, Elementor, WooCommerce, ACF, WPForms Lite, Yoast SEO, majd:

```
wp theme activate parazs-child
wp --user=admin --skip-plugins=woocommerce eval-file setup/build-pages.php
wp --user=admin --skip-plugins=elementor eval-file setup/setup-shop.php
wp --user=admin --skip-plugins=elementor eval-file setup/setup-legal.php
```

A `setup-shop.php` a termékképekhez a Fraunces, Instrument Sans és JetBrains Mono TTF-eket a
`setup/fonts/` mappában keresi (Google Fonts, OFL licenc). A fotók a Wikimedia Commonsról valók
(CC BY-SA), a szerzők a láblécben vannak feltüntetve.
