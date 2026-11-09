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

    <!-- Bootstrap & Plugins CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/green.css') }}" rel="stylesheet" type="text/css">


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

    <!-- ***** Header Area Start ***** -->
    <header class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="{{ url('/') }}" class="logo">
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" class="light-logo" height="50px" alt="Greystar" style="filter: brightness(0) invert(1)" />
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" class="dark-logo" height="50px" alt="Greystar" />
                        </a>
                        <!-- ***** Logo End ***** -->

                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li><a href="{{ url('/data-optimization') }}">Generate Lots</a></li>
                            <li><a href="{{ url('/history') }}">History</a></li>
                            <li><a href="{{ url('/profile') }}">Profile</a></li>
                            <li><a href="{{ url('/wallet-information') }}">Wallet</a></li>
                            <li><a href="{{ url('/contact-us') }}" class="btn-nav-line btn-sm">Contact</a></li>
                        </ul>
                        <a class="menu-trigger">
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    @yield('content')

    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">

                <div class="col-lg-5 col-md-12 col-sm-12">
                    <a href="{{ url('/') }}" class="logo">
                        <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" height="50px" alt="Greystar" style="filter: brightness(0) invert(1)">
                    </a>
                    <div class="text mt-3">
                        Greystar — trusted real estate and community services. Manage your account, wallet and orders from your dashboard.
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <h5>Helpful Links</h5>
                    <ul class="footer-nav">
                            <li><a href="{{ Route::has('recharge') ? route('recharge') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Recharge</span></a></li>
                            <li><a href="{{ Route::has('redemption') ? route('redemption') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Redeem</span></a></li>
                            <li><a href="{{ Route::has('recharge.history') ? route('recharge.history') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Recharge History</span></a></li>
                            <li><a href="{{ Route::has('redemption.history') ? route('redemption.history') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Redemption History</span></a></li>
                            <li><a href="{{ Route::has('membership') ? route('membership') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Membership</span></a></li>
                            <li><a href="{{ Route::has('termsconditions') ? route('termsconditions') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Terms &amp; Conditions</span></a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-6">
                    <h5>Account</h5>
                    <ul class="footer-nav">
                        @auth
                            <li><a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"><i class="fa fa-angle-right"></i><span>Dashboard</span></a></li>
                            <li><a href="{{ Route::has('data-optimization') ? route('data-optimization') : ( Route::has('generate.order') ? route('generate.order') : route('user.login') ) }}"><i class="fa fa-angle-right"></i><span>Generate Lots</span></a></li>
                            <li><a href="{{ Route::has('history') ? route('history') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>History</span></a></li>
                            <li><a href="{{ Route::has('profile') ? route('profile') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Profile</span></a></li>
                            <li><a href="{{ Route::has('wallet-information') ? route('wallet-information') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Wallet</span></a></li>
                            <li><a href="{{ Route::has('support') ? route('support') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Support</span></a></li>
                        @else
                            <li><a href="{{ route('user.login') }}"><i class="fa fa-angle-right"></i><span>Login</span></a></li>
                            <li><a href="{{ Route::has('user-register') ? route('user-register') : route('user.login') }}"><i class="fa fa-angle-right"></i><span>Register</span></a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12">
                    <div class="address">
                        <p class="mb-1"><strong>Contact</strong></p>
                        <p class="mb-1">455 West Orchard Street<br>Kings Mountain, NC 28086</p>
                        <p class="mb-1">Phone: (272) 211-7370</p>
                        <p><a href="mailto:support@brookfieldproperties.com">support@brookfieldproperties.com</a></p>

                        <ul class="social">
                            <li><a href="#"><i class="fa fa-facebook-square"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter-square"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin-square"></i></a></li>
                            <li><a href="#"><i class="fa fa-github-square"></i></a></li>
                        </ul>
                    </div>
                </div>

            </div>

            <div class="row mt-3">
                <div class="col-lg-12">
                    <p class="copyright"> 2025 Greystar. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- ***** Footer End ***** -->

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
        background-color: #f7f9fc; /* soft offâ€‘white */
    }

    /* Optional: keep cards/panels readable on the new background */
    .card,
    .blog-post-thumb,
    .team-item,
    .count-item,
    .home-services-item,
    .blog-post-thumb .post-content {
        background-color: #ffffff;
    }
    /* ===== Header/Nav Global Styles ===== */

    /* Base: modern nav spacing and hover underline */
    .header-area .nav > li { margin-left: 14px; }
    .header-area .nav > li > a {
        position: relative;
        transition: color .2s ease, opacity .2s ease;
    }
    .header-area .nav > li > a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -8px;
        height: 2px;
        width: 0;
        background: currentColor;
        transition: width .2s ease;
    }
    .header-area .nav > li > a:hover::after { width: 100%; }

    /* Contact button: base (ensure perfect vertical + horizontal centering) */
    .header-area .nav > li > a.btn-nav-line {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1.2;
        padding: 8px 16px;
        border-radius: 24px;
        border: 2px solid rgba(255,255,255,0.8);
        vertical-align: middle;
        text-align: center;
    }

    /* Menu trigger (mobile) */
    .header-area .menu-trigger {
        border-radius: 24px;
        padding: 6px 12px;
    }

    /* ===== Layout spacing to avoid header overlap on larger screens ===== */
    @media (min-width: 992px) {
        /* Only add top padding for pages without hero header */
        body:not(.home-body) {
            padding-top: 86px; /* Adjust if your header is taller/shorter */
        }
    }

    /* ===== Non-Home Pages (no colorful hero) =====
       Apply when body does NOT have .home-body
    */
    body:not(.home-body) .header-area {
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }
    body:not(.home-body) .header-area .nav > li > a:not(.btn-nav-line) {
        color: #222 !important;
    }
    body:not(.home-body) .header-area .logo .light-logo { display: none !important; }
    body:not(.home-body) .header-area .logo .dark-logo { display: inline-block !important; }

    /* Contact button on non-home: solid theme button */
    body:not(.home-body) .header-area .nav > li > a.btn-nav-line {
        background: #28a745;
        border-color: #28a745;
        color: #fff !important;
    }
    body:not(.home-body) .header-area .nav > li > a.btn-nav-line:hover {
        background: #218838;
        border-color: #218838;
        color: #fff !important;
        box-shadow: 0 2px 8px rgba(40,167,69,0.15);
    }

    /* ===== Home-like Pages (with colorful hero) =====
       Apply when body HAS .home-body
    */
    body.home-body .header-area:not(.header-sticky) .nav > li > a {
        color: #fff !important;
    }
    body.home-body .header-area:not(.header-sticky) .logo .light-logo { display: inline-block !important; }
    body.home-body .header-area:not(.header-sticky) .logo .dark-logo { display: none !important; }

    /* Contact button on home: white outline; hover to theme */
    body.home-body .header-area:not(.header-sticky) .nav > li > a.btn-nav-line {
        color: #fff !important;
        border: 2px solid #fff;
        background: transparent;
    }
    body.home-body .header-area:not(.header-sticky) .nav > li > a.btn-nav-line:hover {
        background: #28a745;
        color: #fff !important;
        border-color: #28a745;
        box-shadow: 0 2px 8px rgba(40,167,69,0.15);
    }

    /* Scrolled state on home page: solid header, dark text (matches non-home pages) */
    body.home-body .header-area.header-sticky .nav > li > a:not(.btn-nav-line) {
        color: #222 !important;
    }
    body.home-body .header-area.header-sticky .nav > li > a.btn-nav-line {
        background: #28a745;
        border-color: #28a745;
        color: #fff !important;
    }
    body.home-body .header-area.header-sticky .nav > li > a.btn-nav-line:hover {
        background: #218838;
        border-color: #218838;
        color: #fff !important;
    }

    .parallax .count-item {
    background: transparent !important;
}
.parallax .count-item strong {
    background: transparent !important;
}
</style>

</body>

<!-- Mirrored from demo.tempload.com/gaus/green-index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 17 Sep 2025 18:04:04 GMT -->

</html>
