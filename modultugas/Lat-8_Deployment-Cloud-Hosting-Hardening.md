# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 8
## Deployment ke Cloud Hosting, Integrasi Cloud Database, & Production Hardening
### Studi Kasus: Website Portofolio Mahasiswa (Peluncuran Publik & Uji Kelayakan Produksi)

---

> **Konteks Milestone Terakhir:**
> Selamat! Kamu telah menempuh perjalanan panjang dalam membangun aplikasi web modern:
> 1. **Frontend (FE-1 s/d FE-3):** Antarmuka modern, bersih, dan responsif menggunakan Tailwind CSS.
> 2. **Backend & REST API (BE-1a s/d BE-2b):** Model Eloquent, migrasi database, relasi tabel, dan endpoint RESTful API terstandarisasi.
> 3. **Integrasi Dinamis (INT-1 & INT-2):** Penarikan data *asynchronous* via Vanilla Fetch API, form kontak interaktif, serta panel manajemen admin CRUD yang aman berkat token Laravel Sanctum.
> 
> **Tantangan Puncak Milestone Ini (DEP-1):**
> Sebuah aplikasi secanggih apa pun tidak akan memiliki nilai nyata bagi klien, rekruter, atau dunia industri jika hanya berjalan di `http://127.0.0.1:8000` laptopmu!
> Di milestone pamungkas ini, kamu akan menerbitkan website portofoliomu ke internet publik (**Cloud Deployment**). Kamu akan mengonfigurasi server produksi, mengamankan kunci rahasia (*Environment Hardening*), menghubungkan **Remote Cloud Database**, mengompilasi aset antarmuka (*Asset Minification*), dan memastikan website dapat diakses dari seluruh dunia melalui protokol aman **HTTPS**!
>
> **Posisi Milestone ini dalam Roadmap:**
> ```
> FE-1 s/d FE-3 (Frontend Tailwind CSS) ✅
>          ↓
> BE-1a s/d BE-2b (Database, Eloquent, & RESTful API) ✅
>          ↓
> INT-1 (Integrasi Asynchronous Fetch API & DOM) ✅
>          ↓
> INT-2 (Panel Manajemen Admin CRUD & Autentikasi Sanctum) ✅
>          ↓
> DEP-1 (Cloud Deployment, Database Online, & Hardening) ← KAMU DI SINI (FINISH LINE 🏁)
> ```

---

## 📋 Tabel Metadata Tugas

