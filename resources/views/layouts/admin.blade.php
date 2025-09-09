<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title', 'Admin')</title>

  <!-- Styles -->
  <link href="{{ asset('adm/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
  <link href="{{ asset('adm/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    @include('partials.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        @include('partials.topbar')

        <div class="container-fluid">
          @yield('content')
        </div>

      </div>

      @include('partials.footer')
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('adm/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('adm/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('adm/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('adm/js/sb-admin-2.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
