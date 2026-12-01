<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from demo.tempload.com/gaus/green-index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 17 Sep 2025 18:03:19 GMT -->

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Greystar - Best Real Estate Agency in USA')</title>
    <meta name="description" content="Greystar offers real estate services and community management." />
    <meta name="keywords" content="Greystar, real estate, communities, property management" />
    <meta name="author" content="Greystar" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" />

    <!-- Google Fonts: Manrope (Headings) & Newsreader (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet">

    <!-- Bootstrap & Plugins CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Greystar Design System -->
    <link href="{{ asset('css/greystar-design-system.css') }}?v={{ filemtime(public_path('css/greystar-design-system.css')) }}" rel="stylesheet" type="text/css">


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-118135390-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-118135390-1');
    </script>
</head>

<body class="@yield('body_class')">

    <!-- ***** Preloader Start ***** -->
    <div class="loader-wrapper">
        <div class="loader">
            <div class="diamond"></div>
            <div class="diamond"></div>
            <div class="diamond"></div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Portal Header Start ***** -->
    @include('user.layout.portal-header')
    <!-- ***** Portal Header End ***** -->

    <main class="gs-portal-main">
        @yield('content')
    </main>

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Plugins -->
    <script src="{{ asset('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/imgfix.min.js') }}"></script>
    <!-- Global Init -->
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    @include('user.layout.chat')
    <style>
        body {
            background-color: var(--color-bg);
            color: var(--color-ink-2);
            font-family: var(--font-body);
        }

        h1, h2, h3, h4, h5, h6, .section-title {
            font-family: var(--font-heading) !important;
            color: var(--color-ink) !important;
        }

        /* Card and surface styling */
        .card,
        .blog-post-thumb,
        .team-item,
        .count-item,
        .home-services-item,
        .welcome-apps .app-item,
        .blog-post-thumb .post-content {
            background-color: #ffffff !important;
            border-radius: var(--radius-card) !important;
            box-shadow: var(--shadow-card) !important;
            border: 1px solid var(--color-surface);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .home-services-item:hover,
        .welcome-apps .app-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-raise) !important;
        }

        /* Buttons */
        .btn-primary-line,
        .btn-white-line,
        .theme-btn {
            background: linear-gradient(to right, #0077D4 0%, #0077D4 50%, #00477F 100%) !important;
            color: #FFFFFF !important;
            border-radius: var(--radius-btn) !important;
            border: none !important;
            font-family: var(--font-body) !important;
            font-size: 15px !important;
            font-weight: 500 !important;
            padding: 10px 24px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: filter 0.2s ease;
        }

        .btn-primary-line:hover,
        .btn-white-line:hover,
        .theme-btn:hover {
            filter: brightness(1.05);
            text-decoration: none !important;
            transform: translateY(-2px);
            animation: gsBtnRgbGlow 2.8s linear infinite !important;
        }

        .gs-portal-main {
            min-height: calc(100vh - 72px - 380px);
        }
    </style>

    <!-- Mobile Floating Crystal RGB Navigation -->
    @include('user.layout.mobile-nav')

</body>

<!-- Mirrored from demo.tempload.com/gaus/green-index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 17 Sep 2025 18:04:04 GMT -->

</html>
