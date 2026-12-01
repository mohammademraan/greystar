@extends('user.layout.app-master')
@section('title', 'My Profile - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $user = $userData['user'] ?? Auth::user();
    $membership = $userData['membership_level'] ?? null;
    $displayName = !empty($user->name) ? $user->name : ($user->username ?? 'Partner');
    $userPhone = !empty($user->phone) ? $user->phone : ($user->email ?? '+1 (555) 000-0000');
    $parentUser = $user->parent ?? null;
    $parentName = $parentUser ? (!empty($parentUser->name) ? $parentUser->name : $parentUser->username) : 'Direct Partner';
    $tierName = $membership->level_name ?? 'Silver';
    $credibility = $user->credibility ?? 100;
    $refCode = $user->reference_code ?? 'GREY88';
    $userStatus = strtolower((string) ($user->status ?? ''));
    $walletStatus = strtolower((string) ($user->wallet_status ?? ''));
    $withdrawalStatus = strtolower((string) ($user->withdrawal_status ?? ''));
    $totalFunds = $userData['total_funds'] ?? 0;
    $todayCommission = $userData['today_commission'] ?? 0;
    $isNegative = isset($userData['overpriced_amount']) && $userData['overpriced_amount'] > 0;
@endphp

<!-- ==========================================================================
     WALLET PROFILE APP (Exact Match to Reference Mockup & Greystar Theme)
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
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Profile</h1>
                    <p class="gs-wallet-subgreeting">Account & Financial Management</p>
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

                <!-- QR Invitation Modal Trigger -->
                <button type="button" class="gs-wallet-btn-icon" data-bs-toggle="modal" data-bs-target="#inviteModal" aria-label="Invitation QR" title="My QR Code">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Flash Alerts & Status Notifications -->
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
                        <div class="gs-toast-kicker">Please Check Input</div>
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

        <!-- 2. Hero Section: Organic Wave Header + Centered Avatar + Identity (Matching Mockup) -->
        <section class="gs-profile-hero-card">
            <!-- Organic Wave Backdrop -->
            <div class="gs-profile-wave-bg">
                <svg viewBox="0 0 500 180" preserveAspectRatio="none" class="gs-profile-wave-svg">
                    <path d="M0,0 L500,0 L500,120 Q375,175 250,135 Q125,95 0,140 Z" fill="#0A2245"></path>
                    <path d="M0,0 L500,0 L500,90 Q375,150 250,110 Q125,70 0,115 Z" fill="#0077D4" opacity="0.35"></path>
                </svg>
            </div>

            <!-- Centered Circular Avatar with Users Icon (Overlapping Wave) -->
            <div class="gs-profile-avatar-wrapper">
                <div class="gs-profile-avatar-ring">
                    @if ($user->profile_photo_path)
                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $displayName }}'s profile photo" class="gs-profile-avatar-image">
                    @else
                        <div class="gs-profile-avatar-icon-wrap">
                            <svg viewBox="0 0 24 24" width="46" height="46" fill="none" stroke="#0077D4" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
            <!-- Identity: Name + Verified Checkmark Badge + Email / Handle -->
            <div class="gs-profile-identity">
                <div class="d-flex align-items-center justify-content-center gap-1 mb-1">
                    <h2 class="gs-profile-name">{{ $displayName }}</h2>
                    <!-- Gold / Orange Verified Checkmark Badge from Mockup -->
                    <span class="gs-verified-badge" title="Verified Greystar Partner">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="#F59E0B">
                            <path d="M12 2l2.4 2.8 3.7-.3 1.1 3.5 3.3 1.8-1.3 3.5 1.3 3.5-3.3 1.8-1.1 3.5-3.7-.3L12 22l-2.4-2.8-3.7.3-1.1-3.5-3.3-1.8 1.3-3.5-1.3-3.5 3.3-1.8 1.1-3.5 3.7.3L12 2z"></path>
                            <polyline points="8.5 12 11 14.5 15.5 10" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-2">
                    <span class="gs-profile-status-pill {{ $userStatus === 'active' ? 'is-active' : ($userStatus === 'deactive' ? 'is-inactive' : 'is-unknown') }}">
                        Status: {{ $userStatus !== '' ? ucfirst($userStatus) : 'Unknown' }}
                    </span>
                    <span class="gs-profile-status-pill {{ $walletStatus === 'active' ? 'is-active' : ($walletStatus === 'deactive' ? 'is-inactive' : 'is-unknown') }}">
                        Wallet status: {{ $walletStatus !== '' ? ucfirst($walletStatus) : 'Unknown' }}
                    </span>
                    <span class="gs-profile-status-pill {{ $withdrawalStatus === 'active' ? 'is-active' : ($withdrawalStatus === 'deactive' ? 'is-inactive' : 'is-unknown') }}">
                        Withdrawal status: {{ $withdrawalStatus !== '' ? ucfirst($withdrawalStatus) : 'Unknown' }}
                    </span>
                </div>
                <p class="gs-profile-phone">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="me-1" style="vertical-align: -1px;">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    {{ $userPhone }}
                </p>
                <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                    <span class="gs-tier-pill">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        {{ $tierName }} Tier
                    </span>
                </div>
            </div>
        </section>

        <!-- 3. Floating Financial Summary Card (Matching Mockup 1:1) -->
        <section class="gs-profile-floating-card">
            <!-- Part A: Income & Expense (2 Columns with Vertical Divider) -->
            <div class="gs-profile-metrics-row">
                <!-- Column 1: Income (Available Balance / Funds) -->
                <div class="gs-profile-metric-col">
                    <div class="gs-metric-icon-wrap gs-metric-green">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-metric-details">
                        <span class="gs-metric-label">Available Balance</span>
                        <span class="gs-metric-val">${{ number_format($totalFunds, 2) }}</span>
                    </div>
                </div>

                <!-- Vertical Divider -->
                <div class="gs-profile-metric-divider"></div>

                <!-- Column 2: Profit (Today's Earnings / Yield) -->
                <div class="gs-profile-metric-col">
                    <div class="gs-metric-icon-wrap gs-metric-red">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-metric-details">
                        <span class="gs-metric-label">Profit</span>
                        <span class="gs-metric-val">${{ number_format($todayCommission, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Card Inner Divider -->
            <div class="gs-profile-card-hr"></div>

            <!-- Part B: 5 Action Buttons (Top up, Withdraw, Dashboard, Support, Wallet) -->
            <div class="gs-profile-actions-grid">
                <!-- 1. Top up -->
                <a href="{{ url('/recharge') }}" class="gs-profile-action-btn">
                    <div class="gs-profile-action-box">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="6" width="20" height="12" rx="3"></rect>
                            <circle cx="12" cy="12" r="2.5"></circle>
                            <path d="M6 12h.01M18 12h.01"></path>
                        </svg>
                    </div>
                    <span class="gs-profile-action-title">Top up</span>
                </a>

                <!-- 2. Withdraw -->
                <a href="{{ url('/redemption') }}" class="gs-profile-action-btn">
                    <div class="gs-profile-action-box">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                            <line x1="6" y1="15" x2="10" y2="15"></line>
                        </svg>
                    </div>
                    <span class="gs-profile-action-title">Withdraw</span>
                </a>

                <!-- 3. Dashboard -->
                <a href="{{ url('/dashboard') }}" class="gs-profile-action-btn">
                    <div class="gs-profile-action-box">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <span class="gs-profile-action-title">Dashboard</span>
                </a>

                <!-- 4. Support -->
                <a href="{{ url('/support') }}" class="gs-profile-action-btn">
                    <div class="gs-profile-action-box">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                        </svg>
                    </div>
                    <span class="gs-profile-action-title">Support</span>
                </a>

                <!-- 5. Wallet -->
                <a href="{{ url('/wallet-information') }}" class="gs-profile-action-btn">
                    <div class="gs-profile-action-box">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 12V8H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h12v4"></path>
                            <path d="M4 6v12a2 2 0 0 0 2 2h14v-4"></path>
                            <line x1="18" y1="12" x2="18" y2="12.01"></line>
                        </svg>
                    </div>
                    <span class="gs-profile-action-title">Wallet</span>
                </a>
            </div>
        </section>

        <!-- 4. Account Credibility Score Strip -->
        <section class="gs-credibility-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="gs-credibility-icon">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0077D4" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <span class="gs-credibility-label">Account Credibility Score</span>
                </div>
                <span class="gs-credibility-val">{{ $credibility }}%</span>
            </div>
            <div class="gs-credibility-bar-bg">
                <div class="gs-credibility-bar-fill" style="width: {{ $credibility }}%;"></div>
            </div>
        </section>

        <!-- 5. GENERAL Section (Structured Menu Items Matching Mockup) -->
        <section class="gs-general-section">
            <h3 class="gs-general-heading">General</h3>

            <div class="gs-settings-list">
                <!-- Item 1: Invitation Code -->
                <button type="button" class="gs-setting-item" data-bs-toggle="modal" data-bs-target="#inviteModal">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Invitation Code</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="gs-ref-badge">{{ $refCode }}</span>
                        <span class="gs-setting-arrow">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </span>
                    </div>
                </button>

                <!-- Item 2: Profile Settings (Details Drawer / Modal) -->
                <button type="button" class="gs-setting-item" data-bs-toggle="modal" data-bs-target="#profileInfoModal">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Profile Settings</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </button>

                <!-- Item 3: Change Password (Tabbed Password Modal) -->
                <button type="button" class="gs-setting-item" data-bs-toggle="modal" data-bs-target="#passwordModal">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Change Password</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </button>

                <!-- Item 4: Notification & Wallet Binding -->
                <a href="{{ url('/wallet-information') }}" class="gs-setting-item">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Notification & Wallet</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>

                <!-- Item 5: Transaction History -->
                <a href="{{ url('/history') }}" class="gs-setting-item">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="12 8 12 12 14 14"></polyline>
                                <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"></path>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Transaction History</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>

                <!-- Item 6: Concierge Customer Support -->
                <a href="{{ url('/support') }}" class="gs-setting-item">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                                <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Customer Support</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>

                <!-- Item 7: Terms & Privacy Conditions -->
                <a href="{{ url('/termsconditions') }}" class="gs-setting-item">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                        </span>
                        <span class="gs-setting-label">Terms & Conditions</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>

                <!-- Item 8: Sign Out -->
                <a href="{{ url('user.logout') }}" class="gs-setting-item gs-setting-logout">
                    <div class="gs-setting-left">
                        <span class="gs-setting-icon-box gs-logout-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </span>
                        <span class="gs-setting-label gs-text-danger">Sign Out of Greystar</span>
                    </div>
                    <span class="gs-setting-arrow">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>
            </div>
        </section>

    </div>
</div>

<!-- ==========================================================================
     MODAL 1: INVITATION CODE & QR MODAL
     ========================================================================== -->
<div class="modal fade" id="inviteModal" tabindex="-1" aria-labelledby="inviteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content gs-modal-content">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="gs-modal-icon-badge">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0077D4" stroke-width="2.4"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    </span>
                    <h5 class="modal-title fw-bold" id="inviteModalLabel" style="font-size: 18px; color: #0A2245;">Your Invitation Code</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="gs-qr-box mb-3">
                    <img src="{{ asset('images/scan.png') }}" alt="QR Code" class="img-fluid" onerror="this.onerror=null; this.src='https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(url('/user-registeration?ref=' . $refCode)) }}';">
                </div>
                <h6 class="text-muted small text-uppercase fw-bold mb-1" style="letter-spacing: 0.05em;">Partner Referral Code</h6>
                <p id="modal-invite-code" class="fw-bold fs-3 mb-3 text-primary" style="font-family: monospace; letter-spacing: 2px;">{{ $refCode }}</p>
                <button type="button" class="gs-modal-btn-primary" id="copyInviteBtn">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    <span>Copy Invitation Code</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODAL 2: CHANGE PASSWORD MODAL (Login Password & Security Wallet Password)
     ========================================================================== -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content gs-modal-content">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="gs-modal-icon-badge">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0077D4" stroke-width="2.4"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <h5 class="modal-title fw-bold" id="passwordModalLabel" style="font-size: 18px; color: #0A2245;">Manage Passwords</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Tab Controls -->
                <div class="gs-tab-pills mb-4">
                    <button type="button" class="gs-tab-pill active" id="tabBtnLogin" onclick="switchPasswordTab('login')">Login Password</button>
                    <button type="button" class="gs-tab-pill" id="tabBtnWallet" onclick="switchPasswordTab('wallet')">Wallet Password</button>
                </div>

                <!-- Form 1: Change Login Password -->
                <div id="tabContentLogin" class="gs-password-tab active">
                    <form method="POST" action="{{ route('change.login.password') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="current_password" class="gs-input-label">Current Login Password</label>
                            <input type="password" id="current_password" name="current_password" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="gs-input-label">New Login Password</label>
                            <input type="password" id="new_password" name="new_password" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <div class="mb-4">
                            <label for="new_password_confirmation" class="gs-input-label">Confirm New Password</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="gs-modal-btn-primary">
                            <span>Update Login Password</span>
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </form>
                </div>

                <!-- Form 2: Change Wallet Password -->
                <div id="tabContentWallet" class="gs-password-tab" style="display: none;">
                    <form method="POST" action="{{ route('change.wallet.password') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="current_wallet_password" class="gs-input-label">Current Wallet Password</label>
                            <input type="password" id="current_wallet_password" name="current_wallet_password" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_wallet_password" class="gs-input-label">New Wallet Password</label>
                            <input type="password" id="new_wallet_password" name="new_wallet_password" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <div class="mb-4">
                            <label for="new_wallet_password_confirmation" class="gs-input-label">Confirm Wallet Password</label>
                            <input type="password" id="new_wallet_password_confirmation" name="new_wallet_password_confirmation" class="gs-input-field" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="gs-modal-btn-primary">
                            <span>Update Wallet Password</span>
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODAL 3: PROFILE SETTINGS & PERSONAL DETAILS MODAL
     ========================================================================== -->
<div class="modal fade" id="profileInfoModal" tabindex="-1" aria-labelledby="profileInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content gs-modal-content">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="gs-modal-icon-badge">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0077D4" stroke-width="2.4"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </span>
                    <h5 class="modal-title fw-bold" id="profileInfoModalLabel" style="font-size: 18px; color: #0A2245;">Personal Details</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="gs-info-row">
                    <span class="gs-info-label">Full Name</span>
                    <span class="gs-info-value">{{ $displayName }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Username</span>
                    <span class="gs-info-value">{{ $user->username ?? 'N/A' }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Mobile Phone</span>
                    <span class="gs-info-value">{{ $userPhone }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Email Address</span>
                    <span class="gs-info-value">{{ $user->email ?? 'N/A' }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Inviter Partner</span>
                    <span class="gs-info-value fw-bold text-primary">{{ $parentName }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Membership Tier</span>
                    <span class="gs-info-value text-primary fw-bold">{{ $tierName }}</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Credibility Status</span>
                    <span class="gs-info-value text-success fw-bold">{{ $credibility }}% Verified</span>
                </div>
                <div class="gs-info-row">
                    <span class="gs-info-label">Referral Code</span>
                    <span class="gs-info-value fw-bold" style="font-family: monospace;">{{ $refCode }}</span>
                </div>
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="gs-modal-btn-primary text-decoration-none mb-2">Edit profile &amp; photo</a>
                    <button type="button" class="gs-modal-btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     SCOPED STYLES: Matching Mockup & Mobile Wallet Standard
     ========================================================================== -->
<style>
    /* Full Page Layout */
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

    /* ==========================================================================
       HERO CARD & ORGANIC WAVE (Mockup Top Section)
       ========================================================================== */
    .gs-profile-hero-card {
        background: #FFFFFF;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 18px rgba(10, 34, 69, 0.05);
        position: relative;
        padding-bottom: 22px;
        margin-bottom: 16px;
        text-align: center;
    }

    .gs-profile-wave-bg {
        position: relative;
        height: 120px;
        background: #0A2245;
        overflow: hidden;
    }

    .gs-profile-wave-svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* Circular Avatar with White Ring */
    .gs-profile-avatar-wrapper {
        position: relative;
        margin-top: -50px;
        margin-bottom: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gs-profile-avatar-ring {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background: #FFFFFF;
        padding: 4px;
        box-shadow: 0 8px 24px rgba(10, 34, 69, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gs-profile-avatar-icon-wrap {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #EFF6FF;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0077D4;
        box-shadow: inset 0 2px 4px rgba(0, 119, 212, 0.08);
    }

    .gs-profile-avatar-image {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .gs-profile-identity {
        padding: 0 16px;
    }

    .gs-profile-name {
        font-size: 20px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .gs-verified-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: 2px;
    }

    .gs-profile-status-pill {
        padding: 4px 10px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .gs-profile-status-pill.is-active {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #047857;
    }

    .gs-profile-status-pill.is-inactive {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #B91C1C;
    }

    .gs-profile-status-pill.is-unknown {
        background: #F1F5F9;
        border-color: #E2E8F0;
        color: #475569;
    }

    .gs-profile-phone {
        font-size: 13.5px;
        color: #64748B;
        margin: 0;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .gs-tier-pill {
        background: #FFF7ED;
        color: #C2410C;
        border: 1px solid #FFEDD5;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .gs-uid-pill {
        background: #F1F5F9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    /* ==========================================================================
       FLOATING FINANCIAL CARD (Mockup 1:1)
       ========================================================================== */
    .gs-profile-floating-card {
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 6px 20px rgba(10, 34, 69, 0.06);
        padding: 18px 18px 16px;
        margin-bottom: 16px;
    }

    /* 2 Columns: Income & Expense */
    .gs-profile-metrics-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-profile-metric-col {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 8px;
    }

    .gs-metric-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gs-metric-green {
        background: #DCFCE7;
        color: #16A34A;
    }

    .gs-metric-red {
        background: #FEE2E2;
        color: #DC2626;
    }

    .gs-metric-details {
        display: flex;
        flex-direction: column;
    }

    .gs-metric-label {
        font-size: 12px;
        color: #64748B;
        font-weight: 500;
        line-height: 1.2;
    }

    .gs-metric-val {
        font-size: 18px;
        font-weight: 800;
        color: #0A2245;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }

    .gs-profile-metric-divider {
        width: 1px;
        height: 40px;
        background: #E2E8F0;
        margin: 0 8px;
    }

    .gs-profile-card-hr {
        height: 1px;
        background: #F1F5F9;
        margin: 14px 0 14px;
    }

    /* 5 Action Buttons */
    .gs-profile-actions-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 4px;
        text-align: center;
    }

    .gs-profile-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none !important;
        -webkit-tap-highlight-color: transparent;
        transition: transform 0.15s ease;
    }

    .gs-profile-action-btn:active {
        transform: scale(0.94);
    }

    .gs-profile-action-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0A2245;
        margin-bottom: 6px;
        box-shadow: 0 2px 6px rgba(10, 34, 69, 0.03);
        transition: all 0.2s ease;
    }

    .gs-profile-action-btn:hover .gs-profile-action-box {
        border-color: #0077D4;
        color: #0077D4;
        background: #F0F9FF;
        transform: translateY(-2px);
    }

    .gs-profile-action-title {
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        letter-spacing: -0.01em;
        white-space: nowrap;
    }

    /* ==========================================================================
       CREDIBILITY CARD
       ========================================================================== */
    .gs-credibility-card {
        background: #FFFFFF;
        border-radius: 18px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        padding: 12px 16px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.03);
    }

    .gs-credibility-icon {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: #EFF6FF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gs-credibility-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0A2245;
    }

    .gs-credibility-val {
        font-size: 13px;
        font-weight: 800;
        color: #0077D4;
    }

    .gs-credibility-bar-bg {
        height: 7px;
        background: #F1F5F9;
        border-radius: 999px;
        overflow: hidden;
    }

    .gs-credibility-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #0077D4 0%, #10B981 100%);
        border-radius: 999px;
        transition: width 0.6s ease;
    }

    /* ==========================================================================
       GENERAL SECTION & MENU ROWS (Mockup General List)
       ========================================================================== */
    .gs-general-section {
        margin-bottom: 24px;
    }

    .gs-general-heading {
        font-size: 11px;
        font-weight: 800;
        color: #94A3B8;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin: 0 0 10px 4px;
    }

    .gs-settings-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .gs-setting-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none !important;
        color: inherit;
        box-shadow: 0 2px 6px rgba(10, 34, 69, 0.02);
        transition: all 0.15s ease;
        width: 100%;
        text-align: left;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }

    .gs-setting-item:hover {
        background: #F8FAFC;
        border-color: #93C5FD;
        transform: translateY(-1px);
    }

    .gs-setting-item:active {
        transform: scale(0.99);
    }

    .gs-setting-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .gs-setting-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0A2245;
        flex-shrink: 0;
    }

    .gs-setting-item:hover .gs-setting-icon-box {
        background: #EFF6FF;
        color: #0077D4;
        border-color: #BFDBFE;
    }

    .gs-setting-label {
        font-size: 14.5px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: -0.01em;
    }

    .gs-setting-arrow {
        color: #C4A47C;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gs-ref-badge {
        background: #EFF6FF;
        color: #0077D4;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        font-family: monospace;
    }

    .gs-setting-logout {
        border-color: #FEE2E2;
    }
    .gs-setting-logout:hover {
        background: #FEF2F2;
        border-color: #FCA5A5;
    }
    .gs-logout-icon {
        color: #DC2626 !important;
        background: #FEF2F2 !important;
        border-color: #FEE2E2 !important;
    }
    .gs-text-danger {
        color: #DC2626 !important;
    }

    /* ==========================================================================
       MODAL STYLES
       ========================================================================== */
    .gs-modal-content {
        border-radius: 24px;
        border: none;
        box-shadow: 0 20px 60px rgba(10, 34, 69, 0.25);
        overflow: hidden;
    }

    .gs-modal-icon-badge {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #EFF6FF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gs-qr-box {
        display: inline-block;
        padding: 12px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(10, 34, 69, 0.05);
    }

    .gs-qr-box img {
        max-width: 170px;
        height: auto;
        border-radius: 8px;
    }

    .gs-modal-btn-primary {
        width: 100%;
        background: #0077D4;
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
        box-shadow: 0 4px 14px rgba(0, 119, 212, 0.3);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .gs-modal-btn-primary:hover {
        background: #005FA8;
        transform: translateY(-1px);
    }

    .gs-modal-btn-secondary {
        width: 100%;
        background: #F1F5F9;
        color: #475569;
        border: none;
        border-radius: 999px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .gs-modal-btn-secondary:hover {
        background: #E2E8F0;
    }

    /* Tab Pills in Password Modal */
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
        padding: 8px 12px;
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

    .gs-input-field {
        width: 100%;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1.5px solid #CBD5E1;
        font-size: 14px;
        color: #0A2245;
        background: #FFFFFF;
        box-sizing: border-box;
        transition: border-color 0.2s;
    }

    .gs-input-field:focus {
        border-color: #0077D4;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 119, 212, 0.12);
    }

    .gs-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #F1F5F9;
        font-size: 13.5px;
    }

    .gs-info-label {
        color: #64748B;
        font-weight: 500;
    }

    .gs-info-value {
        color: #0A2245;
        font-weight: 700;
    }
</style>

<!-- ==========================================================================
     INTERACTIVE JAVASCRIPT: Copy Code & Switch Password Tab
     ========================================================================== -->
<script>
    // 1. Copy Invitation Code
    document.addEventListener('DOMContentLoaded', function () {
        var copyBtn = document.getElementById('copyInviteBtn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                var text = document.getElementById('modal-invite-code').textContent.trim();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(function () {
                        alert('Invitation code copied to clipboard!');
                    });
                } else {
                    var tempInput = document.createElement('input');
                    tempInput.value = text;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    tempInput.setSelectionRange(0, 99999);
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                    alert('Invitation code copied to clipboard!');
                }
            });
        }
    });

    // 2. Switch Password Modal Tabs (Login vs Wallet)
    function switchPasswordTab(tab) {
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
