@extends('layouts.app')

@section('title', 'Karya — Rizki Zonanta Wicaksana')
@section('meta_description', 'Kumpulan karya web development Rizki Zonanta Wicaksana.')

@section('content')
  <main class="subpage-main">
    <section class="work page-section work-page" aria-labelledby="work-title">
      <div class="section-top reveal">
        <p class="eyebrow"><span class="eyebrow-line"></span> ARSIP KREATIF</p>
        <span class="section-index">01 — SELECTED WORK</span>
      </div>
      <div class="work-heading reveal">
        <h1 id="work-title">Yang sudah<br /><span class="outline-text">saya buat.</span></h1>
        <p>Ide, proses, dan kolaborasi<br />yang menjadi sesuatu yang nyata.</p>
      </div>
      <div class="project-grid grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3" id="project-grid" data-projects-endpoint="{{ url('/api/projects') }}" aria-live="polite">
        @for ($i = 0; $i < 3; $i++)
          <article class="animate-pulse overflow-hidden rounded-2xl border border-stone-800 bg-stone-950" aria-label="Memuat proyek">
            <div class="aspect-video bg-stone-800"></div>
            <div class="space-y-3 p-5">
              <div class="h-5 w-2/3 rounded bg-stone-800"></div>
              <div class="h-4 rounded bg-stone-900"></div>
              <div class="h-4 w-4/5 rounded bg-stone-900"></div>
            </div>
          </article>
        @endfor
      </div>
      <p class="work-footnote reveal"><span>✳</span> Ada ide untuk dikerjakan bersama? <a href="{{ route('contact') }}">Mari ngobrol ↗</a></p>
    </section>
  </main>
@endsection
