# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 4B
## Desain Database, Migration, Eloquent Model & Seeder
### Studi Kasus: Website Portofolio Mahasiswa

---

> **Konteks Milestone:**
> Pada milestone sebelumnya (**BE-1a**), kamu sudah berhasil menginstal Laravel dan menghubungkannya ke database MySQL.
> Sekarang, saatnya mengubah rancangan data portofolio dari **Milestone FE-3** menjadi **tabel database terstruktur**,
> **model Eloquent berelasi**, serta **seeder data otomatis**.
>
> **Posisi Milestone ini:**
> ```
> FE-1 s/d FE-3 (Frontend Portofolio) ✅
>          ↓
> BE-1a (Setup Laravel & DB) ✅
>          ↓
> BE-1b (Migration, Model & Seeder) ← KAMU DI SINI
>          ↓
> BE-2 (RESTful API) → INT-1 (Integrasi Fetch ke Frontend)
> ```

---

| Info Tugas | Keterangan |
| :--- | :--- |
| **Kode Latihan** | **Latihan 4b (BE-1b)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-4b_DatabaseModel`** |
| **Topik Utama** | Database Migration, Eloquent ORM, Many-to-Many Relationships, dan Seeder |
| **Framework & Database** | **Laravel 10 / 11 + MySQL** (PHP 8.2 s/d 8.4) |
| **Output yang Dikumpulkan** | Skema 7 tabel database portofolio dengan relasi pivot many-to-many, Model Eloquent lengkap, dan data dummy terisi otomatis via Seeder di branch `Lat-4b_DatabaseModel` |
| **Prasyarat** | Telah menyelesaikan dan lulus Latihan 4a |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan milestone ini, kamu diharapkan mampu:
1. Merancang skema relasi basis data (**Entity Relationship Diagram / ERD**) untuk sistem portofolio personal.
2. Membuat dan memodifikasi file **Laravel Migration** dengan tipe data, batasan (*constraints*), dan foreign key yang tepat.
3. Memahami dan menerapkan konvensi penamaan standar Laravel (*naming conventions*).
4. Mendefinisikan **Model Eloquent** dan memetakan relasi antar entitas (`hasMany`, `belongsTo`, `belongsToMany`).
5. Membangun **Database Seeder & Factory** menggunakan pustaka **Faker** untuk mengisi puluhan data realistis dalam hitungan detik.
6. Menguji dan memverifikasi data relasi menggunakan **Artisan Tinker** dan GUI Database (phpMyAdmin/TablePlus).

---

## 📚 REFERENSI BELAJAR

### Dokumentasi Resmi & Artikel Online

| Prioritas | Judul Artikel | Tautan | Bahasa |
| :---: | :--- | :--- | :---: |
| ⭐ Utama | Dokumentasi Resmi: Laravel Migrations | https://laravel.com/docs/migrations | EN |
| ⭐ Utama | Dokumentasi Resmi: Eloquent ORM & Relationships | https://laravel.com/docs/eloquent-relationships | EN |
| ⭐ Utama | Dokumentasi Resmi: Database Seeding & Factories | https://laravel.com/docs/seeding | EN |
| 📖 Bacaan | Panduan Migration Laravel Lengkap | https://www.niagahoster.co.id/blog/migration-laravel/ | 🇮🇩 ID |
| 📖 Bacaan | Memahami Relasi Eloquent (One to Many, Many to Many) | https://medium.com/@achmad_fatoni/memahami-relasi-eloquent-laravel-c88fbeea4c94 | 🇮🇩 ID |
| 📖 Bacaan | Cara Mengisi Data Dummy dengan Seeder & Faker Laravel | https://santrikoding.com/tutorial-laravel-10-database-seeder-dan-faker | 🇮🇩 ID |

### Video Tutorial Rekomendasi (YouTube)

| No | Materi Video | Channel | Tautan | Bahasa |
| :---: | :--- | :--- | :--- | :---: |
| 1 | **Laravel 10: Migration & Skema Database** | Web Programming UNPAS | https://www.youtube.com/watch?v=kY1Zp-f0j9M | 🇮🇩 |
| 2 | **Laravel 10: Eloquent ORM & Model Relationships** | Web Programming UNPAS | https://www.youtube.com/watch?v=F0f57kO_o8c | 🇮🇩 |
| 3 | **Laravel 10: Factory & Database Seeder (Faker)** | Web Programming UNPAS | https://www.youtube.com/watch?v=5r4Fj7zQ5Yc | 🇮🇩 |
| 4 | Many-to-Many Relationships & Pivot Tables in Laravel | Program With Gio | https://www.youtube.com/watch?v=F1kL_m2t1_4 | EN |

---

## 📐 ARSITEKTUR BASIS DATA (ERD)

Berikut adalah struktur 7 tabel yang harus kamu bangun di Laravel:

```
+--------------------+        +---------------------+        +--------------------+
|      profiles      |        |      projects       |        |       skills       |
+--------------------+        +---------------------+        +--------------------+
| id (PK)            |        | id (PK)             |        | id (PK)            |
| full_name          |        | title               |        | name               |
| headline           |        | slug (unique)       |        | category           |
| bio                |        | summary             |        | level              |
| photo_url          |        | description         |        | icon               |
| cv_url             |        | thumbnail_url       |        +--------------------+
| email              |        | demo_url            |                  |
| phone              |        | github_url          |                  | (Many-to-Many)
| location           |        | is_featured         |                  |
| github_url         |        +---------------------+                  |
| linkedin_url       |                   |                             |
| instagram_url      |                   +--------------+--------------+
+--------------------+                                  |
                                              +-------------------+
                                              |   project_skill   | (Pivot Table)
                                              +-------------------+
                                              | project_id (FK)   |
                                              | skill_id (FK)     |
                                              +-------------------+

