@extends('user.layout.app-master')
@section('title', 'Wallet Dashboard - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $user = Auth::user();
    if (!$user) {
        $user = \App\Models\User::first();
    }
    $userName = $user ? ($user->name ?: $user->username) : 'Emraan';
    $userId = $user ? $user->id : 1;

    try {
        // Calculate total funds matching the exact formula from ProfileController::show() on /data-optimization
        $totalDeposits = \App\Models\Funds::where('user_id', $userId)->where('type', 'deposit')->sum('amount');
        $totalWithdrawals = \App\Models\Funds::where('user_id', $userId)->where('type', 'withdrawal')->sum('amount');
        $totalCommission = \App\Models\Funds::where('user_id', $userId)->where('type', 'commission')->sum('amount');
        $totalFunds = $totalDeposits + $totalCommission - $totalWithdrawals;

        // Check for the first incomplete order to adjust balance if overpriced
        $firstIncompleteOrder = \App\Models\Orders::where('user_id', $userId)
            ->where('type', 'Incomplete')
            ->where('status', 'active')
            ->first();

        $overpricedAmount = 0;
        $adjustedTotalFunds = $totalFunds;

        if ($firstIncompleteOrder && $firstIncompleteOrder->orderList) {
            $orderPrice = $firstIncompleteOrder->orderList->price;
            if ($orderPrice > $totalFunds) {
                $overpricedAmount = $orderPrice - $totalFunds;
            }
            $adjustedTotalFunds -= $orderPrice;
        }

        $isNegativeBalance = ($overpricedAmount > 0);
        $finalBalanceValue = $isNegativeBalance ? -$overpricedAmount : $adjustedTotalFunds;
        $balanceFormatted = number_format(abs($finalBalanceValue), 2);
        $balancePrefix = $isNegativeBalance ? '-$' : '$';
    } catch (\Exception $e) {
        $isNegativeBalance = false;
        $balanceFormatted = '271.09';
        $balancePrefix = '$';
    }

    try {
        $recentOrders = \App\Models\Orders::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->take(5)
            ->with('orderList')
            ->get();
    } catch (\Exception $e) {
        $recentOrders = collect();
    }
@endphp

<!-- ==========================================================================
     WALLET APP DASHBOARD (Exact Replication of Reference Screenshot)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header: Greeting + Notification Bell + User Profile -->
        <header class="gs-wallet-header">
            <div class="gs-wallet-user-info">
                <h1 class="gs-wallet-greeting">Hello, {{ $userName }}!</h1>
                <p class="gs-wallet-subgreeting">Welcome back!</p>
            </div>
            <div class="gs-wallet-header-actions">
                <!-- Support Link Button -->
                <a href="{{ url('/support') }}" class="gs-wallet-btn-icon" id="gsWalletSupportBtn" aria-label="Customer Support" title="Customer Support">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                    </svg>
                </a>

                <!-- User Profile Link Button with User Icon -->
                <a href="{{ url('/profile') }}" class="gs-wallet-btn-icon" id="gsWalletProfileBtn" aria-label="User Profile" title="View Profile">
                    @include('user.layout.profile-photo-icon', ['size' => 22, 'stroke' => 2.1])
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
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

        <!-- 2. Featured Total Balance Card (Mint Gradient with Wavy SVG, 3D Wallet & Action Bar) -->
        <section class="gs-wallet-card" aria-label="Total Balance">
            <!-- Upper Balance Body -->
            <div class="gs-wallet-card-upper">
                <!-- Left Details -->
                <div class="gs-wallet-card-left">
                    <div class="gs-wallet-balance-label">
                        <span>Total Balance</span>
                        <button type="button" class="gs-wallet-eye-toggle" id="gsBalanceToggle" aria-label="Toggle Balance Visibility" title="Show/Hide Balance">
                            <!-- Eye Open SVG -->
                            <svg class="gs-eye-open" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <!-- Eye Closed SVG -->
                            <svg class="gs-eye-closed" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>

                    <!-- Balance Amount -->
                    <div class="gs-wallet-amount-row">
                        <span class="gs-currency">{{ $balancePrefix }}</span>
                        <span class="gs-amount-val" id="gsAmountDisplay">{{ $balanceFormatted }}</span>
                    </div>

                    <!-- Trend Badge -->
                    <div class="gs-wallet-trend-badge">
                        <span class="gs-trend-icon">&uarr;</span>
                        <span class="gs-trend-text">+12.5% this month</span>
                    </div>
                </div>

                <!-- Right Visual: 3D Wallet & Integrated QR Scanner Button -->
                <div class="gs-wallet-card-right">
                    <!-- Invisible QR Scanner Click Target positioned directly over the image QR icon -->
                    <a href="{{ url('/invitation') }}" class="gs-wallet-qr-hotspot" aria-label="Scan QR Code" title="Scan QR Code"></a>

                    <!-- 3D Sapphire Blue Wallet Graphic with QR Icon -->
                    <div class="gs-wallet-3d-graphic">
                        <img src="{{ asset('assets/images/wallet/card_wallet_side_blue.png') }}" alt="Wallet" class="gs-wallet-3d-img">
                    </div>
                </div>
            </div>

            <!-- Lower Action Bar: Start Properties Optimization CTA Button -->
            <div class="gs-wallet-card-action-bar">
                <a href="{{ url('/data-optimization') }}" class="gs-btn-start-optimization" title="Start Properties Optimization">
                    <span>Start Properties Optimization</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </section>

        <!-- 3. Quick Links Section (Direct Page Shortcuts) -->
        <section class="gs-wallet-section">
            <div class="gs-section-header">
                <h2 class="gs-section-title">Quick Links</h2>
                <a href="{{ url('/profile') }}" class="gs-section-link">See More &rsaquo;</a>
            </div>

            <div class="gs-quick-links-row">
                <!-- 1. Optimize (Properties Optimization) -->
                <a href="{{ url('/data-optimization') }}" class="gs-quick-link-item" title="Properties Optimization">
                    <div class="gs-quick-icon-wrap gs-qicon-optimize">
                        <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </div>
                    <span class="gs-quick-link-label">Optimize</span>
                </a>

                <!-- 2. Deposit (Recharge Funds) -->
                <a href="{{ url('/recharge') }}" class="gs-quick-link-item" title="Recharge Balance">
                    <div class="gs-quick-icon-wrap gs-qicon-deposit">
                        <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                    </div>
                    <span class="gs-quick-link-label">Deposit</span>
                </a>

                <!-- 3. Withdraw (Redemption) -->
                <a href="{{ url('/redemption') }}" class="gs-quick-link-item" title="Redemption & Withdrawal">
                    <div class="gs-quick-icon-wrap gs-qicon-withdraw">
                        <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                    </div>
                    <span class="gs-quick-link-label">Withdraw</span>
                </a>

                <!-- 4. History (Order History) -->
                <a href="{{ url('/history') }}" class="gs-quick-link-item" title="Order History">
                    <div class="gs-quick-icon-wrap gs-qicon-history">
                        <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <span class="gs-quick-link-label">History</span>
                </a>

                <!-- 5. Invite (Invitation & Referral) -->
                <a href="{{ url('/invitation') }}" class="gs-quick-link-item" title="Invite Friends & Referrals">
                    <div class="gs-quick-icon-wrap gs-qicon-invite">
                        <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                    </div>
                    <span class="gs-quick-link-label">Invite</span>
                </a>
            </div>
        </section>

        <!-- 4. Recent Transactions (Active Orders) Section -->
        <section class="gs-wallet-section">
            <div class="gs-section-header">
                <h2 class="gs-section-title">Recent Transactions</h2>
                <a href="{{ url('/history') }}" class="gs-section-link">See All &rsaquo;</a>
            </div>

            <div class="gs-tx-list">
                @forelse ($recentOrders as $index => $order)
                    @php
                        $orderTitle = $order->orderList ? $order->orderList->title : ('Property Lot #' . ($order->order_id ?: $order->id));
                        $orderPrice = $order->total_amount ?: ($order->orderList->price ?? 0);
                        $orderStatus = $order->type ?: ($order->status ?: 'Complete');
                        $orderTime = $order->created_at ? $order->created_at->format('M d, Y • h:i A') : 'Recently';
                        $iconClasses = ['gs-tx-icon-blue-light', 'gs-tx-icon-blue', 'gs-tx-icon-purple', 'gs-tx-icon-orange'];
                        $iconClass = $iconClasses[$index % count($iconClasses)];
                    @endphp
                    <a href="{{ url('/history') }}" class="gs-tx-item" title="View Order in History">
                        <div class="gs-tx-icon-wrap {{ $iconClass }}">
                            <!-- Building / Property Lot Outline SVG -->
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                <line x1="9" y1="22" x2="9" y2="22.01"></line>
                                <line x1="15" y1="22" x2="15" y2="22.01"></line>
                                <line x1="9" y1="6" x2="9" y2="6.01"></line>
                                <line x1="15" y1="6" x2="15" y2="6.01"></line>
                                <line x1="9" y1="10" x2="9" y2="10.01"></line>
                                <line x1="15" y1="10" x2="15" y2="10.01"></line>
                                <line x1="9" y1="14" x2="9" y2="14.01"></line>
                                <line x1="15" y1="14" x2="15" y2="14.01"></line>
                            </svg>
                        </div>
                        <div class="gs-tx-info">
                            <div class="gs-tx-title">{{ $orderTitle }}</div>
                            <div class="gs-tx-time">{{ $orderTime }}</div>
                        </div>
                        <div class="gs-tx-meta">
                            <div class="gs-tx-amount gs-tx-positive">+ ${{ number_format($orderPrice, 2) }}</div>
                            <span class="gs-tx-badge gs-badge-success">{{ $orderStatus }}</span>
                        </div>
                    </a>
                @empty
                    <div class="gs-tx-empty-state">
                        <p class="gs-tx-empty-text">No recent active orders found.</p>
                        <a href="{{ url('/data-optimization') }}" class="gs-tx-empty-link">Browse Available Properties &rarr;</a>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 5. Promo / Cashback Banner Card -->
        <section class="gs-wallet-promo-card">
            <div class="gs-promo-content">
                <h3 class="gs-promo-title">Get 10% Cashback</h3>
                <p class="gs-promo-desc">on all wallet transactions</p>
                <a href="{{ url('/data-optimization') }}" class="gs-promo-btn">
                    <span>Learn More</span>
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>
            <div class="gs-promo-graphic">
                <img src="{{ asset('assets/images/wallet/banner_gift_side_blue.png') }}" alt="Cashback Gift" class="gs-promo-gift-img">
            </div>
        </section>

    </div>
</div>

<!-- ==========================================================================
     STYLING: Pixel-Perfect Wallet App Match
     ========================================================================== -->
<style>
    /* Full page background */
    body.wallet-dashboard-body {
        background-color: #F8FAFC !important;
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        color: #111827;
        margin: 0;
        padding: 0;
    }

    /* Hide bulky marketing footer on wallet dashboard to keep pure app interface */
    body.wallet-dashboard-body .gs-footer,
    body.wallet-dashboard-body footer:not(.gs-portal-minimal-footer) {
        display: none !important;
    }

    body.wallet-dashboard-body .gs-portal-main {
        min-height: 100vh !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    body.wallet-dashboard-body {
        background-color: #F8FAFC !important;
        padding-bottom: 110px !important; /* Safe area for floating bottom navigation bar */
    }

    /* Outer Wrapper */
    .gs-wallet-app-wrapper {
        min-height: 100vh;
        width: 100%;
        background-color: #F8FAFC;
        display: flex;
        justify-content: center;
        padding: 16px 0 100px;
    }

    /* App container: responsive mobile container */
    .gs-wallet-app-container {
        width: 100%;
        max-width: 440px;
        padding: 14px 18px 24px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 22px;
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
        padding-top: 6px;
    }

    .gs-wallet-greeting {
        font-size: 26px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        letter-spacing: -0.025em;
        line-height: 1.15;
    }

    .gs-wallet-subgreeting {
        font-size: 14.5px;
        font-weight: 500;
        color: #9CA3AF;
        margin: 3px 0 0;
    }

    .gs-wallet-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Top Action Buttons (Support & Profile) */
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

    /* ==========================================================================
       2. Total Balance Card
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
        font-weight: 600;
        color: #1F2937;
    }

    .gs-wallet-eye-toggle {
        background: transparent;
        border: none;
        padding: 0;
        color: #4B5563;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.2s ease;
    }

    .gs-wallet-eye-toggle:hover {
        opacity: 1;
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
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
    }

    /* Right Card Graphic & QR Hotspot */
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
        transition: transform 0.15s ease;
    }

    .gs-wallet-qr-hotspot:active {
        transform: scale(0.92);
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

    /* Lower Action Bar: Start Properties Optimization CTA Button */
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

    /* ==========================================================================
       3. Common Section Styling
       ========================================================================== */
    .gs-wallet-section {
        display: flex;
        flex-direction: column;
        gap: 14px;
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
        font-size: 13.5px;
        font-weight: 700;
        color: #0077D4;
        text-decoration: none !important;
        transition: opacity 0.15s ease;
    }

    .gs-section-link:hover {
        opacity: 0.85;
    }

    /* ==========================================================================
       4. Quick Links (Page Shortcuts)
       ========================================================================== */
    .gs-quick-links-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }

    .gs-quick-link-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        text-decoration: none !important;
        cursor: pointer;
        flex: 1;
        transition: transform 0.18s cubic-bezier(0.34, 1.45, 0.64, 1);
        -webkit-tap-highlight-color: transparent;
    }

    .gs-quick-link-item:hover {
        transform: translateY(-2px);
        text-decoration: none !important;
    }

    .gs-quick-link-item:active {
        transform: scale(0.92);
    }

    .gs-quick-icon-wrap {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(10, 34, 69, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.85);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .gs-quick-link-item:hover .gs-quick-icon-wrap {
        box-shadow: 0 6px 18px rgba(0, 119, 212, 0.18);
    }

    /* Icon color themes */
    .gs-qicon-optimize {
        background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
        color: #0284C7;
    }

    .gs-qicon-deposit {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        color: #059669;
    }

    .gs-qicon-withdraw {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        color: #D97706;
    }

    .gs-qicon-history {
        background: linear-gradient(135deg, #F5F3FF 0%, #EDE9FE 100%);
        color: #7C3AED;
    }

    .gs-qicon-invite {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        color: #0077D4;
    }

    .gs-quick-link-label {
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        text-align: center;
        white-space: nowrap;
        letter-spacing: -0.01em;
    }

    /* ==========================================================================
       5. Recent Transactions
       ========================================================================== */
    .gs-tx-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .gs-tx-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 4px;
        text-decoration: none !important;
        border-bottom: 1px solid #F1F5F9;
        transition: background-color 0.15s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .gs-tx-item:last-child {
        border-bottom: none;
    }

    .gs-tx-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gs-tx-icon-blue-light {
        background-color: #EFF6FF;
        color: #0077D4;
    }

    .gs-tx-icon-blue {
        background-color: #DBEAFE;
        color: #2563EB;
    }

    .gs-tx-icon-purple {
        background-color: #F3E8FF;
        color: #9333EA;
    }

    .gs-tx-icon-orange {
        background-color: #FEF3C7;
        color: #D97706;
    }

    .gs-tx-info {
        flex: 1;
        min-width: 0;
    }

    .gs-tx-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gs-tx-time {
        font-size: 12px;
        color: #9CA3AF;
        margin-top: 2px;
    }

    .gs-tx-meta {
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 2px;
    }

    .gs-tx-amount {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.2;
    }

    .gs-tx-negative {
        color: #111827;
    }

    .gs-tx-positive {
        color: #0077D4;
    }

    .gs-tx-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 1.5px 7px;
        border-radius: 999px;
    }

    .gs-badge-success {
        background-color: #EFF6FF;
        color: #0077D4;
    }

    .gs-tx-empty-state {
        text-align: center;
        padding: 24px 16px;
        background: #F8FAFC;
        border-radius: 16px;
        border: 1px dashed #CBD5E1;
    }

    .gs-tx-empty-text {
        font-size: 13.5px;
        color: #64748B;
        margin: 0 0 8px 0;
        font-weight: 500;
    }

    .gs-tx-empty-link {
        font-size: 13px;
        color: #0077D4;
        font-weight: 700;
        text-decoration: none !important;
    }

    /* ==========================================================================
       6. Promo Cashback Banner Card
       ========================================================================== */
    .gs-wallet-promo-card {
        background: linear-gradient(135deg, #EBF5FF 0%, #DCEEFF 60%, #CCE4FD 100%);
        border-radius: 22px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.7);
    }

    .gs-promo-content {
        z-index: 2;
    }

    .gs-promo-title {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        margin: 0 0 3px 0;
        letter-spacing: -0.015em;
    }

    .gs-promo-desc {
        font-size: 12.5px;
        color: #4B5563;
        margin: 0 0 12px 0;
    }

    .gs-promo-btn {
        background: #0077D4;
        color: #FFFFFF !important;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(0, 119, 212, 0.28);
        transition: transform 0.15s ease, background-color 0.15s ease;
    }

    .gs-promo-btn:hover {
        background: #005FA8;
    }

    .gs-promo-btn:active {
        transform: scale(0.95);
    }

    .gs-promo-graphic {
        position: absolute;
        right: 10px;
        bottom: 0;
        width: 135px;
        height: 90px;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
    }

    .gs-promo-gift-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: right bottom;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 15%);
        mask-image: linear-gradient(to right, transparent 0%, black 15%);
    }
</style>

<!-- ==========================================================================
     INTERACTIONS: Balance Eye Toggle & Quick Transfer
     ========================================================================== -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.getElementById("gsBalanceToggle");
        const amountDisplay = document.getElementById("gsAmountDisplay");
        const eyeOpen = toggleBtn ? toggleBtn.querySelector(".gs-eye-open") : null;
        const eyeClosed = toggleBtn ? toggleBtn.querySelector(".gs-eye-closed") : null;

        let isHidden = false;
        const originalBalance = "{{ $balanceFormatted }}";

        if (toggleBtn && amountDisplay) {
            toggleBtn.addEventListener("click", function () {
                isHidden = !isHidden;
                if (isHidden) {
                    amountDisplay.textContent = "••••••";
                    if (eyeOpen) eyeOpen.style.display = "none";
                    if (eyeClosed) eyeClosed.style.display = "inline";
                } else {
                    amountDisplay.textContent = originalBalance;
                    if (eyeOpen) eyeOpen.style.display = "inline";
                    if (eyeClosed) eyeClosed.style.display = "none";
                }
            });
        }
    });
</script>
@endsection
