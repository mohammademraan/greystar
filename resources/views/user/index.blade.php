<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Greystar</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="{{ asset('assets/images/bg.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="bg-overlay"></div>

    <main class="center-wrap" role="main" aria-labelledby="welcome-heading">
        <div class="welcome-box" role="region" aria-label="Welcome to Greystar">
            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="logo" style="filter: brightness(0) invert(1)">
            <h1 id="welcome-heading">Building Your Future</h1>
            <p class="lead">
                Greystar is dedicated to delivering innovative real estate solutions, from residential communities to commercial developments. We are committed to quality, integrity, and customer satisfaction.
            </p>
            <a class="cta-btn" href="{{ route('user.login') }}">Sign In to Account</a>
        </div>
    </main>

    @include('user.layout.chat')
</body>
</html>
