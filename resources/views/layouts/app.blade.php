
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Salesly POS') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Laravel Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="manifest"
      href="{{ asset('manifest.webmanifest') }}">

<meta name="theme-color" content="#2563eb">

<meta name="mobile-web-app-capable"
      content="yes">

<meta name="apple-mobile-web-app-capable"
      content="yes">

<meta name="apple-mobile-web-app-status-bar-style"
      content="default">

<meta name="apple-mobile-web-app-title"
      content="Salesly POS">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            font-family: 'Figtree', sans-serif;
        }

        body {
            overflow-x: hidden;
            background: #f5f7fb;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .container-fluid {
            max-width: 100%;
        }

        .card {
            border-radius: 12px;
        }

        .btn {
            border-radius: 8px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* TABLET */
        @media (max-width: 991px) {
            .container-fluid {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        /* MOBILE */
        @media (max-width: 768px) {
            body {
                font-size: 14px;
            }

            h3 {
                font-size: 21px;
            }

            h4 {
                font-size: 18px;
            }

            h5 {
                font-size: 16px;
            }

            .container-fluid {
                padding: 16px !important;
            }

            .card {
                margin-bottom: 12px;
            }

            .card-body {
                padding: 15px;
            }

            .btn {
                font-size: 13px;
                padding: 9px 12px;
            }

            .table {
                min-width: 600px;
            }

            .row {
                --bs-gutter-x: 12px;
            }

            input, select, textarea {
                font-size: 16px !important;
            }
        }

        /* SMALL MOBILE */
        @media (max-width: 480px) {
            h3 {
                font-size: 19px;
            }

            .container-fluid {
                padding: 12px !important;
            }

            .card-body {
                padding: 12px;
            }
        }
        .app-wrapper {
    min-height: 100vh;
    width: 100%;
    position: relative;
}

.page-content {
    width: 100%;
    position: relative;
}

/* Pastikan navbar berada di atas konten */
nav {
    position: relative;
    z-index: 1050;
}

/* Memastikan menu mobile dapat menerima sentuhan */
.mobile-menu,
.mobile-menu a,
.mobile-menu button {
    pointer-events: auto;
}

.mobile-menu {
    position: relative;
    z-index: 1060;
}
    </style>

</head>


<body class="antialiased">

    <div class="app-wrapper">

        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow-sm">
                <div class="container-fluid px-3 px-md-4 py-4">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="page-content">
            @yield('content')
        </main>

    </div>
    <script src="{{ asset('js/pwa.js') }}" defer></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
