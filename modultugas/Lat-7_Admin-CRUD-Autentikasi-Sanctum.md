# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 7
## Panel Manajemen Admin CRUD & Autentikasi Pengguna (Laravel Sanctum)
### Studi Kasus: Website Portofolio Mahasiswa (Manajemen Proyek, Keahlian, & Pesan Masuk)

---

> **Konteks Milestone:**
> Pada milestone sebelumnya (**INT-1 / Latihan 6**), kamu telah berhasil mengubah halaman publik portofoliomu menjadi dinamis menggunakan *Asynchronous Fetch API*. Seluruh kartu proyek dan keahlian berhasil ditarik langsung dari database server.
> 
> **Tantangan Baru (INT-2):**
> Saat ini, bagaimana caramu menambahkan proyek baru yang baru saja kamu selesaikan? Apakah kamu harus terus-menerus membuka database MySQL secara manual atau menulis seeder baru? Tentu tidak! Sebuah aplikasi web profesional wajib memiliki **Panel Dashboard Admin Terproteksi (*Secured Admin CRUD Panel*)**.
> 
> Di milestone ini, kamu akan membangun sistem autentikasi modern berbasis token menggunakan **Laravel Sanctum**, mengunci endpoint-endpoint sensitif dengan *middleware*, serta membangun antarmuka dashboard admin yang elegan menggunakan Tailwind CSS untuk melakukan operasi **CRUD (*Create, Read, Update, Delete*)** pada portofoliomu secara mandiri dan aman!
>
> **Posisi Milestone ini:**
> ```
> FE-1 s/d FE-3 (Frontend Tailwind CSS) ✅
>          ↓
> BE-1a s/d BE-2b (Database, Eloquent, & RESTful API) ✅
>          ↓
> INT-1 (Integrasi Asynchronous Fetch API & DOM) ✅
>          ↓
> INT-2 (Panel Manajemen Admin CRUD & Autentikasi Sanctum) ← KAMU DI SINI
>          ↓
> DEP-1 (Cloud Deployment & Hardening Produksi)
> ```

---

## 📋 Tabel Metadata Tugas

| Atribut | Keterangan |
| :--- | :--- |
| **Kode Latihan** | **Latihan 7 (INT-2)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-7_AdminCRUD`** *(Korelasi Mutlak 1:1, case-sensitive)* |
| **Topik Utama** | Token-Based Authentication (**Laravel Sanctum**), Authorization Middleware (`auth:sanctum`), Operasi CRUD Lengkap (*Create, Read, Update, Delete*), Modal Dialog Konfirmasi Hapus, Handling Token di `localStorage`, dan Dashboard UI Modern Tailwind CSS |
| **Framework & Database** | **Laravel 10 / 11 + MySQL / Cloud DB + Vanilla JS (ES6+)** |
| **Output yang Dikumpulkan** | Sistem autentikasi admin (`POST /api/login` & `POST /api/logout`), halaman Login Admin, Dashboard Admin terproteksi dengan tabel kelola proyek & keahlian, form modal tambah/edit proyek, fitur hapus dengan konfirmasi aman, dan seluruh kode ter-push di branch `Lat-7_AdminCRUD` |
| **Prasyarat** | Telah menyelesaikan dan lulus Latihan 6 (Integrasi Fetch API Publik) |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan modul latihan ini, kamu diharapkan mampu:
1. Memahami perbedaan fundamental antara **Autentikasi (*Who you are*)** dan **Autorisasi (*What you can do*)** pada arsitektur web modern.
2. Mengonfigurasi dan mengaktifkan **Laravel Sanctum** untuk menerbitkan serta memvalidasi **Bearer Token** pada request API.
3. Mengamankan rute-rute sensitif (mutasi data) menggunakan middleware proteksi **`auth:sanctum`**, sehingga pihak luar yang tidak memiliki token akan ditolak dengan status **`401 Unauthorized`**.
4. Membangun endpoint RESTful API lengkap untuk operasi **CRUD Proyek & Keahlian** (`GET`, `POST`, `PUT/PATCH`, `DELETE`).
5. Menyimpan token autentikasi secara aman di sisi klien menggunakan **`localStorage`** dan menyertakannya pada header HTTP (`Authorization: Bearer <token>`) di setiap request administratif.
6. Merancang antarmuka **Dashboard Admin yang bersih dan responsif** menggunakan Tailwind CSS lengkap dengan tabel data, tombol aksi, dan status badge.
7. Mengimplementasikan fitur **Modal Dialog Konfirmasi Hapus** untuk mencegah penghapusan data secara tidak sengaja oleh administrator (*destructive action protection*).

---

## 📚 Referensi Belajar Terkurasi

| Prioritas | Topik / Judul Artikel | Tautan Rujukan | Bahasa |
| :---: | :--- | :--- | :---: |
| ⭐ Utama | Dokumentasi Resmi: Laravel Sanctum API Authentication | https://laravel.com/docs/sanctum | EN |
| ⭐ Utama | Dokumentasi Resmi: Laravel Controllers (API Resource Routes) | https://laravel.com/docs/controllers#api-resource-routes | EN |
| 📖 Video | WPU (Sandhika Galih): Autentikasi Token & REST API | https://www.youtube.com/watch?v=0k3vF_r124g | 🇮🇩 ID |
| 📖 Bacaan | SantriKoding: Tutorial Autentikasi Laravel Sanctum | https://santrikoding.com/tutorial-laravel-11-restful-api-dengan-sanctum | 🇮🇩 ID |
| 📖 Bacaan | Petani Kode: Memahami Konsep CRUD pada Web Modern | https://www.petanikode.com/apa-itu-crud/ | 🇮🇩 ID |

---

## ⚙️ KESADARAN PERBEDAAN VERSI: LARAVEL 10 VS LARAVEL 11

Perhatikan perbedaan arsitektur API antara Laravel 10 dan Laravel 11 sebelum menjalankan perintah:

* **Jika Menggunakan Laravel 10 (Klasik):**
  * Laravel Sanctum sudah terpasang secara bawaan (*pre-installed*).
  * Konfigurasi middleware API berada di berkas `app/Http/Kernel.php`.
  * Berkas rute `routes/api.php` sudah tersedia sejak awal pembuatan proyek.
* **Jika Menggunakan Laravel 11 (Slim Skeleton):**
  * Berkas `routes/api.php` dan tabel Sanctum belum diaktifkan secara default.
  * Kamu **WAJIB** menjalankan perintah generator API bawaan:
    ```powershell
    php artisan install:api
    ```
    Perintah ini akan otomatis menerbitkan migrasi `personal_access_tokens`, membuat berkas `routes/api.php`, dan mendaftarkan middleware Sanctum ke dalam `bootstrap/app.php`.

---

## 🛠️ DUAL-TRACK LANGKAH PENGERJAAN

---

### JALUR PROSEDURAL: LANGKAH DEMI LANGKAH

#### Langkah 1: Persiapan Branch & Setup Laravel Sanctum

Pastikan repositori lokal berpindah ke branch resmi `Lat-7_AdminCRUD`:

```powershell
# 1. Berpindah ke branch resmi Latihan 7
git checkout -b Lat-7_AdminCRUD

