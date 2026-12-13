# PANDUAN PRAKTIKUM PEMROGRAMAN WEB 2 - LATIHAN 3
## Framework CSS — Tailwind CSS (Landing Page Portofolio)
### Studi Kasus: Website Portofolio Mahasiswa

---

> **Konteks Milestone:**
> Ini adalah milestone ketiga dalam jalur Frontend (FE).
> - **FE-1** → Struktur halaman dengan HTML5 Semantik *(sudah selesai)*
> - **FE-2** → Tampilan dan perilaku dengan CSS & JavaScript *(sudah selesai)*
> - **FE-3** → Framework CSS modern dengan **Tailwind CSS** *(milestone ini)*
>
> Pada milestone ini, kode HTML dan struktur halaman yang sudah kamu buat di FE-1 dan FE-2
> akan **ditingkatkan** dengan menggunakan sistem Tailwind CSS secara menyeluruh,
> sehingga menghasilkan tampilan yang lebih konsisten, responsif, dan efisien.

---

| Info Tugas | Keterangan |
|:---|:---|
| **Kode Milestone** | FE-3 |
| **Topik** | Framework CSS Utility-First — Tailwind CSS |
| **Output Utama** | Landing page portofolio pribadi yang responsif (Mobile, Tablet, Desktop) |
| **Teknologi** | Tailwind CSS via Vite (Node.js build tool) |
| **Data** | Data dummy/statis yang sudah ada dari FE-1 & FE-2 |

---

## 🎯 Tujuan Pembelajaran

Setelah menyelesaikan milestone ini, kamu diharapkan mampu:
1. Memahami konsep *utility-first CSS* dan perbedaannya dengan CSS konvensional.
2. Mengonfigurasi proyek modern menggunakan **Vite + Tailwind CSS**.
3. Membangun antarmuka web responsif menggunakan breakpoint Tailwind (`sm:`, `md:`, `lg:`).
4. Menerapkan konsistensi desain (warna, tipografi, spasi) menggunakan sistem desain Tailwind.
5. Menambahkan micro-interaction (efek hover, transisi, animasi ringan) menggunakan utilitas Tailwind.

---

## 📚 REFERENSI BELAJAR

### Dokumentasi & Artikel

| Prioritas | Judul | Tautan | Bahasa |
|:---:|:---|:---|:---:|
| ⭐ Utama | Dokumentasi Resmi Tailwind CSS | https://tailwindcss.com/docs | EN |
| ⭐ Utama | Tailwind CSS Cheat Sheet | https://tailwindcomponents.com/cheatsheet/ | EN |
| ⭐ Utama | Petunjuk Instalasi Vite + Tailwind | https://tailwindcss.com/docs/guides/vite | EN |
| 📖 Tambahan | Artikel: Mengenal Tailwind CSS (DW Belajar) | https://www.dewaweb.com/blog/tailwind-css/ | 🇮🇩 ID |
| 📖 Tambahan | Tutorial Tailwind di Dicoding Blog | https://www.dicoding.com/blog/apa-itu-tailwind-css/ | 🇮🇩 ID |
| 📖 Tambahan | Panduan Responsive Design Tailwind | https://tailwindcss.com/docs/responsive-design | EN |

### Video Tutorial (YouTube)

| No | Judul Video | Channel | Link | Bahasa |
|:---:|:---|:---|:---|:---:|
| 1 | Tutorial Tailwind CSS Bahasa Indonesia — Dari Nol | Web Programming UNPAS | https://www.youtube.com/watch?v=dBBz8xwgS-U | 🇮🇩 |
| 2 | Tailwind CSS Full Course untuk Pemula | Sekolah Koding | https://www.youtube.com/results?search_query=tailwind+css+pemula+bahasa+indonesia | 🇮🇩 |
| 3 | Build Portfolio Website with Tailwind CSS | Traversy Media | https://www.youtube.com/watch?v=4zHNGNCIezY | EN |
| 4 | Vite + Tailwind CSS Setup (2024) | Kevin Powell | https://www.youtube.com/results?search_query=vite+tailwind+css+setup+2024 | EN |

> 💡 **Tips:** Tonton video sambil langsung mencoba kodenya, jangan hanya menonton.
> Hentikan video setiap beberapa menit dan coba sendiri sebelum melanjutkan.

---

## 🛠️ LANGKAH PENGERJAAN

### BAGIAN A: Setup Lingkungan Kerja

#### Prasyarat
- **Node.js** terinstal (cek dengan perintah `node -v` di terminal). Unduh di: https://nodejs.org/
- **Visual Studio Code** dengan ekstensi:
  - `Tailwind CSS IntelliSense` (oleh Tailwind Labs) — *wajib*, memberikan autocomplete kelas Tailwind.
  - `Prettier - Code formatter` — *sangat dianjurkan*, untuk merapikan kode otomatis.

#### Langkah Instalasi

```bash
# 1. Buat folder proyek baru
npm create vite@latest portfolio-nim-mu -- --template vanilla

# 2. Masuk ke folder proyek (ganti 'portfolio-nim-mu' dengan namamu)
cd portfolio-nim-mu

# 3. Instal semua dependensi
npm install

# 4. Instal Tailwind CSS dan alat pendukungnya
npm install -D tailwindcss postcss autoprefixer

# 5. Inisialisasi konfigurasi Tailwind
npx tailwindcss init -p
```

**Konfigurasi `tailwind.config.js`** (pastikan kontennya seperti ini):
```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx,html}",
  ],
  darkMode: 'class', // Aktifkan dark mode berbasis class
  theme: {
    extend: {
      colors: {
        primary: '#3B82F6',    // Ubah sesuai warna utama pilihanmu
        secondary: '#1E40AF',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'], // Opsional: custom font
      },
    },
  },
  plugins: [],
}
```

**Tambahkan direktif Tailwind** di `src/style.css`:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

**Jalankan server pengembangan:**
```bash
npm run dev
```

Buka browser ke `http://localhost:5173` — jika halaman tampil, setup berhasil! ✅

> 💡 **Tips Setup:**
> - Jika `npm create vite` gagal, coba tambahkan `--legacy-peer-deps` di perintah `npm install`.
> - Pastikan versi Node.js minimal **v18**. Cek dengan `node -v`.
> - Jika Tailwind tidak jalan (class tidak berpengaruh), **cek ulang path di `content`** pada `tailwind.config.js`.

