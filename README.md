# Paywarr til Paymenter

Privat tema målrettet Paymenter 1.5.9. Paywarr har sin egen forside, farvepalet, kategorioversigt og asset-mappe. Temaet bruger Paymenters standardnavigation, produktvisninger, login, kundesider og checkout. Det følger Paymenters lys/mørk-indstilling.

## Installation

Klon repoet med en GitHub-konto eller deploy key, der har læseadgang. Kopiér `themes/paywarr` til `themes/` i din Paymenter-installation. Kør derefter fra installationens rodmappe med de samme brugerrettigheder, som du normalt bygger og vedligeholder Paymenter med.

```sh
npm ci
npm run build -- paywarr
php artisan view:clear
```

Bygget kræver Paymenters Composer-afhængigheder, fordi standardtemaets JavaScript importerer Livewire fra `vendor/`. Brug Node-versionen, der understøttes af installationens Vite-version.

Vælg **paywarr** under **Admin → Settings → Theme**. Hvis du vil skifte tilbage, vælger du **wafflehub** i samme menu. Paywarrs build ender i `public/paywarr/`.

Forsiden bruger kategorierne fra Paymenter. Titel og standardbeskrivelse findes på dansk og engelsk i `themes/paywarr/lang/`. **Home Page Text** under temaindstillingerne kan bruges til at tilføje din egen introduktion.

Kundesiderne deler WaffleHubs navigation, footer, farver og knapper. Login og registrering har et særskilt layout med vaffelmaskotten, og butikken, kurven og kundepanelet bruger samme visuelle udtryk. Temaet bygger videre på Paymenters standardvisninger for konto, fakturaer og support.
