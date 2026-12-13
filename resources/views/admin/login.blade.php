@extends('layouts.admin')

@section('title', 'Login Admin — Portofolio')
@section('admin_page', 'login')

@section('content')
  <section class="admin-login-card">
    <p class="eyebrow"><span class="eyebrow-line"></span> AREA TERBATAS</p>
    <h1>Login admin</h1>
    <p class="admin-intro">Masuk untuk mengelola proyek, keahlian, sertifikat, pesan, dan foto profil.</p>
    <form id="admin-login-form" data-login-endpoint="{{ route('admin.authenticate') }}" data-dashboard-url="{{ route('admin.dashboard') }}">
      <label class="admin-field">
        <span>Email</span>
        <input name="email" type="email" autocomplete="username" required />
      </label>
      <label class="admin-field">
        <span>Password</span>
        <input name="password" type="password" autocomplete="current-password" required />
      </label>
      <button class="admin-button admin-button-primary" type="submit">Masuk</button>
      <p class="admin-status" id="login-status" role="status" aria-live="polite"></p>
    </form>
  </section>
@endsection