+--------------------+        +---------------------+        +--------------------+
|    experiences     |        |    certificates     |        |      messages      |
+--------------------+        +---------------------+        +--------------------+
| id (PK)            |        | id (PK)             |        | id (PK)            |
| title              |        | title               |        | sender_name        |
| organization       |        | issuer              |        | sender_email       |
| type               |        | issued_date         |        | subject            |
| start_date         |        | credential_url      |        | body               |
| end_date           |        | description         |        | is_read            |
| is_current         |        +---------------------+        +--------------------+
| description        |
+--------------------+
```

---

## 🛠️ LANGKAH PENGERJAAN

### TAHAP 1: Membuat File Migration & Model

Dalam standar industri pengembangan Laravel, ada dua cara dalam membangkitkan berkas model dan migrasi:

```
+-------------------------------------------------------------------------------+
| DUA PENDEKATAN MEMBUAT MODEL & MIGRATION                                      |
+-------------------------------------------------------------------------------+
| Jalur 1: Prosedural Manual (Dua Langkah Terpisah)                             |
| 1. Bikin migration dulu: `php artisan make:migration create_profiles_table`    |
| 2. Nanti bikin modelnya terpisah: `php artisan make:model Profile`           |
| • Kelebihan: Mahasiswa melihat dengan jelas bahwa migration dan model adalah  |
|   dua entitas fisik file yang berbeda fungsinya.                              |
+-------------------------------------------------------------------------------+
| Jalur 2: Cara Cepat Standar Industri (Artisan Super-Flags)                   |
| Eksekusi 1 detik: `php artisan make:model Profile -m`                         |
| • Flag `-m` otomatis membuat file Model berserta file Migration-nya!          |
| • Laravel otomatis menjamakkan nama tabel (Model `Profile` -> Tabel `profiles`)|
| • Menghilangkan risiko saltik (typo) antara nama model dan tabelnya.          |
+-------------------------------------------------------------------------------+
```

#### ⚡ Cheat Sheet Artisan Flag Standar Industri:
Ketika membuat model di dunia kerja, para programmer profesional jarang mengetik perintah berkali-kali. Mereka memanfaatkan flag gabungan:
- `php artisan make:model Project -m` ➔ Model + **M**igration.
- `php artisan make:model Project -mf` ➔ Model + **M**igration + **F**actory.
- `php artisan make:model Project -mfs` ➔ Model + **M**igration + **F**actory + **S**eeder.
- `php artisan make:model Project -a` ➔ **A**ll-in-One! (Model, Migration, Factory, Seeder, Resource Controller, Form Request, Policy).

---

#### Praktik Eksekusi (Pilih Salah Satu Jalur):

**Jika Menggunakan Jalur 1 (Prosedural Terpisah):**
```bash
php artisan make:migration create_profiles_table
php artisan make:migration create_skills_table
php artisan make:migration create_projects_table
php artisan make:migration create_project_skill_table
php artisan make:migration create_experiences_table
php artisan make:migration create_certificates_table
php artisan make:migration create_messages_table
```

**Atau Jika Menggunakan Jalur 2 (Cara Cepat Industri):**
```bash
# Model + Migration sekaligus:
php artisan make:model Profile -m
php artisan make:model Skill -m
php artisan make:model Project -m
php artisan make:model Experience -m
php artisan make:model Certificate -m
php artisan make:model Message -m