# 2. Untuk pengguna Laravel 11, aktifkan rute & modul API:
php artisan install:api

# 3. Jalankan migrasi tabel token Sanctum ke database:
php artisan migrate
```

Buka model `app/Models/User.php`. Pastikan trait **`HasApiTokens`** telah aktif di dalam kelas model:

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // 1. Pastikan use statement ini ada

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // 2. Daftarkan HasApiTokens di sini

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
```

---

#### Langkah 2: Membuat Data Seeder Akun Admin Default

Agar Dosen, Asisten Praktikum, serta kamu sendiri dapat langsung masuk ke dashboard tanpa registrasi rumit, buat akun admin default di dalam seeder:

Buka berkas `database/seeders/DatabaseSeeder.php` dan pastikan terdapat pembuatan akun admin:

```php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default untuk Testing & Penilaian
        User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Administrator Portofolio',
                'password' => Hash::make('password123'),
            ]
        );

        // Panggil seeder portofolio dari latihan sebelumnya
        $this->call([
            PortfolioSeeder::class,
        ]);
    }
}
```

Jalankan perintah seeder untuk menyegarkan database:

```powershell
php artisan db:seed
```

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Kesiapan Tabel Sanctum & Akun Admin
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Tabel `personal_access_tokens` | Cek GUI Database / CLI: `php artisan migrate:status` | Tabel `personal_access_tokens` berstatus `Ran` | Jalankan `php artisan install:api` lalu `php artisan migrate` |
> | 2 | Akun Admin di Database | Buka Tinker: `php artisan tinker` lalu ketik `User::where('email', 'admin@demo.com')->first();` | Menampilkan objek user dengan email `admin@demo.com` | Jalankan `php artisan db:seed` |
> | 3 | Trait HasApiTokens | Di dalam Tinker: `User::first()->tokens;` | Mengembalikan koleksi kosong `[]` (bukan error `Call to undefined method`) | Tambahkan `use HasApiTokens;` pada `app/Models/User.php` |
>
> ⛔ **JANGAN LANJUTKAN KE CONTROLLER JIKA AKUN ADMIN BELUM TERBACA DI TINKER!**

---

#### Langkah 3: Membuat Auth Controller (Login & Logout via Sanctum Token)

Buat controller khusus untuk menangani proses login dan logout API:

```powershell
php artisan make:controller Api/AuthController
```