| Atribut | Keterangan |
| :--- | :--- |
| **Kode Latihan** | **Latihan 8 (DEP-1)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-8_Deployment`** *(Korelasi Mutlak 1:1, case-sensitive)* |
| **Topik Utama** | Cloud Application Deployment (PaaS), Remote Cloud Database Integration, Production Environment Hardening (`APP_DEBUG=false`), Asset Bundling & Minification (`npm run build`), Proteksi Kebocoran Secret (`.env` Protection), dan Audit Kinerja Google Lighthouse |
| **Platform Deployment Rekomendasi** | **Railway / Render / Fly.io** (PaaS Backend) + **Supabase / Aiven / Neon** (Cloud Database) |
| **Output yang Dikumpulkan** | URL Website Portofolio aktif berprotokol HTTPS yang dapat diakses publik, backend REST API dan Cloud DB berfungsi normal, panel admin CRUD dapat login di production, berkas `.env` aman (merespons 403/404), dan seluruh kode ter-push di branch `Lat-8_Deployment` |
| **Prasyarat** | Telah menyelesaikan dan lulus Latihan 7 (Admin CRUD & Autentikasi Sanctum) |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan modul latihan ini, kamu diharapkan mampu:
1. Memahami arsitektur **Platform as a Service (PaaS)** dan perbedaan mendasar antara lingkungan **Pengembangan (*Local Development*)** vs **Produksi (*Live Production*)**.
2. Mengonfigurasi berkas eksekusi server produksi seperti `Procfile`, `railway.toml`, atau `render.yaml` untuk menjalankan web server Nginx/Apache dan PHP-FPM di cloud.
3. Mengonfigurasi variabel lingkungan produksi (*Environment Variables*) pada dashboard cloud hosting secara aman tanpa membocorkan file `.env` ke repositori GitHub.
4. Menjalankan proses migrasi tabel database dan pengisian seeder di server cloud remote (`php artisan migrate --force --seed`).
5. Mengompilasi dan mengompresi aset antarmuka frontend menggunakan Vite (`npm run build`) untuk meminimalkan ukuran transfer data (*bundle minification*).
6. Menerapkan langkah **Production Hardening**: mematikan mode debug (`APP_DEBUG=false`), mengunci proteksi file sensitif (`.env` menghasilkan HTTP 403/404), dan mengamankan konfigurasi CORS.
7. Melakukan audit komprehensif menggunakan **Google Lighthouse** untuk memverifikasi performa, aksesibilitas, best practice keamanan, dan keramahan SEO.

---

## 📚 Referensi Belajar Terkurasi

| Prioritas | Topik / Judul Artikel | Tautan Rujukan | Bahasa |
| :---: | :--- | :--- | :---: |
| ⭐ Utama | Dokumentasi Resmi: Laravel Deployment Guide | https://laravel.com/docs/deployment | EN |
| ⭐ Utama | Panduan Resmi Deployment Laravel di Railway | https://docs.railway.com/guides/laravel | EN |
| ⭐ Utama | Panduan Resmi Deployment Laravel di Render | https://render.com/docs/deploy-php-laravel | EN |
| 📖 Video | WPU (Sandhika Galih): Cara Deploy Web Laravel ke Cloud Hosting Gratis | https://www.youtube.com/watch?v=kYJv8y6zQ8w | 🇮🇩 ID |
| 📖 Bacaan | SantriKoding: Panduan Deploy Laravel 11 ke Cloud Server | https://santrikoding.com/tutorial-laravel-11-deployment | 🇮🇩 ID |

---

## 🛠️ DUAL-TRACK LANGKAH PENGERJAAN

Kamu dapat memilih penyedia cloud hosting gratis yang paling sesuai dengan preferensi timmu:
* **Jalur A: Deployment Menggunakan Railway (Sangat Cepat & Otomatis):** Terintegrasi langsung dengan GitHub, mendukung Nixpacks builder otomatis, dan konfigurasi database satu klik.
* **Jalur B: Deployment Menggunakan Render (Stabil & Fleksibel):** Menyediakan Web Service gratis dengan konfigurasi `render.yaml` atau build script kustom.

---

### JALUR UTAMA: LANGKAH DEMI LANGKAH DEPLOYMENT

#### Langkah 1: Persiapan Repositori & Branch Resmi Latihan 8

Pastikan repositori lokal berpindah ke branch resmi `Lat-8_Deployment`:

```powershell
# 1. Pastikan berada di direktori proyek portofolio
cd d:\OneDrive\Documents\Ngajar\Materi\P.Web\P.Web2\portfolio-laravel

# 2. Buat dan checkout ke branch resmi Latihan 8
git checkout -b Lat-8_Deployment
```

---

#### Langkah 2: Kompilasi Aset Frontend untuk Produksi (`npm run build`)

Di komputer lokal saat pengembangan, kita biasa menjalankan `npm run dev` yang memuat Hot Module Replacement (HMR). Namun di server produksi, browser pengguna membutuhkan berkas CSS dan JavaScript yang sudah **terkompresi dan terminifikasi (*bundled assets*)**.

Jalankan perintah build pada terminal:

```powershell
npm run build
```

Perintah ini akan membaca `tailwind.config.js` dan `vite.config.js`, membuang seluruh class CSS yang tidak terpakai (*tree-shaking*), lalu menyimpan berkas manifest siap pakai di dalam folder:
```
public/build/
├── assets/
│   ├── app-[hash].css
│   └── app-[hash].js
└── manifest.json
```

> [!IMPORTANT]
> Pastikan folder `public/build/` **ikut ter-commit ke Git** jika layanan cloud hosting yang kamu pilih tidak menjalankan proses `npm run build` otomatis saat proses deployment! Periksa berkas `.gitignore`: pastikan `/public/build` **TIDAK** ada di dalam `.gitignore` (atau hapus tanda centang abaikan untuk folder build).

---

#### Langkah 3: Menyiapkan Konfigurasi Web Server Produksi (`Procfile` / Nginx)

Layanan cloud modern seperti Railway dan Render membutuhkan instruksi mengenai server web apa yang digunakan untuk melayani request HTTP ke folder `public/index.php`.

Buat berkas bernama **`Procfile`** (tanpa ekstensi file) di direktori utama (*root*) proyekmu:

```procfile
web: heroku-php-apache2 public/
```
*(Atau jika menggunakan Nixpacks / PHP-Nginx di Railway/Render, web server akan otomatis mendeteksi document root pada folder `public/`).*

Untuk pengguna Railway yang memanfaatkan Nixpacks, kamu dapat membuat berkas **`nixpacks.toml`** di root folder untuk mengunci perintah build dan rilis:

```toml
[phases.setup]
nixPkgs = ['php83', 'php83Extensions.pdo_mysql', 'php83Extensions.mbstring', 'composer', 'nodejs_20']

