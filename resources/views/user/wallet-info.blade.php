@extends('user.layout.app-master')
@section('title', 'Wallet Information - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $hasWallet = !empty($wallet);
    $valletAddress = old('vallet-address', optional($wallet)->vallet_address);
    $phoneNumber = old('phone-number', optional($wallet)->phone);
    $selectedCurrency = old('currency', optional($wallet)->type);
    $selectedBlockchain = old('blockchain', optional($wallet)->blockchain);
@endphp

<!-- ==========================================================================
     WALLET BINDING APP (Matching Dashboard Visual Architecture & Blue Theme)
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
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Bind Wallet</h1>
                    <p class="gs-wallet-subgreeting">Withdrawal Destination Account</p>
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
        @if (session('error'))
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
                        <div class="gs-toast-kicker">Attention</div>
                        <div class="gs-toast-msg">{{ session('error') }}</div>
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

        @if (session('success'))
            <div class="gs-modern-toast gs-toast-success alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Success</div>
                        <div class="gs-toast-msg">{{ session('success') }}</div>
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
            <div class="alert gs-app-alert gs-alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex flex-column gap-1">
                    @foreach ($errors->all() as $error)
                        <div class="small fw-semibold">&bull; {{ $error }}</div>
                    @endforeach
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- 2. Wallet Status Hero Card -->
        <section class="gs-wallet-status-hero mb-4">
            <div class="gs-wsh-content">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="gs-wsh-label">Account Security</span>
                    @if($hasWallet)
                        <span class="gs-wsh-badge gs-badge-bound">
                            <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Bound & Protected
                        </span>
                    @else
                        <span class="gs-wsh-badge gs-badge-unbound">Action Required</span>
                    @endif
                </div>

                <div class="gs-wsh-address-box">
                    @if($hasWallet)
                        <span class="gs-wsh-addr-text">{{ Str::limit($valletAddress, 30) }}</span>
                        <span class="gs-wsh-protocol">{{ $selectedBlockchain ?? 'ERC20' }} &bull; {{ $selectedCurrency ?? 'USDT' }}</span>
                    @else
                        <span class="gs-wsh-addr-text">No Wallet Bound Yet</span>
                        <span class="gs-wsh-protocol">Provide your address below to unlock automated payouts</span>
                    @endif
                </div>
            </div>
        </section>

        <!-- 3. Wallet Configuration Form -->
        @if($walletBindingBlocked && !$hasWallet)
            <section class="gs-wallet-form-card mb-4">
                <div class="gs-locked-notice mb-0">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#B91C1C" stroke-width="2.2" class="flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <div class="small text-muted">
                        Wallet binding is disabled while your account and wallet statuses are both deactivated. Please contact <a href="{{ url('/support') }}" class="text-primary fw-bold text-decoration-none">Concierge Support</a>.
                    </div>
                </div>
            </section>
        @else
        <section class="gs-wallet-form-card mb-4">
            @if($hasWallet)
                <div class="gs-locked-notice mb-4">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0077D4" stroke-width="2.2" class="flex-shrink-0"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <div class="small text-muted">
                        Your withdrawal wallet is locked to protect your assets. To modify your bound address or network protocol, please contact <a href="{{ url('/support') }}" class="text-primary fw-bold text-decoration-none">Concierge Support</a>.
                    </div>
                </div>
            @endif

            <form action="{{ route('wallet-information.save', [], false) }}" method="POST">
                @csrf

                <!-- Wallet Address -->
                <div class="gs-form-group mb-3">
                    <label for="vallet-address" class="gs-input-label">Public Wallet Address</label>
                    <input
                        type="text"
                        id="vallet-address"
                        name="vallet-address"
                        value="{{ $valletAddress }}"
                        placeholder="Enter 0x... or TRC20 address"
                        class="gs-text-input font-monospace"
                        @if($hasWallet) disabled aria-disabled="true" @endif
                        required
                    >
                </div>

                <!-- Phone Number -->
                <div class="gs-form-group mb-3">
                    <label for="phone-number" class="gs-input-label">Contact Telephone Number</label>
                    <input
                        type="tel"
                        id="phone-number"
                        name="phone-number"
                        value="{{ $phoneNumber }}"
                        placeholder="+1 (555) 000-0000"
                        class="gs-text-input"
                        @if($hasWallet) disabled aria-disabled="true" @endif
                        required
                    >
                </div>

                <!-- Currency & Network (2 Columns) -->
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label for="currency" class="gs-input-label">Currency</label>
                        <select id="currency" name="currency" class="gs-select-input" @if($hasWallet) disabled aria-disabled="true" @endif required>
                            <option value="">Choose</option>
                            <option value="USDT" {{ $selectedCurrency == 'USDT' ? 'selected' : '' }}>USDT</option>
                            <option value="USDC" {{ $selectedCurrency == 'USDC' ? 'selected' : '' }}>USDC</option>
                            <option value="ETH" {{ $selectedCurrency == 'ETH' ? 'selected' : '' }}>ETH</option>
                            <option value="BTC" {{ $selectedCurrency == 'BTC' ? 'selected' : '' }}>BTC</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="blockchain" class="gs-input-label">Network</label>
                        <select id="blockchain" name="blockchain" class="gs-select-input" @if($hasWallet) disabled aria-disabled="true" @endif required>
                            <option value="">Choose</option>
                            <option value="ERC20" {{ $selectedBlockchain == 'ERC20' ? 'selected' : '' }}>ERC20</option>
                            <option value="TRC20" {{ $selectedBlockchain == 'TRC20' ? 'selected' : '' }}>TRC20</option>
                            <option value="USDT" {{ $selectedBlockchain == 'USDT' ? 'selected' : '' }}>USDT</option>
                            <option value="USDC" {{ $selectedBlockchain == 'USDC' ? 'selected' : '' }}>USDC</option>
                            <option value="BTC" {{ $selectedBlockchain == 'BTC' ? 'selected' : '' }}>BTC</option>
                            <option value="Aptos" {{ $selectedBlockchain == 'Aptos' ? 'selected' : '' }}>Aptos</option>
                        </select>
                    </div>
                </div>

                <!-- Action Button -->
                @if(!$hasWallet)
                    <button type="submit" class="gs-btn-wallet-submit">
                        <span>Save & Bind Wallet</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                @else
                    <a href="{{ url('/support') }}" class="gs-btn-wallet-support">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                        <span>Contact Concierge to Update</span>
                    </a>
                @endif
            </form>
        </section>
        @endif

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

    /* Wallet Hero */
    .gs-wallet-status-hero {
        background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%);
        border-radius: 22px;
        padding: 20px;
        color: #FFFFFF;
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.2);
    }

    .gs-wsh-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgba(255, 255, 255, 0.85);
    }

    .gs-wsh-badge {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .gs-badge-bound {
        background: rgba(16, 185, 129, 0.25);
        color: #6EE7B7;
        border: 1px solid rgba(16, 185, 129, 0.4);
    }
    .gs-badge-unbound {
        background: rgba(245, 158, 11, 0.25);
        color: #FDE68A;
        border: 1px solid rgba(245, 158, 11, 0.4);
    }

    .gs-wsh-address-box {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .gs-wsh-addr-text {
        font-family: monospace;
        font-size: 15px;
        font-weight: 700;
        word-break: break-all;
    }

    .gs-wsh-protocol {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
    }

    /* Form Card */
    .gs-wallet-form-card {
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 16px rgba(10, 34, 69, 0.04);
        padding: 20px;
    }

    .gs-locked-notice {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 14px;
        padding: 12px 14px;
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .gs-input-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0A2245;
        margin-bottom: 6px;
        display: block;
    }

    .gs-text-input {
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
    .gs-text-input:focus {
        border-color: #0077D4;
        background: #FFFFFF;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 119, 212, 0.12);
    }
    .gs-text-input:disabled {
        background: #F1F5F9;
        color: #64748B;
        cursor: not-allowed;
    }

    .gs-select-input {
        width: 100%;
        padding: 13px 14px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        font-size: 14px;
        font-weight: 600;
        color: #0A2245;
        background: #F8FAFC;
        box-sizing: border-box;
    }
    .gs-select-input:disabled {
        background: #F1F5F9;
        color: #64748B;
        cursor: not-allowed;
    }

    .gs-btn-wallet-submit {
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
    .gs-btn-wallet-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.4);
    }

    .gs-btn-wallet-support {
        width: 100%;
        background: #F1F5F9;
        color: #0A2245 !important;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 14px 20px;
        font-size: 14.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .gs-btn-wallet-support:hover {
        background: #E2E8F0;
        color: #0077D4 !important;
    }
</style>

@endsection