# Khusus tabel pivot (hanya butuh migration karena tidak punya model sendiri):
php artisan make:migration create_project_skill_table
```

Semua berkas migrasi akan muncul di direktori `database/migrations/`.

---

### TAHAP 2: Mengisi Skema Kolom pada File Migration

Buka setiap file migrasi yang baru dibuat dan isi metode `up()` sesuai spesifikasi berikut:

#### 1. File `..._create_profiles_table.php`
```php
public function up(): void
{
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->string('full_name');
        $table->string('headline'); // Contoh: "Junior Web Developer | Informatics Student"
        $table->text('bio');
        $table->string('photo_url')->nullable();
        $table->string('cv_url')->nullable();
        $table->string('email');
        $table->string('phone')->nullable();
        $table->string('location')->nullable();
        $table->string('github_url')->nullable();
        $table->string('linkedin_url')->nullable();
        $table->string('instagram_url')->nullable();
        $table->timestamps();
    });
}
```

#### 2. File `..._create_skills_table.php`
```php
public function up(): void
{
    Schema::create('skills', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Contoh: "Laravel", "Tailwind CSS"
        $table->enum('category', ['Frontend', 'Backend', 'Database', 'Tools']);
        $table->enum('level', ['Beginner', 'Intermediate', 'Advanced'])->default('Intermediate');
        $table->string('icon')->nullable(); // Class icon / SVG identifier
        $table->timestamps();
    });
}
```

#### 3. File `..._create_projects_table.php`
```php
public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique(); // Untuk URL ramah SEO, misal: "sistem-kasus-web"
        $table->string('summary'); // Deskripsi 1-2 baris untuk kartu portofolio
        $table->text('description'); // Penjelasan lengkap proyek
        $table->string('thumbnail_url')->nullable();
        $table->string('demo_url')->nullable();
        $table->string('github_url')->nullable();
        $table->boolean('is_featured')->default(false); // Flag untuk ditampilkan di headline
        $table->timestamps();
    });
}
```

#### 4. File `..._create_project_skill_table.php` (Tabel Pivot)

Perhatikan bagaimana foreign key dituliskan dalam Laravel:

```
+-------------------------------------------------------------------------------+
| DUA CARA PENULISAN FOREIGN KEY DI LARAVEL                                     |
+-------------------------------------------------------------------------------+
| Cara 1: Sintaks Klasik / Prosedural (Eksplisit)                               |
| $table->unsignedBigInteger('project_id');                                     |
| $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');|
| • Kelebihan: Sangat gamblang terlihat referensi tabel dan kolom targetnya.    |
+-------------------------------------------------------------------------------+
| Cara 2: Sintaks Modern Standar Industri (Laravel Fluent Shorthand)            |
| $table->foreignId('project_id')->constrained()->cascadeOnDelete();           |
| • Kelebihan: Ringkas, ekspresif, dan otomatis mendeteksi nama tabel target     |
|   dari prefix `project_` (mengasumsikan tabel `projects` dan kolom `id`).      |
+-------------------------------------------------------------------------------+
```

Gunakan sintaks modern standar industri berikut pada file migrasi pivot:
```php
public function up(): void
{
    Schema::create('project_skill', function (Blueprint $table) {
        $table->id();
        // Standar Industri: Ringkas, otomatis membaca tabel induk & cascade delete
        $table->foreignId('project_id')->constrained()->cascadeOnDelete();
        $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
        $table->timestamps();
    });
}
```

#### 5. File `..._create_experiences_table.php`
```php
public function up(): void
{
    Schema::create('experiences', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Contoh: "Staff Divisi IT", "Asisten Praktikum", "Mahasiswa"
        $table->string('organization'); // Nama kampus / instansi / organisasi
        $table->enum('type', ['Pendidikan', 'Organisasi', 'Magang', 'Kerja']);
        $table->date('start_date');
        $table->date('end_date')->nullable(); // Null jika saat ini masih aktif
        $table->boolean('is_current')->default(false);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
```

#### 6. File `..._create_certificates_table.php`
```php
public function up(): void
{
    Schema::create('certificates', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Nama sertifikat / penghargaan
        $table->string('issuer'); // Lembaga penerbit (Dicoding, BNSP, Coursera, dll)
        $table->date('issued_date');
        $table->string('credential_url')->nullable(); // Tautan verifikasi sertifikat
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
```

#### 7. File `..._create_messages_table.php`
```php
public function up(): void
{
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->string('sender_name');
        $table->string('sender_email');
        $table->string('subject');
        $table->text('body');
        $table->boolean('is_read')->default(false);
        $table->timestamps();
    });
}
```

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi 7 Berkas Migration & Skema Blueprint
> Sebelum mengeksekusi migrasi ke MySQL (Tahap 3), pastikan seluruh skema kolom sudah terdefinisi tanpa typo:
>
> | No | Komponen Uji | File / Folder | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Keberadaan 7 File Migration | Folder `database/migrations/` | Terdapat file migrasi untuk: `profiles`, `skills`, `projects`, `project_skill`, `experiences`, `certificates`, `messages` | Buat file yang kurang menggunakan `php artisan make:migration create_nama_table` |
> | 2 | Urutan Eksekusi Tabel Induk vs Pivot | Cek timestamp prefix nama file | Migrasi `create_projects_table` dan `create_skills_table` berada **SEBELUM** `create_project_skill_table` | Rename timestamp file pivot agar berada di urutan setelah tabel induknya |
> | 3 | Integritas Foreign Key Pivot | File `...create_project_skill_table.php` | Memuat `foreignId('project_id')->constrained()->cascadeOnDelete()` dan `foreignId('skill_id')->constrained()->cascadeOnDelete()` | Perbaiki penulisan relasi cascade sesuai panduan Tahap 2 |
>
> ⛔ **JANGAN JALANKAN MIGRASI SEBELUM SELURUH FILE MIGRATION TERSIMPAN RAPI!**

---

### TAHAP 3: Menjalankan Eksekusi Migrasi Database

Setelah semua kode migrasi selesai disimpan, jalankan perintah migrasi berikut di terminal:

```bash
php artisan migrate:fresh
```

Periksa hasilnya di phpMyAdmin atau TablePlus. Kamu harus melihat 7 tabel baru di atas telah terbentuk dengan tipe data dan index yang sesuai.

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Eksekusi Migrasi Database
> Sebelum membuat Model Eloquent (Tahap 4), pastikan tabel fisik benar-benar tercipta di MySQL:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Status Eksekusi Migrasi | `php artisan migrate:status` | Semua migrasi berstatus `Ran` (Batch 1), tidak ada tulisan `Pending` | Jalankan `php artisan migrate:fresh` |
> | 2 | Fisik Tabel di GUI Database | Buka phpMyAdmin / TablePlus di database `portofolio_web` | Terdapat total minimal 11 tabel (4 tabel bawaan Laravel + 7 tabel portofolio baru) | Cek error terminal: jika error `Foreign key constraint incorrectly formed`, cek urutan migrasi di Checkpoint 1 |
>
> ⛔ **JANGAN LANJUTKAN KE MODEL JIKA TABEL DI DATABASE BELUM TERBENTUK SEMPURNA!**

---

### TAHAP 4: Membuat Model Eloquent & Definisi Relasi

Buat Model Eloquent di folder `app/Models/` dengan perintah:

```bash
php artisan make:model Profile
php artisan make:model Skill
php artisan make:model Project
php artisan make:model Experience
php artisan make:model Certificate
php artisan make:model Message
```

Buka masing-masing Model dan tentukan `$guarded` atau `$fillable`, serta relasi kuncinya:

#### 1. Model `app/Models/Project.php`
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi Many-to-Many: 1 Proyek menggunakan banyak Skill
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'project_skill');
    }
}
```

#### 2. Model `app/Models/Skill.php`
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi Many-to-Many: 1 Skill digunakan di banyak Proyek
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_skill');
    }
}
```

#### 3. Model lainnya (`Profile.php`, `Experience.php`, `Certificate.php`, `Message.php`):
Cukup tambahkan `protected $guarded = ['id'];` pada masing-masing kelas model tersebut.

---

### 🛡️ KEAMANAN INDUSTRI: MASS ASSIGNMENT VULNERABILITY (`$fillable` VS `$guarded`)

Ketika membuat Model Eloquent, kamu pasti melihat dua opsi proteksi data:

```
+-------------------------------------------------------------------------------+
| MEMAHAMI MASS ASSIGNMENT DI DUNIA KERJA                                       |
+-------------------------------------------------------------------------------+
| Opsi A: Blacklist ($guarded)                                                  |
| protected $guarded = ['id'];                                                  |
| • Artinya: "Semua kolom boleh diisi secara massal, KECUALI kolom 'id'".       |
| • Kelebihan: Cepat untuk prototyping dan proses seeding internal.             |
| • Risiko: Jika digunakan pada input publik (misal: formulir kontak/register), |
|   hacker bisa menyisipkan parameter tak terduga seperti `is_admin=true`!      |
+-------------------------------------------------------------------------------+
| Opsi B: Whitelist ($fillable) — STANDAR INDUSTRI UNTUK INPUT USER             |
| protected $fillable = ['sender_name', 'sender_email', 'subject', 'body'];     |
| • Artinya: "HANYA kolom-kolom ini yang diizinkan masuk ke database".          |
| • Kelebihan: Sangat aman! Kolom lain (seperti `is_read`, `role`) akan otomatis|
|   dibuang oleh Eloquent meskipun dikirim oleh peretas.                        |
+-------------------------------------------------------------------------------+
```

> 💡 **Best Practice Industri:**  
> Untuk tabel yang **murni menerima input langsung dari pengunjung website** (seperti tabel `messages`), utamakan menggunakan **`$fillable`**. Untuk tabel master yang dikelola sendiri saat seeding (seperti `skills`, `projects`), menggunakan `$guarded = ['id']` dapat diterima untuk fleksibilitas.

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Model Eloquent & Relasi Many-to-Many
> Sebelum menyusun kode Seeder (Tahap 5), pastikan seluruh kelas Model telah memetakan relasi secara benar:
>
> | No | Komponen Uji | File / Folder | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Keberadaan 6 Model | Folder `app/Models/` | Terdapat file: `Profile.php`, `Skill.php`, `Project.php`, `Experience.php`, `Certificate.php`, `Message.php` | Jalankan `php artisan make:model NamaModel` untuk yang belum ada |
> | 2 | Proteksi Mass Assignment | Setiap file Model | Terdapat properti `$guarded = ['id'];` atau array `$fillable` | Tambahkan baris proteksi atribut pada kelas Model |
> | 3 | Definisi Relasi Many-to-Many | `Project.php` & `Skill.php` | `Project` memiliki method `skills()` dan `Skill` memiliki method `projects()`, keduanya memanggil `belongsToMany` | Periksa nama tabel pivot `'project_skill'` sebagai argumen kedua method |
>
> ⛔ **JANGAN LANJUTKAN KE SEEDER JIKA RELASI MODEL BELUM DITULIS!**

---

### TAHAP 5: Membuat Database Seeder & Data Dummy Realistis

Buat seeder utama untuk mengisi data portofolio awal:

```bash
php artisan make:seeder PortfolioSeeder
```

Buka file `database/seeders/PortfolioSeeder.php` dan isi dengan data dummy riil:

```php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Certificate;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Profil Mahasiswa
        Profile::create([
            'full_name'     => 'Nama Lengkap Mahasiswa', // GANTI DENGAN DATA ASLI ANDA
            'headline'      => 'Informatics Student | Aspiring Web Developer',
            'bio'           => 'Mahasiswa Teknik Informatika yang bersemangat dalam pengembangan web modern, full-stack development, dan desain antarmuka responsif.',
            'photo_url'     => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
            'cv_url'        => 'https://example.com/cv.pdf',
            'email'         => 'mahasiswa@example.com',
            'phone'         => '081234567890',
            'location'      => 'Bandung, Indonesia',
            'github_url'    => 'https://github.com',
            'linkedin_url'  => 'https://linkedin.com',
            'instagram_url' => 'https://instagram.com',
        ]);

        // 2. Data Skills (Minimal 6 Skill dalam berbagai kategori)
        $skillHtml = Skill::create(['name' => 'HTML5', 'category' => 'Frontend', 'level' => 'Advanced']);
        $skillCss  = Skill::create(['name' => 'Tailwind CSS', 'category' => 'Frontend', 'level' => 'Advanced']);
        $skillJs   = Skill::create(['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 'Intermediate']);
        $skillPhp  = Skill::create(['name' => 'PHP', 'category' => 'Backend', 'level' => 'Intermediate']);
        $skillLrv  = Skill::create(['name' => 'Laravel', 'category' => 'Backend', 'level' => 'Intermediate']);
        $skillSql  = Skill::create(['name' => 'MySQL', 'category' => 'Database', 'level' => 'Intermediate']);
        $skillGit  = Skill::create(['name' => 'Git & GitHub', 'category' => 'Tools', 'level' => 'Advanced']);

        // 3. Data Projects (Minimal 3 Proyek) + Hubungkan dengan Skills
        $proj1 = Project::create([
            'title'         => 'Aplikasi Portofolio Personal Responsif',
            'slug'          => Str::slug('Aplikasi Portofolio Personal Responsif'),
            'summary'       => 'Website portofolio modern menggunakan Tailwind CSS dan integrasi REST API Laravel.',
            'description'   => 'Proyek website satu halaman yang memamerkan hasil karya, pengalaman, dan keahlian dengan tampilan mobile-first.',
            'thumbnail_url' => 'https://placehold.co/640x360',
            'demo_url'      => 'https://demo.example.com',
            'github_url'    => 'https://github.com/mahasiswa/portfolio',
            'is_featured'   => true,
        ]);
        // Menghubungkan Project 1 dengan Skill terkait via Pivot Table:
        // TIP STANDAR INDUSTRI: Gunakan sync() daripada attach() agar id relasi tidak terduplikasi jika seeder diulang
        $proj1->skills()->sync([$skillHtml->id, $skillCss->id, $skillJs->id]);

        $proj2 = Project::create([
            'title'         => 'Sistem Informasi Kasir Sederhana',
            'slug'          => Str::slug('Sistem Informasi Kasir Sederhana'),
            'summary'       => 'Aplikasi desktop kasir dengan fitur katalog barang, keranjang, dan cetak struk.',
            'description'   => 'Aplikasi dibangun menggunakan pemrograman terstruktur dengan penghitungan diskon dinamis.',
            'thumbnail_url' => 'https://placehold.co/640x360',
            'demo_url'      => null,
            'github_url'    => 'https://github.com/mahasiswa/kasir-app',
            'is_featured'   => false,
        ]);
        $proj2->skills()->attach([$skillGit->id]);

        $proj3 = Project::create([
            'title'         => 'RESTful API Manajemen Pengguna',
            'slug'          => Str::slug('RESTful API Manajemen Pengguna'),
            'summary'       => 'Backend layanan microservice dengan otentikasi Sanctum dan validasi form.',
            'description'   => 'Endpoint JSON terstandarisasi untuk mengelola data anggota organisasi kampus.',
            'thumbnail_url' => 'https://placehold.co/640x360',
            'demo_url'      => null,
            'github_url'    => 'https://github.com/mahasiswa/api-service',
            'is_featured'   => true,
        ]);
        $proj3->skills()->attach([$skillPhp->id, $skillLrv->id, $skillSql->id]);

        // 4. Data Experiences (Pendidikan & Organisasi)
        Experience::create([
            'title'        => 'Mahasiswa S1 Teknik Informatika',
            'organization' => 'Nama Universitas Anda',
            'type'         => 'Pendidikan',
            'start_date'   => '2023-09-01',
            'end_date'     => null,
            'is_current'   => true,
            'description'  => 'Mempelajari algoritma pemrograman, rekayasa perangkat lunak, dan teknologi web.',
        ]);

        Experience::create([
            'title'        => 'Staff Divisi Hubungan Masyarakat',
            'organization' => 'Himpunan Mahasiswa Informatika',
            'type'         => 'Organisasi',
            'start_date'   => '2024-01-10',
            'end_date'     => null,
            'is_current'   => true,
            'description'  => 'Mengelola publikasi kegiatan akademik dan menyelenggarakan webinar teknologi.',
        ]);

        // 5. Data Certificates
        Certificate::create([
            'title'          => 'Belajar Dasar Pemrograman Web',
            'issuer'         => 'Dicoding Academy',
            'issued_date'    => '2024-03-15',
            'credential_url' => 'https://dicoding.com/certificates/EXAMPLE123',
            'description'    => 'Menyelesaikan modul pengantar HTML, CSS, dan dasar JavaScript.',
        ]);
    }
}
```

Panggil `PortfolioSeeder` di dalam `database/seeders/DatabaseSeeder.php`:
```php
public function run(): void
{
    $this->call([
        PortfolioSeeder::class,
    ]);
}
```

Jalankan perintah pengisian data sekaligus migrasi ulang:
```bash
php artisan migrate:fresh --seed
```

Jika berhasil, kamu akan melihat pesan: `Database seeding completed successfully.` ✅

---

> ### 🛑 GATE CHECKPOINT 4: Verifikasi Database Seeder & Populasi Data
> Sebelum menguji relasi di Tinker (Tahap 6), pastikan seeder berhasil mengeksekusi pengisian data tanpa kendala:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Status Eksekusi Seeder | `php artisan migrate:fresh --seed` | Muncul pesan hijau: `Database seeding completed successfully.` | Jika error `Foreign key constraint fails`, pastikan seeder mengisi tabel `skills` dan `projects` SEBELUM mengisi `project_skill` |
> | 2 | Populasi Data di Database | Buka tabel `profiles` dan `projects` di phpMyAdmin/TablePlus | Tabel `profiles` berisi 1 baris profil, `projects` berisi minimal 3 proyek, dan `project_skill` terisi ID relasinya | Periksa pemanggilan seeder di `database/seeders/DatabaseSeeder.php` |
>
> ⛔ **JANGAN LANJUTKAN KE TINKER JIKA SEEDER BELUM SELESAI DENGAN SUKSES!**

---

### TAHAP 6: Pengujian Relasi Menggunakan Artisan Tinker

Uji apakah relasi many-to-many berfungsi dengan benar:

```bash
php artisan tinker
```

Lalu ketikkan perintah PHP interaktif ini:
```php
// Ambil proyek pertama beserta skill yang digunakannya:
$project = App\Models\Project::with('skills')->first();
$project->title;
$project->skills->pluck('name'); // Harus memunculkan daftar nama skill!

