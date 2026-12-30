# LEVELUP MARKET — Laravel Starter
Starter akademik marketplace akun game mobile (Laravel 12).

## Instalasi Windows
1. Ekstrak ZIP ke `C:\xampp\htdocs\LEVELUP-MARKET`.
2. Buka CMD, masuk folder proyek: `cd C:\xampp\htdocs\LEVELUP-MARKET`
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Buat database MySQL bernama `levelup_market` di phpMyAdmin.
6. Jalankan `php artisan key:generate`.
7. Jalankan `php artisan migrate --seed`.
8. Jalankan `php artisan serve`.
9. Buka `http://127.0.0.1:8000`.

Akun demo:
- Super Admin: `admin@levelup.test`
- Seller: `seller@levelup.test`
- Password keduanya: `GantiPassword!2026`

Segera ubah password demo. Pendaftaran publik hanya membuat role buyer; super admin mengubah role di panel Admin.

Fitur: authentication, password hashing Laravel, session regeneration/invalidation, CSRF form token, login/register throttling, validasi server-side, role middleware buyer/seller/super_admin, encrypted cast untuk catatan privat, Eloquent ORM, dan security logs.

Batasan: pembayaran masih simulasi, belum ada gateway, email verification, MFA, upload gambar, proses sengketa, atau audit keamanan independen. Jangan gunakan akun demo atau APP_DEBUG=true di server publik. Jangan simpan password/OTP/recovery code akun game. APP_KEY harus dijaga; data terenkripsi tidak bisa dipulihkan bila key hilang.
