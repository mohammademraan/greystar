@extends('user.layout.app-master')
@section('title', 'Membership - Greystar')
@section('content')

<section class="page">
    <div class="cover" data-image="assets/images/photos/parallax.jpg">
        <div class="page-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Membership Tier Upgrade Structure</h1>
                    </div>
                    <div class="col-lg-12 text-center">
                        <ol class="breadcrumb">
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="active">Membership</li>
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
                    <div class="paragraph-section">
                        <p>The platform offers three membership levels, each providing different lot limits and profit rates on standard lots. Members can benefit from higher lot limits and increased profit rates as they advance to a higher membership tier.</p>

                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Membership Level</th>
                                        <th>Total Lot Limit</th>
                                        <th>Profit Rate on Standard Lots</th>
                                        <th>Membership Tier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Silver</td>
                                        <td>Up to 35 lots</td>
                                        <td>0.5% per lot</td>
                                        <td>Entry Tier</td>
                                    </tr>
                                    <tr>
                                        <td>Gold</td>
                                        <td>Up to 41 lots</td>
                                        <td>0.9% per lot</td>
                                        <td>Advanced Tier</td>
                                    </tr>
                                    <tr>
                                        <td>Platinum</td>
                                        <td>Up to 52 lots</td>
                                        <td>1.4% per lot</td>
                                        <td>Premium Tier</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>Silver Membership</h3>
                        <p>
                            Total Lot Limit: Up to 35 lots<br>
                            Profit Rate on Standard Lots: 0.5% per lot<br>
                            Membership Level: Entry Tier
                        </p>

                        <h3>2. Gold Membership</h3>
                        <p>
                            Membership Level: Advanced Tier<br>
                            Total Lot Limit: Up to 41 lots<br>
                            Profit Rate on Standard Lots: 0.9% per lot
                        </p>

                        <h3>3. Platinum Membership</h3>
                        <p>
                            Membership Level: Premium Tier<br>
                            Total Lot Limit: Up to 52 lots<br>
                            Profit Rate on Standard Lots: 1.4% per lot
                        </p>

                        <h2 class="mb-3">Tier Upgrade Benefits</h2>
                        <p>Upgrading to a higher membership level allows members to access a greater total lot capacity and a higher profit rate on standard lots. Each tier is designed to provide progressively enhanced benefits based on the member's applicable membership level.</p>

                        <p>Upgrading to the Advanced membership level will cost $500.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('user.layout.chat')
@endsection
