# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 4A
## Fondasi Laravel & Konfigurasi Lingkungan Backend (MySQL)
### Studi Kasus: Website Portofolio Mahasiswa

---

> **Konteks Latihan:**
> Kamu sudah menyelesaikan tampilan antarmuka portofolio pada latihan sebelumnya (Latihan 1 s/d 3).
> Sekarang saatnya membangun **engine (mesin)** di balik layar — yaitu **backend Laravel** yang nantinya akan
> menyimpan dan menyajikan data portofoliomu secara dinamis melalui RESTful API.
>
> **Posisi Latihan ini dalam Roadmap:**
> ```
> Lat-1 (HTML) → Lat-2 (CSS+JS) → Lat-3 (Tailwind Landing Page) ✅
>                                            ↓
>                       Lat-4a (Setup Laravel & MySQL) ← KAMU DI SINI
>                                            ↓
>                       Lat-4b (Database Migration & Seeder)
>                                            ↓
>                       Lat-5 (RESTful API) → Lat-6 (Integrasi Fetch)
> ```
>
> Di latihan ini kamu **belum** perlu membuat fitur kompleks. Fokus utamanya adalah memastikan
> **lingkungan backend Laravel berjalan normal**, memahami konsep MVC & Artisan, serta memverifikasi bahwa aplikasi telah sukses terhubung ke basis data MySQL.

---

| Info Tugas | Keterangan |
|:---|:---|
| **Kode Latihan** | **Latihan 4a (BE-1a)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-4a_SetupLaravel`** |
| **Topik Utama** | Setup Laravel, Struktur Folder MVC, dan Konfigurasi Koneksi MySQL |
| **Teknologi** | **PHP 8.2 s/d 8.4** (Bebas Memilih), Composer, **Laravel 10 / 11**, MySQL, Artisan CLI |
| **Output yang Dikumpulkan** | Proyek Laravel berjalan di branch `Lat-4a_SetupLaravel` pada repository publik, halaman welcome termodifikasi kartu identitas & bukti nama database aktif |
| **Prasyarat** | Telah menyelesaikan Latihan 3, memiliki XAMPP atau Laragon yang terinstal di komputer |

---

## 🧭 PANDUAN SADAR MEMILIH VERSI: PHP (8.2–8.4) & LARAVEL (10 vs 11)

Di mata kuliah ini, kamu **diberikan kebebasan memilih kombinasi versi PHP dan Laravel** yang terpasang di komputermu. Tujuannya adalah agar kamu **sadar dan paham** alasan teknis di balik pilihanmu, bukan sekadar ikut-ikutan tanpa tahu konteksnya.

### 1. Matriks Perbandingan Versi PHP (Pilih Antara 8.2, 8.3, atau 8.4)

| Parameter | PHP 8.2 (Zona Stabil Kompatibel) | PHP 8.3 (Sweet Spot Industri) 🥇 | PHP 8.4+ (Cutting-Edge Terdepan) ⚡ |
|:---|:---|:---|:---|
| **Pangsa Pasar Global** | **~24.8%** ekosistem developer | **~34.0%** (Paling dominan di dunia) | **~13.7%** (Baru mulai diadopsi) |
| **Status Dukungan** | Security Support Only | Active Support & Fitur Penuh | Active Support & Fitur Mutakhir |
| **Kelebihan Utama** | • Didukung oleh hampir semua XAMPP lama.<br>• Semua package library 100% stabil. | • Keseimbangan sempurna performa & stabilitas.<br>• Tipe data dan error handling jauh lebih ketat. | • **Patch OOM & Memory Leak:** Garbage Collector sangat efisien pada data besar.<br>• Fitur *Property Hooks* (mirip Kotlin/C#). |
| **Kekurangan / Risiko** | • Mulai mendekati masa pensiun.<br>• Tidak memiliki fitur sintaks terbaru. | • Membutuhkan XAMPP/Laragon versi 2024 ke atas. | • Beberapa library/package pihak ketiga yang belum diupdate developer-nya bisa melempar error *deprecated*. |
| **Rekomendasi Pengguna** | Mahasiswa yang laptopnya sudah terpasang XAMPP lama dan enggan install ulang. | **Paling direkomendasikan** untuk mahasiswa yang memulai proyek baru. | Mahasiswa yang menyukai teknologi terdepan dan ingin mencoba fitur modern PHP. |

---

### 2. Matriks Perbandingan Versi Laravel (Pilih Laravel 10 atau 11)

Konsep dasar backend (**MVC, Routing, Controller, Migration, Eloquent, Seeder**) di Laravel 10 dan 11 **sama persis 100%**. Yang membedakan hanyalah arsitektur berkas internalnya:

```
                  LARAVEL 10 (Klasik)                             LARAVEL 11 (Slim Skeleton)
+-----------------------------------------------------+   +-----------------------------------------------------+
| • Struktur direktori `app/` gemuk (banyak file)     |   | • Struktur direktori `app/` sangat ramping (clean)  |
| • Ada file `app/Http/Kernel.php`                    |   | • File `Kernel.php` DITIADAKAN                      |
| • Konfigurasi middleware di `Kernel.php`            |   | • Konfigurasi middleware di `bootstrap/app.php`     |
| • File `routes/api.php` LANGSUNG TERSEDIA           |   | • File `routes/api.php` HARUS DIAKTIFKAN MANUAL     |
|   sejak awal instalasi                              |   |   dengan perintah: `php artisan install:api`        |
| • Cocok jika kamu banyak menonton video tutorial    |   | • Sangat direkomendasikan jika ingin mengikuti tren  |
|   YouTube lama (seperti UNPAS Laravel 10)           |   |   standar industri modern saat ini                  |
+-----------------------------------------------------+   +-----------------------------------------------------+
```

---

### 3. Trik & Cara Praktis Beralih / Upgrade Versi di Komputermu

Jika kamu ingin beralih versi atau melakukan upgrade tanpa merusak sistem yang sudah ada:

#### ⚡ Trik A: Switch Versi PHP dalam 1 Menit Menggunakan Laragon (Windows)
Jika kamu memakai **Laragon**, kamu bisa memiliki PHP 8.2, 8.3, dan 8.4 sekaligus di laptopmu:
1. Buka situs resmi PHP Windows: https://windows.php.net/download/
2. Unduh berkas **Zip** versi yang diinginkan (pilih tipe: **VS16 x64 Thread Safe**).
3. Ekstrak isi folder zip tersebut ke dalam direktori: `C:\laragon\bin\php\php-8.4.x-Win32...`
4. Buka Laragon ➔ Klik kanan di mana saja ➔ pilih **PHP** ➔ **Version** ➔ pilih versi yang baru kamu masukkan! Selesai, PHP langsung berganti tanpa install ulang!

#### ⚡ Trik B: Menentukan Versi Laravel Saat Instalasi via Composer
Kamu bisa menentukan secara spesifik versi Laravel yang ingin kamu pasang:
```bash
# Jika ingin memasang Laravel 10 (versi stabil klasik):
composer create-project laravel/laravel:^10.0 portofolio-web