---

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Setup Vite & Kompilasi Tailwind CSS
> Sebelum mulai menulis komponen HTML (Bagian B), pastikan lingkungan frontend Vite + Tailwind sudah terhubung sempurna:
>
> | No | Komponen Uji | Perintah / Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Versi Node.js | Terminal: `node -v` | Menampilkan minimal versi `v18.x` atau lebih baru | Unduh installer LTS dari `nodejs.org` |
> | 2 | Server Vite Berjalan | `npm run dev` | Muncul link `http://localhost:5173` tanpa error terminal | Cek apakah dependensi sudah terpasang via `npm install` |
> | 3 | Kompilasi Utility Tailwind | Tambahkan `<h1 class="text-3xl font-bold text-red-500 underline">Tes</h1>` di `index.html` | Teks di browser tampil berwarna merah tebal bergaris bawah | Periksa array `content` di `tailwind.config.js` dan import file CSS di `main.js`/`index.html` |
>
> ⛔ **JANGAN LANJUTKAN KE BAGIAN B JIKA KELAS TAILWIND BELUM MENGUBAH TAMPILAN BROWSER!**

---

### BAGIAN B: Komponen Halaman yang Harus Dibuat

Berikut adalah komponen-komponen yang **wajib ada** di halaman portofoliomu,
beserta poin yang akan diperiksa, dan tips pengerjaan per komponen.

---

#### 🔷 1. NAVBAR (Navigasi)

**Yang harus ada:**
- [ ] Logo atau nama lengkapmu
- [ ] Tautan navigasi ke tiap section (About, Skills, Projects, Contact) dengan anchor link (`href="#skills"`)
- [ ] Efek sticky/fixed agar selalu terlihat saat scroll
- [ ] Pada layar mobile (ponsel), daftar menu **berubah menjadi hamburger menu** (ikon tiga garis ≡) yang bisa dibuka/tutup dengan klik

**Contoh kelas Tailwind untuk Navbar:**
```html
<nav class="fixed top-0 left-0 right-0 z-50 bg-white shadow-md">
  <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
    <a href="#" class="text-xl font-bold text-primary">Nama Kamu</a>
    <!-- Menu desktop: -->
    <ul class="hidden md:flex gap-6 text-gray-600">
      <li><a href="#about" class="hover:text-primary transition">About</a></li>
      <li><a href="#skills" class="hover:text-primary transition">Skills</a></li>
    </ul>
    <!-- Tombol hamburger (tampil hanya di mobile): -->
    <button id="hamburger" class="md:hidden">
      <svg ...>...</svg>
    </button>
  </div>
</nav>
```

> 💡 **Tips Navbar:**
> - Gunakan `hidden md:flex` untuk menyembunyikan menu di ponsel dan menampilkannya di desktop.
> - Fungsionalitas buka/tutup hamburger menu membutuhkan sedikit JavaScript —
>   tambahkan `document.getElementById('hamburger').onclick = () => { /* toggle menu */ }`.
> - Tambahkan `scroll-behavior: smooth` atau kelas `scroll-smooth` pada tag `<html>` agar link anchor berpindah halus.

---

#### 🔷 2. HERO SECTION (Halaman Pembuka)

**Yang harus ada:**
- [ ] Foto profilmu (resolusi jelas, rasio 1:1, tampil sebagai lingkaran dengan `rounded-full`)
- [ ] Nama lengkap
- [ ] Headline peran (contoh: *"Mahasiswa Informatika | Pengembang Web Pemula"*)
- [ ] Paragraf bio singkat (2–3 kalimat)
- [ ] Tombol **"Download CV"** (link ke file PDF) dan **"Lihat Proyek"** (anchor ke section Projects)
- [ ] Ikon sosial media (minimal GitHub dan LinkedIn/Email)
- [ ] Di layar desktop, foto dan teks berdampingan kiri-kanan (bukan atas-bawah)

**Data dummy yang bisa dipakai:**
```
Nama: [Nama Lengkapmu]
Headline: "Mahasiswa Teknik Informatika | Calon Full-Stack Developer"
Bio: "Saya seorang mahasiswa semester 5 yang bersemangat belajar teknologi web modern.
     Saya menikmati membangun solusi digital yang menarik dan fungsional."
```

> 💡 **Tips Hero:**
> - Untuk tata letak kiri-kanan di desktop, gunakan `flex flex-col md:flex-row items-center gap-8`.
> - Agar foto tidak terdistorsi, gunakan `object-cover` pada tag `<img>` dengan dimensi yang sudah ditentukan (contoh: `class="w-48 h-48 object-cover rounded-full"`).
> - Tombol bisa dibuat menarik dengan `px-6 py-3 bg-primary text-white rounded-lg hover:bg-secondary transition duration-300`.

---

#### 🔷 3. SKILLS SECTION (Keahlian)

**Yang harus ada:**
- [ ] Minimal **6–8 skill** yang kamu kuasai
- [ ] Skill dikelompokkan berdasarkan kategori: *Frontend*, *Backend*, *Database*, *Tools*
- [ ] Setiap skill ditampilkan sebagai **badge/chip** atau **kartu kecil** dengan nama dan ikon (SVG/emoji)

**Data yang perlu disiapkan:**
| Kategori | Contoh Skill |
|:---|:---|
| Frontend | HTML5, CSS3, JavaScript, Tailwind CSS |
| Backend | PHP, Laravel |
| Database | MySQL |
| Tools | Git, GitHub, VS Code, Figma |

**Contoh badge skill:**
```html
<span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
  Laravel
</span>
```

> 💡 **Tips Skills:**
> - Sumber ikon teknologi gratis: https://devicons.github.io/devicon/ atau https://simpleicons.org/
> - Jangan terlalu berlebihan mencantumkan skill yang belum benar-benar kamu pelajari. Lebih baik sedikit tapi jujur.
> - Gunakan grid responsif: `grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4`

---

#### 🔷 4. PROJECTS SECTION (Portofolio Karya)

**Yang harus ada:**
- [ ] Minimal **3 kartu proyek** (boleh dari tugas kuliah sebelumnya, proyek pribadi, atau proyek latihan)
- [ ] Setiap kartu berisi:
  - [ ] Gambar/screenshot proyek (rasio 16:9, gunakan placeholder jika belum ada: `https://placehold.co/640x360`)
  - [ ] Judul proyek
  - [ ] Deskripsi singkat (masalah apa yang diselesaikan, 2–3 baris)
  - [ ] Badge teknologi yang dipakai (`#Laravel`, `#MySQL`, dll)
  - [ ] Tombol "Live Demo" (link ke URL proyek jika ada) dan "GitHub" (link ke repo)
