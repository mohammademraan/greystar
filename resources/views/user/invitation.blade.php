@extends('user.layout.app-master')
@section('title', 'Invitation - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<!-- ==========================================================================
     INVITATION / REFERRAL APP (Matching Dashboard Visual Architecture & Blue Theme)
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
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Invitation</h1>
                    <p class="gs-wallet-subgreeting">Refer Partners & Earn Yield</p>
                </div>
            </div>

            <div class="gs-wallet-header-actions">
                <a href="{{ url('/support') }}" class="gs-wallet-btn-icon" aria-label="Customer Support" title="Customer Support">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                    </svg>
                </a>
            </div>
        </header>

        <!-- 2. QR Showcase Card -->
        <section class="gs-invite-showcase-card mb-4 text-center">
            <span class="gs-invite-chip mb-3">EXCLUSIVE PARTNER REFERRAL</span>
            <h2 class="gs-invite-heading">Invite &amp; Earn Together</h2>
            <p class="gs-invite-desc">Share your personal referral QR or code to onboard residents and unlock ongoing community commission bonuses.</p>

            <div class="gs-invite-qr-wrap mb-3">
                <img src="{{ asset('images/scan.png') }}" alt="QR Code" class="img-fluid" onerror="this.onerror=null; this.src='https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(url('/user-registeration?ref=' . $invitationCode)) }}';">
            </div>

            <div class="gs-invite-code-box mb-4">
                <span class="gs-invite-code-label">Your Referral Code</span>
                <span id="invitation-code" class="gs-invite-code-text">{{ $invitationCode }}</span>
            </div>

            <button type="button" class="gs-btn-invite-copy" onclick="copyCode()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                <span>Copy Invitation Code</span>
            </button>
        </section>

        <!-- 3. How It Works Steps -->
        <section class="gs-invite-steps-card">
            <h3 class="gs-steps-title mb-3">How Referral Rewards Work</h3>
            <div class="gs-steps-list">
                <div class="gs-step-item">
                    <span class="gs-step-num">1</span>
                    <div>
                        <strong class="d-block text-dark small">Share Your Link or Code</strong>
                        <span class="text-muted small">Send your code or registration link to your partners.</span>
                    </div>
                </div>
                <div class="gs-step-item">
                    <span class="gs-step-num">2</span>
                    <div>
                        <strong class="d-block text-dark small">Partner Signs Up &amp; Optimizes</strong>
                        <span class="text-muted small">They complete their first property lot evaluation.</span>
                    </div>
                </div>
                <div class="gs-step-item">
                    <span class="gs-step-num">3</span>
                    <div>
                        <strong class="d-block text-dark small">Earn Commission Yield</strong>
                        <span class="text-muted small">Earn automatic commission credits credited straight to your balance.</span>
                    </div>
                </div>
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

    /* Showcase Card */
    .gs-invite-showcase-card {
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 16px rgba(10, 34, 69, 0.04);
        padding: 24px 20px;
    }

    .gs-invite-chip {
        display: inline-block;
        background: rgba(0, 119, 212, 0.08);
        color: #0077D4;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        padding: 4px 12px;
        border-radius: 999px;
    }

    .gs-invite-heading {
        font-size: 20px;
        font-weight: 800;
        color: #0A2245;
        margin: 0 0 6px;
    }

    .gs-invite-desc {
        font-size: 12.5px;
        color: #64748B;
        margin: 0 auto 16px;
        max-width: 310px;
        line-height: 1.5;
    }

    .gs-invite-qr-wrap {
        display: inline-block;
        padding: 10px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(10, 34, 69, 0.04);
    }

    .gs-invite-qr-wrap img {
        max-width: 160px;
        height: auto;
        border-radius: 8px;
    }

    .gs-invite-code-box {
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
        border-radius: 14px;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .gs-invite-code-label {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .gs-invite-code-text {
        font-family: monospace;
        font-size: 26px;
        font-weight: 900;
        color: #0077D4;
        letter-spacing: 0.15em;
    }

    .gs-btn-invite-copy {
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

    .gs-btn-invite-copy:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.4);
    }

    /* Steps Card */
    .gs-invite-steps-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.03);
    }

    .gs-steps-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
    }

    .gs-steps-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .gs-step-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .gs-step-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #EFF6FF;
        color: #0077D4;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

<script>
    function copyCode() {
        const code = document.getElementById('invitation-code');
        const text = code.innerText.trim();
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Invitation code copied to clipboard!');
            });
        } else {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            alert('Invitation code copied to clipboard!');
        }
    }
</script>

@endsection
