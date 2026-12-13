# Portofolio Rizki Zonanta Wicaksana

> **Identitas untuk pengumpulan**
>
> - Nama: Rizki Zonanta Wicaksana
> - NPM/NIM: 24312115
> - Kelas: IF 24 Cx
> - Screenshot yang sudah tersedia: Latihan 3, database, formulir kontak, dan panel admin
> - Screenshot Postman/Thunder Client: belum tersedia

Aplikasi portofolio Laravel dengan Blade, Vite, Tailwind CSS v4, MySQL, REST API,
Fetch API, dan panel admin Sanctum. Konfigurasi deployment Lat 8 tersedia pada
branch `Lat-8_Deployment`; hosting live dan domain publik belum dikonfigurasi.

Layout memakai breakpoint bawaan Tailwind (`sm`, `md`, `lg`, `xl`) dan breakpoint
khusus `tablet` (900px) / `mobile` (650px), tanpa media query manual untuk layout.

## Pilihan teknologi dan prasyarat

- PHP `^8.3` (runtime lokal yang digunakan: PHP 8.5.12)
- Laravel `^13.17`
- Composer 2
- Node.js 20.19 atau lebih baru
- MySQL/MariaDB

Proyek ini sudah menggunakan Laravel 13. Persyaratan modul Lat 4A menyebut Laravel
10/11 dan PHP 8.2–8.4; versi proyek/runtime saat ini berbeda dari rentang tersebut.
Proyek tetap pada Laravel 13 / PHP 8.5 karena kode dan dependensi proyek telah disiapkan
untuk versi tersebut; menurunkannya berisiko merusak kompatibilitas aplikasi.

## Menjalankan di Windows / Laragon

Pastikan MySQL aktif, lalu jalankan dari root proyek:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Atur `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan
`DB_PASSWORD` di `.env` sesuai MySQL lokal. Sesudah itu:

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

Seeder membuat data profil, skill, proyek contoh, pengalaman contoh, sertifikat
contoh, dan akun admin **hanya di lingkungan `local` atau `testing`**. Data yang
bertanda contoh perlu diganti dengan data milik sendiri sebelum dipublikasikan.
Jangan gunakan akun demo sebagai kredensial produksi.

Jalankan server Laravel dan Vite pada dua terminal:

```powershell
php artisan serve
npm run dev
```

Buka `http://127.0.0.1:8000`. Untuk build production lokal, jalankan `npm run build`.
Document root web server harus menunjuk ke folder `public`.

### Catatan deployment hosting

- Jalankan `npm run build`, lalu unggah `public/build/manifest.json` beserta seluruh
  `public/build/assets`. Jangan unggah `public/hot` dari komputer lokal.
- Atur `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` ke URL HTTPS situs.
  Dalam mode production, aplikasi menggunakan manifest build meskipun ada file
  `public/hot` lama di hosting.
- Pastikan versi PHP sesuai prasyarat, `storage` dan `bootstrap/cache` dapat ditulis,
  serta database sudah dikonfigurasi dan migration dijalankan.
- Branch `Lat-8_Deployment` memakai `nixpacks.toml` untuk memasang PHP 8.3, dependensi
  PHP/MySQL, Composer, dan Node.js, lalu menjalankan build Vite. Web server bawaan
  Laravel mendengarkan port yang disediakan platform. Root dokumen harus tetap
  `public/`; aturan `.htaccess` juga menolak permintaan berkas `.env`.
- Pada environment hosting, isi `APP_KEY` dari instalasi yang aman, `APP_URL`,
  kredensial database cloud (`DB_*`), `APP_ENV=production`, `APP_DEBUG=false`,
  `LOG_CHANNEL=stderr`, dan `SESSION_SECURE_COOKIE=true`. Isi
  `CORS_ALLOWED_ORIGINS` dengan origin HTTPS situs sendiri; bila tidak diatur,
  konfigurasi memakai `APP_URL`. Jangan commit `.env` atau secret ke Git.
- Jalankan `php artisan migrate --force` setelah database produksi terpasang.
  Jangan menjalankan seeder demo di produksi; buat akun admin dengan
  `php artisan admin:create`. Pada Railway, storage bersifat sementara kecuali
  volume persisten disiapkan untuk upload publik. Deployment, migrasi live, dan
  pemeriksaan URL `.env` harus diverifikasi setelah project dipasang pada hosting.

### Akun admin lokal/testing

| URL | Email | Password |
|---|---|---|
| `/admin/login` | `admin@demo.com` | `password123` |