- [ ] Kartu menggunakan layout **grid responsif**: 1 kolom di ponsel, 2 kolom di tablet, 3 kolom di desktop

> 💡 **Tips Projects:**
> - Untuk efek hover yang menarik pada kartu, kombinasikan: `hover:shadow-xl hover:-translate-y-1 transition duration-300`
> - Jika belum punya proyek live, link Demo boleh mengarah ke repo GitHub yang sama.
> - Gunakan gambar screenshot nyata dari proyekmu agar terlihat profesional. Alat screenshot web gratis: https://screenshot.guru/

---

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Bagian Paruh Atas (Hero, Skills & Grid Proyek)
> Sebelum menyusun timeline pengalaman dan formulir kontak, pastikan tata letak paruh atas website sudah tertata rapi:
>
> | No | Komponen Uji | Cara Cek di Browser | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Hero Section Desktop | Buka di layar laptop/desktop (lebar > 1024px) | Foto profil lingkaran dan teks perkenalan berdiri **berdampingan kiri-kanan** | Gunakan `flex flex-col md:flex-row items-center justify-between` |
> | 2 | Badge Kategori Skill | Periksa tampilan section Skills | Minimal 6 skill tampil sebagai badge chip rapi dan terbagi per kategori | Gunakan badge `rounded-full px-4 py-2` |
> | 3 | Responsivitas Grid Proyek | Ubah ukuran jendela browser dari lebar ke sempit | Di laptop tampil **3 kolom**, di tablet **2 kolom**, di ponsel **1 kolom** | Gunakan class `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6` |
>
> ⛔ **JANGAN LANJUTKAN JIKA GRID PROYEK BELUM RESPONSIF!**

---

#### 🔷 5. EXPERIENCE & EDUCATION (Pengalaman & Pendidikan)

**Yang harus ada:**
- [ ] Minimal **2 entri** (bisa riwayat pendidikan + 1 pengalaman organisasi/magang/kepanitiaan)
- [ ] Ditampilkan dalam format **timeline vertikal** (garis di tengah/kiri dengan titik-titik entri)
- [ ] Setiap entri berisi: jabatan/posisi, nama instansi, periode (contoh: 2022–Sekarang), dan ringkasan singkat

> 💡 **Tips Timeline:**
> - Cara membuat timeline dengan Tailwind: gunakan `border-l-2 border-primary` pada container entri, dan titik bulat dengan `w-4 h-4 rounded-full bg-primary -ml-2`.
> - Referensi contoh timeline Tailwind: https://flowbite.com/docs/components/timeline/

---

#### 🔷 6. CERTIFICATES (Sertifikat & Penghargaan)

**Yang harus ada:**
- [ ] Minimal **2 item** sertifikat (pelatihan online, seminar, lomba, dll)
- [ ] Setiap item menampilkan: nama sertifikat, penerbit, dan tahun

> 💡 **Tips:**
> - Tampilkan dalam format kartu horizontal sederhana dengan ikon bintang atau lencana (badge).
> - Jika belum punya sertifikat, boleh menggunakan sertifikat keikutsertaan PKKMB atau kegiatan kampus lainnya.

---

#### 🔷 7. CONTACT FORM (Formulir Kontak)

**Yang harus ada:**
- [ ] Input: **Nama Lengkap** (`type="text"`, `required`)
- [ ] Input: **Alamat Email** (`type="email"`, `required`)
- [ ] Input: **Subjek** (`type="text"`)
- [ ] Textarea: **Isi Pesan** (`rows="5"`, `required`)
- [ ] Tombol **"Kirim Pesan"** dengan efek hover
- [ ] Setiap field dilengkapi `<label>` yang jelas

> ⚠️ **Perhatian:** Pada milestone ini, form belum perlu benar-benar mengirim data (itu akan dilakukan di Milestone API nanti). Cukup pastikan form tampil rapi dan validasi sisi klien (`required`) berfungsi.

> 💡 **Tips Form:**
> - Styling input Tailwind yang rapi: `w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary`
> - Tampilkan juga informasi kontak alternatif (email, nomor WA, akun GitHub) di samping form.

---

#### 🔷 8. FOOTER

**Yang harus ada:**
- [ ] Hak cipta: `© 2025 Nama Kamu. All Rights Reserved.`
- [ ] Tautan cepat (navigasi ulang ke section penting)
- [ ] Ikon sosial media

---

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Paruh Bawah (Timeline, Sertifikat & Form Kontak)
> Sebelum menguji tampilan mobile dan build akhir, pastikan komponen paruh bawah halaman telah lengkap:
>
> | No | Komponen Uji | Elemen / Bagian | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Timeline Pengalaman | Section Experience | Memiliki garis vertikal (`border-l-2`) dan minimal 2 entri riwayat | Gunakan `border-l-2 border-primary pl-4` |
> | 2 | Form Kontak & Aksesibilitas | Section Contact | Seluruh input (`Nama`, `Email`, `Subjek`, `Pesan`) memiliki tag `<label>` dan atribut `required` | Tambahkan tag `<label for="id">` yang sesuai |
> | 3 | Footer & Copyright | Section Footer | Teks hak cipta dengan nama mahasiswa dan tautan navigasi balik | Pastikan berada di dalam tag semantik `<footer>` |
>
> ⛔ **JANGAN LANJUTKAN KE AUDIT AKHIR JIKA MASIH ADA SECTION YANG KOSONG!**

---

> ### 🛑 GATE CHECKPOINT 4: Verifikasi Bebas Scroll Horizontal & Hamburger Menu
> Sebelum melakukan kompilasi build, uji interaktivitas ponsel:
>
> | No | Komponen Uji | Cara Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | Bebas Scroll Horizontal | Buka DevTools (F12) ➔ Toggle Device Toolbar (375px) | Halaman **TIDAK BISA** digeser ke samping kiri-kanan (tidak ada overflow horizontal) | Jika ada overflow, cari elemen lebar berlebih dengan memberi outline merah sementara: `* { outline: 1px solid red; }` |
> | 2 | Fungsionalitas Hamburger | Klik tombol ikon garis tiga di layar mobile | Menu navigasi terbuka ke bawah dan tertutup kembali saat diklik ulang | Periksa event listener JavaScript `onclick` pada tombol hamburger |
>
> ⛔ **JANGAN LANJUTKAN JIKA WEBSITE MASIH BOCOR HORIZONTAL DI LAYAR HP!**