[phases.build]
cmds = [
    'composer install --no-dev --optimize-autoloader',
    'npm install',
    'npm run build'
]

[start]
cmd = 'php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan serve --host=0.0.0.0 --port=$PORT'
```

---

#### Langkah 4: Menyiapkan Remote Cloud Database (Supabase / Aiven / Railway)

Pastikan kamu telah memiliki instance database MySQL atau PostgreSQL aktif di cloud (misalnya di Supabase, Aiven, atau Railway). Catat 6 parameter kredensial berikut:

```env
DB_CONNECTION=mysql (atau pgsql)
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com (atau host cloud db kamu)
DB_PORT=6543 (atau 3306)
DB_DATABASE=postgres (atau nama db kamu)
DB_USERNAME=postgres.username
DB_PASSWORD=rahasia_password_kamu
```

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Kesiapan Build Lokal & Database Cloud
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Aset Produksi | Periksa folder `public/build/assets/` | Berkas `app-[hash].css` dan `app-[hash].js` ada | Jalankan `npm run build` |
> | 2 | Koneksi Cloud DB | Jalankan: `php artisan migrate:status` | Seluruh migrasi terbaca dan terhubung ke Cloud DB | Periksa variabel DB di berkas `.env` lokal |
> | 3 | Berkas `.env` Aman | Ketik di terminal: `git status` | Berkas `.env` TIDAK muncul di daftar commit | Pastikan `.env` terdaftar di dalam `.gitignore` |
>
> ⛔ **JANGAN PERNAH MELAKUKAN PUSH JIKA BERKAS .ENV MUNCUL DI PERINTAH GIT STATUS!**

---

#### Langkah 5: Deployment ke Platform Cloud (Panduan Railway)

1. Buka situs **[https://railway.com](https://railway.com)** dan login menggunakan akun GitHub kalian.
2. Klik tombol **"+ New Project"** ➜ Pilih **"Deploy from GitHub repo"**.
3. Pilih repositori portofolio kalian, lalu pilih branch: **`Lat-8_Deployment`**.
4. Masuk ke tab **Variables** pada service Railway kalian. Tambahkan variabel lingkungan produksi berikut secara manual satu per satu:

| Nama Variabel Lingkungan | Nilai yang Harus Diisi | Keterangan Penting |
| :--- | :--- | :--- |
| **`APP_NAME`** | `Portofolio Mahasiswa` | Nama aplikasi |
| **`APP_ENV`** | `production` | **Wajib production!** |
| **`APP_DEBUG`** | `false` | **Wajib false! Mencegah kebocoran stack trace error** |
| **`APP_KEY`** | `base64:xxx...` | Salin nilai `APP_KEY` dari file `.env` lokal kalian |
| **`APP_URL`** | `https://[nama-proyek].up.railway.app` | URL domain yang disediakan oleh Railway |
| **`DB_CONNECTION`** | `mysql` (atau `pgsql`) | Driver database yang digunakan |
| **`DB_HOST`** | `[host_cloud_database]` | Alamat host remote database |
| **`DB_PORT`** | `3306` (atau `6543`) | Port remote database |
| **`DB_DATABASE`** | `[nama_database_cloud]` | Nama database remote |
| **`DB_USERNAME`** | `[username_cloud_database]` | Username database |
| **`DB_PASSWORD`** | `[password_cloud_database]` | Password database |
| **`SESSION_DRIVER`** | `file` (atau `database`) | Driver sesi |
| **`LOG_CHANNEL`** | `stderr` | Menampilkan log error ke dashboard cloud |