// Keluar dari tinker:
exit
```
Ambil screenshot terminal saat menjalankan Tinker ini sebagai salah satu bukti tugas!

---

> ### 🛑 GATE CHECKPOINT 5: Verifikasi Relasi Many-to-Many di Artisan Tinker
> Sebelum menyiapkan berkas tugas akhir, pastikan hubungan antar-tabel Eloquent bekerja dua arah:
>
> | No | Komponen Uji | Perintah di Tinker (`php artisan tinker`) | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Relasi Project ➔ Skills | `App\Models\Project::first()->skills->pluck('name');` | Mengembalikan koleksi nama-nama skill (misal: `["Tailwind CSS", "Laravel"]`) | Cek nama method `skills()` di model `Project.php` |
> | 2 | Relasi Balik Skill ➔ Projects | `App\Models\Skill::first()->projects->pluck('title');` | Mengembalikan koleksi judul proyek yang menggunakan skill tersebut | Cek nama method `projects()` di model `Skill.php` |
>
> ⛔ **JANGAN LANJUTKAN SEBELUM KEDUA ARAH RELASI MENGEMBALIKAN DATA VALID!**

---

## 🧪 PENGUJIAN INTEGRASI KESELURUHAN (HOLISTIC END-TO-END SANITY TEST)

Sebelum melakukan `git commit` dan `git push`, luangkan waktu **5 menit** untuk menjalankan 5 langkah audit pra-terbang menyeluruh berikut:

```
                  ALUR AUDIT PENGUJIAN KESELURUHAN (LAT-4B)
