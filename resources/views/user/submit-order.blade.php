@extends('user.layout.app-master')
@section('title', 'Lot Evaluation - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
@php
    $userName = Auth::user()->name ?? 'Partner';
@endphp

<!-- ==========================================================================
     LOT EVALUATION APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header: Back Button + Title + Support & Profile Icon Buttons -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/data-optimization') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Properties Optimization" title="Back to Properties Optimization">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">Lot Evaluation</h1>
                    <p class="gs-wallet-subgreeting">Algorithm Appraisal Console</p>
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

        <!-- Flash / Error Alerts -->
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

        @if (!empty($orderData) && count($orderData) > 0)
            @foreach($orderData as $data)
                @php
                    $allPhotos = [];
                    if (!empty($data['image'])) {
                        $allPhotos[] = $data['image'];
                    }
                    if (!empty($data['gallery_images'])) {
                        foreach ($data['gallery_images'] as $gImg) {
                            $allPhotos[] = $gImg->image;
                        }
                    }
                @endphp
                <!-- 2. Allocated Property Showcase Card -->
                <section class="gs-eval-property-card">
                    <!-- Image with Floating Price Pill & Overlay -->
                    <div class="gs-eval-img-wrap">
                        @if (count($allPhotos) > 1)
                            <div id="evalCarousel_{{ $data['order']->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3500" style="height: 100%;">
                                <div class="carousel-inner" style="height: 100%;">
                                    @foreach ($allPhotos as $pIdx => $photoFile)
                                        <div class="carousel-item {{ $pIdx === 0 ? 'active' : '' }}" style="height: 100%;">
                                            <img src="{{ asset('OrderImages/' . $photoFile) }}"
                                                 alt="{{ $data['order']->title }}"
                                                 class="gs-eval-img"
                                                 loading="lazy"
                                                 onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Controls -->
                                <button class="carousel-control-prev" type="button" data-bs-target="#evalCarousel_{{ $data['order']->id }}" data-bs-slide="prev" style="width: 40px; z-index: 10; opacity: 0.85;">
                                    <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 22px; height: 22px;"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#evalCarousel_{{ $data['order']->id }}" data-bs-slide="next" style="width: 40px; z-index: 10; opacity: 0.85;">
                                    <span class="carousel-control-next-icon" aria-hidden="true" style="width: 22px; height: 22px;"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>

                                <!-- Photos Count Pill -->
                                <span style="position: absolute; top: 12px; left: 12px; background: rgba(10, 34, 69, 0.78); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; z-index: 10; backdrop-filter: blur(4px);">
                                    <i class="fa fa-camera me-1"></i> {{ count($allPhotos) }} Photos
                                </span>
                            </div>
                        @else
                            <img src="{{ asset('OrderImages/'.$data['image']) }}"
                                 alt="{{ $data['order']->title }}"
                                 class="gs-eval-img"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                        @endif

                        <!-- Floating Price Tag -->
                        <span class="gs-eval-price-badge">
                            ${{ number_format($data['price'], 2) }}
                        </span>

                        <!-- Bottom Overlay -->
                        <div class="gs-eval-img-footer">
                            <span><i class="fa fa-map-marker text-warning me-1"></i> Verified Property Asset</span>
                            <span class="gs-eval-lot-chip">Order #{{ $data['order']->id }}</span>
                        </div>
                    </div>

                    <!-- Property Details -->
                    <div class="gs-eval-details">
                        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                            <span class="gs-opt-badge gs-badge-mint">Class-A Evaluation</span>
                            <span class="gs-eval-verified-text">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Active Algorithm Lot
                            </span>
                        </div>
                        <h2 class="gs-eval-prop-title">{{ $data['order']->title }}</h2>
                        <p class="gs-eval-prop-desc">{{ $data['order']->description ?? 'Premium residential asset selected for algorithmic appraisal and commission settlement.' }}</p>
                    </div>
                </section>

                <!-- 3. Yield & Financial Breakdown (3 Stats Row) -->
                <section class="gs-eval-metrics-row">
                    <!-- 1. Property Value -->
                    <div class="gs-eval-stat-box">
                        <span class="gs-eval-stat-label">Property Value</span>
                        <span class="gs-eval-stat-val text-primary" style="color: #0077D4 !important;">${{ number_format($data['price'], 2) }}</span>
                        <span class="gs-eval-stat-hint">Asset base cost</span>
                    </div>

                    <!-- 2. Yield Commission -->
                    <div class="gs-eval-stat-box">
                        <span class="gs-eval-stat-label">Yield Commission</span>
                        <span class="gs-eval-stat-val text-success">+${{ number_format($data['commission'], 2) }}</span>
                        <span class="gs-eval-stat-hint text-success">&bull; Instant credit</span>
                    </div>

                    <!-- 3. Net Total Settlement / Margin Required -->
                    <div class="gs-eval-stat-box">
                        <span class="gs-eval-stat-label">{{ $data['overpriced_amount'] > 0 ? 'Margin Needed' : 'Total Return' }}</span>
                        <span class="gs-eval-stat-val {{ $data['overpriced_amount'] > 0 ? 'text-danger' : 'text-dark' }}">
                            {{ $data['overpriced_amount'] > 0 ? '-$' : '$' }}{{ number_format(abs($data['overpriced_amount'] > 0 ? $data['overpriced_amount'] : $data['total_value']), 2) }}
                        </span>
                        <span class="gs-eval-stat-hint">{{ $data['overpriced_amount'] > 0 ? 'Top up required' : 'Net payout' }}</span>
                    </div>
                </section>

                <!-- 4. Interactive Appraisal & Submission Console -->
                <section class="gs-eval-form-card">
                    <div class="gs-section-header mb-3">
                        <h2 class="gs-section-title" style="font-size: 17px;">Appraisal Assessment</h2>
                        <span class="gs-section-link">Algorithm Review</span>
                    </div>

                    <!-- Star Quality Rating -->
                    <div class="gs-form-group mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="gs-form-label mb-0">Quality Rating Score</label>
                            <span class="gs-rating-indicator">5.0 / 5.0 (Top Quality)</span>
                        </div>
                        <div class="gs-rating-stars">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}-{{ $data['order']->id }}" name="rating-{{ $data['order']->id }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                <label for="star{{ $i }}-{{ $data['order']->id }}" class="star" title="{{ $i }} Stars">&#9733;</label>
                            @endfor
                        </div>
                    </div>

                    <!-- Professional Feedback Select -->
                    <div class="gs-form-group mb-4">
                        <label for="feedback-{{ $data['order']->id }}" class="gs-form-label">Professional Appraisal Quote</label>
                        <div class="gs-select-wrap">
                            <select id="feedback-{{ $data['order']->id }}" name="feedback" class="gs-feedback-select">
                                <option value="The architecture here is absolutely breathtaking, Modern elegance meets timeless charm.">The architecture here is absolutely breathtaking, Modern elegance meets timeless charm.</option>
                                <option value="Every corner of this property feels like it belongs on a postcard.">Every corner of this property feels like it belongs on a postcard.</option>
                                <option value="The building's design is a perfect blend of innovation and tradition.">The building's design is a perfect blend of innovation and tradition.</option>
                                <option value="Can't get over how stunning the lobby looks, pure luxury from the first step in.">Can't get over how stunning the lobby looks, pure luxury from the first step in.</option>
                                <option value="This community defines what comfort and class should feel like.">This community defines what comfort and class should feel like.</option>
                                <option value="Every detail in the apartment is thoughtfully placed, true excellence!">Every detail in the apartment is thoughtfully placed, true excellence!</option>
                                <option value="The exterior alone deserves a standing ovation, what a striking structure.">The exterior alone deserves a standing ovation, what a striking structure.</option>
                                <option value="This residence really knows how to make you feel right at home.">This residence really knows how to make you feel right at home.</option>
                                <option value="Sleek, stylish, and so vibrant, loved every bit of it.">Sleek, stylish, and so vibrant, loved every bit of it.</option>
                                <option value="A masterclass in modern residential architecture, can't stop staring!">A masterclass in modern residential architecture, can't stop staring!</option>
                                <option value="The views from the top floor? Absolutely worth every penny.">The views from the top floor? Absolutely worth every penny.</option>
                                <option value="Everything here screams excellence, interior, service, and vibe.">Everything here screams excellence, interior, service, and vibe.</option>
                                <option value="They really paid attention to aesthetic and comfort equally.">They really paid attention to aesthetic and comfort equally.</option>
                                <option value="From the finishes to the high ceilings, this place is a dream.">From the finishes to the high ceilings, this place is a dream.</option>
                                <option value="An ideal mix of luxury, comfort, and world-class community amenities.">An ideal mix of luxury, comfort, and world-class community amenities.</option>
                                <option value="This building's design could easily be featured in an architectural magazine.">This building's design could easily be featured in an architectural magazine.</option>
                                <option value="I felt like I walked into a showcase home, too gorgeous to be real.">I felt like I walked into a showcase home, too gorgeous to be real.</option>
                                <option value="This is what luxury living should always look and feel like.">This is what luxury living should always look and feel like.</option>
                                <option value="The atmosphere here is peaceful, yet rich with character.">The atmosphere here is peaceful, yet rich with character.</option>
                                <option value="Exceptional design and flawless amenities, highly recommend!">Exceptional design and flawless amenities, highly recommend!</option>
                                <option value="Each floor tells a story through its decor, absolutely loved it.">Each floor tells a story through its decor, absolutely loved it.</option>
                                <option value="I'd live here if they let me, yes, it's that good.">I'd live here if they let me, yes, it's that good.</option>
                                <option value="Everything is picture-perfect, down to the hallway lighting.">Everything is picture-perfect, down to the hallway lighting.</option>
                                <option value="An unforgettable experience in a beautifully built space.">An unforgettable experience in a beautifully built space.</option>
                                <option value="The attention to detail makes this place truly special.">The attention to detail makes this place truly special.</option>
                                <option value="A gem in the heart of the city, what a beautiful structure.">A gem in the heart of the city, what a beautiful structure.</option>
                                <option value="So much more than a building, it's an experience.">So much more than a building, it's an experience.</option>
                                <option value="The perfect stay for those who appreciate luxury with taste.">The perfect stay for those who appreciate luxury with taste.</option>
                                <option value="The mix of textures, tones, and materials is interior goals.">The mix of textures, tones, and materials is interior goals.</option>
                                <option value="Loved the cozy ambiance and top-tier design elements.">Loved the cozy ambiance and top-tier design elements.</option>
                                <option value="Felt like I was living in an architectural spread, so chic!">Felt like I was living in an architectural spread, so chic!</option>
                                <option value="Stylish, sleek, and surprisingly warm for a modern build.">Stylish, sleek, and surprisingly warm for a modern build.</option>
                                <option value="This place deserves awards for both looks and hospitality.">This place deserves awards for both looks and hospitality.</option>
                                <option value="The rooftop deck adds a whole new level of wow.">The rooftop deck adds a whole new level of wow.</option>
                                <option value="Even the elevator ride felt luxurious, attention to detail!">Even the elevator ride felt luxurious, attention to detail!</option>
                                <option value="A perfect blend of art, architecture, and comfort.">A perfect blend of art, architecture, and comfort.</option>
                                <option value="I came for the tour and stayed for the vibes.">I came for the tour and stayed for the vibes.</option>
                                <option value="The building lights up beautifully at night, what a sight!">The building lights up beautifully at night, what a sight!</option>
                                <option value="I'd lease here just for the lounge vibes alone.">I'd lease here just for the lounge vibes alone.</option>
                                <option value="One of the most beautifully designed communities I've ever seen.">One of the most beautifully designed communities I've ever seen.</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submission Form Button -->
                    <form action="{{ $data['overpriced_amount'] <= 0 ? route('submit.order') : route('support') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $data['order']->id }}">
                        <input type="hidden" name="commission" value="{{ $data['commission'] }}">
                        <button type="submit" class="gs-btn-submit-eval {{ $data['overpriced_amount'] > 0 ? 'gs-btn-submit-warning' : '' }}">
                            <span>{{ $data['overpriced_amount'] <= 0 ? 'Submit Property Evaluation' : 'Contact Concierge Support' }}</span>
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </form>
                </section>
            @endforeach
        @else
            <!-- Empty State -->
            <div class="gs-eval-empty-card">
                <div class="gs-eval-empty-icon-wrap">
                    <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="#0077D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                        <path d="M9 14l2 2 4-4"></path>
                    </svg>
                </div>
                <h3 class="gs-eval-empty-title">No Pending Lot Assignment</h3>
                <p class="gs-eval-empty-desc">You currently have no active lots awaiting evaluation. Return to the properties optimization dashboard to generate your next property allocation.</p>
                <a href="{{ route('data-optimization') }}" class="gs-btn-submit-eval">
                    <span>Go to Properties Optimization</span>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        @endif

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
        gap: 18px;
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
    .gs-alert-danger { background: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626; }

    /* ==========================================================================
       2. Allocated Property Showcase Card
       ========================================================================== */
    .gs-eval-property-card {
        background: #FFFFFF;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 6px 20px rgba(10, 34, 69, 0.06);
    }

    .gs-eval-img-wrap {
        position: relative;
        height: 190px;
        background: #0A2245;
        overflow: hidden;
    }

    .gs-eval-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gs-eval-price-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0, 119, 212, 0.92);
        backdrop-filter: blur(8px);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 800;
        padding: 5px 13px;
        border-radius: 999px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .gs-eval-img-footer {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 8px 14px;
        background: linear-gradient(to top, rgba(10, 34, 69, 0.88), transparent);
        color: #FFFFFF;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-eval-lot-chip {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 10.5px;
    }

    .gs-eval-details {
        padding: 16px 18px 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .gs-opt-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .gs-badge-mint { background: #DCFCE7; color: #059669; }

    .gs-eval-verified-text {
        font-size: 11px;
        color: #64748B;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
    }

    .gs-eval-prop-title {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        margin: 2px 0 0 0;
        letter-spacing: -0.015em;
        line-height: 1.25;
    }

    .gs-eval-prop-desc {
        font-size: 12.5px;
        color: #64748B;
        margin: 0;
        line-height: 1.5;
    }

    /* ==========================================================================
       3. Yield & Financial Breakdown (3 Stats Row)
       ========================================================================== */
    .gs-eval-metrics-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .gs-eval-stat-box {
        background: #FFFFFF;
        border-radius: 18px;
        padding: 12px 10px;
        border: 1px solid rgba(10, 34, 69, 0.07);
        box-shadow: 0 4px 12px rgba(10, 34, 69, 0.03);
        display: flex;
        flex-direction: column;
        gap: 4px;
        text-align: center;
    }

    .gs-eval-stat-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748B;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }

    .gs-eval-stat-val {
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .gs-eval-stat-hint {
        font-size: 10px;
        color: #94A3B8;
        font-weight: 500;
        white-space: nowrap;
    }

    /* ==========================================================================
       4. Appraisal Form Card & Interactive Elements
       ========================================================================== */
    .gs-eval-form-card {
        background: #FFFFFF;
        border-radius: 24px;
        padding: 18px 18px 20px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 6px 20px rgba(10, 34, 69, 0.05);
    }

    .gs-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gs-section-title {
        font-size: 18px;
        font-weight: 800;
        color: #111827;
        margin: 0;
        letter-spacing: -0.015em;
    }

    .gs-section-link {
        font-size: 12.5px;
        font-weight: 700;
        color: #0077D4;
        text-decoration: none !important;
    }

    .gs-form-group {
        display: flex;
        flex-direction: column;
    }

    .gs-form-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    .gs-rating-indicator {
        font-size: 11.5px;
        font-weight: 700;
        color: #D97706;
    }

    /* CSS Star Rating */
    .gs-rating-stars {
        display: inline-flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
        background: #F8FAFC;
        padding: 10px 14px;
        border-radius: 16px;
        border: 1px solid #E2E8F0;
    }

    .gs-rating-stars input {
        display: none;
    }

    .gs-rating-stars label {
        font-size: 30px;
        color: #D1D5DB;
        cursor: pointer;
        transition: color 0.15s ease, transform 0.15s ease;
        line-height: 1;
        margin: 0;
        -webkit-tap-highlight-color: transparent;
    }

    .gs-rating-stars label:hover,
    .gs-rating-stars label:hover ~ label,
    .gs-rating-stars input:checked ~ label {
        color: #F59E0B;
    }

    .gs-rating-stars label:active {
        transform: scale(1.15);
    }

    /* Select Dropdown */
    .gs-select-wrap {
        position: relative;
    }

    .gs-feedback-select {
        width: 100%;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 12px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #1E293B;
        outline: none;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' width='16' height='16' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
        padding-right: 38px;
    }

    .gs-feedback-select:focus {
        border-color: #0077D4;
        box-shadow: 0 0 0 3px rgba(0, 119, 212, 0.15);
    }

    /* Primary CTA Submit Button */
    .gs-btn-submit-eval {
        width: 100%;
        background: linear-gradient(135deg, #0077D4 0%, #005FA8 100%);
        color: #FFFFFF !important;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -0.01em;
        padding: 14px 20px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(0, 119, 212, 0.3);
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        -webkit-tap-highlight-color: transparent;
        border: none;
        cursor: pointer;
    }

    .gs-btn-submit-eval:hover {
        background: linear-gradient(135deg, #0066B8 0%, #004F8C 100%);
        box-shadow: 0 8px 24px rgba(0, 119, 212, 0.4);
        color: #FFFFFF !important;
    }

    .gs-btn-submit-eval:active {
        transform: scale(0.97);
    }

    .gs-btn-submit-warning {
        background: linear-gradient(135deg, #D97706 0%, #B45309 100%) !important;
        box-shadow: 0 6px 18px rgba(217, 119, 6, 0.35) !important;
    }

    /* Empty State */
    .gs-eval-empty-card {
        background: #FFFFFF;
        border-radius: 28px;
        padding: 40px 24px;
        text-align: center;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 8px 24px rgba(10, 34, 69, 0.04);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .gs-eval-empty-icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #EFF6FF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 4px;
    }

    .gs-eval-empty-title {
        font-size: 20px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .gs-eval-empty-desc {
        font-size: 13.5px;
        color: #64748B;
        max-width: 320px;
        margin: 0 0 12px 0;
        line-height: 1.5;
    }
</style>

@endsection