<!-- ==========================================================================
     Greystar Modern Header with Signature Circular Floating Navbar
     ========================================================================== -->
<header class="gs-header" id="gsHeader">
    <div class="gs-container">
        <div class="gs-header-inner">
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="gs-logo-link" aria-label="Greystar Homepage">
                <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="gs-logo-img">
            </a>

            <!-- Header Actions with Signature Circular Menu & Floating Popover -->
            <div class="gs-header-actions">
                <!-- Favorites / Wishlist counter (matches screenshot) -->
                <a href="{{ url('/projects') }}" class="gs-heart-counter-btn" aria-label="Favorites list, 0 saved homes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                    <span>(0)</span>
                </a>

                <!-- Floating Navbar Wrapper -->
                <div class="gs-floating-nav-wrapper">
                    <!-- Circular Menu Button (Closed: 3 lines with blue border; Open: X) -->
                    <button type="button" class="gs-circle-menu-btn" id="gsPublicCircleBtn" aria-label="Toggle navigation menu" aria-expanded="false" aria-haspopup="true">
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

                    <!-- Floating Navbar Popover Card (matches screenshot 2 - NO underline, modern hover) -->
                    <div class="gs-floating-menu-card" id="gsPublicFloatingCard" role="menu" aria-label="Site Navigation">
                        <ul class="gs-floating-nav-list">
                            <li>
                                <a href="{{ url('/projects') }}" class="gs-float-link" role="menuitem">
                                    <span class="gs-float-link-left">
                                        <span class="gs-float-link-icon"><i class="fa fa-home"></i></span>
                                        <span>Homes to rent</span>
                                    </span>
                                    <i class="fa fa-chevron-right gs-float-link-arrow"></i>
                                </a>
                            </li>

                            <li>
                                <button type="button" class="gs-float-capsule-btn" id="gsPublicCapsuleBtn" aria-expanded="false">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="fa fa-book text-primary"></i>
                                        <span>Renters' Resources</span>
                                    </span>
                                    <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.5 4.5L6 8L9.5 4.5"/>
                                    </svg>
                                </button>
                                <div class="gs-float-subnav" id="gsPublicSubnav">
                                    <a href="{{ url('/blogs') }}" class="gs-float-sublink">
                                        <i class="fa fa-shield text-primary"></i>
                                        <span>Avoid rental scams</span>
                                    </a>
                                    <a href="{{ url('/blogs') }}" class="gs-float-sublink">
                                        <i class="fa fa-file-text-o text-primary"></i>
                                        <span>Renters' rights &amp; resources</span>
                                    </a>
                                    <a href="{{ url('/projects') }}" class="gs-float-sublink">
                                        <i class="fa fa-map-marker text-primary"></i>
                                        <span>Location guides</span>
                                    </a>
                                    <a href="{{ url('/contact-us') }}" class="gs-float-sublink">
                                        <i class="fa fa-life-ring text-primary"></i>
                                        <span>Customer help</span>
                                    </a>
                                </div>
                            </li>

                            <li>
                                <a href="{{ url('/about-us') }}" class="gs-float-link" role="menuitem">
                                    <span class="gs-float-link-left">
                                        <span class="gs-float-link-icon"><i class="fa fa-heart"></i></span>
                                        <span>Why rent with us</span>
                                    </span>
                                    <i class="fa fa-chevron-right gs-float-link-arrow"></i>
                                </a>
                            </li>

                            <li class="gs-float-divider" role="separator"></li>

                            <li>
                                <a href="{{ url('/contact-us') }}" class="gs-float-link" role="menuitem">
                                    <span class="gs-float-link-left">
                                        <span class="gs-float-link-icon"><i class="fa fa-envelope"></i></span>
                                        <span>Contact us</span>
                                    </span>
                                    <i class="fa fa-chevron-right gs-float-link-arrow"></i>
                                </a>
                            </li>

                            <li>
                                <a href="{{ url('/user-login') }}" class="gs-float-link" role="menuitem">
                                    <span class="gs-float-link-left">
                                        <span class="gs-float-link-icon"><i class="fa fa-user"></i></span>
                                        <span>Current residents</span>
                                    </span>
                                    <i class="fa fa-chevron-right gs-float-link-arrow"></i>
                                </a>
                            </li>

                            <li>
                                <a href="{{ url('/about-us') }}" class="gs-float-link" role="menuitem">
                                    <span class="gs-float-link-left">
                                        <span class="gs-float-link-icon"><i class="fa fa-briefcase"></i></span>
                                        <span>Business services</span>
                                    </span>
                                    <i class="fa fa-chevron-right gs-float-link-arrow"></i>
                                </a>
                            </li>

                            <li class="pt-2">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-primary w-100 py-2 text-center" style="border-radius: 9999px; font-weight: 700; font-size: 14px;">
                                        <i class="fa fa-th-large me-1"></i> Partner Dashboard
                                    </a>
                                @else
                                    <a href="{{ url('/user-login') }}" class="btn btn-primary w-100 py-2 text-center" style="border-radius: 9999px; font-weight: 700; font-size: 14px;">
                                        Sign In / Register
                                    </a>
                                @endauth
                            </li>
                        </ul>
                    </div>

                    <!-- Backdrop overlay for closing on click-outside -->
                    <div class="gs-floating-backdrop" id="gsPublicBackdrop"></div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const btn = document.getElementById('gsPublicCircleBtn');
        const card = document.getElementById('gsPublicFloatingCard');
        const backdrop = document.getElementById('gsPublicBackdrop');
        const capsuleBtn = document.getElementById('gsPublicCapsuleBtn');
        const subnav = document.getElementById('gsPublicSubnav');

        function toggleMenu(e) {
            if (e) e.stopPropagation();
            const isOpen = card.classList.contains('is-open');
            if (isOpen) {
                closeMenu();
            } else {
                openMenu();
            }
        }

        function openMenu() {
            if (!btn || !card) return;
            btn.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            card.classList.add('is-open');
            if (backdrop) backdrop.classList.add('is-open');
        }

        function closeMenu() {
            if (!btn || !card) return;
            btn.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            card.classList.remove('is-open');
            if (backdrop) backdrop.classList.remove('is-open');
            if (capsuleBtn && subnav) {
                capsuleBtn.classList.remove('is-active');
                capsuleBtn.setAttribute('aria-expanded', 'false');
                subnav.classList.remove('is-open');
            }
        }

        if (btn) btn.addEventListener('click', toggleMenu);
        if (backdrop) backdrop.addEventListener('click', closeMenu);

        if (capsuleBtn && subnav) {
            capsuleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isSubOpen = subnav.classList.contains('is-open');
                if (isSubOpen) {
                    subnav.classList.remove('is-open');
                    capsuleBtn.classList.remove('is-active');
                    capsuleBtn.setAttribute('aria-expanded', 'false');
                } else {
                    subnav.classList.add('is-open');
                    capsuleBtn.classList.add('is-active');
                    capsuleBtn.setAttribute('aria-expanded', 'true');
                }
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && card && card.classList.contains('is-open')) {
                closeMenu();
            }
        });
    })();
</script>
