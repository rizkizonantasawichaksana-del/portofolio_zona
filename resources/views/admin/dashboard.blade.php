@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portofolio')
@section('admin_page', 'dashboard')

@section('content')
  <header class="admin-header">
    <div>
      <p class="eyebrow"><span class="eyebrow-line"></span> AREA TERBATAS</p>
      <h1>Dashboard admin</h1>
      <p class="admin-intro">Kelola konten yang tampil di portofolio publik.</p>
    </div>
    <button class="admin-button admin-button-secondary" id="admin-logout" type="button">Keluar</button>
  </header>

  <p class="admin-status admin-global-status" id="dashboard-status" role="status" aria-live="polite"></p>

  <section class="admin-panel" aria-labelledby="profile-settings-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">PROFIL PUBLIK</p>
        <h2 id="profile-settings-heading">Identitas & tautan</h2>
      </div>
    </div>
    <form id="profile-form" data-endpoint="{{ url('/api/admin/profile') }}" data-read-endpoint="{{ url('/api/portfolio/profile') }}" class="admin-form-grid">
      <label class="admin-field"><span>Nama lengkap</span><input name="full_name" maxlength="255" required /></label>
      <label class="admin-field"><span>Email</span><input name="email" type="email" maxlength="255" required /></label>
      <label class="admin-field"><span>Headline</span><input name="headline" maxlength="255" /></label>
      <label class="admin-field"><span>Nomor telepon</span><input name="phone" maxlength="40" /></label>
      <label class="admin-field"><span>Lokasi</span><input name="location" maxlength="255" /></label>
      <label class="admin-field"><span>URL CV (PDF)</span><input name="cv_url" type="url" maxlength="2048" placeholder="https://..." /></label>
      <label class="admin-field"><span>URL GitHub</span><input name="github_url" type="url" maxlength="2048" placeholder="https://github.com/username" /></label>
      <label class="admin-field"><span>URL LinkedIn</span><input name="linkedin_url" type="url" maxlength="2048" placeholder="https://linkedin.com/in/..." /></label>
      <label class="admin-field admin-field-wide"><span>URL Instagram</span><input name="instagram_url" type="url" maxlength="2048" placeholder="https://instagram.com/..." /></label>
      <label class="admin-field admin-field-wide"><span>Bio</span><textarea name="bio" rows="4" maxlength="5000"></textarea></label>
      <div class="admin-actions admin-field-wide">
        <button class="admin-button admin-button-primary" type="submit">Simpan profil</button>
      </div>
    </form>
  </section>

  <section class="admin-panel" aria-labelledby="profile-photo-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">BERANDA</p>
        <h2 id="profile-photo-heading">Foto profil</h2>
      </div>
    </div>
    <form id="profile-photo-form" data-endpoint="{{ url('/api/admin/profile-photo') }}" class="admin-inline-form" enctype="multipart/form-data">
      <label class="admin-field admin-file-field">
        <span>Unggah foto baru (JPG, PNG, atau WebP, maks. 5 MB)</span>
        <input name="image" type="file" accept="image/jpeg,image/png,image/webp" required />
      </label>
      <div class="admin-actions">
        <button class="admin-button admin-button-primary" type="submit">Simpan foto</button>
        <button class="admin-button admin-button-secondary" id="profile-photo-reset" type="button">Gunakan foto bawaan</button>
      </div>
      <img class="admin-photo-preview" id="profile-photo-preview" alt="Foto profil yang saat ini digunakan" hidden />
    </form>
  </section>

  <section class="admin-panel" aria-labelledby="projects-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">PORTOFOLIO</p>
        <h2 id="projects-heading">Karya / Proyek</h2>
      </div>
      <button class="admin-button admin-button-primary" id="open-project-modal" type="button">+ Tambah proyek</button>
    </div>
    <div class="admin-record-list" id="projects-list" aria-live="polite"></div>
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">ARSIP</p>
        <h3>Proyek yang dihapus</h3>
      </div>
    </div>
    <div class="admin-record-list" id="project-trash-list" data-endpoint="{{ url('/api/admin/projects/trash') }}" aria-live="polite"></div>
    <dialog class="admin-modal" id="project-modal" aria-labelledby="project-modal-title">
      <div class="admin-modal-card">
        <div class="admin-modal-heading">
          <h2 id="project-modal-title">Tambah proyek</h2>
          <button class="admin-modal-close" type="button" data-close-modal="project-modal" aria-label="Tutup dialog">×</button>
        </div>
        <form id="project-form" data-endpoint="{{ url('/api/admin/projects') }}" class="admin-form-grid" enctype="multipart/form-data">
          <input name="id" type="hidden" />
          <label class="admin-field"><span>Nama proyek</span><input name="title" maxlength="255" required /></label>
          <label class="admin-field"><span>Kategori</span><input name="category" maxlength="255" placeholder="Web, UI/UX, Branding..." required /></label>
          <label class="admin-field"><span>Tahun</span><input name="year" maxlength="20" placeholder="2026" /></label>
          <label class="admin-field"><span>Urutan tampil</span><input name="sort_order" type="number" min="0" value="0" /></label>
          <label class="admin-field admin-field-wide"><span>Ringkasan</span><input name="summary" maxlength="255" /></label>
          <label class="admin-field admin-field-wide"><span>Deskripsi</span><textarea name="description" rows="3" maxlength="5000"></textarea></label>
          <label class="admin-field admin-field-wide"><span>Keahlian yang digunakan</span><select name="skills[]" multiple size="4" aria-describedby="project-skills-help"></select><small id="project-skills-help">Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa.</small></label>
          <label class="admin-field"><span>URL proyek (opsional)</span><input name="project_url" type="url" placeholder="https://..." /></label>
          <label class="admin-field"><span>URL GitHub (opsional)</span><input name="github_url" type="url" placeholder="https://github.com/..." /></label>
          <label class="admin-field admin-field-wide"><span>URL gambar (opsional)</span><input name="thumbnail_url" type="url" placeholder="https://..." /></label>
          <label class="admin-field admin-file-field admin-field-wide"><span>Gambar proyek (opsional, maks. 5 MB)</span><input name="image" type="file" accept="image/jpeg,image/png,image/webp" /></label>
          <img class="admin-upload-preview admin-field-wide" id="project-image-preview" alt="Pratinjau gambar proyek" hidden />
          <label class="admin-checkbox"><input name="published" type="checkbox" /><span>Tampilkan di halaman publik</span></label>
          <div class="admin-actions admin-field-wide">
            <button class="admin-button admin-button-primary" type="submit">Simpan karya</button>
            <button class="admin-button admin-button-secondary" type="button" data-close-modal="project-modal">Batal</button>
          </div>
        </form>
      </div>
    </dialog>
  </section>

  <section class="admin-panel" aria-labelledby="skills-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">KOMPETENSI</p>
        <h2 id="skills-heading">Keahlian</h2>
      </div>
      <button class="admin-button admin-button-primary" id="open-skill-modal" type="button">+ Tambah keahlian</button>
    </div>
    <div class="admin-record-list" id="skills-list" aria-live="polite"></div>
    <dialog class="admin-modal" id="skill-modal" aria-labelledby="skill-modal-title">
      <div class="admin-modal-card admin-modal-card-small">
        <div class="admin-modal-heading">
          <h2 id="skill-modal-title">Tambah keahlian</h2>
          <button class="admin-modal-close" type="button" data-close-modal="skill-modal" aria-label="Tutup dialog">×</button>
        </div>
        <form id="skill-form" data-endpoint="{{ url('/api/admin/skills') }}" class="admin-form-grid">
          <input name="id" type="hidden" />
          <label class="admin-field admin-field-wide"><span>Nama keahlian</span><input name="name" maxlength="255" required /></label>
          <label class="admin-field"><span>Kategori</span>
            <select name="category" required>
              <option value="">Pilih kategori</option><option>Frontend</option><option>Backend</option><option>Database</option><option>Tools</option>
            </select>
          </label>
          <label class="admin-field"><span>Tingkat</span>
            <select name="level" required>
              <option value="">Pilih tingkat</option><option>Beginner</option><option>Intermediate</option><option>Advanced</option>
            </select>
          </label>
          <label class="admin-field admin-field-wide"><span>Nama ikon (opsional)</span><input name="icon" maxlength="100" placeholder="javascript, laravel, mysql..." /></label>
          <div class="admin-actions admin-field-wide">
            <button class="admin-button admin-button-primary" type="submit">Simpan keahlian</button>
            <button class="admin-button admin-button-secondary" type="button" data-close-modal="skill-modal">Batal</button>
          </div>
        </form>
      </div>
    </dialog>
  </section>

  <section class="admin-panel" aria-labelledby="certificates-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">PERJALANAN BELAJAR</p>
        <h2 id="certificates-heading">Sertifikat</h2>
      </div>
      <button class="admin-button admin-button-secondary" type="button" data-reset-form="certificate-form">Batal edit</button>
    </div>
    <form id="certificate-form" data-endpoint="{{ url('/api/admin/certificates') }}" class="admin-form-grid" enctype="multipart/form-data">
      <input name="id" type="hidden" />
      <label class="admin-field"><span>Nama sertifikat</span><input name="title" maxlength="255" required /></label>
      <label class="admin-field"><span>Penerbit</span><input name="issuer" maxlength="255" required /></label>
      <label class="admin-field"><span>Tanggal terbit</span><input name="issued_at" type="date" /></label>
      <label class="admin-field"><span>Urutan tampil</span><input name="sort_order" type="number" min="0" value="0" /></label>
      <label class="admin-field admin-field-wide"><span>URL kredensial (opsional)</span><input name="credential_url" type="url" placeholder="https://..." /></label>
      <label class="admin-field admin-file-field admin-field-wide"><span>Gambar sertifikat (opsional, maks. 5 MB)</span><input name="image" type="file" accept="image/jpeg,image/png,image/webp" /></label>
      <img class="admin-upload-preview admin-field-wide" id="certificate-image-preview" alt="Pratinjau gambar sertifikat" hidden />
      <label class="admin-checkbox"><input name="published" type="checkbox" /><span>Tampilkan di halaman publik</span></label>
      <div class="admin-actions admin-field-wide">
        <button class="admin-button admin-button-primary" type="submit">Simpan sertifikat</button>
        <button class="admin-button admin-button-secondary" type="button" data-reset-form="certificate-form">Kosongkan form</button>
      </div>
    </form>
    <div class="admin-record-list" id="certificates-list" aria-live="polite"></div>
  </section>

  <section class="admin-panel" aria-labelledby="messages-heading">
    <div class="admin-panel-heading">
      <div>
        <p class="eyebrow">KOTAK MASUK</p>
        <h2 id="messages-heading">Pesan kontak</h2>
      </div>
    </div>
    <div class="admin-record-list" id="messages-list" aria-live="polite"></div>
  </section>

  <dialog class="admin-modal" id="delete-confirmation-modal" aria-labelledby="delete-confirmation-title">
    <div class="admin-modal-card admin-modal-card-small">
      <div class="admin-modal-heading">
        <h2 id="delete-confirmation-title">Konfirmasi penghapusan</h2>
        <button class="admin-modal-close" type="button" data-close-modal="delete-confirmation-modal" aria-label="Tutup dialog">×</button>
      </div>
      <p class="admin-modal-copy" id="delete-confirmation-message">Data ini akan dihapus secara permanen.</p>
      <form method="dialog" class="admin-actions">
        <button class="admin-button admin-button-secondary" value="cancel">Batal</button>
        <button class="admin-button admin-button-danger" id="confirm-delete-button" value="confirm">Ya, hapus</button>
      </form>
    </div>
  </dialog>
@endsection
