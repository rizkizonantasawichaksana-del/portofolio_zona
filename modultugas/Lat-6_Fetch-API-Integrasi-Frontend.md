# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 6
## Integrasi Frontend & Backend Menggunakan Vanilla Asynchronous Fetch API
### Studi Kasus: Website Portofolio Mahasiswa (Rendering Dinamis & Form Kontak Interaktif)

---

> **Konteks Milestone:**
> Pada milestone sebelumnya, kamu telah menyelesaikan dua pilar utama:
> 1. **Pilar Frontend (FE-1 s/d FE-3):** Merancang antarmuka website portofolio modern, bersih, dan responsif menggunakan Tailwind CSS. Namun, seluruh kartu proyek, daftar keahlian, dan riwayat sertifikat masih bersifat **statis (*hardcoded HTML*)**.
> 2. **Pilar Backend & REST API (BE-1 s/d BE-2b):** Membangun skema database MySQL/Cloud DB, Model Eloquent, 6 endpoint `GET` untuk menyajikan data JSON, serta endpoint `POST /api/portfolio/messages` dengan validasi server-side `422 Unprocessable Entity` dan proteksi *Rate Limiting*.
> 
> **Misi Utama Milestone Ini (INT-1):**
> Kamu akan menyatukan kedua pilar tersebut! Menggunakan **Asynchronous JavaScript (*Fetch API*)**, kamu akan mengubah website portofoliomu dari halaman statis pasif menjadi **Web Application modern yang dinamis dan interaktif**. Data proyek, keahlian, dan sertifikat akan ditarik langsung dari database secara *asynchronous* tanpa *reload* halaman (*Single-Page Experience*), lengkap dengan indikator *loading skeleton*, penanganan galat (*error handling*), pengiriman formulir kontak instan, serta integrasi satu API publik eksternal (GitHub REST API) untuk menampilkan statistik repositori nyatamu!
>
> **Posisi Milestone ini:**
> ```
> FE-1 s/d FE-3 (Frontend Tailwind CSS) ✅
>          ↓
> BE-1a s/d BE-2b (Database, Eloquent, & RESTful API) ✅
>          ↓
> INT-1 (Integrasi Asynchronous Fetch API & DOM) ← KAMU DI SINI
>          ↓
> INT-2 (Panel Manajemen Admin CRUD & Autentikasi Sanctum)
>          ↓
> DEP-1 (Cloud Deployment & Hardening Produksi)
> ```

---

## 📋 Tabel Metadata Tugas

| Atribut | Keterangan |
| :--- | :--- |
| **Kode Latihan** | **Latihan 6 (INT-1)** |
| **Nama Branch Git & Tab Spreadsheet** | **`Lat-6_FetchIntegrasi`** *(Korelasi Mutlak 1:1, case-sensitive)* |
| **Topik Utama** | Asynchronous JavaScript (`async/await`, `fetch`), Manipulasi DOM Dinamis, Rendering Template Literal, State Management (*Loading Skeleton, Empty State, Error Toast*), Sanitasi Input, dan Integrasi API Publik Eksternal (*GitHub REST API*) |
| **Framework & Tools** | **Vanilla JS (ES6+) + Tailwind CSS + Laravel 10/11 Backend** |
| **Output yang Dikumpulkan** | Halaman website portofolio yang terintegrasi penuh dengan backend API: kartu keahlian (*skills*), proyek (*projects*), dan sertifikat (*certificates*) ter-render secara dinamis dari database, formulir kontak mengirimkan pesan via `POST fetch()` dengan validasi inline 422 & toast notifikasi, widget statistik profil GitHub aktif, dan seluruh kode ter-push di branch `Lat-6_FetchIntegrasi` |
| **Prasyarat** | Telah menyelesaikan dan lulus Latihan 3 (UI Tailwind), Latihan 5a (GET API), dan Latihan 5b (POST API & Validasi) |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan modul latihan ini, kamu diharapkan mampu:
1. Memahami konsep **Asynchronous JavaScript**, arsitektur *Event Loop*, *Promises*, serta sintaks modern **`async/await`**.
2. Menggunakan **Fetch API bawaan browser (*Native Fetch*)** untuk melakukan HTTP Request (`GET` dan `POST`) dengan konfigurasi *Headers* (`Accept: application/json`, `Content-Type: application/json`).
3. Mengonversi data JSON dari API menjadi elemen HTML antarmuka pengguna secara dinamis melalui manipulasi DOM (*Document Object Model*) dan *ES6 Template Literals*.
4. Mengimplementasikan **State Management UX Industri**: *Loading State* (*Shimmer Skeleton UI* via class Tailwind `animate-pulse`), *Empty State* (tampilan ramah saat data database masih kosong), dan *Error State*.
5. Menghubungkan formulir kontak (*Contact Form*) ke endpoint `POST /api/portfolio/messages` via `fetch()`, mengunci tombol saat proses (*button disabled with spinner*), menangkap error validasi **`HTTP 422`**, dan menampilkan pesan kesalahan tepat di bawah field input terkait.
6. Menerapkan teknik optimasi performa industri berupa **Debounced Live Search** untuk memfilter daftar proyek di sisi klien secara instan tanpa membebani browser.
7. Mengonsumsi layanan data pihak ketiga berupa **GitHub REST API Publik** untuk menampilkan foto profil, bio, dan total repositori publik secara langsung di website portofolio.

---

## 📚 Referensi Belajar Terkurasi