---

## 🧪 PENGUJIAN INTEGRASI KESELURUHAN (HOLISTIC END-TO-END SANITY TEST)

Sebelum melakukan `git commit` dan `git push` ke branch `Lat-3_LandingPage`, luangkan waktu **5 menit** untuk menjalankan 5 langkah audit pra-terbang menyeluruh berikut:

```
                  ALUR AUDIT PENGUJIAN KESELURUHAN (LAT-3)
[1. NPM Build] ──► [2. NPM Preview] ──► [3. Multi-Viewport] ──► [4. Code Style] ──► [5. Git Ignore]
   Kompilasi Sukses    Server Bundle       375px, 768px, 1280px     Prettier Rapi        No node_modules
```

### Prosedur 5 Langkah Audit Pra-Terbang:

#### Langkah 1: Audit Kompilasi Bundle Produksi (Vite Build)
Uji apakah seluruh class Tailwind dan aset kamu dapat di-bundle tanpa error PostCSS:
```bash
npm run build
```
* **Kondisi Lolos 🟢:** Menampilkan pesan `✓ built in xxxms` dan menghasilkan folder `dist/` berisi file `index.html`, CSS terkompresi, dan JS ter-minify.

#### Langkah 2: Audit Pratinjau Server Produksi (Vite Preview)
Jalankan server pratinjau hasil build:
```bash
npm run preview
```
* **Kondisi Lolos 🟢:** Buka link preview di terminal (biasanya `http://localhost:4173`). Halaman portofolio tampil identik dengan mode dev tanpa ada CSS yang patah atau hilang.

#### Langkah 3: Audit Multi-Device Viewport (DevTools)
Buka Google Chrome ➔ tekan `F12` ➔ klik ikon Device:
* **Ukuran 375px (Mobile):** Navbar berubah menjadi tombol hamburger, hero satu kolom, kartu proyek 1 kolom, bebas scrollbar horizontal.
* **Ukuran 768px (Tablet):** Kartu proyek otomatis menjadi 2 kolom.
* **Ukuran 1280px (Desktop):** Navbar menu terlihat penuh, hero 2 kolom berdampingan, kartu proyek 3 kolom sejajar.

#### Langkah 4: Audit Kerapian Class & Format Kode
* **Kondisi Lolos 🟢:** Seluruh class Tailwind tersusun rapi mengikuti urutan standar (Layout ➔ Spacing ➔ Typography ➔ Visual ➔ Interactive). Format menggunakan Prettier:
  ```bash
  npx prettier --write .
  ```

#### Langkah 5: Audit Keamanan Git & Kebocoran `node_modules`
Jalankan di terminal sebelum commit:
```bash
git status
```
* **Kondisi Lolos 🟢:** Folder raksasa `node_modules/` dan folder build `dist/` **TIDAK BOLEH** ada di daftar git. Hanya file kode sumber (`index.html`, `src/`, `package.json`, `tailwind.config.js`) yang diunggah.

---

## ✅ F. CHECKLIST EVALUASI MANDIRI MAHASISWA

Gunakan tabel ini untuk memeriksa pekerjaanmu **sebelum mengumpulkan**.
Isi kolom **Ceklis** dengan `[✓]` jika sudah terpenuhi, atau `[ ]` jika belum.

### A. Setup & Konfigurasi (15 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 1 | **Build Tool: Vite + Tailwind CSS** | Proyek menggunakan Vite sebagai bundler, **bukan** CDN link tunggal di `<head>`. File `vite.config.js` atau `postcss.config.js` tersedia. | [ ] |
| 2 | **Konfigurasi Tailwind** | `tailwind.config.js` memiliki `content` yang menjangkau semua file HTML/JS tempat class Tailwind dipakai | [ ] |
| 3 | **Script npm** | `package.json` memiliki script `"dev"` dan `"build"` yang valid | [ ] |
| 4 | **Proyek berjalan tanpa error** | Perintah `npm run dev` berhasil dijalankan dan halaman terbuka di browser tanpa error di terminal | [ ] |
| 5 | **`.gitignore` lengkap** | File `.gitignore` ada dan memuat minimal: `node_modules/`, `dist/`, `.env` — sehingga folder tersebut **tidak ikut terupload ke GitHub** | [ ] |

### B. Kelengkapan Komponen Halaman (25 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 6 | **Navbar** | Ada logo/nama, tautan ke semua section (`#about`, `#skills`, `#projects`, `#contact`), dan efek `sticky`/`fixed` | [ ] |
| 7 | **Hamburger Menu (Mobile)** | Di layar ponsel, menu navbar tersembunyi dan muncul tombol ≡; menu dapat dibuka/ditutup dengan klik | [ ] |
| 8 | **Hero Section** | Ada foto profil bulat, nama lengkap, headline peran, bio 2–3 kalimat, tombol Download CV & Lihat Proyek, ikon sosial media | [ ] |
| 9 | **Skills Section** | Minimal 6 keahlian ditampilkan, dikelompokkan berdasarkan kategori (Frontend / Backend / Database / Tools) | [ ] |
| 10 | **Projects Showcase** | Minimal **3 kartu proyek**, masing-masing berisi: gambar/screenshot, judul, deskripsi singkat, badge teknologi, tautan Demo & GitHub | [ ] |
| 11 | **Timeline Pengalaman/Pendidikan** | Minimal 2 entri (riwayat pendidikan atau pengalaman organisasi/magang) dalam format timeline | [ ] |
| 12 | **Sertifikat / Penghargaan** | Minimal 2 item sertifikat dengan nama, penerbit, dan tahun | [ ] |
| 13 | **Formulir Kontak** | Ada 4 field: Nama, Email, Subjek, Pesan — dilengkapi `<label>`, atribut `required`, dan tombol kirim | [ ] |
| 14 | **Footer** | Ada hak cipta, tautan cepat ke section, dan ikon sosial media | [ ] |