# Jika ingin memasang Laravel 11 (versi modern default):
composer create-project laravel/laravel portofolio-web
```

#### ⚡ Trik C: Menghindari Error Versi PHP pada Composer
Jika saat menginstal muncul pesan error dependensi versi PHP:
```bash
composer install --ignore-platform-reqs
```
*(Perintah ini mengabaikan pengecekan versi minimum ekstensi yang belum aktif di `php.ini`)*.

---

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan milestone ini, kamu diharapkan mampu:
1. Memahami konsep arsitektur **MVC (Model-View-Controller)** dan peran tiap lapisannya.
2. Menginstal dan menginisialisasi proyek Laravel menggunakan Composer.
3. Memahami **struktur folder Laravel** dan fungsi tiap direktori penting.
4. Mengonfigurasi file `.env` untuk menghubungkan Laravel ke database MySQL.
5. Menggunakan perintah-perintah dasar **Artisan CLI** yang paling sering dipakai.
6. Menguji koneksi database dan menjalankan perintah `php artisan migrate` untuk pertama kali.

---

## 📚 REFERENSI BELAJAR

### Dokumentasi & Artikel

| Prioritas | Judul | Tautan | Bahasa |
|:---:|:---|:---|:---:|
| ⭐ Utama | Dokumentasi Resmi Laravel | https://laravel.com/docs | EN |
| ⭐ Utama | Instalasi Laravel (Resmi) | https://laravel.com/docs/installation | EN |
| ⭐ Utama | Laravel dengan XAMPP — Tutorial Lengkap | https://www.niagahoster.co.id/blog/laravel/ | 🇮🇩 |
| 📖 Tambahan | Apa itu MVC? Penjelasan Bahasa Indonesia | https://www.dicoding.com/blog/apa-itu-mvc/ | 🇮🇩 |
| 📖 Tambahan | Mengenal Struktur Folder Laravel | https://jagoweb.com/laravel-struktur-folder/ | 🇮🇩 |
| 📖 Tambahan | Belajar Composer untuk PHP | https://getcomposer.org/doc/00-intro.md | EN |
| 📖 Tambahan | Konfigurasi `.env` Laravel | https://laravel.com/docs/configuration | EN |

### Video Tutorial (YouTube)

| No | Judul Video / Playlist | Channel | Tautan | Bahasa |
|:---:|:---|:---|:---|:---:|
| 1 | **Laravel 10 Untuk Pemula** *(Playlist — mulai dari instalasi)* | Web Programming UNPAS | https://www.youtube.com/playlist?list=PLFIM0718LjIW1Xb7cGloOos5H-5T4TWHF | 🇮🇩 |
| 2 | **Belajar Laravel 11 dari Awal** | Sekolah Koding | https://www.youtube.com/results?search_query=laravel+11+pemula+sekolah+koding | 🇮🇩 |
| 3 | **Setup Laravel + XAMPP di Windows** | Kawan Koding | https://www.youtube.com/results?search_query=laravel+xampp+windows+2024+bahasa+indonesia | 🇮🇩 |
| 4 | Laravel Crash Course 2024 (EN) | Traversy Media | https://www.youtube.com/watch?v=MYyJ4PuL4pY | EN |

> 💡 **Saran:** Tonton **Video No. 1** (UNPAS) dari episode 1 sampai episode tentang routing dan view
> sebagai fondasi. Lanjutkan dengan referensi berikutnya jika ada konsep yang kurang jelas.

---

## 🛠️ LANGKAH PENGERJAAN

### BAGIAN A: Persiapan & Prasyarat

#### A.1 — Cek & Instal Prasyarat

Buka terminal (Command Prompt atau PowerShell) dan jalankan perintah berikut satu per satu:

```bash
# Cek versi PHP (minimal 8.1)
php -v

# Cek Composer terinstal
composer -V

# Cek Node.js (untuk Vite/frontend nanti)
node -v
```

Jika salah satu belum terinstal:

| Perangkat | Cara Instal | Link Unduh |
|:---|:---|:---|
| **PHP 8.x** | Instal via XAMPP (sekaligus MySQL) | https://www.apachefriends.org/ |
| **Composer** | Unduh installer `.exe` (Windows) | https://getcomposer.org/download/ |
| **Laragon** *(alternatif XAMPP, lebih simpel)* | Instal Laragon, PHP & Composer sudah bundled | https://laragon.org/download/ |

> 💡 **Rekomendasi Pemula:** Gunakan **Laragon** sebagai alternatif XAMPP — Laragon sudah menyertakan
> PHP, MySQL, Composer, dan dapat membuat virtual host otomatis, sehingga konfigurasinya jauh lebih mudah.

---

#### A.2 — Pilih Database GUI Tool

Gunakan salah satu tool berikut untuk mengelola database MySQL secara visual:

| Tool | Keunggulan | Link |
|:---|:---|:---|
| **phpMyAdmin** | Sudah bundled di XAMPP/Laragon | Akses via `http://localhost/phpmyadmin` |
| **TablePlus** *(Rekomendasi)* | UI modern, ringan, gratis (mode terbatas) | https://tableplus.com/ |
| **DBeaver** | Gratis penuh, mendukung banyak database | https://dbeaver.io/ |
| **MySQL Workbench** | Resmi dari Oracle, fitur lengkap | https://dev.mysql.com/downloads/workbench/ |

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Prasyarat Lingkungan (PHP, Composer, MySQL)
> Sebelum mulai membuat proyek Laravel (Bagian B), pastikan komputer laptopmu memenuhi seluruh prasyarat teknis:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Versi PHP Aktif | `php -v` | Menampilkan PHP versi **8.2.x**, **8.3.x**, atau **8.4.x** | Jika < 8.2 atau command not found, sesuaikan PATH Windows atau ganti versi PHP di menu Laragon/XAMPP. |
> | 2 | Composer Terpasang | `composer -V` | Menampilkan versi Composer 2.x | Unduh installer Composer dari `getcomposer.org`. |
> | 3 | Service MySQL Berjalan | Buka `http://localhost/phpmyadmin` atau buka TablePlus | Layanan MySQL dapat diakses tanpa connection refused | Buka XAMPP Control Panel / Laragon, lalu klik tombol **Start MySQL**. |
>
> ⛔ **JANGAN LANJUTKAN KE BAGIAN B JIKA SALAH SATU INDIKATOR MASIH MERAH!**

---

### BAGIAN B: Membuat Proyek Laravel Baru

Dalam dunia kerja dan industri perangkat lunak, ada dua cara umum yang sering digunakan untuk menginisialisasi proyek Laravel:

```
+-------------------------------------------------------------------------------+
| DUA PENDEKATAN MEMBUAT PROYEK LARAVEL                                        |
+-------------------------------------------------------------------------------+
| Jalur 1: Cara Prosedural / Standar Manual                                      |
| • Menggunakan `composer create-project` langsung.                             |
| • Kelebihan: Tidak perlu instal alat tambahan, cocok untuk memahami dependensi.|
+-------------------------------------------------------------------------------+
| Jalur 2: Cara Cepat Standar Industri (Laravel Installer CLI)                  |
| • Menginstal installer global: `composer global require laravel/installer`     |
| • Eksekusi instan: `laravel new portofolio-web`                               |
| • Kelebihan: Interaktif (bisa langsung pilih starter kit, DB, git, testing).   |
+-------------------------------------------------------------------------------+
```

#### Jalur 1: Cara Prosedural Manual (Composer Standar)
```bash
# 1. Masuk ke direktori web server (htdocs di XAMPP atau www di Laragon)
cd C:\xampp\htdocs
# ATAU untuk Laragon:
cd C:\laragon\www

# 2. Unduh dan bangun proyek Laravel sesuai versi pilihanmu:

# OPSI A (Jika memilih Laravel 10 - Versi Klasik Stabil):
composer create-project laravel/laravel:^10.0 portofolio-web

# OPSI B (Jika memilih Laravel 11 - Versi Modern Default):
composer create-project laravel/laravel portofolio-web

# 3. Masuk ke direktori proyek
cd portofolio-web

# 4. Jalankan server lokal
php artisan serve
```

#### Jalur 2: Cara Cepat Standar Industri (Laravel Installer CLI)
```bash
# 1. Pasang Laravel Installer secara global sekali saja di laptopmu:
composer global require laravel/installer

# 2. Buat proyek baru dengan wizard interaktif:
laravel new portofolio-web
# (Pilih 'None' untuk starter kit, pilih 'PHPUnit/Pest', dan pilih 'MySQL' untuk database)
```

Buka browser ke `http://127.0.0.1:8000` — jika halaman selamat datang Laravel muncul, instalasi berhasil! ✅

> 💡 **Tips & Trik Lingkungan Pengembang (Developer Experience):**
> - **Shortcut Virtual Host di Laragon:** Jika kamu memakai Laragon, server otomatis membuat domain lokal cantik: `http://portofolio-web.test` tanpa perlu menjalankan `php artisan serve` terus-menerus.
> - **Jika `composer create-project` lambat:** Tambahkan mirror Packagist Indonesia:
>   `composer config -g repos.packagist composer https://packagist.org`
> - **Port Bentrok:** Jika port 8000 sudah dipakai aplikasi lain, tentukan port alternatif: `php artisan serve --port=8080`.

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Proyek Laravel Berjalan
> Sebelum membedah struktur folder (Bagian C), pastikan instalasi framework Laravel kamu tidak corrupt:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Direktori Proyek Terbentuk | Masuk ke folder proyek: `cd portofolio-web` | Terminal berada di `portofolio-web` dan file `artisan` ada | Jika folder belum ada, ulangi `composer create-project` |
> | 2 | Cek Versi Laravel via CLI | `php artisan --version` | Menampilkan `Laravel Framework 10.x.x` atau `11.x.x` | Pastikan berada di dalam folder proyek, bukan di luarnya |
> | 3 | Server Lokal Berjalan | `php artisan serve` lalu buka `http://127.0.0.1:8000` di browser | Halaman welcome resmi Laravel muncul di layar | Cek apakah port 8000 bentrok; gunakan `php artisan serve --port=8080` |
>
> ⛔ **JANGAN LANJUTKAN JIKA HALAMAN WELCOME LARAVEL BELUM BISA DIBUKA DI BROWSER!**

---

### BAGIAN C: Mengenal Struktur Folder Laravel (Versi 10 vs 11)

Setelah berhasil membuat proyek, pelajari struktur folder berikut. Pahami di mana perbedaan letak berkas konfigurasi antara Laravel 10 dan 11:

```
portofolio-web/
│
├── app/                    ← OTAK APLIKASI
│   ├── Http/
│   │   ├── Controllers/    ← Tempat logic pemrosesan request (C di MVC)
│   │   ├── Middleware/     ← Filter request (cek auth, dll)
│   │   └── Kernel.php      ← [HANYA DI LARAVEL 10] Registrasi middleware
│   └── Models/             ← Representasi tabel database (M di MVC)
│
├── bootstrap/
│   └── app.php             ← ⭐ [DI LARAVEL 11+] PUSAT KONFIGURASI APLIKASI & MIDDLEWARE
│
├── config/                 ← Konfigurasi aplikasi (database, mail, dll)
│
├── database/
│   ├── migrations/         ← Script pembuatan tabel (akan dibuat di Latihan 4b)
│   ├── seeders/            ← Script pengisian data awal (akan dibuat di Latihan 4b)
│   └── factories/          ← Template data dummy/faker (akan dibuat di Latihan 4b)
│
├── public/                 ← ROOT SERVER — file yang bisa diakses browser langsung
│   └── index.php           ← Entry point seluruh aplikasi Laravel
│
├── resources/
│   └── views/              ← File Blade template (V di MVC)
│
├── routes/
│   ├── web.php             ← Rute untuk halaman web (akan dipakai sekarang)
│   └── api.php             ← Rute untuk API JSON [Otomatis di L10, diaktifkan via artisan di L11]
│
├── storage/                ← Penyimpanan file upload, log, cache
│
├── .env                    ← ⭐ FILE KONFIGURASI LINGKUNGAN (DATABASE, dll)
├── artisan                 ← CLI tool Laravel
└── composer.json           ← Daftar dependensi PHP proyek
```

> 💡 **Perbedaan Kunci yang Wajib Diingat:**
> - Jika kamu memakai **Laravel 10**, berkas middleware ada di `app/Http/Kernel.php` dan berkas `routes/api.php` sudah langsung ada.
> - Jika kamu memakai **Laravel 11**, tidak ada lagi `Kernel.php` (semuanya diatur di `bootstrap/app.php`), dan rute `api.php` diaktifkan saat modul API nanti dengan perintah: `php artisan install:api`.

> ⚠️ **Penting:** File `.env` berisi informasi sensitif (password database, API key, dll).
> **Jangan pernah** mengupload file `.env` ke GitHub! Pastikan sudah masuk `.gitignore`.

---

### BAGIAN D: Konfigurasi Database MySQL

Ada dua pendekatan dalam menyiapkan basis data:

```
+-------------------------------------------------------------------------------+
| METODE PENYIAPAN DATABASE                                                     |
+-------------------------------------------------------------------------------+
| Cara A: Prosedural Tradisional (GUI phpMyAdmin)                               |
| 1. Buka browser ke http://localhost/phpmyadmin                                |
| 2. Klik "New" -> Masukkan nama database: `portofolio_web` -> Klik "Create".  |
| 3. Buka file `.env`, ubah `DB_DATABASE=portofolio_web`.                      |
+-------------------------------------------------------------------------------+
| Cara B: Cara Cepat Standar Industri (Laravel Modern Auto-Creation)            |
| 1. Langsung edit file `.env`: ubah `DB_DATABASE=portofolio_web`.              |
| 2. Jalankan perintah di terminal: `php artisan migrate`.                      |
| 3. Laravel akan mendeteksi DB belum ada dan bertanya:                         |
|    "The database 'portofolio_web' does not exist. Would you like to create it?|
| 4. Tekan [Enter] (Yes) -> Database otomatis dibuat dan langsung dimigrasi!   |
+-------------------------------------------------------------------------------+
```