Buka berkas `app/Http/Controllers/Api/AuthController.php` dan tulis logika autentikasi berikut:

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Endpoint Login: Validasi Kredensial & Menerbitkan Bearer Token
     * POST /api/login
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // 2. Cari User Berdasarkan Email
        $user = User::where('email', $request->email)->first();

        // 3. Verifikasi Keberadaan User & Kecocokan Password Hash
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kombinasi email dan kata sandi tidak cocok dengan data kami.',
            ], 401);
        }

        // 4. Hapus token lama jika ingin membatasi 1 sesi login (Opsional)
        // $user->tokens()->delete();

        // 5. Terbitkan Token Baru Menggunakan Laravel Sanctum
        $token = $user->createToken('admin-portfolio-token')->plainTextToken;

        // 6. Kembalikan Respons JSON Sukses 200 OK
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil! Selamat datang kembali.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        ], 200);
    }

    /**
     * Endpoint Logout: Menghapus / Mencabut Token Aktif
     * POST /api/logout (Wajib Melewati Middleware auth:sanctum)
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan untuk request ini
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout berhasil. Sesi token Anda telah dicabut.',
        ], 200);
    }

    /**
     * Endpoint Cek Profil User yang Sedang Login
     * GET /api/me
     */
    public function me(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => $request->user(),
        ], 200);
    }
}
```

---

#### Langkah 4: Membuat Admin Project Controller untuk Operasi CRUD

Kita akan membuat controller yang menangani operasi CRUD penuh pada proyek portofolio. Controller ini akan dilindungi oleh middleware Sanctum.

```powershell
php artisan make:controller Api/AdminProjectController
```

Buka `app/Http/Controllers/Api/AdminProjectController.php`:

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminProjectController extends Controller
{
    /**
     * Menampilkan daftar semua proyek untuk tabel admin
     * GET /api/admin/projects
     */
    public function index()
    {
        // Gunakan Eager Loading jika berelasi dengan tabel lain untuk mencegah N+1
        $projects = Project::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $projects,
        ], 200);
    }

    /**
     * Menyimpan proyek baru ke database
     * POST /api/admin/projects
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data Proyek
        $validated = $request->validate([
            'judul_proyek' => 'required|string|max:150',
            'deskripsi' => 'required|string|min:10',
            'kategori' => 'required|string|max:50',
            'teknologi' => 'required', // Bisa berupa array atau string koma
            'link_demo' => 'nullable|url',
            'link_github' => 'nullable|url',
            'gambar' => 'nullable|string', // URL gambar atau path
        ], [
            'judul_proyek.required' => 'Judul proyek wajib diisi.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi minimal 10 karakter.',
            'kategori.required' => 'Kategori proyek wajib dipilih.',
            'link_demo.url' => 'Format tautan demo harus berupa URL valid (http/https).',
        ]);

        // Format teknologi menjadi string jika input berupa array
        if (is_array($validated['teknologi'])) {
            $validated['teknologi'] = json_encode($validated['teknologi']);
        }

        // 2. Simpan Proyek dengan Aman
        $project = Project::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Proyek baru berhasil ditambahkan ke portofolio!',
            'data' => $project,
        ], 201);
    }

    /**
     * Menampilkan detail satu proyek untuk form edit
     * GET /api/admin/projects/{id}
     */
    public function show($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $project,
        ], 200);
    }

    /**
     * Memperbarui data proyek yang sudah ada
     * PUT/PATCH /api/admin/projects/{id}
     */
    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'judul_proyek' => 'required|string|max:150',
            'deskripsi' => 'required|string|min:10',
            'kategori' => 'required|string|max:50',
            'teknologi' => 'required',
            'link_demo' => 'nullable|url',
            'link_github' => 'nullable|url',
            'gambar' => 'nullable|string',
        ]);

        if (is_array($validated['teknologi'])) {
            $validated['teknologi'] = json_encode($validated['teknologi']);
        }

        $project->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data proyek berhasil diperbarui!',
            'data' => $project,
        ], 200);
    }

    /**
     * Menghapus proyek dari database
     * DELETE /api/admin/projects/{id}
     */
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        $project->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Proyek '{$project->judul_proyek}' berhasil dihapus dari sistem.",
        ], 200);
    }
}
```

---

#### Langkah 5: Mendaftarkan Rute Publik vs Rute Terproteksi Sanctum

Buka berkas `routes/api.php` dan kelompokkan rute secara ketat menggunakan *route grouping* dan *middleware*:

```php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. RUTE PUBLIK (Dapat Diakses Siapa Saja Tanpa Token)
|--------------------------------------------------------------------------
*/
// Rute publik dari latihan sebelumnya
Route::get('/skills', [App\Http\Controllers\Api\PortfolioController::class, 'getSkills']);
Route::get('/projects', [App\Http\Controllers\Api\PortfolioController::class, 'getProjects']);
Route::get('/certificates', [App\Http\Controllers\Api\PortfolioController::class, 'getCertificates']);
Route::post('/portfolio/messages', [App\Http\Controllers\Api\MessageController::class, 'store'])
    ->middleware('throttle:5,1');

// Rute Login Admin
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| 2. RUTE TERPROTEKSI (Wajib Membawa Header: Authorization: Bearer <token>)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Sesi User
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Operasi CRUD Proyek oleh Admin
    Route::get('/admin/projects', [AdminProjectController::class, 'index']);
    Route::post('/admin/projects', [AdminProjectController::class, 'store']);
    Route::get('/admin/projects/{id}', [AdminProjectController::class, 'show']);
    Route::put('/admin/projects/{id}', [AdminProjectController::class, 'update']);
    Route::delete('/admin/projects/{id}', [AdminProjectController::class, 'destroy']);
});
```

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Proteksi Rute API via Postman
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Uji Endpoint Login | Kirim `POST http://127.0.0.1:8000/api/login` dengan JSON: `{"email":"admin@demo.com","password":"password123"}` | Menghasilkan status `200 OK` dan mengembalikan properti string `token` | Cek validitas password hash di database seeder |
> | 2 | Uji Proteksi Tanpa Token | Kirim `GET http://127.0.0.1:8000/api/admin/projects` tanpa header Authorization | Menghasilkan status `401 Unauthorized` dengan pesan `Unauthenticated` | Pastikan rute berada di dalam blok `Route::middleware('auth:sanctum')` |
> | 3 | Uji Akses dengan Bearer Token | Kirim request yang sama dengan menyertakan header: `Authorization: Bearer <salin_token_dari_login>` | Menghasilkan status `200 OK` dan data tabel proyek terbaca | Pastikan spasi antara kata `Bearer` dan string token ditulis benar |
>
> ⛔ **JANGAN MEMBUAT HALAMAN DASHBOARD JIKA UJI POSTMAN MASIH BERSTATUS 401 ATAU 500!**

---

#### Langkah 6: Merancang Halaman Login & Dashboard Admin (Tailwind CSS)

Siapkan 2 berkas tampilan baru di dalam folder views:
1. `resources/views/admin/login.blade.php` (Halaman Masuk)
2. `resources/views/admin/dashboard.blade.php` (Panel CRUD Admin)

Daftarkan rute web untuk menampilkan view tersebut di `routes/web.php`:

```php
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
```

##### A. Halaman Login Admin (`resources/views/admin/login.blade.php`)
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Panel Portofolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 border border-slate-200">
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center mx-auto mb-3 font-bold text-xl shadow-md">
                🛡️
            </div>
            <h1 class="text-2xl font-bold text-slate-800">Login Administrator</h1>
            <p class="text-slate-500 text-sm mt-1">Masukkan kredensial admin untuk mengelola portofolio</p>
        </div>

        <div id="login-error" class="hidden mb-4 p-3.5 bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg font-medium"></div>

        <form id="form-login" class="space-y-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Email Administrator</label>
                <input type="email" id="email" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="admin@demo.com">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" id="password" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="••••••••">
            </div>
            <button type="submit" id="btn-login" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition-all duration-200 text-sm">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/" class="text-xs text-slate-500 hover:text-indigo-600">← Kembali ke Halaman Utama Portofolio</a>
        </div>
    </div>

    <script>
        // Cek jika sudah memiliki token aktif, langsung arahkan ke dashboard
        if (localStorage.getItem('admin_token')) {
            window.location.href = '/admin/dashboard';
        }

        const formLogin = document.getElementById('form-login');
        const loginError = document.getElementById('login-error');
        const btnLogin = document.getElementById('btn-login');

        formLogin.addEventListener('submit', async (e) => {
            e.preventDefault();
            loginError.classList.add('hidden');
            btnLogin.disabled = true;
            btnLogin.innerText = 'Memverifikasi...';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value
                    })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    // Simpan token ke localStorage browser
                    localStorage.setItem('admin_token', data.data.token);
                    localStorage.setItem('admin_name', data.data.user.name);
                    window.location.href = '/admin/dashboard';
                } else {
                    loginError.innerText = data.message || 'Login gagal. Periksa kembali email dan kata sandi.';
                    loginError.classList.remove('hidden');
                }
            } catch (err) {
                loginError.innerText = 'Gagal terhubung ke server backend.';
                loginError.classList.remove('hidden');
            } finally {
                btnLogin.disabled = false;
                btnLogin.innerText = 'Masuk ke Dashboard';
            }
        });
    </script>
