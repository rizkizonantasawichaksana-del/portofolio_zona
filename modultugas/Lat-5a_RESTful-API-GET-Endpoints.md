# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 5A
## Merancang & Membangun RESTful API — GET Endpoints Portofolio Publik
### Studi Kasus: Website Portofolio Mahasiswa

---

> **Konteks Milestone:**
> Di milestone sebelumnya (**BE-1b**), kamu telah berhasil merancang skema 7 tabel database, membuat model
> Eloquent berelasi, dan mengisi data uji menggunakan Seeder. Datamu kini sudah tersimpan rapi di MySQL.
>
> **Masalah baru:** Bagaimana halaman frontend portofoliomu (Tailwind dari Latihan 3) bisa *membaca* data
> dari database Laravel yang berjalan sebagai server terpisah? Jawabannya adalah **RESTful API**.
>
> **Posisi Milestone ini:**
> ```
> FE-1 s/d FE-3 (Frontend Tailwind) ✅
>          ↓
> BE-1a (Setup Laravel & DB) ✅
>          ↓
> BE-1b (Migration, Model & Seeder) ✅
>          ↓
> BE-2a (RESTful API — GET Endpoints) ← KAMU DI SINI
>          ↓
> BE-2b (RESTful API — POST & Validasi) → INT-1 (Integrasi Fetch Frontend)
> ```

---