### C. Responsivitas & Layout Adaptif (30 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 15 | **Tampilan Ponsel (≤ 375px)** | Semua konten tersusun dalam **1 kolom**, tidak ada scrollbar horizontal, padding proporsional | [ ] |
| 16 | **Tampilan Tablet (768px)** | Grid proyek berubah menjadi **2 kolom**, layout seimbang dan terbaca | [ ] |
| 17 | **Tampilan Desktop (≥ 1280px)** | Hero berdampingan kiri-kanan (foto | teks), grid proyek **3 kolom** | [ ] |
| 18 | **Penggunaan Breakpoint Tailwind** | Terlihat penggunaan class `sm:`, `md:`, `lg:` secara konsisten — **bukan** menggunakan media query manual di CSS | [ ] |
| 19 | **Navbar Mobile Fungsional** | Di ponsel, hamburger menu berfungsi (klik buka/tutup), menu tidak menutupi konten secara permanen | [ ] |

### D. Kualitas UI/UX & Interaktivitas (15 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---:|:---:|
| 20 | **Konsistensi Warna** | Ada minimal 1 warna utama (*primary color*) yang digunakan secara konsisten pada tombol, border, heading, dan aksen | [ ] |
| 21 | **Efek Hover Kartu Proyek** | Setiap kartu proyek memiliki efek hover yang terlihat (contoh: `hover:shadow-xl hover:-translate-y-1 transition`) | [ ] |
| 22 | **Smooth Scroll** | Klik link navbar berpindah ke section yang dituju dengan animasi halus (class `scroll-smooth` pada `<html>`) | [ ] |
| 23 | **Tipografi & Keterbacaan** | Ukuran teks proporsional, kontras antara teks dan latar belakang mudah dibaca (tidak terlalu terang/gelap) | [ ] |

### E. Kerapian Kode, Semantik & Aturan Git (15 Poin)

| No | Komponen Evaluasi | Kondisi Ideal | Ceklis |
|:--:|:---|:---|:---:|
| 24 | **Tag HTML Semantik** | Digunakan tag semantik yang tepat: `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>` — **bukan** hanya `<div>` di semua tempat | [ ] |
| 25 | **Atribut `alt` pada Gambar** | Semua tag `<img>` memiliki atribut `alt` dengan deskripsi yang sesuai | [ ] |
| 26 | **Indentasi & Keterbacaan Kode** | Kode diindentasi secara konsisten (2 atau 4 spasi), tidak ada baris kode yang tertumpuk tanpa pemisah | [ ] |
| 27 | **Visibilitas Repository PUBLIC** | Repository GitHub berstatus **PUBLIC** (dapat diakses tanpa login/invite, bukan Private) | [ ] |
| 28 | **Nama Branch Sesuai Tab (`Lat-3_LandingPage`)** | Kode latihan ini berada di branch persis bernama **`Lat-3_LandingPage`** (bukan di branch `main`/`master`) | [ ] |
| 29 | **README.md & Kelengkapan Tautan** | Repository memiliki file `README.md` (identitas nama, NPM, screenshot desktop/mobile), dan kedua kolom di spreadsheet terisi tautan valid | [ ] |

> 💡 **Cara Penggunaan:** Isi checklist ini secara jujur. Jika ada poin yang belum terpenuhi, kerjakan terlebih dahulu sebelum mengumpulkan. Poin yang dikumpulkan dalam kondisi belum terpenuhi akan mendapat nilai 0 pada komponen tersebut.

---

## 📦 ATURAN PENGUMPULAN TUGAS (STANDAR GIT FEATURE BRANCHING)

Mulai latihan ini dan seterusnya, pengumpulan tugas praktikum menggunakan **satu repository utama portofolio** dengan **branch baru untuk setiap latihan/milestone**. Ini adalah praktik wajib industri (*Feature Branch Workflow*) agar seluruh progres belajarmu terdokumentasi rapi dalam satu riwayat Git.

---

### 1. Aturan Baku Penamaan Branch & Tab Spreadsheet

> ⚠️ **ATURAN MUTLAK:**  
> **Nama Branch Git HARUS PERSIS SAMA dengan Nama Tab di Google Spreadsheet Kelas!**  
> Dilarang menggunakan spasi, huruf kecil semua, atau variasi lain agar dosen dan asisten praktikum dapat menemukan pekerjaanmu.

| Latihan | Nama Tab Spreadsheet | Nama Git Branch | Format URL Branch di Spreadsheet |
|:---:|:---:|:---:|:---|
| **Latihan 3** | **`Lat-3_LandingPage`** | **`Lat-3_LandingPage`** | `https://github.com/[username]/[repo]/tree/Lat-3_LandingPage` |
| **Latihan 4a** | **`Lat-4a_SetupLaravel`** | **`Lat-4a_SetupLaravel`** | `https://github.com/[username]/[repo]/tree/Lat-4a_SetupLaravel` |
| **Latihan 4b** | **`Lat-4b_DatabaseModel`** | **`Lat-4b_DatabaseModel`** | `https://github.com/[username]/[repo]/tree/Lat-4b_DatabaseModel` |

---

### 2. Aturan Visibilitas Repository: WAJIB PUBLIC

> 🚨 **PERINGATAN KERAS TENTANG VISIBILITAS:**  
> - Repository GitHub kamu **WAJIB BERSTATUS PUBLIC**.
> - Jika disetel ke **Private**, tautan branch akan menghasilkan halaman **`404 Not Found`** bagi Dosen dan Asisten Praktikum.
> - **Konsekuensi:** Tugas yang berstatus Private **TIDAK DAPAT DIPERIKSA dan otomatis mendapat nilai 0** sampai kamu mengubahnya menjadi Public!
> - Cara cek: Buka tautan branch kamu di jendela *Incognito / Private Window* browser. Jika halaman kode terbuka tanpa diminta login GitHub, berarti repository sudah benar-benar Public.

---

### 3. Langkah Teknis Git: Membuat dan Mempublikasikan Branch

Jalankan perintah berikut di terminal root proyekmu:

```bash
# 1. Pastikan file .gitignore sudah ada dan memuat: node_modules/, dist/, .env
# 2. Buat branch baru dan langsung berpindah ke dalamnya:
git checkout -b Lat-3_LandingPage

# 3. Masukkan seluruh file perubahan ke staging area:
git add .

# 4. Buat commit dengan pesan deskriptif yang profesional:
git commit -m "feat: menyelesaikan Latihan 3 Landing Page Portofolio Tailwind"

# 5. Push branch ini ke GitHub:
git push -u origin Lat-3_LandingPage
```