[1. Fresh & Seed] ──► [2. Hitung Rekor] ──► [3. Uji Cascade] ──► [4. Visual DB] ──► [5. Git Security]
  Eksekusi Ulang        Tinker Audit        Integritas Pivot       Screenshot         .env Protected
```

### Prosedur 5 Langkah Audit Pra-Terbang:

#### Langkah 1: Audit Kehandalan Migrasi Ulang dari Titik Nol
Uji apakah seluruh skema migrasi dan seeder kamu bisa direproduksi ulang tanpa error:
```bash
php artisan migrate:fresh --seed
```
* **Kondisi Lolos 🟢:** Seluruh tabel di-drop, dibuat ulang, dan data seeder terisi penuh dengan pesan sukses.

#### Langkah 2: Audit Kuantitatif Jumlah Rekor via Tinker One-Liner
Jalankan di terminal:
```bash
php artisan tinker --execute="echo 'Profil: '.App\Models\Profile::count().' | Skill: '.App\Models\Skill::count().' | Proyek: '.App\Models\Project::count().' | Pivot: '.DB::table('project_skill')->count().' | Exp: '.App\Models\Experience::count().' | Cert: '.App\Models\Certificate::count();"
```
* **Kondisi Lolos 🟢:** 
  * Profil $\ge 1$
  * Skill $\ge 6$
  * Proyek $\ge 3$
  * Pivot `project_skill` $\ge 6$
  * Experience $\ge 2$
  * Certificate $\ge 1$

#### Langkah 3: Audit Integritas Relasi & Cascade Delete
Uji apakah penghapusan proyek otomatis membersihkan baris pivot tanpa error SQL:
```bash
php artisan tinker --execute="$p = App\Models\Project::first(); $id = $p->id; $p->delete(); echo 'Sisa pivot proyek ini: ' . DB::table('project_skill')->where('project_id', $id)->count();"
```
* **Kondisi Lolos 🟢:** Menampilkan `Sisa pivot proyek ini: 0` (aturan `onDelete('cascade')` berhasil bekerja melindungi integritas data!).
* *Catatan:* Setelah uji cascade ini, jalankan `php artisan db:seed --class=PortfolioSeeder` kembali untuk memulihkan data yang dihapus saat pengujian.

#### Langkah 4: Audit Visual Database GUI
Buka TablePlus atau phpMyAdmin:
* **Kondisi Lolos 🟢:** Ambil screenshot yang menampilkan struktur tabel dan beberapa isi baris data realistis untuk dilampirkan di `README.md`.

#### Langkah 5: Audit Keamanan Git & Kebocoran `.env`
Jalankan di terminal:
```bash
git status
```
* **Kondisi Lolos 🟢:** Berkas `.env` **TIDAK PERNAH** muncul dalam status git. Hanya `.env.example` yang boleh di-track.

---

## ✅ CHECKLIST EVALUASI MANDIRI MAHASISWA

Gunakan tabel ini untuk memeriksa pekerjaanmu **sebelum mengumpulkan**.  
Format evaluasi ini digunakan oleh dosen/asisten praktikum untuk penilaian tugas.

### A. Migrasi & Skema Tabel Basis Data (30 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
| :--: | :--- | :--- | :---: |
| 1 | **Keberadaan 7 Tabel** | Tabel `profiles`, `skills`, `projects`, `project_skill`, `experiences`, `certificates`, `messages` terbentuk di database MySQL | [ ] |
| 2 | **Kolom Unik Slug** | Kolom `slug` pada tabel `projects` berstatus `UNIQUE` | [ ] |
| 3 | **Foreign Key & Cascade** | Tabel pivot `project_skill` memiliki dua foreign key (`project_id` & `skill_id`) dengan aturan `onDelete('cascade')` | [ ] |
| 4 | **Tipe Data & Enum Sesuai** | Kategori skill menggunakan tipe enum (`Frontend`, `Backend`, `Database`, `Tools`) dan status pesan memiliki `is_read` boolean | [ ] |
| 5 | **Perintah Migrasi Sukses** | Perintah `php artisan migrate:fresh` berjalan mulus tanpa error foreign key atau syntax error | [ ] |

### B. Model Eloquent & Relasi (25 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
| :--: | :--- | :--- | :---: |
| 6 | **Struktur Model Lengkap** | Tersedia berkas model di `app/Models/` untuk semua entitas | [ ] |
| 7 | **Proteksi Atribut Model** | Model mengonfigurasi `$guarded = ['id'];` atau mendaftarkan `$fillable` secara benar | [ ] |
| 8 | **Relasi Many-to-Many di Project** | Method `skills()` di `Project.php` memanggil `$this->belongsToMany(Skill::class, 'project_skill')` | [ ] |
| 9 | **Relasi Invers di Skill** | Method `projects()` di `Skill.php` memanggil `$this->belongsToMany(Project::class, 'project_skill')` | [ ] |
| 10 | **Verifikasi via Tinker** | Perintah `$project->skills` di `php artisan tinker` mengembalikan koleksi objek skill tanpa error | [ ] |

### C. Database Seeder & Data Realistis (25 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
| :--: | :--- | :--- | :---: |
| 11 | **Seeder Berjalan Lancar** | Perintah `php artisan db:seed` atau `php artisan migrate:fresh --seed` selesai dengan status sukses | [ ] |
| 12 | **Kelengkapan Data Profil** | Tabel `profiles` terisi 1 data lengkap dengan bio dan tautan sosial media | [ ] |
| 13 | **Minimal 6 Skill** | Tabel `skills` terisi minimal 6 record skill dari kategori yang bervariasi | [ ] |
| 14 | **Minimal 3 Proyek Terhubung** | Tabel `projects` terisi minimal 3 proyek, dan tabel `project_skill` terisi data relasinya | [ ] |
| 15 | **Timeline & Sertifikat Terisi** | Tabel `experiences` minimal 2 data dan `certificates` minimal 1 data terisi | [ ] |

### D. Version Control, Keamanan & Aturan Branch (20 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
| :--: | :--- | :--- | :---: |
| 16 | **Visibilitas Repository PUBLIC** | Repository GitHub berstatus **PUBLIC** (dapat diakses langsung tanpa login/invite) | [ ] |
| 17 | **Nama Branch Sesuai (`Lat-4b_DatabaseModel`)** | Kode latihan ini berada di branch persis bernama **`Lat-4b_DatabaseModel`** | [ ] |
| 18 | **Commit Git Jelas** | Ada riwayat commit Git di repository dengan pesan deskriptif (misal: `feat: BE-1b database migration and seeders`) | [ ] |
| 19 | **Dokumentasi ERD / Skema di README** | File `README.md` memuat penjelasan skema tabel atau diagram relasi | [ ] |
| 20 | **Tangkapan Layar Database & Tinker** | `README.md` menyertakan screenshot tabel database di phpMyAdmin/TablePlus dan hasil eksekusi Tinker | [ ] |
| 21 | **Keamanan `.env` Terjaga** | File `.env` tetap **tidak ada** di repositori GitHub publik | [ ] |

---

## 💡 TIPS & TRIK PENGERJAAN

### Tips Mencegah Error Foreign Key
- **Urutan itu penting:** Saat membuat migration, tabel induk (`projects` dan `skills`) harus dibuat **sebelum** tabel anak/pivot (`project_skill`). Jika terbalik, Laravel akan melempar error `Foreign key constraint is incorrectly formed`.
- **Nama tabel pivot:** Konvensi default Laravel untuk tabel pivot adalah gabungan nama kedua model secara alfabetis dan bentuk tunggal (*singular*): `project` dan `skill` menjadi `project_skill`.

### Perintah Sakti untuk Mengulang dari Nol
Jika kamu melakukan kesalahan ketik pada kolom migration, **jangan ubah manual langsung di phpMyAdmin**. Cukup edit file migrasi di VS Code, lalu jalankan:
```bash
php artisan migrate:fresh --seed
```
Perintah ini akan menghapus seluruh tabel, membuatnya ulang dari awal, dan langsung mengisinya kembali dengan data seeder!

### 💡 Tips Kolaborasi Tim: Menjalankan Migrasi & Seeder ke Remote Cloud Database (Supabase / Aiven / Railway)

Ketika kelompokmu mengeksekusi `php artisan migrate:fresh --seed` ke Cloud Database online, perhatikan 3 aturan kritis berikut agar proses tidak gagal atau lambat:

1. **Gunakan Port Direct Connection (5432) Khusus Migrasi:**
   * Jika menggunakan **Supabase**, terdapat 2 macam port: Port `6543` (Connection Pooler) dan Port `5432` (Direct Connection).
   * **Aturan Penting:** Saat menjalankan perintah *DDL* (pembuatan/penghapusan tabel via `php artisan migrate`), gunakan **Port 5432 Direct** karena *Session Pooler* terkadang menolak perintah pengubahan skema tabel secara masal. Setelah migrasi selesai, port bisa dikembalikan ke `6543` untuk menghemat kuota koneksi web runtime.

2. **Gunakan Batch Insert untuk Seeder di Jaringan Cloud:**
   * Di localhost, menjalankan `$skill->create(...)` sebanyak 100 kali dalam loop tidak terasa lambat karena latensi `0 ms`.
   * Di Cloud Database, setiap baris data yang di-insert satu per satu akan memicu latensi bolak-balik jaringan internet (~100 ms per kueri). Akibatnya, seeder 100 data bisa memakan waktu 10–20 detik dan rawan terkena *Gateway Timeout*!
   * **Solusi Industri:** Gunakan **Batch Insert** (`Model::insert([...])`) untuk mengirimkan puluhan data sekaligus dalam 1 kali kueri SQL:
     ```php
     // ✅ BATCH INSERT (1 Kali Kueri Cepat via Cloud):
     Skill::insert([
         ['name' => 'Laravel', 'category' => 'Backend', 'created_at' => now(), 'updated_at' => now()],
         ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'created_at' => now(), 'updated_at' => now()],
         ['name' => 'MySQL', 'category' => 'Database', 'created_at' => now(), 'updated_at' => now()],
     ]);
     ```

3. **Integritas Relasi Pivot di Cloud:**
   * Pastikan foreign key di tabel pivot (`project_skill`) mengaktifkan `cascadeOnDelete()`. Jika kamu menghapus data proyek induk dari remote GUI, seluruh data relasi anak di cloud akan otomatis bersih tanpa meninggalkan data sampah (*orphan records*).

---

## 📦 ATURAN PENGUMPULAN KE SPREADSHEET KELAS

### 1. Perintah Git Branching
```bash
# 1. Buat dan berpindah ke branch Latihan 4b:
git checkout -b Lat-4b_DatabaseModel