| Info Tugas | Keterangan |
| :--- | :--- |
| **Kode Latihan** | **Latihan 5a (BE-2a)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-5a_RestAPI_GET`** |
| **Topik Utama** | RESTful API Architecture, Routing API, API Resource Controller, JSON Response, Postman Testing |
| **Framework & Database** | **Laravel 10 / 11 + MySQL** (PHP 8.2 s/d 8.4) |
| **Output yang Dikumpulkan** | 5 endpoint GET API aktif (`/api/profile`, `/api/skills`, `/api/projects`, `/api/experiences`, `/api/certificates`) yang mengembalikan respons JSON terstruktur, diuji menggunakan Postman/Thunder Client, di branch `Lat-5a_RestAPI_GET` |
| **Prasyarat** | Telah menyelesaikan dan lulus Latihan 4b (tabel & data seeder sudah ada di database) |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan milestone ini, kamu diharapkan mampu:
1. Menjelaskan konsep dan prinsip arsitektur **RESTful API** (REST Constraints & HTTP Methods).
2. Mengaktifkan dan mengkonfigurasi routing API pada **Laravel 10** maupun **Laravel 11** (Slim Skeleton).
3. Membuat **API Resource Controller** yang terorganisir dan mengikuti konvensi standar Laravel.
4. Mendefinisikan **JSON Response** yang konsisten dan terstruktur menggunakan `JsonResponse` dan `ApiResource` Laravel.
5. Menguji setiap endpoint API menggunakan **Postman**, **Thunder Client**, atau **Bruno** sebelum diintegrasikan ke frontend.
6. Memahami perbedaan antara **eager loading** (`with()`) vs **lazy loading** dan dampaknya pada performa API.

---

## 📚 REFERENSI BELAJAR

| Prioritas | Judul Artikel | Tautan | Bahasa |
| :---: | :--- | :--- | :---: |
| ⭐ Utama | Dokumentasi Resmi: Laravel Routing (API Routes) | https://laravel.com/docs/routing | EN |
| ⭐ Utama | Dokumentasi Resmi: Laravel Controllers | https://laravel.com/docs/controllers | EN |
| ⭐ Utama | Dokumentasi Resmi: Laravel Eloquent API Resources | https://laravel.com/docs/eloquent-resources | EN |
| 📖 Bacaan | Apa Itu REST API dan Cara Kerjanya (Niagahoster) | https://www.niagahoster.co.id/blog/rest-api/ | 🇮🇩 ID |
| 📖 Bacaan | Tutorial Membuat REST API Laravel 11 dari Nol | https://santrikoding.com/tutorial-laravel-11-rest-api | 🇮🇩 ID |
| 🔧 Tools | Download Postman API Platform | https://www.postman.com/downloads/ | EN |
| 🔧 Tools | Thunder Client (ekstensi VS Code — ringan & cepat) | https://marketplace.visualstudio.com/items?itemName=rangav.vscode-thunder-client | EN |

---

## BAGIAN A: FONDASI KONSEP — APA ITU RESTful API?

Sebelum menulis satu baris kode pun, kita perlu membangun pemahaman konseptual yang kokoh.

### 1. Analogi Sederhana: Restoran vs REST API

Bayangkan sebuah restoran:
- **Pelanggan** (browser/frontend) = Klien yang membuat permintaan.
- **Waiter/Pelayan** (API) = Perantara yang menerima dan menyampaikan permintaan.
- **Dapur** (database/backend) = Tempat data sebenarnya diproses dan diambil.
- **Menu** (Dokumentasi API) = Daftar apa saja yang bisa dipesan beserta format pesanannya.

Pelanggan **tidak bisa langsung masuk dapur**. Semua harus melalui waiter dengan **format permintaan yang terstandarisasi (HTTP Request)**. Itulah inti REST API.

---

### 2. Prinsip Dasar REST (*Representational State Transfer*)

REST bukan sebuah library atau framework — ini adalah **gaya arsitektur** (*architectural style*) yang mendefinisikan seperangkat batasan (*constraints*) untuk membangun layanan web yang skalabel:

| Prinsip REST | Penjelasan | Contoh Konkret |
|:---|:---|:---|
| **Client-Server** | Frontend (klien) dan backend (server) berjalan terpisah dan saling berkomunikasi lewat jaringan. | Frontend Tailwind di `localhost:3000`, Backend Laravel di `localhost:8000`. |
| **Stateless** | Setiap request dari klien harus bersifat mandiri — server tidak menyimpan informasi *state* tentang sesi klien sebelumnya. | Setiap request wajib membawa informasi identitasnya sendiri (misal: token autentikasi di header). |
| **Uniform Interface** | Semua endpoint harus konsisten mengikuti konvensi HTTP standar (penggunaan verb & URI yang bermakna). | `GET /api/projects` untuk baca data, bukan `GET /api/getSemuaProyek`. |
| **Resource-Based** | Setiap "benda" di dalam sistem (profil, skill, proyek) diperlakukan sebagai **Resource** yang diidentifikasi oleh URI unik. | `/api/projects/1` = resource Proyek dengan ID ke-1. |
| **Layered System** | Klien tidak perlu tahu apakah server menggunakan CDN, load balancer, atau cache di antaranya. | Frontend cukup tahu alamat API, tidak perlu tahu apakah ada Redis cache di belakangnya. |

---

### 3. HTTP Verbs: Peta Perintah Standar REST

Ini adalah "kosakata" utama yang digunakan oleh klien untuk berkomunikasi dengan server API:

```
+----------+----------------------------------+----------------------------+-------------------+
| HTTP     | Fungsi CRUD                      | Contoh URI                 | Response Sukses   |
| Method   |                                  |                            | (HTTP Status)     |
+----------+----------------------------------+----------------------------+-------------------+
| GET      | READ: Membaca / mengambil data   | GET /api/projects          | 200 OK            |
|          |                                  | GET /api/projects/1        | 200 OK / 404      |
+----------+----------------------------------+----------------------------+-------------------+
| POST     | CREATE: Membuat data baru        | POST /api/messages         | 201 Created       |
+----------+----------------------------------+----------------------------+-------------------+
| PUT      | UPDATE: Memperbarui SELURUH data | PUT /api/projects/1        | 200 OK            |
+----------+----------------------------------+----------------------------+-------------------+
| PATCH    | UPDATE: Memperbarui SEBAGIAN data| PATCH /api/projects/1      | 200 OK            |
+----------+----------------------------------+----------------------------+-------------------+
| DELETE   | DELETE: Menghapus data           | DELETE /api/projects/1     | 200 OK / 204      |
+----------+----------------------------------+----------------------------+-------------------+
```

> [!NOTE]
> **Fokus Latihan 5a ini:** Kita hanya akan mengimplementasikan **HTTP GET** untuk menyajikan data portofolio
> secara publik. Latihan 5b akan mengeksplorasi POST untuk form pesan kontak beserta validasinya.

---

### 4. Anatomi Respons JSON yang Baik (Standar Industri)

Respons JSON yang buruk (tidak konsisten) adalah penyebab utama bug di sisi frontend saat integrasi. Respons yang baik selalu memiliki struktur "amplop" (*envelope*) yang dapat diprediksi:

#### ✅ Format Respons BENAR (Standar Industri):
```json
{
  "status": "success",
  "message": "Data profil berhasil diambil.",
  "data": {
    "id": 1,
    "name": "Aji Bagus Dewantara",
    "title": "Full-Stack Web Developer",
    "email": "aji@example.com",
    "bio": "Mahasiswa S1 Teknik Informatika yang antusias membangun solusi digital.",
    "github_url": "https://github.com/ajibagus",
    "linkedin_url": "https://linkedin.com/in/ajibagus"
  }
}
```

#### ❌ Format Respons BURUK (Langsung melempar raw data):
```json
{
  "id": 1,
  "name": "Aji Bagus Dewantara",
  "title": "Full-Stack Web Developer",
  "created_at": "2026-01-01T00:00:00.000000Z",
  "updated_at": "2026-01-01T00:00:00.000000Z",
  "deleted_at": null
}
```

**Masalah format BURUK:**
- Frontend tidak bisa membedakan apakah request berhasil atau gagal.
- Field sensitif seperti `created_at` dan `deleted_at` terekspos tidak perlu.
- Tidak ada `message` yang bisa ditampilkan ke pengguna akhir.

---

### 5. Konvensi Penamaan URL Endpoint REST (URI Naming Convention)

Ini adalah sumber perbedaan developer junior vs senior yang paling mudah dideteksi. Penamaan URI yang buruk mencerminkan ketidakpahaman terhadap arsitektur REST.

```
+-----------------------------------------------------------------------+------------------------------------------+
| ❌ NAMA ENDPOINT YANG SALAH (Anti-Pattern)                           | ✅ NAMA ENDPOINT YANG BENAR (RESTful)    |
+-----------------------------------------------------------------------+------------------------------------------+
| GET /api/getSemuaProyek                                               | GET /api/projects                        |
| GET /api/ambilDataProfil                                              | GET /api/profile                         |
| POST /api/tambahProyek                                                | POST /api/projects                       |
| PUT /api/updateProyek/1                                               | PUT /api/projects/1                      |
| DELETE /api/hapusProyek?id=1                                          | DELETE /api/projects/1                   |
| GET /api/projects/getAllFeatured                                       | GET /api/projects?featured=true          |
| GET /api/projectsBySkillId/3                                          | GET /api/projects?skill_id=3             |
+-----------------------------------------------------------------------+------------------------------------------+
```

**Aturan Penamaan URI REST yang Wajib Diikuti:**

| Aturan | Penjelasan | Contoh |
|:---|:---|:---|
| **Gunakan kata benda (noun), BUKAN kata kerja (verb)** | Aksi sudah diwakili oleh HTTP Method (`GET`, `POST`, dll.) | ✅ `/api/projects`, ❌ `/api/getProjects` |
| **Gunakan bentuk jamak (plural)** untuk resource koleksi | Mencerminkan bahwa endpoint mengembalikan kumpulan data | ✅ `/api/skills`, ❌ `/api/skill` |
| **Gunakan huruf kecil (lowercase) semua** | Konvensi standar, URL bersifat case-sensitive di sebagian server | ✅ `/api/projects`, ❌ `/api/Projects` |
| **Gunakan tanda hubung (`-`) bukan garis bawah (`_`)** | Lebih mudah dibaca dan diindeks mesin pencari | ✅ `/api/project-details`, ❌ `/api/project_details` |
| **Gunakan query parameter untuk filter/sort/search** | Bukan bagian dari path, melainkan parameter opsional | ✅ `/api/projects?featured=true&sort=latest` |
| **Resource bersarang (nested) untuk relasi** | Mencerminkan hirarki relasi data secara natural | ✅ `/api/projects/1/skills` (skill dari proyek 1) |

---

### 6. REST vs Non-REST (SOAP, GraphQL, gRPC) — Konteks & Kapan Memilihnya

Sebagai developer, kamu harus tahu mengapa sering ada perdebatan tentang pilihan teknologi API:

| Teknologi | Paradigma | Keunggulan | Kelemahan | Kapan Digunakan |
|:---|:---|:---|:---|:---|
| **REST** (kita pakai ini) | Resource-based, HTTP standar | Sederhana, universal, mudah di-debug di browser/Postman | Over-fetching (data terlalu banyak) atau under-fetching (harus request berkali-kali) | Sebagian besar aplikasi web & mobile modern |
| **GraphQL** | Query-based, satu endpoint | Klien menentukan persis data apa yang dibutuhkan — tidak lebih, tidak kurang | Kurva belajar lebih tinggi, caching lebih rumit | Aplikasi dengan kebutuhan data yang sangat fleksibel dan kompleks (Facebook, GitHub API v4) |
| **gRPC** | Procedure-based, Protocol Buffers | Sangat cepat (binary protocol), ideal untuk komunikasi antar-service | Tidak bisa diuji di browser biasa, perlu tools khusus | Microservices internal, sistem dengan latensi rendah kritis (Google internal services) |
| **SOAP** | Message-based, XML | Sangat formal, mendukung transaksi dan keamanan enterprise | Sangat verbose (XML besar), rumit, sudah dianggap legacy | Sistem enterprise lama, perbankan, pemerintah yang belum migrasi |

> [!NOTE]
> **Kesimpulan:** REST adalah pilihan *default* terbaik untuk 90% kasus aplikasi web. Pelajari dulu REST dengan sangat baik sebelum melompat ke GraphQL atau gRPC.

---

## BAGIAN B: MENGAKTIFKAN ROUTING API

> [!IMPORTANT]
> **Ini adalah perbedaan KRUSIAL antara Laravel 10 dan Laravel 11!** Baca bagian ini dengan seksama sesuai versi yang kamu gunakan.

### Cara Prosedural (Memahami "Di Balik Layar")

#### Jika Menggunakan LARAVEL 10:
Routing API **sudah aktif secara otomatis** sejak instalasi. Tidak perlu melakukan langkah ekstra. File `routes/api.php` sudah ada dan sudah didaftarkan oleh Laravel 10 secara internal melalui `app/Http/Kernel.php`.

```bash
# Verifikasi — cek apakah file ini sudah ada:
ls routes/api.php   # (Linux/Mac)
dir routes\api.php  # (Windows PowerShell)
```

#### Jika Menggunakan LARAVEL 11 (Slim Skeleton):
Di Laravel 11, `routes/api.php` **TIDAK ADA** secara default untuk menjaga agar skeleton proyek tetap ramping. Kamu harus menginstalnya secara eksplisit:

```bash
# Jalankan satu kali di terminal root proyek Laravel kamu:
php artisan install:api
```

Perintah ini akan secara otomatis:
1. Membuat berkas `routes/api.php`.
2. Mendaftarkan baris `api: __DIR__.'/../routes/api.php'` ke dalam `bootstrap/app.php`.
3. Menginstal paket `laravel/sanctum` untuk autentikasi API berbasis token (akan dipakai di Latihan 7).
4. Menjalankan migration tabel `personal_access_tokens` milik Sanctum.

> [!TIP]
> **Cara Cepat (Pro Tip):** Jalankan `php artisan install:api` lalu `php artisan route:list` untuk memverifikasi bahwa prefix `/api` sudah terdaftar dalam sistem routing Laravel.

---

### Cara Cepat: Memverifikasi Status Routing API

Setelah mengaktifkan API (baik di Laravel 10 maupun 11), selalu verifikasi dulu:

```bash
php artisan route:list --path=api
```

Output yang diharapkan saat ini (sebelum kita tambah endpoint baru) adalah satu endpoint bawaan Laravel:
```
GET|HEAD  api/user  ..................... sanctum:api
```

Jika sudah muncul, berarti routing API aktif dengan sempurna! ✅

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Fondasi Routing API Aktif
> Sebelum melangkah ke pembuatan controller (Bagian C), pastikan fondasi routing API di komputermu sudah benar:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Keberadaan berkas `routes/api.php` | PowerShell: `Test-Path routes/api.php`<br>CMD: `dir routes\api.php` | Mengembalikan output `True` atau nama berkas muncul | Jika Laravel 11, jalankan `php artisan install:api`. Jika Laravel 10, pastikan file tidak sengaja terhapus. |
> | 2 | Pendaftaran rute di framework | `php artisan route:list --path=api` | Muncul tabel rute tanpa pesan error fatal | Periksa `bootstrap/app.php` (Laravel 11) pastikan baris `api: __DIR__.'/../routes/api.php'` ada di `withRouting()`. |
>
> ⛔ **JANGAN LANJUTKAN KE BAGIAN C JIKA CHECKPOINT INI BELUM HIJAU!**

---

## BAGIAN C: MEMBUAT API CONTROLLER

Kita akan membuat satu controller khusus bernama `PortfolioController` yang bertugas mengelola semua endpoint GET untuk data portofolio publik.

### Cara Prosedural (Manual — Untuk Memahami Konsep)

Sebenarnya kamu bisa membuat file `app/Http/Controllers/Api/PortfolioController.php` secara manual dengan membuat folder `Api/` di dalam `Controllers/`, lalu menulis class-nya dari nol. Namun cara ini rawan typo dan membosankan.

### Cara Cepat Industri: Artisan Generator

```bash
# Buat API Controller dengan flag --api (menghasilkan 5 method CRUD kosong: index, store, show, update, destroy)
# Flag --invokable adalah alternatif untuk controller dengan 1 aksi saja (tidak kita pakai di sini)
php artisan make:controller Api/PortfolioController --api
```

> [!NOTE]
> Perintah di atas akan membuat file di `app/Http/Controllers/Api/PortfolioController.php`.
> Folder `Api/` dibuat secara otomatis — kamu tidak perlu membuatnya manual.
> Penamaan namespace `Api\` adalah **konvensi standar industri** untuk memisahkan controller API dari controller web.

#### Perbandingan Flag Artisan untuk Membuat Controller

Jangan bingung dengan banyaknya pilihan flag! Berikut perbedaannya secara jelas:

| Perintah | Method yang Dihasilkan | Kapan Digunakan |
|:---|:---|:---|
| `make:controller NamaController` | Hanya class kosong, tanpa method apapun | Controller custom yang method-nya akan dibuat manual |
| `make:controller NamaController --api` | 5 method CRUD API: `index`, `store`, `show`, `update`, `destroy` | ✅ **Ini yang kita pakai** — controller API dengan 5 operasi CRUD standar |
| `make:controller NamaController --resource` | 7 method CRUD web: ditambah `create` dan `edit` (mengembalikan form HTML) | Controller untuk aplikasi web berbasis Blade (bukan API) |
| `make:controller NamaController --invokable` | Hanya 1 method `__invoke()` | Controller yang hanya melakukan satu aksi tunggal (single-action controller) |

> [!TIP]
> **Trik Pro:** Kombinasikan dengan flag `--model` untuk sekaligus membuat controller + model binding:
> ```bash
> php artisan make:controller Api/ProjectController --api --model=Project
> ```
> Laravel akan otomatis meng-inject model `Project` ke method `show()`, `update()`, dan `destroy()` melalui **Route Model Binding** (fitur Laravel yang sangat powerful untuk Latihan lanjutan).

---

### Isi Lengkap `PortfolioController.php`

Buka file yang baru dibuat (`app/Http/Controllers/Api/PortfolioController.php`) dan **timpa seluruh isinya** dengan kode berikut:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;

/**
 * PortfolioController
 *
 * Menyajikan semua data portofolio publik melalui endpoint RESTful GET.
 * Semua method mengembalikan JsonResponse agar klien frontend bisa
 * memprosesnya secara konsisten tanpa tergantung pada format template Blade.
 */
class PortfolioController extends Controller
{
    /**
     * GET /api/profile
     * Mengembalikan data profil utama pemilik portofolio.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::first();

        if (! $profile) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil belum dikonfigurasi.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data profil berhasil diambil.',
            'data'    => [
                'id'           => $profile->id,
                'name'         => $profile->name,
                'title'        => $profile->title,
                'email'        => $profile->email,
                'phone'        => $profile->phone,
                'bio'          => $profile->bio,
                'avatar_url'   => $profile->avatar_url,
                'github_url'   => $profile->github_url,
                'linkedin_url' => $profile->linkedin_url,
                'website_url'  => $profile->website_url,
            ],
        ]);
    }

    /**
     * GET /api/skills
     * Mengembalikan semua skill yang dikelompokkan berdasarkan kategori.
     */
    public function skills(): JsonResponse
    {
        // Eager Loading tidak diperlukan di sini (tidak ada relasi),
        // tetapi kita tambahkan ordering agar tampil rapi di frontend.
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data skill berhasil diambil.',
            'total'   => $skills->count(),
            'data'    => $skills->map(fn ($skill) => [
                'id'         => $skill->id,
                'name'       => $skill->name,
                'category'   => $skill->category,
                'icon_class' => $skill->icon_class,
            ]),
        ]);
    }

    /**
     * GET /api/projects
     * Mengembalikan semua proyek beserta daftar skill yang digunakan (Eager Loading).
     */
    public function projects(): JsonResponse
    {
        // ⚡ PENTING: Gunakan Eager Loading "with('skills')" untuk mencegah N+1 Query Problem!
        // Tanpa with(), jika ada 10 proyek, Laravel akan menjalankan 1 + 10 = 11 query SQL.
        // Dengan with(), Laravel hanya menjalankan 2 query SQL, berapapun jumlah proyeknya.
        $projects = Project::with('skills')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data proyek berhasil diambil.',
            'total'   => $projects->count(),
            'data'    => $projects->map(fn ($project) => [
                'id'            => $project->id,
                'title'         => $project->title,
                'slug'          => $project->slug,
                'description'   => $project->description,
                'thumbnail_url' => $project->thumbnail_url,
                'demo_url'      => $project->demo_url,
                'repo_url'      => $project->repo_url,
                'is_featured'   => $project->is_featured,
                'skills'        => $project->skills->map(fn ($skill) => [
                    'id'       => $skill->id,
                    'name'     => $skill->name,
                    'category' => $skill->category,
                ]),
            ]),
        ]);
    }

    /**
     * GET /api/projects/{slug}
     * Mengembalikan detail satu proyek berdasarkan slug uniknya.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        // findOrFail() akan otomatis mengembalikan HTTP 404 jika slug tidak ditemukan.
        // Ini lebih aman daripada first() yang akan mengembalikan null dan menyebabkan error.
        $project = Project::with('skills')->where('slug', $slug)->firstOrFail();

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail proyek berhasil diambil.',
            'data'    => [
                'id'            => $project->id,
                'title'         => $project->title,
                'slug'          => $project->slug,
                'description'   => $project->description,
                'thumbnail_url' => $project->thumbnail_url,
                'demo_url'      => $project->demo_url,
                'repo_url'      => $project->repo_url,
                'is_featured'   => $project->is_featured,
                'skills'        => $project->skills->map(fn ($skill) => [
                    'id'       => $skill->id,
                    'name'     => $skill->name,
                    'category' => $skill->category,
                ]),
            ],
        ]);
    }

    /**
     * GET /api/experiences
     * Mengembalikan semua riwayat pengalaman (pendidikan & organisasi).
     */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::orderByRaw('is_current DESC, start_date DESC')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengalaman berhasil diambil.',
            'total'   => $experiences->count(),
            'data'    => $experiences->map(fn ($exp) => [
                'id'           => $exp->id,
                'title'        => $exp->title,
                'organization' => $exp->organization,
                'type'         => $exp->type,
                'start_date'   => $exp->start_date,
                'end_date'     => $exp->end_date,
                'is_current'   => $exp->is_current,
                'description'  => $exp->description,
            ]),
        ]);
    }

    /**
     * GET /api/certificates
     * Mengembalikan semua sertifikat yang dimiliki.
     */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::orderBy('issued_date', 'desc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data sertifikat berhasil diambil.',
            'total'   => $certificates->count(),
            'data'    => $certificates->map(fn ($cert) => [
                'id'             => $cert->id,
                'title'          => $cert->title,
                'issuer'         => $cert->issuer,
                'issued_date'    => $cert->issued_date,
                'credential_url' => $cert->credential_url,
                'description'    => $cert->description,
            ]),
        ]);
    }
}
```

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Sintaks Controller & Namespace
> Sebelum menghubungkannya ke routing (Bagian D), pastikan kode controller tidak memiliki cacat sintaks PHP:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Cek sintaks PHP file controller | `php -l app/Http/Controllers/Api/PortfolioController.php` | Muncul pesan: `No syntax errors detected in ...` | Buka file di VS Code, periksa garis merah (biasanya titik koma `;`, kurung tutup kurawal `}`, atau koma array tertinggal). |
> | 2 | Cek kelengkapan import Model | Periksa baris 5 s/d 12 di file controller | Ada 5 model ter-import: `Certificate`, `Experience`, `Profile`, `Project`, `Skill` | Tambahkan baris `use App\Models\NamaModel;` yang hilang di bagian atas controller. |
>
> ⛔ **JANGAN LANJUTKAN KE BAGIAN D JIKA SINTAKS CONTROLLER MASIH ERROR!**