5. Masuk ke tab **Settings** ➜ Cari bagian **Networking** ➜ Klik **"Generate Domain"** untuk mendapatkan alamat URL publik berprotokol HTTPS (contoh: `https://portofolio-kamu.up.railway.app`).

---

#### Langkah 6: Eksekusi Migrasi & Seeder di Server Produksi

Setelah deployment selesai dan status service menunjukkan 🟢 **Active / Success**, jalankan perintah migrasi dan seeder di server cloud:

* **Cara A (Melalui Railway CLI / Web Console):**
  Buka tab **View Logs** atau klik tombol **Console**, lalu jalankan perintah:
  ```powershell
  php artisan migrate --force --seed
  ```
  *(Bendera `--force` wajib disertakan karena Laravel secara default menolak menjalankan migrasi di lingkungan `production` tanpa konfirmasi).*

* **Cara B (Otomatis via Deploy Command):**
  Tambahkan perintah `php artisan migrate --force --seed` pada script startup atau `release command` di dashboard hosting.

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Akses Live Website & Fungsionalitas REST API
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Akses URL Live | Buka `https://[nama-proyek].up.railway.app` di browser | Halaman beranda terbuka sempurna dengan protokol HTTPS hijau 🔒 | Periksa log build pada tab Deployments |
> | 2 | Rendering Fetch API | Periksa bagian kartu proyek dan keahlian di web live | Data proyek dan skill ter-render dinamis dari database cloud | Buka DevTools (F12) ➜ Cek tab Console & Network |
> | 3 | Form Kontak Live | Kirim pesan melalui form kontak di website live | Toast hijau sukses muncul, data tersimpan di tabel `messages` | Cek variabel koneksi `DB_*` di dashboard Railway |
> | 4 | Login Admin Live | Buka `https://[nama-proyek].../admin/login` dengan akun seeder | Berhasil masuk ke Dashboard Admin dan tabel proyek terbaca | Jalankan `php artisan db:seed --force` di console |
>
> ⛔ **JANGAN LANJUTKAN JIKA WEBSITE LIVE MASIH MENAMPILKAN PESAN ERROR 500 ATAU TAMPILAN RUSAK TANPA CSS!**

---

#### Langkah 7: Production Hardening (Audit Keamanan & Pencegahan Kebocoran Secret)

Sebelum tugas dikumpulkan, kamu wajib melakukan audit keamanan untuk memastikan servermu kebal terhadap eksploitasi peretas pemula:

##### 1. Uji Kebocoran File `.env` (Wajib Status 403 atau 404!)
Buka browser dan ketik alamat:
```
https://[nama-proyek-kamu].up.railway.app/.env
```
* **Indikator Lolos (Lampu Hijau 🟢):** Browser menampilkan halaman **`403 Forbidden`** atau **`404 Not Found`**.
* **Indikator Bahaya (Lampu Merah 🔴):** Browser mengunduh file `.env` atau menampilkan teks isi file konfigurasi. Jika ini terjadi, kunci brankas databasemu bocor ke publik!
  * **Solusi Perbaikan:** Pastikan *document root* web server mengarah tepat ke folder `public/`, **bukan** ke root folder aplikasi!

##### 2. Uji Kebocoran Stack Trace Debug (`APP_DEBUG=false`)
Akses halaman sembarang yang sengaja tidak ada, misal: `https://[nama-proyek].../rute-palsu-123`.
* **Indikator Lolos 🟢:** Muncul halaman error 404 standar yang bersih tanpa menampilkan baris kode internal PHP.
* **Indikator Bahaya 🔴:** Muncul halaman error debug Laravel (Ignition) yang memuat versi PHP, path direktori server, dan variabel sistem. Pastikan variabel `APP_DEBUG` disetel ke `false` di dashboard hosting!

