@extends('user.layout.app-master')
@section('title', 'Get In Touch - Greystar')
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
                            <li class="active">Get In Touch</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-bottom pbottom-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10 text-center">
                    <img src="{{ asset('images/service-banner.png') }}" alt="Live Chat Icon" class="img-fluid mb-4" style="max-width: 240px;">
                    <h1>Contact us with Livechat</h1>
                    <p>Has problem? Contact us now</p>
                    <p>Consultant Operation Time:</p>
                    <p>10:00 - 22:00</p>
                    <button class="btn btn-primary" onclick="openLiveChat()">I need Legends Support â†’</button>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