---

## BAGIAN D: MENDAFTARKAN RUTE API (routes/api.php)

Setelah controller siap, daftarkan semua endpoint ke dalam `routes/api.php`. Buka file tersebut dan **timpa seluruh isinya** dengan:

```php
<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di sini otomatis mendapatkan prefix "/api" dan
| middleware "api" (stateless, tidak menggunakan session/cookie web).
|
| Format URL lengkap contoh:
|   http://127.0.0.1:8000/api/profile
|   http://127.0.0.1:8000/api/projects
|--------------------------------------------------------------------------
*/

// ----- Kelompok Endpoint Portofolio Publik -----
// Endpoint ini bersifat READ-ONLY (GET) dan tidak memerlukan autentikasi.
// Siapa saja (termasuk frontend) dapat mengaksesnya tanpa login.

Route::prefix('portfolio')->group(function () {
    Route::get('/profile',            [PortfolioController::class, 'profile']);
    Route::get('/skills',             [PortfolioController::class, 'skills']);
    Route::get('/projects',           [PortfolioController::class, 'projects']);
    Route::get('/projects/{slug}',    [PortfolioController::class, 'projectDetail']);
    Route::get('/experiences',        [PortfolioController::class, 'experiences']);
    Route::get('/certificates',       [PortfolioController::class, 'certificates']);
});
```

> [!NOTE]
> **Mengapa menggunakan `Route::prefix('portfolio')`?**
>
> **Cara Prosedural (tanpa prefix):** Daftarkan setiap rute satu per satu:
> ```php
> Route::get('/profile',   [PortfolioController::class, 'profile']);
> Route::get('/skills',    [PortfolioController::class, 'skills']);
> Route::get('/projects',  [PortfolioController::class, 'projects']);
> // ... dan seterusnya.
> ```
> URL akhirnya: `GET /api/profile`, `GET /api/skills`, dll.
>
> **Cara Cepat Industri (dengan prefix):** Kelompokkan semua endpoint di bawah namespace yang bermakna menggunakan `Route::prefix('portfolio')`.
> URL akhirnya: `GET /api/portfolio/profile`, `GET /api/portfolio/skills`, dll.
>
> **Manfaat prefix:**
> - Memudahkan versioning API kelak (cukup ganti prefix menjadi `v1/portfolio`).
> - Mencegah konflik nama route saat ada endpoint non-portofolio (misal: `/api/admin/...`).
> - Lebih deskriptif dan mudah dibaca oleh tim frontend.

---

## BAGIAN D-2: MIDDLEWARE `api` vs `web` — WAJIB DIPAHAMI!

Ini adalah konsep yang **sering diabaikan mahasiswa** tetapi sangat krusial untuk keamanan dan arsitektur aplikasi.

### Perbedaan Dua Kelompok Middleware

Semua rute di Laravel terbagi dalam dua kelompok middleware utama:

```
+------------------------+-------------------------------+-------------------------------+
| Properti               | Middleware "web"              | Middleware "api"              |
|                        | (routes/web.php)              | (routes/api.php)              |
+------------------------+-------------------------------+-------------------------------+
| Manajemen Sesi         | ✅ Ya (Session, Cookie)       | ❌ Tidak (Stateless)          |
| Perlindungan CSRF      | ✅ Ya (VerifyCsrfToken)       | ❌ Tidak (tidak perlu)        |
| Throttle / Rate Limit  | 60 req/menit (default web)   | 60 req/menit (default api)    |
| Autentikasi            | Via session (Login Form)      | Via token (Sanctum/Passport)  |
| Format Respons Utama   | HTML (Blade View)             | JSON                          |
| Cocok Untuk            | Halaman web klasik MPA        | API untuk SPA, Mobile App     |
+------------------------+-------------------------------+-------------------------------+
```

### Mengapa Penting?

**Skenario masalah umum:** Mahasiswa membuat rute di `routes/web.php` alih-alih `routes/api.php`. Akibatnya:
1. Setiap request `POST` dari frontend JavaScript akan **ditolak dengan error 419 (CSRF Token Mismatch)** karena middleware `web` mengharuskan ada CSRF token di setiap request modifikasi data.
2. Aplikasi menjadi **tidak benar-benar stateless** dan akan bermasalah saat di-deploy di server yang berbeda dengan frontend.

**Solusi:** Selalu tempatkan endpoint API di `routes/api.php` agar otomatis mendapat middleware `api` yang stateless dan bebas CSRF.

---

### BAGIAN D-3: MEMAHAMI CORS (Cross-Origin Resource Sharing) — Hambatan Nyata!

Ini adalah **hambatan nomor satu** yang akan kamu temui saat mencoba menghubungkan halaman frontend Tailwind (Latihan 3) dengan API Laravel (Latihan 5a) di latihan integrasi (Latihan 6) nanti.

#### Apa itu CORS?

Browser memiliki mekanisme keamanan bawaan bernama **Same-Origin Policy**: browser menolak request JavaScript yang dilakukan dari domain/port yang berbeda dengan domain/port server tujuan.

```
+---------------------------+     Fetch Request     +---------------------------+
| Frontend Tailwind         |  ─────────────────►   | Backend Laravel API       |
| http://localhost:5173     |                        | http://localhost:8000     |
|                           |  ◄─────────────────   |                           |
+---------------------------+   ❌ CORS Error!       +---------------------------+
         Port 5173                                          Port 8000
         (Berbeda port = Dianggap BEDA ORIGIN oleh browser!)
```

#### Cara Prosedural: Memahami CORS Header

CORS bekerja melalui HTTP header yang dikirim server untuk "mengizinkan" browser menerima respons dari origin yang berbeda:
```
Access-Control-Allow-Origin: http://localhost:5173
Access-Control-Allow-Methods: GET, POST, PUT, DELETE
Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With
```

