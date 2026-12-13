@extends('layouts.app')

@section('title', 'Rizki Zonanta Wicaksana — Web Developer')
@section('meta_description', 'Portofolio Rizki Zonanta Wicaksana — mahasiswa Informatika Universitas Teknokrat Indonesia dan web developer.')
@section('body_class', 'bg-bg text-ink font-body antialiased')

@section('content')
  <main>
    <section class="hero page-section" id="home" aria-labelledby="hero-title">
      <div class="ambient ambient-one" aria-hidden="true"></div>
      <div class="ambient ambient-two" aria-hidden="true"></div>
      <div class="hero-copy reveal">
        <h1>
          <span class="outline-text" id="hero-title">Rizki Zonanta<br />Wicaksana</span><br />
          <span class="hero-role">web developer</span>
        </h1>
        <p class="hero-description" id="profile-bio" data-profile-endpoint="{{ url('/api/portfolio/profile') }}">
          Saya mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan web dan desain antarmuka. Saya terus belajar membangun pengalaman digital yang responsif dan fungsional.
        </p>
        <div class="hero-links">
          <a id="cv-download" class="primary-link" href="{{ asset('documents/cv-rizki-zonanta-wicaksana.pdf') }}" download>
            Download CV <span aria-hidden="true">↓</span>
          </a>
          <a class="secondary-link" href="#projects">Lihat proyek <span aria-hidden="true">↘</span></a>
        </div>
        <div class="hero-location">
          <span>UNIVERSITAS TEKNOKRAT INDONESIA</span>
          <span id="profile-location">WEB DEVELOPER</span>
        </div>
        <div class="hero-links" aria-label="Tautan sosial">
          <a id="profile-github" class="secondary-link" href="#contact" hidden>GitHub <span aria-hidden="true">↗</span></a>
          <a id="profile-linkedin" class="secondary-link" href="#contact" hidden>LinkedIn <span aria-hidden="true">↗</span></a>
          <a id="profile-email" class="secondary-link" href="mailto:rizki_zonata_sawichaksana@teknokrat.ac.id">Email <span aria-hidden="true">↗</span></a>
          <a id="profile-instagram" class="secondary-link" href="https://www.instagram.com/rizkizonanta.w/" target="_blank" rel="noopener noreferrer">Instagram <span aria-hidden="true">↗</span></a>
        </div>
      </div>

      <div class="lanyard-stage reveal" id="lanyard-stage" aria-label="Kartu identitas foto interaktif">
        <div class="stage-orbit orbit-a" aria-hidden="true"></div>
        <div class="stage-orbit orbit-b" aria-hidden="true"></div>
        <div class="stage-orbit orbit-c" aria-hidden="true"></div>
        <span class="lanyard-anchor" aria-hidden="true"><i></i></span>
        <svg class="lanyard-svg" id="lanyard-svg" aria-hidden="true">
          <defs>
            <linearGradient id="strap-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#f2bc4b"></stop>
              <stop offset="50%" stop-color="#ffe08a"></stop>
              <stop offset="100%" stop-color="#b57819"></stop>
            </linearGradient>
          </defs>
          <path class="strap-shadow" id="strap-shadow"></path>
          <path class="strap-main" id="strap-main"></path>
          <path class="strap-seam" id="strap-seam"></path>
        </svg>
        <button class="id-card" id="id-card" type="button" aria-label="Kartu lanyard interaktif Rizki Zonanta Wicaksana. Tarik untuk menggerakkan atau ketuk untuk membalik." aria-pressed="false">
          <span class="card-loop" aria-hidden="true"></span>
          <span class="card-face card-front">
            <span class="portrait-frame">
              <img
                id="portrait-image"
                src="{{ asset('images/profil.png') }}"
                data-profile-photo-url="{{ url('/api/profile-photo') }}"
                alt="Foto Rizki Zonanta Wicaksana"
                draggable="false"
              />
            </span>
            <span class="card-name" id="lanyard-name">RIZKI ZONANTA WICAKSANA</span>
          </span>
          <span class="card-face card-back" aria-hidden="true">
            <span class="card-back-mark">rz<span>.</span></span>
            <span class="card-back-divider"></span>
            <span class="card-back-name">RIZKI ZONANTA<br />WICAKSANA</span>
            <span class="card-back-role">WEB DEVELOPER</span>
          </span>
        </button>
        <span class="lanyard-clasp" aria-hidden="true"></span>
      </div>

      <a class="scroll-hint" href="#contact"><span class="scroll-line"></span> SCROLL TO CONTACT</a>
    </section>

    <section id="about" class="border-y border-stone-800 bg-stone-900/50 px-5 py-20 md:px-8">
      <div class="mx-auto grid max-w-6xl gap-8 md:grid-cols-[1fr_2fr]">
        <div>
          <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Tentang</p>
          <h2 class="mt-3 text-3xl font-semibold text-white">Tentang saya</h2>
        </div>
        <div class="space-y-5 text-base leading-8 text-stone-300">
          <p id="about-bio">
            Saya Rizki Zonanta Wicaksana, mahasiswa Informatika di Universitas Teknokrat Indonesia yang fokus mengembangkan kemampuan web development.
          </p>
          <p>Saya tertarik membangun website yang responsif, fungsional, dan mudah digunakan. Setiap proyek menjadi kesempatan untuk belajar dan mengembangkan ide menjadi solusi digital.</p>
        </div>
      </div>
    </section>

    <section id="skills" class="mx-auto max-w-6xl px-5 py-20 md:px-8">
      <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
        <div>
          <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Teknologi</p>
          <h2 class="mt-3 text-3xl font-semibold text-white">Keahlian</h2>
        </div>
        <p class="max-w-xl text-sm leading-6 text-stone-400">Keahlian ditampilkan berdasarkan kategori dan dimuat dari API portofolio.</p>
      </div>
      <div id="skills-container" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" data-endpoint="{{ url('/api/portfolio/skills') }}" aria-live="polite">
        @foreach (['Frontend', 'Backend', 'Database', 'Tools'] as $category)
          <section class="animate-pulse rounded-2xl border border-stone-800 bg-stone-900/60 p-5" aria-label="Memuat kategori {{ $category }}">
            <div class="mb-4 h-4 w-24 rounded bg-stone-700"></div>
            <div class="h-8 rounded-full bg-stone-800"></div>
          </section>
        @endforeach
      </div>
    </section>

    <section id="github-stats" class="border-y border-stone-800 bg-stone-900/50 px-5 py-14 md:px-8" aria-labelledby="github-stats-title">
      <div class="mx-auto flex max-w-6xl flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Open source</p>
          <h2 id="github-stats-title" class="mt-2 text-2xl font-semibold text-white">Aktivitas GitHub</h2>
        </div>
        <p id="github-stats-status" class="text-sm text-stone-400" role="status" aria-live="polite">Memuat statistik publik GitHub...</p>
        <img id="github-avatar" class="hidden h-12 w-12 rounded-full border border-stone-700" alt="" />
        <p id="github-bio" class="max-w-sm text-sm text-stone-400"></p>
        <dl id="github-stats-data" class="hidden grid-cols-3 gap-6 text-center">
          <div><dt class="text-xs text-stone-500">Repositori</dt><dd id="github-repos" class="mt-1 text-xl font-semibold text-white"></dd></div>
          <div><dt class="text-xs text-stone-500">Pengikut</dt><dd id="github-followers" class="mt-1 text-xl font-semibold text-white"></dd></div>
          <div><dt class="text-xs text-stone-500">Bergabung</dt><dd id="github-joined" class="mt-1 text-xl font-semibold text-white"></dd></div>
        </dl>
      </div>
    </section>

    <section id="projects" class="border-y border-stone-800 bg-stone-900/50 px-5 py-20 md:px-8">
      <div class="mx-auto max-w-6xl">
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Karya pilihan</p>
            <h2 class="mt-3 text-3xl font-semibold text-white">Proyek</h2>
          </div>
          <label class="w-full sm:max-w-xs">
            <span class="sr-only">Cari proyek atau teknologi</span>
            <input id="search-project" type="search" placeholder="Cari proyek atau teknologi..." class="w-full rounded-xl border border-stone-700 bg-stone-950 px-4 py-3 text-sm text-white outline-none transition focus:border-amber-300 focus:ring-2 focus:ring-amber-300/30" />
          </label>
        </div>
        <div id="project-grid" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3" data-projects-endpoint="{{ url('/api/portfolio/projects') }}" aria-live="polite">
          @for ($i = 0; $i < 3; $i++)
            <article class="animate-pulse overflow-hidden rounded-2xl border border-stone-800 bg-stone-950">
              <div class="aspect-video bg-stone-800"></div>
              <div class="space-y-3 p-5">
                <div class="h-5 w-2/3 rounded bg-stone-800"></div>
                <div class="h-4 rounded bg-stone-900"></div>
                <div class="h-4 w-4/5 rounded bg-stone-900"></div>
              </div>
            </article>
          @endfor
        </div>
      </div>
    </section>

    <section id="experience" class="mx-auto max-w-6xl px-5 py-20 md:px-8">
      <div class="mb-10">
        <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Perjalanan</p>
        <h2 class="mt-3 text-3xl font-semibold text-white">Pendidikan & pengalaman</h2>
      </div>
      <div id="experience-list" class="space-y-6 border-l-2 border-amber-300/70 pl-6" data-endpoint="{{ url('/api/portfolio/experiences') }}" aria-live="polite">
        @for ($i = 0; $i < 2; $i++)
          <article class="animate-pulse space-y-3 rounded-2xl border border-stone-800 bg-stone-900/60 p-5" aria-label="Memuat riwayat">
            <div class="h-3 w-36 rounded bg-stone-700"></div>
            <div class="h-5 w-2/3 rounded bg-stone-800"></div>
            <div class="h-4 w-1/2 rounded bg-stone-900"></div>
          </article>
        @endfor
      </div>
    </section>

    <section id="certificates" class="border-y border-stone-800 bg-stone-900/50 px-5 py-20 md:px-8">
      <div class="mx-auto max-w-6xl">
        <div class="mb-10">
          <p class="font-mono text-xs uppercase tracking-[0.25em] text-amber-300">Pencapaian</p>
          <h2 class="mt-3 text-3xl font-semibold text-white">Sertifikat</h2>
        </div>
        <div id="certificate-list" class="home-certificate-list grid grid-cols-1 gap-5 md:grid-cols-2" data-certificates-endpoint="{{ url('/api/portfolio/certificates') }}" aria-live="polite">
          @for ($i = 0; $i < 2; $i++)
            <article class="animate-pulse space-y-3 rounded-2xl border border-stone-800 bg-stone-950 p-5" aria-label="Memuat sertifikat">
              <div class="h-5 w-2/3 rounded bg-stone-800"></div>
              <div class="h-4 w-1/2 rounded bg-stone-900"></div>
              <div class="h-3 w-24 rounded bg-stone-900"></div>
            </article>
          @endfor
        </div>
      </div>
    </section>

    <section id="contact" class="contact page-section" aria-labelledby="contact-title">
      <div class="contact-orb" aria-hidden="true"></div>
      <div class="contact-layout">
        <div class="contact-inner reveal">
          <p class="eyebrow"><span class="eyebrow-line"></span> TERHUBUNG</p>
          <h2 id="contact-title">Mari mulai<br /><span class="outline-text">percakapan.</span></h2>
          <p class="contact-intro">Punya tawaran proyek atau ingin berdiskusi? Kirimkan pesan melalui formulir ini.</p>
          <div class="contact-methods" aria-label="Kanal kontak">
            <a id="contact-email" class="contact-method contact-method-email" href="mailto:rizki_zonata_sawichaksana@teknokrat.ac.id">
              <span class="contact-method-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M3.5 6.5v12h4V10l4.5 3.3 4.5-3.3v8.5h4v-12L12 13 3.5 6.5Z"></path></svg>
              </span>
              <span class="contact-method-copy"><small>EMAIL</small><strong>rizki_zonata_sawichaksana@teknokrat.ac.id</strong></span>
              <span class="contact-method-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="contact-method contact-method-instagram" href="https://www.instagram.com/rizkizonanta.w/" target="_blank" rel="noopener noreferrer">
              <span class="contact-method-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="icon-dot" cx="17.5" cy="6.8" r="1"></circle></svg>
              </span>
              <span class="contact-method-copy"><small>INSTAGRAM</small><strong>@rizkizonanta.w</strong></span>
              <span class="contact-method-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="contact-method contact-method-whatsapp" href="https://wa.me/6288707082727" target="_blank" rel="noopener noreferrer">
              <span class="contact-method-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.4-4.1A8 8 0 1 1 20 11.6Z"></path><path d="M9 8.5c.3-.5.6-.5.9-.5l.7 1.8-.8.9c.7 1.4 1.5 2.2 2.9 2.9l.9-.8 1.8.7c0 .4-.1.7-.5 1-1.1.8-3.5-.3-5.1-1.9S8.2 9.6 9 8.5Z"></path></svg>
              </span>
              <span class="contact-method-copy"><small>WHATSAPP</small><strong>0887 0708 2727</strong></span>
              <span class="contact-method-arrow" aria-hidden="true">↗</span>
            </a>
          </div>
          <div class="contact-form-panel">
            @include('pages.partials.contact-form')
          </div>
        </div>
        <figure class="contact-visual reveal">
          <img src="{{ asset('images/kontak.png') }}" alt="Ilustrasi buku kontak berwarna oranye" loading="lazy" />
        </figure>
      </div>
    </section>
  </main>
@endsection
