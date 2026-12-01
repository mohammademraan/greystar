@extends('user.layout.app-master')
@section('title', 'Terms & Conditions - Greystar')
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
                <h1 style="font-size: 18px; font-weight: 800; color: #0A2245; margin: 0; line-height: 1.2;">Terms &amp; Conditions</h1>
                <span style="font-size: 11px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">Resident Agreement</span>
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
            <div style="position: absolute; right: -25px; bottom: -25px; width: 140px; height: 140px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%); pointer-events: none;"></div>

            <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 12px;">
                Legal &amp; Regulatory Protocol
            </div>

            <h2 style="font-size: 20px; font-weight: 800; line-height: 1.3; margin: 0 0 8px 0; color: #FFFFFF;">
                Greystar User &amp; Allocation Terms
            </h2>
            <p style="font-size: 13px; line-height: 1.6; color: rgba(255, 255, 255, 0.9); margin: 0;">
                Greystar LLC (Registered Entity #511210, 250 Vesey Street, New York, NY) provides exclusive real estate allocation and appraisal services. By using our services, you accept these binding terms.
            </p>
        </div>

        <!-- ======================================================================
             Terms Sections Accordion / Cards Stack
             ====================================================================== -->
        <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 22px;">

            <!-- Section 1 -->
            <div style="background: #FFFFFF; border-radius: 18px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        1
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: #0A2245;">Account Registration &amp; Identity</div>
                </div>
                <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                    <p style="margin: 0 0 8px 0;"><strong>1.1. Age Requirement:</strong> All participants must be at least 18 years old to establish a verified account on Greystar.</p>
                    <p style="margin: 0 0 8px 0;"><strong>1.2. Phone Identity:</strong> Each unique telephone number can only be bound to a single Greystar resident profile.</p>
                    <p style="margin: 0 0 8px 0;"><strong>1.3. Single Wallet Binding:</strong> Re-binding the same crypto payout address across multiple user accounts is strictly prohibited by risk management.</p>
                    <p style="margin: 0;"><strong>1.4. Credential Security:</strong> You are solely responsible for maintaining the confidentiality of your login and withdrawal PIN.</p>
                </div>
            </div>

            <!-- Section 2 -->
            <div style="background: #FFFFFF; border-radius: 18px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        2
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: #0A2245;">Company Policies &amp; Integrity</div>
                </div>
                <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                    <p style="margin: 0 0 8px 0;"><strong>2.1. System Allocation:</strong> Property lot packages are algorithmic. Once assigned, cancellation or abandonment of bookings is strictly restricted to preserve inventory consistency.</p>
                    <p style="margin: 0 0 8px 0;"><strong>2.2. Prohibited Conduct:</strong> Inappropriate account usage, artificial queue manipulation, or syndication will trigger immediate suspension.</p>
                    <p style="margin: 0;"><strong>2.3. Compliance Verification:</strong> Greystar reserves the right to conduct routine identity and KYC security screenings prior to processing high-value disbursements.</p>
                </div>
            </div>

            <!-- Section 3 -->
            <div style="background: #FFFFFF; border-radius: 18px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        3
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: #0A2245;">Data Orders &amp; Properties Optimization</div>
                </div>
                <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                    <p style="margin: 0 0 8px 0;"><strong>3.1. Complete Sequence:</strong> All daily assigned property packages must be completed before account reset or balance redemption.</p>
                    <p style="margin: 0 0 8px 0;"><strong>3.2. Minimum Balance Threshold:</strong> An active working capital balance of at least <strong>$50.00</strong> is required to generate and accept property lots.</p>
                    <p style="margin: 0 0 8px 0;"><strong>3.3. Execution Timeframe:</strong> Allocated lots must be completed within 24 hours of assignment. Extensions must be reported in advance to Customer Concierge.</p>
                    <p style="margin: 0;"><strong>3.4. Ultimate Lots:</strong> Daily allocations may contain 0-3 high-yield Ultimate packages with accelerated commission multiples.</p>
                </div>
            </div>

            <!-- Section 4 -->
            <div style="background: #FFFFFF; border-radius: 18px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: #ECFDF5; color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        4
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: #0A2245;">Redemption &amp; Payout Policy</div>
                </div>
                <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                    <p style="margin: 0 0 8px 0;"><strong>4.1. Eligibility:</strong> Redemption requests are submitted via the secure payout console once all daily tasks have settled.</p>
                    <p style="margin: 0 0 8px 0;"><strong>4.2. Minimum Withdrawal:</strong> Standard minimum payout is <strong>$50.00</strong>, with no fees charged by the company (standard blockchain network gas applies).</p>
                    <p style="margin: 0 0 8px 0;"><strong>4.3. Processing SLA:</strong> Redemption approvals are processed within <strong>20 minutes</strong> during regular concierge operating hours (11:00 - 23:00 EST).</p>
                    <p style="margin: 0;"><strong>4.4. Integrity Score:</strong> Accounts must maintain an integrity credit rating of <strong>100</strong> for automated payout clearance.</p>
                </div>
            </div>

            <!-- Section 5 -->
            <div style="background: #FFFFFF; border-radius: 18px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: #F8FAFC; color: #64748B; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        5
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: #0A2245;">Liability &amp; Dispute Resolution</div>
                </div>
                <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                    <p style="margin: 0 0 8px 0;"><strong>5.1. Blockchain Irreversibility:</strong> Users are responsible for double-checking crypto addresses. Greystar cannot reverse incorrect blockchain transfers.</p>
                    <p style="margin: 0 0 8px 0;"><strong>5.2. Working Capital:</strong> Users are responsible for ensuring sufficient working capital to complete assigned lot packages.</p>
                    <p style="margin: 0;"><strong>5.3. Jurisdiction:</strong> Any arbitration or regulatory dispute will be adjudicated in the state of New York under applicable commercial statutes.</p>
                </div>
            </div>

        </div>

        <!-- ======================================================================
             Support & Questions Card
             ====================================================================== -->
        <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 18px; padding: 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
            <div>
                <div style="font-size: 13px; font-weight: 800; color: #1E3A8A;">Questions About Company Policies?</div>
                <div style="font-size: 11px; color: #3B82F6; margin-top: 2px;">Our concierges are ready to assist you.</div>
            </div>
            <a href="{{ url('/support') }}" style="background: #0077D4; color: #FFFFFF; padding: 10px 16px; border-radius: 12px; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; box-shadow: 0 2px 6px rgba(0, 119, 212, 0.25);">
                Contact Support
            </a>
        </div>

    </div>
</div>

<!-- Floating 5-Tab Navigation -->
@include('user.layout.mobile-nav')
@endsection
