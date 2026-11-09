@extends('user.layout.app-master')
@section('title', 'Recharge - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Add Funds</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Recharge</li>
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
                                        <h4>Account Balance - {{ Auth::user()->name }}</h4>
                                        <p>{{ number_format($totalBalance, 2) }} VIEWS</p>

                                        <h4>Add Funds Amount</h4>
                                        <div class="row mb-3">
                                            <div class="col-lg-12">
                                                <input type="text" id="amount" placeholder="Enter amount" readonly>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(50)">50</button>
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(100)">100</button>
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(200)">200</button>
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(1000)">1000</button>
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(3000)">3000</button>
                                            <button class="amount-btn btn-primary-line" onclick="setAmount(5000)">5000</button>
                                        </div>

                                        <form>
                                            <input type="hidden" name="amount" id="inputAmount">
                                            <a href="{{ url('/support') }}" type="submit" class="btn btn-primary">Add Funds</a>
                                        </form>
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
        document.getElementById("amount").value = value;
        document.getElementById("inputAmount").value = value;
    }
</script>

@include('user.layout.chat')

@endsection