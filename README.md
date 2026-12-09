# Trans Family Content Planner (PHP Native + MySQL + Bootstrap + JS Native)

Aplikasi perencana konten: login, tambah konten, planner 7 hari ke depan, caption dengan rich text editor, dan hashtag.

**Akun awal:** username `fara`, password `faraliza1234` (tombol mata di samping password untuk melihatnya).
Segera ganti setelah dipakai sungguhan (lihat bagian "Ganti password").

## 1. Kebutuhan
- XAMPP / Laragon (PHP 8.0 atau lebih baru, MySQL/MariaDB, Apache)
- Internet saat membuka aplikasi (Bootstrap dimuat dari CDN). Untuk offline, unduh `bootstrap.min.css` ke `public/assets/css/` lalu ubah link di `app/views/layouts/main.php` dan `auth.php`.

## 2. Langkah instalasi (XAMPP)
1. Salin folder `trans-family-planner` ke `C:\xampp\htdocs\`.
2. Buka **XAMPP Control Panel**, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Klik tab **Import** > pilih `database/schema.sql` > **Import**. (Membuat database `trans_family_planner` dan tabelnya.)
5. Klik database `trans_family_planner` di sisi kiri > tab **Import** > pilih `database/seed.sql` > **Import**. (Membuat akun `fara` dan 16 konten contoh. Import **sekali saja**, kalau diulang kontennya dobel.)
6. Cek `config/config.php`: untuk XAMPP bawaan (user `root`, password kosong) tidak perlu diubah.
7. Buka **`http://localhost/trans-family-planner/public/`** di browser, lalu login.

## 3. Database
| Tabel | Isi |
|---|---|
| `users` | akun login (`username`, `name`, `password_hash`) |
| `contents` | satu baris = satu konten: judul, platform, pilar, status, `scheduled_at` (jadwal), `video_url`, `caption` (HTML), `hashtags`, angka performa (views, likes, comments, shares, saves, leads, revenue) |

- Password **tidak** disimpan sebagai teks, melainkan hash bcrypt (`password_hash()` PHP).
- `contents.user_id` menghubungkan konten ke pemiliknya (foreign key ke `users.id`). Semua query dibatasi per user.
- Planner 7 hari = query `scheduled_at` dari hari ini sampai +6 hari (lihat `Content::range()`).

### Ganti password
Di phpMyAdmin, jalankan SQL ini (ganti `PasswordBaru123` dengan password Anda), atau buat hash baru dengan `php -r "echo password_hash('PasswordBaru123', PASSWORD_DEFAULT);"`:
```sql
UPDATE users SET password_hash = '<hash-baru>' WHERE username = 'fara';
```

### Tambah user baru (untuk klien freelance)
Jalankan sekali dari PHP: `User::create('username', 'Nama', 'password')` (file `app/models/User.php`), atau insert manual ke tabel `users` dengan hash dari `password_hash()`.

## 4. Struktur MVC
```
trans-family-planner/
├─ public/                   <- satu-satunya folder yang diakses browser
│  ├─ index.php              <- Front Controller (pintu masuk semua halaman)
│  └─ assets/ (css, js, img)
├─ app/
│  ├─ core/                  <- mesin kecil: Router, Controller, Model, View, Database, Session, Csrf, Auth, helpers
│  ├─ controllers/           <- C: menerima request, memanggil Model, memilih View
│  │    AuthController, DashboardController, PlannerController, ContentController
│  ├─ models/                <- M: semua query SQL (User, Content)
│  └─ views/                 <- V: HTML tampilan (layouts, auth, dashboard, planner, contents, partials)
├─ config/config.php         <- pengaturan database dan daftar pilihan
└─ database/                 <- schema.sql dan seed.sql
```
**Alur satu request:** `public/index.php` -> `Router` (baca `?r=contents/edit`) -> `ContentController::edit()` -> `Content::find()` (Model, query MySQL) -> `View` (`views/contents/form.php` di dalam `layouts/main.php`).

Menambah halaman baru: (1) tambah baris di `Router::$routes`, (2) buat method di Controller, (3) buat file di `app/views/`.

## 5. Fitur dan lokasi kodenya
| Fitur | File utama |
|---|---|
| Login + tombol mata | `AuthController`, `views/auth/login.php`, `assets/js/login.js` |
| Tambah/ubah/hapus konten | `ContentController`, `Content`, `views/contents/form.php` |
| Caption rich text editor | `assets/js/editor.js` (contenteditable) + `safe_html()` di `helpers.php` |
| Hashtag (chip + saran) | `assets/js/hashtags.js` + `normalize_hashtags()` |
| Planner 7 hari + seret-lepas | `PlannerController`, `views/planner/index.php`, `assets/js/planner.js` |
| Salin caption/hashtag | atribut `data-copy` + `assets/js/app.js` |
| Dashboard (KPI, grafik) | `DashboardController`, `views/dashboard/index.php` |

## 6. Keamanan yang sudah diterapkan (bahan belajar)
- **SQL injection:** semua query memakai PDO prepared statement.
- **XSS:** semua teks pengguna dibungkus `e()`; caption HTML dibersihkan `safe_html()` (hanya tag aman, atribut dibuang).
- **CSRF:** setiap form POST membawa token (`csrf_field()`), diperiksa di Router.
- **Password:** `password_hash()` / `password_verify()`; sesi diganti ID-nya saat login; 5x salah = dikunci 60 detik.
- Saat dipakai sungguhan: set `'debug' => false` di `config/config.php`, buat user MySQL khusus (bukan `root`), dan pakai HTTPS.

## 7. Jika ada masalah
- **"Database belum siap"**: MySQL belum menyala, schema/seed belum di-import, atau `config/config.php` salah.
- **Halaman kosong/putih**: set `'debug' => true` lalu lihat pesan error; cek versi PHP (minimal 8.0).
- **Tampilan tidak bergaya**: pastikan membuka lewat `.../public/` dan internet aktif (Bootstrap CDN).
- **Login selalu gagal**: pastikan `seed.sql` sudah di-import; tunggu 60 detik jika sempat 5x salah.
