<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Pendataan Media Rejang Lebong')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/rejanglebong.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @stack('head')
  <style>
    .media-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,.1); }
    .verification-badge { position:absolute; top:-10px; right:-10px; width:24px; height:24px; border-radius:50%; display:flex; align-items:center; justify-content:center; }
    .modal{ transition:all .3s ease; opacity:0; visibility:hidden; }
    .modal.active{ opacity:1; visibility:visible; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

  @include('partials.public.navbar')

  <main class="flex-1">
    @yield('content')
  </main>

  @include('partials.public.footer')

  @stack('scripts')
  <script>
    // toggle mobile nav
    function toggleMobileNav() {
      const menu = document.getElementById('public-nav-menu');
      if (!menu) return;
      menu.classList.toggle('hidden');
      menu.classList.toggle('block');
    }
  </script>
</body>
</html>
