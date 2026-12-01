@extends('user.layout.app-master')
@section('title', 'Membership Tiers - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $user = Auth::user();
    $currentTierName = $user->membershipLevel->level_name ?? 'Silver';
@endphp

<!-- ==========================================================================
     MEMBERSHIP APP (Matching Dashboard Visual Architecture & Blue Theme)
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
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Membership</h1>
                    <p class="gs-wallet-subgreeting">Tiers & Allocation Benefits</p>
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

        <!-- 2. Current Tier Banner -->
        <section class="gs-current-tier-banner mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="gs-tier-lead-label">Your Current Status</span>
                    <h2 class="gs-tier-lead-title">{{ $currentTierName }} Member</h2>
                </div>
                <span class="gs-tier-active-pill">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="#10B981"><circle cx="12" cy="12" r="10"></circle></svg>
                    Active
                </span>
            </div>
        </section>

        <!-- 3. Tiers Stack -->
        <section class="gs-tiers-stack mb-4">

            <!-- Silver Tier -->
            <div class="gs-tier-card {{ strtolower($currentTierName) == 'silver' ? 'gs-tier-card-active' : '' }}">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gs-tier-icon-wrap" style="background: #F1F5F9; color: #64748B;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </span>
                        <div>
                            <h3 class="gs-tier-name">Silver Tier</h3>
                            <span class="gs-tier-badge-sub">Entry Resident</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="gs-tier-rate">0.9%</span>
                        <span class="gs-tier-rate-sub">per lot</span>
                    </div>
                </div>

                <div class="gs-tier-perks">
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Daily limit: <strong>33 lots</strong></div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Standard commission yield</div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> 24/7 Concierge live support</div>
                </div>

                @if(strtolower($currentTierName) == 'silver')
                    <button class="gs-btn-tier-current" disabled>Current Active Tier</button>
                @endif
            </div>

            <!-- Gold Tier (Featured) -->
            <div class="gs-tier-card gs-tier-card-featured {{ strtolower($currentTierName) == 'gold' ? 'gs-tier-card-active' : '' }}">
                <div class="gs-featured-ribbon">RECOMMENDED</div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gs-tier-icon-wrap" style="background: #FEF3C7; color: #D97706;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </span>
                        <div>
                            <h3 class="gs-tier-name">Gold Tier</h3>
                            <span class="gs-tier-badge-sub" style="color: #D97706;">Advanced Resident</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="gs-tier-rate" style="color: #0077D4;">0.9%</span>
                        <span class="gs-tier-rate-sub">per lot</span>
                    </div>
                </div>

                <div class="gs-tier-perks">
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Daily limit: <strong>41 lots</strong></div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Priority algorithm lot queueing</div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Accelerated payout processing</div>
                </div>

                @if(strtolower($currentTierName) == 'gold')
                    <button class="gs-btn-tier-current" disabled>Current Active Tier</button>
                @else
                    <a href="{{ url('/support') }}" class="gs-btn-tier-upgrade">Upgrade to Gold Tier</a>
                @endif
            </div>

            <!-- Platinum Tier -->
            <div class="gs-tier-card {{ strtolower($currentTierName) == 'platinum' ? 'gs-tier-card-active' : '' }}">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gs-tier-icon-wrap" style="background: #EFF6FF; color: #0077D4;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="6 2 18 2 22 8 12 22 2 8 6 2"></polygon></svg>
                        </span>
                        <div>
                            <h3 class="gs-tier-name">Platinum Tier</h3>
                            <span class="gs-tier-badge-sub" style="color: #0077D4;">Executive Partner</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="gs-tier-rate" style="color: #10B981;">1.4%</span>
                        <span class="gs-tier-rate-sub">per lot</span>
                    </div>
                </div>

                <div class="gs-tier-perks">
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Daily limit: <strong>52 lots</strong></div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Maximized profit yield: <strong>1.4%</strong></div>
                    <div class="gs-perk-item"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> Dedicated personal concierge</div>
                </div>

                @if(strtolower($currentTierName) == 'platinum')
                    <button class="gs-btn-tier-current" disabled>Current Active Tier</button>
                @else
                    <a href="{{ url('/support') }}" class="gs-btn-tier-upgrade">Contact for Platinum</a>
                @endif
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

    /* Current Tier Banner */
    .gs-current-tier-banner {
        background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%);
        border-radius: 20px;
        padding: 18px 20px;
        color: #FFFFFF;
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.2);
    }

    .gs-tier-lead-label {
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.8);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .gs-tier-lead-title {
        font-size: 22px;
        font-weight: 800;
        margin: 2px 0 0;
        letter-spacing: -0.02em;
    }

    .gs-tier-active-pill {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Tiers Stack */
    .gs-tiers-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .gs-tier-card {
        background: #FFFFFF;
        border: 1px solid rgba(10, 34, 69, 0.08);
        border-radius: 20px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(10, 34, 69, 0.03);
        position: relative;
        overflow: hidden;
    }

    .gs-tier-card-featured {
        border: 2px solid #F59E0B;
        box-shadow: 0 6px 24px rgba(245, 158, 11, 0.15);
    }

    .gs-featured-ribbon {
        position: absolute;
        top: 0;
        right: 0;
        background: #F59E0B;
        color: #0A2245;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 0.06em;
        padding: 3px 14px;
        border-bottom-left-radius: 12px;
    }

    .gs-tier-icon-wrap {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gs-tier-name {
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
    }

    .gs-tier-badge-sub {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748B;
    }

    .gs-tier-rate {
        font-size: 22px;
        font-weight: 800;
        color: #0A2245;
        display: block;
        line-height: 1;
    }

    .gs-tier-rate-sub {
        font-size: 11px;
        color: #64748B;
    }

    .gs-tier-perks {
        background: #F8FAFC;
        border-radius: 12px;
        padding: 10px 12px;
        margin: 12px 0 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .gs-perk-item {
        font-size: 12px;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .gs-btn-tier-current {
        width: 100%;
        background: #F1F5F9;
        color: #64748B;
        border: none;
        border-radius: 999px;
        padding: 11px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: not-allowed;
    }

    .gs-btn-tier-upgrade {
        width: 100%;
        background: linear-gradient(135deg, #0077D4 0%, #005FA8 100%);
        color: #FFFFFF !important;
        border: none;
        border-radius: 999px;
        padding: 11px;
        font-size: 13.5px;
        font-weight: 700;
        display: block;
        text-align: center;
        text-decoration: none !important;
        box-shadow: 0 3px 12px rgba(0, 119, 212, 0.25);
        transition: all 0.2s ease;
    }

    .gs-btn-tier-upgrade:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 119, 212, 0.35);
    }
</style>

@endsection
