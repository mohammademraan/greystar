@php
    $isDashboard = request()->is('dashboard*') || request()->is('home*') || request()->is('preview-dashboard*');
    $isHistory = request()->is('history*') || request()->is('recharge-history*') || request()->is('redemption-history*');
    $isProperties = request()->is('data-optimization*') || request()->is('generate-order*') || request()->is('submit-order*') || request()->is('process-order*');
    $isProfile = request()->is('profile*') || request()->is('membership*') || request()->is('security*') || request()->is('wallet-info*') || request()->is('wallet-information*') || request()->is('invitation*') || request()->is('company-information*') || request()->is('termsconditions*') || request()->is('recharge*') || request()->is('redemption*');
    $isSupport = request()->is('support*') || request()->is('faq*') || request()->is('get-in-touch*') || request()->is('contact-us*');

    // Slot index: 0=Dashboard, 1=History, 2=Properties (Default), 3=Profile, 4=Support
    if ($isDashboard) {
        $activeSlot = 0;
    } elseif ($isHistory) {
        $activeSlot = 1;
    } elseif ($isProfile) {
        $activeSlot = 3;
    } elseif ($isSupport) {
        $activeSlot = 4;
    } else {
        $activeSlot = 2; // Default: Properties
    }
@endphp

<!-- ==========================================================================
     Exact Replication of Screenshot 2:
     - Single continuous horizontal white rounded rectangle container
     - Rounded corners on all four sides
     - Five navigation items distributed evenly across the width
     - NO center notch, NO cutout, NO detached floating navigation button
     - Dynamic active circular badge with white interior & colored outline
       that protrudes above the top boundary and overlaps naturally
     ========================================================================== -->
<nav class="gs-exact-nav-container" id="gsMobileNavbar" aria-label="Mobile Navigation">
    <div class="gs-exact-nav-bar">
        <!-- 1. Dashboard (Slot 0) -->
        <a href="{{ url('/dashboard') }}" class="gs-exact-nav-item {{ $activeSlot === 0 ? 'active' : '' }}" data-slot="0">
            <span class="gs-exact-icon-wrap">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </span>
            <span class="gs-exact-label">Dashboard</span>
        </a>

        <!-- 2. History (Slot 1) -->
        <a href="{{ url('/history') }}" class="gs-exact-nav-item {{ $activeSlot === 1 ? 'active' : '' }}" data-slot="1">
            <span class="gs-exact-icon-wrap">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="7" rx="2"></rect>
                    <rect x="3" y="13" width="18" height="7" rx="2"></rect>
                    <line x1="10" y1="7.5" x2="14" y2="7.5"></line>
                    <line x1="10" y1="16.5" x2="14" y2="16.5"></line>
                </svg>
            </span>
            <span class="gs-exact-label">History</span>
        </a>

        <!-- 3. Properties (Slot 2 - Default Active Action) -->
        <a href="{{ url('/data-optimization') }}" class="gs-exact-nav-item {{ $activeSlot === 2 ? 'active' : '' }}" data-slot="2">
            <span class="gs-exact-icon-wrap">
                <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"></path>
                    <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"></path>
                    <line x1="9" y1="7" x2="9" y2="7.01"></line>
                    <line x1="15" y1="7" x2="15" y2="7.01"></line>
                </svg>
            </span>
            <span class="gs-exact-label">Properties</span>
        </a>

        <!-- 4. Profile (Slot 3) -->
        <a href="{{ url('/profile') }}" class="gs-exact-nav-item {{ $activeSlot === 3 ? 'active' : '' }}" data-slot="3">
            <span class="gs-exact-icon-wrap {{ optional(Auth::user())->profile_photo_path ? 'gs-exact-icon-photo' : '' }}">
                @include('user.layout.profile-photo-icon', ['size' => 22, 'stroke' => 2])
            </span>
            <span class="gs-exact-label">Profile</span>
        </a>

        <!-- 5. Support (Slot 4) -->
        <a href="{{ url('/support') }}" class="gs-exact-nav-item {{ $activeSlot === 4 ? 'active' : '' }}" data-slot="4">
            <span class="gs-exact-icon-wrap">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                </svg>
            </span>
            <span class="gs-exact-label">Support</span>
        </a>

        <!-- Home indicator pill from Screenshot 2 -->
        <div class="gs-exact-home-indicator"></div>
    </div>
</nav>

