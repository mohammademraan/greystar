@extends('user.layout.app-master')
@section('title', 'Security Center - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Security Center</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Security</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-bottom pbottom-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if (session('pass_status'))
                        <div class="alert alert-info">{{ session('pass_status') }}</div>
                    @endif

                    <h2 class="sub-heading h5">Secure your account with Perfect</h2>
                    <h3 class="main-heading h4 mb-4">Change strong password to protect your account</h3>

                    <div class="tabs mb-3">
                        <button class="tab-button btn btn-outline-primary me-2 active" onclick="openTab('login', event)">Login Password</button>
                        <button class="tab-button btn btn-outline-secondary" onclick="openTab('wallet', event)">Wallet Password</button>
                    </div>

                    <div id="login" class="tab-content active">
                        <form method="POST" action="{{ route('change.login.password') }}">
                            @csrf
                            <label for="current-password-login" class="form-label">Current Password:</label>
                            <input type="password" id="current-password-login" name="current_password" class="form-control mb-3" required>

                            <label for="new-password-login" class="form-label">New Password:</label>
                            <input type="password" id="new-password-login" name="new_password" class="form-control mb-3" required>

                            <label for="reenter-password-login" class="form-label">Re-enter Password:</label>
                            <input type="password" id="reenter-password-login" name="new_password_confirmation" class="form-control mb-3" required>

                            <div class="submit-section">
                                <button class="submit-btn btn btn-primary">Confirm</button>
                            </div>
                        </form>
                    </div>

                    <div id="wallet" class="tab-content" style="display:none;">
                        <form method="POST" action="{{ route('change.wallet.password') }}">
                            @csrf
                            <label for="current-password-wallet" class="form-label">Current Wallet Password:</label>
                            <input type="password" id="current-password-wallet" name="current_wallet_password" class="form-control mb-3" required>

                            <label for="new-password-wallet" class="form-label">New Wallet Password:</label>
                            <input type="password" id="new-password-wallet" name="new_wallet_password" class="form-control mb-3" required>

                            <label for="reenter-password-wallet" class="form-label">Re-enter Wallet Password:</label>
                            <input type="password" id="reenter-password-wallet" name="new_wallet_password_confirmation" class="form-control mb-3" required>

                            <div class="submit-section">
                                <button class="submit-btn btn btn-primary">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function openTab(tabName, evt) {
        const contents = document.getElementsByClassName('tab-content');
        for (let i = 0; i < contents.length; i++) {
            contents[i].style.display = 'none';
            contents[i].classList.remove('active');
        }
        const buttons = document.getElementsByClassName('tab-button');
        for (let i = 0; i < buttons.length; i++) {
            buttons[i].classList.remove('active');
        }
        document.getElementById(tabName).style.display = 'block';
        document.getElementById(tabName).classList.add('active');
        if (evt && evt.currentTarget) evt.currentTarget.classList.add('active');
    }
    // default visible
    document.getElementById('login').style.display = 'block';
</script>

@include('user.layout.chat')
@endsection