Akun ini hanya dibuat oleh seeder pada environment `local`/`testing`. Di server,
buat akun admin dengan `php artisan admin:create`; jangan seed akun demo ke produksi.
Tidak ada tautan admin pada navigasi publik.

## Struktur folder Laravel

| Folder | Kegunaan |
|---|---|
| `app/Models` | Model Eloquent dan relasi data |
| `app/Http/Controllers` | Controller halaman serta REST API |
| `app/Http/Requests` | Validasi request terstruktur, termasuk pesan kontak |
| `app/Http/Middleware` | Proteksi akses admin |
| `database/migrations` | Skema dan perubahan database |
| `database/seeders` | Data awal portofolio untuk pengembangan/pengujian |
| `resources/views` | Template Blade halaman publik dan admin |
| `src/js` | Fetch API, interaksi halaman, dan admin |
| `src/css` | Tailwind CSS v4 serta komponen visual |
| `public/images` | Gambar statis portofolio |
| `routes` | Route web dan API |
| `public` | Entry point, build assets, dan aset publik |
| `tests` | Pengujian unit dan feature |

## Skema database

```text
profiles
skills ──< project_skill >── projects
experiences
certificates
messages
users ──< personal_access_tokens
profile_settings
```

`project_skill` menghubungkan proyek dengan banyak skill dan memiliki foreign key
`ON DELETE CASCADE`. `projects.slug` unik. Kategori skill dibatasi ke Frontend,
Backend, Database, dan Tools; `messages.is_read` adalah boolean.

Seeder memakai `firstOrCreate`/`sync` agar dapat dijalankan kembali tanpa
menduplikasi profil, skill, pengalaman, sertifikat, atau relasi proyek.
Data proyek, pengalaman, dan sertifikat bawaan ditandai sebagai data contoh dan
harus diganti melalui dashboard sebelum portofolio dipublikasikan.

## API

Endpoint publik portofolio memakai envelope JSON `{ "status", "message", "data" }`.
Controller proyek melakukan eager loading `skills` untuk menghindari N+1 query:
tanpa eager loading, setiap proyek bisa memicu query skill tersendiri; `with('skills')`
mengambil relasi bersama data proyek dalam query terpisah yang jumlahnya tetap.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/portfolio/profile` | Profil; 404 bila belum tersedia |
| GET | `/api/portfolio/skills` | Daftar skill |
| GET | `/api/portfolio/projects` | Proyek terpublikasi dan skill |
| GET | `/api/portfolio/projects/{slug}` | Detail proyek; 404 untuk slug tidak dikenal |
| GET | `/api/portfolio/experiences` | Riwayat pendidikan/pengalaman |
| GET | `/api/portfolio/certificates` | Sertifikat terpublikasi |
| POST | `/api/portfolio/messages` | Validasi dan simpan pesan kontak; throttle 5/menit |
| POST | `/api/login` | Login Sanctum dan penerbitan bearer token |
| POST | `/api/logout` | Cabut token aktif |
| GET/POST/PUT/DELETE | `/api/admin/projects` | CRUD proyek (memerlukan admin) |
| GET/POST/PUT/DELETE | `/api/admin/certificates` | CRUD sertifikat (memerlukan admin) |
| GET/POST/PUT/DELETE | `/api/admin/skills` | CRUD skill (memerlukan admin) |
| PATCH | `/api/admin/profile` | Perbarui profil (memerlukan admin) |
| GET/PATCH | `/api/admin/messages` | Daftar pesan dan tandai sudah dibaca |
| GET | `/api/admin/projects/trash` | Daftar proyek soft-deleted (memerlukan admin) |
| POST | `/api/admin/projects/{id}/restore` | Pulihkan proyek (memerlukan admin) |

Validasi pesan menggunakan `StoreMessageRequest`; input dibersihkan dengan
`strip_tags()`. Request yang valid menghasilkan `201 Created`; kegagalan validasi
menghasilkan JSON `422 Unprocessable Entity` dengan rincian per field. Form kontak,
halaman portofolio, dan panel admin berkomunikasi menggunakan Fetch API tanpa
reload form.

Koleksi request siap impor ke Postman tersedia di `postman_collection.json`.

### Perbedaan routing API Laravel 10 dan 11+

Laravel 10 umumnya mendaftarkan file `routes/api.php` melalui `RouteServiceProvider`.
Laravel 11+ mengaktifkan/mendaftarkannya lewat `bootstrap/app.php` (misalnya
`install:api` saat bootstrap). Proyek ini memakai Laravel 13 dan secara eksplisit
mendaftarkan `api: __DIR__.'/../routes/api.php'` di `bootstrap/app.php`.

### Pengujian

Jalankan seluruh tes:

```powershell
php artisan test
```

Tes feature memeriksa endpoint GET dan respons 404, payload valid/tidak valid pesan
(201/422), sanitasi, proteksi Sanctum, CRUD, dan halaman. Untuk uji manual API,
gunakan URL `http://127.0.0.1:8000/api/portfolio/...` di Postman/Thunder Client.
Screenshot desktop/mobile diambil dari halaman yang berjalan pada browser.
Bukti Postman/Thunder Client belum tersedia dan tidak digantikan dengan screenshot
browser yang bisa memberi kesan seolah-olah berasal dari aplikasi tersebut.

