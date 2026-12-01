@extends('user.layout.app-master')
@section('title', 'Company Information - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<div class="gs-wallet-app-wrapper" style="min-height: 100vh; background: #F8FAFC; padding-bottom: 95px; font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, sans-serif);">
    <div class="gs-wallet-app-container" style="max-width: 440px; margin: 0 auto; padding: 18px 16px;">

        <!-- ======================================================================
             Top Navigation Bar
             ====================================================================== -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <a href="{{ url('/profile') }}" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0A2245; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); border: 1px solid rgba(10, 34, 69, 0.06); text-decoration: none;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <div style="text-align: center;">
                <h1 style="font-size: 18px; font-weight: 800; color: #0A2245; margin: 0; line-height: 1.2;">Company Info</h1>
                <span style="font-size: 11px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">Global Real Estate Leader</span>
            </div>

            <a href="{{ url('/support') }}" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0077D4; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); border: 1px solid rgba(10, 34, 69, 0.06); text-decoration: none;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </a>
        </div>

        <!-- ======================================================================
             Hero Overview Card
             ====================================================================== -->
        <div style="background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%); border-radius: 24px; padding: 22px 20px; color: #FFFFFF; box-shadow: 0 10px 25px rgba(0, 119, 212, 0.22); margin-bottom: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -30px; bottom: -30px; width: 140px; height: 140px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%); pointer-events: none;"></div>

            <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 14px;">
                Established 1993
            </div>

            <h2 style="font-size: 20px; font-weight: 800; line-height: 1.3; margin: 0 0 10px 0; color: #FFFFFF;">
                Shaping Exceptional Living Spaces Worldwide
            </h2>
            <p style="font-size: 13px; line-height: 1.6; color: rgba(255, 255, 255, 0.9); margin: 0;">
                Greystar is a fully integrated global real estate company providing world-class investment management, property development, and rental community services.
            </p>
        </div>

        <!-- ======================================================================
             4 Key Metrics Statistics Grid
             ====================================================================== -->
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 22px;">
            <div style="background: #FFFFFF; border-radius: 18px; padding: 16px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: #0077D4; line-height: 1.2;">850K+</div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 4px;">Units Managed</div>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 16px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: #0A2245; line-height: 1.2;">$75B+</div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 4px;">Gross AUM</div>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 16px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: #0077D4; line-height: 1.2;">240+</div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 4px;">Global Markets</div>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 16px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: #0A2245; line-height: 1.2;">30+</div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 4px;">Years Leadership</div>
            </div>
        </div>

        <!-- ======================================================================
             Pillars of Excellence
             ====================================================================== -->
        <div style="background: #FFFFFF; border-radius: 20px; padding: 20px 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 10px rgba(10, 34, 69, 0.04); margin-bottom: 20px;">
            <div style="font-size: 14px; font-weight: 800; color: #0A2245; margin-bottom: 16px;">Core Values &amp; Mission</div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Pillar 1: Integrity -->
                <div style="display: flex; gap: 14px; align-items: flex-start;">
                    <div style="width: 40px; height: 40px; border-radius: 12px; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0A2245; margin-bottom: 2px;">Integrity &amp; Trust</div>
                        <div style="font-size: 12px; color: #64748B; line-height: 1.5;">We conduct business with uncompromising honesty, rigorous fiduciary ethics, and complete transparency.</div>
                    </div>
                </div>

                <!-- Pillar 2: Excellence -->
                <div style="display: flex; gap: 14px; align-items: flex-start;">
                    <div style="width: 40px; height: 40px; border-radius: 12px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="7"></circle>
                            <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0A2245; margin-bottom: 2px;">Operational Excellence</div>
                        <div style="font-size: 12px; color: #64748B; line-height: 1.5;">Setting industry-defining benchmarks in modern apartment living, resident hospitality, and portfolio yield.</div>
                    </div>
                </div>

                <!-- Pillar 3: People & Community -->
                <div style="display: flex; gap: 14px; align-items: flex-start;">
                    <div style="width: 40px; height: 40px; border-radius: 12px; background: #F0FDF4; color: #10B981; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0A2245; margin-bottom: 2px;">Community Stewardship</div>
                        <div style="font-size: 12px; color: #64748B; line-height: 1.5;">Empowering residents, supporting neighborhood vitality, and providing continuous care across all territories.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================================
             Corporate Governance & Registration
             ====================================================================== -->
        <div style="background: #FFFFFF; border-radius: 20px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 10px rgba(10, 34, 69, 0.04); margin-bottom: 20px;">
            <div style="font-size: 14px; font-weight: 800; color: #0A2245; margin-bottom: 12px;">Corporate Identity &amp; Licensing</div>

            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 12px; color: #475569;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #F1F5F9; padding-bottom: 8px;">
                    <span style="color: #64748B;">Global Headquarters:</span>
                    <strong style="color: #0A2245;">Charleston, South Carolina, USA</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #F1F5F9; padding-bottom: 8px;">
                    <span style="color: #64748B;">Registered Entity:</span>
                    <strong style="color: #0A2245;">Greystar Real Estate Partners, LLC</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #F1F5F9; padding-bottom: 8px;">
                    <span style="color: #64748B;">Entity Registration No.:</span>
                    <strong style="color: #0077D4; font-family: monospace;">#511210</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748B;">Principal Regional Hubs:</span>
                    <strong style="color: #0A2245;">New York &bull; London &bull; Tokyo &bull; Sydney</strong>
                </div>
            </div>
        </div>

        <!-- Back to Profile Action Button -->
        <a href="{{ url('/profile') }}" style="display: block; width: 100%; text-align: center; background: #FFFFFF; color: #0A2245; border: 1px solid rgba(10, 34, 69, 0.12); border-radius: 16px; padding: 14px; font-size: 14px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 6px rgba(10, 34, 69, 0.04);">
            Return to Profile Dashboard
        </a>

    </div>
</div>

<!-- Floating 5-Tab Navigation -->
@include('user.layout.mobile-nav')
@endsection