</body>
</html>
```

##### B. Dashboard Admin CRUD (`resources/views/admin/dashboard.blade.php`)
Di berkas ini, admin dapat melihat tabel proyek, membuka modal tambah, modal edit, serta menghapus data:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kelola Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- Navbar Atas -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-xl">⚡</span>
                <span class="font-bold text-slate-800 text-lg">Panel Portofolio</span>
                <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full font-semibold">Admin</span>
            </div>
            <div class="flex items-center gap-4">
                <span id="admin-greeting" class="text-xs text-slate-600 hidden sm:inline">Halo, Admin</span>
                <button id="btn-logout" class="text-xs px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 font-semibold rounded-lg transition-colors">
                    Keluar (Logout)
                </button>
            </div>
        </div>
    </header>

    <!-- Konten Utama Dashboard -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Kelola Koleksi Proyek</h1>
                <p class="text-sm text-slate-500">Tambah, ubah, atau hapus proyek yang tampil di website publik.</p>
            </div>
            <button id="btn-open-create-modal" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                <span>+ Tambah Proyek Baru</span>
            </button>
        </div>

        <!-- Notifikasi Aksi -->
        <div id="dashboard-alert" class="hidden mb-6 p-4 rounded-xl text-sm font-medium"></div>

        <!-- Tabel Data Proyek -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-4">Judul Proyek</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Teknologi</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="projects-table-body" class="divide-y divide-slate-100">
                        <tr>
                            <td colspan="4" class="text-center py-8 text-slate-400">Memuat data proyek dari server...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL FORM (TAMBAH / EDIT PROYEK) -->
    <div id="project-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-30 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 border border-slate-100">
            <h2 id="modal-title" class="text-xl font-bold text-slate-800 mb-4">Tambah Proyek Baru</h2>
            <form id="form-project" class="space-y-4">
                <input type="hidden" id="project-id">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Proyek *</label>
                    <input type="text" id="judul_proyek" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <select id="kategori" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="Web App">Web App</option>
                        <option value="Mobile App">Mobile App</option>
                        <option value="RESTful API">RESTful API</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teknologi (Pisahkan dengan koma) *</label>
                    <input type="text" id="teknologi" required placeholder="Laravel, Tailwind CSS, MySQL" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat *</label>
                    <textarea id="deskripsi" rows="3" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">URL Link Demo</label>
                        <input type="url" id="link_demo" placeholder="https://..." class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">URL Link GitHub</label>
                        <input type="url" id="link_github" placeholder="https://github.com/..." class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" id="btn-close-modal" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium">Batal</button>
                    <button type="submit" id="btn-save-project" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm">Simpan Proyek</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS AMAN -->
    <div id="delete-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 border border-slate-100 text-center">
            <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3 font-bold text-xl">
                ⚠️
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Hapus</h3>
            <p class="text-xs text-slate-500 mb-6">Apakah Anda yakin ingin menghapus proyek ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-center gap-3">
                <button type="button" id="btn-cancel-delete" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-xs font-semibold">Batal</button>
                <button type="button" id="btn-confirm-delete" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold shadow-sm">Ya, Hapus Sekarang</button>
            </div>
        </div>
    </div>

    <!-- Logika Fetch Admin -->
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
```

##### C. Logika JavaScript Admin (`public/js/admin.js`)
Buat berkas `public/js/admin.js` untuk mengelola CRUD via Bearer Token:

```javascript
/**
 * ADMIN CRUD ENGINE
 * Operasi RESTful API Terproteksi via Laravel Sanctum Bearer Token
 */

const token = localStorage.getItem('admin_token');
const adminName = localStorage.getItem('admin_name');

// 1. Validasi Token Sesi Admin
if (!token) {
    window.location.href = '/admin/login';
}

if (adminName && document.getElementById('admin-greeting')) {
    document.getElementById('admin-greeting').innerText = `Halo, ${adminName}`;
}

// 2. FUNGSI LOGOUT
document.getElementById('btn-logout').addEventListener('click', async () => {
    try {
        await fetch('/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
    } catch (e) {
        console.warn('Logout network error');
    } finally {
        localStorage.removeItem('admin_token');
        localStorage.removeItem('admin_name');
        window.location.href = '/admin/login';
    }
});

// Helper: Tampilkan Notifikasi Toast Dashboard
function showDashboardAlert(type, message) {
    const alertBox = document.getElementById('dashboard-alert');
    if (!alertBox) return;

    alertBox.className = 'mb-6 p-4 rounded-xl text-sm font-medium block ' + 
        (type === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200');
    alertBox.innerHTML = message;

    setTimeout(() => {
        alertBox.classList.add('hidden');
    }, 4000);
}

// 3. FUNGSI READ (MEMUAT DAFTAR PROYEK KE TABEL)
async function fetchAdminProjects() {
    const tableBody = document.getElementById('projects-table-body');
    if (!tableBody) return;

    try {
        const response = await fetch('/api/admin/projects', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (response.status === 401) {
            // Token kedaluwarsa atau dicabut
            localStorage.clear();
            window.location.href = '/admin/login';
            return;
        }

        const resData = await response.json();
        const projects = resData.data || [];

        if (projects.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="4" class="text-center py-6 text-slate-400">Belum ada proyek. Klik tombol + Tambah Proyek Baru.</td></tr>`;
            return;
        }

        tableBody.innerHTML = projects.map(proj => `
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="py-4 px-4 font-semibold text-slate-800">${proj.judul_proyek}</td>
                <td class="py-4 px-4">
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs rounded-md font-medium">
                        ${proj.kategori}
                    </span>
                </td>
                <td class="py-4 px-4 text-xs text-slate-500">${proj.teknologi || '-'}</td>
                <td class="py-4 px-4 text-right space-x-2">
                    <button onclick="openEditModal(${proj.id})" class="px-2.5 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold rounded-md transition-colors">
                        Edit
                    </button>
                    <button onclick="openDeleteModal(${proj.id})" class="px-2.5 py-1 bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold rounded-md transition-colors">
                        Hapus
                    </button>
                </td>
            </tr>
        `).join('');

    } catch (err) {
        console.error(err);
        tableBody.innerHTML = `<tr><td colspan="4" class="text-center py-6 text-red-500">Gagal memuat data dari server.</td></tr>`;
    }
}

