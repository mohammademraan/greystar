@extends('user.layout.app-master')
@section('title', 'Properties Optimization - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $userName = Auth::user()->name ?? 'Partner';
    $membership = $userData['membership_level'] ?? null;
    $orderLimit = $membership->order_limit ?? 33;
    $todayOrders = $userData['total_today_orders'] ?? 0;
    $progressPercent = min(100, round(($todayOrders / max(1, $orderLimit)) * 100));
    $isNegative = isset($userData['overpriced_amount']) && $userData['overpriced_amount'] > 0;
    $tierName = $membership->level_name ?? 'Silver';
    $commissionRate = (float)($membership->commission ?? 0.9);

    // Balance formatting matching the Dashboard formula
    $balanceValue = $isNegative ? $userData['overpriced_amount'] : ($userData['total_funds'] ?? 0);
    $balancePrefix = $isNegative ? '-$' : '$';
    $balanceFormatted = number_format(abs($balanceValue), 2);

    // Retrieve active places from OrderList table with confirmed images
    $places = isset($orderPlaces) && $orderPlaces->count() > 0
        ? $orderPlaces
        : \App\Models\OrderList::whereIn('status', ['active', 'Active'])->whereNotNull('image')->take(6)->get();
@endphp

<!-- ==========================================================================
     DATA OPTIMIZATION APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header: Back Button + Title + Support & Profile Icon Buttons -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/dashboard') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Dashboard" title="Back to Dashboard">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Properties Optimization</h1>
                    <p class="gs-wallet-subgreeting">Algorithm Allocation Queue</p>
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

                <!-- User Profile Link Button -->
                <a href="{{ url('/profile') }}" class="gs-wallet-btn-icon" aria-label="User Profile" title="View Profile">
                    @include('user.layout.profile-photo-icon', ['size' => 21, 'stroke' => 2.2])
                </a>
            </div>
        </header>

        <!-- Flash / Status Alerts -->
        @if (session('order_message'))
            <div class="gs-modern-toast gs-toast-info alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">System Notice</div>
                        <div class="gs-toast-msg">{{ session('order_message') }}</div>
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

        @if (session('order_success_message'))
            <div class="gs-modern-toast gs-toast-success alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Order Confirmed</div>
                        <div class="gs-toast-msg">{{ session('order_success_message') }}</div>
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

        @if (session('account_message'))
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
                        <div class="gs-toast-msg">{{ session('account_message') }}</div>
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

        @if ($isNegative)
            <div class="gs-modern-toast gs-toast-warning alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Action Required</div>
                        <div class="gs-toast-msg">
                            Allocation Margin: <strong>${{ number_format($userData['overpriced_amount'], 2) }}</strong> required to proceed.
                        </div>
                    </div>
                    <a href="{{ url('/support') }}" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%); color: #FFFFFF; font-size: 11.5px; font-weight: 800; padding: 8px 14px; border-radius: 12px; text-decoration: none; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; box-shadow: 0 4px 10px rgba(217, 119, 6, 0.25);">
                        Top Up &rarr;
                    </a>
                </div>
            </div>
        @endif

        <!-- 2. Featured Working Capital & Primary Allocation Command Card -->
        <section class="gs-wallet-card" aria-label="Working Capital Console">
            <div class="gs-wallet-card-upper">
                <div class="gs-wallet-card-left">
                    <div class="gs-wallet-balance-label">
                        <span>Working Capital</span>
                        <span class="gs-opt-live-badge">
                            <span class="gs-live-pulse-dot"></span> Live Queue
                        </span>
                    </div>

                    <!-- Balance Amount -->
                    <div class="gs-wallet-amount-row">
                        <span class="gs-currency {{ $isNegative ? 'text-danger' : '' }}">{{ $balancePrefix }}</span>
                        <span class="gs-amount-val {{ $isNegative ? 'text-danger' : '' }}" id="gsAmountDisplay">{{ $balanceFormatted }}</span>
                    </div>

                    <!-- Tier / Rate Badge -->
                    <div class="gs-wallet-trend-badge">
                        <span class="gs-trend-icon">✦</span>
                        <span class="gs-trend-text">{{ $tierName }} Tier &bull; {{ $commissionRate }}% Guaranteed Yield</span>
                    </div>
                </div>

                <!-- 3D Graphic & Quick Deposit Link -->
                <div class="gs-wallet-card-right">
                    <a href="{{ url('/recharge') }}" class="gs-wallet-qr-hotspot" aria-label="Deposit Funds" title="Deposit Funds"></a>
                    <div class="gs-wallet-3d-graphic">
                        <img src="{{ asset('assets/images/wallet/card_wallet_side_blue.png') }}" alt="Wallet" class="gs-wallet-3d-img">
                    </div>
                </div>
            </div>

            <!-- Lower Action Bar: Primary Allocation Command Button -->
            <div class="gs-wallet-card-action-bar">
                @if ($isNegative)
                    <a href="{{ url('/support') }}" class="gs-btn-start-optimization gs-btn-opt-warning" title="Contact Concierge">
                        <span>Contact Concierge to Top Up (${{ number_format($userData['overpriced_amount'], 2) }})</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                @elseif ($todayOrders >= $orderLimit)
                    <button class="gs-btn-start-optimization gs-btn-opt-disabled" disabled title="Daily Allocation Completed">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Daily Allocation Completed ({{ $todayOrders }}/{{ $orderLimit }} Lots)</span>
                    </button>
                @else
                    <a href="{{ route('generate.order') }}" class="gs-btn-start-optimization" title="Property Optimization">
                        <span>Property Optimization</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                        </svg>
                    </a>
                @endif
            </div>
        </section>

        <!-- 3. Performance Metrics Grid (2x2 Matching Cards) -->
        <section class="gs-wallet-section">
            <div class="gs-section-header">
                <h2 class="gs-section-title">Allocation Cockpit</h2>
                <span class="gs-section-link">Verified Partner &bull; {{ $userName }}</span>
            </div>

            <div class="gs-opt-metrics-grid">
                <!-- Stat 1: Today's Earnings -->
                <div class="gs-opt-stat-card">
                    <div class="gs-opt-stat-header">
                        <span class="gs-opt-stat-label">Today's Earnings</span>
                        <span class="gs-opt-badge gs-badge-mint">+{{ $commissionRate }}%</span>
                    </div>
                    <div class="gs-opt-stat-value text-success">
                        +${{ number_format($userData['today_commission'] ?? 0, 2) }}
                    </div>
                    <div class="gs-opt-stat-footer">
                        <span>Commission settled</span>
                        <span class="text-success fw-bold">&bull; Instant</span>
                    </div>
                </div>

                <!-- Stat 2: Daily Quota -->
                <div class="gs-opt-stat-card">
                    <div class="gs-opt-stat-header">
                        <span class="gs-opt-stat-label">Daily Quota</span>
                        <span class="gs-opt-badge gs-badge-blue">{{ $progressPercent }}% Done</span>
                    </div>
                    <div class="gs-opt-stat-value">
                        {{ $todayOrders }} <span class="gs-stat-sub">/ {{ $orderLimit }} Lots</span>
                    </div>
                    <div class="gs-opt-stat-progress">
                        <div class="gs-progress-bar-fill" style="width: {{ $progressPercent }}%;"></div>
                    </div>
                    <div class="gs-opt-stat-footer">
                        <span>Remaining: <strong>{{ max(0, $orderLimit - $todayOrders) }}</strong></span>
                        <span class="text-primary fw-bold">Active</span>
                    </div>
                </div>

                <!-- Stat 3: Tier Allowance -->
                <div class="gs-opt-stat-card">
                    <div class="gs-opt-stat-header">
                        <span class="gs-opt-stat-label">Tier Status</span>
                        <span class="gs-opt-badge gs-badge-gold">Class-A</span>
                    </div>
                    <div class="gs-opt-stat-value" style="color: #0A2245;">
                        {{ $tierName }}
                    </div>
                    <div class="gs-opt-stat-footer">
                        <span>Yield: <strong>{{ $commissionRate }}%</strong></span>
                        <a href="{{ url('/membership') }}" class="gs-stat-action-link">Upgrade &rsaquo;</a>
                    </div>
                </div>

                <!-- Stat 4: Capital Status -->
                <div class="gs-opt-stat-card">
                    <div class="gs-opt-stat-header">
                        <span class="gs-opt-stat-label">Queue Records</span>
                        <span class="gs-opt-badge gs-badge-purple">Live</span>
                    </div>
                    <div class="gs-opt-stat-value" style="color: #0077D4;">
                        Algorithm
                    </div>
                    <div class="gs-opt-stat-footer">
                        <span>All operations logged</span>
                        <a href="{{ url('/history') }}" class="gs-stat-action-link">Records &rsaquo;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Quick Action Shortcuts (Pills Row) -->
        <section class="gs-opt-pills-row">
            <a href="{{ url('/recharge') }}" class="gs-opt-pill-item">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Add Funds</span>
            </a>
            <a href="{{ url('/history') }}" class="gs-opt-pill-item">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span>Order History</span>
            </a>
            <a href="{{ url('/redemption') }}" class="gs-opt-pill-item">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                <span>Withdraw</span>
            </a>
            <a href="{{ url('/support') }}" class="gs-opt-pill-item">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                <span>Support</span>
            </a>
        </section>

        <!-- 5. Active Inventory (Places from Orders List Table) -->
        <section class="gs-wallet-section">
            <div class="gs-section-header">
                <div>
                    <h2 class="gs-section-title">Active Property Inventory</h2>
                </div>
                <a href="{{ url('/history') }}" class="gs-section-link">View All &rsaquo;</a>
            </div>

            <div class="gs-opt-places-list">
                @forelse ($places as $place)
                    <div class="gs-opt-place-card">
                        <!-- Image with Floating Price Pill & Status -->
                        <div class="gs-opt-place-img-wrap">
                            <img src="{{ asset('OrderImages/' . $place->image) }}"
                                 alt="{{ $place->title }}"
                                 class="gs-opt-place-img"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">

                            <!-- Floating Price Tag -->
                            <span class="gs-opt-price-tag">
                                ${{ number_format($place->price, 2) }}
                            </span>

                            <!-- Bottom Overlay -->
                            <div class="gs-opt-img-overlay">
                                <span><i class="fa fa-map-marker text-warning me-1"></i> Verified Property Asset</span>
                                <span class="gs-opt-avail-badge"><span class="gs-avail-dot"></span> Available</span>
                            </div>
                        </div>

                        <!-- Card Body Details -->
                        <div class="gs-opt-place-body">
                            <h3 class="gs-opt-place-title" title="{{ $place->title }}">
                                {{ $place->title }}
                            </h3>
                            <p class="gs-opt-place-desc">
                                {{ $place->description ?? 'Premium residential asset listed for daily evaluation appraisal.' }}
                            </p>
                            <div class="gs-opt-place-footer">
                                <span class="gs-opt-verified-text">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Class-A Lot
                                </span>
                                <span class="gs-opt-ready-badge">Ready For Appraisal</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="gs-tx-empty-state">
                        <p class="gs-tx-empty-text">No active places found in the order table.</p>
                        <a href="{{ url('/dashboard') }}" class="gs-tx-empty-link">Return to Dashboard &rarr;</a>
                    </div>
                @endforelse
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

    /* Hide bulky marketing footer on wallet app pages */
    body.wallet-dashboard-body .gs-footer,
    body.wallet-dashboard-body footer:not(.gs-portal-minimal-footer) {
        display: none !important;
    }

    body.wallet-dashboard-body .gs-portal-main {
        min-height: 100vh !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Outer Wrapper */
    .gs-wallet-app-wrapper {
        min-height: 100vh;
        width: 100%;
        background-color: #F8FAFC;
        display: flex;
        justify-content: center;
        padding: 16px 0 110px;
    }

    /* App container: responsive mobile container */
    .gs-wallet-app-container {
        width: 100%;
        max-width: 440px;
        padding: 14px 18px 24px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Desktop centering enhancement */
    @media (min-width: 769px) {
        .gs-wallet-app-wrapper {
            padding: 30px 16px 120px;
        }
        .gs-wallet-app-container {
            background: #FFFFFF;
            border-radius: 36px;
            box-shadow: 0 18px 50px rgba(10, 34, 69, 0.08);
            border: 1px solid rgba(10, 34, 69, 0.05);
            padding: 28px 24px 36px;
        }
    }

    /* ==========================================================================
       1. Top Header
       ========================================================================== */
    .gs-wallet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 4px;
    }

    .gs-wallet-user-info {
        display: flex;
        flex-direction: column;
    }

    .gs-wallet-greeting {
        font-size: 21px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }

    .gs-wallet-subgreeting {
        font-size: 13px;
        font-weight: 500;
        color: #9CA3AF;
        margin: 2px 0 0;
    }

    .gs-wallet-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .gs-wallet-btn-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1.5px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0A2245;
        position: relative;
        cursor: pointer;
        text-decoration: none !important;
        transition: transform 0.15s ease, background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.05);
        -webkit-tap-highlight-color: transparent;
    }

    .gs-wallet-btn-icon:hover {
        background-color: #F8FAFC;
        border-color: #DBEAFE;
        color: #0077D4;
        text-decoration: none !important;
    }

    .gs-wallet-btn-icon:active {
        transform: scale(0.94);
    }

    .gs-back-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        flex-shrink: 0;
    }

    /* Flash Alerts */
    .gs-app-alert {
        border-radius: 16px;
        padding: 12px 14px;
        margin-bottom: 4px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .gs-alert-info { background: #EFF6FF; color: #1E40AF; border-left: 4px solid #0077D4; }
    .gs-alert-success { background: #F0FDF4; color: #166534; border-left: 4px solid #16A34A; }
    .gs-alert-danger { background: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626; }
    .gs-alert-warning { background: #FFFBEB; color: #92400E; border-left: 4px solid #D97706; }

    /* ==========================================================================
       2. Working Capital Card (Exact Match to Dashboard Balance Card Architecture)
       ========================================================================== */
    .gs-wallet-card {
        background: linear-gradient(135deg, #EBF5FF 0%, #D8ECFD 45%, #C2E2FB 100%);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(0, 119, 212, 0.16);
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.7);
    }

    .gs-wallet-card-upper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 22px 20px 18px;
        position: relative;
        min-height: 154px;
    }

    .gs-wallet-card-left {
        display: flex;
        flex-direction: column;
        z-index: 2;
    }

    .gs-wallet-balance-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #4B5563;
        letter-spacing: -0.01em;
    }

    .gs-opt-live-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #DCFCE7;
        color: #15803D;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }

    .gs-live-pulse-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #16A34A;
        box-shadow: 0 0 6px #16A34A;
        animation: gsOptPulse 2s infinite;
    }

    @keyframes gsOptPulse {
        0% { transform: scale(0.9); opacity: 0.8; }
        50% { transform: scale(1.3); opacity: 1; }
        100% { transform: scale(0.9); opacity: 0.8; }
    }

    .gs-wallet-amount-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
        margin-top: 8px;
    }

    .gs-currency {
        font-size: 21px;
        font-weight: 700;
        color: #111827;
    }

    .gs-amount-val {
        font-size: 38px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.03em;
        line-height: 1.05;
    }

    .gs-wallet-trend-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(0, 119, 212, 0.16);
        color: #0077D4;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        margin-top: 12px;
        width: fit-content;
    }

    .gs-trend-icon {
        font-size: 11px;
    }

    /* Right Card Graphic */
    .gs-wallet-card-right {
        position: absolute;
        top: 0;
        right: 0;
        width: 195px;
        height: 100%;
        pointer-events: none;
    }

    .gs-wallet-qr-hotspot {
        position: absolute;
        top: 10px;
        right: 12px;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        pointer-events: auto;
        z-index: 5;
        cursor: pointer;
        display: block;
    }

    .gs-wallet-3d-graphic {
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
    }

    .gs-wallet-3d-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: right top;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 14%);
        mask-image: linear-gradient(to right, transparent 0%, black 14%);
    }

    /* Lower Action Bar: Primary Allocation Command Button */
    .gs-wallet-card-action-bar {
        background: rgba(255, 255, 255, 0.55);
        padding: 12px 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gs-btn-start-optimization {
        width: 100%;
        background: linear-gradient(135deg, #0077D4 0%, #005FA8 100%);
        color: #FFFFFF !important;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -0.01em;
        padding: 13px 20px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        text-decoration: none !important;
        box-shadow: 0 4px 14px rgba(0, 119, 212, 0.28);
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        -webkit-tap-highlight-color: transparent;
        border: none;
    }

    .gs-btn-start-optimization:hover {
        background: linear-gradient(135deg, #0066B8 0%, #004F8C 100%);
        box-shadow: 0 6px 18px rgba(0, 119, 212, 0.36);
        color: #FFFFFF !important;
        text-decoration: none !important;
    }

    .gs-btn-start-optimization:active {
        transform: scale(0.97);
    }

    .gs-btn-opt-warning {
        background: linear-gradient(135deg, #D97706 0%, #B45309 100%) !important;
        box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3) !important;
    }

    .gs-btn-opt-disabled {
        background: #94A3B8 !important;
        box-shadow: none !important;
        cursor: not-allowed !important;
        opacity: 0.85;
    }

    /* ==========================================================================
       3. Allocation Cockpit Metrics (2x2 Grid)
       ========================================================================== */
    .gs-wallet-section {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .gs-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-section-title {
        font-size: 19px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        letter-spacing: -0.015em;
    }

    .gs-section-link {
        font-size: 13px;
        font-weight: 700;
        color: #0077D4;
        text-decoration: none !important;
    }

    .gs-opt-metrics-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .gs-opt-stat-card {
        background: #FFFFFF;
        border-radius: 20px;
        padding: 14px 15px;
        border: 1px solid rgba(10, 34, 69, 0.07);
        box-shadow: 0 4px 14px rgba(10, 34, 69, 0.04);
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: transform 0.15s ease;
    }

    .gs-opt-stat-card:hover {
        transform: translateY(-2px);
    }

    .gs-opt-stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-opt-stat-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748B;
        letter-spacing: 0.04em;
    }

    .gs-opt-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .gs-badge-mint { background: #DCFCE7; color: #059669; }
    .gs-badge-blue { background: #EFF6FF; color: #0077D4; }
    .gs-badge-gold { background: #FEF3C7; color: #B45309; }
    .gs-badge-purple { background: #F3E8FF; color: #7C3AED; }

    .gs-opt-stat-value {
        font-size: 21px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }

    .gs-stat-sub {
        font-size: 12.5px;
        font-weight: 600;
        color: #94A3B8;
    }

    .gs-opt-stat-progress {
        width: 100%;
        height: 6px;
        border-radius: 999px;
        background: #F1F5F9;
        overflow: hidden;
        margin: 2px 0;
    }

    .gs-progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #0077D4 0%, #10B981 100%);
        transition: width 0.4s ease;
    }

    .gs-opt-stat-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11px;
        color: #64748B;
        padding-top: 4px;
        border-top: 1px solid #F8FAFC;
    }

    .gs-stat-action-link {
        font-size: 11px;
        font-weight: 700;
        color: #0077D4;
        text-decoration: none !important;
    }

    /* ==========================================================================
       4. Quick Action Pills Row
       ========================================================================== */
    .gs-opt-pills-row {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding: 2px 0 6px;
        scrollbar-width: none;
    }
    .gs-opt-pills-row::-webkit-scrollbar { display: none; }

    .gs-opt-pill-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 8px 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #334155 !important;
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        transition: all 0.15s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .gs-opt-pill-item:hover {
        background: #F8FAFC;
        border-color: #93C5FD;
        color: #0077D4 !important;
        transform: translateY(-1px);
    }

    .gs-opt-pill-item:active {
        transform: scale(0.95);
    }

    /* ==========================================================================
       5. Active Property Inventory Cards
       ========================================================================== */
    .gs-opt-places-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .gs-opt-place-card {
        background: #FFFFFF;
        border-radius: 22px;
        overflow: hidden;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 16px rgba(10, 34, 69, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .gs-opt-place-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.12);
        border-color: #93C5FD;
    }

    .gs-opt-place-img-wrap {
        position: relative;
        height: 180px;
        background: #0A2245;
        overflow: hidden;
    }

    .gs-opt-place-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .gs-opt-place-card:hover .gs-opt-place-img {
        transform: scale(1.04);
    }

    .gs-opt-price-tag {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0, 119, 212, 0.92);
        backdrop-filter: blur(8px);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .gs-opt-img-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 8px 12px;
        background: linear-gradient(to top, rgba(10, 34, 69, 0.88), transparent);
        color: #FFFFFF;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-opt-avail-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #34D399;
        font-weight: 700;
    }

    .gs-avail-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #34D399;
    }

    .gs-opt-place-body {
        padding: 16px 16px 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .gs-opt-place-title {
        font-size: 15.5px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        letter-spacing: -0.015em;
    }

    .gs-opt-place-desc {
        font-size: 12px;
        color: #64748B;
        margin: 0;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .gs-opt-place-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        margin-top: 4px;
        border-top: 1px solid #F1F5F9;
        font-size: 11.5px;
    }

    .gs-opt-verified-text {
        color: #64748B;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
    }

    .gs-opt-ready-badge {
        color: #0077D4;
        font-weight: 800;
    }

    .gs-tx-empty-state {
        text-align: center;
        padding: 24px 16px;
        background: #F8FAFC;
        border-radius: 16px;
        border: 1px dashed #CBD5E1;
    }
    .gs-tx-empty-text { font-size: 13.5px; color: #64748B; margin: 0 0 8px 0; font-weight: 500; }
    .gs-tx-empty-link { font-size: 13px; color: #0077D4; font-weight: 700; text-decoration: none !important; }
</style>

@endsection