| Prioritas | Topik / Judul Artikel | Tautan Rujukan | Bahasa |
| :---: | :--- | :--- | :---: |
| ⭐ Utama | MDN Web Docs: Menggunakan Fetch API | https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch | EN |
| ⭐ Utama | MDN Web Docs: Asynchronous JavaScript (async/await) | https://developer.mozilla.org/en-US/docs/Learn/JavaScript/Asynchronous | EN |
| ⭐ Utama | Dokumentasi Resmi: GitHub REST API (Users Endpoint) | https://docs.github.com/en/rest/users/users | EN |
| 📖 Video | WPU (Sandhika Galih): Asynchronous JavaScript & Fetch API | https://www.youtube.com/playlist?list=PLFIM0718LjIWXagluzROrA-iBY9eeUt4w | 🇮🇩 ID |
| 📖 Bacaan | Petani Kode: Memahami Fetch API pada JavaScript Modern | https://www.petanikode.com/javascript-fetch/ | 🇮🇩 ID |
| 📖 Bacaan | SantriKoding: Integrasi REST API Laravel dengan JavaScript | https://santrikoding.com/tutorial-laravel-11-rest-api | 🇮🇩 ID |

---

## 🛠️ DUAL-TRACK LANGKAH PENGERJAAN

Kamu dapat memilih salah satu dari dua jalur pengerjaan di bawah ini:
* **Jalur Prosedural (Manual / Konseptual):** Direkomendasikan bagi kamu yang ingin memahami mekanika *DOM rendering*, penanganan respon HTTP, dan konstruksi *template literals* langkah demi langkah.
* **Jalur Cepat Standar Industri (Modular Architecture):** Pendekatan modular di mana fungsi JavaScript dipisahkan ke dalam berkas-berkas terpisah (`api.js`, `render.js`, `app.js`) agar kode bersih, mudah dirawat (*maintainable*), dan siap diadopsi untuk proyek skala besar (seperti Tugas Kelompok).

---

### JALUR PROSEDURAL: LANGKAH DEMI LANGKAH

#### Langkah 1: Persiapan Branch & Integrasi File Script
Pastikan kamu berpindah ke branch baru sesuai aturan penamaan baku:

```powershell
# 1. Pastikan repositori lokal berada di direktori proyek portofolio
cd d:\OneDrive\Documents\Ngajar\Materi\P.Web\P.Web2\portfolio-laravel

# 2. Buat dan checkout ke branch resmi Latihan 6
git checkout -b Lat-6_FetchIntegrasi

# 3. Pastikan server backend Laravel berjalan normal
php artisan serve
```

Di dalam berkas Blade utamamu (`resources/views/welcome.blade.php` atau `index.html`), siapkan kontainer target tempat data JSON akan disuntikkan oleh JavaScript. Berikan atribut `id` yang unik pada elemen-elemen tersebut:

```html
<!-- Kontainer Keahlian (Skills) -->
<section id="skills" class="py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-8">Keahlian & Teknologi</h2>
        <!-- Target Kontainer Dinamis -->
        <div id="skills-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <!-- Skeleton Loading akan muncul di sini sebelum data selesai ditarik -->
        </div>
    </div>
</section>

<!-- Kontainer Proyek (Projects) -->
<section id="projects" class="py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <h2 class="text-3xl font-bold text-slate-800">Koleksi Proyek</h2>
            <!-- Input Pencarian Cepat (Debounced Filter) -->
            <input 
                type="text" 
                id="search-project" 
                placeholder="Cari nama proyek atau teknologi..." 
                class="px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none w-full sm:w-72"
            >
        </div>
        <!-- Target Kontainer Dinamis -->
        <div id="projects-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Data Proyek dari API akan dirender di sini -->
        </div>
    </div>
</section>

<!-- Kontainer Sertifikat (Certificates) -->
<section id="certificates" class="py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-8">Sertifikasi & Penghargaan</h2>
        <div id="certificates-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <!-- Data Sertifikat dari API akan dirender di sini -->
        </div>
    </div>
</section>

<!-- Target Widget Statistik GitHub Eksternal (Di bagian Hero atau Footer) -->
<div id="github-stats-container" class="mt-6 flex items-center justify-center gap-4">
    <!-- Statistik GitHub ditarik dari API eksternal -->
</div>
```

Hubungkan berkas JavaScript utama di baris sebelum penutup tag `</body>`:

```html
    <!-- Script Integrasi Fetch API -->
    <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
```

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Kesiapan Kontainer DOM & Pemuatan Skrip
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Keberadaan Berkas JS | Buat berkas `public/js/portfolio.js` dengan isi: `console.log('Portfolio Fetch Engine Loaded');` | File tersimpan di `public/js/portfolio.js` | Buat folder `public/js` jika belum ada |
> | 2 | Konsol Browser | Buka website di browser (`http://127.0.0.1:8000`), tekan `F12` lalu pilih tab **Console** | Muncul pesan `"Portfolio Fetch Engine Loaded"` | Periksa path tag `<script src="...">` di Blade |
> | 3 | Verifikasi Elemen DOM | Ketik di console: `document.getElementById('projects-container')` | Mengembalikan elemen `<div>` (bukan `null`) | Pastikan atribut `id` pada tag section sudah persis |
>
> ⛔ **JANGAN LANJUTKAN JIKA KONSOL BROWSER MASIH BERSIFAT NULL ATAU TIDAK MERESPONS!**

---