#### Cara Cepat Industri: Konfigurasi CORS di Laravel

Laravel sudah menyediakan solusi CORS bawaan! Cukup edit file `config/cors.php`:

```php
<?php

return [
    // Daftarkan path yang boleh diakses lintas-origin
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // ⚠️ JANGAN gunakan '*' di production! Daftarkan domain frontend yang spesifik:
    // 'allowed_origins' => ['https://portofolio-anda.com'],
    'allowed_origins' => ['*'],  // Hanya untuk development lokal!

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
```

> [!WARNING]
> **Peringatan Keamanan CORS di Lingkungan Production:**
> - `'allowed_origins' => ['*']` = Izinkan **SEMUA** domain mengakses API → **JANGAN** dipakai di production!
> - Di production, ganti dengan domain frontend yang spesifik: `['https://namadomain.com']`
> - Ini untuk mencegah situs berbahaya (phishing) memanfaatkan API kamu untuk mencuri data pengguna.

> [!TIP]
> **Trik Cepat Development:** Jika kamu terlanjur mendapat error CORS di browser saat development dan ingin debug cepat, pasang ekstensi browser **"CORS Everywhere"** (Firefox) atau **"Allow CORS"** (Chrome) sebagai solusi sementara. **Jangan andalkan ini di production — selesaikan konfigurasi `cors.php` dengan benar!**

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Pendaftaran 6 Rute Portofolio
> Sebelum melanjutkan pengujian mendalam (Bagian E & F), verifikasi bahwa routing Laravel mengenali controller barumu:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Bersihkan cache rute lama | `php artisan route:clear` | Muncul: `Route cache cleared successfully.` | Wajib dijalankan agar perubahan di `routes/api.php` terbaca ulang |
> | 2 | Periksa daftar rute aktif | `php artisan route:list --path=api/portfolio` | Muncul **6 baris rute** (`profile`, `skills`, `projects`, `projects/{slug}`, `experiences`, `certificates`) | Jika kosong atau melempar Target class does not exist, periksa penulisan `[PortfolioController::class, 'namaMethod']` di `routes/api.php` |
>
> ⛔ **JANGAN LANJUTKAN JIKA MASIH ADA TARGET CLASS ERROR ATAU RUTE BELUM MUNCUL!**

---

## BAGIAN E: MEMAHAMI N+1 QUERY PROBLEM (WAJIB DIBACA!)

Ini adalah salah satu masalah performa tersembunyi paling umum yang menjebak developer pemula di ORM apapun (bukan hanya Laravel).

### Simulasi Masalah N+1 Query

Bayangkan kamu memiliki 10 proyek di database, dan setiap proyek memiliki beberapa skill terkait.

```php
// ❌ KODE BERBAHAYA (Menyebabkan N+1 Query Problem):
$projects = Project::all(); // Query 1: Ambil 10 proyek

foreach ($projects as $project) {
    // Laravel menjalankan 1 query BARU per proyek untuk mengambil skill-nya!
    // Ini adalah Query 2, 3, 4, 5, ... hingga 11!
    echo $project->skills->pluck('name');
}
// Total: 1 + 10 = 11 Query SQL dijalankan!
// Jika ada 100 proyek → 101 Query! Ini sangat lambat!
```

```php
// ✅ KODE BENAR (Menggunakan Eager Loading):
$projects = Project::with('skills')->get();
// Query 1: SELECT * FROM projects
// Query 2: SELECT * FROM skills JOIN project_skill WHERE project_id IN (1,2,3,...,10)

foreach ($projects as $project) {
    // Tidak ada query baru! Data skill sudah dimuat sebelumnya di memori.
    echo $project->skills->pluck('name');
}
// Total: hanya 2 Query SQL, berapapun jumlah proyeknya! ⚡
```

```
+-------------------+------------------+------------------+--------------------------+
| Jumlah Proyek     | Tanpa with()     | Dengan with()    | Penghematan              |
|                   | (N+1 Problem)    | (Eager Loading)  |                          |
+-------------------+------------------+------------------+--------------------------+
| 10 Proyek         | 11 Query SQL     | 2 Query SQL      | 9 Query dihemat          |
| 100 Proyek        | 101 Query SQL    | 2 Query SQL      | 99 Query dihemat         |
| 1.000 Proyek      | 1.001 Query SQL  | 2 Query SQL      | 999 Query dihemat        |
+-------------------+------------------+------------------+--------------------------+
```

> [!TIP]
> **Tips Pro: Deteksi N+1 Secara Otomatis**
> Tambahkan baris ini ke `app/Providers/AppServiceProvider.php` (hanya di lingkungan `local` / development):
> ```php
> use Illuminate\Database\Eloquent\Model;
>
> public function boot(): void
> {
>     // Aktifkan mode ketat: Laravel akan melempar Exception jika mendeteksi N+1 problem
>     Model::preventLazyLoading(! app()->isProduction());
> }
> ```
> Laravel akan otomatis melempar `LazyLoadingViolationException` setiap kali kamu lupa
> menggunakan `with()`. Ini adalah alat pencegahan aktif yang sangat dipakai di industri!

---

## BAGIAN F: VERIFIKASI RUTE DAN PENGUJIAN API

### Langkah 1: Verifikasi Daftar Rute di Terminal

```bash
# Jalankan dari root folder proyek Laravel kamu:
php artisan route:list --path=api/portfolio
```

Output yang diharapkan:
```
GET|HEAD  api/portfolio/profile ................... portfolio.profile
GET|HEAD  api/portfolio/skills ..................... portfolio.skills
GET|HEAD  api/portfolio/projects .................. portfolio.projects
GET|HEAD  api/portfolio/projects/{slug} ........... portfolio.projectDetail
GET|HEAD  api/portfolio/experiences ............... portfolio.experiences
GET|HEAD  api/portfolio/certificates .............. portfolio.certificates
```

Jika semua 6 baris muncul dengan benar, lanjutkan ke pengujian! ✅

---

### Langkah 2: Pengujian dengan Postman / Thunder Client / Bruno

> [!IMPORTANT]
> Pastikan server Laravel sedang berjalan terlebih dahulu:
> ```bash
> php artisan serve
> # Server berjalan di: http://127.0.0.1:8000
> ```

#### Cara Prosedural: Uji Langsung via Browser

Untuk endpoint GET, kamu bisa mengetikkan URL langsung di address bar browser:
```
http://127.0.0.1:8000/api/portfolio/profile
http://127.0.0.1:8000/api/portfolio/skills
http://127.0.0.1:8000/api/portfolio/projects
```
Browser akan menampilkan respons JSON mentah (atau lebih rapi jika menggunakan ekstensi "JSON Viewer").

#### Cara Cepat Industri: Postman / Thunder Client

Menggunakan API Client seperti Postman jauh lebih profesional karena memungkinkan:
- Menyimpan koleksi endpoint yang bisa dibagikan ke tim.
- Memeriksa HTTP Status Code (200, 404, 500) secara jelas.
- Menambahkan header, autentikasi, dan body request (diperlukan untuk POST di Latihan 5b).
- Menulis automated test untuk memvalidasi respons.

**Panduan cepat Postman:**
1. Buka Postman → klik **"New"** → pilih **"HTTP Request"**.
2. Pastikan method di sebelah kiri terpilih **`GET`**.
3. Ketikkan URL: `http://127.0.0.1:8000/api/portfolio/profile`
4. Klik tombol **"Send"**.
5. Periksa panel respons di bawah — kamu akan melihat JSON dan HTTP Status `200 OK`.

---

### Tabel Checklist Pengujian Endpoint (Lakukan Satu Per Satu!)

| No | Endpoint | HTTP Method | URL Pengujian | Status yang Diharapkan | Screenshot Wajib? |
|:--:|:---|:---:|:---|:---:|:---:|
| 1 | Profil Utama | GET | `http://127.0.0.1:8000/api/portfolio/profile` | `200 OK` | ✅ Ya |
| 2 | Daftar Skill | GET | `http://127.0.0.1:8000/api/portfolio/skills` | `200 OK` | ✅ Ya |
| 3 | Daftar Proyek | GET | `http://127.0.0.1:8000/api/portfolio/projects` | `200 OK` | ✅ Ya |
| 4 | Detail Proyek (slug valid) | GET | `http://127.0.0.1:8000/api/portfolio/projects/{slug-dari-seedermu}` | `200 OK` | ✅ Ya |
| 5 | Detail Proyek (slug tidak ada) | GET | `http://127.0.0.1:8000/api/portfolio/projects/proyek-yang-tidak-ada` | `404 Not Found` | ✅ Ya |
| 6 | Daftar Pengalaman | GET | `http://127.0.0.1:8000/api/portfolio/experiences` | `200 OK` | ✅ Ya |
| 7 | Daftar Sertifikat | GET | `http://127.0.0.1:8000/api/portfolio/certificates` | `200 OK` | ✅ Ya |

> [!TIP]
> **Mendapatkan slug yang valid:** Jalankan `php artisan tinker` lalu ketik:
> ```php
> App\Models\Project::pluck('slug');
> ```
> Gunakan salah satu nilai slug yang muncul untuk pengujian nomor 4.

---

---

## BAGIAN F-2: FITUR LANJUTAN CONTROLLER — FILTERING, SEARCHING & PAGINATION

Ini adalah fitur yang **pasti diminta** di dunia kerja nyata. Endpoint GET yang hanya mengembalikan "semua data" akan bermasalah ketika data di database sudah mencapai ribuan record.

### Cara Prosedural: Ambil Semua Data (Tidak Scalable)

```php
// ❌ Berbahaya di production jika data sudah ribuan:
$projects = Project::with('skills')->get(); // Ambil SEMUA data sekaligus ke memori!
```

### Cara Cepat Industri: Filtering, Search & Pagination

Tambahkan method `projects()` yang lebih canggih mendukung query parameters dari URL:

```php
// URL contoh: GET /api/portfolio/projects?featured=true&search=laravel&page=1&per_page=6

public function projects(Request $request): JsonResponse
{
    $query = Project::with('skills');

    // --- Filter: Tampilkan hanya proyek unggulan ---
    // URL: GET /api/portfolio/projects?featured=true
    if ($request->has('featured')) {
        $query->where('is_featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));
    }

    // --- Search: Cari berdasarkan judul atau deskripsi ---
    // URL: GET /api/portfolio/projects?search=laravel
    if ($request->filled('search')) {
        $keyword = $request->search;
        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'LIKE', "%{$keyword}%")
              ->orWhere('description', 'LIKE', "%{$keyword}%");
        });
    }

    // --- Sort: Urutkan berdasarkan parameter yang diminta ---
    // URL: GET /api/portfolio/projects?sort=oldest
    $sort = $request->get('sort', 'latest');
    match ($sort) {
        'oldest'   => $query->orderBy('created_at', 'asc'),
        'title'    => $query->orderBy('title', 'asc'),
        default    => $query->orderBy('created_at', 'desc'),  // 'latest' (default)
    };

    // --- Pagination: Batasi jumlah data per halaman ---
    // URL: GET /api/portfolio/projects?page=2&per_page=6
    $perPage = min((int) $request->get('per_page', 6), 20); // Maksimal 20 per halaman!
    $projects = $query->paginate($perPage);

    return response()->json([
        'status'  => 'success',
        'message' => 'Data proyek berhasil diambil.',
        // Laravel paginate() otomatis menyertakan metadata paginasi:
        'meta' => [
            'current_page' => $projects->currentPage(),
            'last_page'    => $projects->lastPage(),
            'per_page'     => $projects->perPage(),
            'total'        => $projects->total(),
        ],
        'data' => $projects->getCollection()->map(fn ($project) => [
            'id'          => $project->id,
            'title'       => $project->title,
            'slug'        => $project->slug,
            'description' => $project->description,
            'is_featured' => $project->is_featured,
            'skills'      => $project->skills->map(fn ($s) => ['id' => $s->id, 'name' => $s->name]),
        ]),
    ]);
}
```

**Respons JSON dengan Pagination:**
```json
{
  "status": "success",
  "message": "Data proyek berhasil diambil.",
  "meta": {
    "current_page": 1,
    "last_page": 3,
    "per_page": 6,
    "total": 15
  },
  "data": [...]
}
```

> [!NOTE]
> **Rekomendasi Pengerjaan:**
> Untuk penilaian Latihan 5a, versi **sederhana tanpa pagination** (di Bagian C) sudah mencukupi.
> Versi dengan **filtering + pagination (Bagian F-2 ini)** adalah nilai tambah bagi yang ingin mendapat penilaian maksimal dan membuktikan kemampuan membangun API yang production-ready.

---

### Tips Memformat Tanggal di JSON (Masalah Umum Saat Integrasi Frontend!)

Ini adalah salah satu bug integrasi paling umum yang jarang dibahas:

```php
// ❌ MASALAH: Laravel by default menampilkan tanggal dalam format ISO 8601:
// "issued_date": "2024-03-15T00:00:00.000000Z"
// Frontend JavaScript perlu parsing ekstra untuk menampilkan ini dengan rapi.

// ✅ SOLUSI 1: Format langsung di controller menggunakan Carbon:
'issued_date' => $cert->issued_date
    ? \Carbon\Carbon::parse($cert->issued_date)->format('d F Y')
    : null,
// Hasilnya: "issued_date": "15 Maret 2024"

// ✅ SOLUSI 2 (Lebih Elegan): Override $casts di Model Certificate
// Di app/Models/Certificate.php:
protected $casts = [
    'issued_date' => 'date:d F Y',
];
// Hasilnya sama: "issued_date": "15 Maret 2024" — otomatis di semua query!

// ✅ SOLUSI 3 (Paling Fleksibel): Kirim DUA format sekaligus
'issued_date_raw'      => $cert->issued_date,              // "2024-03-15" (untuk sorting di frontend)
'issued_date_readable' => \Carbon\Carbon::parse($cert->issued_date)->isoFormat('D MMMM Y'), // "15 Maret 2024"
```

---

> ### 🛑 GATE CHECKPOINT 4: Verifikasi Respon Data & Status HTTP (Postman/Browser)
> Sebelum membuat tampilan visual Blade (Bagian G), pastikan endpoint API kamu mengembalikan data nyata dari database, bukan array kosong:
>
> | No | Komponen Uji | URL Pengujian | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Uji Data Profil | `http://127.0.0.1:8000/api/portfolio/profile` | Status `200 OK`, field `name` terisi nama mahasiswa | Jalankan `php artisan db:seed --class=PortfolioSeeder` |
> | 2 | Uji Relasi Proyek & Skill | `http://127.0.0.1:8000/api/portfolio/projects` | Status `200 OK`, setiap proyek memuat array `skills` (tidak kosong) | Pastikan data tabel pivot `project_skill` terisi di database |
> | 3 | Uji Penanganan Error 404 | `http://127.0.0.1:8000/api/portfolio/projects/slug-palsu-123` | Status `404 Not Found` (BUKAN `500 Server Error`) | Pastikan menggunakan `firstOrFail()` di controller, bukan `first()->something` |
> | 4 | Uji Amplop JSON Konsisten | Semua respons sukses di atas | Mengandung 3 key wajib: `"status": "success"`, `"message": "..."`, `"data": ...` | Periksa return method di `PortfolioController.php` |
>
> ⛔ **JANGAN LANJUTKAN JIKA MASIH ADA RESPON 500 ATAU DATA KOSONG!**

---

## BAGIAN G: MEMBUAT HALAMAN BLADE SEBAGAI BUKTI PENGERJAAN

Sama seperti Latihan 4a yang membuat modifikasi halaman welcome sebagai bukti pengerjaan, di Latihan 5a ini kamu perlu membuat halaman web sederhana yang **membuktikan API kamu berjalan dan dapat diakses melalui browser**.

### Modifikasi `resources/views/welcome.blade.php`

Tambahkan panel "API Status" di halaman welcome Laravel kamu. Buka `resources/views/welcome.blade.php` dan tambahkan HTML berikut di bagian `<body>`:

```html
<!-- Panel Status API — Bukti Pengerjaan Latihan 5a -->
<div style="position:fixed; bottom:20px; right:20px; background:#0f172a; color:#f1f5f9;
            padding:20px 24px; border-radius:12px; font-family:monospace; font-size:13px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.4); max-width: 340px; line-height:1.7;">
    <div style="color:#38bdf8; font-weight:bold; font-size:14px; margin-bottom:8px;">
        🚀 API Status — Latihan 5a
    </div>
    <div>🎓 <strong>{{ '[NAMA LENGKAP]' }}</strong></div>
    <div>🆔 NPM: <strong>{{ '[NPM]' }}</strong></div>
    <div>📦 Laravel: <strong>{{ app()->version() }}</strong></div>
    <hr style="border-color:#334155; margin:10px 0;">
    <div style="color:#86efac; font-size:12px; font-weight:bold; margin-bottom:4px;">ENDPOINT AKTIF:</div>
    @foreach([
        '/api/portfolio/profile',
        '/api/portfolio/skills',
        '/api/portfolio/projects',
        '/api/portfolio/experiences',
        '/api/portfolio/certificates',
    ] as $endpoint)
    <div>
        <span style="color:#fbbf24;">GET</span>
        <a href="{{ url($endpoint) }}" target="_blank"
           style="color:#93c5fd; text-decoration:none;">{{ $endpoint }}</a>
    </div>
    @endforeach
</div>
```

**Hasilnya:** Halaman welcome Laravel akan menampilkan panel dark-mode dengan 5 tautan klik langsung ke endpoint API. Ambil **screenshot** halaman ini untuk disertakan di `README.md` sebagai bukti pengerjaan!

---

## BAGIAN H: TEKNIK LANJUTAN — LARAVEL API RESOURCES (OPSIONAL TAPI SANGAT DIREKOMENDASIKAN)

Kode controller di bagian C di atas sudah berfungsi dengan baik. Namun ada cara yang lebih elegan, lebih maintainable, dan merupakan standar industri untuk memformat respons JSON: **Laravel API Resources (Transformasi Layer)**.

### Masalah dengan Pendekatan Manual (Controller Langsung)

Bayangkan kamu memiliki 10 endpoint yang semuanya menampilkan data `Project`. Jika suatu saat kamu ingin menambahkan field baru (misal: `views_count`) di semua respons proyek, kamu harus membuka dan mengedit **10 file controller** satu per satu. Ini menyiksa!

### Solusi: API Resources sebagai "Transformer" Terpusat

```bash
# Cara Cepat: Generate Resource class dengan Artisan
php artisan make:resource ProjectResource
php artisan make:resource SkillResource
php artisan make:resource ProfileResource
php artisan make:resource ExperienceResource
php artisan make:resource CertificateResource
```

**Contoh implementasi `app/Http/Resources/ProjectResource.php`:**
```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transformasi model Project menjadi array JSON.
     * Method ini otomatis dipanggil oleh Laravel saat me-resolve respons.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'description'   => $this->description,
            'thumbnail_url' => $this->thumbnail_url,
            'demo_url'      => $this->demo_url,
            'repo_url'      => $this->repo_url,
            'is_featured'   => $this->is_featured,
            // Jika relasi skills sudah di-eager load, tampilkan; jika tidak, kembalikan null
            'skills'        => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}
```

**Penggunaan di Controller (jauh lebih ringkas!):**
```php
// Di PortfolioController — versi dengan API Resource:
public function projects(): JsonResponse
{
    $projects = Project::with('skills')->orderBy('created_at', 'desc')->get();

    return response()->json([
        'status' => 'success',
        'total'  => $projects->count(),
        // ProjectResource::collection() otomatis memanggil toArray() untuk setiap proyek
        'data'   => ProjectResource::collection($projects),
    ]);
}
```

