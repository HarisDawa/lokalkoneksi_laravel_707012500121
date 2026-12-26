# LokalKoneksi REST API (Laravel 13 + Sanctum)

Backend REST API untuk Tugas Akhir Modul 12 **LokalKoneksi** (*Aplikasi Layanan Jasa Tetangga & Mitra Keliling Bandung*).
Disusun oleh **Ahmad Haris Dawaa'ul Qulub** (`707012500121` - `D4SIKC 49-01`).

## Fitur Utama
- Autentikasi **Laravel Sanctum** (`register`, `login`, `me`, `logout`).
- Dua tabel berelasi One-to-Many: `kategori_jasa` dan `pesanan_jasa` (`kategori_id` & `user_id` FK `CASCADE`).
- Validasi terstruktur FormRequest (HTTP `422 { message, errors }`) & ownership guard (`403 Forbidden`).
- Upload foto kondisi jasa ke storage lokal, dukungan spoofing `POST + _method=PATCH`, `remove_foto=1`, serta streaming `GET /api/pesanans/{id}/foto`.
- Konfigurasi CORS (`config/cors.php`) untuk frontend ReactJS (`http://localhost:5173`).
