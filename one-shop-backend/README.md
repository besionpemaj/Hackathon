# ONE Shop - Admin Dashboard & API

Backend Laravel per aplikacionin ONE Shop (ekstension i MyOne Albania).

## Fillimi

```bash
# Instalo varesirat
composer install

# Kopjo .env
cp .env.example .env
php artisan key:generate

# Krijo databaze dhe mbush me te dhena demo
php artisan migrate:fresh --seed

# Krijo lidhjen e storage
php artisan storage:link

# Fillo serverin
php artisan serve --port=8000
```

## Admin Dashboard

Hap `http://localhost:8000/admin` ne browser.

- **Produktet** - CRUD per produkte, ngarkim imazhi 2D/3D
- **Zbritjet** - Konfiguro formulen e zbritjeve per secilin segment
- **Ofertat** - Krijo oferta me kohe te limituar
- **Perdoruesit** - Menaxho perdoruesit demo

## API Endpoints

- `GET /api/products?user_id={id}` - Lista e produkteve me cmime te personalizuara
- `GET /api/products/{id}?user_id={id}` - Detajet e produktit me rekomandime
- `GET /api/categories` - Kategorite
- `GET /api/offers?user_id={id}` - Ofertat aktive
- `GET /api/featured?user_id={id}` - Produktet e vecanta
- `GET /api/users` - Lista e perdoruesve demo
- `GET /api/users/{id}` - Profili i perdoruesit

## Formula e Zbritjes

```
cmimi_final = cmimi_baze - (cmimi_baze * zbritje_plani%) - (cmimi_baze * bonus_besnikerie%) - (cmimi_baze * oferte%)
```

Kufiri max: 50% zbritje totale.
