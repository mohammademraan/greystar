<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Greystar</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Modern Auth Stylesheet with RGB Glow & Transitions -->
    <link rel="stylesheet" href="{{ asset('css/auth-modern.css') }}?v={{ time() }}">
</head>
<body class="auth-page">

    <!-- Ambient Dynamic RGB Mesh Background Layer -->
    <div class="gs-rgb-bg-mesh" aria-hidden="true">
        <div class="gs-rgb-orb gs-orb-1"></div>
        <div class="gs-rgb-orb gs-orb-2"></div>
        <div class="gs-rgb-orb gs-orb-3"></div>
    </div>

    <!-- Main Auth Center Content -->
    <main class="auth-wrapper">

        <!-- Animated RGB Border Frame -->
        <div class="gs-auth-frame">
            <section class="gs-auth-card" role="dialog" aria-labelledby="signin-title" aria-describedby="signin-subtitle">

                <!-- Greystar Official Logo -->
                <a href="{{ url('/') }}">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="gs-auth-logo">
                </a>

                <!-- Header -->
                <header class="gs-auth-header">
                    <h1 id="signin-title">Welcome back</h1>
                    <p id="signin-subtitle">Sign in to continue to your Greystar portal</p>
                </header>

                <!-- Status / Alert Messages -->
                @if (session('status'))
                    <div class="gs-auth-alert info" role="status">
                        <i class="fa fa-info-circle fa-lg"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="gs-auth-alert error" role="alert">
                        <i class="fa fa-exclamation-triangle fa-lg"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="gs-auth-form" novalidate>
                    @csrf

                    <!-- Username Field -->
                    <div class="gs-input-group">
                        <label for="username" class="gs-input-label">Username</label>
                        <div class="gs-field-wrap">
                            <span class="gs-field-icon"><i class="fa fa-user-circle-o"></i></span>
                            <input type="text" id="username" name="username" class="gs-field-input" placeholder="Enter your username" required autocomplete="username">
                        </div>
                    </div>

                    <!-- Password Field with Reveal Toggle -->
                    <div class="gs-input-group">
                        <label for="password" class="gs-input-label">Password</label>
                        <div class="gs-field-wrap">
                            <span class="gs-field-icon"><i class="fa fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="gs-field-input" placeholder="Enter your password" required autocomplete="current-password">
                            <button type="button" class="gs-pwd-toggle" onclick="togglePassword('password', this.querySelector('i'))" aria-label="Toggle password visibility">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Form Controls Row (Remember & Forgot) -->
                    <div class="gs-form-row-between">
                        <label class="gs-checkbox-label">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Remember me</span>
                        </label>
                        <button type="button" class="gs-link-btn" onclick="document.getElementById('support-form').submit()">
                            Forgot Password?
                        </button>
                    </div>

                    <!-- Submit Button with RGB Sheen -->
                    <button type="submit" class="gs-auth-submit-btn">
                        <span>Sign In</span>
                        <i class="fa fa-arrow-right"></i>
                    </button>
                </form>

                <!-- Additional Switch Link -->
                <div class="gs-auth-footer-links">
                    Don't have an account? <a href="{{ url('user-register') }}">Create an account</a>
                </div>
            </section>
        </div>
    </main>

    <!-- Hidden support form to handle Forgot Password via POST -->
    <form id="support-form" action="{{ route('support') }}" method="POST" style="display:none;">
        @csrf
    </form>


    @auth
        <script>window.location.href = "{{ url('/dashboard') }}";</script>
    @endauth

    <!-- Interactive Password Visibility Toggle Script -->
    <script>
        function togglePassword(inputId, iconEl) {
            var input = document.getElementById(inputId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                iconEl.classList.remove('fa-eye');
                iconEl.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                iconEl.classList.remove('fa-eye-slash');
                iconEl.classList.add('fa-eye');
            }
        }
    </script>
    @include('user.layout.chat')
</body>
</html>