// 4. MODAL MANAGEMENT (TAMBAH / EDIT)
const projectModal = document.getElementById('project-modal');
const formProject = document.getElementById('form-project');
const modalTitle = document.getElementById('modal-title');

document.getElementById('btn-open-create-modal').addEventListener('click', () => {
    formProject.reset();
    document.getElementById('project-id').value = '';
    modalTitle.innerText = 'Tambah Proyek Baru';
    projectModal.classList.remove('hidden');
});

document.getElementById('btn-close-modal').addEventListener('click', () => {
    projectModal.classList.add('hidden');
});

// Buka Modal Edit & Isi Field dengan Data Lama
window.openEditModal = async function(id) {
    try {
        const response = await fetch(`/api/admin/projects/${id}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        const res = await response.json();
        const p = res.data;

        document.getElementById('project-id').value = p.id;
        document.getElementById('judul_proyek').value = p.judul_proyek;
        document.getElementById('kategori').value = p.kategori;
        document.getElementById('teknologi').value = p.teknologi;
        document.getElementById('deskripsi').value = p.deskripsi;
        document.getElementById('link_demo').value = p.link_demo || '';
        document.getElementById('link_github').value = p.link_github || '';

        modalTitle.innerText = 'Edit Proyek: ' + p.judul_proyek;
        projectModal.classList.remove('hidden');
    } catch (e) {
        showDashboardAlert('error', 'Gagal memuat detail proyek untuk diedit.');
    }
};

// 5. SIMPAN (CREATE ATAU UPDATE)
formProject.addEventListener('submit', async (e) => {
    e.preventDefault();
    const projectId = document.getElementById('project-id').value;
    const isEdit = Boolean(projectId);

    const payload = {
        judul_proyek: document.getElementById('judul_proyek').value,
        kategori: document.getElementById('kategori').value,
        teknologi: document.getElementById('teknologi').value,
        deskripsi: document.getElementById('deskripsi').value,
        link_demo: document.getElementById('link_demo').value || null,
        link_github: document.getElementById('link_github').value || null,
    };

    const url = isEdit ? `/api/admin/projects/${projectId}` : '/api/admin/projects';
    const method = isEdit ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const res = await response.json();

        if (response.ok) {
            projectModal.classList.add('hidden');
            showDashboardAlert('success', res.message || 'Data proyek berhasil disimpan!');
            fetchAdminProjects();
        } else {
            alert(res.message || 'Gagal menyimpan proyek.');
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
    }
});

// 6. MODAL KONFIRMASI DELETE AMAN
let targetDeleteId = null;
const deleteModal = document.getElementById('delete-modal');

window.openDeleteModal = function(id) {
    targetDeleteId = id;
    deleteModal.classList.remove('hidden');
};

document.getElementById('btn-cancel-delete').addEventListener('click', () => {
    deleteModal.classList.add('hidden');
    targetDeleteId = null;
});

document.getElementById('btn-confirm-delete').addEventListener('click', async () => {
    if (!targetDeleteId) return;

    try {
        const response = await fetch(`/api/admin/projects/${targetDeleteId}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        const res = await response.json();

        if (response.ok) {
            deleteModal.classList.add('hidden');
            showDashboardAlert('success', res.message || 'Proyek berhasil dihapus.');
            fetchAdminProjects();
        } else {
            alert(res.message || 'Gagal menghapus proyek.');
        }
    } catch (e) {
        alert('Gagal terhubung ke server saat menghapus.');
    } finally {
        targetDeleteId = null;
    }
});

// Inisialisasi Pemuatan Tabel
fetchAdminProjects();
```

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Lengkap Operasi CRUD di Browser
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Autoredirect & Login | Akses `http://127.0.0.1:8000/admin/dashboard` saat token kosong | Otomatis di-redirect ke `/admin/login`, dan setelah login sukses masuk ke dashboard | Periksa `localStorage.getItem('admin_token')` di skrip |
> | 2 | Operasi CREATE | Buka modal tambah, isi data proyek baru "Aplikasi E-Commerce Laravel", klik simpan | Baris proyek baru langsung muncul di tabel dan status response `201 Created` | Cek validasi method `store()` di `AdminProjectController.php` |
> | 3 | Operasi UPDATE | Klik tombol "Edit" pada salah satu proyek, ubah judulnya, lalu simpan | Judul berubah seketika di tabel data tanpa reload halaman penuh | Periksa method `PUT /api/admin/projects/{id}` |
> | 4 | Operasi DELETE | Klik tombol "Hapus", muncul popup modal konfirmasi, klik "Ya, Hapus Sekarang" | Baris proyek lenyap dari tabel dan muncul notifikasi sukses hijau | Periksa method `DELETE /api/admin/projects/{id}` |
>
> ⛔ **JANGAN MELAKUKAN PUSH GIT JIKA SALAH SATU AKSI CRUD MASIH GAGAL!**