#### Langkah 2: Mengimplementasikan Pola Asynchronous Fetch & Loading Skeleton

Buka berkas `public/js/portfolio.js`. Kita akan menyusun fungsi penarik data dengan *UX pattern* profesional:
1. Tampilkan animasi *Skeleton Loading* (blok abu-abu berkedip menggunakan kelas Tailwind `animate-pulse`).
2. Kirim request `fetch()` ke endpoint API backend.
3. Konversi response JSON dan suntikkan ke dalam DOM (*Template Literals*).
4. Jika server lambat atau error, tangani dengan *fallback error UI* yang ramah.

```javascript
/**
 * PORTFOLIO FETCH ENGINE
 * Asynchronous Data Integrator & DOM Renderer
 */

// Konfigurasi Endpoint API Backend
const API_BASE_URL = '/api';

// Fungsi Helper untuk Menampilkan Loading Skeleton
function renderSkeleton(containerId, count = 3, cardType = 'project') {
    const container = document.getElementById(containerId);
    if (!container) return;

    let skeletonHTML = '';
    for (let i = 0; i < count; i++) {
        if (cardType === 'skill') {
            skeletonHTML += `
                <div class="animate-pulse bg-white p-4 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-3">
                    <div class="rounded-full bg-slate-200 h-10 w-10"></div>
                    <div class="flex-1 space-y-2">
                        <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                        <div class="h-3 bg-slate-100 rounded w-1/2"></div>
                    </div>
                </div>
            `;
        } else {
            skeletonHTML += `
                <div class="animate-pulse bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-200 h-44 w-full"></div>
                    <div class="p-5 space-y-3">
                        <div class="h-5 bg-slate-200 rounded w-2/3"></div>
                        <div class="h-3 bg-slate-100 rounded w-full"></div>
                        <div class="h-3 bg-slate-100 rounded w-4/5"></div>
                        <div class="pt-2 flex gap-2">
                            <div class="h-6 bg-slate-200 rounded-full w-14"></div>
                            <div class="h-6 bg-slate-200 rounded-full w-16"></div>
                        </div>
                    </div>
                </div>
            `;
        }
    }
    container.innerHTML = skeletonHTML;
}

// 1. FUNGSI FETCH SKILLS (Keahlian)
async function loadSkills() {
    const container = document.getElementById('skills-container');
    if (!container) return;

    renderSkeleton('skills-container', 6, 'skill');

    try {
        const response = await fetch(`${API_BASE_URL}/skills`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);

        const result = await response.json();
        const skills = result.data || [];

        if (skills.length === 0) {
            container.innerHTML = `<p class="col-span-full text-center text-slate-500 py-6">Belum ada keahlian yang ditambahkan ke database.</p>`;
            return;
        }

        container.innerHTML = skills.map(skill => `
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300 flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    ${skill.nama_skill ? skill.nama_skill.charAt(0).toUpperCase() : '⚡'}
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800 text-sm sm:text-base">${skill.nama_skill}</h3>
                    <span class="inline-block px-2 py-0.5 text-xs rounded-full font-medium ${
                        skill.tingkat_keahlian === 'Expert' ? 'bg-purple-100 text-purple-700' :
                        skill.tingkat_keahlian === 'Advanced' ? 'bg-indigo-100 text-indigo-700' :
                        'bg-blue-100 text-blue-700'
                    }">
                        ${skill.tingkat_keahlian || 'Intermediate'}
                    </span>
                </div>
            </div>
        `).join('');

    } catch (error) {
        console.error('Gagal memuat skills:', error);
        container.innerHTML = `
            <div class="col-span-full bg-red-50 border border-red-200 text-red-600 p-4 rounded-lg text-center text-sm">
                Gagal memuat data keahlian dari server. Pastikan server Laravel aktif.
            </div>
        `;
    }
}
```

---

#### Langkah 3: Rendering Proyek Dinamis dengan Client-Side Debounced Search

Koleksi proyek membutuhkan interaktivitas tinggi. Selain merender kartu proyek dari endpoint `GET /api/projects`, kita menyediakan kolom pencarian (*search bar*). Menggunakan teknik **Debouncing (400ms)**, pencarian akan memfilter kartu secara instan di layar tanpa membuat browser lag!

