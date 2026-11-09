@extends('user.layout.app-master')
@section('title', 'Support - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Get In Touch</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Support</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-bottom pbottom-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if (session('blc_message'))
                        <div class="alert alert-info">{{ session('blc_message') }}</div>
                    @endif
                    <div class="text-center">
                        <img src="{{ asset('assets/images/support.jpg') }}" alt="Service Banner" class="img-fluid mb-4">
                    </div>
                    <div class="paragraph-section">
                        <p>
                            Experience global support at its finest with Greystar. Purchase and rent securely and luxuriously, knowing that our dedicated team is poised to handle your requests promptly and proficiently.<br><br>
                            Our worldwide team comprises top-tier concierges and trusted partners. Stay seamlessly connected with personal assistants who effortlessly secure the best conditions and tailor the perfect offer for you.<br><br>
                            Consultant Operation Time: 11:00-23:00
                        </p>
                    </div>
                    <div class="button-section text-center">
                        <button class="btn-primary-line add-funds-btn" onclick="openLiveChat()">Direct to LiveChat</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