<style>
    /* Hidden on desktop (> 768px) unless wallet dashboard */
    .gs-exact-nav-container {
        display: none;
    }

    /* Active on mobile view (<= 768px) OR on wallet dashboard page */
    @media (max-width: 768px) {
        body {
            padding-bottom: 116px !important;
        }

        /* Ensure floating chat widget sits comfortably above the floating navbar */
        .woot-widget-bubble,
        .woot--bubble-holder,
        iframe.woot-widget-bubble,
        div.woot-widget-bubble,
        .woot-elements--right {
            bottom: 100px !important;
            right: 16px !important;
            z-index: 99998 !important;
        }

        .woot-widget-holder,
        iframe.woot-widget-holder,
        div.woot-widget-holder {
            bottom: 100px !important;
            right: 16px !important;
            max-height: calc(100vh - 116px) !important;
            z-index: 99998 !important;
        }

        /* Outer Floating Nav Container */
        .gs-exact-nav-container {
            display: block;
            position: fixed;
            bottom: 16px;
            left: 14px;
            right: 14px;
            max-width: 400px;
            margin: 0 auto;
            z-index: 99999;
            pointer-events: auto;
        }
    }

    /* Always active on wallet-dashboard-body regardless of viewport width */
    body.wallet-dashboard-body {
        padding-bottom: 116px !important;
    }

    body.wallet-dashboard-body .gs-exact-nav-container {
        display: block !important;
        position: fixed !important;
        bottom: 16px !important;
        left: 14px !important;
        right: 14px !important;
        max-width: 400px !important;
        margin: 0 auto !important;
        z-index: 99999 !important;
        pointer-events: auto !important;
    }

        /* A. Main Navigation Container (Exact Match to Screenshot 2)
           Single continuous rounded white rectangle with rounded corners on all four sides */
        .gs-exact-nav-bar {
            position: relative;
            background: #FFFFFF;
            border-radius: 28px; /* Rounded corners on all four sides */
            height: 88px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding: 0 12px 18px 12px;
            box-sizing: border-box;
            box-shadow: 0 16px 36px rgba(10, 34, 69, 0.16),
                        0 2px 6px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(10, 34, 69, 0.06);
        }

        /* B. Individual Navigation Items */
        .gs-exact-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            text-decoration: none !important;
            height: 100%;
            position: relative;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            padding-bottom: 2px;
        }

        /* Normal Inactive Icon */
        .gs-exact-icon-wrap {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8F9CAE; /* Muted gray outline icon */
            margin-bottom: 2px;
            border-radius: 50%;
            transition: transform 0.3s cubic-bezier(0.34, 1.45, 0.64, 1),
                        background 0.25s ease,
                        color 0.2s ease,
                        box-shadow 0.25s ease,
                        border 0.25s ease;
        }

        .gs-exact-icon-wrap svg {
            transition: color 0.2s ease;
        }

        /* Normal Inactive Label */
        .gs-exact-label {
            font-family: var(--font-heading, 'Manrope', -apple-system, sans-serif);
            font-size: 10.5px;
            font-weight: 600;
            line-height: 1.1;
            color: #8F9CAE; /* Muted gray label */
            letter-spacing: 0.01em;
            transition: color 0.2s ease, font-weight 0.2s ease;
            white-space: nowrap;
        }

        /* Inactive Hover */
        .gs-exact-nav-item:hover {
            text-decoration: none !important;
        }
        .gs-exact-nav-item:not(.active):hover .gs-exact-icon-wrap {
            color: #0077D4;
            transform: translateY(-2px);
        }
        .gs-exact-nav-item:not(.active):hover .gs-exact-label {
            color: #0077D4;
        }

        /* ======================================================================
           C. Active Navigation Item (Exact Match to Screenshot 2):
           1. Icon appears inside prominent circular badge.
           2. Circular badge rises above the top boundary of white container.
           3. Overlaps the container naturally.
           4. Selected icon centered inside circle.
           5. Colored outline/accent ring with white interior.
           6. Selected tab's label appears darker and prominent underneath.
           ====================================================================== */
        .gs-exact-nav-item.active {
            z-index: 10;
        }

        .gs-exact-nav-item.active .gs-exact-icon-wrap {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #0077D4; /* Solid filled brand blue */
            border: none; /* Fully filled circle without border */
            color: #FFFFFF; /* White icon inside */
            transform: translateY(-28px); /* Rises above top boundary and overlaps naturally */
            box-shadow: 0 10px 22px rgba(0, 119, 212, 0.38),
                        0 2px 6px rgba(0, 0, 0, 0.08);
            margin-bottom: -20px; /* Smooth vertical flow */
        }

        .gs-exact-nav-item.active .gs-exact-icon-wrap svg {
            width: 25px;
            height: 25px;
            color: #FFFFFF;
            stroke: #FFFFFF;
        }

        /* Profile tab showing the user's photo instead of the icon */
        .gs-exact-icon-wrap.gs-exact-icon-photo {
            overflow: hidden;
            border: 2px solid #E2E8F0;
        }

        .gs-exact-nav-item.active .gs-exact-icon-wrap.gs-exact-icon-photo {
            border: 3px solid #0077D4;
            background: #FFFFFF;
        }

        .gs-exact-nav-item.active .gs-exact-label {
            color: #0A2245; /* Dark, prominent active label */
            font-weight: 800;
            font-size: 11px;
        }

        /* D. Integrated Bottom Home Indicator Pill from Screenshot 2 */
        .gs-exact-home-indicator {
            position: absolute;
            bottom: 6px;
            left: 50%;
            transform: translateX(-50%);
            width: 110px;
            height: 4px;
            background: #64748B;
            opacity: 0.35;
            border-radius: 2px;
            pointer-events: none;
        }

        .gs-exact-nav-item:active {
            transform: scale(0.96);
        }
    }
</style>

<script>
    // Client-side smooth transition: Moves active circular badge dynamically to the selected item
    document.addEventListener("DOMContentLoaded", function () {
        const nav = document.getElementById("gsMobileNavbar");
        if (!nav) return;
        const items = nav.querySelectorAll(".gs-exact-nav-item");

        items.forEach(function (item) {
            item.addEventListener("click", function () {
                items.forEach(function (i) {
                    i.classList.remove("active");
                });
                this.classList.add("active");
            });
        });
    });
</script>