```javascript
// Variable Global Penampung Data Proyek untuk Keperluan Filter Cepat
let allProjectsData = [];

// 2. FUNGSI FETCH PROJECTS (Proyek Portofolio)
async function loadProjects() {
    const container = document.getElementById('projects-container');
    if (!container) return;

    renderSkeleton('projects-container', 3, 'project');

    try {
        const response = await fetch(`${API_BASE_URL}/projects`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);

        const result = await response.json();
        allProjectsData = result.data || [];

        renderProjectCards(allProjectsData);

    } catch (error) {
        console.error('Gagal memuat projects:', error);
        container.innerHTML = `
            <div class="col-span-full bg-red-50 border border-red-200 text-red-600 p-4 rounded-lg text-center text-sm">
                Gagal memuat daftar proyek dari API.
            </div>
        `;
    }
}

// Fungsi Render Kartu Proyek ke DOM
function renderProjectCards(projects) {
    const container = document.getElementById('projects-container');
    if (!container) return;

    if (projects.length === 0) {
        container.innerHTML = `
            <div class="col-span-full text-center py-12 bg-white rounded-xl border border-dashed border-slate-300">
                <p class="text-slate-500 font-medium">Tidak ada proyek yang sesuai dengan kriteria pencarian.</p>
            </div>
        `;
        return;
    }

    container.innerHTML = projects.map(project => {
        // Parsing teknologi jika formatnya JSON array atau string koma
        let techList = [];
        if (Array.isArray(project.teknologi)) {
            techList = project.teknologi;
        } else if (typeof project.teknologi === 'string') {
            try {
                techList = JSON.parse(project.teknologi);
            } catch (e) {
                techList = project.teknologi.split(',').map(t => t.trim());
            }
        }

        const fallbackImg = 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80';
        const projectImg = project.gambar || fallbackImg;

        return `
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col group">
                <div class="relative overflow-hidden h-48 bg-slate-100">
                    <img 
                        src="${projectImg}" 
                        alt="${project.judul_proyek}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        onerror="this.src='${fallbackImg}'"
                    >
                    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-md text-xs font-semibold text-slate-700 shadow-sm">
                        ${project.kategori || 'Web App'}
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">
                            ${project.judul_proyek}
                        </h3>
                        <p class="text-slate-600 text-sm line-clamp-3 mb-4 leading-relaxed">
                            ${project.deskripsi || 'Deskripsi proyek belum diisi.'}
                        </p>
                    </div>
                    <div>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            ${techList.map(tech => `
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-xs rounded-md font-medium">
                                    ${tech}
                                </span>
                            `).join('')}
                        </div>
                        <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                            ${project.link_demo ? `
                                <a href="${project.link_demo}" target="_blank" rel="noopener noreferrer" class="flex-1 text-center py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                    Lihat Demo
                                </a>
                            ` : ''}
                            ${project.link_github ? `
                                <a href="${project.link_github}" target="_blank" rel="noopener noreferrer" class="p-2 border border-slate-200 hover:border-slate-400 rounded-lg text-slate-600 hover:text-slate-900 transition-colors text-xs flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                </a>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// 💡 TIPS INDUSTRI: Debounce Helper (Mencegah Lag saat Mengetik Cepat)
function debounce(func, wait = 400) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Inisialisasi Listener Pencarian Proyek
const searchInput = document.getElementById('search-project');
if (searchInput) {
    searchInput.addEventListener('input', debounce((e) => {
        const keyword = e.target.value.toLowerCase().trim();
        const filtered = allProjectsData.filter(proj => {
            const matchTitle = (proj.judul_proyek || '').toLowerCase().includes(keyword);
            const matchDesc = (proj.deskripsi || '').toLowerCase().includes(keyword);
            const matchTech = JSON.stringify(proj.teknologi || '').toLowerCase().includes(keyword);
            return matchTitle || matchDesc || matchTech;
        });
        renderProjectCards(filtered);
    }, 350));
}
```

---

#### Langkah 4: Rendering Sertifikat & Pengalaman

Lengkapi fungsi untuk merender sertifikat dari endpoint `GET /api/certificates`:

```javascript
// 3. FUNGSI FETCH CERTIFICATES (Sertifikasi)
async function loadCertificates() {
    const container = document.getElementById('certificates-container');
    if (!container) return;

    renderSkeleton('certificates-container', 3, 'project');

    try {
        const response = await fetch(`${API_BASE_URL}/certificates`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);

        const result = await response.json();
        const certs = result.data || [];

        if (certs.length === 0) {
            container.innerHTML = `<p class="col-span-full text-center text-slate-500 py-6">Belum ada sertifikat.</p>`;
            return;
        }

        container.innerHTML = certs.map(cert => `
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <h3 class="font-bold text-slate-800">${cert.nama_sertifikat}</h3>
                    <span class="text-xs px-2 py-1 bg-amber-50 text-amber-700 font-semibold rounded">
                        ${cert.tahun || 'Terverifikasi'}
                    </span>
                </div>
                <p class="text-sm text-slate-600 mb-3">${cert.penerbit}</p>
                ${cert.link_kredensial ? `
                    <a href="${cert.link_kredensial}" target="_blank" rel="noopener noreferrer" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold inline-flex items-center gap-1">
                        Lihat Kredensial ↗
                    </a>
                ` : ''}
            </div>
        `).join('');

    } catch (error) {
        console.error('Gagal memuat sertifikat:', error);
        container.innerHTML = `<p class="col-span-full text-center text-red-500 py-4 text-sm">Gagal memuat data sertifikat.</p>`;
    }
}
```

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Rendering Dinamis Data GET
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Shimmer Skeleton | Refresh browser dengan koneksi throttled (Tab Network: *Fast 3G*) | Muncul kotak abu-abu berkedip sebelum kartu asli muncul | Pastikan fungsi `renderSkeleton()` dipanggil sebelum `await fetch()` |
> | 2 | Rendering Kartu Proyek | Buka halaman portfolio di browser | Seluruh kartu proyek tampil lengkap dengan badge kategori dan gambar | Pastikan endpoint `GET /api/projects` merespons status `200 OK` |
> | 3 | Live Debounced Filter | Ketik nama salah satu teknologi (misal: "Laravel" atau "Tailwind") di kotak cari | Daftar kartu terfilter otomatis dalam ~400ms tanpa tombol submit | Cek event listener `search-project` dan fungsi `debounce()` |
>
> ⛔ **JANGAN LANJUTKAN KE FORM POST JIKA DATA GET BELUM DAPAT TAMPIL SEMPURNA!**

---

#### Langkah 5: Mengirim Form Kontak via POST Fetch, Validasi 422, & Toast Notifikasi

Kini saatnya menghubungkan form kontak ke endpoint `POST /api/portfolio/messages` (yang telah kita uji dengan Postman pada Latihan 5b). 

Pastikan markup formulir kontak di `welcome.blade.php` memiliki atribut `id` dan tempat pesan error inline:

```html
<section id="contact" class="py-16 bg-white">
    <div class="max-w-xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-slate-800 text-center mb-2">Hubungi Saya</h2>
        <p class="text-slate-600 text-center text-sm mb-8">Punya tawaran proyek atau ingin berdiskusi? Tinggalkan pesan di bawah ini.</p>

        <!-- Kotak Toast Notifikasi Global -->
        <div id="toast-notification" class="hidden mb-6 p-4 rounded-xl text-sm font-medium transition-all duration-300"></div>

        <form id="contact-form" class="space-y-5">
            <!-- Field Nama Pengirim -->
            <div>
                <label for="nama_pengirim" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input 
                    type="text" 
                    id="nama_pengirim" 
                    name="nama_pengirim" 
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                    placeholder="Contoh: Budi Pratama"
                >
                <p id="error-nama_pengirim" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>

            <!-- Field Email Pengirim -->
            <div>
                <label for="email_pengirim" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email *</label>
                <input 
                    type="email" 
                    id="email_pengirim" 
                    name="email_pengirim" 
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                    placeholder="budi@example.com"
                >
                <p id="error-email_pengirim" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>

            <!-- Field Subjek Pesan -->
            <div>
                <label for="subjek" class="block text-sm font-semibold text-slate-700 mb-1">Subjek / Topik</label>
                <input 
                    type="text" 
                    id="subjek" 
                    name="subjek" 
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                    placeholder="Contoh: Tawaran Proyek Web Freelance"
                >
                <p id="error-subjek" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>

            <!-- Field Isi Pesan -->
            <div>
                <label for="isi_pesan" class="block text-sm font-semibold text-slate-700 mb-1">Isi Pesan *</label>
                <textarea 
                    id="isi_pesan" 
                    name="isi_pesan" 
                    rows="4" 
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                    placeholder="Tuliskan detail pesan atau pertanyaanmu di sini..."
                ></textarea>
                <p id="error-isi_pesan" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>

            <!-- Tombol Submit dengan Spinner -->
            <button 
                type="submit" 
                id="btn-submit-message" 
                class="w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2 disabled:bg-indigo-400 disabled:cursor-not-allowed"
            >
                <span id="btn-text">Kirim Pesan Sekarang</span>
                <svg id="btn-spinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>
</section>
```

Tambahkan logika *Asynchronous Form Handling* di `public/js/portfolio.js`:

```javascript
// 4. LOGIKA PENGIRIMAN FORM KONTAK (POST FETCH)
const contactForm = document.getElementById('contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        // 1. Reset Pesan Error Sebelumnya
        resetFormErrors();

        // 2. Kunci Tombol (Loading State)
        setSubmitLoading(true);

        // 3. Ambil Nilai Input
        const payload = {
            nama_pengirim: document.getElementById('nama_pengirim').value.trim(),
            email_pengirim: document.getElementById('email_pengirim').value.trim(),
            subjek: document.getElementById('subjek').value.trim(),
            isi_pesan: document.getElementById('isi_pesan').value.trim()
        };

        try {
            const response = await fetch(`${API_BASE_URL}/portfolio/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            // Skenario A: HTTP 201 Created (Sukses)
            if (response.status === 201 || response.ok) {
                showToast('success', result.message || 'Pesan Anda berhasil terkirim! Terima kasih telah menghubungi.');
                contactForm.reset();
            } 
            // Skenario B: HTTP 422 Unprocessable Entity (Validasi Backend Gagal)
            else if (response.status === 422) {
                const errors = result.errors || {};
                displayValidationErrors(errors);
                showToast('error', 'Mohon periksa kembali kolom formulir yang bertanda merah.');
            } 
            // Skenario C: HTTP 429 Too Many Requests (Kena Rate Limiting)
            else if (response.status === 429) {
                showToast('error', 'Terlalu banyak pesan dikirim dalam waktu singkat. Mohon tunggu 1 menit.');
            } 
            // Skenario D: Galat Server Lainnya
            else {
                showToast('error', result.message || 'Terjadi kesalahan pada server saat mengirim pesan.');
            }

        } catch (error) {
            console.error('Fetch error:', error);
            showToast('error', 'Gagal terhubung ke server. Periksa koneksi internet atau server backend.');
        } finally {
            setSubmitLoading(false);
        }
    });
}

