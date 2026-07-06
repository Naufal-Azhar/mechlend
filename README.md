# MechaLend — Sistem Peminjaman Alat Lab Mekatronika

Aplikasi web Laravel untuk manajemen inventaris dan peminjaman alat laboratorium.

## Tech Stack

- **Backend:** Laravel 10.x, PHP 8.1+
- **Database:** MySQL / MariaDB
- **Frontend:** Blade, Tailwind CSS, Alpine.js, ApexCharts
- **Auth:** Fortify + Sanctum (login/register, role admin & student)
- **QR:** endroid/qr-code
- **PDF:** barryvdh/laravel-dompdf

## Instalasi Lokal

```bash
# 1. Clone
git clone https://github.com/[username]/mechalend.git
cd mechalend

# 2. Install dependencies
composer install
npm install && npm run build

# 3. Salin .env
cp .env.example .env

# 4. Generate aplikasi key
php artisan key:generate

# 5. Buat database MySQL bernama `mechalend`, update .env:
#    DB_DATABASE=mechalend
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Migrasi + seed data awal
php artisan storage:link
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

## Akun Default

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@mechalend.test | password |
| Mahasiswa | Register sendiri | — |

## Fitur Utama

- ✅ Autentikasi 2 level role (admin & mahasiswa)
- ✅ CRUD Kategori (admin)
- ✅ CRUD Alat dengan foto & nomor seri (admin)
- ✅ Katalog alat real-time + filter & search
- ✅ Keranjang pinjaman per mahasiswa
- ✅ Pengajuan peminjaman (borrow_date, return_date, notes)
- ✅ Workflow approval: pending → approved / rejected → returned
- ✅ DB Transaction: potong stok saat approve, kembalikan saat returned
- ✅ Form Request Validation (stok tidak boleh kurang)
- ✅ Eloquent Eager Loading (N+1 prevention)
- ✅ QR Code setiap alat (scan ke halaman detail)
- ✅ Cetak PDF bukti peminjaman
- ✅ Dashboard admin dengan statistik + ApexCharts
- ✅ Responsive UI (Tailwind CSS)

## Route List

```bash
php artisan route:list --except-vendor
```

Lihat `docs/route-list.txt` untuk daftar lengkap route.

## Struktur Database (5 tabel)

| Tabel | Relasi |
|-------|--------|
| users | 1:N borrowings, 1:N carts |
| categories | 1:N equipments |
| equipments | N:M borrowings via borrowing_details |
| borrowings | 1:N borrowing_details |
| borrowing_details | pivot (quantity) |
| carts | per user (keranjang) |

## Deployment (Railway)

1. Push ke GitHub public
2. Buat project Railway dari repo
3. Tambah MySQL plugin + Volume mount
4. Set env vars (APP_KEY, DB_*, dll)
5. Add release command: `php artisan migrate --force && php artisan storage:link`

## Live Demo

[URL Railway]
