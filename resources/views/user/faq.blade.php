@extends('user.layout.app-master')
@section('title', 'FAQ - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>FAQ</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">FAQ</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-bottom pbottom-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="subheading mb-3 text-center">
                        <h2>Important Notice</h2>
                        <p class="mt-2">FAQ - {{ Auth::user()->name }}</p>
                    </div>
                    <div class="accordion" id="faqAccordion">
                        @foreach([
                            '1. How can I redeem or reset my account?' => 'To redeem or reset your account, you need to ensure that all data orders assigned to you are completed. Once you have completed your order, you will be eligible to redeem or reset your account.',
                            '2. Can I register multiple accounts with the same phone number?' => 'No, each phone number can only be registered to one account.',
                            '3. Can I bind the same wallet to another platform account?' => 'No, re-binding the same wallet to another platform account is not allowed. Appropriate action will be taken.',
                            '4. How can I ensure the security of my account and redemption passwords?' => 'It is important to keep your account and redemption passwords confidential. The platform will not be liable for any damages caused due to negligence in protecting your passwords.',
                            '5. Can I change or cancel a data package after accepting it?' => 'No, once a data package is accepted, changes, cancellations, or abandonment of data are strictly prohibited.',
                            '6. What are the consequences of inappropriate use of the account?' => 'Any inappropriate use of the account will result in legal action.',
                            '7. Do I need to verify the recharge address before making funds transfer?' => 'Yes, it is advised to verify the recharge address with customer service before making any funds transfer.',
                            '8. Will LegendRise be responsible for errors in transferring funds to the wrong recharge address?' => 'No, LegendRise will not be held responsible for any errors resulting from transferring funds to the wrong recharge address.',
                            '9. Can I accept data entry with a balance of less than 50 Views?' => 'No, accounts with a balance of less than 50 Views cannot accept data entry. Make sure to have a balance of at least 50 Views before accepting any data entry. The minimum Redemption is 50 Views.',
                            '10. What is the time limit to complete the data entry?' => 'Data entry must be completed within one day of acceptance. If unable to complete within one day, inform customer service immediately.',
                            '11. How can I contact customer support?' => 'You can contact customer support through the live chat feature available on the platform or by sending an email to support@legendrise.com.',
                            '12. What should I do if I forget my password?' => 'If you forget your password, click on the "Forgot Password" link on the login page and follow the instructions to reset it.',
                            '13. Are there any fees for redeeming my account balance?' => 'Yes, a small transaction fee may apply when redeeming your account balance. The exact fee will be displayed during the redemption process.',
                            '14. Can I update my personal information after registration?' => 'Yes, you can update your personal information by navigating to the "Profile" section in your account settings.',
                            '15. What happens if I fail to complete a data entry task on time?' => 'Failure to complete a data entry task on time may result in penalties or restrictions on your account. Please inform customer service if you are unable to complete a task.',
                            '16. Is my personal information secure on the platform?' => 'Yes, LegendRise uses advanced encryption and security measures to protect your personal information. Please ensure you also follow best practices to keep your account secure.',
                            '17. Can I transfer my account balance to another user?' => 'No, transferring account balances between users is not allowed on the platform.',
                            '18. What is the minimum amount required to recharge my account?' => 'The minimum recharge amount is $10. Please ensure you verify the recharge address before making any transfers.',
                            '19. How can I view my transaction history?' => 'You can view your transaction history by navigating to the "Transactions" section in your account dashboard.',
                            '20. What should I do if I encounter a technical issue on the platform?' => 'If you encounter a technical issue, please contact customer support immediately through live chat or email.'
                        ] as $question => $answer)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $loop->index }}">
                                        {{ $question }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        {{ $answer }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
