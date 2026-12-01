@extends('user.layout.app-master')
@section('title', 'Redemption History - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<!-- ==========================================================================
     REDEMPTION HISTORY APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header Bar -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/redemption') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Withdraw" title="Back to Withdraw">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Withdrawal History</h1>
                    <p class="gs-wallet-subgreeting">Payout & Redemption Ledger</p>
                </div>
            </div>

            <div class="gs-wallet-header-actions">
                <a href="{{ url('/redemption') }}" class="gs-btn-header-cta" title="New Withdrawal">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.8"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    <span>Withdraw</span>
                </a>
            </div>
        </header>

        <!-- 2. Withdrawal History List -->
        <section class="gs-tx-list-section">
            @if(isset($redemptionHistory) && $redemptionHistory->count() > 0)
                <div class="gs-tx-cards-stack">
                    @foreach($redemptionHistory as $index => $redemption)
                        <div class="gs-tx-card">
                            <div class="gs-tx-card-left">
                                <div class="gs-tx-icon-wrap gs-tx-icon-wd">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <polyline points="19 12 12 19 5 12"></polyline>
                                    </svg>
                                </div>
                                <div class="gs-tx-info">
                                    <div class="d-flex align-items-center gap-2">
                                        <h4 class="gs-tx-title">Wallet Payout</h4>
                                        <span class="gs-tx-id-badge">#WD-{{ $redemption->id }}</span>
                                    </div>
                                    <span class="gs-tx-date">{{ $redemption->created_at->format('M d, Y &bull; h:i A') }}</span>
                                    <div class="gs-dest-wallet-pill mt-1">
                                        <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12V8H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h12v4"></path><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"></path></svg>
                                        <span>{{ Str::limit($redemption->vallet_address, 22) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="gs-tx-card-right">
                                <span class="gs-tx-amount gs-tx-negative">-${{ number_format($redemption->amount, 2) }}</span>
                                <span class="gs-status-badge gs-status-completed">
                                    <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Settled
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="gs-history-empty-card">
                    <div class="gs-history-empty-icon">
                        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#94A3B8" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="8" y1="9" x2="16" y2="9"></line><line x1="8" y1="13" x2="14" y2="13"></line></svg>
                    </div>
                    <h4 class="gs-history-empty-title">No Withdrawal Records</h4>
                    <p class="gs-history-empty-desc">You have not requested any balance redemptions yet.</p>
                    <a href="{{ url('/redemption') }}" class="gs-btn-empty-action">
                        <span>Request Withdrawal</span>
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </a>
                </div>
            @endif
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

    .gs-btn-header-cta {
        background: #0077D4;
        color: #FFFFFF !important;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(0, 119, 212, 0.25);
        transition: all 0.15s ease;
    }
    .gs-btn-header-cta:hover {
        background: #005FA8;
        transform: translateY(-1px);
    }

    /* Transaction Cards */
    .gs-tx-cards-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .gs-tx-card {
        background: #FFFFFF;
        border: 1px solid rgba(10, 34, 69, 0.08);
        border-radius: 18px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.03);
        transition: all 0.15s ease;
    }

    .gs-tx-card:hover {
        border-color: #93C5FD;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(0, 119, 212, 0.06);
    }

    .gs-tx-card-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .gs-tx-icon-wrap {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gs-tx-icon-wd {
        background: #EFF6FF;
        color: #0077D4;
    }

    .gs-tx-info {
        display: flex;
        flex-direction: column;
    }

    .gs-tx-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        letter-spacing: -0.01em;
    }

    .gs-tx-id-badge {
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        font-family: monospace;
        background: #F1F5F9;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .gs-tx-date {
        font-size: 12px;
        color: #64748B;
        margin-top: 2px;
    }

    .gs-dest-wallet-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        padding: 2px 7px;
        border-radius: 6px;
        font-family: monospace;
        font-size: 10.5px;
        color: #475569;
        max-width: fit-content;
    }

    .gs-tx-card-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }

    .gs-tx-amount {
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -0.01em;
    }

    .gs-tx-negative {
        color: #0A2245;
    }

    .gs-status-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .gs-status-completed {
        background: #DCFCE7;
        color: #166534;
    }

    /* Empty Card */
    .gs-history-empty-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px dashed #CBD5E1;
        padding: 36px 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.02);
    }

    .gs-history-empty-icon {
        margin-bottom: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gs-history-empty-title {
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
        margin: 0 0 6px;
    }

    .gs-history-empty-desc {
        font-size: 12.5px;
        color: #64748B;
        max-width: 280px;
        margin: 0 auto 16px;
        line-height: 1.5;
    }

    .gs-btn-empty-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #0077D4;
        color: #FFFFFF !important;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 999px;
        text-decoration: none !important;
        box-shadow: 0 3px 10px rgba(0, 119, 212, 0.25);
        transition: all 0.2s ease;
    }

    .gs-btn-empty-action:hover {
        background: #005FA8;
        transform: translateY(-1px);
    }
</style>

@endsection