##### 3. Pengaturan CORS Produksi
Buka berkas `config/cors.php`, pastikan pada lingkungan produksi konfigurasi `allowed_origins` tidak menggunakan tanda bintang bebas (`*`), melainkan mengarah ke domain aplikasimu sendiri.

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Audit Keamanan & Audit Google Lighthouse
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Uji URL `.env` | Akses `https://[URL-LIVE]/.env` di tab penyamaran (*Incognito*) | Menghasilkan status HTTP `403 Forbidden` atau `404 Not Found` | Arahkan Document Root hosting ke folder `public/` |
> | 2 | Mode Debug Off | Akses URL salah: `https://[URL-LIVE]/test-error-404` | Tampil halaman 404 bersih tanpa rincian stack trace internal | Pastikan `APP_DEBUG=false` di Environment Variables |
> | 3 | Audit Google Lighthouse | Buka DevTools (`F12`) ➜ Tab **Lighthouse** ➜ Pilih **Mobile** ➜ Klik **Analyze page load** | Skor Performance $\ge 85$, Accessibility $\ge 90$, Best Practices $\ge 90$ | Kompres gambar yang terlalu besar, pastikan meta viewport ada |
>
> ⛔ **JANGAN MENGUMPULKAN TUGAS JIKA FILE .ENV MASIH DAPAT DIUNDUH BEBAS DARI INTERNET!**

---

## 📸 BUKTI PENGERJAAN VISUAL

Sebagai lampiran bukti pengerjaan mandiri pada berkas `README.md` dan Laporan, sertakan 4 tangkapan layar (*screenshot*) tajam:

1. **Screenshot 1: Website Live Berjalan Normal (HTTPS):**  
   Tangkapan layar halaman utama website portofolio di browser yang memperlihatkan bilah alamat lengkap dengan ikon gembok aman **HTTPS** (`https://...`).
2. **Screenshot 2: Dashboard Layanan Cloud Hosting:**  
   Tangkapan layar dashboard penyedia hosting (Railway / Render) yang memperlihatkan status service 🟢 **Active / Deployed**, nama branch `Lat-8_Deployment`, dan domain publik yang aktif.
3. **Screenshot 3: Pengujian Keamanan URL `.env` (403/404):**  
   Tangkapan layar browser saat mengakses `[URL-LIVE]/.env` yang membuktikan akses ditolak (`403 Forbidden` atau `404 Not Found`).
4. **Screenshot 4: Hasil Skor Audit Google Lighthouse:**  
   Tangkapan layar ringkasan skor Lighthouse di Chrome DevTools (Performance, Accessibility, Best Practices, SEO).

---

## 🧪 HOLISTIC END-TO-END SANITY TEST (PENGUJIAN INTEGRASI KESELURUHAN)

Lakukan audit pra-terbang 5 menit sebelum pengumpulan tugas:

```powershell
# 1. Pastikan status Git bersih dan tidak ada file lokal yang tertinggal
git status

# 2. Uji respon API live menggunakan cURL / PowerShell
curl -I https://[nama-proyek-kamu].up.railway.app/api/projects
# Pastikan header mengembalikan: HTTP/2 200 (atau HTTP/1.1 200 OK)

# 3. Uji proteksi file .env via CLI
curl -I https://[nama-proyek-kamu].up.railway.app/.env
# Pastikan header mengembalikan: HTTP 403 Forbidden atau HTTP 404 Not Found!

# 4. Uji tampilan di Smartphone Asli
# Buka URL live dari browser ponsel (Chrome/Safari di Android/iPhone).
# Pastikan tidak ada elemen yang terpotong dan tombol menu navigasi bekerja mulus.
```

---

## 🚀 ATURAN PENGUMPULAN KE SPREADSHEET & FORMAT BRANCH GIT

1. **Komitmen Git (Commit & Push):**
   ```powershell
   git add .
   git commit -m "feat(deployment): konfigurasi production cloud hosting, bundling vite, database seeder live, dan hardening env"
   git push origin Lat-8_Deployment
   ```
2. **Kesesuaian Nama Branch & Tab Spreadsheet:**  
   Wajib menggunakan branch **`Lat-8_Deployment`** (persis sama dengan nama tab spreadsheet kelas).
3. **Format Pengisian di Google Spreadsheet:**  
   Kunjungi tab **`Lat-8_Deployment`** pada Spreadsheet kelas, lalu isi:
   * **Kolom Link Branch Repositori:**  
     `https://github.com/[username-kamu]/[nama-repo]/tree/Lat-8_Deployment`
   * **Kolom URL Live Website:**  
     `https://[nama-proyek-kamu].up.railway.app`