// Helper: Tampilkan Notifikasi Toast
function showToast(type, message) {
    const toast = document.getElementById('toast-notification');
    if (!toast) return;

    toast.className = 'mb-6 p-4 rounded-xl text-sm font-medium transition-all duration-300 block';
    if (type === 'success') {
        toast.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-200');
        toast.innerHTML = `✅ <strong>Berhasil!</strong> ${message}`;
    } else {
        toast.classList.add('bg-rose-50', 'text-rose-700', 'border', 'border-rose-200');
        toast.innerHTML = `⚠️ <strong>Pemberitahuan:</strong> ${message}`;
    }

    toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Helper: Tampilkan Pesan Error Validasi Tepat di Bawah Input
function displayValidationErrors(errors) {
    for (const [field, messages] of Object.entries(errors)) {
        const errorElement = document.getElementById(`error-${field}`);
        const inputElement = document.getElementById(field);

        if (errorElement) {
            errorElement.innerText = messages[0];
            errorElement.classList.remove('hidden');
        }
        if (inputElement) {
            inputElement.classList.add('border-red-500', 'focus:ring-red-400');
        }
    }
}

// Helper: Bersihkan Semua Tanda Error
function resetFormErrors() {
    const errorTexts = document.querySelectorAll('[id^="error-"]');
    errorTexts.forEach(el => {
        el.innerText = '';
        el.classList.add('hidden');
    });

    const inputs = document.querySelectorAll('#contact-form input, #contact-form textarea');
    inputs.forEach(input => {
        input.classList.remove('border-red-500', 'focus:ring-red-400');
    });

    const toast = document.getElementById('toast-notification');
    if (toast) toast.classList.add('hidden');
}

// Helper: Mengatur Status Tombol Kirim
function setSubmitLoading(isLoading) {
    const btn = document.getElementById('btn-submit-message');
    const text = document.getElementById('btn-text');
    const spinner = document.getElementById('btn-spinner');

    if (!btn) return;

    if (isLoading) {
        btn.disabled = true;
        if (text) text.innerText = 'Mengirim Pesan...';
        if (spinner) spinner.classList.remove('hidden');
    } else {
        btn.disabled = false;
        if (text) text.innerText = 'Kirim Pesan Sekarang';
        if (spinner) spinner.classList.add('hidden');
    }
}
```

---

#### Langkah 6: Mengonsumsi API Publik Eksternal (GitHub REST API)

Sebagai bukti bahwa kamu mampu mengintegrasikan layanan pihak ketiga (*Third-Party API*), kita akan menarik profil akun GitHub milikmu langsung dari **GitHub REST API v3 Publik**:
* **Endpoint Publik:** `GET https://api.github.com/users/{username}`
* **Data yang Diambil:** Foto avatar GitHub, Jumlah Repositori Publik (`public_repos`), dan Jumlah Pengikut (`followers`).

Tambahkan fungsi berikut di `public/js/portfolio.js`:

```javascript
// 5. KONSUMSI API EKSTERNAL: GITHUB REST API
async function loadGitHubStats(username = 'your-github-username') {
    const container = document.getElementById('github-stats-container');
    if (!container) return;

    // Ganti dengan username GitHub aslimu!
    const GITHUB_USERNAME = username === 'your-github-username' ? 'octocat' : username;

    try {
        const response = await fetch(`https://api.github.com/users/${GITHUB_USERNAME}`);
        if (!response.ok) return; // Silent fail jika offline/rate limit GitHub

        const data = await response.json();

        container.innerHTML = `
            <a href="${data.html_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800 transition-colors shadow-sm text-xs sm:text-sm">
                <img src="${data.avatar_url}" alt="GitHub Avatar" class="w-6 h-6 rounded-full border border-slate-700">
                <div class="flex items-center gap-2">
                    <span class="font-semibold">@${data.login}</span>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-300">${data.public_repos} Repositori</span>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-300">${data.followers} Followers</span>
                </div>
            </a>
        `;
    } catch (e) {
        console.warn('Gagal memuat GitHub Stats:', e);
    }
}

