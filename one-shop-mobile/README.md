# ONE Shop - Web (React + Vite + Capacitor)

Frontend i ri qe zevendeson `one-shop-mobile` (RN). Punon si:

- App ne shfletues (`npm run dev`)
- App per Android nepermjet Capacitor (`npx cap run android`)

## Setup

```powershell
cd one-shop-web
npm install
copy .env.example .env
# Edito .env me IP-ne e PC-se tende per testim ne telefon
npm run dev
```

`.env` shembull:

```
VITE_API_URL=http://10.217.112.145:8000/api
```

- Per testim ne shfletues: `http://localhost:8000/api`
- Per testim ne telefon ne te njejten Wi-Fi: vendos IP-ne LAN te kompjuterit

## Backend (Laravel)

```powershell
cd ../one-shop-backend
php artisan serve --host=0.0.0.0 --port=8000
```

`--host=0.0.0.0` lejon telefonin ne LAN te lidhet me serverin.

## Build dhe Capacitor

```powershell
npm run build
npx cap sync android
npx cap open android   # hap Android Studio
# ose:
npx cap run android
```

## Struktura

- `src/pages/` - HomePage (Kreu), CatalogPage (Katalog), ProductDetailPage (Detajet), CartPage (Shporta), AccountPage (Llogaria), ComparePage (Krahaso)
- `src/components/Shell.tsx` - Top bar dhe bottom nav
- `src/stores/` - userStore (perdoruesi i zgjedhur), cartStore (shporta e ruajtur), compareStore
- `src/lib/api.ts` - klienti axios; vendos `user_id` automatikisht ne cdo kerkese
- `tailwind.config.js` - tokens (primary `#6B21D9`, fonts Plus Jakarta Sans + Inter)