---

## 🔍 PANDUAN AKSESIBILITAS PENGUJI (DOSEN & ASISTEN)

Agar Dosen dan Asisten Praktikum dapat langsung menguji website live kamu tanpa hambatan:
1. **Wajib Cantumkan URL Live & Akun Demo di Bagian Teratas `README.md`:**  
   Buka berkas `README.md` di branch `Lat-8_Deployment`, dan pastikan terdapat blok informasi pengujian berikut di paling atas:
   ```markdown
   # 🌐 Website Portofolio Mahasiswa (Live Production)
   * **URL Website Live :** https://portofolio-budi.up.railway.app
   * **Status Hosting   :** 🟢 Online & Terenkripsi HTTPS

   ## 🔑 Kredensial Akun Demo Pengujian Admin (Latihan 8)
   * **URL Login Admin  :** https://portofolio-budi.up.railway.app/admin/login
   * **Email Admin      :** admin@demo.com
   * **Kata Sandi       :** password123
   ```
2. **Bebas Login Wall di Landing Page Publik:**  
   Halaman beranda (`/`) wajib terbuka untuk umum tanpa memaksa penguji untuk login terlebih dahulu.
3. **Ketersediaan Data Proyek & Skill di Cloud DB:**  
   Pastikan data seeder telah aktif di remote database, sehingga kartu proyek dan keahlian langsung tampil saat URL live dibuka.

---

## ✅ CHECKLIST EVALUASI MANDIRI

### A. Komponen Inti Wajib (Total = 100 Poin)

| No | Komponen Evaluasi Inti (Wajib) | Kondisi Ideal Kelulusan | Poin | Ceklis |
|:--:|:---|:---|:---:|:---:|
| 1  | **Branch Sesuai Standar** | Berada di branch `Lat-8_Deployment`, repositori public | 10 | [ ] |
| 2  | **Akses URL Live HTTPS** | Website aktif di cloud (Railway/Render) dengan protokol HTTPS tanpa error 500 | 20 | [ ] |
| 3  | **Integrasi Remote Cloud DB** | Data proyek dan skill berhasil ditarik dari Cloud Database (Supabase/Aiven) | 15 | [ ] |
| 4  | **Kompilasi Aset Produksi** | Aset CSS & JS terkompresi dengan baik via Vite (`npm run build`), tampilan rapi | 10 | [ ] |
| 5  | **Form Kontak Live Berfungsi** | Mengirim pesan di web live menghasilkan respons `201` dan masuk ke Cloud DB | 15 | [ ] |
| 6  | **Login Admin Live Berfungsi** | Halaman `/admin/login` dapat diakses dan berhasil login ke Dashboard CRUD | 10 | [ ] |
| 7  | **Hardening Proteksi Secret** | Akses `[URL]/.env` berstatus 403/404, file `.env` tidak ada di repositori GitHub | 10 | [ ] |
| 8  | **README.md Lengkap & Akun Demo** | Mencantumkan URL live dan tabel akun demo testing aktif di bagian paling atas | 10 | [ ] |
| | | **TOTAL KOMPONEN INTI WAJIB** | **100** | |

### B. Komponen Nilai Tambah / Poin Plus (Bonus Hingga +15 Poin)

| No | Fitur Nilai Tambah (Opsional) | Kriteria Implementasi Standar Industri | Poin Bonus | Ceklis |
|:--:|:---|:---|:---:|:---:|
| **+1** | **Skor Google Lighthouse Unggul** | Meraih skor audit Google Lighthouse Performance $\ge 90$ pada mode mobile. | **+5 Poin** | [ ] |
| **+2** | **Custom Domain Pribadi (TLD)** | Menggunakan domain kustom milik sendiri (contoh: `.my.id`, `.tech`, atau `.com`) yang terhubung SSL. | **+5 Poin** | [ ] |
| **+3** | **Automated CI/CD Pipeline** | Mengonfigurasi GitHub Actions (`.github/workflows/deploy.yml`) untuk proses auto-test & build saat push. | **+5 Poin** | [ ] |
| | | **TOTAL MAKSIMUM POIN BONUS** | **+15 Poin** | |

---

