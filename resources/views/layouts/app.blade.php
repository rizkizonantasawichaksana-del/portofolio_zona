<!doctype html>
<html lang="id" data-theme="dark" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="@yield('meta_description', 'Portofolio Rizki Zonanta Wicaksana — mahasiswa Informatika Universitas Teknokrat Indonesia dan web developer.')" />
    <meta name="theme-color" content="#111116" />
    <title>@yield('title', 'Rizki Zonanta Wicaksana — Web Developer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['src/css/main.css', 'src/js/main.js'])
  </head>
  <body class="@yield('body_class', 'subpage bg-bg text-ink font-body antialiased')">
    <div class="page-noise" aria-hidden="true"></div>
    <header class="site-header">
      <a class="brand" href="{{ route('home') }}#home" aria-label="Rizki Zonanta Wicaksana, beranda">
        <span class="brand-mark">rz<span>.</span></span>
        <span class="brand-name">RIZKI ZONANTA WICAKSANA</span>
      </a>
      <nav id="main-navigation" class="main-nav hidden flex-col gap-1 rounded-xl border border-stone-700 bg-stone-950 p-3 shadow-xl md:static md:flex md:flex-row md:items-center md:gap-6 md:border-0 md:bg-transparent md:p-0 md:shadow-none" aria-label="Navigasi utama">
        <a href="{{ route('home') }}#home">Home</a>
        <a href="{{ route('home') }}#about">Tentang</a>
        <a href="{{ route('home') }}#skills">Keahlian</a>
        <a href="{{ route('home') }}#projects">Proyek</a>
        <a href="{{ route('home') }}#experience">Pengalaman</a>
        <a href="{{ route('home') }}#certificates">Sertifikat</a>
        <a href="{{ route('home') }}#contact">Kontak</a>
      </nav>
      <button id="mobile-menu-toggle" class="menu-toggle md:hidden" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="main-navigation">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
      </button>
      <div class="header-actions">
        <span class="availability"><i></i> WEB DEVELOPER</span>
        <button class="theme-toggle" type="button" aria-label="Ganti ke tema terang" title="Ganti tema">
          <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.5"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
          <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.1A8.3 8.3 0 0 1 8.9 3.8 8.6 8.6 0 1 0 20.2 15.1Z"></path></svg>
        </button>
      </div>
    </header>

    @yield('content')

    <footer class="site-footer">
      <a class="brand" href="{{ route('home') }}#home">
        <span class="brand-mark">rz<span>.</span></span>
        <span class="brand-name">RIZKI ZONANTA WICAKSANA</span>
      </a>
      <nav class="footer-links" aria-label="Tautan cepat">
        <a href="{{ route('home') }}#about">Tentang</a>
        <a href="{{ route('home') }}#skills">Keahlian</a>
        <a href="{{ route('home') }}#projects">Proyek</a>
        <a href="{{ route('home') }}#contact">Kontak</a>
      </nav>
      <div class="social-links" aria-label="Tautan sosial">
        <a id="profile-github-footer" href="#contact" hidden>GitHub</a>
        <a id="profile-email-footer" href="mailto:rizki_zonata_sawichaksana@teknokrat.ac.id" aria-label="Kirim email">
          <svg viewBox="0 0 24 24" role="img" aria-label="Email"><path d="M3 5.5h18v13H3zM3.5 6l8.5 7 8.5-7"></path></svg>
        </a>
        <a href="https://www.instagram.com/rizkizonanta.w/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Rizki Zonanta Wicaksana">
          <svg viewBox="0 0 24 24" role="img" aria-label="Instagram"><rect x="3.5" y="3.5" width="17" height="17" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.8" r="1"></circle></svg>
        </a>
      </div>
      <a class="back-to-top" href="{{ route('home') }}#home">KEMBALI KE BERANDA ↑</a>
      <span class="copyright">© 2026 RIZKI ZONANTA WICAKSANA</span>
    </footer>
  </body>
</html>