// Inisialisasi Seluruh Fungsi Saat Halaman Selesai Dimuat
document.addEventListener('DOMContentLoaded', () => {
    loadSkills();
    loadProjects();
    loadCertificates();
    // Ganti 'ajibagus' dengan username GitHub aslimu!
    loadGitHubStats('ajibagus'); 
});
```

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Pengiriman Form POST & Tangkapan 422
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Unhappy Path (Input Kosong) | Kosongkan semua field, lalu klik tombol "Kirim Pesan Sekarang" | Muncul pesan error merah di bawah field nama & email, status HTTP di Network tab `422` | Pastikan header `'Accept': 'application/json'` disertakan pada opsi `fetch()` |
> | 2 | Happy Path (Input Benar) | Isi nama, email valid, subjek, pesan minimal 10 karakter, lalu submit | Tombol menampilkan spinner, setelah selesai muncul toast hijau, form ter-reset, HTTP `201` | Periksa koneksi database MySQL/Cloud DB dan tabel `messages` |
> | 3 | Widget API GitHub | Periksa elemen `#github-stats-container` | Tampil widget pill gelap berisi avatar, nama username, jumlah repo & followers | Pastikan koneksi internet aktif dan username GitHub valid |
>
> ⛔ **JANGAN MELAKUKAN COMMIT GIT JIKA MASIH MENEMUI ERROR 500 ATAU LAYAR BLANK!**

---

### 💡 TIPS KOLABORASI TIM: FLEKSIBILITAS LOKAL VS CLOUD DATABASE PADA FETCH API

Saat bekerja dalam tim (seperti pada Tugas Kelompok), beberapa anggota mungkin menggunakan server backend lokal sedangkan anggota lain menguji melalui backend yang sudah ter-deploy di cloud (*remote*).

Agar kode JavaScript di frontend tidak perlu diubah-ubah secara manual setiap kali berganti server, terapkan konfigurasi **Dynamic Base URL** berbasis *Environment*:

```javascript
// Konfigurasi Base URL Adaptif:
// Otomatis mengenali apakah sedang berjalan di localhost atau cloud hosting!
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1'
    ? '/api' 
    : 'https://backend-portofolio-kamu.up.railway.app/api';
```

Dengan pola di atas, aplikasi kalian akan berjalan mulus di laptop masing-masing maupun saat didemokan langsung di depan Dosen!

