@extends('user.layout.app-master')
@section('title', 'Security Center - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<!-- ==========================================================================
     SECURITY CENTER APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header Bar -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/profile') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Profile" title="Back to Profile">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Security</h1>
                    <p class="gs-wallet-subgreeting">Credentials & Protection</p>
                </div>
            </div>

            <div class="gs-wallet-header-actions">
                <!-- Support Link Button -->
                <a href="{{ url('/support') }}" class="gs-wallet-btn-icon" aria-label="Customer Support" title="Customer Support">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                    </svg>
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('pass_status'))
            <div class="gs-modern-toast gs-toast-success alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Success</div>
                        <div class="gs-toast-msg">{{ session('pass_status') }}</div>
                    </div>
                    <button type="button" class="gs-toast-close" data-bs-dismiss="alert" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="gs-modern-toast gs-toast-danger alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Input Error</div>
                        <div class="gs-toast-msg">
                            @foreach ($errors->all() as $error)
                                <div>&bull; {{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="gs-toast-close" data-bs-dismiss="alert" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- 2. Security Shield Card -->
        <section class="gs-security-hero mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="gs-sec-icon-wrap">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#FFFFFF" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div>
                    <h3 class="gs-sec-title">Two-Layer Protection</h3>
                    <p class="gs-sec-desc mb-0">Manage your portal sign-in credentials and dedicated transaction withdrawal password.</p>
                </div>
            </div>
        </section>

        <!-- 3. Password Management Card with Tab Navigation -->
        <section class="gs-security-form-card mb-4">
            <div class="gs-tab-pills mb-4">
                <button type="button" class="gs-tab-pill active" id="tabBtnLogin" onclick="switchSecurityTab('login')">Login Password</button>
                <button type="button" class="gs-tab-pill" id="tabBtnWallet" onclick="switchSecurityTab('wallet')">Wallet Password</button>
            </div>

            <!-- Form 1: Login Password -->
            <div id="tabContentLogin" class="gs-security-tab active">
                <form method="POST" action="{{ route('change.login.password') }}">
                    @csrf
                    <div class="gs-form-group mb-3">
                        <label for="current-password-login" class="gs-input-label">Current Login Password</label>
                        <input type="password" id="current-password-login" name="current_password" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <div class="gs-form-group mb-3">
                        <label for="new-password-login" class="gs-input-label">New Login Password</label>
                        <input type="password" id="new-password-login" name="new_password" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <div class="gs-form-group mb-4">
                        <label for="reenter-password-login" class="gs-input-label">Confirm New Password</label>
                        <input type="password" id="reenter-password-login" name="new_password_confirmation" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="gs-btn-sec-submit">
                        <span>Update Login Password</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </form>
            </div>

            <!-- Form 2: Wallet Password -->
            <div id="tabContentWallet" class="gs-security-tab" style="display: none;">
                <form method="POST" action="{{ route('change.wallet.password') }}">
                    @csrf
                    <div class="gs-form-group mb-3">
                        <label for="current-password-wallet" class="gs-input-label">Current Wallet Password</label>
                        <input type="password" id="current-password-wallet" name="current_wallet_password" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <div class="gs-form-group mb-3">
                        <label for="new-password-wallet" class="gs-input-label">New Wallet Password</label>
                        <input type="password" id="new-password-wallet" name="new_wallet_password" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <div class="gs-form-group mb-4">
                        <label for="reenter-password-wallet" class="gs-input-label">Confirm Wallet Password</label>
                        <input type="password" id="reenter-password-wallet" name="new_wallet_password_confirmation" class="gs-password-input" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="gs-btn-sec-submit">
                        <span>Update Wallet Password</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </form>
            </div>
        </section>

    </div>
</div>

<!-- ==========================================================================
     SCOPED STYLES: Matching Dashboard Styling & Mobile Wallet App Experience
     ========================================================================== -->
<style>
    /* Full page background */
    body.wallet-dashboard-body {
        background-color: #F8FAFC !important;
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        color: #111827;
        margin: 0;
        padding: 0;
        padding-bottom: 116px !important;
    }

    body.wallet-dashboard-body .gs-footer,
    body.wallet-dashboard-body footer:not(.gs-portal-minimal-footer) {
        display: none !important;
    }

    .gs-wallet-app-wrapper {
        min-height: 100vh;
        background: #F8FAFC;
        padding: 16px 14px 20px;
        box-sizing: border-box;
    }

    .gs-wallet-app-container {
        max-width: 440px;
        margin: 0 auto;
        position: relative;
    }

    /* Top Header */
    .gs-wallet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 4px 16px;
    }

    .gs-wallet-user-info {
        display: flex;
        flex-direction: column;
    }

    .gs-wallet-greeting {
        font-size: 21px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .gs-wallet-subgreeting {
        font-size: 12px;
        color: #64748B;
        margin: 2px 0 0;
        font-weight: 500;
    }

    .gs-wallet-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gs-wallet-btn-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #0A2245;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);
        transition: all 0.2s ease;
        cursor: pointer;
        padding: 0;
    }

    .gs-wallet-btn-icon:hover {
        background: #F1F5F9;
        color: #0077D4;
        transform: translateY(-1px);
    }

    /* Alerts */
    .gs-app-alert {
        border-radius: 16px;
        border: none;
        padding: 12px 14px;
        margin-bottom: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    .gs-alert-success { background: #ECFDF5; color: #065F46; }
    .gs-alert-danger { background: #FEF2F2; color: #991B1B; }

    /* Security Hero Card */
    .gs-security-hero {
        background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%);
        border-radius: 22px;
        padding: 18px 20px;
        color: #FFFFFF;
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.2);
    }

    .gs-sec-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gs-sec-title {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .gs-sec-desc {
        font-size: 11.5px;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.4;
    }

    /* Form Card */
    .gs-security-form-card {
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 16px rgba(10, 34, 69, 0.04);
        padding: 20px;
    }

    /* Tab Pills */
    .gs-tab-pills {
        display: flex;
        background: #F1F5F9;
        border-radius: 999px;
        padding: 4px;
        gap: 4px;
    }

    .gs-tab-pill {
        flex: 1;
        border: none;
        background: transparent;
        padding: 9px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        color: #64748B;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .gs-tab-pill.active {
        background: #FFFFFF;
        color: #0A2245;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .gs-input-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0A2245;
        margin-bottom: 6px;
        display: block;
    }

    .gs-password-input {
        width: 100%;
        padding: 13px 14px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        font-size: 14px;
        color: #0A2245;
        background: #F8FAFC;
        box-sizing: border-box;
        transition: border-color 0.2s, background 0.2s;
    }

    .gs-password-input:focus {
        border-color: #0077D4;
        background: #FFFFFF;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 119, 212, 0.12);
    }

    .gs-btn-sec-submit {
        width: 100%;
        background: linear-gradient(135deg, #0077D4 0%, #005FA8 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 999px;
        padding: 14px 20px;
        font-size: 15px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(0, 119, 212, 0.3);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .gs-btn-sec-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.4);
    }
</style>

<script>
    function switchSecurityTab(tab) {
        var loginTab = document.getElementById('tabContentLogin');
        var walletTab = document.getElementById('tabContentWallet');
        var btnLogin = document.getElementById('tabBtnLogin');
        var btnWallet = document.getElementById('tabBtnWallet');

        if (tab === 'login') {
            loginTab.style.display = 'block';
            walletTab.style.display = 'none';
            btnLogin.classList.add('active');
            btnWallet.classList.remove('active');
        } else {
            loginTab.style.display = 'none';
            walletTab.style.display = 'block';
            btnLogin.classList.remove('active');
            btnWallet.classList.add('active');
        }
    }
</script>

@endsection
