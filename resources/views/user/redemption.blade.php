@extends('user.layout.app-master')
@section('title', 'Redemption - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Redemption</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Redemption</li>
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
                    <div class="contact-form">
                        <div class="row">
                            <div class="col-lg-12">

                                <div class="card shadow-sm border-0">
                                    <div class="card-body">

                                        @if (session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                        @endif
                                        @if (session('success'))
                                            <div class="alert alert-success">{{ session('success') }}</div>
                                        @endif

                                        <div class="balance-section mb-3">
                                            <div class="balance-column d-flex justify-content-center align-items-center">
                                                <h3 class="mb-0">{{ Auth::user()->name }} - Account Balance (VIEWS)</h3>
                                            </div>
                                            <div>
                                                <p class="h4 mb-0">{{ number_format($adjustedTotalFunds, 2) }}</p>
                                            </div>
                                        </div>

                                        <form action="{{ route('redeem') }}" method="POST">
                                            @csrf

                                            <h5 class="mt-2">Set Amount</h5>
                                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(100)">100</button>
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(150)">150</button>
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(200)">200</button>
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(1000)">1000</button>
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(1500)">1500</button>
                                                <button class="amount-btn btn-primary-line" type="button" onclick="setAmount(2000)">2000</button>
                                            </div>

                                            <h5 class="mt-4">Amount other than above stated?</h5>
                                            <div class="row mb-3">
                                                <div class="col-lg-9 col-md-8 col-sm-12">
                                                    <input type="text" id="otherAmount" name="amount" placeholder="Enter amount (Views)">
                                                </div>
                                                <div class="col-lg-3 col-md-4 col-sm-12 mt-2 mt-md-0">
                                                    <!-- Use json_encode so JS receives a proper number (no commas) -->
                                                    <button type="button" class="btn-primary-line w-100" onclick="setAmount({{ json_encode($adjustedTotalFunds) }})">All</button>
                                                </div>
                                            </div>

                                            <h5>Redemption Password</h5>
                                            <div class="row mb-3">
                                                <div class="col-lg-12">
                                                    <input type="password" id="password" name="password" placeholder="Password" required>
                                                </div>
                                            </div>

                                            <button class="btn-primary-line redemption-btn" type="submit">
                                                Redemption<span class="ms-3">&#10095;&#10095;</span>
                                            </button>
                                        </form>

                                        <p class="small-text mt-3">You will receive your redemption within an hour</p>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div> <!-- /.contact-form -->
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function setAmount(value) {
        document.getElementById("otherAmount").value = value;
    }
</script>

@include('user.layout.chat')
@endsection