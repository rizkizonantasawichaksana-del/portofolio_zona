@extends('layouts.app')

@section('title', 'Sertifikat — Rizki Zonanta Wicaksana')
@section('meta_description', 'Sertifikat dan pencapaian belajar Rizki Zonanta Wicaksana.')

@section('content')
  <main class="subpage-main">
    <section class="work page-section certificate-page" aria-labelledby="certificates-title">
      <div class="section-top reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span> PERJALANAN BELAJAR</p>
        <span class="section-index">02 — CERTIFICATES</span>
      </div>
      <div class="work-heading reveal">
        <h1 id="certificates-title">Belajar,<br /><span class="outline-text">terus bertumbuh.</span></h1>
        <p>Sertifikat dan pencapaian<br />dalam perjalanan saya.</p>
      </div>
      <div id="certificate-list" data-certificates-endpoint="{{ url('/api/certificates') }}" aria-live="polite">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2" aria-label="Memuat sertifikat">
          @for ($i = 0; $i < 2; $i++)
            <article class="animate-pulse space-y-3 rounded-2xl border border-stone-800 bg-stone-950 p-5">
              <div class="h-5 w-2/3 rounded bg-stone-800"></div>
              <div class="h-4 w-1/2 rounded bg-stone-900"></div>
              <div class="h-3 w-24 rounded bg-stone-900"></div>
            </article>
          @endfor
        </div>
        <div class="certificate-empty reveal" hidden>
          <div class="certificate-empty-copy">
            <p class="eyebrow">KOLEKSI SERTIFIKAT</p>
            <h2>Sertifikat akan ditambahkan.</h2>
            <p>Belum ada dokumen sertifikat yang ditampilkan saat ini.</p>
          </div>
        </div>
      </div>
      <a class="secondary-link certificate-contact-link" href="{{ route('contact') }}">Hubungi saya <span aria-hidden="true">↗</span></a>
    </section>
  </main>
@endsection