**Manfaat API Resources:**
- **Single Responsibility:** Logika transformasi data terpisah dari logika bisnis controller.
- **DRY (Don't Repeat Yourself):** Ubah format di satu tempat (`ProjectResource`), berlaku di semua endpoint.
- **`whenLoaded()`:** Mencegah error ketika relasi belum di-eager load.

> [!NOTE]
> **Rekomendasi Pengerjaan:**
> Untuk penilaian Latihan 5a, implementasi **pendekatan manual (Bagian C)** sudah mencukupi dan dinilai benar.
> Implementasi **API Resources (Bagian H ini)** adalah nilai tambah yang menunjukkan pemahaman arsitektur yang lebih matang — sangat dianjurkan untuk yang ingin mendapat nilai sempurna!

---

## 🧪 PENGUJIAN INTEGRASI KESELURUHAN (HOLISTIC END-TO-END SANITY TEST)

Sebelum melakukan `git add` dan mengunggah kode ke GitHub, lakukan **audit pra-terbang 5 menit** ini secara berurutan. Ini adalah cara profesional untuk menjamin 100% bahwa seluruh komponen saling terhubung dan bebas dari bug tersembunyi.

```
                  ALUR AUDIT PENGUJIAN KESELURUHAN
[1. Database] ──► [2. Routing] ──► [3. Postman/API] ──► [4. Welcome UI] ──► [5. Git Security]
  (Data Seeder)     (Artisan Clear)   (HTTP Status)       (Blade Panel)       (.env Protected)
```

### Prosedur 5 Langkah Pengujian Menyeluruh:

#### Langkah 1: Audit Kesehatan Database & Seeder
Buka terminal dan jalankan:
```bash
php artisan tinker --execute="echo 'Profil: '.App\Models\Profile::count().' | Proyek: '.App\Models\Project::count().' | Skill Proyek-1: '.App\Models\Project::first()?->skills()->count();"
```
* **Kondisi Lolos 🟢:** Menampilkan minimal `Profil: 1 | Proyek: 3 | Skill Proyek-1: 2` (atau lebih).
* **Jika Gagal 🔴:** Jalankan `php artisan migrate:fresh --seed` dari Latihan 4b.

#### Langkah 2: Audit Kompilasi & Cache Rute Artisan
Jalankan pembersihan cache dan verifikasi rute:
```bash
php artisan route:clear
php artisan route:list --path=api/portfolio
```
* **Kondisi Lolos 🟢:** Enam rute portofolio terdaftar tanpa error class `Target class [...] does not exist`.

#### Langkah 3: Uji Smoke Test HTTP (Postman / Browser)
Pastikan `php artisan serve` sedang berjalan, lalu buka tautan berikut:
1. `http://127.0.0.1:8000/api/portfolio/profile` ➔ Wajib HTTP 200 & data terisi.
2. `http://127.0.0.1:8000/api/portfolio/projects` ➔ Wajib HTTP 200 & array `skills` tidak kosong.
3. `http://127.0.0.1:8000/api/portfolio/projects/slug-palsu-12345` ➔ Wajib HTTP 404 (Bukan 500!).

#### Langkah 4: Uji Visual Panel Halaman Welcome
Buka `http://127.0.0.1:8000/` di browser:
* **Kondisi Lolos 🟢:** Di pojok kanan bawah terlihat widget dark-mode berisi nama lengkap, NPM, versi Laravel, dan 5 tautan endpoint API yang saat diklik langsung membuka respons JSON di tab baru.

#### Langkah 5: Audit Keamanan Git (Pencegahan Kebocoran `.env`)
Jalankan di terminal sebelum commit:
```bash
git status
```
* **Kondisi Lolos 🟢:** Berkas `.env` **TIDAK BOLEH** muncul dalam daftar `Untracked files` maupun `Changes to be committed`. Hanya `.env.example` yang boleh tercatat.
* **Jika Gagal 🔴:** Segera tambahkan baris `.env` ke dalam file `.gitignore`.

---

## BAGIAN I: UPLOAD KE GITHUB (GIT BRANCHING)

Kamu menggunakan **repository GitHub yang sama** dengan latihan-latihan sebelumnya, dan mengunggah kode ini ke branch baru:

```bash
# 1. Pastikan kamu berada di root folder proyek Laravel:
cd C:\xampp\htdocs\portofolio-web
# atau: cd C:\laragon\www\portofolio-web

# 2. Buat branch baru untuk Latihan 5a dan langsung berpindah ke dalamnya:
git checkout -b Lat-5a_RestAPI_GET

# 3. Pastikan .gitignore sudah memuat .env dan /vendor (bawaan Laravel sudah benar)

# 4. Stage seluruh file perubahan (controller baru + routes/api.php yang dimodifikasi):
git add .

# 5. Commit dengan pesan standar yang deskriptif:
git commit -m "feat: menyelesaikan Latihan 5a RESTful API GET endpoints portofolio"

# 6. Push branch ini ke repository GitHub kamu:
git push -u origin Lat-5a_RestAPI_GET
```

> [!CAUTION]
> **PERINGATAN SAKRAL (Berlaku di SETIAP Latihan):**
> - **Repository WAJIB PUBLIC.** Jika Private → `404 Not Found` bagi Dosen & Asisten Praktikum → nilai 0.
> - **File `.env` DILARANG KERAS di-push ke GitHub.** Berisi kredensial database dan secret key yang sangat sensitif. `.gitignore` bawaan Laravel sudah melindunginya — jangan pernah hapus baris `.env` dari `.gitignore`!

---

## ✅ CHECKLIST EVALUASI MANDIRI MAHASISWA

Gunakan tabel berikut untuk memeriksa pekerjaanmu **sebelum mengumpulkan ke spreadsheet**.
Format evaluasi ini digunakan oleh dosen/asisten praktikum untuk penilaian tugas.

### A. Aktivasi & Konfigurasi Routing API (20 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 1 | **API Routing Aktif** | File `routes/api.php` ada di repository dan terdaftar di sistem Laravel. Perintah `php artisan route:list --path=api` berhasil dijalankan tanpa error. | [ ] |
| 2 | **Perintah `install:api` (Laravel 11) atau Verifikasi Bawaan (Laravel 10)** | Laravel 11: Perintah `php artisan install:api` sudah dijalankan & `bootstrap/app.php` mendaftarkan `api:` route. Laravel 10: File `routes/api.php` terkonfirmasi ada. | [ ] |
| 3 | **Semua 6 Endpoint GET Terdaftar** | Output `php artisan route:list --path=api/portfolio` menampilkan minimal 6 baris rute GET (`profile`, `skills`, `projects`, `projects/{slug}`, `experiences`, `certificates`). | [ ] |
| 4 | **Penggunaan `Route::prefix('portfolio')`** | File `routes/api.php` menggunakan grup prefix `portfolio` sehingga URL base-nya adalah `/api/portfolio/...`. | [ ] |

### B. Implementasi API Controller (30 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 5 | **Lokasi Controller Sesuai Konvensi** | File controller berada di `app/Http/Controllers/Api/PortfolioController.php` (di dalam subfolder `Api/`). | [ ] |
| 6 | **Return Type `JsonResponse`** | Setiap method controller secara eksplisit mendeklarasikan return type `JsonResponse` dan menggunakan `response()->json(...)`. | [ ] |
| 7 | **Format Respons Konsisten (`status`, `message`, `data`)** | Semua respons sukses memiliki key `status`, `message`, dan `data` di level teratas JSON. | [ ] |
| 8 | **Penanganan Error 404 yang Tepat** | Endpoint `profile` memiliki pengecekan null dan mengembalikan HTTP 404 jika data tidak ada. Endpoint `projectDetail` menggunakan `firstOrFail()` atau logika setara. | [ ] |
| 9 | **Eager Loading `with('skills')` pada `projects()`** | Method `projects()` dan `projectDetail()` menggunakan `Project::with('skills')` untuk mencegah N+1 Query Problem. | [ ] |
| 10 | **Filtering Field yang Ditampilkan** | Respons JSON tidak mengekspos field sensitif atau tidak perlu seperti `created_at`, `updated_at`, `deleted_at`. | [ ] |

### C. Kualitas Kode & Pemahaman Konsep (25 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 11 | **Penjelasan N+1 Problem di README** | Di `README.md`, mahasiswa menjelaskan dengan kata-katanya sendiri apa itu N+1 Query Problem dan mengapa `with()` adalah solusinya. | [ ] |
| 12 | **Penjelasan Perbedaan Laravel 10 vs 11 (Routing API)** | Di `README.md`, mahasiswa menjelaskan perbedaan cara mengaktifkan `routes/api.php` antara Laravel 10 dan Laravel 11. | [ ] |
| 13 | **Komentar Kode (Doc Comments)** | Method-method controller memiliki komentar PHP Doc (`/** ... */`) yang menjelaskan fungsi dan endpoint yang dilayani. | [ ] |

### D. Pengujian API (Postman / Thunder Client) (15 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 14 | **Screenshot 5 Endpoint Sukses (200 OK)** | `README.md` memuat screenshot Postman/Thunder Client yang membuktikan respons `200 OK` untuk kelima endpoint GET utama (`profile`, `skills`, `projects`, `experiences`, `certificates`). | [ ] |
| 15 | **Screenshot 404 pada Slug Tidak Valid** | Screenshot membuktikan bahwa endpoint `GET /api/portfolio/projects/slug-tidak-ada` mengembalikan HTTP status `404 Not Found`. | [ ] |
| 16 | **Data Seeder Muncul di Respons** | Respons API menampilkan data nyata dari seeder (bukan array kosong `[]`), membuktikan koneksi database aktif dan seeder berjalan. | [ ] |

### E. Version Control, Keamanan & Aturan Branch (10 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 17 | **Visibilitas Repository PUBLIC** | Repository GitHub berstatus **PUBLIC** (dapat diakses langsung tanpa login/invite). | [ ] |
| 18 | **Nama Branch Sesuai (`Lat-5a_RestAPI_GET`)** | Kode latihan ini berada di branch persis bernama **`Lat-5a_RestAPI_GET`**. | [ ] |
| 19 | **File `.env` Tidak Ada di GitHub** | Saat dilihat di GitHub, file `.env` tidak muncul di repository. | [ ] |
| 20 | **README.md Lengkap** | README berisi: nama, NPM, penjelasan endpoint, screenshot pengujian Postman, dan penjelasan konsep N+1 Problem. | [ ] |

---

## 💡 TIPS & TRIK PENGERJAAN

### Troubleshooting Umum

| Masalah | Penyebab Paling Umum | Solusi |
|:---|:---|:---|
| `Route [api/portfolio/...] not defined` | Artisan cache routing belum diperbarui | Jalankan `php artisan route:clear` lalu coba lagi. |
| Respons API: `[]` (array kosong) | Data seeder belum dijalankan atau database salah | Jalankan `php artisan migrate:fresh --seed` di proyek Laravel (dari Lat-4b). |
| `Class "App\Http\Controllers\Api\PortfolioController" not found` | Namespace salah atau autoloader belum diperbarui | Periksa deklarasi `namespace` di controller, lalu jalankan `composer dump-autoload`. |
| Browser tampilkan HTML error 500 | Error PHP di kode controller | Cek file `storage/logs/laravel.log` untuk melihat pesan error yang lebih detail. |
| `SQLSTATE Connection refused` | Server MySQL tidak berjalan | Buka XAMPP/Laragon dan Start MySQL. |
| Respons tidak ada `status` atau `message` | Lupa menambahkan "envelope" di controller | Pastikan `return response()->json(['status' => ..., 'message' => ..., 'data' => ...])`. |

---

### Tips Versioning API untuk Skala Besar

Di perusahaan besar, API diversi (v1, v2, v3) agar perubahan tidak merusak klien lama yang masih menggunakan versi sebelumnya. Tekniknya mudah diterapkan di Laravel:

```php
// routes/api.php — Teknik Versioning via Prefix
Route::prefix('v1/portfolio')->group(function () {
    Route::get('/profile', [PortfolioController::class, 'profile']);
    // ... endpoint lainnya
});

Route::prefix('v2/portfolio')->group(function () {
    // Controller baru dengan format respons yang diperbarui
    Route::get('/profile', [PortfolioV2Controller::class, 'profile']);
});
```

Hasilnya: `GET /api/v1/portfolio/profile` dan `GET /api/v2/portfolio/profile` bisa berjalan bersamaan! Ini memungkinkan migrasi bertahap tanpa mematikan layanan klien lama.

---

### Tips Tambahan: Menggunakan `route:list` Seperti Pro

```bash
# Tampilkan SEMUA rute yang ada:
php artisan route:list

# Filter hanya rute API portofolio:
php artisan route:list --path=api/portfolio

# Tampilkan dengan detail middleware:
php artisan route:list --verbose

# Filter berdasarkan method HTTP:
php artisan route:list --method=GET

# Format output sebagai JSON (berguna untuk dokumentasi otomatis):
php artisan route:list --json
```

---

### 💡 Tips Kolaborasi Tim: Mengoptimalkan GET API pada Cloud Database (Supabase / Aiven)

Ketika endpoint GET kalian diakses di server produksi yang terhubung ke Cloud Database online, ada latensi jaringan fisik antara server backend dan server database. Terapkan 2 optimasi penting ini untuk tugas kelompok:

1. **Eager Loading adalah Harga Mati di Cloud DB:**
   * Di localhost, N+1 query hanya menambah beberapa milidetik sehingga sering tidak disadari.
   * Di Cloud Database, jika kalian melakukan N+1 query (misal 20 produk memanggil kategori satu per satu), ada 21 kali bolak-balik jaringan internet (*round-trip latency* ~100 ms). Total waktu respon API melonjak menjadi **2,1 detik** (sangat lambat!).
   * Dengan `Product::with('category')->get()`, kueri diringkas menjadi 2 kueri saja, sehingga waktu respon turun menjadi **0,2 detik** (10x lebih cepat!).

2. **Batasi Kolom yang Dibaca (*Column Selection*):**
   * Hindari mengambil semua kolom `SELECT *` jika tabel memuat teks panjang (seperti deskripsi artikel atau konten kaya).
   * Gunakan `select()`:
     ```php
     $projects = Project::with(['skills:id,name,category'])
         ->select(['id', 'title', 'slug', 'thumbnail', 'created_at'])
         ->get();
     ```
   * Ini memangkas ukuran transfer data dari Cloud Database ke backend hingga 80%, menghemat kuota bandwidth cloud database gratisan kalian.

---

### Tips Memeriksa Log Error API

Ketika API mengembalikan `HTTP 500 Internal Server Error`, jangan panik! Langkah diagnosisnya:

```bash
# 1. Cek log Laravel terbaru (Windows PowerShell):
Get-Content storage\logs\laravel.log -Tail 50

# 2. Atau buka file log langsung di VS Code:
code storage/logs/laravel.log

# 3. Aktifkan mode debug di .env untuk melihat error detail di browser:
APP_DEBUG=true
# ⚠️ Pastikan APP_DEBUG=false kembali sebelum deploy ke production!

# 4. Tes endpoint tertentu via curl di terminal:
curl -X GET http://127.0.0.1:8000/api/portfolio/profile -H "Accept: application/json"
# Flag "-H Accept: application/json" penting! Tanpa ini, Laravel mungkin redirect ke halaman login
# bukan mengembalikan JSON 401/404.
```

---

## 📦 ATURAN PENGUMPULAN KE SPREADSHEET KELAS

Buka Google Spreadsheet pengumpulan tugas (**Website Portfolio**):
1. Pilih tab: **`Lat-5a_RestAPI_GET`**.
2. Cari baris sesuai **NPM** dan **Nama** kamu.
3. Isi dua kolom pengumpulan berikut:
   - **`Link Github`:** `https://github.com/[username]/[repo]`
   - **`Link Branch Repo (Lat-5a_RestAPI_GET)`:** `https://github.com/[username]/[repo]/tree/Lat-5a_RestAPI_GET`

---

## 🔬 BEDAH TEKNIS FITUR, METHOD & PERINTAH ARTISAN (DEEP-DIVE REFERENCE)

Bagian ini khusus membedah secara mendalam **setiap fungsi, method PHP/Laravel, dan perintah Artisan** yang digunakan dalam latihan ini, mencakup parameter, cara kerja di balik layar (*under the hood*), serta jebakan kesalahan yang sering terjadi.

### 1. Bedah Method `response()->json($data, $status, $headers, $options)`

Method ini adalah tulang punggung pengiriman respons di backend modern.

* **Tanda Tangan Method (*Signature*):**
  ```php
  response()->json(mixed $data = [], int $status = 200, array $headers = [], int $options = 0): JsonResponse
  ```
* **Bedah Parameter:**
  * `$data`: Data yang ingin dikirim (array asosiatif, objek Eloquent, atau Collection). Laravel otomatis mengonversinya menjadi string JSON menggunakan `json_encode()`.
  * `$status`: Kode status HTTP integer (contoh: `200` untuk sukses baca, `201` untuk sukses buat data, `404` tidak ditemukan, `422` validasi gagal).
  * `$headers`: Header HTTP tambahan dalam bentuk key-value (misal: `['X-Custom-Header' => 'Nilai']`).
  * `$options`: Flag bitwise PHP untuk `json_encode` (contoh: `JSON_PRETTY_PRINT` untuk merapikan spasi JSON, `JSON_UNESCAPED_SLASHES` agar URL tidak di-escape dengan `\/`).
* **Apa yang Terjadi di Balik Layar?**
  1. Laravel membuat instance kelas `Illuminate\Http\JsonResponse`.
  2. Menetapkan HTTP header `Content-Type: application/json; charset=UTF-8` secara otomatis agar browser atau Postman mengenali respons sebagai data JSON murni.
  3. Memastikan encoding karakter UTF-8 aman untuk huruf aksen atau karakter khusus.
* **⚠️ Jebakan Umum:**
  Mengembalikan array langsung dengan `return ['status' => 'success'];` tanpa membungkusnya dengan `response()->json(...)`. Meskipun Laravel otomatis mengonversinya ke JSON, kamu **kehilangan kemampuan mengontrol HTTP Status Code** secara eksplisit (semuanya akan default menjadi `200 OK`, bahkan saat error!).

---

### 2. Bedah Eager Loading `Project::with('skills')`

* **Sintaks:**
  ```php
  Project::with(string|array $relations)->get();
  ```
* **Mekanisme di Balik Layar (Under the Hood):**
  Banyak mahasiswa mengira `with()` menggunakan SQL `LEFT JOIN`. Faktanya, Eloquent mengeksekusi **2 query terpisah yang sangat optimal**:
  * **Query 1:** Mengambil semua proyek:
    ```sql
    SELECT * FROM `projects` ORDER BY `created_at` DESC;
    ```
    Laravel mengumpulkan seluruh array ID proyek yang ditemukan, misalnya: `[1, 2, 3]`.
  * **Query 2:** Mengambil seluruh skill yang terhubung hanya untuk ID-ID tersebut via tabel pivot:
    ```sql
    SELECT `skills`.*, `project_skill`.`project_id` 
    FROM `skills` 
    INNER JOIN `project_skill` ON `skills`.`id` = `project_skill`.`skill_id` 
    WHERE `project_skill`.`project_id` IN (1, 2, 3);
    ```
  * **Proses Hidrasi Memori (*In-Memory Hydration*):**
    Eloquent kemudian secara cerdas memetakan objek-objek skill ke properti `$project->skills` pada masing-masing instance model di memori PHP tanpa menyentuh server database lagi.
* **Kapan Menggunakan String vs Array?**
  * Satu relasi: `Project::with('skills')->get()`
  * Lebih dari satu relasi: `Project::with(['skills', 'author', 'category'])->get()`
  * Relasi bersarang (*nested*): `Project::with('skills.tags')->get()`

---

### 3. Bedah Method `firstOrFail()` vs `first()` vs `findOrFail($id)`

Perbedaan ketiganya sangat krusial dalam merancang alur penanganan error API:

| Method | Parameter | Jika Data Ditemukan | Jika Data TIDAK Ditemukan | Skenario Penggunaan Terbaik |
|:---|:---|:---|:---|:---|
| `first()` | Tidak ada | Mengembalikan 1 objek Model | Mengembalikan `null` | Ketika ketiadaan data adalah hal wajar dan ingin kita tangani dengan `if (!$data)` secara custom. |
| `firstOrFail()` | Tidak ada | Mengembalikan 1 objek Model | Melempar Exception `ModelNotFoundException` | Mencari data berdasarkan kolom non-ID (seperti `slug`) di endpoint API publik; Laravel otomatis mengubahnya jadi HTTP 404. |
| `findOrFail($id)` | `$id` (primary key) | Mengembalikan 1 objek Model | Melempar Exception `ModelNotFoundException` | Mencari data spesifik berdasarkan Primary Key `id` numerik di endpoint detail/edit. |

* **Mengapa `firstOrFail()` Sangat Disukai di API?**
  Mencegah error fatal PHP `Attempt to read property "name" on null` yang menghasilkan status `HTTP 500 Internal Server Error`. Dengan `firstOrFail()`, jika pengunjung memasukkan slug sembarangan di URL, sistem langsung merespons dengan `HTTP 404 Not Found` yang bersih.

---

### 4. Bedah Method `Collection::map(Closure $callback)`

* **Sintaks:**
  ```php
  $collection->map(function ($item, $key) {
      return [...];
  });
  ```
* **Mengapa Menggunakan `map()` Alih-Alih Loop `foreach` Biasa?**
  1. **Pendekatan Deklaratif / Fungsional:** Mengubah koleksi model menjadi struktur array baru tanpa perlu mendeklarasikan variabel penampung sementara `$result = [];`.
  2. **Immutability (Keamanan Data):** Tidak mengubah data model aslinya di memori, melainkan menghasilkan *instance* koleksi baru.
  3. **Data Masking (Keamanan Payload):** Memungkinkan kamu memilah kolom apa saja yang boleh dikirim ke publik (misal: hanya `id`, `name`, `slug`), dan menyembunyikan kolom privat (seperti `token`, `password`, atau `email_verified_at`).

---

### 5. Bedah Perintah Artisan yang Digunakan di Latihan 5a

```
+--------------------------------------------------------------------------------------------------------+
| 1. php artisan install:api                                                                             |
+--------------------------------------------------------------------------------------------------------+
| • Fungsi: Mengaktifkan ekosistem API pada arsitektur "Slim Skeleton" Laravel 11.                       |
| • Berkas yang dibuat: routes/api.php, database/migrations/..._create_personal_access_tokens_table.php  |
| • Berkas yang dimodifikasi: bootstrap/app.php (menambahkan rute api ke method withRouting).            |
| • Package yang diinstal otomatis: laravel/sanctum via Composer.                                        |
+--------------------------------------------------------------------------------------------------------+
| 2. php artisan make:controller Api/PortfolioController --api                                           |
+--------------------------------------------------------------------------------------------------------+
| • Flag --api: Menginstruksikan generator Artisan untuk hanya membuat 5 method standar RESTful API      |
|   (index, store, show, update, destroy), tanpa menyertakan method create() dan edit() yang khusus      |
|   untuk merender form HTML Blade.                                                                      |
| • Subfolder Api/: Otomatis membuatkan folder app/Http/Controllers/Api/ dan menetapkan namespace        |
|   App\Http\Controllers\Api secara benar.                                                               |
+--------------------------------------------------------------------------------------------------------+
| 3. php artisan route:list --path=api/portfolio                                                         |
+--------------------------------------------------------------------------------------------------------+
| • Flag --path: Memfilter tabel rute terminal agar hanya menampilkan URI yang diawali kata tertentu.    |
| • Flag --method=GET: Memfilter hanya method HTTP tertentu.                                             |
| • Manfaat: Menghemat waktu debugging rute tanpa harus menggulir ratusan rute bawaan framework.        |
+--------------------------------------------------------------------------------------------------------+
```

---

### 6. Peran Kritis Header `Accept: application/json`

Ini adalah konsep **_Content Negotiation_** pada protokol HTTP yang wajib dipahami oleh setiap backend developer:

* Saat aplikasi klien (Postman, Frontend Fetch, atau Mobile App) mengirimkan header:
  ```http
  Accept: application/json
  ```
  Klien sedang berkata kepada server: *"Hai Laravel, tolong respons permintaan saya dalam format data JSON, bukan dokumen HTML!"*
* **Apa Bedanya Jika Header Ini Tidak Disertakan?**
  Jika terjadi error autentikasi (HTTP 401) atau validasi gagal (HTTP 422), dan klien **tidak** mengirim header ini, Laravel menganggap request berasal dari browser biasa, sehingga Laravel akan mencoba melakukan **HTTP 302 Redirect** kembali ke halaman sebelumnya atau halaman login! Akibatnya, frontend JavaScript kamu akan mengalami error parsing atau CORS.
* **Aturan Emas:** Selalu sertakan header `Accept: application/json` di setiap pengujian Postman dan konfigurasi `fetch()` di frontend.

---

## 📚 GLOSARIUM ISTILAH PENTING & REFERENSI BELAJAR MANDIRI

### 1. Kamus Istilah Kunci (Glossary)

| Istilah | Penjelasan Konseptual | Mengapa Penting Diketahui? |
|:---|:---|:---|
| **REST (Representational State Transfer)** | Gaya arsitektur perangkat lunak yang mendefinisikan batasan (*constraints*) untuk membangun layanan web terdistribusi yang skalabel, menggunakan standar HTTP. **Bukan library atau framework** — ini adalah sekumpulan prinsip desain. | Dasar fundamental untuk membangun API yang dapat digunakan oleh klien apa pun: browser, aplikasi mobile, IoT, dll. |
| **HTTP Verb / Method** | "Kata kerja" standar protokol HTTP yang mendefinisikan jenis operasi yang diminta: `GET` (baca), `POST` (buat), `PUT`/`PATCH` (ubah), `DELETE` (hapus). | Penggunaan HTTP Verb yang benar dan konsisten adalah fondasi REST API yang baik dan mudah dipahami tim. |
| **HTTP Status Code** | Kode tiga digit yang dikembalikan server untuk menyatakan hasil dari sebuah request (contoh: `200 OK`, `201 Created`, `404 Not Found`, `422 Unprocessable Entity`, `500 Internal Server Error`). | Frontend harus memeriksa status code, bukan hanya isi respons, untuk menentukan apakah operasi berhasil atau gagal. |
| **JSON (JavaScript Object Notation)** | Format pertukaran data ringan berbasis teks yang mudah dibaca manusia dan mudah diurai mesin. Menjadi standar de-facto format respons API modern menggantikan XML. | Semua API modern (Google Maps, Twitter, Midtrans Payment) menggunakan format JSON untuk pertukaran data. |
| **API Resource (`JsonResource`)** | Kelas PHP di Laravel yang berfungsi sebagai lapisan transformasi (*transformation layer*) antara model Eloquent dan respons JSON akhir yang dikirimkan ke klien. | Memisahkan tanggung jawab (SRP) dan memungkinkan perubahan format respons di satu tempat yang berlaku untuk seluruh endpoint. |
| **Eager Loading (`with()`)** | Teknik Eloquent untuk memuat data relasi secara proaktif dalam satu (atau dua) query SQL yang efisien, menggantikan pemuatan relasi yang terjadi malas (*lazy*) satu per satu dalam loop. | Mencegah N+1 Query Problem yang dapat membuat API menjadi sangat lambat seiring bertambahnya data. |
| **N+1 Query Problem** | Anomali performa database di mana satu permintaan data induk memicu N permintaan tambahan untuk mengambil data relasi anak-anaknya, satu per satu, mengakibatkan jumlah total query sebesar `1 + N`. | Merupakan penyebab tersembunyi paling umum dari API yang lambat pada aplikasi dengan banyak data relasi. |
| **Route Prefix & Grouping** | Mekanisme Laravel untuk mengelompokkan beberapa rute di bawah URI awalan yang sama (`/api/portfolio/...`) agar terorganisir, mudah diatur middleware-nya sekaligus, dan mudah di-versioning. | Menjaga `routes/api.php` tetap rapi dan terstruktur saat jumlah endpoint mulai membesar. |
| **Stateless API** | Properti fundamental REST di mana server tidak menyimpan informasi tentang "siapa klien" antar request. Setiap request harus mandiri dan membawa semua informasi yang diperlukan (termasuk autentikasi jika dibutuhkan). | Memudahkan penskalaan server (*horizontal scaling*) karena setiap instance server dapat menangani request mana pun tanpa sinkronisasi state. |
| **`firstOrFail()`** | Method Eloquent yang mencari data pertama yang cocok; jika tidak ada yang cocok, ia otomatis melempar `ModelNotFoundException` yang dikonversi Laravel menjadi respons HTTP `404 Not Found`. | Menggantikan pola `find() lalu cek null manual` yang lebih verbose dan rawan bug. |

---

### 2. Tautan Referensi Belajar Terpilih

#### 🇮🇩 Referensi Berbahasa Indonesia (Mudah Dipahami untuk Pemula)
1. **[Niagahoster Blog — Apa Itu REST API? Panduan Lengkap untuk Pemula](https://www.niagahoster.co.id/blog/rest-api/)**  
   *Penjelasan konsep dasar REST API menggunakan analogi sehari-hari dan contoh nyata dari aplikasi populer.*
2. **[SantriKoding — Tutorial REST API Laravel 11 Lengkap](https://santrikoding.com/tutorial-laravel-11-rest-api)**  
   *Panduan step-by-step berbahasa Indonesia yang membangun REST API dari nol: routing, controller, resource, hingga pengujian.*
3. **[Web Programming UNPAS (WPU) — Tutorial REST API dengan Laravel](https://www.youtube.com/playlist?list=PLFIM0718LjIVU_b6F-pT2Aevy_pUe_r1c)**  
   *Seri video tutorial oleh Pak Sandhika Galih yang menjelaskan konsep REST API dalam konteks Laravel dengan gaya santai dan mudah diikuti.*
4. **[Petani Kode — Mengenal HTTP Method dan REST API](https://www.petanikode.com/rest-api/)**  
   *Artikel pengantar yang mengupas verb HTTP, URL naming convention REST, dan cara memeriksa respons API.*
5. **[Dicoding — Belajar Dasar Pemrograman Web (Modul REST API)](https://www.dicoding.com/academies/315)**  
   *Kursus terstruktur berbahasa Indonesia dengan sertifikat yang membahas fondasi web API secara komprehensif.*

#### 🌐 Referensi Resmi & Standar Global (Dokumentasi Utama)
1. **[Dokumentasi Resmi Laravel — Routing (API Routes)](https://laravel.com/docs/routing#api-routes)**  
   *Rujukan resmi untuk mendaftarkan rute API, menggunakan prefix, group, dan middleware.*
2. **[Dokumentasi Resmi Laravel — Controllers (API Resource Controllers)](https://laravel.com/docs/controllers#api-resource-controllers)**  
   *Panduan generator Artisan untuk membuat API Resource Controller beserta mapping HTTP verb ke method.*
3. **[Dokumentasi Resmi Laravel — Eloquent: API Resources](https://laravel.com/docs/eloquent-resources)**  
   *Dokumentasi lengkap `JsonResource`, koleksi resource, dan penggunaan `whenLoaded()` untuk conditional relationship.*
4. **[Postman Learning Center — Panduan Penggunaan Postman](https://learning.postman.com/docs/introduction/overview/)**  
   *Panduan resmi platform pengujian API paling populer di dunia.*
5. **[REST API Design Best Practices — Microsoft Azure Docs](https://learn.microsoft.com/en-us/azure/architecture/best-practices/api-design)**  
   *Panduan standar industri kelas enterprise untuk merancang REST API yang konsisten, skalabel, dan mudah digunakan.*

---

*Dokumen ini adalah panduan belajar, bukan soal ujian. Manfaatkan semua referensi yang tersedia dan jangan ragu untuk bertanya kepada dosen/asisten praktikum jika ada yang belum dipahami.* 🚀
