<!-- ==========================================================================
     Greystar Executive Portal Header with Signature Circular Floating Navbar
     ========================================================================== -->
<script>
    window.openGsPortalMenu = function(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        var btn = document.getElementById('gsPortalCircleBtn');
        var card = document.getElementById('gsPortalFloatingCard');
        var backdrop = document.getElementById('gsPortalBackdrop');
        if (btn) { btn.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true'); }
        if (card) { card.classList.add('is-open'); }
        if (backdrop) { backdrop.classList.add('is-open'); }
    };

    window.closeGsPortalMenu = function(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        var btn = document.getElementById('gsPortalCircleBtn');
        var card = document.getElementById('gsPortalFloatingCard');
        var backdrop = document.getElementById('gsPortalBackdrop');
        if (btn) { btn.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); }
        if (card) { card.classList.remove('is-open'); }
        if (backdrop) { backdrop.classList.remove('is-open'); }
    };

    window.toggleGsPortalMenu = function(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        var card = document.getElementById('gsPortalFloatingCard');
        if (!card) return;
        if (card.classList.contains('is-open')) {
            window.closeGsPortalMenu();
        } else {
            window.openGsPortalMenu();
        }
    };

    window.toggleGsPortalCapsule = function(e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        var capsuleBtn = document.getElementById('gsPortalCapsuleBtn');
        var subnav = document.getElementById('gsPortalSubnav');
        if (!capsuleBtn || !subnav) return;
        var isSubOpen = subnav.classList.contains('is-open');
        if (isSubOpen) {
            subnav.classList.remove('is-open');
            capsuleBtn.classList.remove('is-active');
            capsuleBtn.setAttribute('aria-expanded', 'false');
        } else {
            subnav.classList.add('is-open');
            capsuleBtn.classList.add('is-active');
            capsuleBtn.setAttribute('aria-expanded', 'true');
        }
    };

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeGsPortalMenu();
        }
    });
</script>

<header class="gs-portal-header" id="gsPortalHeader">
    <div class="gs-portal-container">
        <div class="gs-portal-header-inner">
            <!-- Brand Logo -->
            <div class="gs-portal-brand">
                <a href="{{ url('/dashboard') }}" class="gs-portal-logo-link" title="Greystar Dashboard">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="gs-portal-logo-img" />
                </a>
                <span class="gs-portal-badge d-none d-sm-inline-block">PARTNER PORTAL</span>
            </div>

            <!-- User Actions & Signature Floating Menu -->
            <div class="gs-portal-actions d-flex align-items-center gap-3">
                @auth
                    <!-- User Dropdown Pill (Kept exactly as it is) -->
                    <div class="dropdown gs-user-dropdown">
                        <button class="gs-user-capsule-btn dropdown-toggle" type="button" id="gsUserMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="gs-user-avatar">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="{{ Auth::user()->name ?? 'User' }}'s profile photo" class="gs-user-avatar-img">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                @endif
                            </span>
                            <span class="gs-user-name">{{ Auth::user()->name ?? 'Resident' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 gs-user-dropdown-menu" aria-labelledby="gsUserMenuDropdown">
                            <li class="px-3 py-2 border-bottom">
                                <small class="text-muted d-block">Signed in as</small>
                                <strong class="text-dark">{{ Auth::user()->name ?? 'Resident Partner' }}</strong>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ url('/profile') }}"><i class="fa fa-user me-2 text-primary"></i>My Profile</a></li>
                            <li><a class="dropdown-item py-2" href="{{ url('/wallet-information') }}"><i class="fa fa-credit-card me-2 text-primary"></i>Wallet Settings</a></li>
                            <li><a class="dropdown-item py-2" href="{{ url('/security') }}"><i class="fa fa-shield me-2 text-primary"></i>Security Center</a></li>
                            <li><a class="dropdown-item py-2" href="{{ url('/invitation') }}"><i class="fa fa-qrcode me-2 text-primary"></i>Invitation Code</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="{{ url('user.logout') }}"><i class="fa fa-sign-out me-2"></i>Sign Out</a></li>
                        </ul>
                    </div>
                @endauth

                <!-- Favorites / Saved counter (matches screenshot) -->
                <a href="{{ url('/projects') }}" class="gs-heart-counter-btn d-none d-sm-inline-flex" aria-label="Favorites list, 0 saved homes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                    <span>(0)</span>
                </a>

                <!-- Floating Navbar Wrapper (matches screenshot 1 & 2) -->
                <div class="gs-floating-nav-wrapper">
                    <!-- Circular Menu Button (Closed: 3 lines with blue border; Open: X) -->
                    <button type="button" class="gs-circle-menu-btn" id="gsPortalCircleBtn" onclick="window.toggleGsPortalMenu(event)" aria-label="Toggle navigation menu" aria-expanded="false" aria-haspopup="true">
                        <!-- 3 Hamburger Lines -->
                        <span class="gs-btn-icon-hamburger" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                        <!-- Close Cross Icon -->
                        <svg class="gs-btn-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Floating Backdrop overlay for closing on click-outside -->