## Bukti screenshot

- Latihan 4A — welcome Laravel dan kartu identitas:
  [screenshots/lat-04a-welcome.png](screenshots/lat-04a-welcome.png)
- Latihan 3 — desktop: [screenshots/lat-03-desktop.png](screenshots/lat-03-desktop.png)
- Latihan 3 — mobile: [screenshots/lat-03-mobile.png](screenshots/lat-03-mobile.png)
- Latihan 4B — struktur database `porto_zona`:
  [screenshots/lat-04b-phpmyadmin.png](screenshots/lat-04b-phpmyadmin.png)
- Latihan 5B — baris pesan di database:
  [screenshots/lat-05b-message-row.png](screenshots/lat-05b-message-row.png)
- Latihan 6 — validasi 422:
  [screenshots/lat-06-contact-validation.png](screenshots/lat-06-contact-validation.png)
- Latihan 6 — sukses 201 melalui formulir Fetch:
  [screenshots/lat-06-contact-success.png](screenshots/lat-06-contact-success.png)
- Latihan 7 — halaman login admin:
  [screenshots/lat-07-admin-login.png](screenshots/lat-07-admin-login.png)
- Latihan 7 — dashboard admin:
  [screenshots/lat-07-admin-dashboard.png](screenshots/lat-07-admin-dashboard.png)
- Latihan 7 — dialog konfirmasi penghapusan:
  [screenshots/lat-07-delete-confirmation.png](screenshots/lat-07-delete-confirmation.png)

Baris pesan pada screenshot Latihan 5B adalah data uji sintetis; barisnya sudah
dihapus dari database setelah screenshot diambil. Screenshot ini berasal dari
phpMyAdmin, bukan Postman. Dialog penghapusan pada screenshot Latihan 7 dibatalkan;
tidak ada proyek yang dihapus. Sesi admin juga sudah di-logout setelah screenshot.
Halaman bukti Latihan 4A tersedia di `/latihan-4a` agar beranda portofolio tetap di
`/`; kartu menampilkan database aktif `porto_zona`. Modul mencontohkan root `/` dan
database bernama `portofolio_web`, jadi URL dan nama database pada proyek ini berbeda.

## Perintah Artisan yang sering digunakan

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server pengembangan |
| `php artisan route:list --path=api` | Memeriksa route API yang terdaftar |
| `php artisan migrate` | Menjalankan migration yang pending |
| `php artisan db:seed` | Mengisi data awal portofolio |
| `php artisan migrate:status` | Memeriksa status migration |
| `php artisan test` | Menjalankan seluruh tes |
| `php artisan admin:create` | Membuat atau mempromosikan akun admin interaktif |
| `php artisan storage:link` | Membuat symlink untuk gambar yang diunggah |
| `php artisan config:clear` | Membersihkan konfigurasi cache setelah mengubah `.env` |

> Hindari `migrate:fresh` pada database yang berisi data penting karena perintah itu
> menghapus tabel sebelum membuat ulang skema.

## Halaman

- `/` — beranda, skill, proyek, pengalaman, sertifikat, formulir kontak
- `/latihan-4a` — halaman welcome Laravel dengan identitas dan nama database aktif
- `/karya` — daftar proyek
- `/tentang` — profil
- `/kontak` — kanal kontak dan formulir
- `/jelajahi` — navigasi portofolio
- `/sertifikat` — daftar sertifikat
- `/admin/login` — login admin manual
- `/admin` — dashboard admin

## Yang perlu dilengkapi sebelum pengumpulan

- Latihan 4B: screenshot terminal Tinker.
- Latihan 5A/5B: screenshot Postman untuk respons GET/404 dan POST 422/201.
- Push branch modul dan verifikasi visibilitas repository GitHub. Branch modul saat
  ini baru dibuat secara lokal dan belum dipush; URL branch publik belum tersedia.