## 🔬 BEDAH TEKNIS

### 1. Mengapa `APP_DEBUG=false` Mutlak Wajib di Lingkungan Produksi?
Saat `APP_DEBUG=true`, jika terjadi kesalahan pada aplikasi (misalnya kueri database gagal atau tabel tidak ditemukan), Laravel akan menampilkan halaman error interaktif yang sangat mendalam (*Ignition*).  
Di lingkungan lokal, ini sangat membantu programmer. Namun di server produksi publik, halaman ini adalah **tambang emas bagi peretas**. Halaman debug membocorkan:
* Nama database, username database, dan host server.
* Versi PHP, versi Laravel, dan sistem operasi server.
* Seluruh variabel lingkungan (termasuk `APP_KEY`, API key, dan password rahasia).
Dengan menyetel `APP_DEBUG=false`, Laravel hanya akan menampilkan pesan ramah: *"500 Server Error"*, sementara rincian galat teknis aman tersimpan di berkas log internal server (`storage/logs/laravel.log`).

### 2. Bagaimana Web Server Mengamankan Berkas `.env`?
Pada arsitektur hosting standar, berkas `.env` terletak satu tingkat di atas direktori publik:
```
/var/www/html/
├── .env              <-- Berkas Rahasia Brankas
├── app/
├── database/
└── public/           <-- Document Root Web Server (Nginx / Apache)
    └── index.php
```
Jika web server dikonfigurasi dengan benar di mana **Document Root** diarahkan langsung ke folder `public/`, maka pengguna dari internet **secara fisik tidak akan pernah bisa mengakses berkas `.env`** karena berkas tersebut berada di luar jangkauan pembacaan web server (*outside web root*).

### 3. Keuntungan Asset Bundling & Minification (Vite Build)
Saat pengembangan, berkas CSS kita bisa memuat ribuan baris aturan dengan banyak spasi, baris baru, dan komentar pengembang (berukuran megabytes).  
Perintah `npm run build` melakukan proses:
1. **Minification:** Menghapus seluruh spasi, enter, dan memperpendek nama variabel.
2. **Purging / Tree-Shaking:** Memindai file Blade/HTML kita dan membuang 95% class Tailwind yang tidak pernah kita panggil.
Hasilnya, ukuran berkas CSS berkurang drastis dari yang semula $> 3\text{ MB}$ menjadi hanya sekitar $\approx 15\text{ KB}$! Hal ini membuat waktu *loading* website di smartphone pengguna menjadi sangat cepat dan hemat kuota data.

---

## 📚 GLOSARIUM

1. **PaaS (Platform as a Service):** Layanan komputasi awan yang menyediakan lingkungan siap pakai (server, runtime bahasa, database, jaringan) sehingga pengembang dapat meluncurkan aplikasi web tanpa harus mengelola sistem operasi server secara manual.
2. **Document Root:** Direktori fisik pada server yang ditentukan sebagai titik awal pembacaan berkas web yang dapat diakses oleh publik (pada Laravel, wajib mengarah ke folder `public/`).
3. **Minification:** Proses penghapusan karakter yang tidak diperlukan dari kode sumber (seperti spasi, jeda baris, komentar) tanpa mengubah fungsionalitasnya untuk memperkecil ukuran berkas transfer.
4. **Tree-Shaking:** Istilah dalam kompilasi JavaScript/CSS modern untuk proses membuang kode atau class yang tidak pernah dipanggil di dalam proyek agar ukuran bundle akhir menjadi sekecil mungkin.
5. **SSL/TLS (Secure Sockets Layer):** Protokol kriptografi yang mengenkripsi jalur komunikasi antara browser pengguna dan web server, ditandai dengan awalan `https://` dan ikon gembok aman.
6. **Hardening (Pengerasan Sistem):** Serangkaian tindakan pengamanan teknis untuk mengurangi celah kerentanan sistem dengan mematikan fitur yang tidak diperlukan, mengunci izin berkas, dan membatasi akses publik.
7. **Google Lighthouse:** Alat audit otomatis sumber terbuka dari Google untuk mengukur kualitas teknis halaman web berdasarkan metrik performa, aksesibilitas, kepatuhan standar industri (*best practices*), dan optimasi mesin pencari (*SEO*).