---

## 📸 BUKTI PENGERJAAN VISUAL

Sebagai lampiran bukti pengerjaan mandiri pada berkas `README.md` dan Laporan, kamu diwajibkan menyertakan 3 tangkapan layar (*screenshot*) tajam:

1. **Screenshot 1: Shimmer Loading Skeleton:**  
   Buka Developer Tools (`F12`), masuk ke tab **Network**, atur *Throttling* ke **Slow 3G / Fast 3G**, lalu *refresh* halaman. Ambil tangkapan layar saat kartu proyek masih berupa balok abu-abu berkedip (*skeleton state*).
2. **Screenshot 2: Penanganan Validasi Form 422 Inline:**  
   Buka form kontak, klik tombol kirim dalam kondisi field kosong. Ambil tangkapan layar yang memperlihatkan pesan error merah tepat di bawah kolom input beserta tab Network yang menampilkan status `422 Unprocessable Entity`.
3. **Screenshot 3: Respons Sukses 201 & Toast Notifikasi:**  
   Kirimkan pesan yang valid. Ambil tangkapan layar saat toast hijau "Pesan Anda berhasil terkirim!" muncul di atas formulir.

---

## 🧪 HOLISTIC END-TO-END SANITY TEST (PENGUJIAN KESELURUHAN)

Sebelum mengumpulkan tugas ke Google Spreadsheet kelas, lakukan audit pra-terbang 5 menit berikut:

```powershell
# 1. Pastikan seluruh rute API backend siap melayani request
php artisan route:list --path=api

# 2. Uji respon endpoint GET via PowerShell
(Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/projects" -Method GET).data[0]

# 3. Uji responsivitas di smartphone (Viewport 375px)
# Buka Developer Tools (F12) -> Tekan Ctrl+Shift+M (Toggle Device Toolbar) -> Pilih iPhone SE / 375px.
# Pastikan tidak ada scroll horizontal dan tombol kirim pesan pas di layar.

# 4. Pastikan file .env TIDAK ter-commit ke Git
git status
# Periksa: Berkas .env tidak boleh muncul di daftar Changes to be committed!
```

---

## 🚀 ATURAN PENGUMPULAN KE SPREADSHEET & FORMAT BRANCH GIT

1. **Komitmen Git (Commit & Push):**
   ```powershell
   git add resources/views/welcome.blade.php public/js/portfolio.js README.md
   git commit -m "feat(fetch): integrasi get api projects skills, post contact form 422 handler, dan github stats"
   git push origin Lat-6_FetchIntegrasi
   ```
2. **Kesesuaian Nama Branch & Tab Spreadsheet:**  
   Wajib menggunakan branch **`Lat-6_FetchIntegrasi`** (persis sama dengan nama tab spreadsheet kelas).
3. **Format Pengisian di Google Spreadsheet:**  
   Kunjungi tab **`Lat-6_FetchIntegrasi`** pada Spreadsheet kelas, lalu isi tautan repositori spesifik branch:  
   `https://github.com/[username-kamu]/[nama-repo]/tree/Lat-6_FetchIntegrasi`

> [!CAUTION]
> **Peringatan Akses Repositori:**  
> Repositori GitHub wajib berstatus **PUBLIC**. Jika disetel *Private*, Dosen dan Asisten Praktikum akan menemui halaman `404 Not Found` sehingga tugas tidak dapat dinilai!

---

## 🔍 PANDUAN AKSESIBILITAS PENGUJI (DOSEN & ASISTEN)

Agar Dosen dan Asisten Praktikum dapat menguji hasil integrasi Fetch API kamu dengan cepat dan objektif, pastikan kamu menyediakan:
1. **Instruksi Menjalankan Server di `README.md`:**  
   Cantumkan langkah ringkas menjalankan backend: `composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan migrate --seed`, dan `php artisan serve`.
2. **Ketersediaan Data Seeder:**  
   Pastikan perintah `php artisan migrate:fresh --seed` telah mengisi minimal 3 keahlian, 3 proyek, dan 2 sertifikat agar saat halaman dibuka data langsung tampil tanpa kondisi kosong.
3. **Endpoint Terbuka Tanpa Halangan CORS:**  
   Pastikan file konfigurasi `config/cors.php` mengizinkan akses dari domain lokal.

---

## ✅ CHECKLIST EVALUASI MANDIRI

### A. Komponen Inti Wajib (Total = 100 Poin)

| No | Komponen Evaluasi Inti (Wajib) | Kondisi Ideal Kelulusan | Poin | Ceklis |
|:--:|:---|:---|:---:|:---:|
| 1  | **Branch Sesuai Standar** | Berada di branch `Lat-6_FetchIntegrasi`, repositori public | 10 | [ ] |
| 2  | **Loading Skeleton UX** | Menampilkan animasi *skeleton shimmer* (`animate-pulse`) saat data diambil | 10 | [ ] |
| 3  | **Dynamic Fetch Skills** | Keahlian ter-render dari `GET /api/skills` dengan badge tingkat kemahiran | 15 | [ ] |
| 4  | **Dynamic Fetch Projects** | Proyek ter-render dari `GET /api/projects` lengkap dengan thumbnail, tag, dan link | 20 | [ ] |
| 5  | **Dynamic Fetch Certificates** | Sertifikat ter-render dari `GET /api/certificates` dengan penerbit dan tahun | 10 | [ ] |
| 6  | **Asynchronous POST Contact Form** | Formulir kontak mengirim payload via `POST fetch()` tanpa reload halaman penuh | 15 | [ ] |
| 7  | **Inline 422 Error Handling** | Error validasi dari backend tampil tepat di bawah field input yang bermasalah | 10 | [ ] |
| 8  | **Feedback UX (Spinner & Toast)** | Tombol menampilkan status loading/spinner, toast notifikasi sukses/gagal muncul | 10 | [ ] |
| | | **TOTAL KOMPONEN INTI WAJIB** | **100** | |