---

## 📸 BUKTI PENGERJAAN VISUAL

Sebagai lampiran bukti pengerjaan mandiri pada berkas `README.md` dan Laporan, sertakan 3 tangkapan layar (*screenshot*) tajam:
1. **Screenshot 1: Halaman Login Admin & LocalStorage Token:**  
   Ambil tangkapan layar halaman `/admin/login` lengkap dengan jendela DevTools (`F12` ➜ tab **Application** ➜ **Local Storage**) yang memperlihatkan nilai kunci `admin_token`.
2. **Screenshot 2: Dashboard Admin dengan Tabel Data Proyek:**  
   Tampilan tabel proyek di `/admin/dashboard` yang menampilkan daftar proyek aktif dan tombol aksi Edit & Hapus.
3. **Screenshot 3: Modal Konfirmasi Hapus & Notifikasi Sukses:**  
   Tangkapan layar saat modal konfirmasi hapus terbuka atau sesaat setelah proyek berhasil dihapus dan toast hijau tampil.

---

## 🧪 HOLISTIC END-TO-END SANITY TEST (PENGUJIAN INTEGRASI KESELURUHAN)

Lakukan audit pra-terbang 5 menit sebelum pengumpulan:

```powershell
# 1. Pastikan rute admin dan auth terdaftar di Artisan
php artisan route:list --path=api

# 2. Uji endpoint logout mencabut token aktif
# Buka console browser, klik tombol logout, pastikan localStorage 'admin_token' menjadi null
# dan halaman kembali ke /admin/login.

# 3. Uji responsivitas dashboard di smartphone 375px
# Pastikan tabel proyek dapat digeser secara horizontal (overflow-x-auto) tanpa merusak navbar.

# 4. Pastikan file .env TIDAK ter-commit ke Git
git status
```

---

## 🚀 ATURAN PENGUMPULAN KE SPREADSHEET & FORMAT BRANCH GIT

1. **Komitmen Git (Commit & Push):**
   ```powershell
   git add app/Http/Controllers/Api/ app/Models/User.php routes/ resources/views/admin/ public/js/admin.js README.md
   git commit -m "feat(admin): implementasi laravel sanctum auth, admin crud dashboard, dan modal konfirmasi hapus"
   git push origin Lat-7_AdminCRUD
   ```
2. **Kesesuaian Nama Branch & Tab Spreadsheet:**  
   Wajib menggunakan branch **`Lat-7_AdminCRUD`** (persis sama dengan nama tab spreadsheet kelas).
3. **Format Pengisian di Google Spreadsheet:**  
   Kunjungi tab **`Lat-7_AdminCRUD`** pada Spreadsheet kelas, lalu isi tautan repositori spesifik branch:  
   `https://github.com/[username-kamu]/[nama-repo]/tree/Lat-7_AdminCRUD`

---

## 🔍 PANDUAN AKSESIBILITAS PENGUJI (DOSEN & ASISTEN)