> 💡 **Tips Jika Melakukan Revisi:**  
> Jika kamu memperbaiki kode setelah push pertama, kamu **tidak perlu membuat branch baru**. Cukup edit kodenya, lalu jalankan:  
> `git add .` ➔ `git commit -m "fix: perbaikan responsivitas mobile"` ➔ `git push origin Lat-3_LandingPage`.  
> Tautan branch di spreadsheet akan otomatis memperbarui kodenya!

---

### 4. Panduan Mengisi Google Spreadsheet Kelas

Buka Google Spreadsheet pengumpulan tugas (**Website Portfolio**):
1. Klik tab: **`Lat-3_LandingPage`**
2. Temukan baris dengan **NPM** dan **Nama** kamu.
3. Isi dua kolom pengumpulan dengan format persis seperti ini:

```
+-------------------------------------------------------------------------------------------------------------------------+
| CONTOH PENGISIAN BARIS MAHASISWA                                                                                        |
+----+----------+--------------------+-------------------------------------------+----------------------------------------+
| No | NPM      | Nama               | Link Github                               | Link Branch Repo (Lat-3_LandingPage)   |
+----+----------+--------------------+-------------------------------------------+----------------------------------------+
| 1  | 21312085 | AJI BAGUS D.       | https://github.com/ajibagus/portfolio-web | https://github.com/ajibagus/portfolio- |
|    |          |                    |                                           | web/tree/Lat-3_LandingPage             |
+----+----------+--------------------+-------------------------------------------+----------------------------------------+
```

- **Kolom `Link Github`:** Berisi URL halaman depan repository kamu (`https://github.com/[username]/[repo]`).
- **Kolom `Link Branch Repo (Lat-3_LandingPage)`:** Berisi URL langsung ke pohon branch tersebut dengan akhiran `/tree/Lat-3_LandingPage`.

---

---

## 💡 TIPS & TRIK UMUM

### 🛡️ BEST PRACTICE INDUSTRI: MENULIS TAILWIND SEPERTI DEVELOPER PROFESIONAL

```
+-------------------------------------------------------------------------------+
| STANDAR KERJA INDUSTRI PADA TAILWIND CSS                                      |
+-------------------------------------------------------------------------------+
| 1. Auto-Sorting Class (Prettier Plugin):                                      |
| • Pemula: Menulis class acak: `class="text-white p-4 flex bg-blue-500 rounded"`|
| • Industri: Terurut otomatis sesuai hierarki Tailwind:                        |
|   Layout -> Box Model -> Typography -> Visual -> Interaction                  |
|   `class="flex rounded bg-blue-500 p-4 text-white"`                           |
| • Cara Cepat: Pasang `npm install -D prettier-plugin-tailwindcss`             |
+-------------------------------------------------------------------------------+
| 2. Menghindari Anti-Pattern `@apply` Berlebihan:                              |
| • Kesalahan Umum: Menggunakan `@apply` di CSS murni untuk setiap elemen       |
|   karena merasa risih melihat class HTML yang panjang.                        |
| • Konsekuensi: Menghilangkan esensi utility-first, membuat file CSS besar,    |
|   dan membebani browser dengan class CSS kustom baru.                         |
| • Solusi Industri: Biarkan class di HTML. Jika ingin reusable, ekstrak ke      |
|   komponen frontend (Blade Component, React/Vue, atau JS template).           |
+-------------------------------------------------------------------------------+
| 3. Pengelolaan Ikon:                                                          |
| • Cara Prosedural: Copy-paste 50 baris kode SVG mentah ke dalam HTML.         |
| • Cara Cepat Industri: Gunakan icon library modern seperti Lucide Icons       |
|   (https://lucide.dev/) atau Heroicons (https://heroicons.com/) yang resmi    |
|   dibuat oleh tim Tailwind Labs.                                              |
+-------------------------------------------------------------------------------+
```

---

### Tips Produktivitas
- **Gunakan Tailwind IntelliSense:** Dengan ekstensi VS Code, kamu bisa autocomplete nama kelas Tailwind — sangat mempercepat penulisan kode.
- **Gunakan Figma untuk wireframe cepat:** Sebelum coding, buat sketsa kasar layout halaman di Figma (gratis) agar lebih terarah saat coding.
- **Copy-Paste dari Flowbite atau Tailwind UI:** Kedua situs ini menyediakan komponen Tailwind gratis yang bisa langsung dipakai sebagai titik awal. Sumber:
  - https://flowbite.com/docs/getting-started/introduction/
  - https://tailwindui.com/components (sebagian gratis)
  - https://daisyui.com/ (plugin komponen Tailwind yang sangat lengkap)

### Tips Debugging Responsivitas
- Buka Chrome → klik kanan → **Inspect** → klik ikon **Toggle Device Toolbar** (ikon ponsel & tablet di pojok kiri DevTools).
- Cek di ukuran: **375px** (iPhone), **768px** (iPad), **1280px** (Laptop).
- Jika ada **scrollbar horizontal** di ponsel, kemungkinan ada elemen yang lebarnya melebihi layar. Cek dengan menambahkan sementara: `* { outline: 1px solid red; }` untuk melihat batas semua elemen.

### Tips Desain Warna
- Gunakan https://coolors.co/ untuk mendapatkan kombinasi warna yang harmonis.
- Cek kontras warna teks vs latar belakang di https://webaim.org/resources/contrastchecker/ — pastikan nilai kontras minimal **4.5:1** agar mudah dibaca.

---

## 🔬 BEDAH TEKNIS FITUR, CLASS & PERINTAH (DEEP-DIVE REFERENCE)

Bagian ini membedah secara mendalam **setiap perintah build, direktif PostCSS, dan kelas utilitas Tailwind** yang digunakan dalam Latihan 3, mencakup cara kerja di balik layar (*under the hood*) serta jebakan penulisan yang sering dilakukan mahasiswa.

### 1. Bedah Build Tool Vite (`npm create vite@latest`)

* **Mengapa Memilih Vite Dibanding Webpack atau CDN?**
  * **CDN (Kurang Disarankan di Industri):** Mengunduh seluruh pustaka Tailwind raksasa (~3 MB) ke browser pengunjung. Sangat lambat dan tidak mendukung kustomisasi `tailwind.config.js`.
  * **Vite (Standar Industri):** Menggunakan fitur **Native ES Modules (ESM)** pada browser modern. Saat development, Vite tidak mem-bundle seluruh file, melainkan hanya mengompilasi file yang sedang diakses (*on-demand compilation*), menghasilkan *Hot Module Replacement (HMR)* yang instan dalam hitungan milidetik.