#### D.1 — Konfigurasi File `.env`

Buka file `.env` di root proyek dengan VS Code, cari bagian database dan sesuaikan:

```dotenv
# Konfigurasi Aplikasi
APP_NAME="Portofolio Web"
APP_ENV=local
APP_KEY=base64:... (sudah terisi otomatis saat instalasi)
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Konfigurasi Koneksi Database MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolio_web    # ← Nama database yang akan digunakan
DB_USERNAME=root              # ← Username MySQL (default XAMPP & Laragon: root)
DB_PASSWORD=                  # ← Password MySQL (default XAMPP & Laragon: kosongkan)
```

#### D.2 — Uji Koneksi Database via Migration

Setelah mengonfigurasi `.env`, jalankan:

```bash
# Menjalankan migrasi tabel bawaan Laravel
php artisan migrate
```

Jika database belum ada (kamu memilih Cara B), Laravel 11 akan menampilkan prompt:
```
   WARN  The database 'portofolio_web' does not exist on the 'mysql' connection.

 ┌ Would you like to create it? ────────────────────────────────┐
 │ Yes                                                          │
 └──────────────────────────────────────────────────────────────┘
```
Pilih **Yes**, dan kamu akan melihat status:
```
  INFO  Running migrations.

  2024_01_01_000000_create_users_table ..................... 7ms DONE
  2024_01_01_000001_create_password_reset_tokens_table .... 3ms DONE
  ...
```

Buka phpMyAdmin atau TablePlus → kamu akan melihat database `portofolio_web` dan tabel-tabel bawaan sudah tercipta. ✅

---

#### D.3 — 💡 Tips Kolaborasi Tim: Cara Mengubah Koneksi ke Cloud Database Gratis (Supabase / Aiven / Railway)

> [!TIP]
> **Jembatan Menuju Tugas Kelompok:**  
> Untuk latihan individu ini, kamu cukup menggunakan MySQL lokal di XAMPP/Laragon (`DB_HOST=127.0.0.1`).  
> Namun, ketika kamu mulai mengerjakan **Tugas Kelompok (Proyek Web Fullstack)**, anggota timmu terdiri dari 3–5 orang yang bekerja dari laptop masing-masing. Jika tetap menggunakan localhost, database kalian akan terisolasi!  
> Agar seluruh anggota tim dapat membaca dan menulis data yang sama secara serentak, kalian **wajib menggunakan Cloud Database online**.

Berikut adalah cara mengubah koneksi Laravel dari localhost ke Cloud Database gratis:

##### 🌐 Opsi 1: Supabase (PostgreSQL Cloud Paling Populer & Cepat)
1. Buka situs [https://supabase.com](https://supabase.com) dan buat akun gratis (bisa login via GitHub).
2. Klik tombol **New Project** ➔ Masukkan nama proyek dan password database yang kuat (catat password ini!).
3. Masuk ke menu **Project Settings** (ikon gerigi) ➔ pilih tab **Database** ➔ gulir ke bagian **Connection String** ➔ pilih mode **URI / Parameters**.
4. Buka file `.env` Laravel kalian, lalu sesuaikan konfigurasinya menjadi:
   ```dotenv
   # Ubah driver menjadi pgsql untuk Supabase
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com  # Sesuai host project Supabase kalian
   DB_PORT=6543                                     # Gunakan port 6543 (Transaction Pooler)
   DB_DATABASE=postgres
   DB_USERNAME=postgres.[PROJECT_REF_KALIAN]
   DB_PASSWORD=Password_Rahasia_Supabase_Kalian
   ```

##### 🐬 Opsi 2: Aiven / Railway (MySQL Cloud Asli)
Jika kelompokmu ingin tetap menggunakan dialek MySQL murni:
1. Buat akun di [https://aiven.io](https://aiven.io) atau [https://railway.app](https://railway.app).
2. Buat layanan database **MySQL** baru (pilih paket free tier).
3. Salin kredensial *Host, Port, User, dan Password* dari dashboard, lalu masukkan ke file `.env`:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=mysql-xxxx-proyek.aivencloud.com
   DB_PORT=12345
   DB_DATABASE=defaultdb
   DB_USERNAME=avnadmin
   DB_PASSWORD=Password_Aiven_Kalian
   ```

##### 🧪 Uji Koneksi Cloud Database:
Setelah menyimpan file `.env`, jalankan dua perintah sakral ini di terminal:
```bash
# 1. Bersihkan cache konfigurasi
php artisan config:clear

# 2. Uji migrasi ke database online
php artisan migrate
```
Jika tabel bawaan sukses tercipta di dashboard cloud, selamat! Proyek backend kelompokmu kini sudah siap dipakai kolaborasi multi-developer dari mana saja tanpa perlu lagi ekspor-impor file `.sql` secara manual!

---

### 🛡️ BEST PRACTICE INDUSTRI: KEAMANAN & PENGATURAN LINGKUNGAN

Sebagai calon pengembang profesional, tanamkan standar industri ini sejak hari pertama:

1. **Aturan Sakral `.env` (Zero Secret Leak):**
   - File `.env` berisi kunci rahasia (*APP_KEY*), kredensial database, dan token pihak ketiga.
   - **Standar Industri:** Di perusahaan, repository publik atau privat yang membocorkan file `.env` akan langsung memicu peringatan otomatis dari scanner keamanan (seperti *GitGuardian* atau *GitHub Secret Scanning*).
   - Pastikan file `.gitignore` selalu memiliki baris:
     ```
     .env
     .env.backup
     .env.production
     ```
   - **Yang diunggah ke Git hanyalah `.env.example`** sebagai cetak biru (tanpa password dan tanpa secret asli).

2. **Jebakan `config:cache` pada Lingkungan Lokal:**
   - ⚠️ **Larangan:** Jangan jalankan `php artisan config:cache` di komputer laptopmu selama masa pengembangan (development)!
   - **Alasan:** Perintah ini membekukan pembacaan file `.env` ke dalam satu file cache di `bootstrap/cache/config.php`. Akibatnya, jika kamu mengubah password atau nama database di `.env`, Laravel **tidak akan mendeteksi perubahan tersebut** sampai cache dibersihkan!
   - **Solusi:** Di lokal development, selalu gunakan:
     ```bash
     php artisan config:clear
     ```
   - Perintah `config:cache` hanya dijalankan satu kali saat deployment di server production untuk mempercepat performa.

3. **Izin Akses Direktori (*File Permissions*):**
   - Di lingkungan Linux/Hosting industri, folder `storage/` dan `bootstrap/cache/` harus memiliki izin tulis (*writable*):
     ```bash
     chmod -R 775 storage bootstrap/cache
     ```
   - Tanpa izin ini, aplikasi Laravel akan menghasilkan *HTTP 500 Internal Server Error*.

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Koneksi Database & Migrasi Awal
> Sebelum melangkah ke perintah Artisan lanjutan dan modifikasi tampilan (Bagian E & F), pastikan MySQL dan Laravel telah berjabat tangan (*handshake*) dengan sukses:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Status Migrasi Database | `php artisan migrate:status` | Seluruh migrasi bawaan berstatus `Ran` (Batch 1) | Jika error `Access denied`, cek `DB_USERNAME` dan `DB_PASSWORD` di `.env`. Jika `Connection refused`, nyalakan service MySQL. |
> | 2 | Fisik Tabel di phpMyAdmin / TablePlus | Buka database `portofolio_web` | Minimal terdapat tabel `users`, `migrations`, dan `failed_jobs` | Jalankan `php artisan migrate` kembali di terminal |
> | 3 | Proteksi File `.env` di `.gitignore` | Buka file `.gitignore` di root proyek | Baris `.env` ada di dalam daftar ignore | Tambahkan baris `.env` ke `.gitignore` agar password database tidak bocor |
>
> ⛔ **JANGAN LANJUTKAN JIKA MIGRASI DATABASE MASIH ERROR!**

---

### BAGIAN E: Perintah Artisan yang Wajib Diketahui

Artisan adalah "asisten" baris perintah Laravel. Hafal perintah-perintah ini karena akan terus dipakai:

| Perintah | Fungsi |
|:---|:---|
| `php artisan serve` | Menjalankan server pengembangan lokal |
| `php artisan migrate` | Membuat tabel di database berdasarkan file migration |
| `php artisan migrate:rollback` | Membatalkan migration terakhir |
| `php artisan migrate:fresh` | Hapus **semua tabel** lalu migrate ulang dari awal |
| `php artisan make:model NamaModel` | Membuat file Model baru |
| `php artisan make:controller NamaController` | Membuat file Controller baru |
| `php artisan make:migration nama_migration` | Membuat file Migration baru |
| `php artisan make:seeder NamaSeeder` | Membuat file Seeder baru |
| `php artisan db:seed` | Menjalankan semua seeder (mengisi data) |
| `php artisan route:list` | Menampilkan daftar semua rute yang terdaftar |
| `php artisan config:clear` | Membersihkan cache konfigurasi (setelah ubah `.env`) |
| `php artisan key:generate` | Membuat `APP_KEY` baru di `.env` |

> 💡 **Tips:** Tambahkan shortcut `pa` untuk menggantikan `php artisan` di terminal:
> ```bash
> # Di PowerShell (Windows), tambahkan ke profil:
> function pa { php artisan @args }
> ```
> Setelah itu cukup ketik `pa serve`, `pa migrate`, dll.

---

### BAGIAN F: Modifikasi Halaman Welcome (Bukti Pengerjaan)

Sebagai bukti bahwa proyek Laravel berhasil dikonfigurasi, modifikasi halaman welcome dengan menambahkan identitasmu:

1. Buka file `resources/views/welcome.blade.php`
2. Temukan bagian `<body>` dan tambahkan informasi berikut di bagian yang terlihat:

```html
<!-- Tambahkan kartu identitas mahasiswa -->
<div style="position:fixed; bottom:20px; right:20px; background:#1e40af; color:white;
            padding:16px 24px; border-radius:12px; font-family:sans-serif; font-size:14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
    <strong>🎓 Identitas Pengembang</strong><br>
    Nama &nbsp;: [NAMA LENGKAP KAMU]<br>
    NIM &nbsp;&nbsp;: [NIM KAMU]<br>
    Kelas &nbsp;: [KELAS KAMU]<br>
    Status : Laravel {{ app()->version() }} ✅ Berjalan<br>
    DB &nbsp;&nbsp;&nbsp;: {{ DB::connection()->getDatabaseName() }} ✅ Terhubung
</div>
```

3. Jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`
4. Ambil **screenshot** yang menampilkan: halaman welcome Laravel + kartu identitasmu + nama database yang terhubung.

> 💡 Fungsi `DB::connection()->getDatabaseName()` akan menampilkan nama database aktif — ini membuktikan koneksi MySQL berhasil.

---

> ### 🛑 GATE CHECKPOINT 4: Verifikasi Visual Halaman Welcome Blade
> Sebelum mengunggah kode ke GitHub (Bagian G), pastikan kartu identitas dan status database tampil sempurna di browser:
>
> | No | Komponen Uji | Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Eksekusi Server Lokal | Terminal: `php artisan serve` | Server aktif di `http://127.0.0.1:8000` | Pastikan terminal tidak ditutup saat membuka browser |
> | 2 | Tampilan Kartu Identitas | Buka `http://127.0.0.1:8000` di browser | Kartu biru melayang di pojok kanan bawah memuat Nama, NIM, Kelas | Periksa file `resources/views/welcome.blade.php`, pastikan kode HTML ditaruh sebelum tag penutup `</body>` |
> | 3 | Verifikasi Nama Database Dinamis | Teks pada baris `DB : ...` di kartu | Menampilkan persis teks `portofolio_web ✅ Terhubung` | Jika error `Class "DB" not found`, bersihkan cache dengan `php artisan config:clear` |
>
> ⛔ **JANGAN LANJUTKAN KE GIT COMMIT SEBELUM SCREENSHOT KARTU IDENTITAS BERHASIL DIAMBIL!**

---

## 🧪 PENGUJIAN INTEGRASI KESELURUHAN (HOLISTIC END-TO-END SANITY TEST)

Sebelum melakukan `git add` dan `git push`, luangkan waktu **5 menit** untuk menjalankan 5 langkah audit pra-terbang berikut guna memastikan proyek Laravel kamu 100% layak nilai:

```
                  ALUR AUDIT PENGUJIAN KESELURUHAN (LAT-4A)
[1. PHP & Composer] ──► [2. Koneksi MySQL] ──► [3. Status Migrasi] ──► [4. Visual Welcome] ──► [5. Git Security]
   Runtime Siap           Tinker Ping            Semua 'Ran'              Kartu Aktif            .env Protected
```

### Prosedur 5 Langkah Audit Pra-Terbang:

#### Langkah 1: Audit Runtime PHP & Composer
Jalankan di terminal root proyek:
```bash
php -v
composer -V
```
* **Kondisi Lolos 🟢:** PHP terdeteksi 8.2 s/d 8.4 dan Composer versi 2.x aktif tanpa warning.

#### Langkah 2: Audit Ping Koneksi Database via Tinker One-Liner
Uji komunikasi langsung ke MySQL melalui baris perintah:
```bash
php artisan tinker --execute="echo 'DB Aktif: ' . DB::connection()->getDatabaseName() . ' | Driver: ' . DB::connection()->getDriverName();"
```
* **Kondisi Lolos 🟢:** Menampilkan output: `DB Aktif: portofolio_web | Driver: mysql`.
* **Jika Gagal 🔴:** Periksa kredensial pada berkas `.env` lalu jalankan `php artisan config:clear`.

#### Langkah 3: Audit Integritas Migrasi Tabel Bawaan
Periksa status seluruh berkas migrasi bawaan framework:
```bash
php artisan migrate:status
```
* **Kondisi Lolos 🟢:** Seluruh entri migrasi berstatus `Ran` (Batch 1), tidak ada yang `Pending`.

#### Langkah 4: Audit Visual Halaman Welcome
Buka `http://127.0.0.1:8000/` di jendela penyamaran (*Incognito Window*):
* **Kondisi Lolos 🟢:** Halaman welcome Laravel terbuka utuh dengan CSS rapi, kartu identitas biru melayang di kanan bawah, dan nama database `portofolio_web` terbaca dinamis. Simpan screenshot ini untuk `README.md`.

#### Langkah 5: Audit Keamanan Git (Pencegahan Kebocoran `.env`)
Jalankan perintah Git berikut sebelum melakukan commit:
```bash
git status
```
* **Kondisi Lolos 🟢:** Berkas `.env` **TIDAK BOLEH** ada di daftar `Untracked files` maupun staging area. Hanya berkas `.env.example` yang boleh muncul.

---

### BAGIAN G: Upload ke GitHub dengan Git Feature Branching

Sesuai aturan baku mata kuliah, kamu menggunakan **repository GitHub yang sama dengan Latihan 3** dan mengunggah kode backend ini ke branch baru bernama **`Lat-4a_SetupLaravel`**:

```bash
# 1. Buka terminal di dalam folder proyek Laravel kamu:
cd C:\xampp\htdocs\portofolio-web  # (atau C:\laragon\www\portofolio-web)

# 2. Inisialisasi git jika belum:
git init

# 3. Hubungkan ke repository GitHub yang SAMA dengan Latihan 3:
git remote add origin https://github.com/[username]/[repo-portofolio-kamu].git
# (Jika git remote origin sudah ada, lewati langkah 3 ini)

# 4. Buat branch baru untuk Latihan 4a dan langsung berpindah ke dalamnya:
git checkout -b Lat-4a_SetupLaravel

# 5. Pastikan file .gitignore sudah memuat .env dan /vendor (bawaan Laravel sudah ada)
# 6. Masukkan seluruh file perubahan ke staging:
git add .

# 7. Commit dengan pesan standar yang rapi:
git commit -m "feat: menyelesaikan Latihan 4a setup laravel dan koneksi mysql"

# 8. Push branch ini ke repository GitHub:
git push -u origin Lat-4a_SetupLaravel
```

> 🚨 **PERINGATAN SAKRAL KEAMANAN & VISIBILITAS:**
> - **Visibilitas WAJIB PUBLIC:** Pastikan repository GitHub kamu disetel **PUBLIC**. Repository Private menghasilkan error 404 bagi Dosen dan Asisten Praktikum dan tidak dapat dikoreksi (nilai otomatis 0).
> - **File `.env` DILARANG Keras Di-push:** Pastikan file `.env` **TIDAK PERNAH** terunggah ke GitHub! Yang diunggah hanyalah `.env.example`. File `.gitignore` bawaan Laravel sudah melindungi ini, jadi jangan pernah menghapus baris `.env` dari `.gitignore`.

---

## ✅ F. CHECKLIST EVALUASI MANDIRI MAHASISWA

Gunakan tabel ini untuk memeriksa pekerjaanmu **sebelum mengumpulkan**.

### A. Prasyarat & Instalasi (20 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 1 | **PHP Versi Sesuai (8.2 - 8.4)** | PHP versi 8.2 s/d 8.4 terinstal dan terdeteksi di terminal (`php -v`) | [ ] |
| 2 | **Composer Terinstal** | Composer dapat dipanggil dari terminal (`composer -V`) | [ ] |
| 3 | **Proyek Laravel Berhasil Dibuat** | Folder proyek ada, Laravel versi 10 atau 11 terinstal dan selesai tanpa error | [ ] |
| 4 | **Server Laravel Berjalan** | `php artisan serve` berjalan dan halaman welcome Laravel terbuka di browser | [ ] |

### B. Konfigurasi Database (35 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 5 | **Database MySQL Dibuat** | Database dengan nama `portofolio_web` sudah ada di MySQL | [ ] |
| 6 | **Konfigurasi `.env` Benar** | Nilai `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sudah disesuaikan dengan MySQL lokal | [ ] |
| 7 | **Migrasi Berhasil Dijalankan** | Perintah `php artisan migrate` berhasil tanpa error, tabel-tabel bawaan Laravel muncul di database | [ ] |
| 8 | **Koneksi DB Terverifikasi di Halaman** | Screenshot halaman welcome menampilkan nama database aktif (dari kode `DB::connection()->getDatabaseName()`) | [ ] |

### C. Pemahaman Struktur Proyek (25 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 9 | **Identitas di Halaman Welcome** | Halaman welcome telah dimodifikasi dengan kartu identitas berisi Nama, NPM, Kelas, versi Laravel & status DB | [ ] |
| 10 | **Dokumentasi Pilihan Versi & Folder** | Di `README.md`, mahasiswa menyebutkan versi PHP & Laravel yang dipilihnya beserta alasan pemilihannya, dan menjelaskan minimal 5 folder penting Laravel | [ ] |
| 11 | **Perintah Artisan Dicantumkan** | Di `README.md`, mahasiswa mendaftar minimal 5 perintah Artisan yang akan digunakan, beserta penjelasan singkat fungsinya | [ ] |

### D. Version Control, Keamanan & Aturan Branch (20 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 12 | **Visibilitas Repository PUBLIC** | Repository GitHub berstatus **PUBLIC** (dapat diakses langsung tanpa login/invite) | [ ] |
| 13 | **Nama Branch Sesuai (`Lat-4a_SetupLaravel`)** | Kode latihan ini berada di branch persis bernama **`Lat-4a_SetupLaravel`** | [ ] |
| 14 | **File `.env` TIDAK Ada di GitHub** | Saat dilihat di GitHub, file `.env` tidak muncul di repository (poin D = 0 jika bocor!) | [ ] |
| 15 | **File `.env.example` Tersedia** | File `.env.example` tersedia di GitHub sebagai template konfigurasi (tanpa password asli) | [ ] |
| 16 | **README.md Lengkap** | README berisi: nama, NPM, screenshot halaman welcome + kartu identitas, dan penjelasan folder | [ ] |

---

## 💡 TIPS & TRIK

### Tips Troubleshooting Umum

| Masalah | Penyebab Paling Umum | Solusi |
|:---|:---|:---|
| `php: command not found` | PHP belum ditambahkan ke PATH Windows | Tambahkan folder PHP ke Environment Variables → PATH |
| `composer: command not found` | Composer belum terinstal | Unduh & instal dari https://getcomposer.org/download/ |
| `SQLSTATE[HY000] Connection refused` | MySQL server belum jalan | Buka XAMPP/Laragon → Start MySQL |
| `Access denied for user 'root'` | Username/password salah di `.env` | Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` |
| `Class "DB" not found` | Cache lama belum dibersihkan | Jalankan `php artisan config:clear && php artisan cache:clear` |
| Halaman welcome tampil tapi CSS-nya hilang | Menjalankan dari folder htdocs tanpa `artisan serve` | Selalu akses via `http://127.0.0.1:8000` saat development |

---

## 📦 ATURAN PENGUMPULAN KE SPREADSHEET KELAS

Buka Google Spreadsheet pengumpulan tugas (**Website Portfolio**):
1. Pilih tab: **`Lat-4a_SetupLaravel`** (atau tab `Lat-4` kolom Latihan 4a).
2. Cari baris sesuai **NPM** dan **Nama** kamu.
3. Isi dua kolom pengumpulan berikut:
   - **`Link Github`:** `https://github.com/[username]/[repo]`
   - **`Link Branch Repo (Lat-4a_SetupLaravel)`:** `https://github.com/[username]/[repo]/tree/Lat-4a_SetupLaravel`

---

## 🔬 BEDAH TEKNIS FITUR, METHOD & PERINTAH ARTISAN (DEEP-DIVE REFERENCE)

Bagian ini membedah secara mendalam **setiap perintah CLI, fungsi PHP/Laravel, dan konfigurasi environment** yang digunakan dalam Latihan 4a, mencakup parameter, cara kerja di balik layar (*under the hood*), serta jebakan teknis yang sering terjadi.

### 1. Bedah Perintah `composer create-project laravel/laravel [nama-folder]`

* **Tanda Tangan Perintah (*Signature*):**
  ```bash
  composer create-project [--prefer-dist] vendor/package[:version] directory
  ```
* **Bedah Parameter:**
  * `laravel/laravel`: Nama paket skeleton resmi Laravel yang terdaftar di Packagist.
  * `:^10.0` (Opsional): Pembatasan versi (*version constraint*). Jika ditulis `:^10.0`, Composer akan mengunci instalasi pada versi 10 terbaru. Jika diabaikan, Composer otomatis mengunduh versi rilis utama (*major release*) terbaru (Laravel 11).
  * `portofolio-web`: Nama folder tujuan instalasi di komputermu.
* **Apa yang Terjadi di Balik Layar?**
  1. Composer mengunduh arsip zip skeleton Laravel tanpa riwayat git (`--prefer-dist`).
  2. Mengeksekusi `composer install` untuk mengunduh puluhan pustaka pihak ketiga ke dalam folder `vendor/`.
  3. Menghasilkan berkas `vendor/autoload.php` sesuai standar PSR-4.
  4. Menduplikasi berkas `.env.example` menjadi `.env`.
  5. Menjalankan perintah `php artisan key:generate` otomatis.

---

### 2. Bedah `APP_KEY` dan `php artisan key:generate`

* **Apa Itu `APP_KEY`?**
  Kunci acak 32 karakter yang dikodekan dalam format Base64 (contoh: `base64:7kK9...`).
* **Fungsi di Balik Layar:**
  Laravel menggunakan service `Illuminate\Encryption\Encrypter` dengan algoritma enkripsi militer **AES-256-CBC**. Kunci ini digunakan untuk:
  1. Mengenkripsi isi cookie sesi pengguna (*session cookies*).
  2. Menandatangani URL berbatas waktu (*signed URLs*).
  3. Mengenkripsi data sensitif model yang dideklarasikan dengan `$casts = ['kolom' => 'encrypted']`.
* **⚠️ Peringatan Kritis:**
  Jika di kemudian hari kamu menjalankan `key:generate` pada aplikasi yang sudah berjalan di server produksi (*production*), **seluruh sesi login pengguna akan terputus dan seluruh data terenkripsi di database tidak akan bisa didekripsi lagi!** Di lokal development, jalankan perintah ini hanya jika nilai `APP_KEY` di `.env` masih kosong.

---

### 3. Bedah Perbedaan Fatal: `php artisan config:clear` vs `config:cache`

Ini adalah penyebab 80% kebingungan mahasiswa saat mengubah database di `.env`:

```
+--------------------------------------------------------------------------------------------------------+
| 1. Lingkungan Development (LOKAL) -> GUNAKAN: php artisan config:clear                                 |
+--------------------------------------------------------------------------------------------------------+
| • Cara Kerja: Laravel membaca berkas `.env` dan `config/*.php` SECARA LANGSUNG pada setiap HTTP        |
|   request yang masuk melalui library `vlucas/phpdotenv`.                                               |
| • Keuntungan: Saat kamu mengganti DB_DATABASE di `.env`, perubahan langsung aktif detik itu juga!       |
+--------------------------------------------------------------------------------------------------------+
| 2. Lingkungan Production (SERVER DEPLOY) -> GUNAKAN: php artisan config:cache                          |
+--------------------------------------------------------------------------------------------------------+
| • Cara Kerja: Laravel menggabungkan seluruh konfigurasi dan variabel .env ke dalam SATU berkas statis: |
|   `bootstrap/cache/config.php`.                                                                        |
| • Keuntungan: Booting aplikasi menjadi 3-5x lebih cepat karena menghemat puluhan operasi I/O disk.     |
| • BAHAYA DI LOKAL: Begitu file cache ini ada, Laravel BERHENTI MEMBACA berkas `.env`! Perubahan di     |
|   `.env` TIDAK AKAN PERNAH BERPENGARUH sampai kamu menjalankan `php artisan config:clear`!              |
+--------------------------------------------------------------------------------------------------------+
```

---

### 4. Bedah `DB::connection()->getDatabaseName()` & `getPdo()`

* **Sintaks:**
  ```php
  DB::connection(?string $name = null)->getDatabaseName(): string
  ```
* **Mekanisme di Balik Layar:**
  1. `DB` adalah sebuah **Facade** yang menjembatani akses statis ke class `Illuminate\Database\DatabaseManager`.
  2. Method `connection()` mengambil driver koneksi aktif yang ditentukan oleh variabel `DB_CONNECTION` di `.env` (default: `mysql`).
  3. Membuka koneksi soket jaringan ke port `3306` pada `127.0.0.1` menggunakan driver PDO PHP (`pdo_mysql`).
  4. Method `getDatabaseName()` mengembalikan nama skema database yang sedang aktif pada koneksi aktif tersebut.
* **Uji Koneksi Tingkat Lanjut via Tinker:**
  ```bash
  # Mengembalikan objek instance PDO jika sukses terhubung:
  php artisan tinker --execute="dump(DB::connection()->getPdo());"
  ```

---

### 5. Bedah Helper `app()->version()`

* **Sintaks:**
  ```php
  app()->version(): string
  ```
* **Mekanisme di Balik Layar:**
  1. Fungsi helper global `app()` mengembalikan instance dari **IoC Service Container** (`Illuminate\Foundation\Application`).
  2. Method `version()` membaca konstanta kelas `Application::VERSION` yang merefleksikan versi spesifik framework yang terpasang di vendor (contoh: `10.48.4` atau `11.9.2`).

---

### 6. Perbandingan Lingkungan Server Lokal: `artisan serve` vs Laragon VirtualHost

| Fitur | `php artisan serve` | Laragon VirtualHost (`.test`) | XAMPP Apache Langsung |
|:---|:---|:---|:---|
| **Engine Web Server** | PHP Built-in CLI Server | Nginx / Apache asli | Apache HTTP Server |
| **Bentuk URL** | `http://127.0.0.1:8000` | `http://portofolio-web.test` | `http://localhost/portofolio-web/public` |
| **Sifat Proses** | Perlu 1 tab terminal terbuka | Berjalan sebagai Windows Service | Berjalan sebagai Windows Service |
| **Kelebihan** | Standar resmi, pesan error langsung terlihat di terminal | Praktis, tanpa terminal gantung, URL rapi | Sudah familiar bagi pengguna lama |
| **Rekomendasi** | ✅ **Sangat Dianjurkan** untuk praktikum ini agar output log server terpantau langsung | Alternatif bagus bagi pengguna Laragon | ⚠️ Rawan salah akses folder `public/` jika tanpa virtual host |

---

## 📚 GLOSARIUM ISTILAH PENTING & REFERENSI BELAJAR MANDIRI

Untuk memperdalam pemahaman konsep dan arsitektur backend, berikut adalah daftar istilah kunci yang wajib dipahami beserta referensi belajar berbahasa Indonesia dan dokumentasi resmi:

### 1. Kamus Istilah Kunci (Glossary)

| Istilah | Penjelasan Konseptual | Mengapa Penting Diketahui? |
|:---|:---|:---|
| **Bootstrapping (`bootstrap/app.php`)** | Proses booting/inisialisasi sistem dari kondisi mati hingga aplikasi siap melayani request. **Bukan** Twitter Bootstrap CSS! Di Laravel 11, berkas ini menjadi pusat registrasi routing, middleware, dan exception handling. | Mencegah salah kaprah umum mahasiswa yang mengira folder ini adalah tempat mengatur tampilan antarmuka CSS. |
| **MVC (Model-View-Controller)** | Pola arsitektur perangkat lunak yang memisahkan logika data (**Model**), antarmuka tampilan pengguna (**View**), dan pengatur alur logika bisnis (**Controller**). | Standar de-facto industri web modern agar kode tidak menumpuk dalam satu file (*spaghetti code*). |
| **Environment Variables (`.env`)** | Berkas konfigurasi terisolasi untuk menyimpan parameter sensitif (kredensial database, API keys, mode debug) yang nilainya dinamis tergantung lingkungan server (lokal, staging, produksi). | Wajib dijaga kerahasiaannya dan dilarang di-push ke GitHub untuk mencegah kebocoran data (*data breach*). |
| **Composer & Autoloader** | Manajer dependensi resmi untuk bahasa PHP. Menggunakan standar PSR-4 (`vendor/autoload.php`) agar class dapat dipanggil otomatis tanpa perlu fungsi manual `require` atau `include`. | Mempermudah instalasi pustaka pihak ketiga dan manajemen paket secara rapi. |
| **Artisan CLI** | Antarmuka baris perintah bawaan Laravel yang menyediakan puluhan perintah otomasi (generator kode, migrasi database, clearing cache, dll.). | Meningkatkan kecepatan kerja (*developer productivity*) berkali-kali lipat dibanding membuat berkas manual. |
| **PDO (PHP Data Objects)** | Lapisan abstraksi akses database di PHP yang aman dan mendukung Prepared Statements secara native untuk mencegah celah keamanan SQL Injection. | Dasar komunikasi aman antara aplikasi Laravel dan server basis data MySQL. |
| **Feature Branching (Git)** | Praktik version control di mana setiap fitur atau tugas dikerjakan pada cabang (*branch*) terpisah dari branch utama (*main/master*). | Mencegah konflik kode dan mempermudah dosen/asisten memeriksa milestone tugas secara spesifik per latihan. |

---

### 2. Tautan Referensi Belajar Terpilih (Bahasa Indonesia & Resmi)

Bagi kamu yang ingin mendalami materi di luar jam praktikum, sangat disarankan mempelajari referensi terstruktur berikut:

#### 🇮🇩 Referensi Berbahasa Indonesia (Mudah Dipahami untuk Pemula)
1. **[Web Programming UNPAS (WPU) - Seri Tutorial Laravel](https://www.youtube.com/playlist?list=PLFIM0718LjIVU_b6F-pT2Aevy_pUe_r1c)**  
   *Panduan video paling komprehensif dan santai berbahasa Indonesia oleh Pak Sandhika Galih, membahas konsep MVC, routing, controller, hingga integrasi database dari nol.*
2. **[SantriKoding - Belajar Laravel Modern Step-by-Step](https://santrikoding.com/kategori/laravel-11)**  
   *Tutorial tekstual step-by-step berbahasa Indonesia dengan studi kasus nyata, potongan kode rapi, dan panduan konfigurasi versi terbaru.*
3. **[Petani Kode - Pengenalan Composer & Manajemen Dependensi PHP](https://www.petanikode.com/composer-php/)**  
   *Penjelasan konsep cara kerja Composer, instalasi paket, dan autoloader PHP secara visual dan lugas.*
4. **[Duniailkom - Konsep Dasar Pemrograman Berorientasi Objek & MVC](https://www.duniailkom.com/tutorial-php-oop-pengertian-konsep-mvc/)**  
   *Artikel mendalam tentang mengapa industri software beralih dari PHP Prosedural ke Object-Oriented Programming (OOP) dan MVC.*
5. **[Buku Pro Git (Edisi Terjemahan Resmi Bahasa Indonesia)](https://git-scm.com/book/id/v2)**  
   *Buku resmi Git berbahasa Indonesia, khususnya Bab 3 yang mengupas tuntas teknik Percabangan Git (Git Branching).*

#### 🌐 Referensi Resmi & Standar Global (Dokumentasi Utama)
1. **[Dokumentasi Resmi Laravel - Panduan Instalasi & Konfigurasi](https://laravel.com/docs/installation)**  
   *Dokumentasi resmi nomor satu untuk memeriksa arsitektur berkas, perintah Artisan, dan konfigurasi lingkungan.*
2. **[Dokumentasi Resmi Composer](https://getcomposer.org/doc/)**  
   *Panduan resmi instalasi, penggunaan `composer.json`, dan perintah dependensi.*
3. **[Laracasts - 30 Days to Learn Laravel](https://laracasts.com/series/30-days-to-learn-laravel-11)**  
   *Platform video pembelajaran standar emas dunia untuk ekosistem Laravel yang disajikan secara interaktif.*

---

*Dokumen ini adalah panduan belajar, bukan soal ujian. Jika menemui kendala selama pengerjaan,
screenshot pesan errornya dan tanyakan kepada dosen/asisten praktikum — itu bagian dari proses belajar!* 🚀
