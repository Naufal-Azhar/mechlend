# Laporan Teknis MechaLend

> **Estimasi: 15+ halaman** — gunakan struktur berikut untuk menyusun laporan PDF.

---

## Halaman Sampul
- Judul: "Sistem Manajemen Peminjaman Alat Lab Mekatronika (MechaLend)"
- Nama, NIM, Dosen, Kampus

---

## 1. Latar Belakang (1-2 hal)
- Masalah: pencatatan manual, stok tidak akurat, pelacakan aset buruk
- Solusi: aplikasi web real-time berbasis Laravel

## 2. Rumusan Masalah (1 hal)
- Bagaimana mendigitalisasi peminjaman alat?
- Bagaimana memastikan stok real-time?
- Bagaimana autentikasi 2 role (admin vs mahasiswa)?

## 3. Deskripsi Fitur (2-3 hal)
- Modul Autentikasi (login/register, middleware role)
- Modul Kategori (CRUD admin)
- Modul Alat (CRUD, foto, serial, stok otomatis)
- Modul Peminjaman (keranjang, ajukan, approve, return, DB transaction)
- Modul Dashboard (statistik, chart)

## 4. ERD & Struktur Tabel (2 hal)
- Diagram ERD (Mermaid) dari `ERD.md`
- Kamus data 5 tabel + 1 tabel carts

## 5. Use Case Diagram & User Flow (2 hal)
- Use Case Diagram dari `docs/usecase.mmd`
- User Flow (sequence) dari `docs/userflow.mmd`

## 6. Screenshot Aplikasi (3-4 hal)
- Halaman Login / Register
- Dashboard Admin (statistik + chart)
- Katalog Alat (grid + filter)
- Detail Alat + QR Code
- Keranjang + Form Ajukan
- Daftar Peminjaman
- Detail Peminjaman (approve/reject/return)
- Cetak PDF bukti

## 7. Daftar Route (1-2 hal)
- Output `php artisan route:list --except-vendor`
- Penjelasan singkat per kelompok route

## 8. Kesimpulan (1 hal)
- Ringkasan, kendala, saran pengembangan

## 9. Lampiran
- Instruksi instalasi (dari README)
- URL GitHub + Live Demo
