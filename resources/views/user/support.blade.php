@extends('user.layout.app-master')
@section('title', 'Customer Support - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<div class="gs-wallet-app-wrapper" style="min-height: 100vh; background: #F8FAFC; padding-bottom: 95px; font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, sans-serif);">
    <div class="gs-wallet-app-container" style="max-width: 440px; margin: 0 auto; padding: 18px 16px;">

        <!-- ======================================================================
             Top Navigation Bar
             ====================================================================== -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <a href="{{ url('/dashboard') }}" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0A2245; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); border: 1px solid rgba(10, 34, 69, 0.06); text-decoration: none; transition: transform 0.15s ease;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <div style="text-align: center;">
                <h1 style="font-size: 18px; font-weight: 800; color: #0A2245; margin: 0; line-height: 1.2;">Customer Support</h1>
                <span style="font-size: 11px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">24/7 Dedicated Concierge</span>
            </div>

            <a href="{{ url('/profile') }}" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0077D4; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); border: 1px solid rgba(10, 34, 69, 0.06); text-decoration: none;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </a>
        </div>

        <!-- Session Alert Notification -->
        @if (session('blc_message'))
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
                        <div class="gs-toast-kicker">Concierge Desk</div>
                        <div class="gs-toast-msg">{{ session('blc_message') }}</div>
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

        @if (session('status'))
            <div class="gs-modern-toast gs-toast-success alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Success</div>
                        <div class="gs-toast-msg">{{ session('status') }}</div>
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

        <!-- ======================================================================
             Concierge Live Hero Card
             ====================================================================== -->
        <div style="background: linear-gradient(135deg, #0A2245 0%, #0077D4 100%); border-radius: 24px; padding: 22px 20px; color: #FFFFFF; box-shadow: 0 10px 25px rgba(0, 119, 212, 0.22); margin-bottom: 20px; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -25px; bottom: -25px; width: 140px; height: 140px; border-radius: 50%; background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%); pointer-events: none;"></div>

            <!-- Top Pill Row -->
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(8px); padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #10B981; box-shadow: 0 0 8px #10B981; display: inline-block;"></span>
                    Online Concierge
                </div>
                <span style="font-size: 11px; color: rgba(255, 255, 255, 0.85); font-weight: 600;">Avg. Response &lt; 2m</span>
            </div>

            <h2 style="font-size: 21px; font-weight: 800; line-height: 1.3; margin: 0 0 8px 0; color: #FFFFFF;">
                Need Assistance With Your Account?
            </h2>
            <p style="font-size: 13px; line-height: 1.6; color: rgba(255, 255, 255, 0.88); margin: 0 0 20px 0;">
                Our specialized resident concierges are available 24/7 to provide immediate help with deposit clearing, lot allocations, and redemption approvals.
            </p>

            <!-- Primary Live Chat Action Button -->
            <button type="button" onclick="openLiveChat()" style="width: 100%; background: #FFFFFF; color: #0077D4; border: none; border-radius: 16px; padding: 14px 18px; font-size: 15px; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12); cursor: pointer; transition: transform 0.15s ease;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#0077D4" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                Launch Live Concierge Chat
            </button>
        </div>

        <!-- ======================================================================
             Service Guarantee 3-Column Metrics
             ====================================================================== -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 22px;">
            <div style="background: #FFFFFF; border-radius: 16px; padding: 14px 10px; text-align: center; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <div style="font-size: 13px; font-weight: 800; color: #0A2245;">24/7</div>
                <div style="font-size: 11px; color: #64748B; font-weight: 600;">Active Shifts</div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 14px 10px; text-align: center; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #ECFDF5; color: #10B981; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </div>
                <div style="font-size: 13px; font-weight: 800; color: #0A2245;">&lt; 2 Mins</div>
                <div style="font-size: 11px; color: #64748B; font-weight: 600;">Speed</div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 14px 10px; text-align: center; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #F8FAFC; color: #64748B; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <div style="font-size: 13px; font-weight: 800; color: #0A2245;">256-Bit</div>
                <div style="font-size: 11px; color: #64748B; font-weight: 600;">SSL Encrypted</div>
            </div>
        </div>

        <!-- ======================================================================
             Common Topics & Quick Links
             ====================================================================== -->
        <div style="background: #FFFFFF; border-radius: 20px; padding: 18px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 10px rgba(10, 34, 69, 0.04); margin-bottom: 20px;">
            <div style="font-size: 14px; font-weight: 800; color: #0A2245; margin-bottom: 14px;">Frequently Handled Requests</div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <!-- Item 1: FAQ Knowledge Base -->
                <a href="{{ url('/faq') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 14px; background: #F8FAFC; text-decoration: none; border: 1px solid rgba(10, 34, 69, 0.04); transition: background 0.15s ease;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #0A2245;">Knowledge Base &amp; FAQ</div>
                            <div style="font-size: 11px; color: #64748B;">Answers to 20 top resident inquiries</div>
                        </div>
                    </div>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94A3B8" stroke-width="2.2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                <!-- Item 2: Deposit Clearing Inquiries -->
                <a href="{{ url('/recharge') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 14px; background: #F8FAFC; text-decoration: none; border: 1px solid rgba(10, 34, 69, 0.04);">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: #F0FDF4; color: #10B981; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #0A2245;">Deposit &amp; Top Up Assistance</div>
                            <div style="font-size: 11px; color: #64748B;">Confirm receiving crypto addresses</div>
                        </div>
                    </div>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94A3B8" stroke-width="2.2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                <!-- Item 3: Withdrawal Verification -->
                <a href="{{ url('/redemption') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 14px; background: #F8FAFC; text-decoration: none; border: 1px solid rgba(10, 34, 69, 0.04);">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <line x1="6" y1="12" x2="18" y2="12"></line>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #0A2245;">Withdrawal &amp; Wallet Binding</div>
                            <div style="font-size: 11px; color: #64748B;">Status of blockchain redemptions</div>
                        </div>
                    </div>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94A3B8" stroke-width="2.2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>

                <!-- Item 4: Terms & Policies -->
                <a href="{{ url('/termsconditions') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 14px; background: #F8FAFC; text-decoration: none; border: 1px solid rgba(10, 34, 69, 0.04);">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 34px; height: 34px; border-radius: 10px; background: #F1F5F9; color: #475569; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #0A2245;">Terms &amp; Conditions</div>
                            <div style="font-size: 11px; color: #64748B;">Company policies and account rules</div>
                        </div>
                    </div>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94A3B8" stroke-width="2.2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>
        </div>

        <!-- ======================================================================
             Security Advisory Pill
             ====================================================================== -->
        <div style="background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 16px; padding: 14px 16px; display: flex; align-items: flex-start; gap: 12px;">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#D97706" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            <div style="font-size: 12px; color: #92400E; line-height: 1.5;">
                <strong>Security Reminder:</strong> Official Greystar Concierges will never ask for your wallet private keys, mnemonic seed phrase, or withdrawal passwords.
            </div>
        </div>

    </div>
</div>

<!-- Floating 5-Tab Navigation -->
@include('user.layout.mobile-nav')
@endsection
