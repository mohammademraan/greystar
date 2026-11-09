@extends('user.layout.app-master')
@section('title', 'Redemption History - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Redemption History</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Redemption History</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-bottom pbottom-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="history-section table-responsive">
                        <h2 class="h4 mb-3">Recent Withdraws - {{ Auth::user()->name }}</h2>
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Amount (VIEWS)</th>
                                    <th>Wallet Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($redemptionHistory as $index => $redemption)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $redemption->created_at->format('Y-m-d') }}</td>
                                        <td>{{ number_format($redemption->amount, 2) }}</td>
                                        <td>{{ $redemption->vallet_address }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No redemption history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <a href="{{ url('/redemption') }}" class="btn btn-primary">Redemption</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