* **Peran Berkas Konfigurasi:**
  * `postcss.config.js`: Menjembatani proses transformasi CSS dengan plugin `tailwindcss` dan `autoprefixer` (otomatis menambahkan vendor prefix `-webkit-` untuk kompatibilitas Safari/Chrome lama).
  * `tailwind.config.js`: Menentukan daftar berkas yang dipindai (*content scanning*) untuk mencari kelas yang dipakai.

---

### 2. Bedah 3 Direktif Sakral: `@tailwind base`, `components`, `utilities`

Di dalam berkas `src/style.css`, terdapat 3 baris direktif yang diproses oleh PostCSS:

1. **`@tailwind base;` (Preflight & Reset):**
   * Menyuntikkan CSS Reset modern berbasis *modern-normalize*.
   * Menghilangkan margin bawaan browser, mereset ukuran font heading, dan menyetel `box-sizing: border-box` pada semua elemen.
2. **`@tailwind components;` (Lapisan Komponen):**
   * Wadah untuk kelas komponen yang dapat digunakan ulang (misal: jika memasang plugin Flowbite atau DaisyUI).
3. **`@tailwind utilities;` (Lapisan Utilitas Murni):**
   * Menghasilkan kelas utilitas seperti `flex`, `p-4`, `text-center`.
   * **Just-In-Time (JIT) Engine:** Tailwind hanya menghasilkan CSS untuk kelas yang **benar-benar tertulis** di file HTML/JS kamu. Jika kamu hanya memakai 30 kelas, maka ukuran file CSS akhir hasil `npm run build` hanya berukuran ~10 KB!

---

### 3. Bedah Mekanisme Breakpoint Mobile-First (`sm:`, `md:`, `lg:`, `xl:`)

Tailwind menerapkan filosofi **Mobile-First**, yang berarti seluruh kelas tanpa prefix berlaku untuk layar ponsel (0px ke atas):

| Prefix | CSS Media Query di Balik Layar | Rentang Layar Target | Contoh Penggunaan |
|:---|:---|:---|:---|
| *(tanpa prefix)* | *(default base)* | $\ge 0\text{ px}$ (Semua Ponsel) | `class="text-sm block"` |
| `sm:` | `@media (min-width: 640px)` | $\ge 640\text{ px}$ (Ponsel Besar / Landscape) | `class="sm:text-base"` |
| `md:` | `@media (min-width: 768px)` | $\ge 768\text{ px}$ (Tablet / iPad) | `class="md:flex md:flex-row"` |
| `lg:` | `@media (min-width: 1024px)` | $\ge 1024\text{ px}$ (Laptop / Desktop) | `class="lg:grid-cols-3"` |
| `xl:` | `@media (min-width: 1280px)` | $\ge 1280\text{ px}$ (Layar Monitor Lebar) | `class="xl:max-w-7xl"` |

* **⚠️ Jebakan Pemula yang Sering Terjadi:**
  Mengira `md:hidden` artinya "sembunyikan HANYA di tablet". **Salah!** `md:hidden` artinya: *"sembunyikan elemen ini pada layar 768px DAN SEMUA LAYAR YANG LEBIH LEBAR DARI ITU (termasuk laptop dan monitor 4K)!"*  
  Untuk menyembunyikan elemen hanya di mobile dan menampilkannya di desktop, gunakan: `hidden md:block`.

---

### 4. Bedah Perbedaan Flexbox vs CSS Grid di Tailwind

```
+--------------------------------------------------------------------------------------------------------+
| 1. FLEXBOX (`flex`): Tata Letak Satu Dimensi (Baris ATAU Kolom)                                        |
+--------------------------------------------------------------------------------------------------------+
| • Kapan Digunakan: Komponen linier seperti Navbar, Tombol Sosial Media, Pagination, dan Badge.         |
| • Pola Kelas Populer: `flex justify-between items-center gap-4`                                        |
| • Penjelasan: `justify-between` memisahkan logo di kiri dan menu di kanan; `items-center` meratakan sumbu|
|   vertikal agar teks dan tombol sejajar tinggi.                                                        |
+--------------------------------------------------------------------------------------------------------+
| 2. CSS GRID (`grid`): Tata Letak Dua Dimensi (Baris DAN Kolom Bersamaan)                              |
+--------------------------------------------------------------------------------------------------------+
| • Kapan Digunakan: Galeri kartu proyek, matrix daftar skill, dan layout kartu tim.                     |
| • Pola Kelas Populer: `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6`                           |
| • Penjelasan: Otomatis membagi ruang menjadi 1 kolom di HP, 2 kolom di tablet, dan 3 kolom di desktop  |
|   dengan jarak antar-kartu konsisten sebesar 1.5rem (`gap-6`).                                         |
+--------------------------------------------------------------------------------------------------------+
```

---

### 5. Bedah State Variants & Micro-Interactions (`hover:`, `transition`, `transform`)

Untuk menciptakan pengalaman pengguna (*User Experience / UX*) yang elegan, gunakan kombinasi tiga utilitas transisi:

```html
<div class="transition-all duration-300 ease-in-out hover:shadow-xl hover:-translate-y-2">
  <!-- Isi Kartu Proyek -->
</div>
```

* **Bedah Cara Kerja:**
  1. `transition-all`: Menginstruksikan browser untuk menganimasikan perubahan seluruh properti CSS (bayangan, posisi, warna).
  2. `duration-300`: Menetapkan durasi animasi sebesar 300 milidetik (standar kenyamanan mata manusia, tidak terlalu lambat dan tidak terlalu mendadak).
  3. `hover:shadow-xl`: Menambah kedalaman elevasi bayangan saat kursor mouse menyentuh kartu.
  4. `hover:-translate-y-2`: Mengangkat kartu ke atas sejauh 8px (`transform: translateY(-0.5rem)`), memberikan ilusi kartu "melayang" (*floating card effect*).

---

### 6. Arbitrary Values (`w-[320px]`) vs Design Tokens Bawaan

* **Apa Itu Arbitrary Value?**
  Penulisan nilai kustom di dalam kurung siku, contoh: `class="w-[350px] bg-[#0f172a] top-[72px]"`.
