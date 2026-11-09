@extends('user.layout.app-master')
@section('title', 'Recharge History - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Recharge History</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Recharge History</li>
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
                        <h2 class="h4 mb-3">Recent Recharges - {{ Auth::user()->name }}</h2>
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Amount (VIEWS)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rechargeHistory as $index => $recharge)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $recharge->created_at->format('Y-m-d') }}</td>
                                        <td>{{ number_format($recharge->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">No recharge history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-3">
                            <a href="{{ url('/recharge') }}" class="btn btn-primary">Recharge</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