# 2. Stage dan commit seluruh model, migration, dan seeder:
git add .
git commit -m "feat: menyelesaikan Latihan 4b migrasi database model dan seeder portofolio"

# 3. Push branch ke GitHub:
git push -u origin Lat-4b_DatabaseModel
```

### 2. Pengisian Google Spreadsheet
Buka Google Spreadsheet pengumpulan tugas (**Website Portfolio**):
1. Pilih tab: **`Lat-4b_DatabaseModel`** (atau tab `Lat-4` kolom Latihan 4b).
2. Cari baris sesuai **NPM** dan **Nama** kamu.
3. Isi dua kolom pengumpulan berikut:
   - **`Link Github`:** `https://github.com/[username]/[repo]`
   - **`Link Branch Repo (Lat-4b_DatabaseModel)`:** `https://github.com/[username]/[repo]/tree/Lat-4b_DatabaseModel`

> 🚨 **Catatan:** Repository wajib berstatus **PUBLIC**. Jika berstatus Private, nilai otomatis 0 karena tidak dapat diperiksa oleh Dosen atau Asisten Praktikum.

---

## 🔬 BEDAH TEKNIS FITUR, METHOD & PERINTAH ARTISAN (DEEP-DIVE REFERENCE)

Bagian ini membedah secara mendalam **setiap method skema, relasi Eloquent, dan perintah Artisan** yang digunakan dalam Latihan 4b, mencakup parameter, mekanisme kerja di balik layar (*under the hood*), serta jebakan teknis yang sering ditemui.

### 1. Bedah Flag Super Artisan `make:model NamaModel -mfs`

Saat membangun modul database di industri, developer jarang mengetik perintah pembuatan file satu per satu. Artisan menyediakan kombinasi flag hemat waktu:

```bash
# Membuat Model sekaligus Migration (-m), Factory (-f), dan Seeder (-s):
php artisan make:model Project -mfs
```

* **Bedah Flag Gabungan:**
  * `-m` (`--migration`): Otomatis membuatkan berkas migrasi `database/migrations/xxxx_create_projects_table.php`.
  * `-f` (`--factory`): Otomatis membuatkan berkas data generator `database/factories/ProjectFactory.php`.
  * `-s` (`--seed`): Otomatis membuatkan berkas seeder `database/seeders/ProjectSeeder.php`.
  * `-c` (`--controller`): (Opsional) Sekaligus membuat controller di `app/Http/Controllers/ProjectController.php`.
  * `--api`: (Opsional) Membuat controller khusus API (5 method tanpa view HTML).

---

### 2. Bedah Method Blueprint: `foreignId()->constrained()->cascadeOnDelete()`

Sintaks berantai (*fluent chain*) ini adalah standar modern Laravel untuk membangun kunci asing (*foreign key*):

* **Sintaks Modern (Tingkat Tinggi):**
  ```php
  $table->foreignId('project_id')->constrained()->cascadeOnDelete();
  ```
* **Mekanisme yang Dijalankan MySQL di Balik Layar:**
  1. `foreignId('project_id')`: Menghasilkan kolom dengan tipe data `BIGINT UNSIGNED`. Tipe ini wajib sama persis dengan tipe data `id()` bawaan Laravel.
  2. `constrained()`: Secara otomatis menebak nama tabel induk berdasarkan konvensi nama kolom: mengambil kata sebelum garis bawah (`project`) dan mencari tabel jamak (*plural*)-nya (`projects`). Laravel lalu mengeksekusi DDL:
     ```sql
     FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`)
     ```
  3. `cascadeOnDelete()`: Menambahkan aturan integritas relasional:
     ```sql
     ON DELETE CASCADE
     ```
* **Bandingkan dengan Sintaks Tradisional Lama (Verbos / Rawan Typo):**
  ```php
  // Cara lama Laravel 5 & 6 (panjang dan rentan salah ketik nama tabel):
  $table->unsignedBigInteger('project_id');
  $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
  ```

---

### 3. Bedah Indeks Unik Komposit pada Tabel Pivot

Pada berkas `create_project_skill_table.php`, terdapat baris:
```php
$table->unique(['project_id', 'skill_id']);
```

* **Mengapa Ini Wajib Ada?**
  Mencegah anomali duplikasi data relasi. Tanpa indeks unik ini, seorang developer atau user bisa tidak sengaja menautkan Skill yang sama berkali-kali ke Proyek yang sama (misal: Proyek 1 memiliki Skill 2 sebanyak lima kali).
* **Cara Kerja di Mesin MySQL:**
  MySQL membuat indeks komposit berpasangan. Jika sistem mencoba memasukkan pasangan `project_id = 1` dan `skill_id = 2` untuk kedua kalinya, MySQL akan langsung menolak dan melempar `SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry`.

---

### 4. Bedah Method Relasi `belongsToMany(RelatedModel::class, ...)`

* **Tanda Tangan Method (*Signature*):**
  ```php
  $this->belongsToMany(
      string $related,
      ?string $table = null,
      ?string $foreignPivotKey = null,
      ?string $relatedPivotKey = null
  ): BelongsToMany
  ```
* **Bedah Parameter:**
  * `$related`: Nama class model tujuan (contoh: `Skill::class`).
  * `$table`: Nama tabel pivot (default: gabungan alfabetis dua model tunggal, yaitu `project_skill`).
  * `$foreignPivotKey`: Nama kolom foreign key milik model saat ini di tabel pivot (default: `project_id`).
  * `$relatedPivotKey`: Nama kolom foreign key milik model tujuan di tabel pivot (default: `skill_id`).
* **Perbedaan Kritis: Dynamic Property vs Method Call:**
  * **Akses Properti (`$project->skills`):** Mengembalikan objek `Illuminate\Database\Eloquent\Collection`. Mengambil data yang sudah di-load ke memori.
  * **Akses Method (`$project->skills()`):** Mengembalikan objek `BelongsToMany` Query Builder. Digunakan jika kamu ingin menambahkan filter query SQL lanjutan sebelum mengambil data, misalnya:
    ```php
    // Ambil hanya skill yang masuk kategori 'Backend':
    $backendSkills = $project->skills()->where('category', 'Backend')->get();
    ```

---

### 5. Bedah Keamanan Mass Assignment: `$fillable` vs `$guarded`

Mass Assignment adalah proses pengisian atribut model secara serentak menggunakan array asosiatif, seperti:
```php
Message::create($request->all());
```

* **Celah Eksploitasi (The Vulnerability):**
  Bayangkan seorang hacker memodifikasi form HTTP dengan menambahkan input tersembunyi: `<input name="is_read" value="1">` atau `<input name="role" value="admin">`. Jika model tidak dilindungi, nilai manipulasi ini akan langsung tersimpan ke database!
* **Matriks Perbandingan Proteksi:**

| Aspek | `$fillable` (Whitelist) | `$guarded` (Blacklist) |
|:---|:---|:---|
| **Definisi** | Daftar kolom yang **DIIZINKAN** diisi secara massal | Daftar kolom yang **DILARANG** diisi secara massal |
| **Contoh** | `protected $fillable = ['title', 'slug'];` | `protected $guarded = ['id'];` |
| **Tingkat Keamanan** | 🟢 **Sangat Tinggi** (Pilihan terbaik untuk form publik) | 🟡 **Tinggi** (Jika developer teliti menjaga kolom rahasia) |
| **Rekomendasi Industri** | Wajib untuk tabel input pengunjung (seperti `messages`, `users`) | Praktis untuk tabel master internal (seperti `projects`, `skills`) |

---

### 6. Bedah Perintah Sakti: `php artisan migrate:fresh --seed`

Ini adalah perintah paling sering dipakai developer selama fase prototyping:

```
+--------------------------------------------------------------------------------------------------------+
| PROSES YANG DIEKSEKUSI OLEH: php artisan migrate:fresh --seed                                          |
+--------------------------------------------------------------------------------------------------------+
| 1. DROP ALL TABLES: Menghapus SELURUH tabel di database tanpa peduli urutan rollback migrasi.          |
| 2. RUN ALL MIGRATIONS: Mengeksekusi method up() pada seluruh file migrasi dari awal secara urut.       |
| 3. CALL DATABASE SEEDER: Memanggil method run() di DatabaseSeeder.php yang mengalirkan data Seeder.   |
|                                                                                                        |
| Perbedaan dengan perintah lain:                                                                        |
| • `migrate`         : Hanya menjalankan migrasi baru yang belum pernah dieksekusi.                    |
| • `migrate:rollback`: Membatalkan hanya 1 batch migrasi terakhir.                                     |
| • `migrate:refresh` : Menjalankan down() pada seluruh migrasi, lalu up() kembali.                     |
| • `migrate:fresh`   : Langsung drop fisik tabel (jauh lebih cepat dan kebal dari bug method down()).   |
+--------------------------------------------------------------------------------------------------------+
```

---

## 📚 GLOSARIUM ISTILAH PENTING & REFERENSI BELAJAR MANDIRI

Untuk memperdalam pemahaman mengenai skema basis data, pemetaan relasional, dan manipulasi data di backend, berikut adalah daftar istilah kunci beserta tautan referensi belajar:

### 1. Kamus Istilah Kunci (Glossary)

| Istilah | Penjelasan Konseptual | Mengapa Penting Diketahui? |
|:---|:---|:---|
| **Database Migration** | Konsep *Version Control* untuk skema basis data. Memungkinkan pembuatan, pengubahan, dan pemulihan (*rollback*) struktur tabel melalui kode program yang tersinkronisasi antar anggota tim. | Menghilangkan kebiasaan buruk ekspor-impor file `.sql` secara manual yang rentan konflik dan merusak integritas database. |
| **Schema Builder & Blueprint** | API bawaan Laravel untuk mendefinisikan kolom, tipe data, indeks unik, foreign key, dan batasan integritas tabel secara deklaratif dalam method `up()` dan `down()`. | Memastikan sintaks pembuatan tabel bersifat agnostik (dapat berjalan di MySQL, PostgreSQL, maupun SQLite tanpa ubah kode). |
| **Eloquent ORM** | *Object-Relational Mapping* bawaan Laravel yang menerapkan pola arsitektur **Active Record**. Setiap tabel database diwakili oleh sebuah Class Model PHP, dan setiap baris data diwakili oleh sebuah instance Object. | Menulis query database menjadi sangat intuitif, elegan, dan terhindar dari kerumitan sintaks SQL mentah. |
| **Mass Assignment Protection** | Fitur keamanan Eloquent untuk mencegah penyusupan data tak berizin melalui manipulasi form HTTP. Diatur menggunakan deklarasi `$fillable` (whitelist) atau `$guarded` (blacklist). | Menutup celah eksploitasi berbahaya di mana pengguna menyusupkan input ilegal seperti `is_admin = 1` ke dalam database. |
| **Relasi Many-to-Many (`belongsToMany`)** | Hubungan database di mana banyak baris entitas A dapat terhubung ke banyak entitas B (contoh: 1 Project memiliki banyak Skill, dan 1 Skill dipakai oleh banyak Project). | Wajib dipahami karena menghubungkan dua entitas mandiri melalui sebuah tabel perantara (*pivot table*). |
| **Pivot Table** | Tabel perantara yang hanya berisi kunci asing (*foreign keys*) dari dua tabel utama yang saling berelasi n-ke-n (contoh: `project_skill` berisi `project_id` dan `skill_id`). | Menjaga basis data tetap ternormalisasi (memenuhi bentuk normalisasi ketiga / 3NF) tanpa redundansi data. |
| **Database Seeder & Faker** | Mekanisme pengisian data uji coba (*dummy data*) secara terotomasi dan realistis ke dalam tabel database menggunakan library generator data acak (Faker). | Mempercepat proses testing frontend dan API tanpa perlu mengisi data satu-persatu via form atau phpMyAdmin. |
| **Artisan Tinker (REPL)** | *Read-Eval-Print Loop* interaktif berbasis baris perintah (*CLI*) yang memungkinkan eksekusi kode PHP dan query Eloquent secara langsung dan instan. | Alat bantu paling efisien untuk men-debug relasi model dan memverifikasi data tanpa perlu membuat rute web sementara. |
| **Foreign Key Constraint & `cascadeOnDelete`** | Aturan integritas relasional basis data yang otomatis menghapus data anak di tabel pivot ketika data induknya dihapus dari sistem. | Menjamin kebersihan database agar tidak menyisakan baris data yatim (*orphan records*) yang tidak valid. |

---

### 2. Tautan Referensi Belajar Terpilih (Bahasa Indonesia & Resmi)

Perdalam keterampilan perancangan basis data dan ORM kamu melalui rujukan terstruktur berikut:

#### 🇮🇩 Referensi Berbahasa Indonesia (Mudah Dipahami untuk Pemula)
1. **[Web Programming UNPAS (WPU) - Database Migration & Eloquent ORM](https://www.youtube.com/playlist?list=PLFIM0718LjIVU_b6F-pT2Aevy_pUe_r1c)**  
   *Simak video pembelajaran Pak Sandhika Galih tentang cara membuat migration, merancang model, dan menggunakan seeder dengan penjelasan ramah pemula.*
2. **[SantriKoding - Tutorial Lengkap Relasi Database Laravel 11](https://santrikoding.com/tutorial-laravel-11-relasi-one-to-many-many-to-many)**  
   *Panduan praktis langkah demi langkah berbahasa Indonesia mengimplementasikan relasi One-to-Many dan Many-to-Many pada Laravel versi terbaru.*
3. **[Petani Kode - Belajar Laravel Migration dan Skema Database](https://www.petanikode.com/laravel-migration/)**  
   *Artikel pengantar yang mengupas konsep dasar migration, fungsi method up dan down, serta perintah migrasi rollback.*
4. **[MalasNgoding - Mengenal Eloquent ORM Laravel](https://www.malasngoding.com/eloquent-laravel/)**  
   *Penjelasan konsep dasar pemanggilan data database dengan syntax Eloquent yang singkat dan mudah dimengerti.*
5. **[Duniailkom - Normalisasi Database & Relasi Tabel](https://www.duniailkom.com/tutorial-belajar-mysql-pengertian-normalisasi-database/)**  
   *Dasar perancangan basis data relasional: 1NF, 2NF, hingga 3NF agar rancangan tabelmu kokoh dan bebas anomali.*

#### 🌐 Referensi Resmi & Standar Global (Dokumentasi Utama)
1. **[Dokumentasi Resmi Laravel - Database Migrations](https://laravel.com/docs/migrations)**  
   *Rujukan lengkap seluruh tipe kolom Blueprint (string, text, foreignId, enum, json, timestamps).*
2. **[Dokumentasi Resmi Laravel - Eloquent: Relationships](https://laravel.com/docs/eloquent-relationships)**  
   *Dokumentasi utama untuk merancang relasi One-to-One, One-to-Many, Many-to-Many, dan Eager Loading (`with()`).*
3. **[Dokumentasi Resmi Laravel - Database Seeding & Model Factories](https://laravel.com/docs/seeding)**  
   *Panduan menulis seeder dan memanfaatkan Faker library untuk menghasilkan ratusan dummy data secara instan.*
4. **[Dokumentasi Resmi Laravel - Artisan Tinker](https://laravel.com/docs/artisan#tinker)**  
   *Rujukan penggunaan terminal interaktif Tinker untuk eksperimen query.*

---

*Dokumen ini adalah panduan belajar, bukan soal ujian. Manfaatkan semua referensi yang tersedia dan jangan ragu untuk bertanya kepada dosen/asisten praktikum jika ada yang belum dipahami.* 🚀
