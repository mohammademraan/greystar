@extends('user.layout.app-master')
@section('title', 'Add Funds - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<!-- ==========================================================================
     RECHARGE / ADD FUNDS APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header Bar -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/dashboard') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Dashboard" title="Back to Dashboard">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Deposit</h1>
                    <p class="gs-wallet-subgreeting">Add Working Capital</p>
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

                <!-- Deposit History Icon -->
                <a href="{{ url('/recharge-history') }}" class="gs-wallet-btn-icon" aria-label="Deposit History" title="Deposit History">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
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

        <!-- 2. Account Balance Hero Card -->
        <section class="gs-deposit-balance-card mb-4">
            <div class="gs-dep-bg-overlay"></div>
            <div class="gs-dep-card-content">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="gs-dep-card-label">Current Working Capital</span>
                    <span class="gs-dep-partner-chip">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="#10B981"><circle cx="12" cy="12" r="10"></circle></svg>
                        {{ Auth::user()->name ?? 'Resident' }}
                    </span>
                </div>
                <div class="gs-dep-card-balance">
                    <span class="gs-dep-currency">$</span>
                    <span class="gs-dep-amount">{{ number_format($totalBalance, 2) }}</span>
                </div>
                <p class="gs-dep-card-hint mb-0">Total liquid balance available for property lot allocation.</p>
            </div>
        </section>

        <!-- 3. Deposit Configuration Form -->
        <section class="gs-deposit-form-card mb-4">
            <div class="gs-section-header mb-3">
                <h2 class="gs-section-title" style="font-size: 16px;">Select Deposit Amount</h2>
                <span class="gs-section-link">US Dollars ($)</span>
            </div>

            <!-- Preset Amount Pills Grid -->
            <div class="gs-preset-grid mb-3">
                @php
                    $presets = [50, 100, 200, 1000, 3000, 5000];
                @endphp
                @foreach ($presets as $val)
                    <button type="button" class="gs-preset-btn" onclick="selectPreset({{ $val }}, this)">
                        ${{ number_format($val) }}
                    </button>
                @endforeach
            </div>

            <!-- Custom / Selected Amount Field -->
            <div class="gs-form-group mb-4">
                <label for="displayAmount" class="gs-input-label">Deposit Amount ($)</label>
                <div class="gs-input-with-symbol">
                    <span class="gs-currency-symbol">$</span>
                    <input type="number" id="displayAmount" class="gs-amount-input" placeholder="Enter custom amount" oninput="handleCustomAmount(this.value)">
                </div>
            </div>

            <!-- Concierge Instruction Notice -->
            <div class="gs-deposit-notice mb-4">
                <div class="gs-notice-icon">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0077D4" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div class="gs-notice-body">
                    <strong class="d-block text-dark small mb-1">Encrypted Concierge Transfer</strong>
                    <span class="text-muted small">Deposits are verified manually via dedicated support channels to safeguard your transactions and credit your account promptly.</span>
                </div>
            </div>

            <!-- Action Button -->
            <form action="{{ url('/support') }}" method="GET">
                <input type="hidden" name="amount" id="inputAmount">
                <button type="submit" class="gs-btn-deposit-submit">
                    <span>Contact Concierge to Add Funds</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </form>
        </section>

        <!-- 4. Quick Link to Deposit History -->
        <div class="text-center">
            <a href="{{ url('/recharge-history') }}" class="gs-link-history">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="12 8 12 12 14 14"></polyline><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"></path></svg>
                <span>View Past Deposit History</span>
            </a>
        </div>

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

    /* Balance Hero Card */
    .gs-deposit-balance-card {
        background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.2);
        padding: 20px 20px 22px;
        color: #FFFFFF;
    }

    .gs-dep-bg-overlay {
        position: absolute;
        top: -30px;
        right: -30px;
        width: 140px;
        height: 140px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .gs-dep-card-content {
        position: relative;
        z-index: 2;
    }

    .gs-dep-card-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.85);
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .gs-dep-partner-chip {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .gs-dep-card-balance {
        display: flex;
        align-items: baseline;
        gap: 4px;
        margin: 6px 0 4px;
    }

    .gs-dep-currency {
        font-size: 24px;
        font-weight: 700;
        opacity: 0.9;
    }

    .gs-dep-amount {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .gs-dep-card-hint {
        font-size: 11.5px;
        color: rgba(255, 255, 255, 0.75);
    }

    /* Deposit Form Card */
    .gs-deposit-form-card {
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 16px rgba(10, 34, 69, 0.04);
        padding: 20px;
    }

    .gs-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-section-title {
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
    }

    .gs-section-link {
        font-size: 12px;
        color: #64748B;
        font-weight: 600;
    }

    /* Presets Grid */
    .gs-preset-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .gs-preset-btn {
        background: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 14px;
        padding: 12px 6px;
        font-size: 14.5px;
        font-weight: 800;
        color: #0A2245;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .gs-preset-btn:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
        color: #0077D4;
    }

    .gs-preset-btn.active {
        background: #0077D4;
        border-color: #0077D4;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(0, 119, 212, 0.25);
    }

    /* Input Field */
    .gs-input-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0A2245;
        margin-bottom: 6px;
        display: block;
    }

    .gs-input-with-symbol {
        position: relative;
        display: flex;
        align-items: center;
    }

    .gs-currency-symbol {
        position: absolute;
        left: 14px;
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
    }

    .gs-amount-input {
        width: 100%;
        padding: 13px 14px 13px 32px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
        background: #F8FAFC;
        box-sizing: border-box;
        transition: border-color 0.2s, background 0.2s;
    }

    .gs-amount-input:focus {
        border-color: #0077D4;
        background: #FFFFFF;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 119, 212, 0.12);
    }

    /* Notice Box */
    .gs-deposit-notice {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 14px;
        padding: 12px 14px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .gs-notice-icon {
        flex-shrink: 0;
        margin-top: 2px;
    }

    .gs-btn-deposit-submit {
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

    .gs-btn-deposit-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.4);
    }

    .gs-link-history {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #0077D4 !important;
        text-decoration: none !important;
        transition: opacity 0.2s;
    }

    .gs-link-history:hover {
        opacity: 0.8;
    }
</style>

<script>
    function selectPreset(val, btnElement) {
        document.getElementById('displayAmount').value = val;
        document.getElementById('inputAmount').value = val;

        document.querySelectorAll('.gs-preset-btn').forEach(function(btn) {
            btn.classList.remove('active');
        });
        if (btnElement) {
            btnElement.classList.add('active');
        }
    }

    function handleCustomAmount(val) {
        document.getElementById('inputAmount').value = val;
        document.querySelectorAll('.gs-preset-btn').forEach(function(btn) {
            btn.classList.remove('active');
        });
    }
</script>

@endsection
