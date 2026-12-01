@extends('user.layout.app-master')
@section('title', 'FAQ & Help Center - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<div class="gs-wallet-app-wrapper" style="min-height: 100vh; background: #F8FAFC; padding-bottom: 95px; font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, sans-serif);">
    <div class="gs-wallet-app-container" style="max-width: 440px; margin: 0 auto; padding: 18px 16px;">

        <!-- ======================================================================
             Top Navigation Bar
             ====================================================================== -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <a href="{{ url('/support') }}" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0A2245; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); border: 1px solid rgba(10, 34, 69, 0.06); text-decoration: none;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <div style="text-align: center;">
                <h1 style="font-size: 18px; font-weight: 800; color: #0A2245; margin: 0; line-height: 1.2;">Help &amp; FAQ</h1>
                <span style="font-size: 11px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">Knowledge Base</span>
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
                20 Knowledge Topics
            </div>

            <h2 style="font-size: 20px; font-weight: 800; line-height: 1.3; margin: 0 0 8px 0; color: #FFFFFF;">
                Frequently Asked Questions
            </h2>
            <p style="font-size: 13px; line-height: 1.6; color: rgba(255, 255, 255, 0.9); margin: 0;">
                Clear guidance on Greystar property lot allocations, deposits, wallet management, and withdrawal policies.
            </p>
        </div>

        <!-- ======================================================================
             Accordion of 20 Verified Questions
             ====================================================================== -->
        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px;" id="faqContainer">
            @php
                $faqs = [
                    'How can I redeem or reset my account?' => 'To redeem or reset your account, ensure that all property tasks assigned to you are completed. Once completed, your balance is unlocked and eligible for immediate redemption.',
                    'Can I register multiple accounts with the same phone number?' => 'No, each telephone number and identity can only be associated with a single verified Greystar account to maintain security and integrity.',
                    'Can I bind the same wallet to another Greystar account?' => 'No, re-binding the same crypto wallet address to multiple user accounts is strictly prohibited by our risk-management policies.',
                    'How can I ensure the security of my account and passwords?' => 'Always maintain confidentiality over your login and wallet passwords. Never share your security credentials or recovery phrases with third parties.',
                    'Can I cancel a property lot package after accepting it?' => 'Once a lot package has been allocated and accepted, cancellation or abandonment is restricted to preserve real estate inventory consistency.',
                    'What are the consequences of inappropriate use of the account?' => 'Any fraudulent activity or violation of Greystar Terms will lead to immediate account suspension and appropriate legal remedies.',
                    'Do I need to verify the deposit address before transferring funds?' => 'Yes, always confirm the designated deposit address through our official Customer Concierge before initiating any blockchain transfer.',
                    'Will Greystar be responsible for transfers to incorrect addresses?' => 'No, blockchain transfers are irreversible. Please double-check your network and wallet address prior to confirming transactions.',
                    'Can I accept data lots with a balance of less than $50?' => 'A minimum available balance of $50 is required to begin lot allocation. Minimum balance redemption is also $50.',
                    'What is the time limit to complete lot evaluations?' => 'Evaluations should typically be completed within 24 hours of assignment. If you require an extension, please contact support.',
                    'How can I contact customer support?' => 'You can reach our dedicated Greystar support team 24/7 via the live chat widget on our website or by contacting your resident concierge.',
                    'What should I do if I forget my password?' => 'Navigate to the Security Center in your profile to update your password, or reach out to Customer Concierge for identity verification and recovery assistance.',
                    'Are there any fees for redeeming my account balance?' => 'Greystar does not charge redemption fees; standard blockchain network gas fees apply depending on the chosen currency.',
                    'Can I update my personal information after registration?' => 'Yes, you can manage your personal details and view verification status in the Profile and Company Information sections.',
                    'What happens if I encounter delays completing a task?' => 'If unexpected delays occur, notify our customer support team so our automated queue system can preserve your account standing.',
                    'Is my personal information secure with Greystar?' => 'Yes, Greystar employs industry-standard 256-bit SSL encryption and strict data-privacy protocols to safeguard your personal information.',
                    'Can I transfer my account balance directly to another user?' => 'Internal user-to-user transfers are not supported. All funds must be redeemed to your personal verified wallet.',
                    'What is the minimum amount required to add funds?' => 'The standard minimum deposit is $50. Always confirm the current receiving address before transferring.',
                    'How can I view my complete transaction history?' => 'You can review all historical deposits, lot commissions, and redemptions directly in the Records and Recharge History tabs.',
                    'What should I do if I encounter a technical issue?' => 'If you experience any issues with our service, tap the Launch Live Chat button below for immediate concierge support.'
                ];
            @endphp

            @foreach ($faqs as $question => $answer)
                <details style="background: #FFFFFF; border-radius: 16px; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 8px rgba(10, 34, 69, 0.03); overflow: hidden; transition: all 0.2s ease;" {{ $loop->first ? 'open' : '' }}>
                    <summary style="padding: 16px 18px; font-size: 13.5px; font-weight: 700; color: #0A2245; cursor: pointer; list-style: none; display: flex; align-items: center; justify-content: space-between; gap: 12px; user-select: none;">
                        <span style="display: flex; align-items: center; gap: 10px;">
                            <span style="width: 22px; height: 22px; border-radius: 50%; background: #EFF6FF; color: #0077D4; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; flex-shrink: 0;">{{ $loop->iteration }}</span>
                            {{ $question }}
                        </span>
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#64748B" stroke-width="2.2" style="flex-shrink: 0; transition: transform 0.2s ease;">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </summary>
                    <div style="padding: 0 18px 16px 48px; font-size: 12.5px; color: #475569; line-height: 1.6; border-top: 1px solid #F1F5F9; margin-top: 4px; padding-top: 12px;">
                        {{ $answer }}
                    </div>
                </details>
            @endforeach
        </div>

        <!-- ======================================================================
             Bottom Live Chat Banner
             ====================================================================== -->
        <div style="background: #FFFFFF; border-radius: 20px; padding: 20px; text-align: center; border: 1px solid rgba(10, 34, 69, 0.06); box-shadow: 0 2px 10px rgba(10, 34, 69, 0.04); margin-bottom: 20px;">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: #EFF6FF; color: #0077D4; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <div style="font-size: 15px; font-weight: 800; color: #0A2245; margin-bottom: 4px;">Still have questions?</div>
            <div style="font-size: 12px; color: #64748B; margin-bottom: 16px;">Our 24/7 Concierge team is here to help you around the clock.</div>
            <button type="button" onclick="openLiveChat()" style="background: #0077D4; color: #FFFFFF; border: none; border-radius: 14px; padding: 12px 24px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(0, 119, 212, 0.25);">
                Launch Live Chat
            </button>
        </div>

    </div>
</div>

<!-- Floating 5-Tab Navigation -->
@include('user.layout.mobile-nav')
@endsection