Agar Dosen dan Asisten Praktikum dapat menguji panel admin CRUD kamu secara instan:
1. **Wajib Cantumkan Akun Demo di Bagian Teratas `README.md`:**  
   ```markdown
   ## 🔑 Akun Demo Pengujian Admin (Latihan 7)
   * **URL Login Admin:** `http://127.0.0.1:8000/admin/login`
   * **Email Admin    :** `admin@demo.com`
   * **Kata Sandi     :** `password123`
   ```
2. **Kesiapan Database Seeder:**  
   Pastikan perintah `php artisan migrate:fresh --seed` langsung membuat akun admin tersebut tanpa perlu intervensi manual.
3. **Koleksi Postman Terbuka:**  
   Sertakan contoh request login dan CRUD admin pada berkas `postman_collection.json` di root repositori.

---

## ✅ CHECKLIST EVALUASI MANDIRI

### A. Komponen Inti Wajib (Total = 100 Poin)

| No | Komponen Evaluasi Inti (Wajib) | Kondisi Ideal Kelulusan | Poin | Ceklis |
|:--:|:---|:---|:---:|:---:|
| 1  | **Branch Sesuai Standar** | Berada di branch `Lat-7_AdminCRUD`, repositori public | 10 | [ ] |
| 2  | **Sanctum Auth Setup** | Trait `HasApiTokens` aktif, tabel `personal_access_tokens` termigrasi | 10 | [ ] |
| 3  | **Endpoint Login & Logout** | `POST /api/login` mengembalikan Bearer token, `POST /api/logout` mencabut token | 15 | [ ] |
| 4  | **Middleware Proteksi** | Akses rute admin tanpa token otomatis ditolak dengan status HTTP `401 Unauthorized` | 15 | [ ] |
| 5  | **Operasi READ & CREATE** | Tabel admin memuat proyek aktif, form modal mampu menambah proyek baru (`201 Created`) | 15 | [ ] |
| 6  | **Operasi UPDATE** | Form modal mampu memuat data lama dan memperbarui data via `PUT` (`200 OK`) | 15 | [ ] |
| 7  | **Operasi DELETE Aman** | Tombol hapus memunculkan modal konfirmasi sebelum menghapus data dari database | 10 | [ ] |
| 8  | **Akun Demo di README.md** | Tersedia tabel akun demo admin (`admin@demo.com` / `password123`) di `README.md` | 10 | [ ] |
| | | **TOTAL KOMPONEN INTI WAJIB** | **100** | |

### B. Komponen Nilai Tambah / Poin Plus (Bonus Hingga +15 Poin)

| No | Fitur Nilai Tambah (Opsional) | Kriteria Implementasi Standar Industri | Poin Bonus | Ceklis |
|:--:|:---|:---|:---:|:---:|
| **+1** | **Soft Delete & Restore Data** | Mengimplementasikan `SoftDeletes` pada model `Project` sehingga data tidak hilang permanen dan dapat dipulihkan. | **+5 Poin** | [ ] |
| **+2** | **Image Preview Sebelum Simpan** | Menampilkan pratinjau gambar (*live image preview*) saat URL gambar dimasukkan pada form modal. | **+5 Poin** | [ ] |
| **+3** | **SweetAlert2 / Animated Dialog** | Menggunakan animasi dialog modern yang elegan untuk notifikasi toast dan konfirmasi hapus. | **+5 Poin** | [ ] |
| | | **TOTAL MAKSIMUM POIN BONUS** | **+15 Poin** | |

---

## 🔬 BEDAH TEKNIS

### 1. Bagaimana Laravel Sanctum Memvalidasi Bearer Token?
Saat browser mengirimkan request dengan header `Authorization: Bearer 1|abcde...`, middleware `auth:sanctum` memotong string tersebut menjadi dua bagian: ID token (`1`) dan teks rahasia (*plain text token* `abcde...`). Laravel mencari ID `1` pada tabel `personal_access_tokens`, lalu melakukan verifikasi *SHA-256 hash* terhadap string token rahasia tersebut. Jika cocok dan belum kedaluwarsa, Laravel secara otomatis mengikat objek model `User` pemilik token ke dalam `$request->user()`.

### 2. Mengapa Operasi DELETE Wajib Memiliki Konfirmasi Modal?
Menghapus data adalah operasi destruktif (*irreversible action*). Pengguna dapat saja salah mengklik tombol hapus saat berniat mengklik tombol edit jika kedua tombol diletakkan berdampingan. Menyediakan dialog konfirmasi (*Are you sure?*) memberikan kesempatan bagi administrator untuk membatalkan tindakan sebelum request HTTP `DELETE` dikirim ke server.

### 3. PUT vs PATCH: Apa Bedanya?
Secara standar RFC HTTP:
* **PUT:** Mengganti seluruh representasi data dengan data baru (*full replacement*).
* **PATCH:** Hanya memodifikasi sebagian kolom tertentu dari suatu data (*partial update*).
Dalam implementasi Laravel REST API praktis, method `PUT` atau `PATCH` dapat digunakan secara bergantian pada controller update.

---

## 📚 GLOSARIUM

1. **Authentication (Autentikasi):** Proses pembuktian identitas pengguna (memastikan "siapa Anda", misal melalui email dan kata sandi).
2. **Authorization (Autorisasi):** Proses penentuan hak akses pengguna (menentukan "apa yang boleh dan tidak boleh Anda lakukan", misal hanya Admin yang boleh menghapus data).
3. **Bearer Token:** Jenis token akses keamanan yang memberikan hak akses kepada siapa saja yang memegang (*bears*) token tersebut, biasanya disertakan dalam header HTTP `Authorization`.
4. **Laravel Sanctum:** Paket resmi Laravel yang menyediakan sistem autentikasi ringan untuk SPA (*Single Page Application*), aplikasi seluler, dan token API sederhana.
5. **CRUD:** Singkatan dari *Create* (Buat), *Read* (Baca), *Update* (Ubah), dan *Delete* (Hapus), empat operasi dasar dalam pengelolaan data persisten.
6. **Modal Dialog:** Elemen antarmuka pengguna yang muncul di atas konten utama halaman, menonaktifkan interaksi dengan latar belakang sampai dialog tersebut ditutup.
7. **Soft Delete:** Teknik penghapusan semu di mana rekaman data tidak dihapus dari harddisk/database, melainkan hanya ditandai dengan mengisi kolom tanggal `deleted_at`.