* **Kapan Boleh Digunakan?**
  Gunakan **hanya jika** ukuran tersebut sangat spesifik (misal: menyamakan persis dengan aset logo atau batas toleransi iframe).
* **Standar Industri:**
  Sebisa mungkin gunakan nilai skala bawaan Tailwind (`w-80`, `bg-slate-900`, `top-16`). Skala bawaan telah dirancang dengan rasio proporsional (*harmonic scale*) agar website terlihat konsisten secara estetika.

---

## 📚 GLOSARIUM ISTILAH PENTING & REFERENSI BELAJAR MANDIRI

Untuk memperdalam keahlian pemotongan tampilan (*frontend slicing*) dan pemahaman framework antarmuka, berikut adalah kamus istilah kunci beserta rujukan belajar mandiri:

### 1. Kamus Istilah Kunci (Glossary)

| Istilah | Penjelasan Konseptual | Mengapa Penting Diketahui? |
|:---|:---|:---|
| **Utility-First CSS** | Paradigma penyusunan gaya antarmuka menggunakan kumpulan kelas utilitas kecil dan terfokus (seperti `flex`, `pt-4`, `text-center`, `rounded-xl`) langsung pada elemen HTML tanpa harus mengarang nama class CSS baru. | Menghilangkan beban penamaan class (*naming fatigue*), mencegah file CSS raksasa, dan mempercepat pembuatan UI kustom. |
| **Mobile-First Design** | Filosofi perancangan di mana tampilan default dibuat untuk layar smartphone terlebih dahulu. Penyesuaian layar yang lebih lebar dilakukan secara bertahap menggunakan prefix breakpoint (`md:`, `lg:`). | Standar wajib industri web modern karena lebih dari 60% pengguna internet mengakses situs melalui perangkat seluler. |
| **Flexbox vs CSS Grid** | Modul tata letak modern browser. Flexbox dirancang untuk penataan satu dimensi (sebaris atau sekolom, contoh: navbar), sedangkan Grid dirancang untuk tata letak dua dimensi (baris dan kolom sekaligus, contoh: kartu proyek). | Memahami kapan menggunakan Flexbox dan kapan menggunakan Grid mencegah penggunaan CSS yang rumit dan tidak stabil. |
| **Anti-Pattern `@apply`** | Praktik keliru di mana developer memindahkan deretan utility classes ke dalam file CSS menggunakan direktif `@apply` hanya demi "mempercantik" markup HTML. | Membengkakkan ukuran bundle CSS dan menghilangkan esensi utama utility-first; solusi yang benar adalah mengekstraknya menjadi komponen. |
| **Class Auto-Sorting (Prettier)** | Mekanisme pengurutan urutan kelas utilitas secara konsisten dan otomatis mengikuti panduan resmi Tailwind Labs (*Layout -> Spacing -> Typography -> Visual -> State*). | Menghilangkan perdebatan gaya penulisan kode dalam tim dan memudahkan pembacaan class oleh developer lain. |
| **Semantic HTML5** | Penggunaan tag HTML yang memiliki makna struktural jelas (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`) alih-alih menumpuk tag `<div>` tanpa makna (*div-soup*). | Sangat krusial untuk aksesibilitas pembaca layar (*screen reader*) bagi tunanetra dan optimasi mesin pencari (SEO). |
| **Feature Branching (Git)** | Pola alur kerja version control di mana pekerjaan dipisahkan ke dalam branch khusus (`Lat-3_LandingPage`) sebelum digabungkan ke cabang utama. | Memastikan riwayat pengerjaan mahasiswa tercatat secara kronologis dan tidak saling tumpang-tindih antar latihan. |

---

### 2. Tautan Referensi Belajar Terpilih (Bahasa Indonesia & Resmi)

Perdalam wawasan frontend kamu melalui koleksi rujukan belajar berkualitas tinggi berikut:

#### 🇮🇩 Referensi Berbahasa Indonesia (Mudah Dipahami untuk Pemula)
1. **[Web Programming UNPAS (WPU) - Belajar Tailwind CSS Lengkap](https://www.youtube.com/playlist?list=PLFIM0718LjIUHFRMzPJ0wGjx9_NlC5dQB)**  
   *Playlist video paling populer berbahasa Indonesia oleh Pak Sandhika Galih, mengupas tuntas filosofi utility-first, konfigurasi, hingga latihan slicing portfolio.*
2. **[Petani Kode - Panduan Lengkap CSS Flexbox & Responsive Design](https://www.petanikode.com/css3-flexbox/)**  
   *Panduan visual berbahasa Indonesia yang menjelaskan cara kerja sumbu utama (main-axis) dan sumbu silang (cross-axis) pada Flexbox.*
3. **[Dicoding Blog - Apa Itu Tailwind CSS dan Kelebihannya](https://www.dicoding.com/blog/apa-itu-tailwind-css/)**  
   *Ulasan menyeluruh mengenai perbandingan Tailwind CSS dengan CSS murni dan framework berbasis komponen seperti Bootstrap.*
4. **[Buku Pro Git (Edisi Bahasa Indonesia) - Bab Percabangan Git](https://git-scm.com/book/id/v2/Percabangan-Git-Dasar-Dasar-Percabangan)**  
   *Membahas cara membuat, berpindah, dan mengunggah branch Git ke remote repository secara gamblang.*

#### 🌐 Referensi Resmi & Standar Global (Dokumentasi Utama)
1. **[Dokumentasi Resmi Tailwind CSS](https://tailwindcss.com/docs)**  
   *Kamus pencarian terlengkap untuk setiap utility class, breakpoint responsif, warna, dan flexbox/grid.*
2. **[Lucide Icons](https://lucide.dev/) & [Heroicons](https://heroicons.com/)**  
   *Dua katalog ikon SVG open-source modern yang dirancang khusus agar serasi dan mudah disematkan bersama Tailwind CSS.*
3. **[Tailwind Cheat Sheet (NerdyForm)](https://nerdcave.com/tailwind-cheat-sheet)**  
   *Pintasan cepat untuk mencari utility class Tailwind CSS secara instan dalam satu halaman.*

---

*Dokumen ini adalah panduan belajar, bukan soal ujian. Manfaatkan semua referensi yang tersedia dan jangan ragu untuk bertanya kepada dosen/asisten praktikum jika ada yang belum dipahami.* 🚀