### B. Komponen Nilai Tambah / Poin Plus (Bonus Hingga +15 Poin)

| No | Fitur Nilai Tambah (Opsional) | Kriteria Implementasi Standar Industri | Poin Bonus | Ceklis |
|:--:|:---|:---|:---:|:---:|
| **+1** | **Debounced Live Project Search** | Input pencarian memfilter kartu proyek di layar dengan jeda waktu `debounce(func, 400)` tanpa memicu lag. | **+5 Poin** | [ ] |
| **+2** | **Integrasi API Publik GitHub** | Berhasil menarik avatar, jumlah repositori, dan followers dari `https://api.github.com/users/{username}`. | **+5 Poin** | [ ] |
| **+3** | **Empty State & Fallback Image** | Menyediakan gambar cadangan (*fallback placeholder*) via event `onerror` jika link gambar proyek rusak. | **+5 Poin** | [ ] |
| | | **TOTAL MAKSIMUM POIN BONUS** | **+15 Poin** | |

---

## 🔬 BEDAH TEKNIS

### 1. Perbedaan Mendasar: Synchronous Form Submit vs Asynchronous Fetch API
Pada aplikasi web klasik, penyerahan formulir (`<form action="/kirim" method="POST">`) menyebabkan browser melakukan navigasi penuh: layar berkedip putih, seluruh aset (CSS, gambar, JavaScript) diunduh ulang dari nol, dan posisi scroll pengguna kembali ke paling atas.  
Sebaliknya, **Fetch API** mengirimkan data mentah di latar belakang (*background network request*). Browser tetap berada di halaman yang sama, hanya bagian UI yang relevan yang diperbarui, menghasilkan pengalaman aplikasi web yang mulus, cepat, dan profesional (*Single-Page Feel*).

### 2. Mengapa Header `Accept: application/json` Sangat Krusial di Laravel?
Saat Laravel mendeteksi kegagalan validasi pada request standar, perilakunya adalah mengembalikan redirect HTTP 302 kembali ke halaman sebelumnya. Namun, jika kita menyertakan header `Accept: application/json` pada opsi `fetch()`, Laravel menyadari bahwa request tersebut berasal dari klien API/JavaScript, sehingga secara otomatis mengembalikan respons status **`HTTP 422 Unprocessable Entity`** lengkap dengan objek rincian kesalahan dalam format JSON:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email_pengirim": ["Format email tidak valid."]
  }
}
```

### 3. Konsep Debouncing: Mengapa Kita Butuh `clearTimeout`?
Saat pengguna mengetik kata "Laravel" di kotak pencarian, event `input` akan terpanggil sebanyak 7 kali dalam rentang 1 detik. Jika setiap huruf memicu kalkulasi filter array atau penarikan data ke server, antarmuka akan patah-patah (*stuttering*).  
Teknik **Debouncing** menahan eksekusi fungsi selama $N$ milidetik (misal 400ms). Setiap kali pengguna menekan tombol baru sebelum waktu tunggu habis, timer sebelumnya dibatalkan (`clearTimeout`) dan timer baru dihidupkan. Fungsi pencarian baru benar-benar dijalankan setelah pengguna berhenti mengetik selama 400 milidetik.

---

## 📚 GLOSARIUM

1. **Asynchronous (Asinkron):** Paradigma eksekusi kode di mana suatu operasi yang membutuhkan waktu tunggu (seperti request jaringan ke database) berjalan di latar belakang tanpa memblokir antarmuka pengguna (*non-blocking*).
2. **Promise:** Objek dalam JavaScript yang merepresentasikan penyelesaian (atau kegagalan) dari suatu operasi asinkron beserta nilai hasilnya. Memiliki 3 status: *pending*, *fulfilled*, atau *rejected*.
3. **`async / await`:** Sintaks modern ES2017 yang membungkus *Promise* agar alur kode asinkron dapat ditulis dan dibaca dengan gaya terstruktur menyerupai kode sinkron.
4. **DOM (Document Object Model):** Representasi pohon (*tree structure*) dari dokumen HTML di memori browser yang memungkinkan JavaScript membaca, menambah, mengubah, atau menghapus elemen dan atribut secara langsung.
5. **Template Literals (Template Strings):** Fitur string ES6 yang menggunakan tanda kutip terbalik (*backticks* `` ` ``) yang memungkinkan penyisipan variabel langsung via `${expression}` dan pembuatan string multi-baris tanpa tanda sambung `+`.
6. **Skeleton Loading:** Pola antarmuka yang menampilkan kerangka tiruan berupa balok abu-abu berkedip (*shimmer*) di posisi konten yang sedang dimuat, memberikan ilusi persepsi kecepatan yang lebih baik daripada sekadar layar putih kosong.
7. **Debounce:** Pola pemrograman untuk membatasi frekuensi pemanggilan suatu fungsi, memastikan fungsi tersebut hanya dieksekusi sekali setelah jeda waktu tertentu berlalu sejak pemanggilan terakhir.
