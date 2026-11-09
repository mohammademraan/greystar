<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Apartments & Homes for Rent | Greystar</title>
    <meta name="description" content="Discover luxury apartments, flats, and homes for rent across top cities with Greystar. Find your perfect living space today." />

    <!-- Google Fonts: Manrope (Headings) & Newsreader (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;1,6..72,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Greystar Design System CSS -->
    <link rel="stylesheet" href="{{ asset('css/greystar-design-system.css') }}">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
</head>
<body>

    <!-- ==========================================================================
         Header (Sticky & Frosted Glass on scroll)
         ========================================================================== -->
    <header class="gs-header" id="gsHeader">
        <div class="gs-container">
            <div class="gs-header-inner">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="gs-logo-link" aria-label="Greystar Homepage">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" class="gs-logo-img">
                </a>

                <!-- Desktop Nav & Actions -->
                <nav class="gs-desktop-nav" aria-label="Main Navigation">
                    <ul class="gs-nav-links">
                        <li><a href="{{ url('/projects') }}" class="gs-nav-link">Homes to rent</a></li>
                        <li>
                            <a href="{{ url('/blogs') }}" class="gs-nav-link">
                                Renters' Resources
                                <svg viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </li>
                        <li><a href="{{ url('/about-us') }}" class="gs-nav-link">Why rent with us</a></li>
                        <li><a href="{{ url('/contact-us') }}" class="gs-nav-link">Contact us</a></li>
                        <li><a href="{{ url('/user-login') }}" class="gs-nav-link">Current residents</a></li>
                        <li><a href="{{ url('/about-us') }}" class="gs-nav-link">Business services</a></li>
                    </ul>

                    <div class="gs-header-actions">
                        <!-- Favorites / Wishlist counter -->
                        <a href="{{ url('/projects') }}" class="gs-heart-counter-btn" aria-label="Favorites list, 0 saved homes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            </svg>
                            <span>(0)</span>
                        </a>

                        <!-- Hamburger Toggle Button -->
                        <button type="button" class="gs-hamburger-btn" id="gsDrawerOpen" aria-label="Open main menu" aria-expanded="false" aria-controls="gsDrawerPanel">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <line x1="3" y1="18" x2="21" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         Slide-in Navigation Drawer (as visible in reference screenshot)
         ========================================================================== -->
    <div class="gs-drawer-overlay" id="gsDrawerOverlay" aria-hidden="true">
        <aside class="gs-drawer-panel" id="gsDrawerPanel" role="dialog" aria-modal="true" aria-label="Site menu">
            <div class="gs-drawer-header">
                <a href="{{ url('/projects') }}" class="gs-heart-counter-btn" aria-label="Favorites list, 0 saved homes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                    <span>(0)</span>
                </a>
                <button type="button" class="gs-drawer-close-btn" id="gsDrawerClose" aria-label="Close menu">&times;</button>
            </div>

            <nav class="gs-drawer-nav">
                <ul class="gs-drawer-list">
                    <li><a href="{{ url('/projects') }}" class="gs-drawer-link">Homes to rent</a></li>
                    <li>
                        <button type="button" class="gs-drawer-link gs-accordion-trigger" id="rentersAccordionBtn" aria-expanded="false">
                            <span>Renters' Resources</span>
                            <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 4.5L6 7.5L9 4.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="gs-accordion-content" id="rentersAccordionContent">
                            <a href="{{ url('/blogs') }}">Avoid rental scams</a>
                            <a href="{{ url('/blogs') }}">Renters' rights & resources</a>
                            <a href="{{ url('/projects') }}">Location guides</a>
                            <a href="{{ url('/contact-us') }}">Customer help</a>
                        </div>
                    </li>
                    <li><a href="{{ url('/about-us') }}" class="gs-drawer-link">Why rent with us</a></li>
                    <li><a href="{{ url('/contact-us') }}" class="gs-drawer-link">Contact us</a></li>
                    <li><a href="{{ url('/user-login') }}" class="gs-drawer-link">Current residents</a></li>
                    <li><a href="{{ url('/about-us') }}" class="gs-drawer-link">Business services</a></li>
                    <li style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--color-surface);">
                        <a href="{{ url('/user-login') }}" class="btn-primary-gs" style="width: 100%; justify-content: center;">Sign In to Account</a>
                    </li>
                </ul>
            </nav>
        </aside>
    </div>

    <!-- ==========================================================================
         Hero Section
         ========================================================================== -->
    <section class="gs-hero" style="background-image: url('{{ asset('Apartments & Homes for Rent _ Greystar/imgi_34_greystar-hero-2026-09.avif') }}');">
        <div class="gs-container">
            <div class="gs-hero-card">
                <h1>Apartments made for living</h1>
                <p class="subtitle">Over 1 million apartments to rent &mdash; discover yours today.</p>

                <form action="{{ url('/projects') }}" method="GET" class="gs-search-bar" role="search">
                    <input type="text" name="search" class="gs-search-input" placeholder="Search by city or Greystar community" aria-label="Search by city or Greystar community">
                    <button type="submit" class="gs-search-btn" aria-label="Search">
                        <svg viewBox="0 -30 110 110" aria-hidden="true">
                            <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23 s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92 c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17 s-17-7.626-17-17S14.61,6,23.984,6z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: Discover Greystar Communities
         ========================================================================== -->
    <section class="gs-container">
        <div class="gs-communities-box">
            <div class="gs-section-header">
                <h2>Discover Greystar Communities</h2>
                <div class="gs-info-line">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>You're seeing Total Monthly Leasing Prices, which include base rent and mandatory monthly costs. Explore each listing for a detailed breakdown.</span>
                </div>
            </div>

            <div class="gs-card-slider-wrapper">
                <div class="gs-card-grid-4">
                    <!-- Community Card 1: The Oliver -->
                    <article class="gs-card">
                        <div class="gs-card-media">
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_2_19917PL1.avif') }}" alt="The Oliver apartment building and luxury pool" loading="lazy">
                            <button type="button" class="gs-card-fav-btn" aria-label="Save The Oliver to favorites">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="gs-card-body">
                            <h3 class="gs-card-title">The Oliver</h3>
                            <div class="gs-card-address">1001 Shepherd Street, Houston, TX 77007</div>
                            <div class="gs-card-price-row">
                                <span class="gs-price-label">12 month lease from</span>
                                <span class="gs-price-val">$1,278</span>
                                <span class="gs-price-sub">Base rent from $1,242</span>
                            </div>
                        </div>
                    </article>

                    <!-- Community Card 2: The Winston -->
                    <article class="gs-card">
                        <div class="gs-card-media">
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_3_19984BDG2.avif') }}" alt="The Winston exterior view" loading="lazy">
                            <button type="button" class="gs-card-fav-btn" aria-label="Save The Winston to favorites">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="gs-card-body">
                            <h3 class="gs-card-title">The Winston</h3>
                            <div class="gs-card-address">121 West Blvd, Charlotte, NC 28203</div>
                            <div class="gs-card-price-row">
                                <span class="gs-price-label">12 month lease from</span>
                                <span class="gs-price-val">$1,215</span>
                                <span class="gs-price-sub">Base rent from $1,150</span>
                            </div>
                        </div>
                    </article>

                    <!-- Community Card 3: Circa LA Apartments -->
                    <article class="gs-card">
                        <div class="gs-card-media">
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_4_15419BDG4.avif') }}" alt="Circa LA Apartments downtown view" loading="lazy">
                            <button type="button" class="gs-card-fav-btn" aria-label="Save Circa LA Apartments to favorites">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="gs-card-body">
                            <h3 class="gs-card-title">Circa LA Apartments</h3>
                            <div class="gs-card-address">1200 S Figueroa St, Los Angeles, CA 90015</div>
                            <div class="gs-card-price-row">
                                <span class="gs-price-label">12 month lease from</span>
                                <span class="gs-price-val">$2,450</span>
                                <span class="gs-price-sub">Base rent from $2,380</span>
                            </div>
                        </div>
                    </article>

                    <!-- Community Card 4: The Sutton -->
                    <article class="gs-card">
                        <div class="gs-card-media">
                            <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_5_21630CLB1.avif') }}" alt="The Sutton residences and park view" loading="lazy">
                            <button type="button" class="gs-card-fav-btn" aria-label="Save The Sutton to favorites">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="gs-card-body">
                            <h3 class="gs-card-title">The Sutton</h3>
                            <div class="gs-card-address">2950 N Speer Blvd, Denver, CO 80211</div>
                            <div class="gs-card-price-row">
                                <span class="gs-price-label">12 month lease from</span>
                                <span class="gs-price-val">$1,890</span>
                                <span class="gs-price-sub">Base rent from $1,810</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Slider Controls -->
            <div class="gs-slider-controls">
                <button type="button" class="gs-slider-arrow" aria-label="Previous communities page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
                    </svg>
                </button>
                <span class="gs-slider-dots-label">1 of 4</span>
                <button type="button" class="gs-slider-arrow active" aria-label="Next communities page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <!-- Search Communities Button -->
            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ url('/projects') }}" class="btn-primary-gs btn-pill-gs">
                    <span>Search Greystar Communities</span>
                    <svg viewBox="0 -30 110 110" width="16" height="16" fill="#FFFFFF" aria-hidden="true">
                        <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23 s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92 c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17 s-17-7.626-17-17S14.61,6,23.984,6z"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: Why rent with us
         ========================================================================== -->
    <section class="gs-container" style="margin-bottom: 80px;">
        <h2 style="margin-bottom: 24px;">Why rent with us</h2>
        <div class="gs-why-rent-banner" style="background-image: url('{{ asset('Apartments & Homes for Rent _ Greystar/imgi_6_greystar-living-mom-baby-yoga.avif') }}');">
            <div class="gs-why-rent-card">
                <span class="gs-kicker-green">Creating places where you can grow</span>
                <p>Here at Greystar, we create beautiful living spaces and provide high quality customer service so you can focus on what matters most to you.</p>
                <a href="{{ url('/about-us') }}" class="btn-primary-gs">Learn more</a>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: Our difference is in details
         ========================================================================== -->
    <section class="gs-container gs-details-section">
        <h3>Our difference is in details</h3>
        <div class="gs-details-grid">
            <!-- Item 1: Design with you in mind -->
            <div class="gs-detail-item">
                <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_7_greystar-community-living-man-coffee.avif') }}" alt="Resident enjoying living space with coffee" class="gs-detail-item-img" loading="lazy">
                <h3 class="h3-feature">Design with you in mind</h3>
                <p>We're dedicated to providing a great living experience, with clear communication and care.</p>
            </div>

            <!-- Item 2: Places to belong -->
            <div class="gs-detail-item">
                <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_8_greystar-community-living-caregiver-mom-daughter.avif') }}" alt="Multi-generation family smiling with dog" class="gs-detail-item-img" loading="lazy">
                <h3 class="h3-feature">Places to belong</h3>
                <p>Finding the right place to live has never been easier, with communities for every chapter of life.</p>
            </div>

            <!-- Item 3: Always one step ahead -->
            <div class="gs-detail-item gs-detail-card-wide">
                <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_9_greystar-moving-couple-plant-boxes.avif') }}" alt="Couple moving into new apartment" class="gs-detail-item-img" loading="lazy">
                <h3 class="h3-feature">Always one step ahead</h3>
                <p>We find ways to add to the rental experience, including rewards and perks for being a resident.</p>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: See yourself somewhere new (Cream background)
         ========================================================================== -->
    <section class="gs-cream-section">
        <div class="gs-container">
            <span class="section-kicker">Not sure where to look?</span>
            <h2>See yourself somewhere new</h2>

            <div class="gs-city-grid">
                <!-- City 1: Atlanta -->
                <article class="gs-city-card">
                    <div class="gs-city-media">
                        <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_10_USA-Georgia-Atlanta-Metro-Stockbridge.avif') }}" alt="Atlanta skyline and park greenery" loading="lazy">
                    </div>
                    <div class="gs-city-body">
                        <h3 class="gs-city-title">Atlanta</h3>
                        <p class="gs-city-desc">Atlanta is a dynamic city, blending Southern hospitality, modern innovation, and an arts-centric cultural scene.</p>
                    </div>
                </article>

                <!-- City 2: Charlotte Metro -->
                <article class="gs-city-card">
                    <div class="gs-city-media">
                        <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_11_USA-North-Carolina-Charlotte-Metro.avif') }}" alt="Charlotte Metro illuminated city skyline" loading="lazy">
                    </div>
                    <div class="gs-city-body">
                        <h3 class="gs-city-title">Charlotte Metro</h3>
                        <p class="gs-city-desc">Discover all the power of living large in our Greystar apartments in and around Charlotte Metro. Complete with luxury amenities, superior services and easy access to the best sights and sounds Queen City has t...</p>
                    </div>
                </article>

                <!-- City 3: Greater Houston -->
                <article class="gs-city-card">
                    <div class="gs-city-media">
                        <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_12_USA-Texas-Houston-Braeswood-Fondren-SW.avif') }}" alt="Houston city skyline at night" loading="lazy">
                    </div>
                    <div class="gs-city-body">
                        <h3 class="gs-city-title">Greater Houston</h3>
                        <p class="gs-city-desc">Famous for being home to NASA and world-class culinary and arts scenes, Houston pairs rich history with a modern urban lifestyle.</p>
                    </div>
                </article>
            </div>

            <!-- Slider Controls -->
            <div class="gs-slider-controls">
                <button type="button" class="gs-slider-arrow" aria-label="Previous cities page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
                    </svg>
                </button>
                <span class="gs-slider-dots-label">1 of 4</span>
                <button type="button" class="gs-slider-arrow active" aria-label="Next cities page">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: Advice on moving, renting, and more
         ========================================================================== -->
    <section class="gs-container gs-section">
        <span class="section-kicker">Helping you find clarity in the chaos.</span>
        <h2>Advice on moving, renting, and more</h2>

        <div class="gs-advice-grid">
            <!-- Advice 1 -->
            <article class="gs-advice-card">
                <div class="gs-advice-media">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_30_greystar-moving-new-house-keys.avif') }}" alt="Hands holding new house keys" loading="lazy">
                </div>
                <h3 class="gs-advice-title">When to start looking</h3>
                <p class="gs-advice-desc">Timing is everything when apartment hunting. The right moment can unlock better options and more savings.</p>
            </article>

            <!-- Advice 2 -->
            <article class="gs-advice-card">
                <div class="gs-advice-media">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_31_greystar-shopping-grandfather-child.avif') }}" alt="Grandfather and child browsing apartments on laptop" loading="lazy">
                </div>
                <h3 class="gs-advice-title">How to schedule a tour</h3>
                <p class="gs-advice-desc">Touring apartments is essential to getting a feel for the space and determining if it's the right fit for your lifestyle.</p>
            </article>

            <!-- Advice 3 -->
            <article class="gs-advice-card">
                <div class="gs-advice-media">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_32_greystar-shopping-laptop-searching.avif') }}" alt="Person researching apartments with coffee and notebook" loading="lazy">
                </div>
                <h3 class="gs-advice-title">Avoiding rental scams</h3>
                <p class="gs-advice-desc">Don't let rental scams turn your apartment hunt into a costly nightmare. These tips will help you avoid them.</p>
            </article>
        </div>
    </section>

    <!-- ==========================================================================
         Section: A partner you can trust
         ========================================================================== -->
    <section class="gs-container gs-partner-section">
        <div class="gs-partner-row">
            <div class="gs-partner-content">
                <h2>A partner you can trust</h2>
                <p>With global expertise and deep market knowledge, we're more than just a property management company &mdash; we're a partner dedicated to your success. From construction and development to management and investment, we have the platforms and relationships to create lasting value. Together, let's build communities that thrive for the long term.</p>
                <a href="{{ url('/about-us') }}" class="btn-primary-gs">
                    <span>Learn more</span>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h6v6"></path><path d="M10 14 21 3"></path><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                    </svg>
                </a>
            </div>

            <div class="gs-partner-image-wrapper">
                <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_33_greystar-shopping-couple-leasing-consultation.avif') }}" alt="Greystar team consulting with clients" class="gs-partner-img" loading="lazy">
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section: SEO Links Block
         ========================================================================== -->
    <section class="gs-seo-section">
        <div class="gs-container">
            <div class="gs-seo-grid">
                <!-- Col 1: Apartments by city -->
                <div class="gs-seo-col">
                    <h4>Apartments by city</h4>
                    <ul class="gs-seo-list">
                        <li><a href="{{ url('/projects') }}">Houston TX apartments</a></li>
                        <li><a href="{{ url('/projects') }}">Charlotte NC apartments</a></li>
                        <li><a href="{{ url('/projects') }}" class="gs-see-more-link">See more &#8964;</a></li>
                    </ul>
                </div>

                <!-- Col 2: Studio apartments -->
                <div class="gs-seo-col">
                    <h4>Studio apartments</h4>
                    <ul class="gs-seo-list">
                        <li><a href="{{ url('/projects') }}">Studio apartments in Houston TX</a></li>
                        <li><a href="{{ url('/projects') }}">Studio apartments in Charlotte NC</a></li>
                        <li><a href="{{ url('/projects') }}" class="gs-see-more-link">See more &#8964;</a></li>
                    </ul>
                </div>

                <!-- Col 3: 1 bedroom apartments -->
                <div class="gs-seo-col">
                    <h4>1 bedroom apartments</h4>
                    <ul class="gs-seo-list">
                        <li><a href="{{ url('/projects') }}">1 bedroom apartments in Houston TX</a></li>
                        <li><a href="{{ url('/projects') }}">1 bedroom apartments in Charlotte NC</a></li>
                        <li><a href="{{ url('/projects') }}" class="gs-see-more-link">See more &#8964;</a></li>
                    </ul>
                </div>

                <!-- Col 4: 2 bedroom apartments -->
                <div class="gs-seo-col">
                    <h4>2 bedroom apartments</h4>
                    <ul class="gs-seo-list">
                        <li><a href="{{ url('/projects') }}">2 bedroom apartments in Houston TX</a></li>
                        <li><a href="{{ url('/projects') }}">2 bedroom apartments in Charlotte NC</a></li>
                        <li><a href="{{ url('/projects') }}" class="gs-see-more-link">See more &#8964;</a></li>
                    </ul>
                </div>

                <!-- Col 5: Pet friendly apartments -->
                <div class="gs-seo-col">
                    <h4>Pet friendly apartments</h4>
                    <ul class="gs-seo-list">
                        <li><a href="{{ url('/projects') }}">Pet friendly apartments in Houston TX</a></li>
                        <li><a href="{{ url('/projects') }}">Pet friendly apartments in Charlotte NC</a></li>
                        <li><a href="{{ url('/projects') }}" class="gs-see-more-link">See more &#8964;</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Footer Component
         ========================================================================== -->
    <footer class="gs-footer" role="contentinfo">
        <div class="gs-container">
            <div class="gs-footer-grid">
                <!-- Col 1: Find a rental -->
                <div class="gs-footer-col">
                    <h4>Find a rental</h4>
                    <ul class="gs-footer-links">
                        <li><a href="{{ url('/projects') }}">Search for homes</a></li>
                        <li><a href="{{ url('/projects') }}">Homes to rent</a></li>
                        <li><a href="{{ url('/projects') }}">Location guides</a></li>
                    </ul>
                </div>

                <!-- Col 2: Renters resources -->
                <div class="gs-footer-col">
                    <h4>Renters resources</h4>
                    <ul class="gs-footer-links">
                        <li><a href="{{ url('/blogs') }}">Avoid rental scams</a></li>
                        <li><a href="{{ url('/blogs') }}">Renters' resources</a></li>
                        <li><a href="{{ url('/blogs') }}">Renters' rights & resources</a></li>
                        <li><a href="{{ url('/contact-us') }}">Customer help</a></li>
                    </ul>
                </div>

                <!-- Col 3: Company -->
                <div class="gs-footer-col">
                    <h4>Company</h4>
                    <ul class="gs-footer-links">
                        <li><a href="{{ url('/about-us') }}">Why rent with us</a></li>
                        <li><a href="{{ url('/blogs') }}">Greystar Blog</a></li>
                        <li><a href="{{ url('/about-us') }}">Careers at Greystar</a></li>
                        <li><a href="{{ url('/about-us') }}">Business services</a></li>
                    </ul>
                </div>

                <!-- Col 4: Partners & regions -->
                <div class="gs-footer-col">
                    <h4>Partners & regions</h4>
                    <ul class="gs-footer-links">
                        <li><a href="{{ url('/about-us') }}">Regions</a></li>
                        <li><a href="{{ url('/about-us') }}">Product Specialties</a></li>
                    </ul>
                </div>

                <!-- Col 5: Legal & settings -->
                <div class="gs-footer-col">
                    <h4>Legal & settings</h4>
                    <ul class="gs-footer-links">
                        <li><a href="{{ url('/termsconditions') }}">Privacy</a></li>
                        <li><a href="{{ url('/termsconditions') }}">Terms & conditions</a></li>
                        <li><a href="{{ url('/termsconditions') }}">Disclosures & licenses</a></li>
                        <li><a href="{{ url('/termsconditions') }}">DMCA</a></li>
                        <li><a href="#cookie-settings" id="openCookieSettings">Customize Cookie Settings</a></li>
                        <li><a href="{{ url('/termsconditions') }}">Website accessibility</a></li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="gs-footer-divider"></div>

            <!-- Brand Row: White Wordmark + Socials -->
            <div class="gs-footer-brand-row">
                <a href="{{ url('/') }}" aria-label="Greystar Homepage">
                    <img src="{{ asset('Apartments & Homes for Rent _ Greystar/imgi_19_GreystarLogo_Navy_NoTagline.png') }}" alt="Greystar" style="filter: brightness(0) invert(1); height: 26px; width: auto;">
                </a>

                <div class="gs-footer-socials">
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="gs-footer-social-link" aria-label="X (formerly Twitter)">
                        <svg viewBox="0 0 24 24"><path d="M14.893 18.356 6.79 5.626h2.305l8.103 12.73h-2.311zm4.004.3-4.977-7.83 4.914-5.404a.66.66 0 0 0 .159-.459.63.63 0 0 0-.21-.44.633.633 0 0 0-.892.04l-4.678 5.149-3.221-5.06a.62.62 0 0 0-.535-.294H5.638a.64.64 0 0 0-.56.331.628.628 0 0 0 .025.643l4.985 7.83-4.915 5.41a.7.7 0 0 0-.133.21.55.55 0 0 0-.038.249.64.64 0 0 0 .203.445.6.6 0 0 0 .217.128.8.8 0 0 0 .248.038.55.55 0 0 0 .242-.064.6.6 0 0 0 .197-.153l4.679-5.15 3.22 5.061c.058.09.14.166.23.217a.64.64 0 0 0 .305.076h3.82a.66.66 0 0 0 .324-.09.66.66 0 0 0 .236-.24.627.627 0 0 0-.025-.643"/></svg>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="gs-footer-social-link" aria-label="LinkedIn">
                        <svg viewBox="0 0 16 17"><path d="M13.077 3.252H2.923A.923.923 0 0 0 2 4.175v10.154a.923.923 0 0 0 .923.923h10.154a.923.923 0 0 0 .923-.923V4.175a.923.923 0 0 0-.923-.923m0 11.077H2.923V4.175h10.154zm-6.923-6v3.692a.461.461 0 1 1-.923 0V8.33a.462.462 0 0 1 .923 0m5.077 1.615v2.077a.462.462 0 0 1-.923 0V9.944a1.154 1.154 0 0 0-2.308 0v2.077a.461.461 0 1 1-.923 0V8.33a.462.462 0 0 1 .91-.103 2.077 2.077 0 0 1 3.244 1.718m-4.846-3.23a.692.692 0 1 1-1.385 0 .692.692 0 0 1 1.385 0"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="gs-footer-social-link" aria-label="Instagram">
                        <svg viewBox="0 0 16 17"><path d="M8.167 5.906a2.846 2.846 0 1 0 0 5.693 2.846 2.846 0 0 0 0-5.693m0 4.744a1.897 1.897 0 1 1 0-3.795 1.897 1.897 0 0 1 0 3.795m2.846-8.064H5.32A3.324 3.324 0 0 0 2 5.906V11.6a3.324 3.324 0 0 0 3.32 3.32h5.693a3.324 3.324 0 0 0 3.32-3.32V5.906a3.324 3.324 0 0 0-3.32-3.32m2.372 9.013a2.37 2.37 0 0 1-2.372 2.372H5.32a2.37 2.37 0 0 1-2.372-2.372V5.906A2.37 2.37 0 0 1 5.32 3.535h5.692a2.37 2.37 0 0 1 2.372 2.371zm-1.424-5.93a.711.711 0 1 1-1.422 0 .711.711 0 0 1 1.422 0"/></svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="gs-footer-social-link" aria-label="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Copyright -->
            <div class="gs-footer-copyright">&copy; 2026 Greystar Worldwide, LLC</div>

            <!-- Also of Interest -->
            <div class="gs-footer-interest">
                <span>Also of Interest: </span>
                <a href="{{ url('/projects') }}">Apartments for Rent in New York City</a> | 
                <a href="{{ url('/projects') }}">1 Bedroom Apartments for Rent in Charlotte, NC</a> | 
                <a href="{{ url('/projects') }}">Apartments for Rent in Phoenix, AZ</a>
            </div>

            <!-- Legal fine-print & Equal Housing Opportunity -->
            <div class="gs-footer-disclaimer-row">
                <svg class="gs-equal-housing-svg" viewBox="0 0 130 23" aria-label="Equal Housing Opportunity">
                    <path fill="#fff" fill-rule="evenodd" d="M15.995.571.5 8.212v3.59h1.735v10.767H29.64V11.802h2.083v-3.59zm10.292 18.755H5.588v-9.84l10.407-5.325 10.292 5.326z"/>
                    <path fill="#fff" fill-rule="evenodd" d="M20.736 12.958h-9.597V9.486h9.597zM20.736 17.939h-9.597v-3.475h9.597z"/>
                </svg>
                <div>
                    This website is for informational purposes only and does not constitute an offer, solicitation, or recommendation to sell or an offer to purchase any securities, investment products, or investment advisory services. Equal Housing Opportunity. All content, pricing, availability and amenities subject to change without notice. <a href="{{ url('/termsconditions') }}" style="color: #FFFFFF; text-decoration: underline;">Privacy Policy</a>.
                </div>
            </div>
        </div>
    </footer>

    <!-- ==========================================================================
         Cookie Banner Bar
         ========================================================================== -->
    <aside class="gs-cookie-bar" id="gsCookieBar" aria-label="Cookie consent banner">
        <div class="gs-container" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                By clicking "Accept All Cookies", you agree to the storing of cookies on your device to enhance site navigation, analyse site usage, and assist in our marketing efforts. View our <a href="{{ url('/termsconditions') }}">Cookie Notice</a>.
            </div>
            <div class="gs-cookie-buttons">
                <button type="button" class="btn-cookie-settings" id="btnCookieSettings">Customize Settings</button>
                <button type="button" class="btn-cookie-accept" id="btnCookieAccept">Accept All Cookies</button>
            </div>
        </div>
    </aside>

    <!-- Chat Support Inclusion -->
    @include('user.layout.chat')

    <!-- ==========================================================================
         Interactive Logic
         ========================================================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Sticky Frosted Header
            const header = document.getElementById('gsHeader');
            function updateHeaderOnScroll() {
                if (window.scrollY > 30) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            }
            window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
            updateHeaderOnScroll();

            // 2. Slide-out Drawer Menu
            const drawerOverlay = document.getElementById('gsDrawerOverlay');
            const drawerOpenBtn = document.getElementById('gsDrawerOpen');
            const drawerCloseBtn = document.getElementById('gsDrawerClose');

            function openDrawer() {
                drawerOverlay.classList.add('is-active');
                drawerOverlay.setAttribute('aria-hidden', 'false');
                drawerOpenBtn.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                drawerOverlay.classList.remove('is-active');
                drawerOverlay.setAttribute('aria-hidden', 'true');
                drawerOpenBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }

            if (drawerOpenBtn) drawerOpenBtn.addEventListener('click', openDrawer);
            if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
            if (drawerOverlay) {
                drawerOverlay.addEventListener('click', function (e) {
                    if (e.target === drawerOverlay) closeDrawer();
                });
            }

            // Keyboard accessibility (Esc to close)
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && drawerOverlay.classList.contains('is-active')) {
                    closeDrawer();
                }
            });

            // 3. Renters Resources Accordion inside drawer
            const accordionBtn = document.getElementById('rentersAccordionBtn');
            const accordionContent = document.getElementById('rentersAccordionContent');
            if (accordionBtn && accordionContent) {
                accordionBtn.addEventListener('click', function () {
                    const isOpen = accordionContent.classList.contains('is-open');
                    if (isOpen) {
                        accordionContent.classList.remove('is-open');
                        accordionBtn.setAttribute('aria-expanded', 'false');
                    } else {
                        accordionContent.classList.add('is-open');
                        accordionBtn.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            // 4. Heart Favorite Buttons toggle
            document.querySelectorAll('.gs-card-fav-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    this.classList.toggle('is-active');
                    const isFav = this.classList.contains('is-active');
                    this.setAttribute('aria-label', isFav ? 'Remove from favorites' : 'Save to favorites');
                });
            });

            // 5. Cookie Consent Acceptance
            const cookieBar = document.getElementById('gsCookieBar');
            const btnCookieAccept = document.getElementById('btnCookieAccept');
            const btnCookieSettings = document.getElementById('btnCookieSettings');

            if (btnCookieAccept && cookieBar) {
                btnCookieAccept.addEventListener('click', function () {
                    cookieBar.style.display = 'none';
                    try { localStorage.setItem('gs_cookies_accepted', 'true'); } catch (err) {}
                });
            }
            if (btnCookieSettings && cookieBar) {
                btnCookieSettings.addEventListener('click', function () {
                    cookieBar.style.display = 'none';
                });
            }
            try {
                if (localStorage.getItem('gs_cookies_accepted') === 'true') {
                    if (cookieBar) cookieBar.style.display = 'none';
                }
            } catch (err) {}
        });
    </script>
</body>
</html>
