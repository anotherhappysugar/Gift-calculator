# Gift Shop Upgrade Calculator

Kalkulator harga upgrade shop game (Laravel 12). Menghitung harga berdasarkan
difficulty (Casual, Standard, Extreme), tipe room (Party, Party+), dan jumlah
pemain, serta mensimulasikan pembelian dengan saldo gold gift.

Rumus: Party = ⌈Base × √N⌉, Party+ = ⌈Base × √N⌉ / 1.125

## Instalasi

```bash
git clone https://github.com/anotherhappysugar/Gift-calculator
cd gift-calc
composer install
copy .env.example .env
php artisan key:generate
New-Item database/database.sqlite
php artisan migrate:fresh --seed
```

## Menjalankan (butuh dua terminal)

```bash
php artisan serve --port=8000   # web
php artisan serve --port=8001   # API internal
```

Buka http://127.0.0.1:8000

## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Player | player@example.com | password |

## Fitur

- Routing, resource route, middleware custom (role admin)
- Form Request, Blade (layout dan partial), Eloquent, eager loading
- Auth session-based, REST API + Sanctum, API Resource
- HTTP Client (konsumsi API internal), Seeder dan Factory