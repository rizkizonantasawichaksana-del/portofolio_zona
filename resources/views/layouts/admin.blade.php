<!doctype html>
<html lang="id" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#111116" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Admin Portofolio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['src/css/main.css', 'src/js/admin.js'])
  </head>
  <body class="admin-body bg-bg text-ink font-body antialiased"
    data-admin-page="@yield('admin_page')"
    data-login-url="{{ route('admin.login') }}"
    data-logout-endpoint="{{ route('admin.logout') }}">
    <main class="admin-shell">
      @yield('content')
    </main>
  </body>
</html>
