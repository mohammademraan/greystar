<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Greystar</title>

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

        <!-- Animated RGB Border Frame (Wider for Register) -->
        <div class="gs-auth-frame gs-register-frame">
            <section class="gs-auth-card" role="dialog" aria-labelledby="register-title" aria-describedby="register-subtitle">

                <!-- Greystar Official Logo -->
                <a href="{{ url('/') }}">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="gs-auth-logo">
                </a>

                <!-- Header -->
                <header class="gs-auth-header">
                    <h1 id="register-title">Create your account</h1>
                    <p id="register-subtitle">Join Greystar to access verified multifamily community operations</p>
                </header>

                <!-- Status / Alert Messages -->
                @if (session('success'))
                    <div class="gs-auth-alert success" role="status">
                        <i class="fa fa-check-circle fa-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="gs-auth-alert error" role="alert">
                        <i class="fa fa-exclamation-triangle fa-lg"></i>
                        <div>
                            <ul class="mb-0" style="padding-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Register Form in 2-Column Responsive Layout -->
                <form method="POST" action="{{ route('user-registeration') }}" class="gs-auth-form" novalidate>
                    @csrf

                    <div class="gs-auth-grid-2">
                        <!-- 1. Username Field -->
                        <div class="gs-input-group">
                            <label for="username" class="gs-input-label">Username</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-user-circle-o"></i></span>
                                <input type="text" id="username" name="username" class="gs-field-input" placeholder="Choose a username" required
                                    pattern="^[a-zA-Z0-9._]+$"
                                    title="Username can only contain letters, numbers, underscores, and dots. No spaces allowed."
                                    autocomplete="username">
                            </div>
                        </div>

                        <!-- 2. Complete Name Field -->
                        <div class="gs-input-group">
                            <label for="full-name" class="gs-input-label">Complete Name</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-user-o"></i></span>
                                <input type="text" id="full-name" name="name" class="gs-field-input" placeholder="Your full name" required autocomplete="name">
                            </div>
                        </div>

                        <!-- 3. Email Address Field -->
                        <div class="gs-input-group">
                            <label for="email" class="gs-input-label">Email Address</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-envelope-o"></i></span>
                                <input type="email" id="email" name="email" class="gs-field-input" placeholder="you@example.com" required autocomplete="email">
                            </div>
                        </div>

                        <!-- 4. Phone Number Field -->
                        <div class="gs-input-group">
                            <label for="phone" class="gs-input-label">Phone Number</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-phone"></i></span>
                                <input type="text" id="phone" name="phone" class="gs-field-input" placeholder="Your phone number" required autocomplete="tel">
                            </div>
                        </div>

                        <!-- 5. Password Field -->
                        <div class="gs-input-group">
                            <label for="password" class="gs-input-label">Password</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-lock"></i></span>
                                <input type="password" id="password" name="password" class="gs-field-input" placeholder="Create a password" required autocomplete="new-password">
                                <button type="button" class="gs-pwd-toggle" onclick="togglePassword('password', this.querySelector('i'))" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- 6. Confirm Password Field -->
                        <div class="gs-input-group">
                            <label for="confirm-password" class="gs-input-label">Confirm Password</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-check-square-o"></i></span>
                                <input type="password" id="confirm-password" name="password_confirmation" class="gs-field-input" placeholder="Re-enter password" required autocomplete="new-password">
                                <button type="button" class="gs-pwd-toggle" onclick="togglePassword('confirm-password', this.querySelector('i'))" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- 7. Wallet Security Password Field -->
                        <div class="gs-input-group">
                            <label for="wallet-password" class="gs-input-label">Wallet Password</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-shield"></i></span>
                                <input type="password" id="wallet-password" name="wallet-password" class="gs-field-input" placeholder="Wallet withdrawal PIN" required>
                                <button type="button" class="gs-pwd-toggle" onclick="togglePassword('wallet-password', this.querySelector('i'))" aria-label="Toggle wallet password visibility">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- 8. Reference Code Field -->
                        <div class="gs-input-group">
                            <label for="refrence-code" class="gs-input-label">Reference Code</label>
                            <div class="gs-field-wrap">
                                <span class="gs-field-icon"><i class="fa fa-ticket"></i></span>
                                <input type="text" id="refrence-code" name="refrence-code" class="gs-field-input" placeholder="Enter reference code" required>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button with RGB Sheen -->
                    <button type="submit" class="gs-auth-submit-btn mt-3">
                        <span>Create Account</span>
                        <i class="fa fa-arrow-right"></i>
                    </button>
                </form>

                <!-- Additional Switch Link -->
                <div class="gs-auth-footer-links">
                    Already have an account? <a href="{{ url('user-login') }}">Sign in</a>
                </div>
            </section>
        </div>
    </main>


    <!-- Interactive Scripts -->
    <script>
        // Password Visibility Reveal Toggle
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

        // Keep the username input sanitized client-side
        (function(){
            var u = document.getElementById('username');
            if(u){
                u.addEventListener('input', function () {
                    this.value = this.value.replace(/[^a-zA-Z0-9._]/g, '');
                });
            }
        })();
    </script>
    @include('user.layout.chat')
</body>
</html>