<div class="gs-floating-backdrop" id="gsPortalBackdrop" onclick="window.closeGsPortalMenu(event)"></div>

<!-- Floating Navbar Popover Card (Adjusted with all items, NO underline, modern hover) -->
<div class="gs-floating-menu-card" id="gsPortalFloatingCard" role="menu" aria-label="Portal Navigation">
    <ul class="gs-floating-nav-list">
        <!-- Core Navigation Items -->
        <li>
            <a href="{{ url('/dashboard') }}" class="gs-float-link {{ request()->is('dashboard') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-th-large"></i></span>
                    <span>Dashboard</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <!-- Properties Optimization Capsule Pill -->
        <li>
            <button type="button" class="gs-float-capsule-btn" id="gsPortalCapsuleBtn" onclick="window.toggleGsPortalCapsule(event)" aria-expanded="false">
                <span class="d-flex align-items-center gap-2">
                    <i class="fa fa-pie-chart text-primary"></i>
                    <span>Properties Optimization</span>
                </span>
                <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2.5 4.5L6 8L9.5 4.5"/>
                </svg>
            </button>
            <div class="gs-float-subnav" id="gsPortalSubnav">
                <a href="{{ url('/data-optimization') }}" class="gs-float-sublink {{ request()->is('data-optimization') ? 'active' : '' }}">
                    <i class="fa fa-play-circle text-primary"></i>
                    <span>Overview &amp; Allocate</span>
                </a>
                <a href="{{ route('generate.order') }}" class="gs-float-sublink">
                    <i class="fa fa-cogs text-warning"></i>
                    <span>Generate Next Lot</span>
                </a>
                <a href="{{ url('/history') }}" class="gs-float-sublink">
                    <i class="fa fa-check-circle text-success"></i>
                    <span>Evaluation Records</span>
                </a>
            </div>
        </li>

        <li>
            <a href="{{ url('/history') }}" class="gs-float-link {{ request()->is('history*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-history"></i></span>
                    <span>Transaction Records</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/wallet-information') }}" class="gs-float-link {{ request()->is('wallet-information*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-credit-card"></i></span>
                    <span>Wallet Settings</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/membership') }}" class="gs-float-link {{ request()->is('membership*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-diamond"></i></span>
                    <span>Membership Tiers</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/recharge') }}" class="gs-float-link {{ request()->is('recharge') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-plus-circle"></i></span>
                    <span>Add Funds / Recharge</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/redemption') }}" class="gs-float-link {{ request()->is('redemption') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-exchange"></i></span>
                    <span>Redeem / Withdraw</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li class="gs-float-divider" role="separator"></li>

        <!-- Account & Support Items -->
        <li>
            <a href="{{ url('/profile') }}" class="gs-float-link {{ request()->is('profile*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-user"></i></span>
                    <span>My Profile</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/security') }}" class="gs-float-link {{ request()->is('security*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-shield"></i></span>
                    <span>Security Center</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/support') }}" class="gs-float-link {{ request()->is('support*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-headphones"></i></span>
                    <span>Concierge Support</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/company-information') }}" class="gs-float-link {{ request()->is('company-information*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-building"></i></span>
                    <span>Company Information</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/faq') }}" class="gs-float-link {{ request()->is('faq*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-question-circle"></i></span>
                    <span>Knowledge Base &amp; FAQ</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li>
            <a href="{{ url('/termsconditions') }}" class="gs-float-link {{ request()->is('termsconditions*') ? 'active' : '' }}" role="menuitem">
                <span class="gs-float-link-left">
                    <span class="gs-float-link-icon"><i class="fa fa-file-text-o"></i></span>
                    <span>Terms &amp; Conditions</span>
                </span>
                <i class="fa fa-chevron-right gs-float-link-arrow"></i>
            </a>
        </li>

        <li class="pt-2">
            <a href="{{ url('user.logout') }}" class="btn btn-outline-danger w-100 py-2 text-center" style="border-radius: 9999px; font-weight: 700; font-size: 14px;">
                <i class="fa fa-sign-out me-1"></i> Sign Out
            </a>
        </li>
    </ul>
</div>
