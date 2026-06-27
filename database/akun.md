# Data Akun NINEVENTORY (Dummy Users)

Berikut adalah daftar kredensial akun dummy yang telah di-generate secara otomatis melalui `DatabaseSeeder` untuk keperluan *testing* aplikasi Anda.

## 1. Akun Admin (Super Admin)
Akun ini memiliki hak akses penuh ke Dashboard Admin. Dapat melihat laporan keuangan, melihat seluruh kamar, serta mengelola (tambah, edit, hapus) data Tenant/Pelanggan.

* **Nama**: Super Admin
* **Email**: `admin@rentkos.com`
* **Password**: `password`
* **Role**: `ADMIN`

---

## 2. Akun Pelanggan (Tenant)
Akun ini mensimulasikan pengguna biasa (anak kos) yang hanya dapat melihat ketersediaan kamar, mengajukan *booking*, dan melihat riwayat tagihannya sendiri pada Dashboard Tenant.

* **Nama**: Budi Tenant
* **Email**: `tenant@rentkos.com`
* **Password**: `password`
* **Role**: `TENANT`

---

> **Catatan Teknis**: 
> Jika Anda sewaktu-waktu membutuhkan akun ini kembali (misal setelah melakukan *refresh* atau hapus database), Anda bisa men-generate ulang dengan menjalankan perintah:
> `php artisan db:seed` atau `docker compose exec laravel.test php artisan db:seed` di terminal Anda.
