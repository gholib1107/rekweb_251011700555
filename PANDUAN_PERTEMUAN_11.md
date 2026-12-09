# Panduan Menjalankan Praktikum Rekayasa Web — Pertemuan 11

Project ini melanjutkan project Laravel yang sudah ada. Fitur tambahan praktikum berada di menu/URL **API Client Produk** (`/client/products`).

## Isi praktikum
- API Provider: `routes/api.php` dan `app/Http/Controllers/Api/ProductController.php`.
- API Consumer: `routes/web.php` dan `app/Http/Controllers/ProductClientController.php`.
- Tampilan: `resources/views/products_client/`.
- HTTP method: GET (lihat/cari), POST (tambah), PUT (ubah), DELETE (hapus).
- Timeout 5 detik, validasi input, try-catch, dan pencarian `?search=`.

## 1. Persiapan
1. Ekstrak ZIP.
2. Buka folder project `rekweb_251011700555` di VS Code.
3. Pastikan PHP 8.3+ dan Composer tersedia.
4. Buka terminal pada folder yang berisi file `artisan`.
5. Jalankan `composer install` jika folder `vendor` belum ada.

## 2. Konfigurasi database
Project menggunakan SQLite secara default. Pastikan file `database/database.sqlite` tersedia. Jika belum, buat file kosong tersebut.

Jika project baru pertama kali disiapkan, jalankan:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:clear
```

> Jangan jalankan `migrate:fresh` pada database project yang berisi data penting karena perintah itu menghapus dan membuat ulang seluruh tabel.

## 3. Jalankan dua server (Windows)
Buka **dua terminal** pada folder project yang sama.

**Terminal 1 — API Provider (port 8000):**

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

**Terminal 2 — Web Client (port 8001):**

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

Konfigurasi `.env` harus berisi:

```env
API_BASE_URL=http://127.0.0.1:8000/api
```

Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## 4. Buka hasil di browser

- Web Client: <http://127.0.0.1:8001/client/products>
- API JSON: <http://127.0.0.1:8000/api/products>
- Uji pencarian API: <http://127.0.0.1:8000/api/products?search=laptop>

## 5. Uji praktikum
1. **Read:** buka halaman API Client Produk. Tabel menampilkan data dari API.
2. **Search:** ketik nama/deskripsi produk pada kolom pencarian.
3. **Create:** klik Tambah Produk, isi nama, deskripsi, harga, stok, lalu Simpan ke API.
4. **Update:** klik Edit, ubah data, lalu Update ke API.
5. **Delete:** klik Hapus dan konfirmasi.
6. Matikan server port 8000 sementara lalu muat ulang halaman. Web Client menampilkan pesan koneksi API gagal, bukan menunggu tanpa batas.

## 6. Catatan timeout / cURL error 28
Jangan menjalankan Web Client dan API pada satu port built-in PHP yang sama. Materi praktikum memisahkan API pada port 8000 dan Web Client pada port 8001. Dengan demikian request halaman client tidak mengunci proses server yang harus melayani request API.

## 7. Akun bawaan (jika seeder dijalankan)
- Admin: `admin@gmail.com`
- Password: `12345678`

Ganti password bawaan setelah login. Akun admin digunakan untuk area admin project utama; halaman praktikum API Client ini dibuat untuk menguji alur CRUD REST API.
